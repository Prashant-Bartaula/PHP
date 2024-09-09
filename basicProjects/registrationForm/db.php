<?php
    $servername='localhost';
    $user='root';
    $password='';
    $database='phplearning';
    
    try{
        $conn=mysqli_connect($servername, $user, $password, $database);
    }
    catch(mysqli_sql_exception){
        echo "database connection unsuccessful";
    }

    // if($conn){
    //     echo "database connection successful";
    // }
?>