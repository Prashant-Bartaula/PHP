<?php 
    require "./databaseConnection/db.php";

    $username='newLaxmi2';
    $password='newpassword';

    //check if username already exists
    $check="SELECT * FROM users WHERE user='$username'";
    $result= mysqli_query($conn, $check);
    if(mysqli_num_rows($result)>0){
        echo "<br>";
        echo "username already exists";
    }
    //if not then execute updating the username
    else{
        $sql="UPDATE users SET user='$username' WHERE user='newLaxmi'";
    
        try{
            mysqli_query($conn, $sql);
            echo"<br>";
            echo "username updated successfully";
        }
        catch(mysqli_sql_exception $e){
            echo "<br>";
            echo "error in updating data: " . $e->getMessage();
        }
    }
?>