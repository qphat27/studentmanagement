<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $subjectID = $_POST['subjectID'];
   $subjectName = $_POST['subjectName'];
   $credit = $_POST['credit'];
   $isElective = $_POST['isElective'];

   $sql = "INSERT INTO subjects (SubjectID, SubjectName, Credit, IsElective)
           VALUES ('$subjectID','$subjectName','$credit','$isElective')";

   if ($conn->query($sql) === TRUE) {
      echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
   } else {
      echo "เกิดข้อผิดพลาด: " . $conn->error;
   }
}
?>

<h2>เพิ่มวิชา</h2>
<form method="POST" action="">
   รหัสวิชา: <input type="text" name="subjectID" required><br>
   ชื่อวิชา: <input type="text" name="subjectName" required><br>
   หน่วยกิต: <input type="text" name="credit" required><br>
   วิชาเลือก:
   <select name="isElective">
      <option value="1">ใช่</option>
      <option value="0">ไม่ใช่</option>
   </select><br>
   <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>