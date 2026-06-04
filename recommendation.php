<?php 
session_start();
?>
<html>
    <head>
        <link rel="stylesheet" href="recommendation.css">
        <title>Recommended to You</title>
        <link rel="icon" href="icon.png" sizes="64x64" type="image/png">
    </head>
    <body>
    <nav>
        <ul>
            <li><a href="Homepage.php">Homepage</a></li>
            <li><a href="library.php">Library</a></li>
            <li><a href="Explore.php">Explore</a></li>
        </ul>
    </nav>
<?php
$conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['add_to_library'])) {
        $book_id = $_POST['book_id'];
        $name = $_POST['name'];
        $author = $_POST['author'];

        $insertquery = "INSERT INTO recommendation (User_ID, Book_ID, Name, Author) VALUES ('" . $_SESSION['User_ID'] . "', '$book_id', '$name', '$author')";
        if (mysqli_query($conn, $insertquery)) {
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $genre = $_POST["genre"];
        $ending = $_POST["ending"];
        $book_type = $_POST["book_type"] === "standalone" ? 0 : 1;
        $author = $_POST["favorite_author"];
        $favorite_book = $_POST["favorite_book"];
        $selectquery = "SELECT * FROM books WHERE 
        (Category LIKE '%$genre%' AND Ending LIKE '%$ending%') OR
        (Name LIKE '%$favorite_book%' AND Author LIKE '%$author%') OR
        (Author LIKE '%$author%' AND Category LIKE '%$genre%') OR
        (Author LIKE '%$author%' AND Ending LIKE '%$ending%') OR
        (Author LIKE '%$author%' AND IsSeries = $book_type) OR
        (Category LIKE '%$genre%' AND IsSeries = $book_type) OR
        (Ending LIKE '%$ending%' AND IsSeries = $book_type)
       ORDER BY  CASE   WHEN Category LIKE '%$genre%' THEN 1  ELSE 2 END, Name ASC";


        $result = mysqli_query($conn, $selectquery);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['recommendations'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
    }
}

if (isset($_SESSION['recommendations']) && count($_SESSION['recommendations']) > 0) {
    foreach ($_SESSION['recommendations'] as $row) {
        $book_id = $row['Book_ID'];

        echo "<div class='books'>";
        echo "<div class='bookimgcolumn'><img src='" . htmlspecialchars($row['photo_path']) . "' alt='Book Image' class='bookimg'></div>";
        echo "<div class='infocolumn'>" . htmlspecialchars($row['Name']) . "<br>";
        echo htmlspecialchars($row['Author']) . "<br>";
        echo htmlspecialchars($row['Category']) . "<br>";
        echo htmlspecialchars($row['Ending']) . "<br>";
        echo htmlspecialchars($row['Description']) . "<br>";
        echo "</div>";
        echo "<form method='post' class='addbtn'>
                <input type='hidden' name='name' value='" . htmlspecialchars($row['Name']) . "'>
                <input type='hidden' name='book_id' value='" . htmlspecialchars($book_id) . "'>
                <input type='hidden' name='author' value='" . htmlspecialchars($row['Author']) . "'>
                <button type='submit' name='add_to_library'>Add to Library</button>
              </form>";
        echo "</div>";
    }
}

mysqli_close($conn);
?>
    </body>
</html>
