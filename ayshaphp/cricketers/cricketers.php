<html>
<head>
<title>cricket players</title>
</head>
<body bgcolor="lightyellow">
<h2><b> Famous Indian cricketers:</b></h2>
<?php
$cricket = array("Sachin tendulkar","virat kohli","MS dhoni","sanju samson");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>cricketer Name</th>";
echo "</tr>";
for ($i = 0; $i < count($cricket); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $cricket[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>