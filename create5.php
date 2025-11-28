<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_name = $_POST['subject_name'];
    $teacher = $_POST['teacher'];
    $schedule = $_POST['schedule'];
    $room = $_POST['room'];

    $sql = "INSERT INTO subjects (Subject_Name, Teacher, Schedule, Room)
            VALUES ('$subject_name', '$teacher', '$schedule', '$room')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index5.php");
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
    <title>Add Subject</title>
</head>
<body style="margin:50px;">
    <h2>Add New Subject</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Subject Name</label>
            <input type="text" name="subject_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <input type="text" name="teacher" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Schedule</label>
            <input type="text" name="schedule" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Room</label>
            <input type="text" name="room" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="index5.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
