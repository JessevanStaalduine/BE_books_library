<?php
session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


/* 1. DELETE actie */
if (isset($_GET["delete"])) {
    $delete_id = $_GET["delete"];

    $user_id = $_SESSION["user_id"];

    $sql = "DELETE FROM books 
            WHERE id = $delete_id 
            AND user_id = $user_id";
    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
    exit;
}

/* 2. EDIT data ophalen */
$id = $_GET["id"] ?? null;

if ($id) {
    $user_id = $_SESSION["user_id"];

    $sql = "SELECT * FROM books 
            WHERE id = $id 
            AND user_id = $user_id";
    $result = mysqli_query($conn, $sql);
    $book = mysqli_fetch_assoc($result);

    if (!$book) {
        echo "Boek niet gevonden of geen toegang.";
        exit;
    }
}

/* 3. UPDATE (POST) */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $title = $_POST["title"];
    $author = $_POST["author"];
    $read_date = $_POST["read_date"];
    $notes = $_POST["notes"];

    $user_id = $_SESSION["user_id"];

    $sql = "UPDATE books 
            SET title='$title', author='$author', read_date='$read_date', notes='$notes'
            WHERE id=$id AND user_id=$user_id";

    if (mysqli_query($conn, $sql)) {
        echo "Boek bijgewerkt!";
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
    <title>Boek bewerken</title>
</head>

<body>

    <h2>Boek bewerken</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $book['id']; ?>">

        <label>Titel:</label>
        <input type="text" name="title" value="<?php echo $book['title']; ?>">

        <label>Auteur:</label>
        <input type="text" name="author" value="<?php echo $book['author']; ?>">

        <label>Datum gelezen:</label>
        <input type="date" name="read_date" value="<?php echo $book['read_date']; ?>">

        <label>Notities:</label>
        <textarea name="notes"><?php echo $book['notes']; ?></textarea>


        <div class="form-actions">
            <a class='btn-link edit_back_link' href="dashboard.php">← Terug</a>
            <button class="special_button eb_button glow-border glow-strong" type="submit">Opslaan</button>
            <a class='btn-link delete_link' href="edit_book.php?delete=<?php echo $id; ?>"
                onclick="return confirm('Weet je zeker dat je dit boek wilt verwijderen?');">
                Verwijderen
            </a>
        </div>
    </form>


</body>

</html>