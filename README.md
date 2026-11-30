# Login Modal for Joomla

A Joomla system plugin that displays the site's login module in a Bootstrap modal instead of navigating to a separate login page.

## Features

- Opens the login module in a modal/popup when a visitor follows a matching login or logout link.
- Supports both login and logout links.
- Uses Joomla's Bootstrap modal functionality.
- Allows the link selector to be customised in the plugin configuration.
- Uses a standard Joomla module position, so the login form itself remains a normal Joomla Login module.
- Uses Joomla's namespaced plugin architecture.

## Installation

Install the plugin using Joomla's Extension Installer.

After installation:

1. Enable the **System - Login Modal** plugin.
2. Publish the Joomla Login module in a module position named `modal`.
3. Make sure the module is assigned to the frontend pages where the modal should be available.
4. Check that the links which should open the modal match the configured selector.

The plugin only adds the modal behaviour when a published module is found in the `modal` position. If there is no module in that position, the plugin leaves the page alone.

## Configuration

The plugin has one configuration option: **Selector**.

By default, the selector is:

```css
a[href*="login"], a[href*="logout"]
```

This matches links whose `href` contains `login` or `logout`. When a matching link is clicked, the plugin adds the Bootstrap modal attributes so that it opens the modal with the ID `loginModal`.

You can change the selector to match the login and logout links used by your template or site. It must be a valid CSS selector understood by `document.querySelectorAll()`.

## How It Works

The plugin uses Joomla's namespaced plugin architecture. The service provider registers the `LoginModal` extension class, which implements `SubscriberInterface` and subscribes to three frontend rendering events:

- `onAfterDispatch` checks for modules in the `modal` position and, when found, loads Joomla's `bootstrap.modal` web asset and adds the configured selector behaviour to matching links.
- `onBeforeRender` renders the modal markup and the modules assigned to the `modal` position.
- `onAfterRender` appends the modal markup immediately before the closing `</body>` tag.

The plugin runs only on frontend HTML documents. The modal title is **Login** for guests and **Logout** for authenticated visitors.

The plugin does not provide a login form of its own. It displays the Joomla module you publish in the `modal` position.

## Requirements

- Joomla 4, 5 or 6.
- A frontend template using Joomla's Bootstrap modal functionality.
- The System - Login Modal plugin enabled.
- A published Login module assigned to the `modal` module position.

## Update Server

The plugin manifest registers an update server pointing to [manifest.xml](manifest.xml):

`https://raw.githubusercontent.com/brianteeman/loginmodal/main/manifest.xml`

Joomla reads this XML to discover the available plugin version and download URL. The download URL points to the installable ZIP attached to the latest [GitHub Release](https://github.com/brianteeman/loginmodal/releases).

The release ZIP is the Joomla installation package. The automatically generated GitHub source archives are not installable plugin packages. The update metadata does not use a SHA-256 checksum.

## Building a New Release

Releases are built and published by the GitHub Actions workflow [Build and publish plugin release](.github/workflows/release.yml).

For each new release:

1. Make and test the changes on a development branch.
2. Merge the changes into `main`.
3. Update the extension version in both places:
   - `plg_system_loginmodal/loginmodal.xml` — the plugin manifest's `<version>` value.
   - `manifest.xml` — the `<version>` value inside the update entry.
4. Commit and push those version changes to `main`.
5. Create a Git tag using the same version, prefixed with `v`. For example, for version `2.0.1`:

   ```bash
   git checkout main
   git pull
   git tag v2.0.1
   git push origin v2.0.1
   ```

6. GitHub Actions runs automatically when the tag is pushed. It checks out the tagged source, builds `plg_system_loginmodal.zip`, and attaches the package to the matching GitHub Release. If the release does not already exist, the workflow creates it with a title in the format **Login Modal Plugin v2.0.1**, using the actual tag name in place of `v2.0.1`.

### Manual release steps

No manual ZIP creation or upload is normally required. Check the workflow run under the repository's **Actions** tab and confirm it completes successfully. Then check the matching release under **Releases** and verify that it contains `plg_system_loginmodal.zip`.

If a GitHub Release was created manually before the workflow ran, the workflow uploads the package to that existing release and replaces an asset with the same filename if necessary.

To run the workflow manually (for example, to retry packaging an existing tag), open **Actions → Build and publish plugin release → Run workflow**, enter the tag (such as `v2.0.0`), and start the run. The tag must already exist and point to the source you want to package.

After publishing, Joomla can discover the new version through its extension update check. Keep the plugin manifest version, update XML version, and release tag in sync.
