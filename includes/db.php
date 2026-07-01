<?php
$host = 'localhost';
$db   = 'fleure_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$PERENUAL_API_KEY = 'sk-pRFQ6a438eb1e448518510';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
try { $pdo = new PDO($dsn,$user,$pass,$options); } catch (PDOException $e) { die('Database connection error: '.$e->getMessage()); }
if (session_status() === PHP_SESSION_NONE) session_start();
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function is_admin(){ return isset($_SESSION['user']) && $_SESSION['user']['role_id']==1; }
function is_logged(){ return isset($_SESSION['user']); }
function redirect($url){ header('Location: '.$url); exit; }
?>
