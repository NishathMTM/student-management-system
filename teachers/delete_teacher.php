<?php
include '../database.php';
$delete_id = $_GET['delete_id'];
$sql = "DELETE FROM teachers WHERE teacher_id=$delete_id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location: show_teacher.php');
} else {
    echo "Error: " . mysqli_error($conn);
}
?>