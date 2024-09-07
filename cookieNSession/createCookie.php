<?php
//setCookie function must appear before html tag 
    $cookie_name='username';
    $cookie_value='Prashant';
    setcookie($cookie_name,$cookie_value,time()+(86400*30),"/");
?>
<html>
    <body>
        <?php
            if(isset($_COOKIE[$cookie_name])){
                //isset function returns true if the variable exists and is not NULL, otherwise it returns false.
                echo "Cookie is set";
            }else{
                echo "Cookie is not set";
            }
        ?>
    </body>
</html>