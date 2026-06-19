<?php
session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $author = $_POST["author"];
    $read_date = $_POST["read_date"];
    $notes = $_POST["notes"];

    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO books (user_id, title, author, read_date, notes)
        VALUES ($user_id, '$title', '$author', '$read_date', '$notes')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Fout: " . mysqli_error($conn);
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
    <title>Boek toevoegen</title>
</head>

<body>

    <h2>Voeg een boek toe</h2>

    <form method="POST">
        <label>Titel:</label>
        <input type="text" name="title">

        <label>Auteur:</label>
        <input type="text" name="author">

        <label>Datum gelezen:</label>
        <input type="date" name="read_date">

        <label>Notities:</label>
        <textarea name="notes"></textarea>


        <div class="form-actions">
            <a class='btn-link' href="dashboard.php">← Terug</a>
            <button class="special_button db_button glow-border glow-strong" type="submit">Opslaan</button>
        </div>
    </form>
</body>

</html>