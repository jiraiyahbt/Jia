<?php
include 'config.php';

if (isset($_GET['id'])) {
    $sibling_id = $_GET['id'];

    $sql = "DELETE FROM siblings WHERE Sibling_Order = '$sibling_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?message=deleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No ID provided.";
}
?>
