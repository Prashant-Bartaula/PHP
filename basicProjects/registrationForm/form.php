<?php 
    require "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form </title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        body{
            background-color:lightblue;
            height:100vh;
            width:100vw;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        form{
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            background-color:white;
            padding: 30px;
            border-radius:10px;
            gap:10px;
        }
        input{
            outline:none;
            border:none;
            padding: 8px 15px; 
            border-radius:10px;
            border:1px solid rgb(0,0,0,.5);
        }
        button{
            padding: 8px 15px; 
            border-radius:10px;
            border:none;
            outline:none;
            cursor:pointer;
            transition: all 0.3s ease;
        }
        button:hover{
            background-color:lightgreen;
        }
        #flag{
            position:absolute;
            top:20px;
            left:50%;
            transform:translateX(-50%);
            background:white;
            padding: 5px 10px;
            border-radius:5px;
            box-shadow: 0 0 10px rgb(0,0,0,.5);
            display:none;
        }
        #flag.show{
            display:block;
        }

    </style>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method='POST'>
        <h1>Form Registration</h1>
        <label for="email">Email</label>
        <input type="email" name="email" id='email'>
        <label for="password">Password</label>
        <input type="password" name="password" id='password'>
        <button type='submit'>Submit</button>
    </form>
    <?php 
        $result='';
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $email=$_POST['email'];
            $password=$_POST['password'];
            $hashPassword=password_hash($password, PASSWORD_DEFAULT);
    
            $sql="INSERT INTO registrationform (email, password) VALUES ('$email', '$hashPassword')";
    
            try{
                if(!empty($email) || !empty($password)){
                    mysqli_query($conn, $sql);
                    $result="You have registered successfully";
                }else{
                    $result="All fields are required";
                }
            }
            catch(mysqli_sql_exception){
                $result="there was an error with registration";
            }
        }
    ?>
    <div id='flag' class="<?php echo $result?'show':''; ?>">
        <?php echo $result; ?>
    </div>
</body>
</html>