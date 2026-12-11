# Gamehoster for Paymenter

Gamehoster is a Nordic-style storefront and client-area theme. It uses warm cream `#F5EEE6` and blue `#5164A8` in light mode, with slate surfaces and lighter blue controls in dark mode. Inter is served locally. The theme uses Paymenter’s existing logo settings, light/dark/system toggle, routes, Livewire actions and extension hooks.

The source is based on [GamehosterSuomi/Paymenter development at `d8100b2`](https://github.com/GamehosterSuomi/Paymenter/commit/d8100b267ada9f7e71d0d0beb9d5329f80b56304) and targets [Paymenter v1.6.1](https://github.com/Paymenter/Paymenter/tree/v1.6.1).

## Install from the ZIP

1. In your Paymenter checkout, open `themes/` and extract the ZIP there. The final path should be `themes/gamehoster/theme.php`. The development branch already has this folder. Overlay the ZIP onto it and review the diff before committing, especially if you have local theme edits.
2. From the Paymenter root, build the assets using Node.js 24 and the existing Composer dependencies. Run `composer install` first if `vendor/` is missing.

   ```sh
   npm ci
   npm run build gamehoster
   ```

   The build writes `public/gamehoster/manifest.json` and `public/gamehoster/assets/`. The source ZIP contains the theme folder. Your deployment artifact needs both `themes/gamehoster/` and `public/gamehoster/`.

3. After the assets are deployed, select `gamehoster` in Paymenter’s admin settings, or run the following from the deployed Paymenter root as its usual service user.

   ```sh
   php artisan app:settings:change theme gamehoster
   php artisan optimize:clear
   ```

   If `gamehoster` is already active, deploy the files and clear the caches. To roll back, select `default` or run `php artisan app:settings:change theme default` followed by `php artisan optimize:clear`. A source installation can rebuild the default assets with `npm run build` if needed.

## Commit and deploy with Gamehoster’s existing pipeline

On a branch based on `development`, stage and commit `themes/gamehoster/`.

```sh
git add -- themes/gamehoster
git diff --cached --stat
git commit -m "Style the Gamehoster Paymenter theme"
```

The [development workflow](https://github.com/GamehosterSuomi/Paymenter/blob/development/.github/workflows/gamehoster-build.yml) already runs `npm run build gamehoster` and includes `public/gamehoster/` in its deployment package. Commit the theme source folder. The workflow builds the generated assets.

A stock v1.6.1 checkout ignores custom themes in Git by default. Use `git add -f -- themes/gamehoster` in that checkout if you want to track the folder.

## Existing theme settings

Paymenter keeps saved values for the `gamehoster` theme, including homepage text and color overrides. The admin color fields now use hex. To apply the full palette, choose **Reset Colors** and save. If Reset Colors itself reports a validation error, replace the flagged values with hex and save. The table gives the theme defaults. To retain a custom color when editing it, enter its hex equivalent.

| Setting | Light | Dark |
| --- | --- | --- |
| Primary | `#5164A8` | `#A8B6EE` |
| Secondary | `#40508B` | `#C3CFF8` |
| Borders and neutral | `#D7CBBD` | `#414A61` |
| Base text | `#252B41` | `#F5EEE6` |
| Muted text | `#525B70` | `#BEC5D6` |
| Inverted text | `#FFFFFF` | `#172033` |
| Background | `#F5EEE6` | `#161B29` |
| Secondary background | `#FCF8F3` | `#212839` |

## Scope and limitations

- The assets built on both the Gamehoster development snapshot and stock v1.6.1. Local Chromium checks on the Gamehoster snapshot covered the storefront, catalog, plan price updates, adding and removing a cart item, sign-in, and the dashboard at 360, 768 and 1440 pixels. The mobile menu and color toggle were tested as well.
- The redesign covers the customer-facing storefront, catalog, account dashboard, sign-in forms, cart and product checkout. Paymenter supplies product data, pricing, authentication, invoices, taxes and payments. Logo and favicon files come from the installation’s existing branding settings.
- The Filament admin panel uses its existing design. Third-party extensions may ship their own templates and styles. Review any custom gateways and provisioning extensions on staging after installing the theme.
- When upgrading past v1.6.1, compare `themes/default/` with the new upstream release and port any template and asset entry changes to `themes/gamehoster/` before rebuilding.
- The theme includes Paymenter’s MIT notice and the Inter Open Font License. Inter is bundled in Latin and Latin Extended subsets. Other scripts use the system font fallback.
