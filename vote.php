<?php
$age;
if(!empty($_POST['FN']))
{
    $age=$_POST['FN'];
    echo "eligible for vote";
}
else{
    echo "not eligible";
}

?>
<form method="post">
<label for="age">age</label>
    <input type="number" name="FN"><br>
    <input type="submit" name="submit" value="submit"><br>


</form>