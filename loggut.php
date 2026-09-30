<?php
// Logg ut og send brukeren til login, som viser varselet "Logget ut".
require_once __DIR__ . '/includes/oppsett.php';

loggUt();
header('Location: login.php?loggetut=1');
exit;
