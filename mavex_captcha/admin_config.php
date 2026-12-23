<?php
/**
 * MAVEX CAPTCHA administration.
 * Uses the native e107 preference form and admin dispatcher.
 */
require_once('../../class2.php');

if (!getperms('P')) {
    e107::redirect('admin');
    exit;
}

// Load the language file before the dispatcher reads menu captions.
$languageCode = defined('e_LANGUAGE') ? (string) e_LANGUAGE : 'English';
$languageFile = __DIR__ . '/languages/' . $languageCode . '/admin.php';
if (is_file($languageFile)) {
    require_once $languageFile;
} else {
    require_once __DIR__ . '/languages/English/admin.php';
}
$globalLanguageFile = __DIR__ . '/languages/' . $languageCode . '/' . $languageCode . '_global.php';
if (is_file($globalLanguageFile)) { require_once $globalLanguageFile; }
else { require_once __DIR__ . '/languages/English/English_global.php'; }

e107::css('mavex_captcha', 'css/admin.css');

class mavex_captcha_adminArea extends e_admin_dispatcher
{
    protected $modes = array(
        'main' => array(
            'controller' => 'mavex_captcha_admin_ui',
            'path' => null,
            'ui' => 'e_admin_form_ui',
            'uipath' => null
        )
    );

    protected $adminMenu = array(
        'main/prefs' => array('caption' => LAN_MAVEX_CAPTCHA_ADMIN_GENERAL, 'perm' => 'P', 'icon' => 'fas-cogs')
    );

    protected $menuTitle = 'MAVEX CAPTCHA';
    protected $adminMenuIcon = 'e-plugins-24';
}

class mavex_captcha_admin_ui extends e_admin_ui
{
    protected $pluginTitle = 'MAVEX CAPTCHA';
    protected $pluginName = 'mavex_captcha';

