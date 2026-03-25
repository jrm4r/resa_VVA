<?php
session_start();
if (!isset($_SESSION['email'])) {
header("Location: index.php");
exit;
}
$from = $_POST['from'] ?? $_GET['from'] ?? 'acceuil.php';
$type = $_SESSION['type'] ?? '';
$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
die("Erreur de connexion : " . $conn->connect_error);
}
$sql = "SELECT NOHEB, NOMHEB, NBPLACEHEB, TARIFSEMHEB, SECTEURHEB FROM hebergement ORDER BY NOMHEB ASC";
$result = $conn->query($sql);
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
    <h1>Liste des hébergements</h1>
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
<h2>Liste des hébergements</h2>
<?php if ($result->num_rows === 0): ?>
<p>Aucun hébergement disponible.</p>
<?php else: ?>
<table>
<tr>
<th>Nom</th>
<th>Places</th>
<th>Tarif</th>
<th>Secteur</th>
<th>Action</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['NOMHEB']) ?></td>
<td><?= $row['NBPLACEHEB'] ?></td>
<td><?= $row['TARIFSEMHEB'] ?> €</td>
<td><?= htmlspecialchars($row['SECTEURHEB']) ?></td>
<td>
<form method="post" action="details.php" style="margin:0;">
<input type="hidden" name="id" value="<?= $row['NOHEB'] ?>">
<input type="hidden" name="from" value="hebergements.php">
<button type="submit">Voir</button>
</form>
<?php if($type  !== 'vac'):  ?>
<form method="post" action="supprimer_hebergement.php" style="margin:0;">
    <input type="hidden" name="noheb" value="<?= $row['NOHEB'] ?>">
    <input type="hidden" name="from" value="hebergements.php">
    <button type="submit" name="supprimer">Supprimer</button>
</form>
    <form method="post" action="modifier_hebergement.php" style="margin:0;">
    <input type="hidden" name="noheb" value="<?= $row['NOHEB'] ?>">
    <input type="hidden" name="from" value="hebergements.php">
    <button type="submit" name="modifier">modifier</button>
</form>

    <?php endif; ?>

</td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>
<?php if($type  !== 'vac'):  ?>
<form method="post" action="ajouter_heberg.php" style="margin:0;">
<input type="hidden" name="from" value="hebergements.php">
<button type="submit">ajouter un hebergement</button>
</form>

<?php endif; ?>
</main>
</body>
</html>
<?php
$conn->close();
?>
