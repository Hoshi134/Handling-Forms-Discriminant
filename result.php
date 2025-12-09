<!DOCTYPE html>
<html>
<head>
    <title>Discriminant Result</title>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    $discriminant = ($b * $b) - (4 * $a * $c);

    echo "<h2>$discriminant</h2>";
}
?>

</body>
</html>
