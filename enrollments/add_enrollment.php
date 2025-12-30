<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Enroll Student</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Enroll Student in Course</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="student_id" class="form-label">Student</label>
                           <select name="student_id" class="form-control" required>
                              <option value="">Select Student</option>
                              <?php
                              include '../database.php';
                              $sql = "SELECT * FROM students";
                              $result = mysqli_query($conn, $sql);
                              while($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='{$row['student_id']}'>{$row['full_name']}</option>";
                              }
                              ?>
                           </select>
                        </div>
                        <div class="mb-3">
                           <label for="course_id" class="form-label">Course</label>
                           <select name="course_id" class="form-control" required>
                              <option value="">Select Course</option>
                              <?php
                              $sql = "SELECT * FROM courses";
                              $result = mysqli_query($conn, $sql);
                              while($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
                              }
                              ?>
                           </select>
                        </div>
                        <div class="mb-3">
                           <label for="enrollment_date" class="form-label">Enrollment Date</label>
                           <input type="date" name="enrollment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="save_enrollment" class="btn btn-primary">Enroll Student</button>
                           <a href="index.php" class="btn btn-secondary">Back to Home</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>

<?php
if (isset($_POST['save_enrollment'])) {
   $student_id = $_POST['student_id'];
   $course_id = $_POST['course_id'];
   $enrollment_date = $_POST['enrollment_date'];
   
   $sql = "INSERT INTO enrollments (student_id, course_id, enrollment_date) 
           VALUES ('$student_id', '$course_id', '$enrollment_date')";
   $result = mysqli_query($conn, $sql);
   
   if ($result) {
      header('Location: show_enrollment.php');
   } else {
      echo "Error: " . mysqli_error($conn);
   }
}
?>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>