# Deployment

## Scope
This repository stores the custom code and operational documentation for the QA Portfolio WordPress Multisite network.

## Source of truth
GitHub should contain:
- `wp-content/themes/qa-portfolio-multisite`
- `wp-content/mu-plugins/qa-portfolio-network.php`
- documentation under `docs/`

GitHub should not contain:
- WordPress core
- database dumps with live content
- `wp-config.php`
- uploads
- secrets

## Server model
Production server:
- Ubuntu
- Nginx
- MariaDB
- PHP-FPM
- WordPress Multisite in subdomain mode
- one TLS virtual host per active subsite

## Deploy workflow
1. Update code locally.
2. Commit to a feature branch.
3. Open a pull request and review changes.
4. Merge into `main`.
5. Deploy the changed theme / MU-plugin files to the server.
6. Flush cache and verify the affected subsite URLs.

## Safe deployment checklist
1. Confirm working tree is clean before deployment.
2. Review changed files only.
3. Deploy only custom code from this repository.
4. Preserve uploads and runtime WordPress files on the server.
5. Verify homepage, projects page, and admin login on at least one subsite after deploy.

## Suggested deployment commands
Example using `rsync` from a machine with SSH access:

```bash
rsync -av wp-content/themes/qa-portfolio-multisite/ root@server:/var/www/qa-portfolio/wp-content/themes/qa-portfolio-multisite/
rsync -av wp-content/mu-plugins/qa-portfolio-network.php root@server:/var/www/qa-portfolio/wp-content/mu-plugins/
```

Then on the server:

```bash
chown -R www-data:www-data /var/www/qa-portfolio/wp-content/themes/qa-portfolio-multisite
chown www-data:www-data /var/www/qa-portfolio/wp-content/mu-plugins/qa-portfolio-network.php
```

## Post-deploy verification
Check:
- `https://flash-cards.online/`
- at least one candidate subsite homepage
- at least one candidate subsite projects page
- WordPress admin login page
- Nginx config test if server config changed

## Backups
GitHub is not a backup for production content.
Maintain separate backups for:
- database
- uploads
- Nginx config
- TLS certificates if required by your ops policy
