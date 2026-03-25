<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['type'] !== 'vac') {
    header("Location: details.php");
    exit;
}

$from = $_POST['from'] ?? $_GET['from'] ?? 'acceuil.php';
$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    echo "ID hébergement manquant.";
    exit;
}

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$sql = "SELECT NOMHEB, NBPLACEHEB, TARIFSEMHEB FROM hebergement WHERE NOHEB = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$heb = $result->fetch_assoc();

if (!$heb) {
    echo "Hébergement introuvable.";
    exit;
}

$semaines = [];
$sql_sem = "SELECT DATEDEBSEM FROM semaine ORDER BY DATEDEBSEM ASC";
$result_sem = $conn->query($sql_sem);
while ($row = $result_sem->fetch_assoc()) {
    $semaines[] = $row['DATEDEBSEM'];
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['semaine'], $_POST['nbpersonnes'])) {
    $semaine = $_POST['semaine'];
    $nbpersonnes = intval($_POST['nbpersonnes']);
    $user = $_SESSION['user'];
    $tarif = floatval($heb['TARIFSEMHEB']);
    $today = date('Y-m-d');

    $check = $conn->prepare("SELECT * FROM resa WHERE NOHEB = ? AND DATEDEBSEM = ?");
    $check->bind_param("is", $id, $semaine);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $message = "<p class='error'>Cette semaine est déjà réservée pour cet hébergement.</p>";
    } elseif ($nbpersonnes < 1 || $nbpersonnes > $heb['NBPLACEHEB']) {
        $message = "<p class='error'>Nombre de personnes invalide.</p>";
    } else {
        $insert = $conn->prepare("INSERT INTO resa (
            USER, DATEDEBSEM, NOHEB, CODEETATRESA, DATERESA, NBOCCUPANT, TARIFSEMRESA
        ) VALUES (?, ?, ?, 'AT', ?, ?, ?)");
        $insert->bind_param("sssssd", $user, $semaine, $id, $today, $nbpersonnes, $tarif);

        if ($insert->execute()) {
            $message = "<p class='success'>Réservation enregistrée avec succès !</p>";
        } else {
            $message = "<p class='error'>Erreur lors de l'enregistrement : " . $conn->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réserver un hébergement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
       <div class="nav-buttons">
             <form method="get" action="<?= $from ?>">
                 <input type="hidden" name="id" value="<?= $id ?>">

                <button type="submit">Retour</button>
            </form>
            <form method="post" action="logout.php">
                <button type="submit">Déconnexion</button>
            </form>
        </div>
    </header>

    <main>
        <h2>Réserver : <?= htmlspecialchars($heb['NOMHEB']) ?></h2>
        <?= $message ?>

        <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <label for="semaine">Choisir une semaine :</label>
            <select name="semaine" id="semaine" required>
                <option value="">-- Choisir une semaine --</option>
                <?php foreach ($semaines as $s): ?>
                    <option value="<?= $s ?>"><?= $s ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <label for="nbpersonnes">Nombre de personnes :</label>
            <input type="number" name="nbpersonnes" id="nbpersonnes" min="1" max="<?= $heb['NBPLACEHEB'] ?>" required><br><br>
   
            <button type="submit">Réserver</button>
        </form>

        <p><strong>Tarif :</strong> <?= $heb['TARIFSEMHEB'] ?> € / semaine</p>
        <p><strong>Capacité :</strong> <?= $heb['NBPLACEHEB'] ?> personnes</p>
    </main>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
