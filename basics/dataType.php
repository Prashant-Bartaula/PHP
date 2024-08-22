<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>This is HTML text</h1>
        <?php 
    //php code needs to end with a semicolon.

    //php variables types are dynamic.
    $variable1="Hello";//this is how variable is declared in php.
    $variable2="World";
    
    echo $variable1." ".$variable2;//printing output of the variable. '.' is used for concatenation like + in javascript.
    
    /* data types in php
    String
    Integer
    Float (floating point numbers - also called double)
    Boolean
    Array
    Object
    NULL
    Resource
    */

    $age=10;//integer type variable
    $name="Prashant";//string type variable
    echo "<br>";
    var_dump($age);//use var_dump to get the variable type.

    // var_dump(5);
    // var_dump("John");
    // var_dump(3.14);
    // var_dump(true);
    // var_dump([2, 3, 56]);
    // var_dump(NULL)

    //multiple variable declaration
    echo "<br>";
    $x = $y = $z = "Fruit";
    echo $x." ".$y." ".$z;
    echo "<br>";

    //basic function declaration.
    function test($a){
        echo $a;
    }
    test("This is a function call");

    //global keyword
    $globalVar='i am a global variable';
    function test2(){
        global $globalVar;//use global keyword to access global variable before using it inside function.
        echo $globalVar;
    }
    test2();

    //PHP also stores all global variables in an array called $GLOBALS[index]. Above function can be re-written as.

    // function test2(){
    //    echo $GLOBALS['globalVar'];//global variable is the global variable name.
    // }

    //use the static keyboard to make the local variable of the function persist between each function calls.
    echo "<br>";
    function test3(){
        static $x=0;
        echo 'i printed '. $x;
        echo '<br>';
        $x++;
    }
    test3();
    test3();//output will be 0 1

    //echo can be used to print html markup as well
    $dummyWebValue='This is huge text written using php';
    echo "<h1>$dummyWebValue</h1>";//write inside double quote to use variable like this.
    echo '<h1>'.$dummyWebValue.'</h1>';//write inside single quote to use variable like this.
    ?>
</body>
</html>