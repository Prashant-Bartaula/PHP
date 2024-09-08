<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .calc-error{
            color:red;
        }
    </style>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method='post'>
        <!--to send the data to the same page you are on right now and the htmlspecialchars is to prevent from other user to inject code into the page-->

        <label for="num1">First Number</label>
        <input type="number" id="num1" name="num1" placeholder="enter 1st number...">
        <br>
        <label for="num2">Second Number</label>
        <input type="number" id="num2" name="num2" placeholder="enter 2nd number...">
        <br>
        <select name="operator">
            <option value="add">+</option><option value="sub">-</option><option value="mul">*</option><option value="div">/</option><option value="mod"></option>
        </select>
        <br>
        <button>Calculate</button>
    </form>
    
    <?php
            $result=0;
        if($_SERVER['REQUEST_METHOD']=='POST'){
                $num1=$_POST['num1'];
                $num2=$_POST['num2'];
                $operator=htmlspecialchars($_POST['operator']);

                $errors=false;
                if(empty($num1) || empty($num2) || empty($operator)){
                    echo "<p class='calc-error'>Fill in all fields!</p>";
                    $errors=true;
                }

                if(!is_numeric($num1) || !is_numeric($num2)){
                    echo "<p class='calc-error'>Numbers only!</p>";
                    $errors=true;
                }
                //calculate if no errors
                if(!$errors){
                    switch($operator){
                        case 'add':
                            $result=$num1+$num2;
                            break;
                        case 'sub':
                            $result=$num1-$num2;
                            break;
                        case 'mul': 
                            $result=$num1*$num2;
                            break;
                        case 'div':
                            $result=$num1/$num2;
                            break;
                        case 'mod':
                            $result=$num1%$num2;
                            break;
                         default:
                            echo "<p class='calc-error'>Invalid operator</p>";    
                    };

                    echo "<p class='calc-result'>$num1 $operator $num2 = $result</p>";
                }

        }
            
    ?>

        <!-- You can use php directly inside html as such too -->
    <!-- <p class="calc-result"> -->
        <?php
        // if($result){
        //     echo "Result: $result";
        // }
        // ?>
    <!-- </p> -->
</body>
</html>