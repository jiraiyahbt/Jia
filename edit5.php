<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("No subject selected.");
}
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_name = $_POST['subject_name'];
    $teacher = $_POST['teacher'];
    $schedule = $_POST['schedule'];
    $room = $_POST['room'];

    $sql = "UPDATE subjects 
            SET Subject_Name='$subject_name', Teacher='$teacher', Schedule='$schedule', Room='$room'
            WHERE Subject_ID=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index5.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM subjects WHERE Subject_ID=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Edit Subject</title>
</head>
<body style="margin:50px;">
    <h2>Edit Subject</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Subject Name</label>
            <input type="text" name="subject_name" class="form-control" value="<?= $row['Subject_Name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <input type="text" name="teacher" class="form-control" value="<?= $row['Teacher'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Schedule</label>
            <input type="text" name="schedule" class="form-control" value="<?= $row['Schedule'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Room</label>
            <input type="text" name="room" class="form-control" value="<?= $row['Room'] ?>">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index5.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
