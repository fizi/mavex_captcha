<?php
/**
 * MAVEX CAPTCHA e107 integration bootstrap.
 * Registers method overrides only; no e107 core file is modified.
 */
if (!defined('e107_INIT')) { exit; }

$captchaPrefs = e107::getPlugConfig('mavex_captcha')->getPref();
if (!is_array($captchaPrefs) || empty($captchaPrefs['enabled'])) { return; }

$overrideFile = __DIR__ . '/handlers/captcha_override.php';
$override = e107::getOverride();
$override->replace('secure_image::create_code', 'mavex_captcha_override::createCode', $overrideFile);
$override->replace('secure_image::r_image', 'mavex_captcha_override::renderChallenge', $overrideFile);
$override->replace('secure_image::renderInput', 'mavex_captcha_override::renderInput', $overrideFile);
$override->replace('secure_image::renderLabel', 'mavex_captcha_override::renderLabel', $overrideFile);
$override->replace('secure_image::invalidCode', 'mavex_captcha_override::invalidCode', $overrideFile);
$override->replace('secure_image::verify_code', 'mavex_captcha_override::verifyCode', $overrideFile);

// Assets are registered only on pages that actually render the CAPTCHA.
