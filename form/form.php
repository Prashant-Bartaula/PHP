<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <form action="formHandle.php"  method="post">
            <label for="firstname">FirstName?</label>
            <input type="text" name="firstname" id="firstname">
            <label for="lastname">LastName?</label>
            <input type="text" name="lastname" id="lastname">
            <label for="favouritepet">Favourite Pet?
                </label>
                <select name="favouritepet" id="favouritepet">
                    <option value="none">None</option>
                    <option value="dog">Dog</option>
                    <option value="cat">Cat</option>
                    <option value="rabbit">Rabbit</option>
                </select>

                <button type="submit">Submit</button>
        </form>
    </main>
</body>
</html>