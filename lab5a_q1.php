<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LAB 5a_Q1</title>
</head>
<body>
    <?php
        $name = "Muhammad Haziq bin Nazri";
        $matricno = "AI240032";
        $course = "BIS";
        $year = 3;
        $address = "Parit Jelutong, Parit Raja, Johor";

    ?>
    <table>
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td>
        </tr>
        <tr>
            <td>Matric No</td>
            <td><?php echo "$matricno"; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td>
        </tr>
        <tr>
            <td>Year</td>
            <td><?php echo "$year"; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td>
        </tr>
    </table>
</body>
</html>