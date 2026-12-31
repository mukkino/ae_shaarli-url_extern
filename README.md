# AE URL Extern for Shaarli

![Version](https://img.shields.io/badge/version-0.4.0-blue)
![Shaarli](https://img.shields.io/badge/Shaarli-0.16.x%20%E2%80%93%200.18.x-orange)
![License](https://img.shields.io/badge/license-Unlicense-green)
![Platform](https://img.shields.io/badge/platform-Web-lightgrey)

A configurable external-link management plugin for **Shaarli v0.16.x to v0.18.x**, giving you greater control over how bookmarks and external links open in your browser.

By default, external links open in a new tab while internal Shaarli links retain their normal behaviour. You can define exceptions, force specific URLs to open in new tabs, customise tab focus preferences and preserve existing link targets.

Developed by **Fabio Lichinchi (mukka)**.

🌐 [Official Project Page](https://alterego.cc/wp/software/ae_shaarli-url_extern/) · [Releases](https://github.com/mukkino/ae_shaarli-url_extern/releases) · [Report an Issue](https://github.com/mukkino/ae_shaarli-url_extern/issues)

---

## ✨ Features

- Automatically open external links in a new tab.
- Keep selected websites and URLs in the current tab.
- Force specific URLs to open in a new tab, overriding exceptions.
- Support wildcard patterns, domains, subdomains and URL paths.
- Support localhost, IP addresses and custom ports.
- Choose between three tab focus preferences.
- Preserve internal Shaarli navigation by default.
- Optionally respect existing HTML `target` attributes.
- Exclude individual links using HTML data attributes.
- Enable or disable link handling without deactivating the plugin.
- Preserve native browser behaviour for modifier-clicks.
- Automatically process dynamically added links.
- Retain configuration settings from previous versions.
- Display the current plugin status on the Shaarli Tools page.
- Configure everything directly through Shaarli's administration interface.

## 📋 Requirements and Compatibility

| Component | Requirement |
|---|---|
| Shaarli | v0.16.x, v0.17.x and v0.18.x |
| Verified environment | Shaarli v0.18.0 with PHP 8.3.38 |
| JavaScript | Required |
| Supported protocols | HTTP and HTTPS |
| Plugin directory | `ae_url_extern` |
| Main plugin file | `ae_url_extern.php` |

The plugin operates within the browser. Without JavaScript, links retain their standard Shaarli and browser behaviour.

## 📦 Installation

1. Download the [latest release](https://github.com/mukkino/ae_shaarli-url_extern/releases/latest).

2. Extract the release archive:

   ```text
   ae_shaarli-url_extern-0.4.0.zip
   ```

3. Rename the extracted release folder from:

   ```text
   ae_shaarli-url_extern-0.4.0
   ```

   To:

   ```text
   ae_url_extern
   ```

4. Upload the renamed folder into your Shaarli `plugins/` directory.

   The resulting directory should be:

   ```text
   /public_html/shaarli/plugins/ae_url_extern/
   ```

5. Verify that the main plugin file is located at:

   ```text
   /public_html/shaarli/plugins/ae_url_extern/ae_url_extern.php
   ```

6. Disable any other external-link or new-tab plugins.

7. Navigate to **Tools → Plugin administration**.

8. Enable `ae_url_extern`.

9. Save the enabled-plugin list.

> [!IMPORTANT]
> The versioned release folder is intended for distribution only. Rename it to `ae_url_extern` before uploading and ensure there are no unnecessary nested directories.

> [!WARNING]
> Running multiple external-link management plugins simultaneously may cause conflicting behaviour.

The JavaScript filename includes a version-specific suffix (`ae_url_extern_040.js`) to ensure browsers request the current script following an upgrade.

## 🔄 Upgrading from Previous Versions

Starting with v0.4.0, the plugin adopts a new naming convention consistent with the other AE plugins for Shaarli.

### Naming changes

| Previous versions | v0.4.0 onwards |
|---|---|
| `url_extern` | `ae_url_extern` |
| `url_extern.php` | `ae_url_extern.php` |
| `URL_EXTERN_ENABLED` | `AE_UE_ENABLED` |
| `URL_EXTERN_EXCEPTIONS` | `AE_UE_EXCEPTIONS` |
| `URL_EXTERN_FORCE_NEW_TAB` | `AE_UE_FORCE_NEW_TAB` |
| `URL_EXTERN_NEW_TAB_FOCUS` | `AE_UE_NEW_TAB_FOCUS` |
| `URL_EXTERN_RESPECT_EXPLICIT_TARGETS` | `AE_UE_RESPECT_EXPLICIT_TARGETS` |

### Upgrade procedure

1. Upload the new `ae_url_extern` folder following the installation instructions above.
2. Navigate to **Tools → Plugin administration**.
3. Enable `ae_url_extern`.
4. Disable the previous `url_extern` plugin.
5. Save both changes together.
6. Remove the previous plugin directory:

   ```text
   /public_html/shaarli/plugins/url_extern/
   ```

7. Open the new plugin parameters and save the configuration once.

### Automatic configuration migration

Existing configuration settings are preserved during the upgrade.

Whenever an `AE_UE_*` parameter has not yet been saved, the plugin automatically reads its corresponding legacy `URL_EXTERN_*` value.

The administration interface displays the existing values under their new parameter names. Saving the configuration stores them using the new naming convention.

Legacy configuration entries can safely remain in the configuration file once migration is complete.

> [!TIP]
> There is no need to manually re-enter your existing exceptions, forced new-tab rules or focus preferences.

> [!CAUTION]
> Do not leave both `url_extern` and `ae_url_extern` enabled simultaneously. Both plugins would attempt to modify the same links.

### Prepared upgrade bundle

If you are using the prepared upgrade bundle, the new plugin is already enabled and the existing configuration has been migrated.

You only need to remove the previous `plugins/url_extern/` directory.

## ⚙️ Configuration

All plugin settings are available under:

**Tools → Plugin administration → ae_url_extern parameters**

### Configuration overview

| Parameter | Default | Description |
|---|---|---|
| `AE_UE_ENABLED` | `on` | Enable or disable link handling |
| `AE_UE_EXCEPTIONS` | Empty | Keep matching links in the current tab |
| `AE_UE_FORCE_NEW_TAB` | Empty | Force matching links into a new tab |
| `AE_UE_NEW_TAB_FOCUS` | `browser` | Control preferred tab focus behaviour |
| `AE_UE_RESPECT_EXPLICIT_TARGETS` | `off` | Preserve existing HTML target attributes |

### `AE_UE_ENABLED`

Enable or disable external-link handling without deactivating the plugin itself.

| State | Recommended value | Also accepted |
|---|---|---|
| Enabled | `on` | `1`, `true`, `yes` |
| Disabled | `off` | `0`, `false`, `no` |

**Default value:** `on`

Both boolean configuration parameters are automatically normalised and stored as `on` or `off`.

This prevents Shaarli's administration interface from displaying a stored numeric `0` as an empty field.

### `AE_UE_EXCEPTIONS`

A comma-separated list of URLs, domains, hosts or wildcard patterns that should remain in the current tab.

Useful for trusted websites, documentation portals, intranet services and local applications.

**Example:**

```text
example.org, *.example.com, https://docs.example.net/manual/*, kb.example.net/articles/*, localhost:8080, 192.0.2.10:8080
```

#### Supported patterns

| Pattern | Description |
|---|---|
| `example.org` | Domain and its subdomains |
| `*.example.org` | Matching subdomains |
| `example.org/docs/*` | Specific directory and its contents |
| `https://example.org/docs/*` | Protocol-specific URL pattern |
| `kb.example.net/articles/*` | Specific section of a subdomain |
| `localhost:8080` | Local service with a custom port |
| `192.0.2.10:8080` | IP address with a custom port |

> [!TIP]
> A plain domain such as `example.org` also matches subdomains such as `www.example.org` and `docs.example.org`.

### `AE_UE_FORCE_NEW_TAB`

A comma-separated list of URLs, domains, hosts or wildcard patterns that must open in a new tab.

This parameter takes precedence over `AE_UE_EXCEPTIONS`, allowing you to create more specific rules within broader exceptions.

**Example:**

```text
example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*
```

Consider the following configuration:

```yaml
AE_UE_EXCEPTIONS: example.org, docs.example.net, localhost:8080
AE_UE_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*
```

The resulting behaviour will be:

| URL | Behaviour |
|---|---|
| `https://example.org/` | Current tab |
| `https://example.org/about/` | Current tab |
| `https://example.org/downloads/file.zip` | New tab |
| `https://docs.example.net/manual/` | Current tab |
| `https://docs.example.net/private/report` | New tab |
| `http://localhost:8080/` | Current tab |
| `https://another-site.org/` | New tab |

> [!NOTE]
> This parameter can also force same-origin HTTP and HTTPS links to open in a new tab when explicitly matched.

### `AE_UE_NEW_TAB_FOCUS`

Controls the preferred focus behaviour when opening a new tab.

| Value | Behaviour |
|---|---|
| `browser` | Follow the browser's native behaviour and user preferences |
| `current` | Attempt to keep focus on the current Shaarli tab |
| `new` | Attempt to move focus to the newly opened tab or window |

**Default value:** `browser`

#### Browser mode

Uses standard HTML link attributes:

```html
target="_blank" rel="noopener noreferrer"
```

This is the recommended mode for maximum browser compatibility.

#### Current mode

Attempts to open the destination in a background tab while keeping Shaarli focused.

Useful when browsing a large collection of bookmarks and opening multiple links for later reading.

#### New mode

Attempts to move focus to the newly opened tab or window.

Useful when you prefer to immediately switch to the selected destination.

> [!IMPORTANT]
> Browsers and user preferences may override scripted focus behaviour. Background or foreground tab opening cannot be guaranteed.

The `current` and `new` modes apply to normal left-clicks. Modifier-clicks retain their native browser behaviour.

For these scripted focus modes, the plugin uses `window.open()` and clears `window.opener` as soon as the browser allows it.

### `AE_UE_RESPECT_EXPLICIT_TARGETS`

Determines whether the plugin should modify links that already contain an HTML `target` attribute.

| Value | Behaviour |
|---|---|
| `off` | Enforce the plugin's configured behaviour |
| `on` | Leave links with an existing `target` attribute unchanged |

**Default value:** `off`

This option is particularly useful when working with customised Shaarli themes or manually authored HTML.

## 🔀 Rule Priority

Link-handling rules are evaluated in the following order for eligible links:

| Priority | Rule | Behaviour |
|---|---|---|
| 1 | `AE_UE_FORCE_NEW_TAB` | Open in a new tab |
| 2 | Internal Shaarli links | Preserve internal navigation |
| 3 | `AE_UE_EXCEPTIONS` | Keep in the current tab |
| 4 | Default external-link behaviour | Open in a new tab |

The forced new-tab list always takes precedence over the same-tab exception list.

This allows broad domain-level rules to coexist with more specific URL-level overrides.

## 🧩 Per-Link Opt-Out

Theme developers and custom HTML authors can exclude individual links from plugin processing using either of the following data attributes.

### Using `data-ae-url-extern="ignore"`

```html
<a href="https://docs.example.net/manual/" data-ae-url-extern="ignore">
    Manual
</a>
```

### Using `data-ae-url-extern-ignore`

```html
<a href="https://kb.example.net/articles/123" data-ae-url-extern-ignore>
    Knowledge base article
</a>
```

Both approaches allow individual links to retain their original behaviour without changing the global plugin configuration.

### Backwards compatibility

The HTML attributes introduced in previous versions remain supported.

```html
<a href="https://example.org/" data-url-extern="ignore">
    Example
</a>

<a href="https://example.org/" data-url-extern-ignore>
    Example
</a>
```

Existing themes and custom HTML using the legacy attributes do not require modification.

## 💡 Configuration Examples

### 1. Open all external links in a new tab

Recommended for most installations.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS:
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: browser
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

### 2. Keep selected websites and local services in the current tab

Useful for documentation portals, knowledge bases and locally hosted applications.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS: docs.example.org, kb.example.net/articles/*, localhost:8080
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: browser
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

### 3. Keep selected domains in the current tab, except specific sections

Useful when downloads, exports or administration pages should open separately.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS: example.org, *.example.com, docs.example.net, localhost:8080
AE_UE_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*
AE_UE_NEW_TAB_FOCUS: browser
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

### 4. Open links in background tabs

Attempt to keep Shaarli focused while opening external links.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS:
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: current
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

### 5. Switch immediately to newly opened tabs

Attempt to move focus to each newly opened destination.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS:
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: new
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

### 6. Preserve existing HTML target attributes

Useful for customised themes and manually authored links.

```yaml
AE_UE_ENABLED: on
AE_UE_EXCEPTIONS:
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: browser
AE_UE_RESPECT_EXPLICIT_TARGETS: on
```

### 7. Temporarily disable external-link handling

Keep the plugin installed and active while disabling its link-handling functionality.

```yaml
AE_UE_ENABLED: off
AE_UE_EXCEPTIONS:
AE_UE_FORCE_NEW_TAB:
AE_UE_NEW_TAB_FOCUS: browser
AE_UE_RESPECT_EXPLICIT_TARGETS: off
```

## ⚠️ Behaviour and Limitations

- JavaScript must be enabled for the plugin to operate.
- Only HTTP and HTTPS links are processed.
- Internal Shaarli navigation is preserved unless explicitly overridden.
- Links containing an HTML `download` attribute are excluded from processing.
- Browser settings may override requested tab focus behaviour.
- Modifier-clicks retain their native browser behaviour.
- The plugin displays its current operational status on the Tools page for the signed-in owner.

## 🛠️ Troubleshooting

### The plugin does not appear in Plugin administration

- Verify that the plugin directory is named `ae_url_extern`.
- Check that the main PHP file is named `ae_url_extern.php`.
- Ensure that the release archive has been extracted correctly.
- Check for unnecessary nested directories.

### External links still open in the current tab

- Verify that the plugin is enabled.
- Check that `AE_UE_ENABLED` is set to `on`.
- Confirm that JavaScript is enabled.
- Review your exception patterns.
- Check whether the link has an explicit target or opt-out attribute.
- Verify the plugin status on the Tools page.

### Links unexpectedly open in a new tab

- Review `AE_UE_FORCE_NEW_TAB`.
- Check for overlapping wildcard patterns.
- Verify that another external-link plugin is not active.
- Ensure that the previous `url_extern` plugin has been disabled.

### Tab focus preferences are ignored

- Check your browser's tab and pop-up settings.
- Remember that browsers may restrict scripted focus changes.
- Try setting `AE_UE_NEW_TAB_FOCUS` to `browser`.

### Configuration changes do not appear to take effect

- Save the plugin configuration again.
- Confirm that you are editing the new `AE_UE_*` parameters.
- Perform a hard refresh in your browser.
- Check for conflicting plugins or custom theme scripts.
- Verify that `ae_url_extern_040.js` is being loaded.

### Previous settings appear to be missing

- Confirm that the previous `URL_EXTERN_*` configuration entries still exist.
- Verify that the new plugin has been installed correctly.
- Check whether the corresponding `AE_UE_*` parameters have already been saved.

## 🔌 Disabling and Uninstalling

### Temporarily disable link handling

Set the following parameter:

```yaml
AE_UE_ENABLED: off
```

Save the configuration. The plugin remains active while normal browser behaviour is restored.

### Disable the plugin

1. Navigate to **Tools → Plugin administration**.
2. Untick `ae_url_extern`.
3. Save the enabled-plugin list.

### Uninstall the plugin

After disabling the plugin, remove the following directory:

```text
/public_html/shaarli/plugins/ae_url_extern/
```

Links will subsequently follow the standard behaviour provided by Shaarli and the browser.

## 📝 Release Highlights

### v0.4.0 — 31 December 2026

This release expands Shaarli compatibility, introduces a consistent AE plugin naming convention and simplifies migration from previous installations.

#### Added

- Compatibility with Shaarli v0.17.x and v0.18.x.
- Automatic fallback to legacy configuration parameters.
- Plugin status information on the Shaarli Tools page.
- New AE-prefixed HTML opt-out attributes.
- Version-specific JavaScript filenames for browser cache management.

#### Changed

- Renamed the plugin from `url_extern` to `ae_url_extern`.
- Migrated configuration parameters from `URL_EXTERN_*` to `AE_UE_*`.
- Standardised boolean configuration values as `on` and `off`.
- Updated installation and upgrade procedures.
- Aligned plugin naming with the other AE plugins for Shaarli.

#### Fixed

- Prevented disabled boolean settings from appearing as empty fields in Shaarli's administration interface.
- Addressed potential browser caching issues following plugin upgrades.

#### Backwards Compatibility

- Existing configuration values remain available during migration.
- Legacy HTML opt-out attributes remain supported.
- Existing exception patterns, forced new-tab rules and focus preferences are retained.

### v0.3.0 — 13 June 2026

- Configurable external-link handling.
- Same-tab exception lists.
- Forced new-tab rules with priority over exceptions.
- Wildcard and URL path matching.
- Configurable tab focus preferences.
- Support for local hosts, IP addresses and custom ports.
- Optional preservation of explicit HTML targets.
- Per-link opt-out attributes.
- Configurable enable/disable functionality.

## 🐛 Bug Reports and Feature Requests

Found a bug or have an idea for an improvement?

Please [open an issue](https://github.com/mukkino/ae_shaarli-url_extern/issues) and include the following information where applicable:

- Shaarli version
- Plugin version
- PHP version
- Browser and operating system
- Relevant plugin configuration
- Steps to reproduce the issue
- Expected and actual behaviour
- Relevant browser console errors

Remove any sensitive information, private URLs or credentials before submitting your report.

## 🔗 Related Links

- [Official AE URL Extern Project Page](https://alterego.cc/wp/software/ae_shaarli-url_extern/)
- [Download the Latest Release](https://github.com/mukkino/ae_shaarli-url_extern/releases/latest)
- [GitHub Repository](https://github.com/mukkino/ae_shaarli-url_extern)
- [Shaarli Documentation](https://shaarli.readthedocs.io/)
- [Shaarli on GitHub](https://github.com/shaarli/Shaarli)
- [AlterEgo.cc](https://alterego.cc/)

## 📄 License

This project is released under [The Unlicense](LICENSE).

Free to use, modify, distribute and integrate into your own projects.

---

**AE URL Extern for Shaarli**  
Developed by [Fabio Lichinchi (mukka)](https://github.com/mukkino)  
[AlterEgo.cc](https://alterego.cc/wp/software/ae_shaarli-url_extern/) · 2026
