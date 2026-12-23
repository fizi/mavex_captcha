<?php
/**
 * MAVEX CAPTCHA integration with e107 2.4.x secure_image hooks.
 *
 * The raw answer never leaves the server. The browser receives only an opaque
 * token and nine opaque image filenames. Verification atomically spends the
 * challenge before checking the answer.
 */
if (!defined('e107_INIT')) { exit; }

$captchaLanguageCode = defined('e_LANGUAGE') ? (string) e_LANGUAGE : 'English';
$captchaGlobalLanguage = dirname(__DIR__) . '/languages/' . $captchaLanguageCode . '/' . $captchaLanguageCode . '_global.php';
if (is_file($captchaGlobalLanguage)) { require_once $captchaGlobalLanguage; }
else { require_once dirname(__DIR__) . '/languages/English/English_global.php'; }

class mavex_captcha_override
{
    /** Request-local token cache: e107's create_code override bypasses its own token cache. */
    private static $requestTokens = array();

    private static function formKey($form)
    {
        return substr(trim((string) $form), 0, 32);
    }

    private static function getOrCreateToken($form)
    {
        $key = self::formKey($form);
        if (isset(self::$requestTokens[$key])) {
            $row = self::findChallenge(self::$requestTokens[$key]);
            if ($row && (string) $row['form_name'] === $key) {
                return self::$requestTokens[$key];
            }
        }
        self::$requestTokens[$key] = self::makeChallenge($key);
        return self::$requestTokens[$key];
    }

    private static function prefs()
    {
        $p = e107::getPlugConfig('mavex_captcha')->getPref();
        return is_array($p) ? $p : array();
    }

    private static function enabled()
    {
        $p = self::prefs();
        return !empty($p['enabled']);
    }

