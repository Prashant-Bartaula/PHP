<?php 
    $a=10;
    $b=15;
    $c=0;
    while($b!=0){
        $c=$b;
        $b=$a%$b;
        $a=$c;
    }
    echo "gcd of two numbers is". $a;
?>