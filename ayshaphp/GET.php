<html>
<body bgcolor="lightyellow">
<form method="get" action="">
name:<input name="name">
<button type="submit">send</button>
</form>
<?php
$name=$_GET['name']??'guest';
$age=(int)($_GET['age']?? 0);
echo"Hello ".htmlspecialchars($name);
?>
</body>
</html> 