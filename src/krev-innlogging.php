<?php
// Sider som krever innlogging tar med denne rett etter src/oppsett.php,
// altså før header.php skriver ut HTML.
if (!$loggetinn) {
    header('Location: login.php');
    exit;
}
