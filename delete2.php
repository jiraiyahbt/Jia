<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM friends WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index2.php?message=deleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No ID provided.";
}
?>
