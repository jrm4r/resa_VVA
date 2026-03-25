<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['type'])) {
header("Location: index.php");
exit;
}
$from = $_POST['from'] ?? $_GET['from'] ?? 'acceuil.php';
$type = $_SESSION['type'];
$user = $_SESSION['user'];
$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
die("Erreur de connexion : " . $conn->connect_error);
}
$weeks = $conn->query("SELECT DATEDEBSEM FROM semaine ORDER BY DATEDEBSEM ASC");
$selected_week = $_GET['semaine'] ?? "";
$sql = "SELECT r.NORESA, r.USER, r.DATEDEBSEM, r.DATERESA, r.NBOCCUPANT, r.TARIFSEMRESA, h.NOMHEB, e.NOMETATRESA FROM resa r JOIN hebergement h ON r.NOHEB = h.NOHEB JOIN etat_resa e ON r.CODEETATRESA = e.CODEETATRESA";
$conditions = [];
$params = [];
$types = "";
if ($type === "vac") {
$conditions[] = "r.USER = ?";
$params[] = $user;
$types .= "s";
}
if (!empty($selected_week)) {
$conditions[] = "r.DATEDEBSEM = ?";
$params[] = $selected_week;
$types .= "s";
}
if ($conditions) {
$sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY r.DATEDEBSEM DESC";
$stmt = $conn->prepare($sql);
if (!empty($types)) {
$stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Consulter les réservations</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Consulter les réservations</h1>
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
<h2>Consulter les réservations</h2>
<?php if ($type !== 'vac'): ?>
<form method="get">
<label for="semaine"><strong>Filtrer par semaine :</strong></label>
<select name="semaine" id="semaine">
<option value="">Toutes les semaines</option>
<?php while ($w = $weeks->fetch_assoc()): ?>
<option value="<?= $w['DATEDEBSEM'] ?>" <?= ($selected_week === $w['DATEDEBSEM']) ? 'selected' : '' ?>><?= $w['DATEDEBSEM'] ?></option>
<?php endwhile; ?>
</select>
<button type="submit">Filtrer</button>
</form>
<br>
<?php endif; ?>
<?php if ($res->num_rows === 0): ?>
<p>Aucune réservation trouvée.</p>
<?php else: ?>
<table>
<tr>
<th>N°</th>
<?php if ($type !== 'vac'): ?><th>Vacancier</th><?php endif; ?>
<th>Hébergement</th>
<th>Semaine</th>
<th>Date de réservation</th>
<th>Occupants</th>
<th>Tarif </th>
<th>État</th>
<?php if ($type !== 'vac'): ?><th>Action</th><?php endif; ?>
</tr>
<?php while ($row = $res->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['NORESA']) ?></td>
<?php if ($type !== 'vac'): ?>
<td><?= htmlspecialchars($row['USER']) ?></td>
<?php endif; ?>
<td><?= htmlspecialchars($row['NOMHEB']) ?></td>
<td><?= htmlspecialchars($row['DATEDEBSEM']) ?></td>
<td><?= htmlspecialchars($row['DATERESA']) ?></td>
<td><?= htmlspecialchars($row['NBOCCUPANT']) ?></td>
<td><?= htmlspecialchars($row['TARIFSEMRESA']) ?></td>
<td><?= htmlspecialchars($row['NOMETATRESA']) ?></td>
<?php if ($type !== 'vac'): ?>
<td>
<form method="post" action="modifier_etat_resa.php" style="margin:0;">
<input type="hidden" name="noresa" value="<?= $row['NORESA'] ?>">
<input type="hidden" name="from" value="consulter_reservation.php">
<button type="submit" name="modifetat">Modifier l'état</button>
</form>
</td>
<?php endif; ?>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>
</main>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
