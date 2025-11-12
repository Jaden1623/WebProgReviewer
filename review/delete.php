<?php
include 'db/db_conn.php';

// Check if ID is provided
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM student WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to index after delete
        header("location:index.php?message=deleted");
        exit;
    } else {
        echo "Error deleting record:" . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>