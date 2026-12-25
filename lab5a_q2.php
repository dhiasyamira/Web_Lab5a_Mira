
<!DOCTYPE html>
<html>
<body>

<?php

$students = [
    ['name'=>'Mira', 'program'=>'BIT', 'age'=>22],
    ['name'=>'Siti', 'program'=>'BIS', 'age'=>20],
    ['name'=>'Fatin', 'program'=>'BIK', 'age'=>23],
    ['name'=>'Dhia', 'program'=>'BIT', 'age'=>21]
];

?>

<h2>Student Records</h2>

<table border="1" cellpadding="8">

<tr>
    <th>Name</th>
    <th>Programme</th>
    <th>Age</th>
</tr>

<?php foreach ($students as $student) { ?>

<tr>
    <td><?= $student['name'] ?></td>
    <td><?= $student['program'] ?></td>
    <td><?= $student['age'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>
