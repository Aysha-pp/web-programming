<DOCTYPE HTML>
<html>
<head>
<title>student Name</title>
</head>
<body bgcolor="lightgreen">
<h3><i>STUDENT NAME:</i></h3>
<?php
$name=["Aysha","Fida","Diya","Mohammed","Roy"];
$c=$name;
echo"<h3>Displaying using print_r()</h3>";
print_r($name);
echo"<br><br>";
echo"<h3>Sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";
echo"<h3>Sorting using arsort()</h3>";
arsort($name);
print_r($name);
?>

