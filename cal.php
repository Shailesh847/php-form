<?php
if(isset($_POST['add'])){
    $n1=$_POST['fn'];
    $n2=$_POST['sn'];
    echo "sum ".$res=$n1+$n2;
    
}
if(isset($_POST['sub'])){
    $n1=$_POST['fn'];
    $n2=$_POST['sn'];
    echo "sub ".$res=$n1-$n2;
    
}
if(isset($_POST['pro'])){
    $n1=$_POST['fn'];
    $n2=$_POST['sn'];
    echo "pro ".$res=$n1*$n2;
    
}
if(isset($_POST['div'])){
    $n1=$_POST['fn'];
    $n2=$_POST['sn'];
    echo "div ".$res=$n1/$n2;
    
}
?>
<form method="post">
    first number:<input type="text" name="fn"><br> 
    second number:<input type="text" name="sn"><br> 
    <input type="submit" name="add" value="+">
    <input type="submit" name="sub" value="-">
    <input type="submit" name="pro" value="*">
    <input type="submit" name="div" value="/">
</form>
