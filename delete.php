<?php
include("config.php");
$d=$_GET['del'];
$sql=mysqli_query($con,"DELETE FROM students WHERE id='$d'");
if($sql)
{
	?>
	<script type="text/javascript" language="javascript">
	alert('Successfully Deleted');
	window.location="viewUsers.php";
	</script>
<?php

}
?>