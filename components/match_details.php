<?php

// Käyttäjän autentikointi

require_once __DIR__ . "/../Evaste/session.php";

if (!in_array($_SESSION["rooli"] ?? "", ["admin", "pelaaja"], true)) {
    http_response_code(403);
    exit("Pääsy estetty.");
}

// Init

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../database/db.php';

$matchId = filter_input(INPUT_GET, 'matchId', FILTER_VALIDATE_INT);
$matchPeriod = filter_input(INPUT_GET, 'period', FILTER_VALIDATE_INT);

// DB käsittely

$sql = [
    "match_date" =>
    "SELECT paivamaara FROM peli WHERE id = ?",

    "all_periods" =>
    "SELECT DISTINCT eran_numero
        FROM erat
        WHERE peli_id = ?
        ORDER BY eran_numero ASC",

    "goals_all" =>
    "SELECT
            IF(p.anonymisoitu = 1, 'Anonyymi pelaaja', p.nimi) AS pelaaja,
            COUNT(m.id) AS maalit,
            t.nimi AS joukkue
        FROM erat e
        JOIN maalit m
            ON m.erat_id = e.id
        JOIN peli_tiimi pt
            ON pt.id = m.peli_tiimi_id
            AND pt.peli_id = e.peli_id
        JOIN pelaajat p
            ON p.id = pt.pelaajat_id
        JOIN tiimit t
            ON t.id = pt.tiimit_id
        WHERE e.peli_id = ?
        GROUP BY p.id, p.nimi, p.anonymisoitu, t.id, t.nimi
        ORDER BY maalit DESC, pelaaja ASC",

    "goals_by_period" =>
    "SELECT
            IF(p.anonymisoitu = 1, 'Anonyymi pelaaja', p.nimi) AS pelaaja,
            COUNT(m.id) AS maalit,
            t.nimi AS joukkue
        FROM erat e
        JOIN maalit m
            ON m.erat_id = e.id
        JOIN peli_tiimi pt
            ON pt.id = m.peli_tiimi_id
            AND pt.peli_id = e.peli_id
        JOIN pelaajat p
            ON p.id = pt.pelaajat_id
        JOIN tiimit t
            ON t.id = pt.tiimit_id
        WHERE e.peli_id = ? AND e.eran_numero = ?
        GROUP BY p.id, p.nimi, p.anonymisoitu, t.id, t.nimi
        ORDER BY maalit DESC, pelaaja ASC"
];

if (!$matchId || $matchId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Virheellinen ottelun ID']);
    exit;
}

// Varmista, että ottelu on olemassa ja saa ottelun päivämäärä

$checkStmt = $conn->prepare($sql['match_date']);

$checkStmt->bind_param("i", $matchId);
$checkStmt->execute();

$checkResult = $checkStmt->get_result();
$matchInfo = $checkResult->fetch_assoc();

$checkStmt->close();

if (!$matchInfo) {
    http_response_code(404);
    echo json_encode(['error' => 'Ottelu ei löytynyt']);
    exit;
}

// Hae ottelun kaikki erät

$stmt = $conn->prepare($sql['all_periods']);

$stmt->bind_param("i", $matchId);
$stmt->execute();

$result = $stmt->get_result();
$matchPeriods = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

// Hae maalit ottelusta tai valitulta erältä

if ($matchPeriod !== null) {
    $stmt = $conn->prepare($sql['goals_by_period']);
    $stmt->bind_param("ii", $matchId, $matchPeriod);
} else {
    $stmt = $conn->prepare($sql['goals_all']);
    $stmt->bind_param("i", $matchId);
}

$stmt->execute();

$result = $stmt->get_result();

$matchGoals = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

// Palauta JSON tiedosto

echo json_encode([
    'date' => $matchInfo['paivamaara'],
    'periods' => $matchPeriods,
    'goals' => $matchGoals
]);
