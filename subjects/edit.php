<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
   die("ไม่พบรหัสวิชา");
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $subjectName = $_POST['subjectName'];
   $credit = $_POST['credit'];
   $isElective = $_POST['isElective'];

   $sql = "UPDATE subjects SET 
            SubjectName='$subjectName',
            Credit='$credit',
            IsElective='$isElective'
           WHERE SubjectID='$id'";

   if ($conn->query($sql)) {
      echo "แก้ไขข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
   } else {
      echo "เกิดข้อผิดพลาด: " . $conn->error;
   }
} else {
   $sql = "SELECT * FROM subjects WHERE SubjectID='$id'";
   $result = $conn->query($sql);

   if ($result->num_rows == 0) {
      die("ไม่พบวิชาที่ต้องการแก้ไข");
   }

   $subject = $result->fetch_assoc();
}
?>

<h2>แก้ไขข้อมูลวิชา</h2>
<form method="POST">
   ชื่อวิชา: <input type="text" name="subjectName" value="<?= $subject['SubjectName'] ?>" required><br>
   หน่วยกิต: <input type="text" name="credit" value="<?= $subject['Credit'] ?>" required><br>
   วิชาเลือก:
   <select name="isElective">
      <option value="1" <?= ($subject['IsElective'] == "1") ? "selected" : "" ?>>ใช่</option>
      <option value="0" <?= ($subject['IsElective'] == "0") ? "selected" : "" ?>>ไม่ใช่</option>
   </select><br>
   <button type="submit">บันทึกการแก้ไข</button>
</form>

<?php include "../includes/footer.php"; ?>