<html>
<head>
<title>Student Details</title>
</head>
<body bgcolor="lightgreen">
<h2><b>List of S1 MCA Students</b></h2>
<?php
$students = array("Aysha","Fida","Naif","Neha","sana");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Student Name</th>";
echo "</tr>";
for ($i = 0; $i < count($students); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $students[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>