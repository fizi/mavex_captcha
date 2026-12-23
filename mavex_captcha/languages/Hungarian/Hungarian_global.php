<?php
// MAVEX CAPTCHA nyelvi konstansok.
define('LAN_PLUGIN_MAVEX_CAPTCHA_NAME', 'MAVEX CAPTCHA');
define('LAN_PLUGIN_MAVEX_CAPTCHA_SUMMARY', 'Karakteres CAPTCHA és választható képkiválasztásos ellenőrzés e107 rendszerhez.');
define('LAN_PLUGIN_MAVEX_CAPTCHA_DESCRIPTION', 'Kompakt, hatkarakteres karakteres CAPTCHA alapértelmezésben, választható 3×3-as képkiválasztással.');
define('LAN_PLUGIN_MAVEX_CAPTCHA_ADMIN', 'MAVEX CAPTCHA beállítások');

// Shared CAPTCHA interface and color palette strings.
if (!defined('LAN_MAVEX_CAPTCHA_ERROR_UNAVAILABLE')) { define('LAN_MAVEX_CAPTCHA_ERROR_UNAVAILABLE', 'A CAPTCHA nem érhető el. Frissítsd az oldalt.'); }
if (!defined('LAN_MAVEX_CAPTCHA_TEXT_IMAGE_ALT')) { define('LAN_MAVEX_CAPTCHA_TEXT_IMAGE_ALT', 'Biztonsági ellenőrző karaktersor'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_ARIA')) { define('LAN_MAVEX_CAPTCHA_REFRESH_ARIA', 'Új CAPTCHA-kód kérése'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_TITLE')) { define('LAN_MAVEX_CAPTCHA_REFRESH_TITLE', 'Új kód kérése'); }
if (!defined('LAN_MAVEX_CAPTCHA_INPUT_PLACEHOLDER')) { define('LAN_MAVEX_CAPTCHA_INPUT_PLACEHOLDER', 'Kód beírása...'); }
if (!defined('LAN_MAVEX_CAPTCHA_INPUT_ARIA')) { define('LAN_MAVEX_CAPTCHA_INPUT_ARIA', 'A CAPTCHA-kód beírása'); }
if (!defined('LAN_MAVEX_CAPTCHA_CASE_HELP')) { define('LAN_MAVEX_CAPTCHA_CASE_HELP', 'A kis- és nagybetűk számítanak.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_HEADING')) { define('LAN_MAVEX_CAPTCHA_IMAGE_HEADING', 'Válaszd ki az összes asztaliteniszlabdát!'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_HELP')) { define('LAN_MAVEX_CAPTCHA_IMAGE_HELP', 'Koppints azokra a képekre, amelyeken labdát látsz.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_GROUP')) { define('LAN_MAVEX_CAPTCHA_IMAGE_GROUP', 'Képes CAPTCHA'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_TILE_ARIA')) { define('LAN_MAVEX_CAPTCHA_IMAGE_TILE_ARIA', '%d. kép'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_STATUS')) { define('LAN_MAVEX_CAPTCHA_IMAGE_STATUS', 'Jelöld meg a megfelelő képeket.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_SELECTED')) { define('LAN_MAVEX_CAPTCHA_IMAGE_SELECTED', 'Kijelölve: %d kép'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_SUBMIT_REQUIRED')) { define('LAN_MAVEX_CAPTCHA_IMAGE_SUBMIT_REQUIRED', 'A folytatáshoz jelölj ki legalább egy képet.'); }
if (!defined('LAN_MAVEX_CAPTCHA_NO_JAVASCRIPT')) { define('LAN_MAVEX_CAPTCHA_NO_JAVASCRIPT', 'A képes CAPTCHA használatához JavaScript szükséges.'); }
if (!defined('LAN_MAVEX_CAPTCHA_LABEL')) { define('LAN_MAVEX_CAPTCHA_LABEL', 'Biztonsági ellenőrzés'); }
if (!defined('LAN_MAVEX_CAPTCHA_INVALID')) { define('LAN_MAVEX_CAPTCHA_INVALID', 'Hibás kód! Próbáld újra!'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_FAILED')) { define('LAN_MAVEX_CAPTCHA_REFRESH_FAILED', 'Nem sikerült új kódot kérni. Frissítsd az oldalt.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_UNAVAILABLE')) { define('LAN_MAVEX_CAPTCHA_IMAGE_UNAVAILABLE', 'CAPTCHA nem érhető el'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_WHITE')) { define('LAN_MAVEX_CAPTCHA_COLOR_WHITE', '⚪ Fehér (#FFFFFF)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE', '🔹 Világoskék (#D6E8F8)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY')) { define('LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY', '🩶 Halványkékesszürke (#AFC5D9)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BLACK')) { define('LAN_MAVEX_CAPTCHA_COLOR_BLACK', '⚫ Fekete (#000000)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE', '🔵 Sötétkék (#18324F)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE', '🔵 Mélykék (#123D70)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE', '🔷 Élénk kék (#2563EB)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_BLUE', '🔹 Kék (#60A5FA)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_GREEN')) { define('LAN_MAVEX_CAPTCHA_COLOR_GREEN', '🟢 Zöld (#22C55E)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_YELLOW')) { define('LAN_MAVEX_CAPTCHA_COLOR_YELLOW', '🟡 Sárga (#FACC15)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_ORANGE')) { define('LAN_MAVEX_CAPTCHA_COLOR_ORANGE', '🟠 Narancs (#F97316)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_RED')) { define('LAN_MAVEX_CAPTCHA_COLOR_RED', '🔴 Piros (#EF4444)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_PURPLE')) { define('LAN_MAVEX_CAPTCHA_COLOR_PURPLE', '🟣 Lila (#A855F7)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY')) { define('LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY', '🩶 Szürkéskék (#64748B)'); }
