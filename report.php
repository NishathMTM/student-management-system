<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Student Report</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <h2>Student Enrollment Report</h2>
         <a href="index.php" class="btn btn-secondary mb-3">Back to Home</a>
         
         <table class="table table-bordered">
            <thead>
               <tr>
                  <th>Student ID</th>
                  <th>Student Name</th>
                  <th>Course Name</th>
                  <th>Course Description</th>
                  <th>Teacher Name</th>
                  <th>Enrollment Date</th>
               </tr>
            </thead>
            <tbody>
               <?php
               include 'database.php';
               
               // Using INNER JOIN
               $sql = "SELECT 
                        students.student_id,
                        students.full_name as student_name,
                        courses.course_name,
                        courses.description,
                        teachers.full_name as teacher_name,
                        enrollments.enrollment_date
                      FROM students
                      INNER JOIN enrollments ON students.student_id = enrollments.student_id
                      INNER JOIN courses ON enrollments.course_id = courses.course_id
                      LEFT JOIN teacher_courses ON courses.course_id = teacher_courses.course_id
                      LEFT JOIN teachers ON teacher_courses.teacher_id = teachers.teacher_id
                      ORDER BY students.student_id, courses.course_name";
               
               $result = mysqli_query($conn, $sql);
               
               if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                     echo "<tr>
                     <td>{$row['student_id']}</td>
                     <td>{$row['student_name']}</td>
                     <td>{$row['course_name']}</td>
                     <td>{$row['description']}</td>
                     <td>{$row['teacher_name']}</td>
                     <td>{$row['enrollment_date']}</td>
                     </tr>";
                  }
               } else {
                  echo "<tr><td colspan='6'>No enrollments found</td></tr>";
               }
               ?>
            </tbody>
         </table>
      </div>
   </main>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>