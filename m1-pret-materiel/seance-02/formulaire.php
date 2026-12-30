<?php
 require __DIR__ . '/inc/db.php';
 $pdo = connecter();
 $equiptements = $pdo->query('SELECT * FROM equipements where etat = "Disponible"')->fetchAll(); 
$prets = $pdo->query(
    'SELECT * FROM prets ORDER BY id DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 my-4">
                <div>
                    <h1>Prêt de matériel</h1>
                    <nav class="navbar navbar-expand-lg navbar-light bg-light">
                        <div class="container-fluid">
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <div class="navbar-nav">
                                    <a class="nav-link" href="index.php">Acceuil</a>
                                    <a class="nav-link" href="liste.php">Équipements</a>
                                    <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau
                                        prêt</a>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
<?php if (isset($_GET['succes'])): ?>
    <div class="alert alert-success">
        Prêt enregistré avec succès.
    </div>
<?php endif; ?>
                <h1>Nouveau prêt</h1>
                
<main>
    <form action="inc/datatraitement.php" method="post">

        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur"
                class="form-control" value="Miahy" required>
        </div>

        <div class="mb-3">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                class="form-control" value="miahy@gmail.com" required>
        </div>

        <div class="mb-3">
            <label for="equipement">Équipement</label>
            <select id="equipement" name="equipement" class="form-select" required>
                <?php foreach ($equiptements as $equipement): ?>
                    <option value="<?= e($equipement['id']) ?>"
                        <?= $equipement['id'] == 1 ? 'selected' : '' ?>>
                        <?= e($equipement['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_sortie">Date de sortie</label>
            <input type="date" id="date_sortie" name="date_sortie"
                class="form-control" value="2026-12-30" required>
        </div>

   <div class="mb-3">
    <label for="date_retour_prevue">Retour prévu</label>
    <input type="date" id="date_retour_prevue" name="date_retour_prevue"
        class="form-control" value="2027-01-05" required>
</div>

        <div class="mb-3">
            <label for="remarques">Remarques</label>
            <textarea id="remarques" name="remarques"
                rows="3" class="form-control">Matériel à utiliser pour une formation.</textarea>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
                Enregistrer le prêt
            </button>
        </div>

    </form>
</main>

            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 my-4">
               
<?php foreach ($prets as $pret): ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">
                <?= e($pret['emprunteur']) ?>
                · <?= e($pret['date_sortie']) ?>
                → <?= e($pret['date_retour_prevue']) ?>
            </h5>

            <p class="card-text text-muted mb-3">
                <?= e($pret['remarques'] ?? '') ?>
            </p>
        </div>
    </div>
<?php endforeach; ?>

            </div>
        </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-5 my-4">
                <footer>
                    <p class="text-muted small">© 2026 ITUniversity</p>
                </footer>
            </div>
        </div>
    </div>
</body>

</html>