<?php
require_once __DIR__ . '/includes/auth.php';

loggUt();
header('Location: /ticketsystem/login.php?loggetut=1');
exit;
