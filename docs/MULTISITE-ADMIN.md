# Multisite Admin Notes

## Current architecture
- Main network site: `flash-cards.online`
- Candidate portfolios: subdomains like `pyavchik.flash-cards.online`
- Shared theme: `QA Portfolio Multisite`
- Shared MU-plugin: `QA Portfolio Network Content`

## Candidate site creation standard
Each new candidate subsite should have:
1. site title in `Name | Role` format
2. theme activated
3. pages created:
   - Home
   - About Me
   - Skills
   - Projects
   - QA Artifacts
   - Tools
   - Contact
4. menus assigned
5. Candidate Profile values filled
6. HTTPS configured for the subsite hostname

## Candidate Profile fields
Managed per subsite from the WordPress admin menu `Candidate Profile`:
- full name
- role title
- hero summary
- hero supporting copy
- CV URL
- email
- LinkedIn URL
- GitHub URL
- Telegram URL
- contact heading
- contact CTA

## Content ownership
Per-candidate content should be edited in WordPress admin, not in code:
- QA Projects
- QA Artifacts
- pages
- CV media
- contact links

## Shared code ownership
Change shared code only when the change should affect the entire network:
- theme templates
- shared styles
- MU-plugin content model
- global admin logic

## Operational best practices
1. Use real-name slugs for public candidate sites.
2. Avoid numbered public subdomains.
3. Keep placeholder candidate sites clearly marked or remove them.
4. Do not store secrets in the repo.
5. Test one representative subsite after any theme change.
6. If TLS config changes, verify certificate-to-hostname mapping for multiple subsites.

## Candidate onboarding checklist
1. Create subsite.
2. Activate theme.
3. Fill Candidate Profile.
4. Upload CV.
5. Replace seeded projects with real cases.
6. Replace seeded artifacts with real QA samples.
7. Verify homepage, projects, skills, and contact pages.
8. Verify HTTPS.
