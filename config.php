<?php
// Sesuaikan konfigurasi database dengan XAMPP/phpMyAdmin.
$host = 'localhost'; $db = 'dimsum_aini'; $user = 'root'; $pass = '';
try { $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e) { die('Koneksi database gagal. Import database.sql terlebih dahulu, lalu periksa config.php.'); }
if (session_status() === PHP_SESSION_NONE) session_start();
define('WHATSAPP_ORDER_NUMBER', '6283110772017');
function rupiah($n){ return 'Rp'.number_format((float)$n,0,',','.'); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function logged_in(){ return !empty($_SESSION['user']); }
function is_admin(){ return logged_in() && $_SESSION['user']['role']==='admin'; }
function require_login(){ if(!logged_in()){ header('Location: login.php'); exit; } }
?>
