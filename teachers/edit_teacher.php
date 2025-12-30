<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Teacher</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include '../database.php';
$id = $_GET['id'];
$sql = "SELECT * FROM teachers WHERE teacher_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update_teacher'])) {
   $full_name = $_POST['full_name'];
   $phone = $_POST['phone'];
   
   $update_sql = "UPDATE teachers SET full_name='$full_name', phone='$phone' WHERE teacher_id=$id";
   $update_result = mysqli_query($conn, $update_sql);
   
   if ($update_result) {
      header('Location: show_teacher.php');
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
                     <h4>Edit Teacher</h4>
                  </div>
                  <div class="card-body">
                     <form method="POST">
                        <div class="mb-3">
                           <label for="full_name" class="form-label">Full Name</label>
                           <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <label for="phone" class="form-label">Phone</label>
                           <input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                           <button type="submit" name="update_teacher" class="btn btn-primary">Update Teacher</button>
                           <a href="show_teacher.php" class="btn btn-secondary">Cancel</a>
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