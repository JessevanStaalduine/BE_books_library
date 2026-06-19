<?php
session_start();
include "db.php";

// check of user is ingelogd
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $currentPassword = $_POST["current_password"];
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];
    $userId = $_SESSION["user_id"];

    // wachtwoorden checken
    if ($newPassword !== $confirmPassword) {
        $message = "Nieuwe wachtwoorden komen niet overeen.";
    } elseif (strlen($newPassword) < 6) {
        $message = "Wachtwoord moet minimaal 6 tekens zijn.";
    } else {

        // huidige hash ophalen
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // check huidig wachtwoord
        if (!password_verify($currentPassword, $user["password"])) {
            $message = "Huidig wachtwoord is onjuist.";
        } else {

            // ✅ NIEUWE CHECK HIER
            if (password_verify($newPassword, $user["password"])) {
                $message = "Nieuw wachtwoord mag niet hetzelfde zijn.";
            } else {

                // nieuwe hash maken
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

                // update password
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $newHash, $userId);
                $stmt->execute();

                $message = "Wachtwoord succesvol gewijzigd!";
            }
        }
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
    <title>Account</title>
</head>

<body>

    <h2>Account</h2>

    <?php if ($message): ?>
        <p>
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Huidig wachtwoord:</label>
        <input type="password" name="current_password" required>

        <label>Nieuw wachtwoord:</label>
        <input type="password" name="new_password" required>

        <label>Herhaal nieuw wachtwoord:</label>
        <input type="password" name="confirm_password" required>



        <div class="form-actions">
            <a class='btn-link' href="dashboard.php">← Terug</a>
            <button class="special_button acc_button glow-border glow-strong" type="submit">Wachtwoord wijzigen</button>
        </div>
    </form>
</body>

</html>