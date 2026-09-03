<?php
// Konverter "" og ' til HTML-entiteter for å forhindre XSS-angrep, og UTF-8 for å støtte "ÅØÆ"
function escape($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}