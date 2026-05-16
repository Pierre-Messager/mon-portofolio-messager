<?php
require_once '../Composants/fonctions.php';

$erreurs = [];
$succes = false;
$nom = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = nettoyer($_POST['nom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $message = nettoyer($_POST['message'] ?? '');


    if (!champ_requis($nom)) {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    }

    if (!champ_requis($email)) {
        $erreurs['email'] = 'L\'adresse e-mail est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'L\'adresse e-mail est invalide.';
    }

    if (!champ_requis($message)) {
        $erreurs['message'] = 'Le message ne peut pas être vide.';
    }

    if (empty($erreurs)) {
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Me Contacter - Pierre Messager Ndouli</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>
    <?php require '../Composants/navigation.php'; ?>

    <section id="contact" class="contact">
        <h2>Laissez-moi un message</h2>

        <?php if ($succes): ?>
            <div class="message-succes">
                Votre message a été envoyé avec succès ! Je vous répondrai dans les plus brefs délais.
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-groupe">
                <input type="text" name="nom" placeholder="Nom"
                    value="<?= htmlspecialchars($nom) ?>"
                    class="<?= isset($erreurs['nom']) ? 'erreur-champ' : '' ?>">
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="erreur-message"><?= $erreurs['nom'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-groupe">
                <input type="email" name="email" placeholder="Email"
                    value="<?= htmlspecialchars($email) ?>"
                    class="<?= isset($erreurs['email']) ? 'erreur-champ' : '' ?>">
                <?php if (isset($erreurs['email'])): ?>
                    <span class="erreur-message"><?= $erreurs['email'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-groupe">
                <textarea name="message" placeholder="Message"
                    class="<?= isset($erreurs['message']) ? 'erreur-champ' : '' ?>"><?= htmlspecialchars($message) ?></textarea>
                <?php if (isset($erreurs['message'])): ?>
                    <span class="erreur-message"><?= $erreurs['message'] ?></span>
                <?php endif; ?>
            </div>

            <button type="submit">Envoyer</button>
        </form>
    </section>

    <?php require '../Composants/pied-de-page.php'; ?>