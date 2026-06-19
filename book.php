<?php
session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"];

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM books 
        WHERE id = $id 
        AND user_id = $user_id";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "Boek niet gevonden.";
    exit;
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
    <title>Boek details</title>
</head>

<body>
    <div class="full_card_wrapper">
        <div class="book-card full_book_card glow-border glow-medium glow-metal">
            <div class="book-header">
                <h1 class="book-title">
                    <?php echo $book["title"]; ?>
                </h1>

                <a class="btn-link edit-link" href="edit_book.php?id=<?php echo $book["id"]; ?>">
                    Bewerken
                </a>
            </div>

            <p class='book-meta'><strong>Auteur:</strong>
                <?php echo $book["author"]; ?>
            </p>
            <p class='book-meta'><strong>Gelezen op:</strong>
                <?php echo $book["read_date"]; ?>
            </p>
            <p class='book-meta'><strong>Notities:</strong><br>
                <?php echo $book["notes"]; ?>
            </p>
        </div>

        <br>
        <a class='btn-link' href="dashboard.php">← Terug naar dashboard</a>
    </div>

</body>

</html>