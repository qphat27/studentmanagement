<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
include "../includes/header.php";

// ดึงข้อมูลวิชาทั้งหมด
$sql = "SELECT * FROM subjects";
$result = $conn->query($sql);
?>

<h2>รายชื่อวิชา</h2>
<a href="add.php">+ เพิ่มวิชา</a>
<a href="./export.php" target="_blank">Export PDF (ภาษาไทย)</a>
<table border="1" cellpadding="5">
   <tr>
      <th>รหัสวิชา</th>
      <th>ชื่อวิชา</th>
      <th>หน่วยกิต</th>
      <th>วิชาเลือก</th>
      <th>จัดการ</th>
   </tr>

   <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
         <td><?= $row['SubjectID']; ?></td>
         <td><?= $row['SubjectName']; ?></td>
         <td><?= $row['Credit']; ?></td>
         <td><?= $row['IsElective'] ? 'ใช่' : 'ไม่ใช่'; ?></td>
         <td>
            <a href="edit.php?id=<?= $row['SubjectID'] ?>">แก้ไข</a> |
            <a href="delete.php?id=<?= $row['SubjectID'] ?>"
               onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
         </td>
      </tr>
   <?php endwhile; ?>
</table>

<?php include "../includes/footer.php"; ?>