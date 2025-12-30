<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Course</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include '../database.php';
$id = $_GET['id'];
$sql = "SELECT * FROM courses WHERE course_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update_course'])) {
   $course_name = $_POST['course_name'];
   $description = $_POST['description'];
   
   $update_sql = "UPDATE courses SET course_name='$course_name', description='$description' WHERE course_id=$id";
   $update_result = mysqli_query($conn, $update_sql);
   
   if ($update_result) {
      header('Location: show_course.php');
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
                     <h4>Edit Course</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="course_name" class="form-label">Course Name</label>
                           <input type="text" name="course_name" value="<?php echo $row['course_name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="description" class="form-label">Description</label>
                           <textarea name="description" class="form-control" rows="3" required><?php echo $row['description']; ?></textarea>
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="update_course" class="btn btn-primary">Update Course</button>
                           <a href="show_course.php" class="btn btn-secondary">Cancel</a>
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