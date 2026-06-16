<?php
// Partie 3.4 : Gestion des résultats

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

try {
    $pdo = getConnection();

    $stmt = $pdo->query(
        'SELECT c.id, c.nom, c.photo,
                COUNT(v.id) AS nb_votes
         FROM candidats c
         LEFT JOIN votes v ON v.id_candidat = c.id
         GROUP BY c.id, c.nom, c.photo
         ORDER BY nb_votes DESC'
    );
    $resultats = $stmt->fetchAll();

    $total = array_sum(array_column($resultats, 'nb_votes'));

    // Ajouter le pourcentage
    foreach ($resultats as &$r) {
        $r['pourcentage'] = $total > 0
            ? round(($r['nb_votes'] / $total) * 100, 1)
            : 0;
    }

    echo json_encode([
        'success'   => true,
        'total'     => $total,
        'resultats' => $resultats
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Impossible de récupérer les résultats.'
    ]);
}
