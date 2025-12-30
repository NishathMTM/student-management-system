<?php
include '../database.php';
$delete_id = $_GET['delete_id'];
$sql = "DELETE FROM courses WHERE course_id=$delete_id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location: show_course.php');
} else {
    echo "Error: " . mysqli_error($conn);
}
?>