<?php
require_once 'composants/fonctions.php';

$projets = get_projets();


$mot_cle = nettoyer($_GET['q'] ?? '');
$resultats = [];

if ($mot_cle !== '') {
    foreach ($projets as $projet) {
        if (
            stripos($projet['titre'], $mot_cle) !== false ||
            stripos($projet['description'], $mot_cle) !== false
        ) {
            $resultats[] = $projet;
        }
    }
} else {
    $resultats = $projets;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets - Pierre Messager Ndouli</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>
    <?php require '../Composants/navigation.php'; ?>

    <section id="projets" class="projets">
        <h2>Mes Réalisations</h2>

        <div class="recherche">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Rechercher un projet..." value="<?= htmlspecialchars($mot_cle) ?>">
                <button type="submit">Rechercher</button>
                <?php if ($mot_cle !== ''): ?>
                    <a href="../pages/projets.php">Réinitialiser</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($resultats)): ?>
            <p class="aucun-resultat">Aucun projet ne correspond à ta recherche.</p>
        <?php else: ?>
            <?php foreach ($resultats as $projet): ?>
                <div class="projet">
                    <h3><?= htmlspecialchars($projet['titre']) ?></h3>

                    <?php foreach ($projet['images'] as $image): ?>
                        <img src="images/<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                    <?php endforeach; ?>

                    <p><?= htmlspecialchars($projet['description']) ?></p>

                    <div class="technologies">
                        <strong>Technologies :</strong>
                        <?php foreach ($projet['technologies'] as $tech): ?>
                            <span class="badge"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php require '../Composants/pied-de-page.php'; ?>