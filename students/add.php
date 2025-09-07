<?php require __DIR__ . '/auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['FullName'];
    $gender = $_POST['Gender'];
    $birthDate = $_POST['BirthDate'];
    $gpa = $_POST['GPA'];

    $sql = "INSERT INTO students (FullName, Gender, BirthDate, GPA) VALUES ('$name', '$gender', '$birthDate', '$gpa')";
    if ($conn->query($sql)) {
        echo "บันทึกนักเรียนเรียบร้อยแล้ว <a href='index.php'>กลับไปหน้าหลัก</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<h2>เพิ่มนักเรียน</h2>
<form method="POST">
    ชื่อ-สกุล: <input type="text" name="FullName" required><br>
    เพศ: <select name="Gender">
        <option value="ชาย">ชาย</option>
        <option value="หญิง">หญิง</option>
    </select><br>
    วันเกิด: <input type="date" name="BirthDate"><br>
    GPA: <input type="text"  name="GPA"><br>
    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>
