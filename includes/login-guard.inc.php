<?php
// Lastes etter setup.inc.php på sider som krever innlogging.

if (!$loggetInn) {
    header('Location: login.php');
    exit;
}
