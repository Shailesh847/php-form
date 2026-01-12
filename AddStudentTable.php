<?php
include("connection.php");
$sql="select * from studentss order by id desc";
$rs=mysqli_query($con,$sql);
$row=mysqli_fetch_array($rs);
?>
<table border="1" width="60%" align="center">
<tr>
	<td align="right" colspan="5">
		<a href="add_students.php">Add Students</a>
	</td>
</tr>
<tr>
	<th>S.No</th><th>Name</th><th>Email</th>
	<th>Marks</th><th>Action</th>
</tr>
<tr>
		<?php while($row=mysqli_fetch_array($rs)) { ?>
	
		<th><?php echo $row['ID'];?></th>
		<th><?php echo $row['name'];?></th>
		<th><?php echo $row['email'];?></th>
		<th><?php echo $row['marks'];?></th>
		<th ><a href="delete.php ? ID=<?php echo $row['ID']; ?>">delete</a></th>
</tr>
<?php } ?>
</table>