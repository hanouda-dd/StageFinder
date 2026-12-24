<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION["offres"])) {
    $_SESSION["offres"] = [
        1 => ["id" => 1, "titre" => "Développement Web", "entreprise" => "Entreprise A", "ville" => "Casablanca"],
        2 => ["id" => 2, "titre" => "Développement Laravel", "entreprise" => "Entreprise B", "ville" => "Rabat"],
        3 => ["id" => 3, "titre" => "Développement React", "entreprise" => "Entreprise C", "ville" => "Marrakech"],
    ];
}

if (!isset($_SESSION["candidatures"])) {
    $_SESSION["candidatures"] = [];
}

$message = "";
$recherche = trim($_GET["recherche"] ?? "");

/* ENREGISTRER UNE CANDIDATURE */
if (isset($_POST["envoyer"])) {
    $offre_id = (int)($_POST["offre_id"] ?? 0);
    $user_id = !empty($_POST["user_id"]) ? (int)$_POST["user_id"] : 1;
    $statut = "En attente";

    if (isset($_SESSION["offres"][$offre_id])) {
        $_SESSION["candidatures"][] = [
            "id" => count($_SESSION["candidatures"]) + 1,
            "user_id" => $user_id,
            "offre_id" => $offre_id,
            "titre" => $_SESSION["offres"][$offre_id]["titre"],
            "entreprise" => $_SESSION["offres"][$offre_id]["entreprise"],
            "statut" => $statut
        ];
        $message = "Candidature enregistrée avec succès.";
    } else {
        $message = "Offre introuvable.";
    }
}

/* SUPPRIMER UNE CANDIDATURE */
if (isset($_GET["supprimer"])) {
    $id_supprimer = (int)$_GET["supprimer"];
    foreach ($_SESSION["candidatures"] as $index => $cand) {
        if ((int)$cand["id"] === $id_supprimer) {
            unset($_SESSION["candidatures"][$index]);
            $_SESSION["candidatures"] = array_values($_SESSION["candidatures"]);
            $message = "Candidature supprimée.";
            break;
        }
    }
}

/* FILTRER LES OFFRES */
$offres_filtrees = $_SESSION["offres"];
if ($recherche !== "") {
    $offres_filtrees = array_filter($offres_filtrees, function ($offre) use ($recherche) {
        $q = mb_strtolower($recherche);
        return str_contains(mb_strtolower($offre["titre"]), $q)
            || str_contains(mb_strtolower($offre["entreprise"]), $q)
            || str_contains(mb_strtolower($offre["ville"]), $q);
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>StageFinder</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; max-width: 850px; margin: 30px auto; padding: 0 15px; background: #f7f9fc; }
        .box { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .offre { border-bottom: 1px solid #eee; padding: 12px 0; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .offre:last-child { border-bottom: none; }
        .msg { background: #e8f7ee; color: #1b6b3a; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; }
        input, select, button { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #0d6efd; color: #fff; border: none; cursor: pointer; }
        button:hover { opacity: 0.92; }
        .btn-del { background: #dc3545; color: #fff; text-decoration: none; padding: 6px 10px; border-radius: 5px; font-size: 13px; }
        .btn-php { display: inline-block; margin-top: 8px; background: #198754; color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
    </style>
</head>
<body>

    <div class="box">
        <h1>StageFinder</h1>
        <p>Trouver votre stage facilement — Bienvenue dans mon projet</p>

        <form method="GET" action="index.php">
            <input type="text" name="recherche" placeholder="Recherche un stage ou ville..." value="<?= htmlspecialchars($recherche) ?>">
            <button type="submit">Recherche</button>
            <a href="index.php"><button type="button">Effacer</button></a>
        </form>
    </div>

    <?php if ($message !== ""): ?>
        <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="box">
        <h2>Offres de stage</h2>
        <?php if (empty($offres_filtrees)): ?>
            <p>Aucun stage trouvé.</p>
        <?php else: ?>
            <?php foreach ($offres_filtrees as $offre): ?>
                <div class="offre">
                    <div>
                        <strong><?= htmlspecialchars($offre["titre"]) ?></strong><br>
                        <span><?= htmlspecialchars($offre["entreprise"]) ?> — <?= htmlspecialchars($offre["ville"]) ?></span>
                    </div>
                    <form method="POST" action="index.php" style="display:flex; gap:6px; align-items:center;">
                        <input type="hidden" name="offre_id" value="<?= (int)$offre["id"] ?>">
                        <input type="number" name="user_id" placeholder="ID Étudiant (1)" min="1" style="width:120px;">
                        <button type="submit" name="envoyer">Postuler</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Mes candidatures</h2>
        <?php if (empty($_SESSION["candidatures"])): ?>
            <p>Aucune candidature enregistrée pour le moment.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Étudiant</th>
                        <th>Stage</th>
                        <th>Entreprise</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION["candidatures"] as $cand): ?>
                        <tr>
                            <td><?= (int)$cand["id"] ?></td>
                            <td><?= (int)$cand["user_id"] ?></td>
                            <td><?= htmlspecialchars($cand["titre"]) ?></td>
                            <td><?= htmlspecialchars($cand["entreprise"]) ?></td>
                            <td><?= htmlspecialchars($cand["statut"]) ?></td>
                            <td>
                                <a class="btn-del" href="index.php?supprimer=<?= (int)$cand["id"] ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <a href="index.html" class="btn-php">retour a l accueil</a>

</body>
</html>