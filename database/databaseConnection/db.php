<?php 
    $db_server="localhost";
    $db_user="root";
    $db_pass="";
    $db_name="phplearning";

    
    try{
        //$conn means connection. Establishing connection to mysql database
        $conn=mysqli_connect($db_server,$db_user,$db_pass,$db_name);
    }
    catch(mysqli_sql_exception){
        echo "Connection not established";
    }
    // check if connection has been established or not
    if($conn){
        echo "Connection established";
    }
?>