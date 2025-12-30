<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Student Management System</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
      .dashboard-card {
         transition: transform 0.3s;
         height: 100%;
      }
  
   </style>
</head>
<body>
   <main>
      <div class="container mt-5">
         <h1 class="text-center mb-5">Student Management System</h1>
         
         <div class="row g-4">
            <!-- Students Card -->
            <div class="col-md-3">
               <div class="card dashboard-card text-center bg-primary text-white">
                  <div class="card-body">
                     <h5 class="card-title">Students</h5>
                     <p class="card-text">Manage student records</p>
                     <a href="students/show_student.php" class="btn btn-light">View Students</a>
                     <a href="students/add_student.php" class="btn btn-outline-light mt-2">Add Student</a>
                  </div>
               </div>
            </div>
            
            <!-- Courses Card -->
            <div class="col-md-3">
               <div class="card dashboard-card text-center bg-primary text-white">
                  <div class="card-body">
                     <h5 class="card-title">Courses</h5>
                     <p class="card-text">Manage course information</p>
                     <a href="courses/show_course.php" class="btn btn-light">View Courses</a>
                     <a href="courses/add_course.php" class="btn btn-outline-light mt-2">Add Course</a>
                  </div>
               </div>
            </div>
            
            <!-- Teachers Card -->
            <div class="col-md-3">
               <div class="card dashboard-card text-center bg-primary text-white">
                  <div class="card-body">
                     <h5 class="card-title">Teachers</h5>
                     <p class="card-text">Manage teacher records</p>
                     <a href="teachers/show_teacher.php" class="btn btn-light">View Teachers</a>
                     <a href="teachers/add_teacher.php" class="btn btn-outline-light mt-2">Add Teacher</a>
                  </div>
               </div>
            </div>
            
            <!-- Enrollments Card -->
            <div class="col-md-3">
               <div class="card dashboard-card text-center bg-primary text-white">
                  <div class="card-body">
                     <h5 class="card-title">Enrollments</h5>
                     <p class="card-text">Manage student enrollments</p>
                     <a href="enrollments/show_enrollment.php" class="btn btn-light">View Enrollments</a>
                     <a href="enrollments/add_enrollment.php" class="btn btn-outline-dark mt-2">Add Enrollment</a>
                  </div>
               </div>
            </div>
         </div>
         
         <div class="row mt-5">
            <div class="col-12">
               <div class="card">
                  <div class="card-header text-black">
                     <h5 class="mb-0">Reports & Analytics</h5>
                  </div>
                  <div class="card-body">
                     <div class="row">
                        <div class="col-md-6">
                           <a href="report.php" class="btn btn btn-secondary btn-lg w-100 mb-2">View Full Report</a>
                          
                        </div>
                        <div class="col-md-6">
                           <a href="assignments/teacher_course.php" class="btn btn-secondary btn-lg w-100 mb-2">Teacher-Course Assignment</a>
                           
                        </div>
         
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>
   
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>