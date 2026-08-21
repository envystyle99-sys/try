<?php
// helpers: csrf, flash, escape
if (session_status() === PHP_SESSION_NONE) session_start();
function csrf_token(){ if(empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(16)); return $_SESSION['_csrf']; }
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST'){ $t=$_POST['_csrf']??''; if(!hash_equals($_SESSION['_csrf']??'', $t)) die('Invalid CSRF'); } }
function flash_set($m){ $_SESSION['_flash']=$m; }
function flash_get(){ $m = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $m; }
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
