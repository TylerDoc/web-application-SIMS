<?php
    /* ****************************************
    #0.1 td845 : show_all_students.php
    Author: Tyler Dougherty
    Drexel ID: td845
    Purpose: INFO152-HW2, 
             .php/show_all_students.php,
             Retrieve all data from a table in database,
             Display in a table  

    **************************************** */
    
    // import the PDO object from another php file, which connected to the database 
    require_once('connect_database.php'); 

    // Prepare a SQL query statement, in a multi-line PHP string
    $query = "
    SELECT * 
    FROM Students;
    ";

    // Execute SQL query in the database through PHP PDO object and its methods
    // Retreive database results and save in PHP variable before closing 
    $statement = $db->prepare($query);
    $statement->execute();
    $students = $statement->fetchAll();

    // explicitly free up the statement connection to the server
    $statement->closeCursor();    

?>

 

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>All Student Information</title>
        <link rel="stylesheet" href="../css/styles.css">
        <!-- apply an additional External CSS for the table style in this file -->
        <link rel="stylesheet" href="../css/table.css"> 
    </head>

    <body>
        <main>
            <h1>Student Information Management System</h1>
            <p>All Enrolled Students: </p>

            <!-- Display a table header, no matter if there is data successfully retrieved from database -->
            <table>   <!-- HTML table opening tag  -->
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Academic Year</th>
                    <th>Major</th>
                    <th>GPA</th>
                </tr>
        
            <!-- A piece of PHP block interrupts the HTML table structure
                 wraps partial of the HTML table with the head of the `if`, `foreach` PHP structure   
                 so to dynamically generate multiple table rows according to the 
            -->
            <?php
            
            // If there is data retrieved successfully,      
            if (count($students) > 0) {

                // traverse each element in the array $students as one row to display in an HTML table     
                foreach ($students as $row) : 
            ?>

                <!-- Resume the HTML structure, embed with PHP piece for echo -->
                <tr>
                    <td> <?php echo $row['student_id']; ?> </td>
                    <td> <?php echo $row['full_name']; ?> </td>
                    <td> <?php echo $row['academic_year']; ?> </td>
                    <td> <?php echo $row['major']; ?> </td>
                    <td class="right"> <?php echo $row['gpa']; ?> </td> 
                </tr>

                <!-- A piece of PHP block interrupts, and wraps the end of PHP `foreach` structure -->
                <?php endforeach; ?>
            
            <!-- Resume the HTML structure, HTML table closing tag  -->
            </table>   
    

            <!-- A piece of PHP block wraps the end of PHP `if` clause,
                 and followed with else clause   
            -->
            <?php
            } else {
                echo "<p><strong> Sorry, No Student Found.</strong> </p>";
            }
            ?> 

        </main>

        <footer>
            <!-- click the button-like link, to jump back to the home page, 
                 located in the organized folder, one-level up from current path (using `../` ) 
            -->
            <a href="../index.html" class="btn">Return to Home</a> 
        </footer> 

        
    </body>
</html>

