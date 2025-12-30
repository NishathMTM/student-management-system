<?php
include '../database.php';
$delete_id = $_GET['delete_id'];
$sql = "DELETE FROM enrollments WHERE id=$delete_id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location: show_enrollment.php');
} else {
    echo "Error: " . mysqli_error($conn);
}
?>