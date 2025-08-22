<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donneesdecisions";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
  


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $email, $message);

    if ($stmt->execute()) {
        // Message de confirmation
        echo "<script>
            alert('Message envoyé avec succès !');
            window.location.href = 'index.html#contact'; // Reste sur la page d'accueil
        </script>";
    } else {
        echo "<script>alert('Erreur lors de l\'envoi du message.');</script>";
    }

    // Fermer la connexion
    $stmt->close();
    $conn->close();
}

$conn->close();
?>
