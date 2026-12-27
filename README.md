# PteroCA Pterodactyl Addon v2

The official [PteroCA](https://pteroca.com) addon for **Pterodactyl 2.x**. It extends the Pterodactyl API with the few things PteroCA needs and Pterodactyl does not offer on its own.

> **Which addon do I need?**
>
> | Your Pterodactyl | Addon |
> | --- | --- |
> | **2.x** | `pterodactyl-addon-v2` (this repository) |
> | **1.x** | [`pterodactyl-addon`](https://github.com/PteroCA-Org/pterodactyl-addon) |
>
> Both do the same job. They are separate because Pterodactyl 2 has a new extension system and cannot load the addon for 1.x.

> **Release status:** the first release is published together with PteroCA 0.7. The installation command below works from then on.

## Features

- **Client API keys.** PteroCA creates and removes client API keys for its users. Pterodactyl has no API for this, so **PteroCA cannot create accounts without the addon**.
- **Single sign-on.** Users open Pterodactyl from PteroCA without logging in again.
- **Version check.** PteroCA shows the addon version and warns when the addon is missing.

## Requirements

- Pterodactyl 2.0 or newer
- PteroCA 0.7 or newer (it detects the Pterodactyl version on its own)
- An application API key with **read and write access to all resources**

## Installation

Run this command in the root directory of your Pterodactyl panel, usually `/var/www/pterodactyl`:

```bash
curl -fLo pteroca.pteroext https://github.com/PteroCA-Org/pterodactyl-addon-v2/releases/latest/download/pteroca.pteroext && php artisan p:extension:install pteroca.pteroext --enable --replace && rm pteroca.pteroext
```

Then open **Settings → Pterodactyl** in PteroCA and run the connection test.

### Why not Composer?

The addon for Pterodactyl 1.x is installed with `composer require`. Pterodactyl 2 does not use Composer for extensions. It installs `.pteroext` packages into its `extensions` directory, where they survive panel updates.

### Docker

Run the same command inside the panel container, in `/app`. Keep `/app/extensions` and `/app/public/assets/extensions` in volumes, otherwise the addon disappears when the container is recreated.

```bash
docker compose exec panel sh
```

## Updating

Run the installation command again. It replaces the installed version and keeps the settings, including the single sign-on key.

## Single sign-on

1. Generate the key in the Pterodactyl directory:

   ```bash
   php artisan pteroca:generate-secret-key
   ```

2. Paste the printed key into **Settings → Pterodactyl** in PteroCA and enable single sign-on there.

The key is stored encrypted in the Pterodactyl database. You can also set it by hand on the settings page of the extension in the Pterodactyl admin area.

Accounts with two-factor authentication are not signed in this way. They have to log in to Pterodactyl directly.

## Upgrading from Pterodactyl 1.x

**Update PteroCA first.** Older PteroCA versions do not support Pterodactyl 2.

1. Back up the databases of PteroCA and Pterodactyl.
2. Update PteroCA to 0.7 or newer.
3. Upgrade Pterodactyl with its [official guide](https://docs.pterodactyl.io/v2/upgrading/upgrading-from-v1). Keep the `APP_KEY`, otherwise all API keys stop working.
4. Install this addon. The upgrade does not carry over the addon for 1.x.
5. Generate a new single sign-on key and paste it into PteroCA. The `PTEROCA_SSO_SECRET` from the old `.env` file is not used.
6. Run the connection test in PteroCA.

Products, servers and accounts created on Pterodactyl 1.x keep working.

## Troubleshooting

**PteroCA says that the addon was not detected**

- Check that it is installed and enabled: `php artisan p:extension:list`
- Check that the application API key has read and write access to **all** resources. The addon rejects keys with fewer permissions.

**`The panel cannot write to ...` during the installation**

Run the command as root or as the web server user.

**Single sign-on shows `Invalid token`**

The keys in PteroCA and Pterodactyl differ, or the clocks of the two servers are more than a minute apart.

**Single sign-on shows `Cannot login with 2FA enabled`**

The account uses two-factor authentication. Log in to Pterodactyl directly.

## API

All endpoints except the last one need the application API key.

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/application/extensions/pteroca/version` | Addon and panel version |
| `POST` | `/api/application/extensions/pteroca/users/{id}/api-keys` | Create a client API key |
| `DELETE` | `/api/application/extensions/pteroca/users/{id}/api-keys/{identifier}` | Delete a client API key |
| `POST` | `/pteroca/authorize` | Single sign-on with a signed token |

## Building the package

Place this repository in `extensions/pteroca` of a Pterodactyl 2 panel and run:

```bash
php artisan p:extension:doctor extensions/pteroca
php artisan p:extension:pack extensions/pteroca --output=pteroca.pteroext
```

## Support

- [Documentation](https://docs.pteroca.com)
- [Discord](https://discord.com/invite/Gz5phhuZym)
- [Issues](https://github.com/PteroCA-Org/pterodactyl-addon-v2/issues)

Report security problems privately through [GitHub security advisories](https://github.com/PteroCA-Org/pterodactyl-addon-v2/security/advisories/new).

## License

MIT, see [LICENSE.md](LICENSE.md).
