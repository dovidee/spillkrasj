<?php
/**
 * Sender brukere som ikke er logget inn, til login.php.
 *
 * Lastes etter setup.inc.php på sider som krever innlogging.
 *
 * @since 2.0.0
 */

if (!$innlogging->loggetInn) {
    header('Location: login.php');
    exit;
}
