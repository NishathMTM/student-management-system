<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Enrollments List</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <h2>Enrollments List</h2>
         <a href="add_enrollment.php" class="btn btn-success mb-3">Add New Enrollment</a>
         <a href="../index.php" class="btn btn-secondary mb-3">Back to Home</a>
         
         <table class="table table-bordered">
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Student Name</th>
                  <th>Course Name</th>
                  <th>Enrollment Date</th>
                  <th>Actions</th>
               </tr>
            </thead>
            <tbody>
               <?php
               include '../database.php';
               // Using INNER JOIN to get student and course names
               $sql = "SELECT e.id, s.full_name as student_name, c.course_name, e.enrollment_date 
                       FROM enrollments e
                       INNER JOIN students s ON e.student_id = s.student_id
                       INNER JOIN courses c ON e.course_id = c.course_id
                       ORDER BY e.enrollment_date DESC";
               $result = mysqli_query($conn, $sql);
               
               if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                     echo "<tr>
                     <td>{$row['id']}</td>
                     <td>{$row['student_name']}</td>
                     <td>{$row['course_name']}</td>
                     <td>{$row['enrollment_date']}</td>
                     <td>
                        <a href='edit_enrollment.php?id={$row['id']}' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='delete_enrollment.php?delete_id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                     </td>
                     </tr>";
                  }
               } else {
                  echo "<tr><td colspan='5'>No enrollments found</td></tr>";
               }
               ?>
            </tbody>
         </table>
      </div>
   </main>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>