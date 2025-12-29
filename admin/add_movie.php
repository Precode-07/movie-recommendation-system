<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
</head>
<body>

<h2>Add Movie</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Movie Title" required><br><br>

    <select name="genre" required>
        <option value="">Select Genre</option>
        <option value="Action">Action</option>
        <option value="Drama">Drama</option>
        <option value="Comedy">Comedy</option>
        <option value="Horror">Horror</option>
        <option value="Romance">Romance</option>
    </select><br><br>

    <textarea name="description" placeholder="Movie Description" required></textarea><br><br>

    <input type="number" name="release_year" placeholder="Release Year" required><br><br>

    <button type="submit" name="add_movie">Add Movie</button>
</form>

</body>
</html>
<?php
session_start();
include '../config/db.php';

if (isset($_POST['add_movie'])) {

    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $description = $_POST['description'];
    $year = $_POST['release_year'];

    $query = "INSERT INTO movies (title, genre, description, release_year)
              VALUES ('$title', '$genre', '$description', '$year')";

    if (mysqli_query($conn, $query)) {
        echo "Movie added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
