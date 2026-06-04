/*change password*/     


/*library page */ 
<?php 
session_start();
if (!isset($_SESSION['signed_up']) || $_SESSION['signed_up'] !== true) {
    // Redirect to the sign-up page
    header("Location: sign_up.php");
    exit();
}

?>
<html>
    <head>  
        <link rel="stylesheet" href="recommendation.css">
        <title>library</title>
        <link rel="icon" href="icon.png" sizes="64x64" type="image/png">
    </head>
        <body>
        <script>
        const links = document.querySelectorAll('.addbtn');

        links.forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();
            });
        });
        </script>
        <nav>
    <ul>
    <li><a href="http://localhost/the_lost_chapter/Homepage.php">Homepage</a></li>
    <li><a href="http://localhost/the_lost_chapter/quiz.php">Quiz</a></li>
    <li><a href="http://localhost/the_lost_chapter/Explore.php">Explore</a></li>


    </ul>
  </nav>
 <?php
  $conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");
       
    if (isset($_POST['remove_from_library'])) {
        $book_id = $_POST['book_id'];
        $name = $_POST['name'];
        $author = $_POST['author'];

        $deletequery = "DELETE from recommendation WHERE Book_ID='$book_id' AND user_ID = '" . $_SESSION['User_ID'] . "';";
         mysqli_query($conn, $deletequery);
        }  
        else{
            $selectquery = "SELECT * FROM recommendation 
            JOIN books ON recommendation.Book_ID = books.Book_ID 
            WHERE user_ID = '" . $_SESSION['User_ID'] . "';";

         $result = mysqli_query($conn,$selectquery);
         
        if (mysqli_num_rows($result) > 0) {
            
            while ($row = mysqli_fetch_array($result)) {
                $book_id = $row['Book_ID'];

                echo "<div class='books'>";
                echo "<div class='bookimgcolumn'><img src='" . htmlspecialchars($row['photo_path']) . "' alt='Book Image' class='bookimg'></div>";
                echo "<div class='infocolumn'>" . htmlspecialchars($row['Name']) . "<br>";
                echo htmlspecialchars($row['Author']) . "<br>";
                echo htmlspecialchars($row['Category']) . "<br>";
                echo htmlspecialchars($row['Ending']) . "<br>";
                echo htmlspecialchars($row['Description']) . "<br>";
                if (!empty($row['pdf_path'])) {
                    echo "<button name='read' class='read'><a href='" . htmlspecialchars($row['pdf_path']) . "' target='_blank'>
                    <img src='img/download.png' style='width: 32px;margin-bottom: -6rem;margin-left:-90rem'></a>";
                } 
                echo "</div>";
                    echo "<form method='post' action='library.php' class='removebtn'>
                    <input type='hidden' name='name' value='" . htmlspecialchars($row['Name']) . "'>
                    <input type='hidden' name='book_id' value='" . htmlspecialchars($book_id) . "'>
                    <input type='hidden' name='author' value='" . htmlspecialchars($row['Author']) . "'>
                    <button type='submit' name='remove_from_library'><img src='img/remove.png' style='width: 25px;margin-top: 1rem;margin-left: 9rem;'></button>
                    </form></div>";
               
            }
        } else {
            echo "<p>No Books found.</p>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
 ?>
        </body>
</html>