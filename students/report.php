<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
require('../fpdf/fpdf.php');

class PDF extends FPDF {
    function Header() {
        $this->AddFont('THSarabunNew', '', 'THSarabunNew.php');
        $this->SetFont('THSarabunNew', '', 16);
        $this->Cell(0, 10,iconv('UTF-8', 'TIS-620', 'รายงานข้อมูลนักเรียน'), 0, 1, 'C');
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('THSarabunNew', '', 8);
        $this->Cell(0, 10,iconv('UTF-8', 'TIS-620', 'หน้าที่ ').$this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();

$pdf->AddFont('THSarabunNew', '', 'THSarabunNew.php');
$pdf->AddFont('THSarabunNew', 'B', 'THSarabunNew.php');

$pdf->SetFont('THSarabunNew', 'B', 18);
$pdf->Cell(0, 8, iconv('UTF-8', 'cp874', 'รายงานข้อมูลนักเรียน'), 0, 1, 'C');
$pdf->Ln(4);

$colwidths = [20, 60, 20, 40, 20];
$tablewidth = array_sum($colwidths);
$pagewidth = $pdf->GetPageWidth();
$marginLeft = ($pdf->GetPageWidth() - $tablewidth) / 2;

$pdf->SetFont('THSarabunNew', 'B', 14);
$pdf->SetX($marginLeft);
$pdf->Cell($colwidths[0], 10, iconv('UTF-8', 'cp874', 'ID'), 1, 0, 'C');
$pdf->Cell($colwidths[1], 10, iconv('UTF-8', 'cp874', 'ชื่อ-สกุล'), 1, 0, 'C');
$pdf->Cell($colwidths[2], 10, iconv('UTF-8', 'cp874', 'เพศ'), 1, 0, 'C');
$pdf->Cell($colwidths[3], 10, iconv('UTF-8', 'cp874', 'วันเกิด'), 1, 0, 'C');
$pdf->Cell($colwidths[4], 10, iconv('UTF-8', 'cp874', 'GPA'), 1, 1, 'C');

$sql = "SELECT StudentID, FullName, Gender, BirthDate, GPA FROM students";
$result = $conn->query($sql);

$pdf->SetFont('THSarabunNew', '', 14);
while($row = $result->fetch_assoc()) {
    $pdf->SetX($marginLeft);
    $pdf->Cell($colwidths[0], 10, iconv('UTF-8', 'cp874', $row['StudentID']), 1, 0, 'C');
    $pdf->Cell($colwidths[1], 10, iconv('UTF-8', 'cp874', $row['FullName']), 1, 0, 'C');
    $pdf->Cell($colwidths[2], 10, iconv('UTF-8', 'cp874', $row['Gender']), 1, 0, 'C');
    $pdf->Cell($colwidths[3], 10, iconv('UTF-8', 'cp874', $row['BirthDate']), 1, 0, 'C');
    $pdf->Cell($colwidths[4], 10, iconv('UTF-8', 'cp874', $row['GPA']), 1, 1, 'C');
}

$pdf->Output('D', 'student_report.pdf');
?>