<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>STUDENT DETAILS FORM</h2>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>

    Email ID:
    <input type="email" name="email" required><br><br>

    Address:
    <textarea name="address"></textarea><br><br>

    Gender:
    <input type="radio" name="gender" value="Male">Male
    <input type="radio" name="gender" value="Female">Female
    <br><br>

    DOB:
    <input type="date" name="dob"><br><br>

    <input type="submit" name="submit" value="SUBMIT">
</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h2>STUDENT DETAILS</h2>";

    echo "Name: ".$_POST['name']."<br>";
    echo "Email ID: ".$_POST['email']."<br>";
    echo "Address: ".$_POST['address']."<br>";
    echo "Gender: ".$_POST['gender']."<br>";
    echo "DOB: ".$_POST['dob']."<br>";
}
?>

</body>
</html>