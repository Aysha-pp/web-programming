<html>
<head>
<title>Registration form</title>
</head>
<body bgcolor="lightyellow">
<center>
<h2><b>Student Registration form</b></h2>
<form method="POST">
<label>Name:</label>
<input type="text" name="name" id="name">
<br>
<br>
<label>Email:</label>
<input type="email" name="email" id="email">
<label>Phone No.:</label>
<input type="text" name="phone" maxlength="10">
<br>
<br>
<label>Password:</label>
<input type="password" name="password" id="password">
<br>
<br>
<label> confirm Password:</label>
<input type="password" name="cpassword" id="cpassword">
<br>
<br>
<label>Age:</label>
<input type="number" name="age" id="age" required>
<br>
<br>
<br>
<input type="submit" value="Register">
<input type="reset" value="clear">
</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
{
$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$phone = $_POST['phone']?? "";
$password = $_POST['password']?? "";
$cpassword=$_POST['cpassword']?? "";
$age = $_POST['age'] ?? "";

if(empty($name))
{
echo "<br>Enter your Name!";
}
if(!preg_match("/^[a-zA-Z ]+$/", $name))
{
echo "<br>Enter letters only! ";
}
if(empty($email))
{
echo "<br>Enter your Email !";
}
if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
echo"<br>Enter the valid Email only !";
}
if(empty($phone)){
echo "<br>Enter your phone number!";
}
if(!preg_match("/^[0-9]{10}$/", $phone))
{
echo "<br>Enter numbers only !";
}
if(empty($password))
{
echo "<br>Enter password!";
}
if(strlen($password <= 8))
{
echo "<br>Password must contain at least 8 characters";
}
if(empty($cpassword)){
echo "<br>Please enter  the password again to confirm !";
}
 if($password !==$cpassword)
{
echo "<br>password is not matching";
}
if(empty($age))
{
echo "<br>Enter your age!";
}
else 
{
echo "<br>Successfully Registered!";
}
}
?>
</center>
</body>
</html>