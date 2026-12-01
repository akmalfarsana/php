<!DOCTYPE html>
<html>
<head>
<title>Student Registration Form</title>
</head>
<body>
<h2>Student Registration Form</h2>

<form method="POST">
<label>Name:</label>
<input type="text" name="name">
<br><br>
<label>Email:</label>
<input type="email" name="email">
<br><br>
<label>Age:</label>
<input type="number" name="age">
<br><br>
<label>phone:</label>
<input type="number" name="number">
<br><br>
<label>password:</label>
<input type="password" name="password">
<br><br>
<label>Gender:</label>
<input type="radio" name="gender" value="Male" id="gender">Male    
<input type="radio" name="gender" value="Female" id="gender">Female                                                                                                                                                                                                                                                                  
<br><br>
<input type="submit" value="Register">
<input type="reset" value="Clear">
</form>

<?php
if(isset($_POST['submit']))
{
$Name = trim($_POST['Name']);
$Email = trim($_POST['Email']);
$Age = trim($_POST['Age']);
$phone = trim($_POST['phone']);
$password = trim($_POST['password']);
$Gender = $_POST['Gender'] ?? '';

if(!preg_match("/^[a-zA-Z ]+$/", $Name))
{
echo "Enter a valid name<br>";
}

elseif(!filter_var($Email, FILTER_VALIDATE_EMAIL))
{
echo "Enter a valid email<br>";
}

elseif($Age < 18 || $Age > 100)
{
echo "Enter a valid age<br>";
}

elseif(strlen($phone) <=10)
{
echo "Phone must contain at least 10 numbers<br>";
}

elseif(strlen($password) < 6)
{
echo "Password must contain at least 6 characters<br>";
}

elseif(empty($Gender))
{
echo "Select your gender<br>";
}

else
{
echo "Registration Successful!";
}
}
?>

</body>
</html>


