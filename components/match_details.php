<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../database/db.php';

$matchId = filter_input(INPUT_GET, 'matchId', FILTER_VALIDATE_INT);

if (!$matchId || $matchId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Virheellinen ottelun ID']);
    exit;
}

// TODO: check that match exists
// $checkStmt = $conn->prepare(
//     "SELECT id FROM peli WHERE id = ?"
// );

// $checkStmt->bind_param("i", $matchId);
// $checkStmt->execute();

// $checkResult = $checkStmt->get_result();
// $matchExists = $checkResult->num_rows > 0;

// $checkStmt->close();

// if (!$matchExists) {
//     http_response_code(404);
//     echo json_encode(['error' => 'Ottelu ei löytynyt']);
//     exit;
// }

// DB käsittely

$sql = '';
$stmt = $conn->prepare(
    "SELECT
        e.eran_numero AS era,
        p.nimi AS pelaaja,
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
    ORDER BY e.eran_numero ASC, m.id ASC"
);

$stmt->bind_param("i", $matchId);
$stmt->execute();

$result = $stmt->get_result();

$match = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

if (!$match) {
    http_response_code(404);
    echo json_encode(['error' => 'Ottelu ei löytynyt']);
    exit;
}

echo json_encode($match);
