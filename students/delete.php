<?php require __DIR__ . '/auth_secure.php'; ?>
<?php
include "../config/db.php";

if (!isset($_GET['id'])) {
    die("ไม่พบรหัสนักเรียน");
}

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE StudentID=$id";

if ($conn->query($sql)) {
    echo "ลบนักเรียนเรียบร้อยแล้ว <a href='index.php'>กลับไปหน้าหลัก</a>";
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}
?>