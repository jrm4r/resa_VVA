<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: hebergements.php");
    exit;
}

$from = $_POST['from'] ?? $_GET['from'] ?? 'hebergements.php';

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$id = $_POST['id'] ?? $_GET['id'] ?? null;
if (!$id) {
    echo "ID hébergement manquant.";
    exit;
}

$sql = "SELECT * FROM hebergement WHERE NOHEB = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$heb = $result->fetch_assoc();

if (!$heb) {
    echo "Hébergement introuvable.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de l'hébergement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Détails de l'hébergement</h1>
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
        <section class="details details-container">
    <h2 class="details-title"><?= htmlspecialchars($heb['NOMHEB']) ?></h2>

    <div class="details-grid">
        <div><span class="detail-label">Type :</span>
            <span class="detail-value"><?= htmlspecialchars($heb['CODETYPEHEB']) ?></span>
        </div>

        <div><span class="detail-label">Places :</span>
            <span class="detail-value"><?= $heb['NBPLACEHEB'] ?></span>
        </div>

        <div><span class="detail-label">Surface :</span>
            <span class="detail-value"><?= $heb['SURFACEHEB'] ?> m²</span>
        </div>

        <div><span class="detail-label">Internet :</span>
            <span class="detail-value"><?= ($heb['INTERNET'] == 1) ? 'Oui' : 'Non' ?></span>
        </div>

        <div><span class="detail-label">Année :</span>
            <span class="detail-value"><?= $heb['ANNEEHEB'] ?></span>
        </div>

        <div><span class="detail-label">Secteur :</span>
            <span class="detail-value"><?= htmlspecialchars($heb['SECTEURHEB']) ?></span>
        </div>

        <div><span class="detail-label">Orientation :</span>
            <span class="detail-value"><?= htmlspecialchars($heb['ORIENTATIONHEB']) ?></span>
        </div>

        <div><span class="detail-label">État :</span>
            <span class="detail-value"><?= htmlspecialchars($heb['ETATHEB']) ?></span>
        </div>

        <div style="grid-column: span 2;">
            <span class="detail-label">Description :</span>
            <span class="detail-value"><?= htmlspecialchars($heb['DESCRIHEB']) ?></span>
        </div>

        <div style="grid-column: span 2;">
            <span class="detail-label">Tarif :</span>
            <span class="detail-value"><?= $heb['TARIFSEMHEB'] ?> € / semaine</span>
        </div>
    </div>

    <?php if (!empty($heb['PHOTOHEB'])): ?>
        <img src="<?= htmlspecialchars($heb['PHOTOHEB']) ?>" class="details-image" alt="Photo de l'hébergement">
    <?php endif; ?>

    <div class="reserver-info">
        <?php if ($_SESSION['type'] === 'vac'): ?>
            <form method="get" action="reserver.php" class="reserve-form">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="from" value="details.php?id=<?= $id ?>">
                <button type="submit">Réserver</button>
            </form>
        <?php else: ?>
            Seuls les vacanciers peuvent effectuer une réservation.
        <?php endif; ?>
    </div>
</section>



    </main>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
