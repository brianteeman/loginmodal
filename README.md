# Login Modal for Joomla

A Joomla system plugin that displays the site's login module in a Bootstrap modal instead of navigating to a separate login page.

## Features

- Opens the login module in a modal/popup when a visitor follows a matching login or logout link.
- Supports both login and logout links.
- Uses Joomla's Bootstrap modal functionality.
- Allows the link selector to be customised in the plugin configuration.
- Uses a standard Joomla module position, so the login form itself remains a normal Joomla login module.

## Installation

Install the plugin using Joomla's Extension Installer.

After installation:

1. Enable the **System - Login Modal** plugin.
2. Publish the Joomla Login module in a module position named `modal`.
3. Make sure the module is assigned to the frontend pages where the modal should be available.
4. Check that the links which should open the modal match the configured selector.

The plugin only adds the modal behaviour when a published module is found in the `modal` position. If there is no module in that position, the plugin leaves the page alone.

## Configuration

The plugin has one configuration option: **CSS Selector**.

By default, the selector is:

```css
a[href*="login"], a[href*="logout"]
```

This matches links whose `href` contains `login` or `logout`. When a matching link is clicked, the plugin adds the Bootstrap modal attributes so that it opens the modal with the ID `loginModal`.

You can change the selector to match the login and logout links used by your template or site. It must be a valid CSS selector understood by `document.querySelectorAll()`.

## How It Works

The plugin runs on the frontend only and only for HTML documents.

During page dispatch, it checks for modules published in the `modal` position. If at least one is found, it loads Joomla's `bootstrap.modal` web asset and adds the configured selector behaviour to matching links.

Before the document is rendered, the plugin builds the modal markup and renders every module published in the `modal` position inside its body. The completed modal is then appended immediately before the closing `</body>` tag.

The modal title is **Login** for guests and **Logout** for authenticated visitors.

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

The release ZIP is the Joomla installation package. The automatically generated GitHub source archives are not installable plugin packages.

The update metadata does not use a SHA-256 checksum. Keep the version in `loginmodal.xml` and `manifest.xml` in sync with the release tag.

## Building a New Release

Releases are built and published by the GitHub Actions workflow [Build and publish plugin release](.github/workflows/release.yml).

For each new release:

1. Make and test the changes on a development branch.
2. Merge the changes into `main`.
3. Update the extension version in both places:
   - `loginmodal.xml` — the plugin manifest's `<version>` value.
   - `manifest.xml` — the `<version>` value inside the update entry.
4. Commit and push those version changes to `main`.
5. Create a Git tag using the same version, prefixed with `v`. For example, for version `1.0.4`:

   ```bash
   git checkout main
   git pull
   git tag v1.0.4
   git push origin v1.0.4
   ```

6. GitHub Actions runs automatically when the tag is pushed. It checks out the tagged source, builds `plg_system_loginmodal.zip` from the plugin manifest, PHP file and language files, and attaches the package to the matching GitHub Release. If the release does not already exist, the workflow creates it with a title in the format **Login Modal Plugin v1.0.4**, using the actual tag name in place of `v1.0.4`.

### Manual release steps

No manual ZIP creation or upload is normally required. Check the workflow run under the repository's **Actions** tab and confirm it completes successfully. Then check the matching release under **Releases** and verify that it contains `plg_system_loginmodal.zip`.

If a GitHub Release was created manually before the workflow ran, the workflow uploads the package to that existing release and replaces an asset with the same filename if necessary.

To run the workflow manually (for example, to retry packaging an existing tag), open **Actions → Build and publish plugin release → Run workflow**, enter the tag (such as `v1.0.4`), and start the run. The tag must already exist and point to the source you want to package.

After publishing, Joomla can discover the new version through its extension update check. The update XML always downloads the ZIP from the latest GitHub Release, so keep the plugin manifest version, update XML version, and release tag in sync.
