<?php 
    require "./databaseConnection/db.php";
//sql query to read from database
    $sql="SELECT * FROM users WHERE user='sandy'";
    $sql2="SELECT * FROM users";

    try{
        $result= mysqli_query($conn, $sql);//result is an object
        //checking if result is not empty
        // if(mysqli_num_rows($result)>0){
        //     $row=mysqli_fetch_assoc($result);
        //     echo "<br>";
        //     echo $row['id'] . " ";
        //     echo $row['user'] . " ";
        //     echo $row['password'] . "";
        //     echo $row['reg_date'] . " ";
        // }else{
        //     echo "<br>";
        //     echo "No data found";
        // }

        $result2= mysqli_query($conn, $sql2);
        //to display array of rows or multiple data
        while($row=mysqli_fetch_assoc($result2)){
            echo "<br>";
            echo $row['id'] . " ";
            echo $row['user'] . " ";
            echo $row['password'] . "";
            echo $row['reg_date'] . " ";
        }
    }
    catch( mysqli_sql_exception ){
        echo "<br>";
        echo "error in reading data from database";
    }


    mysqli_close($conn); //to close mysql connection
?>