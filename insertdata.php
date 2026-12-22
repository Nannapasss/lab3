<?php
//เชื่อมต่อฐานข้อมูล
include('conn.php');

//รับจากฟอร์ม
$prefix = $_POST["prefix"];
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$nickname = $_POST["nickname"];
$gender = $_POST["gender"];
$classroom = $_POST["classroom"];
$study_plan = $_POST["study_plan"];
$phone = $_POST["phone"];

//เพิ่มไปในฐานข้อมูล
$sql = "INSERT INTO  students (prefix,firstname,lastname,nickname,gender,classroom,study_plan,phone)
       VALUES('$prefix','$firstname','$lastname','$nickname','$gender','$classroom','$study_plan','$phone' )";
//รับำสั่ง SQL 
$result = mysqli_query($conn,$sql);
//ตรวจสอบการทำงานของคำสั่ง Insert
if ($result){
echo "<script type = 'text/javascript'>";
echo "alert('บันทึกข้อมูลสำเร็จ!');";
echo "window.location = 'index.php';"; //เมื่อบันทึกเสร็จต้องการให้ไปหน้าไหน
echo "</script>";
exit(0);
} else{
echo mysqli_error($conn);
}
//ปิดการเชื่อมต่อ
mysqli_close($conn)
	
?>