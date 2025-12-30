<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Student</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include '../database.php';
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE student_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update_student'])) {
   $full_name = $_POST['full_name'];
   $email = $_POST['email'];
   $phone = $_POST['phone'];
   
   $update_sql = "UPDATE students SET full_name='$full_name', email='$email', phone='$phone' WHERE student_id=$id";
   $update_result = mysqli_query($conn, $update_sql);
   
   if ($update_result) {
      header('Location: show_student.php');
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
                     <h4>Edit Student</h4>
                  </div>
                  <div class="card-body">

                     <form method="POST">
                        <div class="mb-3">
                           <label for="full_name" class="form-label">Full Name</label>
                           <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="email" class="form-label">Email</label>
                           <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="phone" class="form-label">Phone</label>
                           <input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="update_student" class="btn btn-primary">Update Student</button>
                           <a href="show_student.php" class="btn btn-secondary">Cancel</a>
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