<?php
// MAVEX CAPTCHA language constants.
define('LAN_PLUGIN_MAVEX_CAPTCHA_NAME', 'MAVEX CAPTCHA');
define('LAN_PLUGIN_MAVEX_CAPTCHA_SUMMARY', 'Text CAPTCHA with optional image selection for e107.');
define('LAN_PLUGIN_MAVEX_CAPTCHA_DESCRIPTION', 'Compact six-character text CAPTCHA by default, with optional 3×3 image selection.');
define('LAN_PLUGIN_MAVEX_CAPTCHA_ADMIN', 'MAVEX CAPTCHA settings');

// Shared CAPTCHA interface and color palette strings.
if (!defined('LAN_MAVEX_CAPTCHA_ERROR_UNAVAILABLE')) { define('LAN_MAVEX_CAPTCHA_ERROR_UNAVAILABLE', 'CAPTCHA is unavailable. Please refresh the page.'); }
if (!defined('LAN_MAVEX_CAPTCHA_TEXT_IMAGE_ALT')) { define('LAN_MAVEX_CAPTCHA_TEXT_IMAGE_ALT', 'Security verification character image'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_ARIA')) { define('LAN_MAVEX_CAPTCHA_REFRESH_ARIA', 'Request a new CAPTCHA code'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_TITLE')) { define('LAN_MAVEX_CAPTCHA_REFRESH_TITLE', 'Request a new code'); }
if (!defined('LAN_MAVEX_CAPTCHA_INPUT_PLACEHOLDER')) { define('LAN_MAVEX_CAPTCHA_INPUT_PLACEHOLDER', 'Enter the code...'); }
if (!defined('LAN_MAVEX_CAPTCHA_INPUT_ARIA')) { define('LAN_MAVEX_CAPTCHA_INPUT_ARIA', 'Enter the CAPTCHA code'); }
if (!defined('LAN_MAVEX_CAPTCHA_CASE_HELP')) { define('LAN_MAVEX_CAPTCHA_CASE_HELP', 'Uppercase and lowercase letters are case-sensitive.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_HEADING')) { define('LAN_MAVEX_CAPTCHA_IMAGE_HEADING', 'Select all table-tennis balls!'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_HELP')) { define('LAN_MAVEX_CAPTCHA_IMAGE_HELP', 'Tap the images that show a ball.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_GROUP')) { define('LAN_MAVEX_CAPTCHA_IMAGE_GROUP', 'Image CAPTCHA'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_TILE_ARIA')) { define('LAN_MAVEX_CAPTCHA_IMAGE_TILE_ARIA', 'Image %d'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_STATUS')) { define('LAN_MAVEX_CAPTCHA_IMAGE_STATUS', 'Select the matching images.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_SELECTED')) { define('LAN_MAVEX_CAPTCHA_IMAGE_SELECTED', 'Selected: %d image(s)'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_SUBMIT_REQUIRED')) { define('LAN_MAVEX_CAPTCHA_IMAGE_SUBMIT_REQUIRED', 'Select at least one image to continue.'); }
if (!defined('LAN_MAVEX_CAPTCHA_NO_JAVASCRIPT')) { define('LAN_MAVEX_CAPTCHA_NO_JAVASCRIPT', 'JavaScript is required to use the image CAPTCHA.'); }
if (!defined('LAN_MAVEX_CAPTCHA_LABEL')) { define('LAN_MAVEX_CAPTCHA_LABEL', 'Security verification'); }
if (!defined('LAN_MAVEX_CAPTCHA_INVALID')) { define('LAN_MAVEX_CAPTCHA_INVALID', 'Invalid code! Please try again.'); }
if (!defined('LAN_MAVEX_CAPTCHA_REFRESH_FAILED')) { define('LAN_MAVEX_CAPTCHA_REFRESH_FAILED', 'Could not request a new code. Please refresh the page.'); }
if (!defined('LAN_MAVEX_CAPTCHA_IMAGE_UNAVAILABLE')) { define('LAN_MAVEX_CAPTCHA_IMAGE_UNAVAILABLE', 'CAPTCHA unavailable'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_WHITE')) { define('LAN_MAVEX_CAPTCHA_COLOR_WHITE', '⚪ White (#FFFFFF)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE', '🔹 Light blue (#D6E8F8)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY')) { define('LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY', '🩶 Pale blue-grey (#AFC5D9)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BLACK')) { define('LAN_MAVEX_CAPTCHA_COLOR_BLACK', '⚫ Black (#000000)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE', '🔵 Dark blue (#18324F)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE', '🔵 Deep blue (#123D70)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE', '🔷 Bright blue (#2563EB)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_BLUE')) { define('LAN_MAVEX_CAPTCHA_COLOR_BLUE', '🔹 Blue (#60A5FA)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_GREEN')) { define('LAN_MAVEX_CAPTCHA_COLOR_GREEN', '🟢 Green (#22C55E)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_YELLOW')) { define('LAN_MAVEX_CAPTCHA_COLOR_YELLOW', '🟡 Yellow (#FACC15)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_ORANGE')) { define('LAN_MAVEX_CAPTCHA_COLOR_ORANGE', '🟠 Orange (#F97316)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_RED')) { define('LAN_MAVEX_CAPTCHA_COLOR_RED', '🔴 Red (#EF4444)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_PURPLE')) { define('LAN_MAVEX_CAPTCHA_COLOR_PURPLE', '🟣 Purple (#A855F7)'); }
if (!defined('LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY')) { define('LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY', '🩶 Slate blue-grey (#64748B)'); }
