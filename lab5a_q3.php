
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Lab 5a Q3</title>
    </head>
    <body>
    <h2>Calculate Area of Rectangle</h2>
    <form method="POST">
        <label>Width:</label>
        <input type="number" name="width"
            step="any" min="0" required>
        <br><br>
        <label>Length:</label>
        <input type="number" name="length"
            step="any" min="0" required>
        <br><br>
        <input type="submit" name="calculate"
            value="Calculate Area">
    </form>
    <?php

    function calculateArea($width, $length) {
        return $width * $length;
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $width = $_POST['width'];
        $length = $_POST['length'];
        $area = calculateArea($width, $length);
        echo "The area of a rectangle with a width of $width and a length of $length is $area";
    }
    ?>

    </body>
</html>
