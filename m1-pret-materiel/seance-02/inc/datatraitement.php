
<?php
require __DIR__ . '/db.php';

$pdo = connecter();

$erreurs = [];
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipementId = $_POST['equipement'] ?? '';
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour_prevue'] ?? '';

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if (!filter_var($equipementId, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ])) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    }

    $d1 = DateTime::createFromFormat('!Y-m-d', $dateSortie);
    $d2 = DateTime::createFromFormat('!Y-m-d', $dateRetour);

    $dateSortieValide = $d1 && $d1->format('Y-m-d') === $dateSortie;
    $dateRetourValide = $d2 && $d2->format('Y-m-d') === $dateRetour;

    if (!$dateSortieValide) {
        $erreurs[] = "La date de sortie est invalide.";
    }

    if (!$dateRetourValide) {
        $erreurs[] = "La date de retour prévue est invalide.";
    }

    if ($dateSortieValide && $dateRetourValide && $dateRetour < $dateSortie) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute(['id' => $equipementId]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception("Cet équipement n'est plus disponible.");
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id,
                    emprunteur,
                    email,
                    date_sortie,
                    date_retour_prevue,
                    date_retour_effective
                ) VALUES (
                    :equipement_id,
                    :emprunteur,
                    :email,
                    :date_sortie,
                    :date_retour_prevue,
                    NULL
                )'
            );

            $stmt->execute([
                'equipement_id' => $equipementId,
                'emprunteur' => $emprunteur,
                'email' => $email,
                'date_sortie' => $dateSortie,
                'date_retour_prevue' => $dateRetour
            ]);

            $pdo->commit();

            header('Location: ../formulaire.php?succes=1');
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = $e->getMessage();
        }
    }
}
