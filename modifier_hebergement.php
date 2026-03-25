<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['type'] !== 'adm' && $_SESSION['type'] !== 'loc')) {
    header("Location: accueil.php");
    exit;
}

$from = $_POST['from'] ?? $_GET['from'] ?? 'acceuil.php';

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}


//  1. Si on arrive depuis la liste (POST avec noheb mais pas encore de nom) → afficher formulaire
if (isset($_POST['noheb']) && !isset($_POST['nom'])) {
    $noheb = intval($_POST['noheb']);
    $stmt = $conn->prepare("SELECT * FROM HEBERGEMENT WHERE NOHEB=?");
    $stmt->bind_param("i", $noheb);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
}

// 2. Si on soumet le formulaire (POST avec noheb ET nom) → traiter modification
if (isset($_POST['noheb']) && isset($_POST['nom'])) {
    $noheb       = intval($_POST['noheb']);
    $nom         = $_POST['nom'];
    $places      = intval($_POST['places']);
    $surface     = intval($_POST['surface']);
    $internet    = isset($_POST['internet']) ? 1 : 0;
    $annee       = intval($_POST['annee']);
    $secteur     = $_POST['secteur'];
    $orientation = $_POST['orientation'];
    $etat        = $_POST['etat'];
    $description = $_POST['description'];
    $tarif       = floatval($_POST['tarif']);

    // Gestion de la photo
    $photoPath = null;
    if (!empty($_FILES['photo']['name'])) {
        $photoPath = "uploads/" . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
    }

    if ($photoPath) {
        $stmt = $conn->prepare("UPDATE HEBERGEMENT 
            SET NOMHEB=?, NBPLACEHEB=?, SURFACEHEB=?, INTERNET=?, ANNEEHEB=?, 
                SECTEURHEB=?, ORIENTATIONHEB=?, ETATHEB=?, DESCRIHEB=?, TARIFSEMHEB=?, PHOTOHEB=? 
            WHERE NOHEB=?");
        $stmt->bind_param("siiiissssssi", $nom, $places, $surface, $internet, $annee,
            $secteur, $orientation, $etat, $description, $tarif, $photoPath, $noheb);
    } else {
        $stmt = $conn->prepare("UPDATE HEBERGEMENT 
            SET NOMHEB=?, NBPLACEHEB=?, SURFACEHEB=?, INTERNET=?, ANNEEHEB=?, 
                SECTEURHEB=?, ORIENTATIONHEB=?, ETATHEB=?, DESCRIHEB=?, TARIFSEMHEB=? 
            WHERE NOHEB=?");
        $stmt->bind_param("siiiissssdi", $nom, $places, $surface, $internet, $annee,
            $secteur, $orientation, $etat, $description, $tarif, $noheb);
    }

    if ($stmt->execute()) {
        echo "<p> Hébergement modifié avec succès.</p>";
       
        $stmt->close();
        $conn->close();
        exit;
    } else {
        echo "<p> Erreur : " . $stmt->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier hébergement</title>
<link rel="stylesheet" href="style.css">
</head>
<header>
<h1> modifier l'hebergement</h1>
<div class="nav-buttons">

            <form method="get" action="<?= $from ?>">
                <button type="submit">Retour</button>
            </form>
            <form method="post" action="logout.php">
                <button type="submit">Déconnexion</button>
            </form>
        </div></header>
<body>
<main>
    <?php if (!empty($row)): ?>
    <h2>Modifier l'hébergement n°<?= htmlspecialchars($row['NOHEB']) ?></h2>
    <form method="post" action="modifier_hebergement.php" enctype="multipart/form-data">
        <input type="hidden" name="noheb" value="<?= $row['NOHEB'] ?>">

        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($row['NOMHEB']) ?>" required><br>

        <label>Places :</label>
        <input type="number" name="places" value="<?= htmlspecialchars($row['NBPLACEHEB']) ?>" required><br>

        <label>Surface :</label>
        <input type="number" name="surface" value="<?= htmlspecialchars($row['SURFACEHEB']) ?>" required><br>

        <label>Internet :</label>
        <input type="checkbox" name="internet" value="1" <?= $row['INTERNET'] ? 'checked' : '' ?>><br>

        <label>Année :</label>
        <input type="number" name="annee" value="<?= htmlspecialchars($row['ANNEEHEB']) ?>"><br>

        <label>Secteur :</label>
        <input type="text" name="secteur" value="<?= htmlspecialchars($row['SECTEURHEB']) ?>"><br>

        <label>Orientation :</label>
        <input type="text" name="orientation" value="<?= htmlspecialchars($row['ORIENTATIONHEB']) ?>"><br>

        <label>État :</label>
        <input type="text" name="etat" value="<?= htmlspecialchars($row['ETATHEB']) ?>"><br>

        <label>Description :</label>
        <textarea name="description"><?= htmlspecialchars($row['DESCRIHEB']) ?></textarea><br>

        <label>Tarif :</label>
        <input type="number" step="0.01" name="tarif" value="<?= htmlspecialchars($row['TARIFSEMHEB']) ?>" required><br>

        <label>Photo :</label>
        <input type="file" name="photo"><br>
        <small>Photo actuelle : <?= htmlspecialchars($row['PHOTOHEB']) ?></small><br>
<input type="hidden" name="noheb" value="<?= $row['NOHEB'] ?>">
        <button type="submit">Valider la modification</button>
    </form>
    <?php endif; ?>
</main>
</body>
</html>