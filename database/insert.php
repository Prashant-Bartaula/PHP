<?php 
    require "./databaseConnection/db.php";

    $username="Patrick";
    $password="reallySomething";
    //hashing password with in built function.
    $hashPassword=password_hash($password, PASSWORD_DEFAULT);
    //variable to hold the sql query 
    // $sql="INSERT INTO users (user, password) VALUES ('Laxmi', '123')";
            
            //Using values from predefined variables
    $sql ="INSERT INTO users (user, password) VALUES ('$username', '$hashPassword')";

    try{
        mysqli_query($conn, $sql);
        echo "<br>";
        echo "user data added to the database";
    }
    catch(mysqli_sql_exception){
        echo "<br>";
        echo "error in adding data to the database";
    }

    // mysqli_close($conn); //to close mysql connection 
?>