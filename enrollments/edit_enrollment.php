<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Enrollment</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include '../database.php';
$id = $_GET['id'];
$sql = "SELECT * FROM enrollments WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update_enrollment'])) {
   $student_id = $_POST['student_id'];
   $course_id = $_POST['course_id'];
   $enrollment_date = $_POST['enrollment_date'];
   
   $update_sql = "UPDATE enrollments SET student_id='$student_id', course_id='$course_id', enrollment_date='$enrollment_date' WHERE id=$id";
   $update_result = mysqli_query($conn, $update_sql);
   
   if ($update_result) {
      header('Location: show_enrollment.php');
   } else {
      echo "Error: " . mysqli_error($conn);
   }
}
?>
   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Edit Enrollment</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="student_id" class="form-label">Student</label>
                           <select name="student_id" class="form-control" required>
                              <option value="">Select Student</option>
                              <?php
                              $sql_students = "SELECT * FROM students";
                              $result_students = mysqli_query($conn, $sql_students);
                              while($student = mysqli_fetch_assoc($result_students)) {
                                 $selected = ($student['student_id'] == $row['student_id']) ? 'selected' : '';
                                 echo "<option value='{$student['student_id']}' $selected>{$student['full_name']}</option>";
                              }
                              ?>
                           </select>
                        </div>
                        <div class="mb-3">
                           <label for="course_id" class="form-label">Course</label>
                           <select name="course_id" class="form-control" required>
                              <option value="">Select Course</option>
                              <?php
                              $sql_courses = "SELECT * FROM courses";
                              $result_courses = mysqli_query($conn, $sql_courses);
                              while($course = mysqli_fetch_assoc($result_courses)) {
                                 $selected = ($course['course_id'] == $row['course_id']) ? 'selected' : '';
                                 echo "<option value='{$course['course_id']}' $selected>{$course['course_name']}</option>";
                              }
                              ?>
                           </select>
                        </div>
                        <div class="mb-3">
                           <label for="enrollment_date" class="form-label">Enrollment Date</label>
                           <input type="date" name="enrollment_date" value="<?php echo $row['enrollment_date']; ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="update_enrollment" class="btn btn-primary">Update Enrollment</button>
                           <a href="show_enrollment.php" class="btn btn-secondary">Cancel</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>