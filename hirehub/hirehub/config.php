<?php
session_start();
$db = new mysqli('localhost', 'root', '', 'hirehub');
if ($db->connect_error) die('Database error: ' . $db->connect_error);
$db->set_charset('utf8mb4');
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function q($sql, $t = '', ...$p) { global $db; $s = $db->prepare($sql); if ($t) $s->bind_param($t, ...$p); $s->execute(); return $s; }
function rows($s) { return $s->get_result()->fetch_all(MYSQLI_ASSOC); }
function row($s) { return $s->get_result()->fetch_assoc(); }
function need($role = null) {
  if (empty($_SESSION['u'])) { header('Location: login.php'); exit; }
  if ($role && $_SESSION['u']['role'] != $role) { header('Location: index.php'); exit; }
}
function flash($m = null) { if ($m) { $_SESSION['f'] = $m; return ''; } $f = $_SESSION['f'] ?? ''; unset($_SESSION['f']); return $f; }
function go($p) { header("Location: $p"); exit; }
