<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Books</title>
    <link rel="icon" href="icon.png" sizes="64x64" type="image/png">
    <link rel="stylesheet" href="recommendation.css">
    <style>
        ul{
                padding-left: 50vw;
            }
            input{
                margin:3rem;
                width: 15rem;
            }
    </style>
</head>
<body>
<nav>
    <form action="Explore.php" method="post" class="searchbtn">
        <input type="text" name="search" placeholder="Search book name or author">
    </form>
    <ul>
        <li><a href="Homepage.php">Homepage</a></li>
        <li><a href="quiz.php">Quiz</a></li>
        <li><a href="library.php">Library</a></li>
    </ul>
</nav>

<?php
$conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");

if (!$conn) {
    die("<p>Error: Unable to connect to database.</p>");
}
if (isset($_POST['add_to_library'])) {
    $book_id = $_POST['book_id'];
    $name = $_POST['name'];
    $author = $_POST['author'];

    $insertquery = "INSERT INTO recommendation (User_ID, Book_ID, Name, Author) VALUES ('" . $_SESSION['User_ID'] . "', '$book_id', '$name', '$author')";
    if (mysqli_query($conn, $insertquery)) {
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
$search = isset($_POST['search']) ? $_POST['search'] : '';

if (!empty($search)) {
    $selectquery = "SELECT * FROM books WHERE Name LIKE '%$search%' OR Author LIKE '%$search%'";
} else {
    $selectquery = "SELECT * FROM books";
}

$result = mysqli_query($conn, $selectquery);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $book_id = htmlspecialchars($row['Book_ID']);

        echo "<div class='books'>";
        echo "<div class='bookimgcolumn'><img src='" . htmlspecialchars($row['photo_path']) . "' alt='Book Image' class='bookimg'></div>";
        echo "<div class='infocolumn'>";
        echo  htmlspecialchars($row['Name']) . "<br>";
        echo "Author: " . htmlspecialchars($row['Author']) . "<br>";
        echo "Category: " . htmlspecialchars($row['Category']) . "<br>";
        echo "Ending: " . htmlspecialchars($row['Ending']) . "<br>";
        echo "Description: " . htmlspecialchars($row['Description']) . "<br>";
        echo "</div>";
        echo "<form method='post' class='addbtn'>
                <input type='hidden' name='name' value='" . htmlspecialchars($row['Name']) . "'>
                <input type='hidden' name='book_id' value='" . htmlspecialchars($book_id) . "'>
                <input type='hidden' name='author' value='" . htmlspecialchars($row['Author']) . "'>
                <button type='submit' name='add_to_library'>Add to Library</button>
              </form>";
        echo "</div>";
    }
} else {
    echo "<p>No books found.</p>";
}

mysqli_close($conn);
?>
</body>
</html>
