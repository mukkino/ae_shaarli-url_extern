# AE URL Extern for Shaarli

Version 0.4.0

Configurable external-link target plugin for Shaarli 0.16.x to 0.18.x.

The plugin opens external links in a new tab, allows selected URLs to stay in the same tab, allows selected URLs to force new-tab behaviour even when they also match the exception list, and lets you choose the preferred focus behaviour.

Fabio Lichinchi (mukka), https://alterego.cc/, 31st of December 2026

## Install

Extract the archive:

    ae_shaarli-url_extern-0.4.0.zip

Rename the extracted release folder:

    ae_shaarli-url_extern-0.4.0

to:

    ae_url_extern

Upload that folder to:

    /public_html/shaarli/plugins/ae_url_extern/

The main file must be:

    /public_html/shaarli/plugins/ae_url_extern/ae_url_extern.php

The versioned release folder is for distribution. Do not leave that name inside `plugins/`, and do not add a second nested folder.

Enable it in Shaarli:

    Tools → Plugin administration → ae_url_extern

Save the enabled-plugin list.

Disable any other external-link/new-tab plugin before enabling this one, otherwise two plugins may try to change the same links. The `040` suffix in the script filename makes the browser request the current script.

### Updating from url_extern

Up to the previous version this plugin was installed as `url_extern` and its settings were named `URL_EXTERN_*`. It is now `ae_url_extern` with `AE_UE_*` settings, like the other AE plugins for Shaarli.

1. Upload the `ae_url_extern` folder as described above.
2. In **Tools → Plugin administration**, tick `ae_url_extern`, untick `url_extern` and save the enabled-plugin list. Do not leave both enabled: they would both act on the same page.
3. Delete the old folder `/public_html/shaarli/plugins/url_extern/`.

Nothing has to be typed again. While an `AE_UE_*` setting has never been saved, the plugin reads the matching `URL_EXTERN_*` setting, and the parameters form shows those values under the new names. Saving the parameters form once stores them under the new names. The old `URL_EXTERN_*` entries then stay in the configuration unused; they do no harm.

The prepared upgrade bundle already contains a configuration with the new names enabled and the settings carried over, so with the bundle only step 3 remains.

## Configure

In Shaarli:

    Tools → Plugin administration → ae_url_extern parameters

Set:

### AE_UE_ENABLED

Enable or disable the behaviour while the plugin itself remains active.

Values:

    on
    off

`1`, `true`, `yes` and `0`, `false`, `no` are accepted and saved as `on` or `off`. Shaarli's parameters form shows a stored `0` as an empty field, which is why the two switches are kept as words.

Recommended default:

    on

### AE_UE_EXCEPTIONS

Comma-separated list of URLs, domains, hosts or wildcard patterns that should stay in the same tab instead of opening in a new tab.

Examples:

    example.org, *.example.com, https://docs.example.net/manual/*, kb.example.net/articles/*, localhost:8080, 192.0.2.10:8080

