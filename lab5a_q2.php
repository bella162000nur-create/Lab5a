<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Lab 5a Q2</title></head>
<body>
<?php
$students = [
    ['name' => 'Alice', 'program' => 'BIP', 'age' => 21],
    ['name' => 'Bob', 'program' => 'BIS', 'age' => 20],
    ['name' => 'Raju', 'program' => 'BIT', 'age' => 22]
];
?>
<table border="1" cellpadding="8">
    <tr><th>Name</th><th>Program</th><th>Age</th></tr>
    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= htmlspecialchars($student['name']) ?></td>
        <td><?= htmlspecialchars($student['program']) ?></td>
        <td><?= htmlspecialchars((string)$student['age']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
