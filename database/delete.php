<?php 
    require "./databaseConnection/db.php";
    $sql="DELETE FROM users WHERE user='Patrick'";

    try{
        mysqli_query($conn, $sql);
        echo "<br>";
        echo "user deleted successfully";
    }
    catch(mysqli_sql_exception $e){
        echo "<br>";
        echo "error in deleting data: " . $e->getMessage();
    }
?>