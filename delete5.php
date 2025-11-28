<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM subjects WHERE Subject_ID=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index5.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No subject selected.";
}
?>