    private static function safeColor($value, $default)
    {
        $value = is_string($value) ? trim($value) : '';
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) ? strtoupper($value) : $default;
    }

    private static function imagePool()
    {
        // First six are positive examples (table-tennis balls); the rest are distractors.
        return array(
            'targets' => array('tile_01.svg','tile_02.svg','tile_03.svg','tile_04.svg','tile_05.svg','tile_06.svg'),
            'others' => array('tile_07.svg','tile_08.svg','tile_09.svg','tile_10.svg','tile_11.svg','tile_12.svg','tile_13.svg','tile_14.svg','tile_15.svg','tile_16.svg','tile_17.svg','tile_18.svg')
        );
    }

    private static function db()
    {
        return e107::getDb();
    }

    private static function makeChallenge($form)
    {
        $p = self::prefs();
        $mode = isset($p['captcha_type']) && $p['captcha_type'] === 'image' ? 'image' : 'text';
        if ($mode === 'text') {
            // Avoid visually ambiguous characters (0/O, 1/I, etc.).
            $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
            $code = '';
            for ($i = 0; $i < 6; $i++) { $code .= $alphabet[random_int(0, strlen($alphabet) - 1)]; }
            $challengeData = array('mode' => 'text', 'code' => $code);
            $answer = $code;
        } else {
            $pool = self::imagePool();
            $targets = $pool['targets'];
            $others = $pool['others'];
            shuffle($targets);
            shuffle($others);
            $tiles = array_merge(array_slice($targets, 0, 3), array_slice($others, 0, 6));
            shuffle($tiles);
            $answer = array();
            foreach ($tiles as $i => $tile) {
                if (in_array($tile, $pool['targets'], true)) { $answer[] = (string) $i; }
            }
            $challengeData = array('mode' => 'image', 'tiles' => $tiles);
        }
        $token = bin2hex(random_bytes(24));
        $ttl = isset($p['challenge_ttl']) ? (int) $p['challenge_ttl'] : 600;
        $ttl = max(120, min(1800, $ttl));
        $ip = e107::getIPHandler()->getIP(false);
        $ipHash = hash('sha256', (string) $ip);
        $now = time();
        $row = array(
            'token_hash' => hash('sha256', $token),
            'form_name' => substr((string) $form, 0, 32),
            'tile_data' => json_encode($challengeData),
            'answer_hash' => hash('sha256', is_array($answer) ? implode(',', $answer) : $answer),
            'ip_hash' => $ipHash,
            'created_at' => $now,
            'expires_at' => $now + $ttl,
            'used' => 0
        );
        self::db()->insert('mavex_captcha', $row);

        // Opportunistic bounded cleanup; never run a full-table cleanup on every request.
        if (random_int(1, 25) === 1) {
            self::db()->createQueryBuilder()->delete('mavex_captcha')->where('expires_at', '<', $now)->execute();
        }
        // Remove this visitor's unused challenges that are more than one hour old.
        self::db()->createQueryBuilder()->delete('mavex_captcha')
            ->where('ip_hash', $ipHash)->where('used', 0)->where('created_at', '<', $now - 3600)->execute();

        return $token;
    }

    public static function createCode($form = null)
    {
        if (!self::enabled()) { return ''; }
        try { return self::getOrCreateToken($form); }
        catch (Throwable $e) {
            e107::getDebug()->log('MAVEX CAPTCHA could not create a challenge: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Replace a pending challenge during an explicit refresh request.
     * The old token is spent before a new challenge is issued.
     */
    public static function refreshChallenge($token)
    {
        if (!self::enabled()) { return false; }
        $row = self::findChallenge($token);
        if (!$row) { return false; }
        $spent = self::db()->createQueryBuilder()->update('mavex_captcha')
            ->set('used', 1)->where('captcha_id', (int) $row['captcha_id'])
            ->where('used', 0)->where('expires_at', '>', time())->execute();
        if (!$spent) { return false; }
        $newToken = self::makeChallenge((string) $row['form_name']);
        self::$requestTokens[self::formKey($row['form_name'])] = $newToken;
        return $newToken;
    }

    private static function findChallenge($token)
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{48}$/', $token)) { return false; }
        return self::db()->createQueryBuilder()->select('*')->from('mavex_captcha')
            ->where('token_hash', hash('sha256', $token))->where('used', 0)
            ->where('expires_at', '>', time())->setMaxResults(1)->fetchRow();
    }

    public static function renderChallenge($form = null)
    {
        if (!self::enabled()) { return ''; }
        $token = self::getOrCreateToken($form);
        $row = self::findChallenge($token);
        if (!$row) { return '<div class="mavex-captcha-error">' . LAN_MAVEX_CAPTCHA_ERROR_UNAVAILABLE . '</div>'; }
        $data = json_decode($row['tile_data'], true);
        if (!is_array($data)) { return ''; }

        e107::css('mavex_captcha', 'css/captcha.css');
        if (isset($data['mode']) && $data['mode'] === 'text' && !empty($data['code'])) {
            $code = (string) $data['code'];
            $src = e_PLUGIN_ABS . 'mavex_captcha/captcha_image.php?id=' . rawurlencode($token);
            $html = '<div class="mavex-captcha mavex-captcha--text" data-mavex-captcha-text data-refresh-url="' . htmlspecialchars(e_PLUGIN_ABS . 'mavex_captcha/refresh.php', ENT_QUOTES, 'UTF-8') . '" data-msg-refresh-failed="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_REFRESH_FAILED, ENT_QUOTES, 'UTF-8') . '">';
            $html .= '<div class="mavex-captcha__text-row">';
            $html .= '<img class="mavex-captcha__image" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" width="138" height="44" alt="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_TEXT_IMAGE_ALT, ENT_QUOTES, 'UTF-8') . '">';
            $html .= '<button type="button" class="mavex-captcha__refresh" data-mavex-captcha-refresh aria-label="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_REFRESH_ARIA, ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_REFRESH_TITLE, ENT_QUOTES, 'UTF-8') . '"><span aria-hidden="true">↻</span></button>';
            $html .= '<input type="text" name="code_verify" class="form-control mavex-captcha__text-input" value="" maxlength="6" minlength="6" autocomplete="off" autocapitalize="off" spellcheck="false" required placeholder="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_INPUT_PLACEHOLDER, ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_INPUT_ARIA, ENT_QUOTES, 'UTF-8') . '">';
            $html .= '</div><div class="mavex-captcha__help">' . LAN_MAVEX_CAPTCHA_CASE_HELP . '</div></div>';
            e107::js('footer', e_PLUGIN_ABS . 'mavex_captcha/js/captcha.js');
            return $html;
        }
        $tiles = isset($data['tiles']) ? $data['tiles'] : array();
        if (!is_array($tiles) || count($tiles) !== 9) { return ''; }
        e107::js('footer', e_PLUGIN_ABS . 'mavex_captcha/js/captcha.js');
        $prefs = self::prefs();
        $headingColor = self::safeColor(isset($prefs['image_heading_color']) ? $prefs['image_heading_color'] : '', '#FFFFFF');
        $helpColor = self::safeColor(isset($prefs['image_help_color']) ? $prefs['image_help_color'] : '', '#D6E8F8');
        $statusColor = self::safeColor(isset($prefs['image_status_color']) ? $prefs['image_status_color'] : '', '#AFC5D9');
        $html = '<section class="mavex-captcha" data-mavex-captcha data-msg-status="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_IMAGE_STATUS, ENT_QUOTES, 'UTF-8') . '" data-msg-selected="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_IMAGE_SELECTED, ENT_QUOTES, 'UTF-8') . '" data-msg-required="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_IMAGE_SUBMIT_REQUIRED, ENT_QUOTES, 'UTF-8') . '" style="--mavex-captcha-heading-color:' . $headingColor . ';--mavex-captcha-help-color:' . $helpColor . ';--mavex-captcha-status-color:' . $statusColor . '">';
        $html .= '<div class="mavex-captcha__heading">' . LAN_MAVEX_CAPTCHA_IMAGE_HEADING . '</div>';
        $html .= '<div class="mavex-captcha__help">' . LAN_MAVEX_CAPTCHA_IMAGE_HELP . '</div>';
        $html .= '<div class="mavex-captcha__grid" role="group" aria-label="' . htmlspecialchars(LAN_MAVEX_CAPTCHA_IMAGE_GROUP, ENT_QUOTES, 'UTF-8') . '">';
        foreach ($tiles as $i => $tile) {
            $safe = basename((string) $tile);
            if (!preg_match('/^tile_[0-9]{2}\.svg$/', $safe)) { continue; }
            $src = e_PLUGIN_ABS . 'mavex_captcha/images/' . $safe;
            $html .= '<button type="button" class="mavex-captcha__tile" data-tile-index="' . (int) $i . '" aria-pressed="false" aria-label="' . htmlspecialchars(sprintf(LAN_MAVEX_CAPTCHA_IMAGE_TILE_ARIA, (int) $i + 1), ENT_QUOTES, 'UTF-8') . '">';
            $html .= '<img src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="" draggable="false"></button>';
        }
        $html .= '</div><div class="mavex-captcha__status" aria-live="polite">' . LAN_MAVEX_CAPTCHA_IMAGE_STATUS . '</div></section>';
        return $html;
    }

    public static function renderInput($form = null)
    {
        if (!self::enabled()) { return ''; }
        $token = self::getOrCreateToken($form);
        $row = self::findChallenge($token);
        $data = $row ? json_decode($row['tile_data'], true) : array();
        $textMode = is_array($data) && isset($data['mode']) && $data['mode'] === 'text';
        // In text mode the visible input is rendered beside the image in renderChallenge().
        // This method supplies only the shared hidden token. Image mode keeps its hidden answer field.
        $input = $textMode ? '' : '<input type="hidden" name="code_verify" value="" data-mavex-captcha-answer>';
        return '<input type="hidden" name="rand_num" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">' . $input .
            (!$textMode ? '<noscript><span class="mavex-captcha-error">' . LAN_MAVEX_CAPTCHA_NO_JAVASCRIPT . '</span></noscript>' : '');
    }

    public static function renderLabel()
    {
        return self::enabled() ? LAN_MAVEX_CAPTCHA_LABEL : '';
    }

    /**
     * e107's verify_code() returns true for a valid code and false otherwise.
     * invalidCode() uses the opposite convention (false means valid), so
     * invert that result for the legacy verify_code() caller.
     */
    public static function verifyCode($token = null, $answer = null, $form = null)
    {
        return self::invalidCode($token, $answer, $form) === false;
    }

    public static function invalidCode($token = null, $answer = null, $form = null)
    {
        if (!self::enabled()) { return false; }
        try {
            $row = self::findChallenge($token);
            if (!$row) { return LAN_MAVEX_CAPTCHA_INVALID; }
            // Enforce form and (optionally) IP binding before accepting.
            if ((string) $row['form_name'] !== (string) $form) { return LAN_MAVEX_CAPTCHA_INVALID; }
            $p = self::prefs();
            if (!empty($p['verify_ip'])) {
                $ipHash = hash('sha256', (string) e107::getIPHandler()->getIP(false));
                if (!hash_equals((string) $row['ip_hash'], $ipHash)) { return LAN_MAVEX_CAPTCHA_INVALID; }
            }
            $challengeData = json_decode($row['tile_data'], true);
            if (is_array($challengeData) && isset($challengeData['mode']) && $challengeData['mode'] === 'text') {
                // Text CAPTCHA is deliberately case-sensitive: preserve the exact six ASCII characters.
                $canonical = is_string($answer) ? trim($answer) : '';
                if (!preg_match('/^[A-Za-z2-9]{6}$/', $canonical)) { $canonical = ''; }
            } else {
                $claimed = is_string($answer) ? preg_replace('/[^0-8,]/', '', $answer) : '';
                $parts = ($claimed === '') ? array() : explode(',', $claimed);
                $parts = array_values(array_unique($parts));
                sort($parts, SORT_NUMERIC);
                $canonical = implode(',', $parts);
            }

            // Atomic single-use spend. Only one concurrent request can win.
            $spent = self::db()->createQueryBuilder()->update('mavex_captcha')
                ->set('used', 1)->where('captcha_id', (int) $row['captcha_id'])
                ->where('used', 0)->where('expires_at', '>', time())->execute();
            if (!$spent) { return LAN_MAVEX_CAPTCHA_INVALID; }
            return hash_equals((string) $row['answer_hash'], hash('sha256', $canonical)) ? false : LAN_MAVEX_CAPTCHA_INVALID;
        } catch (Throwable $e) {
            e107::getDebug()->log('MAVEX CAPTCHA verification error: ' . $e->getMessage());
            return LAN_MAVEX_CAPTCHA_INVALID;
        }
    }
}
