<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Teacher-Course Assignment</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <main>
      <div class="container mt-5">
         <h2>Teacher-Course Assignment</h2>
         <a href="../index.php" class="btn btn-secondary mb-3">Back to Home</a>
         
         <!-- Form to assign teacher to course -->
         <div class="card mb-4">
            <div class="card-header">
               <h5>Assign Teacher to Course</h5>
            </div>
            <div class="card-body">
               <form method="POST" class="row g-3">
                  <div class="col-md-5">
                     <label for="teacher_id" class="form-label">Teacher</label>
                     <select name="teacher_id" class="form-control" required>
                        <option value="">Select Teacher</option>
                        <?php
                        include '../database.php';
                        $sql = "SELECT * FROM teachers";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($result))
                           
                           // $row = [
                           //    'teacher_id' => 1,
                           //    'full_name' => 'Dr. Sarah Wilson',
                           //    'phone' => '987-654-3210'
                           // ];
                           {
                           echo "<option value='{$row['teacher_id']}'>{$row['full_name']}</option>";
                        }
                        ?>
                     </select>
                  </div>
                  <div class="col-md-5">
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
                  <div class="col-md-2 d-flex align-items-end">
                     <button type="submit" name="assign_teacher" class="btn btn-primary w-100">Assign</button>
                  </div>
               </form>
            </div>
         </div>
         
         <!-- Display current assignments -->
         <div class="card">
            <div class="card-header">
               <h5>Current Assignments</h5>
            </div>
            <div class="card-body">
               <table class="table table-bordered">
                  <thead>
                     <tr>
                        <th>Teacher Name</th>
                        <th>Course Name</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                     
                     // Display current teacher-course assignments
                     $sql = "SELECT teacher_courses.id, teachers.full_name as teacher_name, courses.course_name 
                             FROM teacher_courses
                             INNER JOIN teachers ON teacher_courses.teacher_id = teachers.teacher_id
                             INNER JOIN courses ON teacher_courses.course_id = courses.course_id";
                     
                     $result = mysqli_query($conn, $sql);
                     
                     // check if data exists
                     // mysqli_num_rows() counts how many rows returned
                     // If > 0, there are assignments to display
                     // If = 0, show "No assignments found"
                     if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                           
                           // [
                           //    'id' => 1,
                           //    'teacher_name' => 'Dr. Sarah Wilson',
                           //    'course_name' => 'Mathematics 101'
                           // ]

                           echo "<tr>
                           <td>{$row['teacher_name']}</td>
                           <td>{$row['course_name']}</td>
                           <td>
                              
                              <a href='delete_teacher_course.php?delete_id={$row['id']}' class='btn btn-danger btn-sm'>Remove</a>
                           </td>
                           </tr>";
                        }
                     } else {
                        echo "<tr><td colspan='3'>No assignments found</td></tr>";
                     }
                     ?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </main>

<?php

// Handle form submission to assign teacher to course
if (isset($_POST['assign_teacher'])) {
   $teacher_id = $_POST['teacher_id'];
   $course_id = $_POST['course_id'];
   
   // Check if assignment already exists
   $check_sql = "SELECT * FROM teacher_courses WHERE teacher_id='$teacher_id' AND course_id='$course_id'";
   $check_result = mysqli_query($conn, $check_sql);
   
     // Checking Result Count
    // mysqli_num_rows(): Counts number of rows returned by query
   // == 0: Means no existing assignment found
   // 
   if (mysqli_num_rows($check_result) == 0) {
      $sql = "INSERT INTO teacher_courses (teacher_id, course_id) VALUES ('$teacher_id', '$course_id')";
      $result = mysqli_query($conn, $sql);
      
      if ($result) {
         echo "<script>alert('Teacher assigned successfully!'); window.location.href='teacher_course.php';</script>";
      } else {
         echo "Error: " . mysqli_error($conn);
     }

   } 

   else
      // uplicate Assignment Prevention
      // mysqli_num_rows($check_result) > 0
    {
      echo "<script>alert('This teacher is already assigned to this course!');</script>";
   }
}
?>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>