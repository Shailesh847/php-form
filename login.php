<form method="post">
        Username:<input type="text" name="uname"><br>
        Passsword:<input type="password" name="pass"> <br>
    <input type="submit" name="submit" value="LOGIN">
</form>

<?php
   if(!empty($_POST['uname'])){
    $user=$_POST['uname'];
    $password=$_POST['pass'];
    echo "username is ".$user;
    echo "<br>";
    echo "password is ".$password;
    }

?>