Supported forms:

    example.org
    *.example.org
    example.org/docs/*
    https://example.org/docs/*
    kb.example.net/articles/*
    localhost:8080
    192.0.2.10:8080

A plain domain such as `example.org` matches both `example.org` and subdomains such as `www.example.org` or `docs.example.org`.

### AE_UE_FORCE_NEW_TAB

Comma-separated list of URLs, domains, hosts or wildcard patterns that must open in a new tab.

This wins over `AE_UE_EXCEPTIONS`.

Examples:

    example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*

With this configuration:

    AE_UE_EXCEPTIONS: example.org, docs.example.net, localhost:8080
    AE_UE_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*

Most `example.org`, `docs.example.net` and `localhost:8080` links stay in the same tab, but the explicit download/private sections open in a new tab.

This list can also force same-origin `http://` or `https://` links into a new tab when you explicitly add them.

### AE_UE_NEW_TAB_FOCUS

Allowed values:

    browser
    current
    new

Recommended default:

    browser

Use:

    browser

to leave the normal new-tab focus behaviour to the browser and the user's settings. This is the safest default because it uses the standard link path with `target="_blank"` and `rel="noopener noreferrer"`.

Use:

    current

to try to keep focus on the current Shaarli tab after opening the link.

Use:

    new

to try to move focus to the newly opened tab/window.

Browser and user settings can still override focus behaviour. The `current` and `new` modes are applied to normal left-clicks; modifier-clicks still follow the browser's native behaviour. For those scripted focus modes, the plugin opens the tab with `window.open()` and clears `window.opener` as soon as the browser allows it.

### AE_UE_RESPECT_EXPLICIT_TARGETS

Set this to `on` if you do not want the plugin to change links that already have a `target` attribute.

Default:

    off

Meaning:

    off = enforce plugin behaviour
    on  = leave links with an existing target alone

## Pattern priority

Rules are applied in this order:

    AE_UE_FORCE_NEW_TAB
    internal Shaarli links
    AE_UE_EXCEPTIONS
    default external-link behaviour

So the explicit new-tab list always wins over the same-tab exception list.

## Per-link opt out

Theme or custom HTML authors can opt out a single link with either of these attributes:

```html
<a href="https://docs.example.net/manual/" data-ae-url-extern="ignore">Manual</a>
<a href="https://kb.example.net/articles/123" data-ae-url-extern-ignore>Knowledge base article</a>
```

The attribute names used up to 0.3.0, `data-url-extern="ignore"` and `data-url-extern-ignore`, keep working.

## Good default examples

Open all external links in a new tab:

    AE_UE_ENABLED: on
    AE_UE_EXCEPTIONS:
    AE_UE_FORCE_NEW_TAB:
    AE_UE_NEW_TAB_FOCUS: browser
    AE_UE_RESPECT_EXPLICIT_TARGETS: off

Open external links in a new tab, but keep selected sites and local tools in the same tab:

    AE_UE_ENABLED: on
    AE_UE_EXCEPTIONS: docs.example.org, kb.example.net/articles/*, localhost:8080
    AE_UE_FORCE_NEW_TAB:
    AE_UE_NEW_TAB_FOCUS: browser
    AE_UE_RESPECT_EXPLICIT_TARGETS: off

Keep selected domains in the same tab, except specific sections:

    AE_UE_ENABLED: on
    AE_UE_EXCEPTIONS: example.org, *.example.com, docs.example.net, localhost:8080
    AE_UE_FORCE_NEW_TAB: example.org/downloads/*, https://docs.example.net/private/*, *.example.com/export/*, localhost:8080/admin/*
    AE_UE_NEW_TAB_FOCUS: browser
    AE_UE_RESPECT_EXPLICIT_TARGETS: off

Try to keep Shaarli focused after opening new tabs:

    AE_UE_ENABLED: on
    AE_UE_EXCEPTIONS:
    AE_UE_FORCE_NEW_TAB:
    AE_UE_NEW_TAB_FOCUS: current
    AE_UE_RESPECT_EXPLICIT_TARGETS: off

Try to move focus to the opened tab:

    AE_UE_ENABLED: on
    AE_UE_EXCEPTIONS:
    AE_UE_FORCE_NEW_TAB:
    AE_UE_NEW_TAB_FOCUS: new
    AE_UE_RESPECT_EXPLICIT_TARGETS: off

## Compatibility and limits

- Targets Shaarli **0.16.x**, **0.17.x** and **0.18.x**. Version 0.4.0 was run against **0.18.0** on PHP **8.3.38**.
- The behaviour is applied in the browser. Without JavaScript, links open as Shaarli and the browser decide.
- Only `http` and `https` links are considered; links to the Shaarli installation itself are internal and stay in the same tab.
- The focus modes `current` and `new` are requests: browsers decide whether a new tab takes the focus.
- The plugin adds one line to the Tools page for the signed-in owner, saying whether the behaviour is on.

## Disable or uninstall

Set `AE_UE_ENABLED` to `off`, or untick `ae_url_extern` in Plugin administration and save. Links then open as Shaarli and the browser decide. You can then remove `plugins/ae_url_extern/`.

## Validation

See `TESTING.md`.

## License

Unlicense. See `LICENSE`.
