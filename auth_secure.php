<?php
// บังคับล็อกอินสำหรับทุกหน้า (เวอร์ชันปลอดภัย)
if (session_status() === PHP_SESSION_NONE) {
  session_name('STUMANSESS');
  session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  session_start();
}
 
// คำนวณ BASE PATH ของโปรเจ็กต์ (เช่น "", หรือ "/studentmanagement")
$doc = rtrim(str_replace('\\','/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$app = rtrim(str_replace('\\','/', realpath(__DIR__)), '/'); // __DIR__ อยู่ที่รากโปรเจ็กต์
$BASE = str_replace($doc, '', $app); // ผลลัพธ์: "" หรือ "/ชื่อโฟลเดอร์"
 
if (empty($_SESSION['user_id'])) {
  $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/');
  header("Location: {$BASE}/login_secure.php?redirect={$redirect}");
  exit;
}