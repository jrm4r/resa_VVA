<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$type = $_SESSION['type'] ?? '';
$prenom = $_SESSION['prenom'] ?? '';
$nom = $_SESSION['nom'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<body>
    <header>
        <h1>Bienvenue <?= htmlspecialchars($prenom . " " . $nom) ?> 👋</h1>
        <form method="post" action="logout.php">
            <button type="submit">Déconnexion</button>
        </form>
    </header>

    <main>
        <section class="intro">
            <p>Vous êtes connecté en tant que <strong><?= $type === 'vac' ? 'Vacancier' : ($type === 'adm' ? 'Administrateur':'utilisateur') ?></strong>.</p>
            <p>Utilisez les boutons ci-dessous pour accéder aux fonctionnalités disponibles selon votre rôle.</p>
        </section>

        <form method="post" class="actions">
            <?php if ($type === 'vac'): ?>
                <button type="submit" name="consul"> Voir les hébergements</button>
                <button type="submit" name="consult"> Mes réservations</button>
            <?php elseif ($type === 'loc' || $type === 'adm'): ?>
                <button type="submit" name="consul"> Voir les hébergements</button>
                <button type="submit" name="consult"> Consulter les réservations</button>
            <?php endif; ?>
        </form>

        <?php if ($type === 'adm'): ?>
            <section class="admin">
                <h2>Fonctions administrateur</h2>
                <ul>
                    <li> Gérer les semaines</li>
                    <li> Gérer les utilisateurs</li>
                    <li> Statistiques de réservation</li>
                </ul>
            </section>
        <?php elseif ($type === 'loc'): ?>
            <section class="loc">
                <h2>Fonctions service location</h2>
                <ul>
                    <li> Modifier l’état des réservations</li>
                    <li>Suivi des hébergements</li>
                </ul>
            </section>
        <?php endif; ?>
    </main>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['consul'])) {
            header("Location: hebergements.php?from=acceuil.php");
            exit;
        } elseif (isset($_POST['consult'])) {
            header("Location: consulter_reservation.php?from=acceuil.php");
            exit;
        }
    }
    ?>
</body>
</html>
