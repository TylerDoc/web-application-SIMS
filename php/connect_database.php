<?php
    /* ****************************************
    
    #2 td845 : connect_database.php
    Author: Tyler Dougherty
    Drexel ID: td845
    Purpose: INFO152-HW2, 
             Establish PDO connection to MySQL
             Provide $db object for database queries
    **************************************** */
   
    // #2.1 td845 : Create PHP PDO object for students_db
    $host = 'localhost';
    $dbname = 'students_db';
    $username = 'student_user';   
    $password = 'password123';    

    
    try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo '<p>You are connected to the database!</p>';
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    echo "<p>An error occurred while connecting to the database: $error_message </p>";
    exit;
    }
          
?>

 