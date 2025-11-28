<?php
include 'config.php';
$sql = "SELECT * FROM friends";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Friends List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>My Friends</h2>
<a href="create2.php" class="btn btn-success mb-3">Add Friend</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Contact Number</th>
        <th>Address</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['age'] ?></td>
        <td><?= htmlspecialchars($row['contact_number']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td>
            <a href="edit2.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="delete2.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this friend?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
