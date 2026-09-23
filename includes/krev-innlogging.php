<?php
// Sider som krever innlogging inkluderer denne rett etter auth.php,
// altså før header.php skriver ut HTML.
if (!$loggetinn) {
    header('Location: /ticketsystem/login.php');
    exit;
}
