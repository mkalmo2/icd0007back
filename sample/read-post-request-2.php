<pre><?php

var_dump($_POST);

$rawData = file_get_contents('php://input');

$object = json_decode($rawData);

var_dump($rawData);

?></pre>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>

    <form method="post">

        <input type="text" name="name" value="Hello!">

        <button type="submit">Send POST request</button>

    </form>

</body>
</html>