<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['type'] !== 'adm') {
header("Location: acceuil.php");
exit;
}
$from = $_POST['from'] ?? $_GET['from'] ?? 'consulter_reservation.php';
$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
die("Erreur de connexion : " . $conn->connect_error);
}
if (!isset($_POST['noresa'])) {
    echo "Erreur : identifiant de réservation manquant.";
    exit;
}

$noresa = $_POST['noresa'];

$sql = "SELECT r.NORESA, r.USER, r.DATEDEBSEM, r.NOHEB, r.CODEETATRESA, h.NOMHEB FROM resa r INNER JOIN hebergement h ON r.NOHEB = h.NOHEB WHERE r.NORESA = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $noresa);
$stmt->execute();
$res = $stmt->get_result();
$resa = $res->fetch_assoc();
if (!$resa) {
echo "Réservation introuvable.";
exit;
}
$etats = [];
$result_etat = $conn->query("SELECT CODEETATRESA, NOMETATRESA FROM etat_resa");
while ($row = $result_etat->fetch_assoc()) {
$etats[$row['CODEETATRESA']] = $row['NOMETATRESA'];
}
$today = date('Y-m-d');
$dateFin = date('Y-m-d', strtotime($resa['DATEDEBSEM'] . ' +7 days'));
if ($today > $dateFin) {
echo "<p style='color:red;'>Impossible de modifier : le séjour est déjà terminé (fin le $dateFin).</p>";
exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etat'])) {
$new_etat = $_POST['etat'];
$update = $conn->prepare("UPDATE resa SET CODEETATRESA = ? WHERE NORESA = ?");
$update->bind_param("si", $new_etat,$noresa);
if ($update->execute()) {
echo "<p style='color:green;'>État mis à jour avec succès !</p>";
$resa['CODEETATRESA'] = $new_etat;
} else {
echo "<p style='color:red;'>Erreur : " . $conn->error . "</p>";
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier état réservation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<div class="nav-buttons">
            <form method="get" action="<?= $from ?>">
                <button type="submit">Retour</button>
            </form>
            <form method="post" action="logout.php">
                <button type="submit">Déconnexion</button>
            </form>
        </div>
</header>
<h2>Modifier l’état de la réservation n°<?= $resa['NORESA'] ?></h2>
<p><strong>Hébergement :</strong> <?= htmlspecialchars($resa['NOMHEB']) ?></p>
<p><strong>Vacancier :</strong> <?= htmlspecialchars($resa['USER']) ?></p>
<p><strong>Semaine :</strong> <?= htmlspecialchars($resa['DATEDEBSEM']) ?></p>
<form method="post">
<input type="hidden" name="noresa" value="<?= $noresa ?>">
<input type="hidden" name="from" value="<?= $from ?>">
<label for="etat">Nouvel état :</label>
<select name="etat" id="etat">
<?php foreach ($etats as $code => $libelle): ?>
<option value="<?= $code ?>" <?= $resa['CODEETATRESA'] === $code ? 'selected' : '' ?>><?= htmlspecialchars($libelle) ?></option>
<?php endforeach; ?>
</select>
<button type="submit">Modifier</button>
</form>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
