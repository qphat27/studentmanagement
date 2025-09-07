<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php

include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
    die("ไม่พบนักเรียน");
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['fullname'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $gpa = $_POST['gpa'];

    $sql = "UPDATE students SET FullName = '$name', Gender = '$gender', BirthDate = '$birthdate', GPA = '$gpa' WHERE StudentID= $id";

    if (mysqli_query($conn, $sql)) {
        echo "แก้ไขข้อมูลนักเรียนเรียบร้อยแล้ว <a href='index.php'>กลับไปหน้าหลัก</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} else {
    $sql = "SELECT * FROM students WHERE StudentID = $id";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        die("ไม่พบนักเรียน");
    }

    $student = $result->fetch_assoc();
}
?>

<h2>แก้ไขข้อมูลนักเรียนเรียบ</h2>
<form method="POST">
    ชื่อ-นามสกุล: <input type="text" name="fullname" value="<?= $student['FullName'] ?>" required><br>
    เพศ:
    <select name="gender" >
        <option value="M" <?= ($student['Gender'] == 'M' )? "selected" : "" ?>>ชาย</option>
        <option value="F" <?= ($student['Gender'] == 'F' )? "selected" : "" ?>>หญิง</option>
    </select><br>
    วันเกิด: <input type="date" name="birthdate" value="<?= $student['BirthDate'] ?>" ><br>
    GPA: <input type="text"  name="gpa" value="<?= $student['GPA'] ?>"><br>
    <button type="submit" >บันทึก</button>
</form>

<?php include_once "../includes/footer.php"; ?>