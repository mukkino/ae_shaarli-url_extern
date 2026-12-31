# AE URL Extern for Shaarli

![Version](https://img.shields.io/badge/version-0.3.0-blue)
![Shaarli](https://img.shields.io/badge/Shaarli-0.16.x-orange)
![License](https://img.shields.io/badge/license-Unlicense-green)
![Platform](https://img.shields.io/badge/platform-Web-lightgrey)

A configurable external-link management plugin for **Shaarli v0.16.x**, giving you greater control over how bookmarks and external links open in your browser.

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
- Configure everything directly through Shaarli's administration interface.

## 📋 Requirements

| Component | Requirement |
|---|---|
| Shaarli | v0.16.x |
| Plugin directory | `url_extern` |

## 📦 Installation

1. Download the [latest release](https://github.com/mukkino/ae_shaarli-url_extern/releases/latest).
2. Extract the archive.
3. Upload the `url_extern` folder into your Shaarli `plugins/` directory.

   The resulting directory should be:

   ```text
   /public_html/shaarli/plugins/url_extern/
   ```

4. Disable any other external-link or new-tab plugins.
5. Navigate to **Tools → Plugin administration**.
6. Enable `url_extern`.
7. Clear the compiled template files inside:

   ```text
   /public_html/shaarli/tmp/
   ```

> [!IMPORTANT]
> Delete only the compiled template files. Do not delete the `tmp/` directory itself.

> [!WARNING]
> Running multiple external-link management plugins simultaneously may cause conflicting behaviour.

## 🔄 Updating

1. Download and extract the latest release.
2. Replace the existing `url_extern` plugin files with the updated version.
3. Clear the compiled template files inside Shaarli's `tmp/` directory.
4. Review your configuration under **Tools → Plugin administration**.
5. Refresh your browser.

## ⚙️ Configuration

All plugin settings are available under:

**Tools → Plugin administration → url_extern parameters**

### Configuration overview

| Parameter | Default / Recommended | Description |
|---|---|---|
| `URL_EXTERN_ENABLED` | `1` | Enable or disable link handling |
| `URL_EXTERN_EXCEPTIONS` | Empty | Keep matching links in the current tab |
| `URL_EXTERN_FORCE_NEW_TAB` | Empty | Force matching links into a new tab |
| `URL_EXTERN_NEW_TAB_FOCUS` | `browser` | Control preferred tab focus behaviour |
| `URL_EXTERN_RESPECT_EXPLICIT_TARGETS` | `0` | Preserve existing HTML target attributes |

### `URL_EXTERN_ENABLED`

Enable or disable external-link handling without deactivating the plugin itself.

| State | Accepted values |
|---|---|
| Enabled | `1`, `true`, `yes`, `on`, `enabled` |
| Disabled | `0`, `false`, `no`, `off`, `disabled` |

**Recommended value:** `1`

### `URL_EXTERN_EXCEPTIONS`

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

### `URL_EXTERN_FORCE_NEW_TAB`

A comma-separated list of URLs, domains, hosts or wildcard patterns that must open in a new tab.

This parameter takes precedence over `URL_EXTERN_EXCEPTIONS`, allowing you to create more specific rules within broader exceptions.

**Example:**

```text
example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*
```

Consider the following configuration:

```yaml
URL_EXTERN_EXCEPTIONS: example.org, docs.example.net, localhost:8080
URL_EXTERN_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*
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

### `URL_EXTERN_NEW_TAB_FOCUS`

Controls the preferred focus behaviour when opening a new tab.

| Value | Behaviour |
|---|---|
| `browser` | Follow the browser's native behaviour and user preferences |
| `current` | Attempt to keep focus on the current Shaarli tab |
| `new` | Attempt to move focus to the newly opened tab or window |

**Recommended value:** `browser`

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

### `URL_EXTERN_RESPECT_EXPLICIT_TARGETS`

Determines whether the plugin should modify links that already contain an HTML `target` attribute.

| Value | Behaviour |
|---|---|
| `0` | Enforce the plugin's configured behaviour |
| `1` | Leave links with an existing `target` attribute unchanged |

**Default value:** `0`

This option is particularly useful when working with customised Shaarli themes or manually authored HTML.

## 🔀 Rule Priority

Link-handling rules are evaluated in the following order:

| Priority | Rule | Behaviour |
|---|---|---|
| 1 | `URL_EXTERN_FORCE_NEW_TAB` | Open in a new tab |
| 2 | Internal Shaarli links | Preserve internal navigation |
| 3 | `URL_EXTERN_EXCEPTIONS` | Keep in the current tab |
| 4 | Default external-link behaviour | Open in a new tab |

The forced new-tab list always takes precedence over the same-tab exception list.

This allows broad domain-level rules to coexist with more specific URL-level overrides.

## 🧩 Per-Link Opt-Out

Theme developers and custom HTML authors can exclude individual links from plugin processing using either of the following data attributes.

### Using `data-url-extern="ignore"`

```html
<a href="https://docs.example.net/manual/" data-url-extern="ignore">
    Manual
</a>
```

### Using `data-url-extern-ignore`

```html
<a href="https://kb.example.net/articles/123" data-url-extern-ignore>
    Knowledge base article
</a>
```

Both approaches allow individual links to retain their original behaviour without changing the global plugin configuration.

## 💡 Configuration Examples

### 1. Open all external links in a new tab

Recommended for most installations.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS:
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: browser
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

### 2. Keep selected websites and local services in the current tab

Useful for documentation portals, knowledge bases and locally hosted applications.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS: docs.example.org, kb.example.net/articles/*, localhost:8080
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: browser
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

### 3. Keep selected domains in the current tab, except specific sections

Useful when downloads, exports or administration pages should always open separately.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS: example.org, *.example.com, docs.example.net, localhost:8080
URL_EXTERN_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*
URL_EXTERN_NEW_TAB_FOCUS: browser
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

### 4. Open links in background tabs

Attempt to keep Shaarli focused while opening external links.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS:
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: current
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

### 5. Switch immediately to newly opened tabs

Attempt to move focus to each newly opened destination.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS:
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: new
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

### 6. Preserve existing HTML target attributes

Useful for customised themes and manually authored links.

```yaml
URL_EXTERN_ENABLED: 1
URL_EXTERN_EXCEPTIONS:
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: browser
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 1
```

### 7. Temporarily disable external-link handling

Keep the plugin installed and active while disabling its link-handling functionality.

```yaml
URL_EXTERN_ENABLED: 0
URL_EXTERN_EXCEPTIONS:
URL_EXTERN_FORCE_NEW_TAB:
URL_EXTERN_NEW_TAB_FOCUS: browser
URL_EXTERN_RESPECT_EXPLICIT_TARGETS: 0
```

## 🛠️ Troubleshooting

### External links still open in the current tab

- Verify that the plugin is enabled.
- Check that `URL_EXTERN_ENABLED` is set to `1`.
- Review your exception patterns.
- Check whether the link has an explicit target or opt-out attribute.
- Clear Shaarli's compiled template cache.

### Links unexpectedly open in a new tab

- Review `URL_EXTERN_FORCE_NEW_TAB`.
- Check for overlapping wildcard patterns.
- Verify that another external-link plugin is not active.

### Tab focus preferences are ignored

- Check your browser's tab and pop-up settings.
- Remember that browsers may restrict scripted focus changes.
- Try setting `URL_EXTERN_NEW_TAB_FOCUS` to `browser`.

### Configuration changes do not appear to take effect

- Save the plugin configuration again.
- Clear Shaarli's compiled template files.
- Perform a hard refresh in your browser.
- Check for conflicting plugins or custom theme scripts.

## 📝 Release Highlights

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

See the [release history](https://github.com/mukkino/ae_shaarli-url_extern/releases) for available versions.

## 🐛 Bug Reports and Feature Requests

Found a bug or have an idea for an improvement?

Please [open an issue](https://github.com/mukkino/ae_shaarli-url_extern/issues) and include the following information where applicable:

- Shaarli version
- Plugin version
- Browser and operating system
- Relevant plugin configuration
- Steps to reproduce the issue
- Expected and actual behaviour

Remove any sensitive information, private URLs or credentials before submitting your report.

## 🔗 Related Links

- [Official AE URL Extern Project Page](https://alterego.cc/wp/software/ae_shaarli-url_extern/)
- [Download the Latest Release](https://github.com/mukkino/ae_shaarli-url_extern/releases/latest)
- [GitHub Repository](https://github.com/mukkino/ae_shaarli-url_extern)
- [Shaarli Official Website](https://shaarli.readthedocs.io/)
- [Shaarli on GitHub](https://github.com/shaarli/Shaarli)
- [AlterEgo.cc](https://alterego.cc/)

## 📄 License

This project is released under [The Unlicense](LICENSE).

Free to use, modify, distribute and integrate into your own projects.

---

**AE URL Extern for Shaarli**  
Developed by [Fabio Lichinchi (mukka)](https://github.com/mukkino)  
[AlterEgo.cc](https://alterego.cc/) · 2026
