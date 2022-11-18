<pre><?php

var_dump($_POST);
var_dump($_REQUEST);

?></pre>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>

    <form method="post">

        <input type="text" name="data" value="Hello!">

        <button type="submit">Send POST request</button>

    </form>

</body>
</html>