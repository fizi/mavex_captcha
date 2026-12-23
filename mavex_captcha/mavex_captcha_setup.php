<?php
/** e107 install hooks for MAVEX CAPTCHA. */
if (!class_exists('mavex_captcha_setup')) {
    class mavex_captcha_setup
    {
        public function install_pre($var) { return true; }
        public function install_post($var) { return true; }
        public function uninstall_options() { return array(); }
        public function uninstall_post($var) { return true; }
        public function upgrade_required() { return false; }
    }
}
