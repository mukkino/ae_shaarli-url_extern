<?php
/**
 * AE URL Extern plugin for Shaarli.
 *
 * Version 0.4.0
 *
 * Fabio Lichinchi (mukka) - https://alterego.cc/wp/software/ae_shaarli-url_extern/
 *
 * Configurable external-link target plugin for Shaarli 0.16.x to 0.18.x.
 *
 * Opens external HTTP/HTTPS links in a new tab, with same-window exceptions,
 * forced-new-tab rules, per-link opt out, and configurable focus behaviour.
 *
 * Configure from:
 *   Tools -> Plugin administration -> ae_url_extern parameters
 *
 * Called url_extern up to 0.3.0: its URL_EXTERN_* settings are still read
 * when the matching AE_UE_* setting has never been saved.
 *
 * SPDX-License-Identifier: Unlicense
 */

/** Settings as named up to 0.3.0, read only when the current name holds nothing. */
function ae_url_extern_legacy_key($key)
{
    return strpos($key, 'AE_UE_') === 0 ? 'URL_EXTERN_' . substr($key, 6) : null;
}

function ae_url_extern_conf($conf, $key, $default)
{
    try {
        if (is_object($conf) && method_exists($conf, 'get')) {
            foreach (array($key, ae_url_extern_legacy_key($key)) as $name) {
                if ($name === null) {
                    continue;
                }

                $value = $conf->get('plugins.' . $name, null);

                if ($value !== null && $value !== '') {
                    if (is_bool($value)) {
                        return $value ? '1' : '0';
                    }

                    if (is_scalar($value)) {
                        return (string) $value;
                    }
                }
            }
        }
    } catch (Exception $e) {
        return $default;
    } catch (Throwable $e) {
        return $default;
    }

    return $default;
}

/** The two switches, and the value each has when nothing was saved. */
function ae_url_extern_switches()
{
    return array('AE_UE_ENABLED' => true, 'AE_UE_RESPECT_EXPLICIT_TARGETS' => false);
}

/**
 * Shaarli's parameter form shows a stored "0" as an empty field, so the two
 * switches are kept as the visible words on/off. Settings saved under the
 * names used up to 0.3.0 are taken over here, in memory; Shaarli writes them
 * under the new names the next time the configuration is saved.
 */
function ae_url_extern_init($conf)
{
    try {
        if (!is_object($conf) || !method_exists($conf, 'get') || !method_exists($conf, 'set')) {
            return array();
        }

        foreach (array('AE_UE_ENABLED', 'AE_UE_EXCEPTIONS', 'AE_UE_FORCE_NEW_TAB', 'AE_UE_NEW_TAB_FOCUS', 'AE_UE_RESPECT_EXPLICIT_TARGETS') as $key) {
            $stored = $conf->get('plugins.' . $key, null);
            $value = ae_url_extern_conf($conf, $key, null);
            $switches = ae_url_extern_switches();

            if (isset($switches[$key])) {
                $value = ae_url_extern_bool($value, $switches[$key]) ? 'on' : 'off';
            }

            if ($value !== null && $value !== $stored) {
                $conf->set('plugins.' . $key, $value);
            }
        }
    } catch (Exception $e) {
        return array();
    } catch (Throwable $e) {
        return array();
    }

    return array();
}

function ae_url_extern_bool($value, $default)
{
    if (is_bool($value)) {
        return $value;
    }

    if ($value === null) {
        return $default;
    }

    $value = strtolower(trim((string) $value));

    if (in_array($value, array('1', 'true', 'yes', 'y', 'on', 'enabled'), true)) {
        return true;
    }

    if (in_array($value, array('0', 'false', 'no', 'n', 'off', 'disabled'), true)) {
        return false;
    }

    return $default;
}

function ae_url_extern_allow($value, array $allowed, $default)
{
    $value = strtolower(trim((string) $value));

    return in_array($value, $allowed, true) ? $value : $default;
}

function ae_url_extern_allowed_focus($focus)
{
    return ae_url_extern_allow(
        $focus,
        array(
            'browser',
            'current',
            'new',
        ),
        'browser'
    );
}

function ae_url_extern_split_patterns($raw)
{
    if (!is_scalar($raw)) {
        return array();
    }

    $raw = str_replace(array("\r\n", "\r", "\n", ';'), ',', (string) $raw);
    $parts = preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY);

    if ($parts === false) {
        return array();
    }

    $patterns = array();

    foreach ($parts as $part) {
        $part = trim($part);
        $part = trim($part, "\t\n\r\0\x0B\"'");

        if ($part === '') {
            continue;
        }

        if (!in_array($part, $patterns, true)) {
            $patterns[] = $part;
        }
    }

    return $patterns;
}

function ae_url_extern_clean_patterns($raw)
{
    return implode(', ', ae_url_extern_split_patterns($raw));
}

