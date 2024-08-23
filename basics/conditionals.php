<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Php conditional statements</h1>

    <?php   
        if(2<3){
            echo "2 is less than 3";
        }else{
            echo "no 2 is not lesser than 3";
        }

        //logical
        $a = 200;
        $b = 33;
        $c = 500;
        echo "<br>";
        if ($a > $b && $a < $c ) {
          echo "Both conditions are true";
        }

        //type and value comparison
        $a=10;
        $b="10";
        echo "<br>";
        if($a===$b){
            echo "Both are equal and same type";
        }elseif($a==$b){
            echo "equal only not same type";
        }else{
            echo "not equal";
        }

        //ternary
        echo "<br>";
        echo $a===$b?"Both are equal and same type":"not equal";

        //switch
        echo "<br>";
        $day="sunday";
        switch($day){
            case "monday":
                echo "Today is monday";
                break;
            case "tuesday":
                echo "Today is tuesday";
                break;
            default:
                echo "Not a valid day";
        }

        echo "<br>";
        $a=1;
        while($a <10){
            echo $a;
            echo "<br>";
            $a++;
        }

    ?>
</body>
</html>