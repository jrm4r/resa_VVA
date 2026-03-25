<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['type'] !== 'adm')) {
    header("Location: accueil.php");
    exit;
}

if (!isset($_POST['noheb'])) {
    echo "Erreur : aucun hébergement sélectionné.";
    exit;
}

$from = $_POST['from'] ?? $_GET['from'] ?? 'hebergements.php';
$noheb = intval($_POST['noheb']);

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupérer le nom de l'hébergement pour l'affichage
$stmt_nom = $conn->prepare("SELECT NOMHEB FROM HEBERGEMENT WHERE NOHEB = ?");
$stmt_nom->bind_param("i", $noheb);
$stmt_nom->execute();
$result_nom = $stmt_nom->get_result();
$heberg = $result_nom->fetch_assoc();
$nom_heberg = $heberg ? $heberg['NOMHEB'] : "Hébergement #" . $noheb;
$stmt_nom->close();

// Vérifier s'il existe des réservations
$check = $conn->prepare("SELECT COUNT(*) as nb FROM RESA WHERE NOHEB = ?");
$check->bind_param("i", $noheb);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();
$nb_reservations = $row['nb'];
$check->close();

$message = "";
$message_type = "";

if ($nb_reservations > 0) {
   
    $message = "Impossible de supprimer l'hébergement <strong>\"" . htmlspecialchars($nom_heberg) . "\"</strong> : il possède <strong>" . $nb_reservations . " réservation(s)</strong> associée(s).";
    $message_type = "error";
} else {
   
    $stmt = $conn->prepare("DELETE FROM HEBERGEMENT WHERE NOHEB = ?");
    $stmt->bind_param("i", $noheb);

    if ($stmt->execute()) {
        $message = "L'hébergement <strong>\"" . htmlspecialchars($nom_heberg) . "\"</strong> a été supprimé avec succès.";
        $message_type = "success";
    } else {
        $message = "Erreur lors de la suppression : " . htmlspecialchars($stmt->error);
        $message_type = "error";
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suppression d'hébergement</title>
    <link rel="stylesheet" href="style.css">
  
</head>
<body>
    <header>
        <h1>Suppression d'hébergement</h1>
        <div class="nav-buttons">
            <form method="get" action="logout.php">
                <button type="submit">Déconnexion</button>
            </form>
        </div>
    </header>

    <main>
        <div class="message-container <?= $message_type ?>">
            <h2>
                <span class="icon"><?= $message_type === 'success' ? '✓' : '❌' ?></span>
                <?= $message_type === 'success' ? 'Suppression réussie' : 'Suppression impossible' ?>
            </h2>
            <p><?= $message ?></p>
            
            <?php if ($message_type === 'error' && $nb_reservations > 0): ?>
                <p>
                    <strong>Action requise :</strong> Pour supprimer cet hébergement, vous devez d'abord :
                </p>
                <ul>
                    <li>Supprimer toutes les réservations associées, ou</li>
                    <li>Modifier les réservations pour les attribuer à un autre hébergement</li>
                </ul>
            <?php endif; ?>
            
            <div class="button-group">
                <form method="get" action="<?= htmlspecialchars($from) ?>">
                    <button type="submit">← Retour à la liste</button>
                </form>
                
                <?php if ($message_type === 'error' && $nb_reservations > 0): ?>
                    <form method="get" action="consulter_reservation.php">
                        <input type="hidden" name="from" value="supprimer_hebergement.php">
                        <button type="submit" style="background-color: #17a2b8;">Voir les réservations</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>