<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ระบบลงทะเบียนข้อมูลนักเรียน (Student Registration System)</title>
</head>

<body>
	<form action="insertdata.php" method="post">
	<h2 align="center">ระบบลงทะเบียนข้อมูลนักเรียน (Student Registration System)</h2>
	<hr width="75%"><p></p>
	<label for="prefix">คำนำหน้าชื่อ</label>
	<select name="prefix">
		<option value="">--เลือกคำนำหน้า--</option>	
		<option value="เด็กชาย">เด็กชาย</option>	
		<option value="เด็กหญิง">เด็กหญิง</option>	
		<option value="นาย">นาย</option>	
		<option value="นางสาว">นางสาว</option>	
	</select>
	<label for="firstname">ชื่อ :</label>
	<input type="text" name="firstname">
	<label for="lastname">นามสกุล :</label>
	<input type="text" name="lastname"><p></p>
	<label for="nickname">ชื่อเล่น :</label>
	<input type="text" name="nickname">
	<label for="gender">เพศ :</label>
	<input type="radio" name="s1" value="ชาย">
		<label for="s1">ชาย</label>
	<input type="radio" name="s1" value="หญิง">
		<label for="s1">หญิง</label><p></p>
	<label for="classroom">ระดับชั้น :</label>
	<select name="classroom">
		<option value="">--เลือกระดับชั้น--</option>
		<option value="ม.1">ม.1</option>
		<option value="ม.2">ม.2</option>
		<option value="ม.3">ม.3</option>
		<option value="ม.4">ม.4</option>
		<option value="ม.5">ม.5</option>
		<option value="ม.6">ม.6</option>
	</select>
	<label for="study_plan">แผนการเรียน :</label>
	<select name="study_plan">
		<option value="">--เลือกแผนการเรียน--</option>
		<option value="วิทยาศาสตร-คณิตศาสตร">วิทยาศาสตร-คณิตศาสตร</option>
		<option value="ภาษาอังกฤษ-คณิตศาสตร">ภาษาอังกฤษ-คณิตศาสตร</option>
		<option value="ภาษาอังกฤษ-ภาษาจีน">ภาษาอังกฤษ-ภาษาจีน</option>
		<option value="อื่น ๆ">อื่น ๆ</option>
		</select>
	<label for="phone">เบอร์โทรศัพท์ :</label>
	<input type="text" name="phone"><p></p>
	<button type="reset">ล้างข้อมูลทั้งหมด</button> <button type="submit">ส่งใบสมัคร</button>
		</form>
</body>
</html>