<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../database/db.php';

$matchId = filter_input(INPUT_GET, 'matchId', FILTER_VALIDATE_INT);

if (!$matchId || $matchId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Virheellinen ottelun ID']);
    exit;
}

// DB käsittely

$stmt = $conn->prepare(
    "SELECT * FROM peli_tiimi JOIN peli ON peli_tiimi.peli_id = peli.id WHERE peli.id = ?"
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

// Data valmis

echo json_encode($match);
