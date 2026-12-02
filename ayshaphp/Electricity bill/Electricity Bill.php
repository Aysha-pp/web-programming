
<html>
<head>
<title>Electricity Bill Calculation</title>
</head>
<body bgcolor="lightyellow">
<h1><b>Electricity Bill Rate</b></h1>
<table border="1">
<tr>
<th>UNITS CONSUMED</th>
<th>Rate per unit</th>
</tr>
<tr>
<td>0 - 100</td>
<td>Unit x 1.50</td>
</tr>
<tr>
<td>101 - 200</td>
<td>(100 x 1.50)+ balance Units x 2.50</td>
</tr>
<td>201-300</td>
<td>(100 x 1.50) +(100x2.50)+ balance Units x4.00</td>
</tr>
<tr>
<td>Above 300</td>
<td>(100x 1.50) +(100 x2.50)+(100 x 4.00) balance Units x 5.00</td>
</tr>
</table>
<form method="post" action="">
Name: <input name="name">
consumer number:<input type="text" name="consumer">
Units:<input type="number" name="units" min="0" required>
<button type="submit">Send</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$name = $_POST['name'] ?? "";
$consumer=$_POST['consumer']?? "";
$units = (int)($_POST['units'] ?? 0);
echo "<h3><bElectricity Bill :</b></h3>";
echo "<br>Name: " .($name);
echo "<br>consumer Number: ".($consumer);
echo "<br>Units Consumed: " .$units;
if ($units <= 100) {
$bill = $units * 1.50;
}
elseif ($units <= 200) {
$bill = (100 * 1.50) +(($units - 100) * 2.50);
}
elseif ($units <= 300) {$bill = (100 * 1.50) +(100 * 2.50) +(($units - 200) * 4.00);
 }
else {
$bill = (100 * 1.50) +(100 * 2.50) +(100 * 4.00) +(($units - 300) * 5.00);
  }
 echo "<br>Electricity Bill: Rs. " . number_format($bill, 2);
}
?>
</body>
</html>
  







