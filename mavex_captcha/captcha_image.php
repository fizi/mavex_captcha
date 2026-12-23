<?php
/** Server-rendered raster CAPTCHA image. The solution is never sent as SVG/text markup. */
require_once('../../class2.php');
$captchaLanguageCode = defined('e_LANGUAGE') ? (string) e_LANGUAGE : 'English';
$captchaGlobalLanguage = __DIR__ . '/languages/' . $captchaLanguageCode . '/' . $captchaLanguageCode . '_global.php';
if (is_file($captchaGlobalLanguage)) { require_once $captchaGlobalLanguage; }
else { require_once __DIR__ . '/languages/English/English_global.php'; }
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function mavexCaptchaImageError()
{
    http_response_code(404);
    if (function_exists('imagecreatetruecolor')) {
        $im = imagecreatetruecolor(138, 44);
        $bg = imagecolorallocate($im, 238, 245, 252);
        $fg = imagecolorallocate($im, 80, 105, 130);
        imagefill($im, 0, 0, $bg);
        imagestring($im, 1, 5, 18, LAN_MAVEX_CAPTCHA_IMAGE_UNAVAILABLE, $fg);
        imagepng($im);
        imagedestroy($im);
    }
    exit;
}

if (!function_exists('imagecreatetruecolor') || !function_exists('imagettftext')) { mavexCaptchaImageError(); }
$token = isset($_GET['id']) ? (string) $_GET['id'] : '';
if (!preg_match('/^[a-f0-9]{48}$/', $token)) { mavexCaptchaImageError(); }
$row = e107::getDb()->createQueryBuilder()->select('*')->from('mavex_captcha')
    ->where('token_hash', hash('sha256', $token))->where('used', 0)
    ->where('expires_at', '>', time())->setMaxResults(1)->fetchRow();
if (!$row) { mavexCaptchaImageError(); }
$data = json_decode($row['tile_data'], true);
if (!is_array($data) || !isset($data['mode'], $data['code']) || $data['mode'] !== 'text') { mavexCaptchaImageError(); }

$im = imagecreatetruecolor(138, 44);
$bg1 = imagecolorallocate($im, 239, 247, 255);
$bg2 = imagecolorallocate($im, 211, 231, 248);
$line = imagecolorallocatealpha($im, 91, 145, 190, 78);
$text = imagecolorallocate($im, 22, 70, 112);
for ($y = 0; $y < 44; $y++) {
    $ratio = $y / 43;
    $r = (int) (239 - 28 * $ratio); $g = (int) (247 - 16 * $ratio); $b = (int) (255 - 7 * $ratio);
    $c = imagecolorallocate($im, $r, $g, $b);
    imageline($im, 0, $y, 137, $y, $c);
}
imagesetthickness($im, 1);
for ($i = 0; $i < 10; $i++) {
    imageline($im, random_int(0, 137), random_int(0, 43), random_int(0, 137), random_int(0, 43), $line);
}
$font = realpath(__DIR__ . '/fonts/DejaVuSans.ttf');
if (!$font || !is_readable($font)) { mavexCaptchaImageError(); }
$code = (string) $data['code'];
$angles = array(-6, 4, -3, 5, -4, 3);
for ($i = 0; $i < strlen($code); $i++) {
    imagettftext($im, 17, $angles[$i % 6], 7 + ($i * 20), 30 + (($i % 2) ? -1 : 1), $text, $font, $code[$i]);
}
imagepng($im);
imagedestroy($im);
