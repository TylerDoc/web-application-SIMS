<?php
    /* ****************************************
    #4 td845 : enroll_student.php
    Author: Tyler Dougherty
    Drexel ID: td845
    Purpose: INFO152-HW2,
             Feature 4 - Receive 4 fields via POST and insert a new student
             into the database

    **************************************** */

 
   // #4.2 td845 : Import DB connection
    require_once('connect_database.php');

    #4.2 td845 : capture inputs with filter_input(),
    $full_name      = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $academic_year  = filter_input(INPUT_POST, 'academic_year', FILTER_SANITIZE_STRING);
    $major          = filter_input(INPUT_POST, 'major', FILTER_SANITIZE_STRING);
    $gpa            = filter_input(INPUT_POST, 'gpa', FILTER_VALIDATE_FLOAT);

    // #4.2 td845 : Prepare SQL INSERT with placeholders
    $query = "
        INSERT INTO Students (full_name, academic_year, major, gpa)
        VALUES (:full_name, :academic_year, :major, :gpa);
    ";
    
    #4.2 td845 : bind inputs to your SQL INSERT statement
    $statement = $db->prepare($query);
    $statement->bindValue(':full_name', $full_name);
    $statement->bindValue(':academic_year', $academic_year);
    $statement->bindValue(':major', $major);
    $statement->bindValue(':gpa', $gpa);
    $statement->execute();
    $statement->closeCursor();
?>

<!-- #4.3 td845 : Build HTML structure showing success message, the 4 fields, and two links -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enroll Student</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <main>
        <h1>Student Information Management System</h1>
        <p><strong>The new student has been successfully added to the database.</strong></p>
        <ul>
            <li>Name: <?php echo htmlspecialchars($full_name); ?></li>
            <li>Year: <?php echo htmlspecialchars($academic_year); ?></li>
            <li>Major: <?php echo htmlspecialchars($major); ?></li>
            <li>GPA: <?php echo htmlspecialchars(number_format((float)$gpa, 2)); ?></li>
        </ul>
    </main>
    
<!-- #4.3 td845 : two button-like links -->
    <footer>
        <a href="../index.html" class="btn">Return to Home</a>
        <a href="show_all_students.php" class="btn">View All Students</a>
    </footer>
</body>
</html>