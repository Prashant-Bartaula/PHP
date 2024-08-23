<?php 
    $a=10;
    $count=0;
    for($i=1;$i<$a;$i++){
        if($a%$i==0){
            $count++;
        }
    }
    echo $count>2?"not prime":"prime";
?>