<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $status = $_POST['status'];

    $sql = "INSERT INTO wattpadstories (Title, Author, Genre, Status)
            VALUES ('$title', '$author', '$genre', '$status')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index4.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Add Story</title>
</head>
<body style="margin:50px;">
    <h1>Add Story</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status (e.g. Ongoing, Completed)</label>
            <input type="text" name="status" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Add</button>
        <a href="index4.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
