<?php
include 'config.php';
if (!isset($_GET['id'])) { echo "No story selected."; exit; }
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $status = $_POST['status'];

    $sql = "UPDATE wattpadstories SET Title='$title', Author='$author', Genre='$genre', Status='$status' WHERE Story_ID='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: index4.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
$result = mysqli_query($conn, "SELECT * FROM wattpadstories WHERE Story_ID='$id'");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Edit Story</title>
</head>
<body style="margin:50px;">
    <h1>Edit Story</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo $row['Title']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="<?php echo $row['Author']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" value="<?php echo $row['Genre']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <input type="text" name="status" class="form-control" value="<?php echo $row['Status']; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index4.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
