<?php
require_once __DIR__ . '/../controller/initSession.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
$_SESSION = [];
session_destroy();
header('Location: login.php', true, 303);
exit;
