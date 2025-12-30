<?php
include '../database.php';
$delete_id = $_GET['delete_id'];
$sql = "DELETE FROM teacher_courses WHERE id=$delete_id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location: teacher_course.php');
} else {
    echo "Error: " . mysqli_error($conn);
}
?>