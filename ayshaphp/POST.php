<html>
<body bgcolor="lightgreen">
<form method="post" action="">
name:<input name="name">
<button type="submit">send</button>
</form>
<?php
$name=$_POST['name']??'guest';
$age=(int)($_POST['age']?? 0);
echo"Hello ".htmlspecialchars($name);
?>
</body>
</html> 