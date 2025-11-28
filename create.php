<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $birth_date = $_POST['birth_date'];

    $sql = "INSERT INTO siblings (Last_Name, First_Name, Middle_Name, Birth_Date)
            VALUES ('$last_name', '$first_name', '$middle_name', '$birth_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('New sibling added successfully!');
                window.location.href = 'index.php';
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
    <title>Add Sibling</title>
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
    <h1 class="text-center mb-4" style="color: black;">ADD NEW SIBLING</h1>

    <div class="container">
        <div class="card shadow p-4">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter last name" required>
                </div>

                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter first name" required>
                </div>

                <div class="mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter middle name (optional)">
                </div>

                <div class="mb-3">
                    <label for="birth_date" class="form-label">Birth Date</label>
                    <input type="date" class="form-control" id="birth_date" name="birth_date" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-custom">Add Sibling</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
