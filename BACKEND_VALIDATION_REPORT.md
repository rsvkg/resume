# Backend Validation Report

## Validation Coverage Verified
- **Auth (`AuthController`):** Required/unique email & username, `alpha_dash`, reserved username list (`about`, `contact`, `terms`, `privacy`, `llms.txt`, `dashboard`, `admin`, etc.), password `min:6|confirmed`.
- **Dashboard CRUD (`DashboardController`):** Strict validation on Profile, Appearance, Skills (`1-100`), Experiences, Educations, Projects, Services, Certifications, Awards, Testimonials, Socials, Stats, and Messages. Google Maps embed URLs restricted via `Portfolio::isTrustedMapUrl()`.
- **Subscription Enforcement:** `max_projects`, `max_skills`, `premium_themes`, and `custom_domain` enforced server-side against `$user->plan`.
- **Resume Manager (`ResumeController`):** `mimes:pdf,doc,docx`, `max:5120`, template `Rule::in(array_keys(Resume::TEMPLATES))`, font size `9-14`.
- **Career Intelligence (`CareerIntelligenceController`):** `source_type` enum validation, nullable `search_radius_km` and `preferred_industry` safely defaulted to schema defaults (`50` and `'Software & IT'`), and plan-tier gates for Skill Gaps (`pro`/`premium`) and AI Assistant / Career PDF Report (`premium`).
- **Admin (`AdminController`):** Validates plan creation, user plan assignment, and prevents deactivating admin users.

## PHPUnit Suite Result
- **Executed:** `php vendor\phpunit\phpunit\phpunit`
- **Result:** `OK (32 tests, 288 assertions)`
