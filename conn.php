<?php
$conn = mysqli_connect("localhost","root","","school_from");
mysqli_set_charset($conn,"utf8mb4");
if ($conn){
	echo "เชื่อมต่อสำเร็จ";
}
?>