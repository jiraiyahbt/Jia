<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_name = $_POST['pet_name'];
    $type = $_POST['type'];
    $breed = $_POST['breed'];
    $birth_date = $_POST['birth_date'];

    $sql = "INSERT INTO pets (Pet_Name, Type, Breed, Birth_Date)
            VALUES ('$pet_name', '$type', '$breed', '$birth_date')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index3.php");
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
    <title>Add Pet</title>
</head>
<body style="margin: 50px;">
    <h1>Add Pet</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Pet Name</label>
            <input type="text" name="pet_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type (e.g. Dog, Cat)</label>
            <input type="text" name="type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Breed</label>
            <input type="text" name="breed" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Birth Date</label>
            <input type="date" name="birth_date" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Add Pet</button>
        <a href="index3.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
