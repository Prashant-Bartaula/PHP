<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Php functions and strings methods</h1>
    <?php 
    //Default function arguments
        function setHeight($minheight = 50) {
            echo "The height is : $minheight <br>";
          }
          
          setHeight(350);
          setHeight(); // will use the default value of 50
          setHeight(135);

          //return values
          function sum($x, $y) {
            $z = $x + $y;
            return $z;
          }
          
          echo "5 + 4 = " . sum(5, 4) . "<br>";
          echo "7 + 9 = " . sum(7, 9) . "<br>";
        //Strings and methods
        echo "<h1>String Methods</h1>";
          echo strlen("Hello world") . "<br>";
          echo strrev("Hello world") . "<br>";
          echo str_word_count("Hello world!");
          echo "<br>";
          echo strpos("Hello world!", "world");
          echo "<br>";
          echo strtoupper("Hello world!");
          echo "<br>";
          $x = "Hello World!";
          echo str_replace("World", "Dolly", $x);
          echo "<br>";
          echo trim('Hello world! ');//removes only the spaces at the beginning and at the end.
          echo "<br>";
         echo "Prashant" . " ". "Bartaula";//string concatenation
          echo "<br>";
         echo "This is demonstration of \"escape\" character ";//to use quotes inside same kind of quote which is illegal in php.


         //Math functions
         echo "<h1>Math Functions</h1>";
         echo pi();
         echo "<br>";
         echo min(0, 150, 30, 20, -8, -200);
         echo "<br>";
         echo abs(-9.1);
         echo sqrt(81);
         echo round(0.6);
         echo rand();
         echo rand(0, 100);//to get a random number between 0 and 100
         echo "<br>";
        
         echo "<h1>Php operators are similar to javascript.</h1>";
    ?>
</body>
</html>