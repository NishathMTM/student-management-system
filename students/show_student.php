<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Students List</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <h2>Students List</h2>
         <a href="add_student.php" class="btn btn-success mb-3">Add New Student</a>
         <a href="../index.php" class="btn btn-secondary mb-3">Back to Home</a>
         
         <table class="table table-bordered">
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Actions</th>
               </tr>
            </thead>
            <tbody>
               <?php
               include '../database.php';
               $sql = "SELECT * FROM students";
               $result = mysqli_query($conn, $sql);
               
               if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                     echo "<tr>
                     <td>{$row['student_id']}</td>
                     <td>{$row['full_name']}</td>
                     <td>{$row['email']}</td>
                     <td>{$row['phone']}</td>
                     <td>
                        <a href='edit_student.php?id={$row['student_id']}' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='delete_student.php?delete_id={$row['student_id']}' class='btn btn-danger btn-sm'>Delete</a>
                     </td>
                     </tr>";
                  }
               } else {
                  echo "<tr><td colspan='5'>No students found</td></tr>";
               }
               ?>
            </tbody>
         </table>
      </div>
   </main>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>