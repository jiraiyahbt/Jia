
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <title>Wattpad Stories</title>
</head>
<body style="margin:50px; background-color: #d7f195ff;">
    <h1 style="text-align:center;">WATTPAD STORIES</h1>
    <div class="d-flex justify-content-start">
        <a class="btn btn-primary" href="create4.php">ADD STORY</a>
    </div><br>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Story ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include 'config.php';
                $sql = "SELECT * FROM wattpadstories";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['Story_ID']}</td>";
                        echo "<td>{$row['Title']}</td>";
                        echo "<td>{$row['Author']}</td>";
                        echo "<td>{$row['Genre']}</td>";
                        echo "<td>{$row['Status']}</td>";
                        echo "<td>
                            <a class='btn btn-warning btn-sm' href='edit4.php?id={$row['Story_ID']}'>Edit</a>
                            <a class='btn btn-danger btn-sm' href='delete4.php?id={$row['Story_ID']}' onclick=\"return confirm('Delete this story?');\">Delete</a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No stories found.</td></tr>";
                }
                mysqli_close($conn);
            ?>
        </tbody>
    </table>
</body>
</html>
