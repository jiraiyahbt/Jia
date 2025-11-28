<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PETS</title>
</head>
<body style="margin: 50px;">

    <h1 style="text-align: center;">PETS</h1>

    <div class="d-flex justify-content-start">
        <a class="btn btn-primary" href="create3.php" role="button">ADD PET</a>
    </div>

    <br>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Pet ID</th>
                <th>Pet Name</th>
                <th>Type</th>
                <th>Breed</th>
                <th>Birth Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include 'config.php';
                $sql = "SELECT * FROM pets";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['Pet_ID'] . "</td>";
                        echo "<td>" . $row['Pet_Name'] . "</td>";
                        echo "<td>" . $row['Type'] . "</td>";
                        echo "<td>" . $row['Breed'] . "</td>";
                        echo "<td>" . $row['Birth_Date'] . "</td>";
                        echo "<td>
                                <a class='btn btn-warning btn-sm' href='edit3.php?id=" . $row['Pet_ID'] . "'>Edit</a>
                                <a class='btn btn-danger btn-sm' href='delete3.php?id=" . $row['Pet_ID'] . "' onclick=\"return confirm('Are you sure you want to delete this pet?');\">Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No pets found</td></tr>";
                }

                mysqli_close($conn);
            ?>
        </tbody>
    </table>

</body>
</html>
