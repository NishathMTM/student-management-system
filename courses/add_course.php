<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Course</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Add New Course</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="course_name" class="form-label">Course Name</label>
                           <input type="text" name="course_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="description" class="form-label">Description</label>
                           <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="save_course" class="btn btn-primary">Save Course</button>
                           <a href="../index.php" class="btn btn-secondary">Back to Home</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>

<?php
include '../database.php';

if (isset($_POST['save_course'])) {
   $course_name = $_POST['course_name'];
   $description = $_POST['description'];

   $sql = "INSERT INTO courses (course_name, description) VALUES ('$course_name', '$description')";
   $result = mysqli_query($conn, $sql);

   if ($result) {
      header('Location: show_course.php');
   } else {
      echo "Error: " . mysqli_error($conn);
   }
}
?>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>