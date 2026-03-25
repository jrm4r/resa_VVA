<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['type'] !== 'adm')) {
    header("Location: accueil.php");
    exit;
}
$from = $_POST['from'] ?? $_GET['from'] ?? 'acceuil.php';

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $type = $_POST['type'];
    $places = $_POST['places'];
    $surface = $_POST['surface'];
    $internet = $_POST['internet'];
    $annee = $_POST['annee'];
    $secteur = $_POST['secteur'];
    $orientation = $_POST['orientation'];
    $etat = $_POST['etat'];
    $description = $_POST['description'];
    $tarif = $_POST['tarif'];

    // Gestion de l’image
    $photoPath = '';
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "images/";
        $photoName = basename($_FILES["photo"]["name"]);
        $photoPath = $targetDir . $photoName;

        // Déplacement du fichier
        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath)) {
            echo "Erreur lors de l’envoi de l’image.";
            exit;
        }
    }

    // Requête SQL
    $stmt = $conn->prepare("INSERT INTO HEBERGEMENT (
        CODETYPEHEB, NOMHEB, NBPLACEHEB, SURFACEHEB, INTERNET, ANNEEHEB,
        SECTEURHEB, ORIENTATIONHEB, ETATHEB, DESCRIHEB, TARIFSEMHEB, PHOTOHEB
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssiiiissssds", $type, $nom, $places, $surface, $internet, $annee,
                      $secteur, $orientation, $etat, $description, $tarif, $photoPath);

    if ($stmt->execute()) {
        echo "<p> Hébergement ajouté avec succès.</p>";
    } else {
        echo "<p>Erreur : " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des hébergements</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Ajouter un hébergement</h1>
<div class="nav-buttons">
            <form method="get" action="<?= $from ?>">
                <button type="submit">Retour</button>
            </form>
            <form method="post" action="logout.php">
                <button type="submit">Déconnexion</button>
            </form>
        </div>
</header>
<main>
<h2>Ajouter un hébergement</h2>
<form method="post" enctype="multipart/form-data" action="ajouter_heberg.php">
    <label>Nom :</label>
    <input type="text" name="nom" required><br>

    <label>Type :</label>
    <select name="type" required>
        <option value="APT">Appartement</option>
        <option value="CHA">Chalet</option>
        <option value="MH">Mobil Home</option>
        <option value="BUN">Bungalow</option>
    </select><br>

    <label>Nombre de places :</label>
    <input type="number" name="places" required><br>

    <label>Surface :</label>
    <input type="number" name="surface" required><br>

    <label>Internet :</label>
    <select name="internet">
        <option value="1">Oui</option>
        <option value="0">Non</option>
    </select><br>

    <label>Année :</label>
    <input type="number" name="annee" required><br>

    <label>Secteur :</label>
    <input type="text" name="secteur"><br>

    <label>Orientation :</label>
    <input type="text" name="orientation"><br>

    <label>État :</label>
    <input type="text" name="etat"><br>

    <label>Description :</label>
    <textarea name="description"></textarea><br>

    <label>Tarif :</label>
    <input type="number" step="0.01" name="tarif" required><br>

    <label>Photo :</label>
    <input type="file" name="photo" accept="image/*"><br>

    <button type="submit" name="ajouter">Ajouter</button>
</form>
</main>
</body>
</html>