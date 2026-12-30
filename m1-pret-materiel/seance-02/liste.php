<?php 
 require __DIR__ . '/inc/db.php';
 $pdo = connecter();
 $equiptements = $pdo->query('SELECT * FROM equipements order by reference')->fetchAll();
if($equiptements === false){
    $equiptements = [];
    echo "Aucun équipement trouvé.";
}

function getbadge($etat){
    if ($etat == 'Disponible') {
        return 'badge text-bg-success';
    } elseif ($etat == 'Prêté') {
        return 'badge text-bg-danger';
    } elseif ($etat == 'En panne') {
        return 'badge text-bg-warning';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
       <script src="theme.js"></script>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 my-4">
                <div>
                    <h1>Prêt de matériel</h1>
                    <nav class="navbar navbar-expand-lg bg-body-tertiary">
                        <div class="container-fluid">
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <div class="navbar-nav">
                                    <a class="nav-link" href="index.html">Acceuil</a>
                                    <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
                                    <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                                </div>
                            </div>
                            <button id="theme-toggle" class="btn btn-sm btn-outline-secondary ms-2" type="button">🌙</button>
                        </div>
                    </nav>
                </div>

                <div>
                    <h2>Équipements</h2>
                    <table class="table table-hover"> <!-- survol-->
                        <!-- <table class="table table-striped"> alterner les couleur  -->

                        <thead class="table-dark">
                            <tr>
                                <th>Référence</th>
                                <th>Désignation</th>
                                <th>État</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>VP-001</td>
                                <td>Vidéoprojecteur</td>
                                <td><span class="badge text-bg-success">Disponible</span></td>
                                <td><a class="btn btn-primary" href="detail.php">voir</a></td>
                            </tr>
                            <tr>
                                <td>VP-02</td>
                                <td>Television</td>
                                <td><span class="badge text-bg-success">Disponible</span> </td>
                                <td><a class="btn btn-primary" href="detail.php">voir</a></td>
                            </tr>
                            <tr>
                                <td>VP-003</td>
                                <td>ecran </td>
                                <td><span class="badge text-bg-danger">Prête</span></td>
                                <td><a class="btn btn-primary" href="detail.php">voir</a></td>
                            </tr>
                            <tr>
                                <td>VP-004</td>
                                <td>Micro</td>
                                <td><span class="badge text-bg-warning">en panne</span></td>
                                <td><a class="btn btn-primary" href="detail.php">voir</a></td>
                            </tr>
                            <?php foreach($equiptements as $eq): ?> 
                            <tr>
                                <td><?= e($eq['reference']) ?></td>
                                <td><?= e($eq['designation']) ?></td>
                                <td><span class="<?= e(getbadge($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) e($eq['id']) ?>">voir</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-5 my-4">
                <footer>
                    <p>© 2026 ITUniversity</p>
                </footer>
            </div>
        </div>
    </div>
</body>

</html>