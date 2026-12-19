<?php
require_once __DIR__ . "/auth.php";
requireAdmin();
require_once __DIR__ . "/controller.php";

if (!isset($cont)) {
    $cont = new Controller();
}
