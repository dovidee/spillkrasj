<?php
require_once __DIR__ . '/includes/oppsett.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

loggUt();
header('Location: login.php?loggetut=1');
exit;
