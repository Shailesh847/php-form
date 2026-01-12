<?php
//create table users(ID int(5) PRIMARY KEY AUTO_INCREMENT, name varchar(30) NOT NULL,email varchar(40) UNIQUE);
$con=mysqli_connect("localhost","root","","shailesh","3306");
if($con)
{
	echo"Database Connected";
}
else
{
	echo"Failed to connect Database";
}
if(!empty($_POST['uname']))
{
	$uname=$_POST['uname'];
	$email=$_POST['email'];
	$sql="INSERT INTO users(name,email) VALUES('$uname','$email')";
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
Name : <input type="text" name="uname"><br>
Email : <input type="email" name="email"><br>
<input type="submit" name="submit" value="ADD">
</form>