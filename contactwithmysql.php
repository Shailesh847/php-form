<?php
include ("connection.php");
if(!empty($_POST['name']))
{
    
	$name=$_POST['name'];
	$email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $message=$_POST['message'];
	$sql="INSERT INTO contacts(name,email,mobile,message) VALUES ('$name','$email','$mobile','$message')";
    $rs=mysqli_query($con,$sql);
	if($rs)
	{
		echo"Record has been added successfully";
	}
	else
	{
		echo"Failed to add record";
	}
}
?>
<form method="post">

Name : <input type="text" name="name"><br>
Email : <input type="email" name="email"><br>
mobile : <input type="int" name="mobile"><br>
message : <textarea name="message" cols="20" rows="3"></textarea><br>
<input type="submit" name="submit" value="ADD">
</form>