    protected $prefs = array(
        'enabled' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_ENABLED,
            'type' => 'boolean',
            'data' => 'int',
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_INTRO
        ),
        'captcha_type' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_TYPE,
            'type' => 'dropdown',
            'data' => 'str',
            'writeParms' => array(
                'optArray' => array(
                    'text' => LAN_MAVEX_CAPTCHA_ADMIN_TEXT,
                    'image' => LAN_MAVEX_CAPTCHA_ADMIN_IMAGE
                )
            )
        ),
        'verify_ip' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_VERIFY_IP,
            'type' => 'boolean',
            'data' => 'int',
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_VERIFY_IP_HELP
        ),
        'challenge_ttl' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_TTL,
            'type' => 'number',
            'data' => 'int',
            'writeParms' => array('min' => 120, 'max' => 1800, 'step' => 60),
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_TTL_HELP
        ),
        'image_heading_color' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_HEADING_COLOR,
            'type' => 'dropdown',
            'data' => 'str',
            'writeParms' => array('optArray' => array(
                    '#FFFFFF' => LAN_MAVEX_CAPTCHA_COLOR_WHITE,
                    '#D6E8F8' => LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE,
                    '#AFC5D9' => LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY,
                    '#000000' => LAN_MAVEX_CAPTCHA_COLOR_BLACK,
                    '#18324F' => LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE,
                    '#123D70' => LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE,
                    '#2563EB' => LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE,
                    '#60A5FA' => LAN_MAVEX_CAPTCHA_COLOR_BLUE,
                    '#22C55E' => LAN_MAVEX_CAPTCHA_COLOR_GREEN,
                    '#FACC15' => LAN_MAVEX_CAPTCHA_COLOR_YELLOW,
                    '#F97316' => LAN_MAVEX_CAPTCHA_COLOR_ORANGE,
                    '#EF4444' => LAN_MAVEX_CAPTCHA_COLOR_RED,
                    '#A855F7' => LAN_MAVEX_CAPTCHA_COLOR_PURPLE,
                    '#64748B' => LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY
                )),
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_COLOR_HELP
        ),
        'image_help_color' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_HELP_COLOR,
            'type' => 'dropdown',
            'data' => 'str',
            'writeParms' => array('optArray' => array(
                    '#FFFFFF' => LAN_MAVEX_CAPTCHA_COLOR_WHITE,
                    '#D6E8F8' => LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE,
                    '#AFC5D9' => LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY,
                    '#000000' => LAN_MAVEX_CAPTCHA_COLOR_BLACK,
                    '#18324F' => LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE,
                    '#123D70' => LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE,
                    '#2563EB' => LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE,
                    '#60A5FA' => LAN_MAVEX_CAPTCHA_COLOR_BLUE,
                    '#22C55E' => LAN_MAVEX_CAPTCHA_COLOR_GREEN,
                    '#FACC15' => LAN_MAVEX_CAPTCHA_COLOR_YELLOW,
                    '#F97316' => LAN_MAVEX_CAPTCHA_COLOR_ORANGE,
                    '#EF4444' => LAN_MAVEX_CAPTCHA_COLOR_RED,
                    '#A855F7' => LAN_MAVEX_CAPTCHA_COLOR_PURPLE,
                    '#64748B' => LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY
                )),
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_COLOR_HELP
        ),
        'image_status_color' => array(
            'title' => LAN_MAVEX_CAPTCHA_ADMIN_STATUS_COLOR,
            'type' => 'dropdown',
            'data' => 'str',
            'writeParms' => array('optArray' => array(
                    '#FFFFFF' => LAN_MAVEX_CAPTCHA_COLOR_WHITE,
                    '#D6E8F8' => LAN_MAVEX_CAPTCHA_COLOR_LIGHT_BLUE,
                    '#AFC5D9' => LAN_MAVEX_CAPTCHA_COLOR_PALE_BLUE_GREY,
                    '#000000' => LAN_MAVEX_CAPTCHA_COLOR_BLACK,
                    '#18324F' => LAN_MAVEX_CAPTCHA_COLOR_DARK_BLUE,
                    '#123D70' => LAN_MAVEX_CAPTCHA_COLOR_DEEP_BLUE,
                    '#2563EB' => LAN_MAVEX_CAPTCHA_COLOR_BRIGHT_BLUE,
                    '#60A5FA' => LAN_MAVEX_CAPTCHA_COLOR_BLUE,
                    '#22C55E' => LAN_MAVEX_CAPTCHA_COLOR_GREEN,
                    '#FACC15' => LAN_MAVEX_CAPTCHA_COLOR_YELLOW,
                    '#F97316' => LAN_MAVEX_CAPTCHA_COLOR_ORANGE,
                    '#EF4444' => LAN_MAVEX_CAPTCHA_COLOR_RED,
                    '#A855F7' => LAN_MAVEX_CAPTCHA_COLOR_PURPLE,
                    '#64748B' => LAN_MAVEX_CAPTCHA_COLOR_SLATE_BLUE_GREY
                )),
            'help' => LAN_MAVEX_CAPTCHA_ADMIN_COLOR_HELP
        )
    );

    public function init()
    {
        // Keep valid defaults available for newly installed plugin configurations.
        $config = e107::getPlugConfig('mavex_captcha');
        $current = $config->getPref();
        if (!is_array($current)) {
            $current = array();
        }

        $defaults = array(
            'enabled' => 1,
            'captcha_type' => 'text',
            'verify_ip' => 0,
            'challenge_ttl' => 600,
            'image_heading_color' => '#FFFFFF',
            'image_help_color' => '#D6E8F8',
            'image_status_color' => '#AFC5D9'
        );

        $changed = false;
        foreach ($defaults as $key => $value) {
            if (!array_key_exists($key, $current)) {
                $current[$key] = $value;
                $changed = true;
            }
        }

        if (!in_array($current['captcha_type'], array('text', 'image'), true)) {
            $current['captcha_type'] = 'text';
            $changed = true;
        }

        $colorDefaults = array(
            'image_heading_color' => '#FFFFFF',
            'image_help_color' => '#D6E8F8',
            'image_status_color' => '#AFC5D9'
        );
        foreach ($colorDefaults as $key => $defaultColor) {
            if (!isset($current[$key]) || !preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $current[$key])) {
                $current[$key] = $defaultColor;
                $changed = true;
            }
        }

        $ttl = max(120, min(1800, (int) $current['challenge_ttl']));
        if ($ttl !== (int) $current['challenge_ttl']) {
            $current['challenge_ttl'] = $ttl;
            $changed = true;
        }

        if ($changed) {
            $config->setPref($current)->save(false, true, false);
        }
    }
}

// Follow the same dispatcher bootstrap order used by the working MAVEX Top Players admin.
new mavex_captcha_adminArea();
require_once(e_ADMIN . 'auth.php');
e107::getAdminUI()->runPage();
require_once(e_ADMIN . 'footer.php');
