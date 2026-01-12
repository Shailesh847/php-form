<?php
// CREATE TABLE userdb ( id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(50), last_name VARCHAR(50), email VARCHAR(100) UNIQUE, mobile VARCHAR(15), age INT );
// include ("connection.php");
$con=mysqli_connect("localhost","root","","shailesh","3306");
if($con){
    // echo "database connected";
}else{
    echo "disconnect";
}
if(!empty($_POST['first_name']))
{
    
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $age = $_POST['age'];

// Insert into database
$sql = "INSERT INTO userdb (first_name, last_name, email, mobile, age) 
        VALUES ('$first_name', '$last_name', '$email', '$mobile', '$age')";
    $rs=mysqli_query($con,$sql);
	if($rs)
	{
		// echo"Record has been added successfully";
	}
	else
	{
		echo"Failed to add record";
	}
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>
</head>
<style>
    body{
        background-color: lightseagreen;

        background-image: url(https://idsb.tmgrup.com.tr/ly/uploads/images/2021/05/30/118050.jpg);

        background-repeat: no-repeat;
        background-size: cover;
    }
    div{
    
        border-radius: 30px;
        
        width: 40%;
        
        font-size: xx-large;
        display: flex;
        flex-direction: column;
        align-items: center;
        color: white;
        box-shadow: black 10px 20px 10px;

    }
    input{
        width: 300px;
        height: 40px;
        border: 3px black solid;
        border-radius: 50px;
        font-size: large;
        text-align: center;
        
    }

    td{
        padding-bottom: 40px;
    }
    ::placeholder{
        font-size: large;
        padding-left: 60px;
        color: black;
    }
     label{
    font-size: large;
    margin: 10px;
    color: white;
    }
    td label {
    font-size: 22px;
    }


</style>

<body>
    <div>
        <h1>Login Form</h1>
        <form method="post">
            <table>
                <tr>
                    <td><label for="na">First_Name</label></td>
                    <td><input type="text" id="na" name="first_name" placeholder="Enter your first name"></td>
                </tr>
                <tr>
                    <td><label for="na">Last_Name</label></td>
                    <td><input type="text" id="na" name="last_name"placeholder="Enter your last name"></td>
                </tr>
                
                <tr>
                    <td><label for="em">Email</label></td>
                    <td><input type="email" id="em" name="email"   placeholder="enter your email"></td>
                </tr>
                <tr>
                    <td><label for="mo">Mobile</label></td>
                    <td><input type="number" id="mo" name="mobile" placeholder="enter your mobile no."></td>
                </tr>
                <tr>
                    <td><label for="nu">Age</label></td>
                    <td><input type="number" id="nu" name="age"placeholder="enter your age"></td>
                </tr>
            
                <tr>
                
                    <td><input type="submit"  name="submit" value="ADD"></td>
                </tr>

            </table>

        </form>
    </div>
</body>

</html>