<?php 
session_start();
if (!isset($_SESSION['signed_up']) || $_SESSION['signed_up'] !== true) {
    header("Location: sign_up.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Preferences Survey</title>
    <link rel="icon" href="icon.png" sizes="64x64" type="image/png">

 <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color:#F5F5DC;
    color: #442d1d;
    line-height: 1.6;
}

.container {
  
  max-width: 50rem;
  margin: 2rem auto;
  padding: 0 1rem;
}

.survey-form {
    background-color: #e8d1a7;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

h1 {
    color: #ad4315;
    text-align: center;
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color:#442d1d;
    font-weight: 600;
}

select, input[type="text"] {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #9D9167;
    border-radius: 5px;
    font-size: 1rem;
}


.radio-group {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.radio-group label {
    margin-bottom: 0;
    font-weight: normal;
}

button {
    background-color:#e8d1a7;
    color:#442d1d;
    padding: 1rem 2rem;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    width: 100%;
   
}

button:hover {
    color: #9D9167;
    background-color: #442d1d;
}

textarea {
    resize: vertical;
    min-height: 100px;
}


</style>
</head>
<body>
    <div class="container">
        <form class="survey-form" method="post" action="recommendation.php">
            <h1>Book Preferences Survey</h1>
            <div class="form-group">
            <p>Favorite Book Category</p>
            <label for="genre">Favorite Book Category</label>
                    <select id="genre" name="genre"required>
                        <option value="fiction">Fiction</option>
                        <option value="non-fiction">Non-Fiction</option>
                        <option value="fantasy">Fantasy</option>
                        <option value="romance">Romance</option>
                        <option value="mystery">Mystery</option>
                        <option value="sci-fi">Sci-Fi</option>
                        <option value="science">Science</option>
                        <option value="historical">Historical</option>
                        <option value="historical">Thriller</option>
                        <option value="historical">Philosophy</option>
                        <option value="historical">Self-help</option>


                    </select>

            <div class="form-group">
                <p>What kind of ending do you enjoy most?</p>
                <div class="radio-group">
                    <input type="checkbox" id="happy" name="ending" value="happy" checked>
                    <label for="happy">Happy</label>

                    <input type="checkbox" id="open-ended" name="ending" value="open-ended">
                    <label for="open-ended">Open-ended</label>

                    <input type="checkbox" id="bittersweet" name="ending" value="bittersweet">
                    <label for="bittersweet">Bittersweet</label>

                    <input type="checkbox" id="cliffhanger" name="ending" value="cliffhanger">
                    <label for="cliffhanger">Cliffhanger</label>
                </div>
            </div>

            <div class="form-group">
                <p>Do you prefer standalone books or series?</p>
                <div class="radio-group">
                    <input type="radio" id="standalone" name="book_type" value="standalone" checked>
                    <label for="standalone">Standalone</label>

                    <input type="radio" id="series" name="book_type" value="series">
                    <label for="series">Series</label>
                </div>
            </div>

            <div class="form-group">
                <label for="favorite-author">Favorite Author</label>
                <input type="text" id="favorite-author" name="favorite_author" placeholder="Who is your favorite author?">
            </div>

            <div class="form-group">
                <label for="favorite-book">What's your all-time favorite book?</label>
                <input type="text" id="favorite-book" name="favorite_book">
            </div>

           <a href=""><button type="submit">See recommendation</button></a> 
        </form>
    </div>
</body>
</html>