<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MON PORTFOLIO - Pierre Messager Ndouli</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

    <?php require 'Composants/navigation.php'; ?>

    <section class="presentation">
        <div class="photo-container">
            <img src="images/image pro.jpeg" alt="Pierre Messager Ndouli">
        </div>

        <div class="texte-container">
            <h2>Développeur Junior</h2>
            <p>
                Bonjour ! Je suis <strong>Pierre Messager Ndouli</strong>.
                Passionné par la programmation, je crée des solutions web modernes
                et efficaces.
            </p>
        </div>
    </section>

    <section id="competences" class="competences">
        <h2>Mes compétences</h2>

        <h3>Langages maîtrisés</h3>
        <ul>
            <li>HTML</li>
            <li>CSS</li>
            <li>JavaScript</li>
            <li>Python</li>
        </ul>

        <h3>En cours d'Apprentissage</h3>
        <ul>
            <li>Java</li>
            <li>SQL</li>
            <li>Linux</li>
        </ul>
    </section>

    <?php require 'Composants/pied-de-page.php'; ?>