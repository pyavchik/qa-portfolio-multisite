# QA Portfolio Multisite

WordPress Multisite QA portfolio network with reusable candidate sites, shared theme, and recruiter-focused content structure.

## Repository contents
- `wp-content/themes/qa-portfolio-multisite` - shared multisite-ready portfolio theme
- `wp-content/mu-plugins/qa-portfolio-network.php` - shared custom post types and admin fields
- `docs/qa-portfolio-implementation-guide.md` - site map, content model, copy guidance
- `docs/DEPLOYMENT.md` - deployment and verification notes
- `docs/MULTISITE-ADMIN.md` - multisite operating model and candidate onboarding notes
- `.github/workflows/deploy.yml` - GitHub Actions workflow for code-only deployment

## What this project is for
This repository supports a QA portfolio network built on WordPress Multisite. Each subsite represents a candidate portfolio with a shared structure and per-site editable profile data.

## What belongs in GitHub
Commit:
- theme code
- MU-plugin code
- docs
- deployment notes
- GitHub workflow files

Do not commit:
- WordPress core
- uploads
- live database dumps
- secrets
- production `wp-config.php`

## Current network model
- main site: `flash-cards.online`
- candidate subdomains: `*.flash-cards.online`
- multisite mode: subdomain install
- TLS: per-host certificates currently configured on the server

## Local workflow
1. Update code in this repository.
2. Review changes.
3. Commit to git.
4. Push to GitHub.
5. Deploy the changed theme / MU-plugin files to production.

## GitHub Actions deployment
The repository includes a code-only deploy workflow that syncs:
- the shared theme
- the MU-plugin

### Required GitHub Secrets
Set these in `Settings -> Secrets and variables -> Actions`:
- `PROD_HOST`
- `PROD_USER`
- `PROD_SSH_PRIVATE_KEY`
- `PROD_THEME_PATH`
- `PROD_MU_PLUGIN_PATH`

Example values:
- `PROD_HOST`: `70.34.251.44`
- `PROD_USER`: `root`
- `PROD_THEME_PATH`: `/var/www/qa-portfolio/wp-content/themes/qa-portfolio-multisite`
- `PROD_MU_PLUGIN_PATH`: `/var/www/qa-portfolio/wp-content/mu-plugins`

## Suggested GitHub topics
- `wordpress`
- `wordpress-multisite`
- `qa`
- `portfolio`
- `manual-testing`
- `api-testing`
- `gutenberg`
- `php`
- `multisite`
- `wordpress-theme`

## Key admin features
- Candidate Profile admin page for per-subsite identity fields
- custom post types for QA Projects, QA Artifacts, and QA Notes
- page templates for Home, About, Skills, Projects, QA Artifacts, Tools, and Contact

## License
MIT. See [LICENSE](LICENSE).
