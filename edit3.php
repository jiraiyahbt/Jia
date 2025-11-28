<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "No pet selected.";
    exit;
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_name = $_POST['pet_name'];
    $type = $_POST['type'];
    $breed = $_POST['breed'];
    $birth_date = $_POST['birth_date'];

    $sql = "UPDATE pets SET 
            Pet_Name='$pet_name', 
            Type='$type', 
            Breed='$breed', 
            Birth_Date='$birth_date'
            WHERE Pet_ID='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index3.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM pets WHERE Pet_ID='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Edit Pet</title>
</head>
<body style="margin: 50px;">
    <h1>Edit Pet</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Pet Name</label>
            <input type="text" name="pet_name" class="form-control" value="<?php echo $row['Pet_Name']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="type" class="form-control" value="<?php echo $row['Type']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Breed</label>
            <input type="text" name="breed" class="form-control" value="<?php echo $row['Breed']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Birth Date</label>
            <input type="date" name="birth_date" class="form-control" value="<?php echo $row['Birth_Date']; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index3.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</ht
