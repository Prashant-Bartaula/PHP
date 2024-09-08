<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<? echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method='post'>
        <!--to send the data to the same page you are on right now and the htmlspecialchars is to prevent from other user to inject code into the page-->

        <label for="num1">First Number</label>
        <input type="number" id="num1" name="num1" placeholder="enter 1st number...">
        <br>
        <label for="num2">Second Number</label>
        <input type="number" id="num2" name="num2" placeholder="enter 2nd number...">
        <br>
        <select name="operator" id="">
            <option value="add">+</option><option value="sub">-</option><option value="mul">*</option><option value="div">/</option><option value="mod"></option>
        </select>
        <br>
        <button type="submit">Calculate</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD']=='post'){


        }
            
    ?>
</body>
</html>