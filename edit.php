<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>No sibling selected.</div>";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM siblings WHERE Sibling_Order = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
} else {
    echo "<div class='alert alert-danger'>Sibling not found.</div>";
    exit;
}

if (isset($_POST['update'])) {
    $sibling_order = $_POST['sibling_order'];
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $birth_date = $_POST['birth_date'];

    $sql_update = "UPDATE siblings 
                   SET Last_Name='$last_name', 
                       First_Name='$first_name', 
                       Middle_Name='$middle_name', 
                       Birth_Date='$birth_date'
                   WHERE Sibling_Order='$sibling_order'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>
                alert('Sibling updated successfully!');
                window.location.href = '/JIAP1/index.php';
              </script>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sibling</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        body {
            color: white;
            background-image: url('image.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 50px;
        }

        .card {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 10px;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.3);
            border-color: white;
            box-shadow: none;
            color: white;
        }
    </style>
</head>
<body>
    <h1 class="text-center mb-4" style="color: black;">EDIT SIBLING</h1>

    <div class="container">
        <div class="card shadow p-4">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="sibling_order" class="form-label">Sibling Order</label>
                    <input type="text" class="form-control" id="sibling_order" name="sibling_order" value="<?php echo $row['Sibling_Order']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $row['Last_Name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $row['First_Name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name" value="<?php echo $row['Middle_Name']; ?>">
                </div>

                <div class="mb-3">
                    <label for="birth_date" class="form-label">Birth Date</label>
                    <input type="text" class="form-control" id="birth_date" name="birth_date" value="<?php echo $row['Birth_Date']; ?>" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="create.php" class="btn btn-secondary">Back</a>
                    <button type="submit" name="update" class="btn btn-warning">Update Sibling</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>