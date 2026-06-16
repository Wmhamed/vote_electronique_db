<?php
// Partie 3.2 : Gestion des candidats
// Récupère tous les candidats depuis la BDD et les retourne en JSON

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

try {
    $pdo  = getConnection();
    $stmt = $pdo->query('SELECT id, nom, photo, programme FROM candidats ORDER BY id');
    $candidats = $stmt->fetchAll();

    echo json_encode([
        'success'    => true,
        'candidats'  => $candidats
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Impossible de récupérer les candidats.'
    ]);
}
