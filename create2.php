<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];

    $sql = "INSERT INTO friends (name, age, contact_number, address)
            VALUES ('$name', '$age', '$contact_number', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('New friend added successfully!');
                window.location.href = 'index2.php';
              </script>";
        exit();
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
    <title>Add Friend</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        body {
            color: white;
            background-color: #9ad29aff;
            margin: 50px;
            font-family: Arial, sans-serif;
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

        .btn-custom {
            background-color: #a56061ff;
            border: none;
            color: white;
        }

        .btn-custom:hover {
            background-color: #944b4cff;
        }

        .btn-secondary {
            background-color: #7d6c6eff;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #6a5a5cff;
        }
    </style>
</head>
<body>
    <h1 class="text-center mb-4" style="color: black;">ADD NEW FRIEND</h1>

    <div class="container">
        <div class="card shadow p-4">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" class="form-control" id="age" name="age" placeholder="Enter age" required>
                </div>

                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" class="form-control" id="contact_number" name="contact_number" placeholder="Enter contact number">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Enter address" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index2.php" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-custom">Add Friend</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
