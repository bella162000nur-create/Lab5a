<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Lab 5a Q1</title></head>
<body>
<?php
$name = "Siti Nornajwa Binti Mohd Najib";
$matricNumber = "AI250130";
$course = "Bachelor of Information Technology (Web Technology with Honours)";
$yearOfStudy = "Year 2";
$address = "Johor, Malaysia";
?>
<table border="1" cellpadding="8">
    <tr><th>Details</th><th>Information</th></tr>
    <tr><td>Name</td><td><?= htmlspecialchars($name) ?></td></tr>
    <tr><td>Matric Number</td><td><?= htmlspecialchars($matricNumber) ?></td></tr>
    <tr><td>Course</td><td><?= htmlspecialchars($course) ?></td></tr>
    <tr><td>Year of Study</td><td><?= htmlspecialchars($yearOfStudy) ?></td></tr>
    <tr><td>Address</td><td><?= htmlspecialchars($address) ?></td></tr>
</table>
</body></html>
