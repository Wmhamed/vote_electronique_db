<?php
// Partie 3.3 : Gestion du vote

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Récupération et nettoyage des données
$id_etudiant = isset($_POST['id_etudiant']) ? trim($_POST['id_etudiant']) : '';
$id_candidat = isset($_POST['id_candidat']) ? (int) $_POST['id_candidat'] : 0;

// Validation basique
if (empty($id_etudiant) || $id_candidat <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Identifiant étudiant et candidat requis.'
    ]);
    exit;
}

try {
    $pdo = getConnection();

    // Vérifier si l'étudiant a déjà voté
    $stmt = $pdo->prepare('SELECT id FROM votes WHERE id_etudiant = :id_etudiant');
    $stmt->execute([':id_etudiant' => $id_etudiant]);

    if ($stmt->fetch()) {
        echo json_encode([
            'success'     => false,
            'already_voted' => true,
            'message'     => 'Vous avez déjà voté. Un seul vote est autorisé par étudiant.'
        ]);
        exit;
    }

    // Vérifier que le candidat existe
    $stmt2 = $pdo->prepare('SELECT id FROM candidats WHERE id = :id');
    $stmt2->execute([':id' => $id_candidat]);
    if (!$stmt2->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Candidat invalide.']);
        exit;
    }

    // Enregistrer le vote
    $insert = $pdo->prepare(
        'INSERT INTO votes (id_etudiant, id_candidat, date_vote)
         VALUES (:id_etudiant, :id_candidat, NOW())'
    );
    $insert->execute([
        ':id_etudiant' => $id_etudiant,
        ':id_candidat' => $id_candidat
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Votre vote a été enregistré avec succès !'
    ]);

} catch (PDOException $e) {
    // Contrainte UNIQUE violée (double protection)
    if ($e->getCode() === '23000') {
        echo json_encode([
            'success'       => false,
            'already_voted' => true,
            'message'       => 'Vous avez déjà voté. Un seul vote est autorisé par étudiant.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement du vote.']);
    }
}
