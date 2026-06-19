<?php
session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$search = $_GET["search"] ?? '';

if ($search != '') {
    $sql = "SELECT * FROM books 
            WHERE user_id = $user_id 
            AND (title LIKE '%$search%' OR author LIKE '%$search%')";
} else {
    $sql = "SELECT * FROM books WHERE user_id = $user_id";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Dashboard</title>
</head>

<body>

    <div class="user-menu">

        <button class="user-menu-btn glow-border glow-soft glow-round">
            <i class="fa-solid fa-user"></i>
        </button>
        <div class="dropdown">
            <a href="account.php">Account</a>
            <a href="logout.php">Uitloggen</a>
        </div>

    </div>

    <h2>Mijn Boeken</h2>

    <form class="db_form" method="GET">
        <input type="text" name="search" placeholder="Zoek op titel of auteur">
        <button class="special_button db_button glow-border glow-strong" type="submit">Zoeken</button>
    </form>



    <a class='btn-link add_link' href="add_book.php">+ Nieuw boek toevoegen</a>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<div class='books-grid'>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='book-card glow-border glow-medium glow-metal' data-href='book.php?id=" . $row["id"] . "'>";
            echo "<h3 class='book-title'>" . $row["title"] . "</h3>";
            echo "<p class='book-meta'>Auteur: " . $row["author"] . "</p>";
            echo "<p class='book-meta'>Gelezen op: " . $row["read_date"] . "</p>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<p class='empty-state'>Nog geen boeken toegevoegd.</p>";
    }
    ?>

    <script>
        const menu = document.querySelector(".user-menu");
        const button = document.querySelector(".user-menu-btn");

        if (menu && button) {
            button.addEventListener("click", () => {
                menu.classList.toggle("active");
            });

            document.addEventListener("click", (e) => {
                if (!menu.contains(e.target)) {
                    menu.classList.remove("active");
                }
            });
        }

        const cards = document.querySelectorAll(".book-card");

        cards.forEach((card) => {
            card.addEventListener("click", () => {
                window.location.href = card.dataset.href;
            });
        });
    </script>

</body>

</html>