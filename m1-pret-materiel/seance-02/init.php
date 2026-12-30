<?php 
require __DIR__ . '/inc/db.php';
if(!is_dir(dirname(DB_FILE))){
    mkdir(dirname(DB_FILE), 0777, true);
}
$pdo = connecter();
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "base cree : $nb equipements";