<?php 
// var_dump($_SERVER['REQUEST_METHOD']);// gives in formation about a variable, in this case the built in server variable.

 if($_SERVER['REQUEST_METHOD']=='POST'){//to control user from directly accessing the page
     $firstname=htmlspecialchars($_POST['firstname']);//takes the data and converts tham into html entities.Used for security purposes
     $lastname=htmlspecialchars($_POST['lastname']) ;
     $pet=htmlspecialchars($_POST['favouritepet']) ;

    if(empty($firstname) || empty($lastname) || empty($pet))//to check if any field is empty
    {
        header('Location: form.php');
        exit();//to terminate the rest of the scripts below
    }

     echo "Your name is $firstname $lastname and your favourite pet is $pet";

     header('Location: form.php');//redirecting to certain page
 }else{
     header('Location: form.php');
 }
?>