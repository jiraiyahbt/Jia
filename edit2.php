<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>No friend selected.</div>";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM friends WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];

    $update = "UPDATE friends SET 
               name='$name', age='$age', contact_number='$contact_number', address='$address'
               WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        header("Location: index2.php?message=updated");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Friend</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; background-color: #b96e6eff; }
        .container { width: 50%; margin: auto; background-color: #403f40ff; color: white;
                     padding: 20px; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0,0,0,0.2);}
        input[type="text"], input[type="number"] {
            width: 90%; padding: 10px; margin: 8px 0; border: none; border-radius: 5px;
        }
        button, a { padding: 10px 15px; border: none; border-radius: 5px;
                    text-decoration: none; color: white; background-color: #753840ff; cursor: pointer; }
        a { background-color: #b14860ff; }
    </style>
</head>
<body>
    <h2>EDIT FRIEND</h2>
    <div class="container">
        <form method="POST" action="">
            <label>Name</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required><br>

            <label>Age</label><br>
            <input type="number" name="age" value="<?= $row['age'] ?>" required><br>

            <label>Contact Number</label><br>
            <input type="text" name="contact_number" value="<?= htmlspecialchars($row['contact_number']) ?>"><br>

            <label>Address</label><br>
            <input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>" required><br>

            <a href="index2.php">Back</a>
            <button type="submit">Update Friend</button>
        </form>
    </div>
</body>
</html>
