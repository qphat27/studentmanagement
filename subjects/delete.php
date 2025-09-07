<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";

if (!isset($_GET['id'])) {
   die("ไม่พบรหัสวิชา");
}

$id = $_GET['id'];

$conn->query("DELETE FROM enrollments WHERE SubjectID='$id'");

$sql = "DELETE FROM subjects WHERE SubjectID = $id";

if ($conn->query($sql)) {
   echo "ลบวิชาเรียบร้อย <a href='index.php'>กลับ</a>";
} else {
   echo "เกิดข้อผิดพลาด: " . $conn->error;
}
?>