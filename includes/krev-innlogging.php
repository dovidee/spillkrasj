<?php
// Sider som krever innlogging tar med denne rett etter includes/oppsett.php,
// altså før header.php skriver ut HTML.
if (!$loggetinn) {
    header('Location: login.php');
    exit;
}
