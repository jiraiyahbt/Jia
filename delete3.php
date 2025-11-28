<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM pets WHERE Pet_ID='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index3.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
