<?php

include ("connection.php");
if(!empty($_POST['name']))
{
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $marks = $_POST['marks'];
  

// Insert into database
$sql = "INSERT INTO studentss (name,email,marks) 
        VALUES ('$name','$email', '$marks')";
    $rs=mysqli_query($con,$sql);
	if($rs)
	{
		echo"Record has been added successfully";
        header("location:AddStudentTable.php");
	}
	else
	{
		echo"Failed to add record";
	}
}
?>

<form method="post">
    <table border="1" align="center">
        <tr>
            <td>Name:</td>
            <td><input type="text" name="name" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>Marks:</td>
            <td><input type="number" name="marks" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Save">
            </td>
        </tr>
    </table>
</form>