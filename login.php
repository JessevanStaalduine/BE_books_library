<?php
session_start();

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // ✅ prepared statement (veilig!)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {

        // ❗ juiste manier voor hashing
        if (password_verify($password, $user["password"])) {

            // session starten
            session_regenerate_id(true); // extra security
            $_SESSION["user_id"] = $user["id"];

            header("Location: dashboard.php");
            exit;

        } else {
            echo "Wachtwoord is fout.";
        }

    } else {
        echo "User bestaat niet.";
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Login</title>
</head>

<body>

    <h2>Inloggen</h2>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Wachtwoord:</label>
        <input type="password" name="password" required>

        <button type="submit" class="special_button login_button glow-border glow-strong">
            Login
        </button>
    </form>
</body>

</html>