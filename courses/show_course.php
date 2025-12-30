<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Courses List</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <h2>Courses List</h2>
         <a href="add_course.php" class="btn btn-success mb-3">Add New Course</a>
         <a href="../index.php" class="btn btn-secondary mb-3">Back to Home</a>
         
         <table class="table table-bordered">
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Course Name</th>
                  <th>Description</th>
                  <th>Actions</th>
               </tr>
            </thead>
            <tbody>
               <?php
               include '../database.php';
               $sql = "SELECT * FROM courses";
               $result = mysqli_query($conn, $sql);
               
               if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                     echo "<tr>
                     <td>{$row['course_id']}</td>
                     <td>{$row['course_name']}</td>
                     <td>{$row['description']}</td>
                     <td>
                        <a href='edit_course.php?id={$row['course_id']}' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='delete_course.php?delete_id={$row['course_id']}' class='btn btn-danger btn-sm'>Delete</a>
                     </td>
                     </tr>";
                  }
               } else {
                  echo "<tr><td colspan='4'>No courses found</td></tr>";
               }
               ?>
            </tbody>
         </table>
      </div>
   </main>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>