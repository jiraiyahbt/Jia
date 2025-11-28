<?php
include 'config.php';
$sql = "SELECT * FROM siblings";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Siblings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body style="margin:50px; background-color: #fff3fc;">
    <h1 style="text-align:center;">SIBLINGS</h1>

    <div class="d-flex justify-content-start">
        <a class="btn btn-primary" href="create.php">ADD SIBLING</a>
    </div><br>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Sibling Order</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Birth Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['Sibling_Order'] ?></td>
                        <td><?= $row['Last_Name'] ?></td>
                        <td><?= $row['First_Name'] ?></td>
                        <td><?= $row['Middle_Name'] ?></td>
                        <td><?= $row['Birth_Date'] ?></td>
                        <td>
                            <a class="btn btn-warning btn-sm" href="edit.php?id=<?= $row['Sibling_Order'] ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['Sibling_Order'] ?>" onclick="return confirm('Are you sure you want to delete this sibling?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No siblings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
