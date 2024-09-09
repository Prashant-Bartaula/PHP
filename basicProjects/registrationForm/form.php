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
        $email=$_POST['email'];
        $password=$_POST['password'];

        $sql='INSERT INTO registrationform'
    ?>
</body>
</html>