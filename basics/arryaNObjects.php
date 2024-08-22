<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        .flexDiv{
            display:flex;
            gap:30px;
            flex-wrap:wrap;
            margin-bottom:100px;
        }
        .box{
            width:100px;
            height:100px;
            background-color:lightblue;
        }
    </style>
</head>
<body>
    <h1>Some random shits</h1>
    <!-- this is how you can use php inside html  -->
    <div class="flexDiv">
        <?php 
        $cars = array("Volvo","BMW","Toyota");
        foreach($cars as $value){
            echo "<div class='box'>$value</div>";
        }
        ?>
    </div>

    <?php 

        //INDEXED ARRAYS
    //array of string data types.
        $cars = array("Volvo","BMW","Toyota");
        echo count($cars)."<br>";//count method is used to count the number of elements in an array.
        echo $cars[0]. "<br>";
        foreach($cars as $value){
            echo $value. " ";
        }
        echo "<br>";

        //array elements accessing and reassigning.
        $myArr = array("Volvo", 15, ["apples", "bananas"]);
        echo $myArr[2][0]. " before changing<br>";
        $myArr[2][0]="oranges";
        echo $myArr[2][0]. " after changing<br>";

        array_push($cars, "Honda");//add element at the end of the array.
        echo $cars[3]."<br>";
        array_pop($cars);//remove element at the end of the array.


        //ASSOCIATIVE ARRAYS
        $age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43", "Prashant"=>21);
        foreach($age as $x => $y){
            echo "Key=" . $x . ", Value=" . $y;
            echo "<br>";
        }

        echo $age['Prashant'];//accessing value using key like accessing key value pair in javascript.
        echo "<br>";
        $age['newName']="Shiva";//adding new value in associative array.
        foreach($age as $x=>$y){
            echo 'key='. $x. ', value='. $y;
            echo "<br>";
        }

        //to add multiple values in an array
        $fruits = array("Apple", "Banana", "Cherry");
        array_push($fruits, "Orange", "Kiwi", "Lemon");
        foreach($fruits as $value){
            echo $value. "<br>";
        }

        echo "<h1>Array Methods</h1>";
        //array_splice method        
        array_splice($fruits, 1, 2);
        foreach($fruits as $value){
            echo $value. "<br>";
        }//deletes element starting from index 1 and deletes 2 elements.

        //array_shift
        array_shift($fruits);//deletes first array element;
        foreach($fruits as $value){
            echo $value. "<br>";
        }

        //go through w3 documentation for further array methods queries.
        ?>  

</body>
</html>