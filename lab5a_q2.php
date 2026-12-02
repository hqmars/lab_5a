<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LAB 5a_Q2</title>
</head>
<body>
    <?php
        $students = [
            [
                'name' => 'Haziq',
                'program' => 'BIS',
                'age' => 21
            ],
            [
                'name' => 'Ali',
                'program' => 'BIS',
                'age' => 22
            ],
            [
                'name' => 'Ahmad',
                'program' => 'BIS',
                'age' => 23
            ]
        ];
    ?>
    <h2>Student List</h2>
    <table border="1" >
        <tr>
            <th>Name</th>
            <th>Program</th>
            <th>Age</th>
        </tr>
        <?php foreach ($students as $student) { ?>
            <tr>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['program']; ?></td>
                <td><?php echo $student['age']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>