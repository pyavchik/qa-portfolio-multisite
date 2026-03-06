# WordPress Multisite QA Portfolio

Custom theme, MU-plugin, and operations docs for a WordPress Multisite network that hosts QA candidate portfolio sites.

## Repository contents
- `wp-content/themes/qa-portfolio-multisite` - shared multisite-ready portfolio theme
- `wp-content/mu-plugins/qa-portfolio-network.php` - shared custom post types and admin fields
- `docs/qa-portfolio-implementation-guide.md` - site map, content model, copy guidance
- `docs/DEPLOYMENT.md` - deployment and verification notes
- `docs/MULTISITE-ADMIN.md` - multisite operating model and candidate onboarding notes

## What this project is for
This repository supports a QA portfolio network built on WordPress Multisite. Each subsite represents a candidate portfolio with a shared structure and per-site editable profile data.

## What belongs in GitHub
Commit:
- theme code
- MU-plugin code
- docs
- deployment notes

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

## Key admin features
- Candidate Profile admin page for per-subsite identity fields
- custom post types for QA Projects, QA Artifacts, and QA Notes
- page templates for Home, About, Skills, Projects, QA Artifacts, Tools, and Contact

## Next operational recommendation
Use this repository as the source of truth for shared code, and keep candidate content managed through WordPress admin on each subsite.
