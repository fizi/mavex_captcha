MAVEX CAPTCHA 0.3.11
Stable release – 2026-12-23

OVERVIEW
MAVEX CAPTCHA is an e107 plugin that provides CAPTCHA protection through e107's
secure_image integration. It does not require modifications to e107 core files
or the active theme.

FEATURES
- Default compact, server-generated six-character text CAPTCHA.
- Case-sensitive verification (uppercase and lowercase letters are distinct).
- Refresh action to request a new challenge.
- Optional 3x3 image-selection CAPTCHA mode.
- Configurable image-challenge instruction and status text colors.
- Hungarian and English language files.
- Integration with registration, login, administrator login and forgotten
  password forms through e107 secure_image overrides.
- Challenge expiry, single-use verification and optional IP binding.

REQUIREMENTS
- e107 CMS 2.4.x.
- PHP GD extension with FreeType support for text CAPTCHA image generation.
- A database supported by the e107 installation.

INSTALLATION
1. Back up the site and database before installing or upgrading.
2. Extract the mavex_captcha directory into e107_plugins/.
3. Sign in to the e107 administrator area and open Plugin Manager.
4. Install MAVEX CAPTCHA.
5. Open the MAVEX CAPTCHA administration page and review the settings.
6. Enable the plugin override and select the desired CAPTCHA mode.
7. Test the enabled forms, including forgotten-password verification, before
   deploying the change to a live site.

UPGRADING
Back up the existing plugin directory and database first. Replace the plugin
files with this release, then check the plugin settings and run the same form
verification tests listed above.

UNINSTALLATION
Uninstall the plugin through e107 Plugin Manager. Back up the site before
uninstalling. The plugin's own uninstall hook does not request removal of
additional options.

LANGUAGES
Hungarian and English are included. The language is selected by e107.

RELEASE VALIDATION
The 0.3.11 release retains the completed Hungarian and English language-file
migration. It also consolidates the responsive grid CSS so each primary grid
and tile selector is defined once, and corrects a cleanup comment to match the
actual one-hour expiry behavior. Earlier project tests confirmed CAPTCHA
operation on registration, normal user login, administrator login and
forgotten-password forms. The language display was checked in both languages.

The plugin requires PHP GD with FreeType enabled. Verify this requirement on
the target server before enabling the text CAPTCHA mode.

CREDITS
MAVEX Table Tennis Hall
https://mavexterem.hu

The bundled DejaVu Sans font is accompanied by its license in fonts/.
