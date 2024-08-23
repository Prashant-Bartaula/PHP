<?php 
    $a=10;
    $first=0;
    $second=1;
    echo $first;
    echo " ";
    echo $second;
    for($i=2;$i<$a;$i++){
        $temp=$second;
        $second=$second+$first;
        $first=$temp;
        echo " ".$second;
    }
?>