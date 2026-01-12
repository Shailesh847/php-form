<?php
include ("connection.php");
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

?>



<form method="post" enctype="multipart/form-data">
    title : <input type="text" name="title">
    description : <input type="text" name="description">
    image : <input type="file" name="img_path"><br>
    <input type="submit" name="post" value="Add post">

</form>