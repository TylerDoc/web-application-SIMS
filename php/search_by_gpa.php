<?php
    /* ****************************************
    #0.1 td845 : search_by_gpa.php
    Author: Tyler Dougherty
    Drexel ID: td845
    Purpose: INFO152-HW2, 
             .php/search_by_gpa.php,
             Retrieve the data from a table in database, if the gpa condition is satisfied
             Display corresponding student names in unordered list

    **************************************** */

    // import the PDO object from another php file, which connected to the database 
    require_once('connect_database.php'); 

    // Using super global variable to receive user's input of the gpa value, which is as request sent through GET method
    $gpa_value = $_GET['gpa_value']; 


    // Prepare a SQL query statement, in a multi-line PHP string
    // only SELECT data whose condition satisify the SQL WHERE clause
    $query = "
    SELECT full_name 
    FROM Students 
    WHERE gpa >= :gpa_value;
    ";

    $statement = $db->prepare($query);
    $statement->bindValue(':gpa_value', $gpa_value);
    $statement->execute();
    $students = $statement->fetchAll();   // there may be many row's gpa value satisify, so fetch all to get them all 

    // explicitly free up the statement connection to the server
    $statement->closeCursor(); 

?>

<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Search by GPA</title>
        <link rel="stylesheet" href="../css/styles.css">
    </head>

    <body>
        <main>
            <h1>Student Information Management System</h1>
            <p> Search Result for Student with GPA >= <?php echo htmlspecialchars($gpa_value); ?>: </p> 
    
    
            <!-- A piece of PHP block interrupts the HTML structure
                 wraps the head of the `if` PHP structure   
            -->
            <?php if ($students != FALSE) { ?>

                <!-- Resume the HTML structure, ul openning tag -->
                <ul>

                    <!-- A piece of PHP block interrupts the HTML structure
                        wraps the head of the `foreach` PHP structure   
                    -->
                    <?php foreach ($students as $student) { ?>

                        <!-- Resume the HTML structure, embed with PHP piece for echo -->
                        <li> <?php echo $student['full_name']; ?> </li>

                    <!-- A piece of PHP block interrupts the HTML structure
                        wraps the end of the `foreach` PHP structure   
                    -->
                    <?php } ?>

                <!-- Resume the HTML structure, ul closing tag -->
                </ul>

            <!-- A piece of PHP block wraps the end of PHP `if` clause,
                 and followed with else clause   
            -->
            <?php } else { ?>

                <!-- Resume the HTML structure, p tag, strong tag, embed with PHP piece for echo  -->
                <p>
                    <strong> 
                        Sorry, No Student Found with GPA >= <?php echo htmlspecialchars($gpa_value); ?> .
                    </strong> 
                </p>  

            <!-- A piece of PHP block wraps the end of PHP `else` clause, 
            -->
            <?php } ?>

    
        </main>


        <footer>
            <!-- click the button-like link, to jump back to the home page, 
                 located in the organized folder, one-level up from current path (using `../` ) 
            -->
            <a href="../index.html" class="btn">Return to Home</a> 
        </footer>



    </body>
</html>
