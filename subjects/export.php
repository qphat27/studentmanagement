<?php
require __DIR__ . '../../auth_secure.php';
include "../config/db.php";
require("../fpdf/fpdf.php");

class PDF extends FPDF
{
   function Header()
   {
      $this->AddFont('THSarabunNew', '', 'THSarabunNew.php');
      $this->SetFont('THSarabunNew', '', 16);
      $this->Cell(0, 10, iconv('UTF-8', 'cp874', 'ระบบรายงานของโรงเรียน'), 0, 1, 'C');
      $this->Ln(2);
   }

   function Footer()
   {
      $this->SetY(-15);
      $this->SetFont('THSarabunNew', '', 12);
      $this->Cell(0, 10, iconv('UTF-8', 'cp874', 'หน้า') . $this->PageNo(), 0, 0, 'C');
   }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->AddFont('THSarabunNew', '', 'THSarabunNew.php');
$pdf->AddFont('THSarabunNew', 'B', 'THSarabunNew.php');

// ----------------- รายชื่อวิชา -----------------
$pdf->SetFont('THSarabunNew', 'B', 18);
$pdf->Cell(0, 8, iconv('UTF-8', 'cp874', 'รายงานรายชื่อวิชา'), 0, 1, 'C');
$pdf->Ln(4);

$subColWidths = [30, 70, 30, 30];
$subMarginLeft = ($pdf->GetPageWidth() - array_sum($subColWidths)) / 2;

// หัวตารางวิชา
$pdf->SetFont('THSarabunNew', 'B', 14);
$pdf->SetX($subMarginLeft);
$pdf->Cell($subColWidths[0], 10, iconv('UTF-8', 'cp874', 'รหัสวิชา'), 1, 0, 'C');
$pdf->Cell($subColWidths[1], 10, iconv('UTF-8', 'cp874', 'ชื่อวิชา'), 1, 0, 'C');
$pdf->Cell($subColWidths[2], 10, iconv('UTF-8', 'cp874', 'หน่วยกิต'), 1, 0, 'C');
$pdf->Cell($subColWidths[3], 10, iconv('UTF-8', 'cp874', 'วิชาเลือก'), 1, 1, 'C');

// ดึงข้อมูลวิชา
$sqlSubjects = "SELECT SubjectID, SubjectName, Credit, IsElective FROM subjects";
$resultSubjects = $conn->query($sqlSubjects);

$pdf->SetFont('THSarabunNew', '', 14);
while ($row = $resultSubjects->fetch_assoc()) {
   $pdf->SetX($subMarginLeft);
   $pdf->Cell($subColWidths[0], 10, iconv('UTF-8', 'cp874', $row['SubjectID']), 1, 0, 'C');
   $pdf->Cell($subColWidths[1], 10, iconv('UTF-8', 'cp874', $row['SubjectName']), 1, 0, 'L');
   $pdf->Cell($subColWidths[2], 10, iconv('UTF-8', 'cp874', $row['Credit']), 1, 0, 'C');
   $pdf->Cell($subColWidths[3], 10, iconv('UTF-8', 'cp874', $row['IsElective'] ? 'ใช่' : 'ไม่ใช่'), 1, 1, 'C');
}

// ----------------- รายการลงทะเบียน -----------------
$pdf->AddPage();
$pdf->SetFont('THSarabunNew', 'B', 18);
$pdf->Cell(0, 8, iconv('UTF-8', 'cp874', 'รายงานการลงทะเบียน'), 0, 1, 'C');
$pdf->Ln(4);

$enrollColWidths = [20, 60, 60, 30];
$enrollMarginLeft = ($pdf->GetPageWidth() - array_sum($enrollColWidths)) / 2;

// หัวตาราง enrollments
$pdf->SetFont('THSarabunNew', 'B', 14);
$pdf->SetX($enrollMarginLeft);
$pdf->Cell($enrollColWidths[0], 10, iconv('UTF-8', 'cp874', 'ID'), 1, 0, 'C');
$pdf->Cell($enrollColWidths[1], 10, iconv('UTF-8', 'cp874', 'นักเรียน'), 1, 0, 'C');
$pdf->Cell($enrollColWidths[2], 10, iconv('UTF-8', 'cp874', 'วิชา'), 1, 0, 'C');
$pdf->Cell($enrollColWidths[3], 10, iconv('UTF-8', 'cp874', 'วันที่ลงทะเบียน'), 1, 1, 'C');

// ดึงข้อมูล enrollments พร้อม join เพื่อชื่อ student/subject
$sqlEnroll = "SELECT e.EnrollmentID, s.FullName, sub.SubjectName, e.EnrollDate
              FROM enrollments e
              JOIN students s ON e.StudentID = s.StudentID
              JOIN subjects sub ON e.SubjectID = sub.SubjectID";
$resultEnroll = $conn->query($sqlEnroll);

$pdf->SetFont('THSarabunNew', '', 14);
while ($row = $resultEnroll->fetch_assoc()) {
   $pdf->SetX($enrollMarginLeft);
   $pdf->Cell($enrollColWidths[0], 10, iconv('UTF-8', 'cp874', $row['EnrollmentID']), 1, 0, 'C');
   $pdf->Cell($enrollColWidths[1], 10, iconv('UTF-8', 'cp874', $row['FullName']), 1, 0, 'L');
   $pdf->Cell($enrollColWidths[2], 10, iconv('UTF-8', 'cp874', $row['SubjectName']), 1, 0, 'L');
   $pdf->Cell($enrollColWidths[3], 10, iconv('UTF-8', 'cp874', $row['EnrollDate']), 1, 1, 'C');
}

$pdf->Output('I', 'subject_enrollment_report.pdf');