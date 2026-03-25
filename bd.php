<?php
session_start();

$conn = new mysqli("localhost", "root", "", "resa");
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$requete = "SELECT user, adrmailcpte, mdp, typecompte, nomcpte, prenomcpte, dateferme FROM compte WHERE adrmailcpte=?";
$stmt = $conn->prepare($requete);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($password === $row['mdp']) {
        $type = $row['typecompte'];
        $dateferme = $row['dateferme'];

        // Vérifie si le compte vacancier est supprimé
        if ($type === "vac" && $dateferme !== "0000-00-00" && !empty($dateferme)) {
            header("Location: index.php?erreur=supprime");
            exit;
        }

        $_SESSION['user']=$row['user'];
        $_SESSION['nom'] = $row['nomcpte'];
        $_SESSION['prenom'] = $row['prenomcpte'];
        $_SESSION['type'] = $type;
        $_SESSION['email'] = $row['adrmailcpte'];
      
        
        header("Location: acceuil.php");
        exit;
    } else {
        header("Location: index.php?erreur=mdp");
        exit;
    }
} else {
    header("Location: index.php?erreur=email");
    exit;
}

$stmt->close();
$conn->close();
?>
