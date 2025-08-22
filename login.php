<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username = "idrissa";
    $admin_password = "777109588"; // ⚠ Changez ce mot de passe pour plus de sécurité

    if ($_POST["username"] === $admin_username && $_POST["password"] === $admin_password) {
        $_SESSION["admin"] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Identifiants incorrects";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administrateur</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        form { width: 300px; margin: auto; padding: 20px; border: 1px solid #ddd; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #19568F; color: white; padding: 10px; border: none; }
    </style>
</head>
<body>

    <h2>🔐 Connexion Administrateur</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>

</body>
</html>
