<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo $_SERVER['DOCUMENT_ROOT'];//location of the website where the script is running.
        echo "<br>";
        echo $_SERVER['PHP_SELF'];//the name and path of the currently executing script.
        echo "<br>";
        echo $_SERVER['SERVER_NAME'];//name of the host that is running the web server.
        echo "<br>";
        echo $_SERVER['REQUEST_METHOD'];//the request method used to access the page.
        echo "<br>";
        $_SESSION['username']="Prashant";
        echo $_SESSION['username'];//to access the session
        echo "<br>";
        echo $_GET['username'];//to access data using the get method
        echo $_POST['username'];//to access data using the post method
        echo "<br>";
    ?>
</body>
</html>