function ae_url_extern_settings($conf)
{
    $enabled = ae_url_extern_bool(
        ae_url_extern_conf($conf, 'AE_UE_ENABLED', '1'),
        true
    );

    $exceptions = ae_url_extern_split_patterns(
        ae_url_extern_conf($conf, 'AE_UE_EXCEPTIONS', '')
    );

    $forceNewTab = ae_url_extern_split_patterns(
        ae_url_extern_conf($conf, 'AE_UE_FORCE_NEW_TAB', '')
    );

    $newTabFocus = ae_url_extern_allowed_focus(
        ae_url_extern_conf($conf, 'AE_UE_NEW_TAB_FOCUS', 'browser')
    );

    $respectExplicitTargets = ae_url_extern_bool(
        ae_url_extern_conf($conf, 'AE_UE_RESPECT_EXPLICIT_TARGETS', '0'),
        false
    );

    return array(
        'enabled' => $enabled,
        'exceptions' => $exceptions,
        'forceNewTab' => $forceNewTab,
        'newTabFocus' => $newTabFocus,
        'respectExplicitTargets' => $respectExplicitTargets,
    );
}

/**
 * Validate/sanitise parameters when saved in Shaarli's plugin admin.
 *
 * @param array $data POST data.
 * @return array Sanitised POST data.
 */
function hook_ae_url_extern_save_plugin_parameters($data)
{
    if (isset($data['AE_UE_ENABLED'])) {
        $data['AE_UE_ENABLED'] = ae_url_extern_bool($data['AE_UE_ENABLED'], true) ? 'on' : 'off';
    }

    if (isset($data['AE_UE_EXCEPTIONS'])) {
        $data['AE_UE_EXCEPTIONS'] = ae_url_extern_clean_patterns($data['AE_UE_EXCEPTIONS']);
    }

    if (isset($data['AE_UE_FORCE_NEW_TAB'])) {
        $data['AE_UE_FORCE_NEW_TAB'] = ae_url_extern_clean_patterns($data['AE_UE_FORCE_NEW_TAB']);
    }

    if (isset($data['AE_UE_NEW_TAB_FOCUS'])) {
        $data['AE_UE_NEW_TAB_FOCUS'] = ae_url_extern_allowed_focus($data['AE_UE_NEW_TAB_FOCUS']);
    }

    if (isset($data['AE_UE_RESPECT_EXPLICIT_TARGETS'])) {
        $data['AE_UE_RESPECT_EXPLICIT_TARGETS'] = ae_url_extern_bool(
            $data['AE_UE_RESPECT_EXPLICIT_TARGETS'],
            false
        ) ? 'on' : 'off';
    }

    return $data;
}

/**
 * Add the JavaScript configuration and behaviour.
 *
 * @param array $data Template data.
 * @param mixed $conf Config manager.
 * @return array
 */
function hook_ae_url_extern_render_footer($data, $conf)
{
    $settings = ae_url_extern_settings($conf);

    if ($settings['enabled'] === false) {
        return $data;
    }

    $json = json_encode(
        $settings,
        JSON_UNESCAPED_SLASHES
        | JSON_UNESCAPED_UNICODE
        | JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
    );

    if ($json === false) {
        $json = '{"enabled":true,"exceptions":[],"forceNewTab":[],"newTabFocus":"browser","respectExplicitTargets":false}';
    }

    if (!isset($data['endofpage']) || !is_array($data['endofpage'])) {
        $data['endofpage'] = array();
    }

    if (!isset($data['js_files']) || !is_array($data['js_files'])) {
        $data['js_files'] = array();
    }

    $data['endofpage'][] = '<script type="application/json" id="ae-url-extern-config">'
        . $json
        . '</script>';

    $data['js_files'][] = 'plugins/ae_url_extern/ae_url_extern_040.js';

    return $data;
}

/**
 * One line on the Tools page for the signed-in owner, as the other AE plugins have.
 *
 * @param array $data Template data.
 * @param mixed $conf Config manager.
 * @return array
 */
function hook_ae_url_extern_render_tools($data, $conf)
{
    if (empty($data['_LOGGEDIN_'])) {
        return $data;
    }

    $settings = ae_url_extern_settings($conf);
    $base = rtrim(isset($data['_BASE_PATH_']) ? (string) $data['_BASE_PATH_'] : '', '/');

    if (!isset($data['tools_plugin']) || !is_array($data['tools_plugin'])) {
        $data['tools_plugin'] = array();
    }

    $data['tools_plugin'][] = '<a href="'
        . htmlspecialchars($base . '/admin/plugins', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '">AE URL Extern — '
        . ($settings['enabled'] ? 'external links open in a new tab' : 'switched off in its settings')
        . '</a>';

    return $data;
}

/**
 * This function is never called, but contains translation calls for GNU gettext extraction.
 */
function ae_url_extern_translation()
{
    // meta
    t('Opens external Shaarli links in a new tab, with same-window exceptions, forced-new-tab overrides, focus behaviour and opt-out support.');
    t('Enable behaviour while the plugin itself is active. on or off (1/true/yes and 0/false/no are accepted). Default: on');
    t('Comma-separated same-window exceptions. Supports domains, hosts with ports, URL patterns and wildcards. Examples: example.org, *.example.com, https://docs.example.net/manual/*, kb.example.net/articles/*, localhost:8080');
    t('Comma-separated URLs/domains that must open in a new tab even if they also match the exception list. Supports the same pattern syntax. Examples: example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*');
    t('New-tab focus behaviour: browser, current or new. Use browser for normal target=_blank handling, current to try to keep Shaarli focused, or new to try to focus the opened tab. Default: browser');
    t('Do not override links that already have a target attribute. on or off (1/true/yes and 0/false/no are accepted). Default: off');
}
