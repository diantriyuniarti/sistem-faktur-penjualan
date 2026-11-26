<?php
/**
 * Logout
 * @file logout.php
 */

session_start();
require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth();
$auth->logout();

header("Location: /DIAN_ujikom/login.php");
exit();
