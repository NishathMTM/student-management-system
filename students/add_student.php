<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Student</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="card">
                  <div class="card-header">
                     <h4>Add New Student</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="full_name" class="form-label">Full Name</label>
                           <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="email" class="form-label">Email</label>
                           <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="phone" class="form-label">Phone</label>
                           <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="save_student" class="btn btn-primary">Save Student</button>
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


// Handle form submission and insert data into the database
if (isset($_POST['save_student'])) {
   $full_name = $_POST['full_name'];
   $email = $_POST['email'];
   $phone = $_POST['phone'];

   $sql = "INSERT INTO students (full_name, email, phone) VALUES ('$full_name', '$email', '$phone')";
   $result = mysqli_query($conn, $sql);

   if ($result) {
      header('Location: show_student.php');
   } else {
      echo "Error: " . mysqli_error($conn);
   }
}
?>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>