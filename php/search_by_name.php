<?php
    /* ****************************************
    #3 td845 : search_by_name.php
    Author: Tyler Dougherty
    Drexel ID: td845
    Purpose: INFO152-HW2,
             Search student info by full name
    **************************************** */

    // #3.2 td845 : Import DB connection
    require_once('connect_database.php');

    // #3.3 td845 : Capture user input (sent via GET)
    $student_name = filter_input(INPUT_GET, 'student_name', FILTER_SANITIZE_STRING);

    // #3.4 td845 : Prepare SQL query with placeholder
    $query = 'SELECT *
          FROM Students
          WHERE full_name = :student_name';

    // #3.5 td845 : Bind, execute, fetch one row
    $statement = $db->prepare($query);
    $statement->bindValue(':student_name', $student_name);
    $statement->execute();
    $student = $statement->fetch();
    $statement->closeCursor();
?>

<!-- #3.6 td845 : Build HTML structure for displaying results -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search by Name</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <main>
        <h1>Student Information Management System</h1>
        <p>Search result for: <strong><?php echo htmlspecialchars($student_name); ?></strong></p>

        <?php if ($student) { ?>
            <!-- #3.6 td845 : Show student info -->
            <ul>
                <li>ID: <?php echo $student['student_id']; ?></li>
                <li>Name: <?php echo $student['full_name']; ?></li>
                <li>Year: <?php echo $student['academic_year']; ?></li>
                <li>Major: <?php echo $student['major']; ?></li>
                <li>GPA: <?php echo $student['gpa']; ?></li>
            </ul>
            <!-- #3.6 td845 : Show error message for no results found -->
        <?php } else { ?>
            <p><strong>Sorry, no student found with that name.</strong></p>
        <?php } ?>
    </main>

    <!-- #3.6 td845 : Show return home button -->
    <footer>
        <a href="../index.html" class="btn">Return to Home</a>
    </footer>
</body>
</html>