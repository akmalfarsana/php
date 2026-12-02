<?php
if (isset($_POST['submit']))
{
    $Name = trim($_POST['name']);
    $Email = trim($_POST['email']);
    $Age = trim($_POST['age']);
    $phone = trim($_POST['number']);
    $password = trim($_POST['password']);
    $Gender = $_POST['gender'] ?? '';

    if (!preg_match("/^[a-zA-Z ]+$/", $Name))
    {
        echo "Enter a valid name<br>";
    }

    elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        echo "Enter a valid email<br>";
    }

    elseif ($Age < 18 || $Age > 100)
    {
        echo "Enter a valid age<br>";
    }

    elseif (!preg_match("/^[0-9]{10,}$/", $phone))
    {
        echo "Phone must contain 10 numbers<br>";
    }

    elseif (strlen($password) < 6)
    {
        echo "Password must contain at least 6 characters<br>";
    }

    elseif (empty($Gender))
    {
        echo "Select your gender<br>";
    }

    else
    {
        echo "Registration Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>

<body>

<h2>Student Registration Form</h2>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age" required>
    <br><br>

    <label>Phone:</label>
    <input type="tel" name="number" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <label>Gender:</label>

    <input type="radio" name="gender"
           value="Male" id="male">
    <label for="male">Male</label>

    <input type="radio" name="gender"
           value="Female" id="female">
    <label for="female">Female</label>

    <br><br>

    <input type="submit" name="submit" value="Register">

    <input type="reset" value="Clear">

</form>

</body>
</html>
