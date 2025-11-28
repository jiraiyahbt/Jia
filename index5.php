<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Subjects</title>
</head>
<body style="margin:50px; background-color: #f7faff;">
    <h1 style="text-align:center;">SUBJECTS</h1>
    <div class="d-flex justify-content-start">
        <a class="btn btn-primary" href="create5.php">ADD SUBJECT</a>
    </div><br>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Subject ID</th>
                <th>Subject Name</th>
                <th>Teacher</th>
                <th>Schedule</th>
                <th>Room</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include 'config.php';
                $sql = "SELECT * FROM subjects";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['Subject_ID']}</td>";
                        echo "<td>{$row['Subject_Name']}</td>";
                        echo "<td>{$row['Teacher']}</td>";
                        echo "<td>{$row['Schedule']}</td>";
                        echo "<td>{$row['Room']}</td>";
                        echo "<td>
                            <a class='btn btn-warning btn-sm' href='edit5.php?id={$row['Subject_ID']}'>Edit</a>
                            <a class='btn btn-danger btn-sm' href='delete5.php?id={$row['Subject_ID']}' onclick=\"return confirm('Delete this subject?');\">Delete</a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No subjects found.</td></tr>";
                }
                mysqli_close($conn);
            ?>
        </tbody>
    </table>
</body>
</html>
