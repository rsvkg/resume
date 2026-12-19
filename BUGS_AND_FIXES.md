# Bugs Discovered and Fixes Implemented

## 1. Critical — `500 | SERVER ERROR` on `/dashboard` for Users/Admins Without a Portfolio Record
- **Source Observed:** Production `laravel.log` (`production.ERROR: Call to a member function profileImageUrl() on null` at `resources/views/dashboard/index.blade.php`, `userId: 1`) and reproduced locally via Playwright (`HTTP 500` when logging in as `admin@portfoliohub.test` and visiting `/dashboard`).
- **Root Cause:** `DashboardController::index()` assumed `$user->portfolio` was always non-null, whereas admin accounts or legacy rows without a `portfolios` record triggered a null pointer in Blade.
- **Fix:** Added a safe guard in `app/Http/Controllers/DashboardController.php` (`DashboardController@index`) to auto-create a default unpublished `Portfolio` record when `$user->portfolio` is null and reload the relation.
- **Regression Test:** `QaRegressionTest::test_admin_without_portfolio_can_open_dashboard_without_500`.

## 2. Critical — `500 | SERVER ERROR` on `POST /dashboard/career/preferences` When Optional Numeric/String Fields Are Blank
- **Source Observed:** Production `laravel.log` (`SQLSTATE[23000]: Integrity constraint violation: 1048 Column 'search_radius_km' cannot be null` on `career_preferences`, `userId: 2`).
- **Root Cause:** Laravel's `ConvertEmptyStringsToNull` middleware converted empty form inputs for `search_radius_km` and `preferred_industry` to `null`, while `career_preferences.search_radius_km` and `preferred_industry` are `NOT NULL` columns with defaults (`50` and `'Software & IT'`).
- **Fix:** Applied `$data['search_radius_km'] = $data['search_radius_km'] ?? 50;` and `$data['preferred_industry'] = $data['preferred_industry'] ?? 'Software & IT';` in `CareerIntelligenceController::savePreferences()`.
- **Regression Test:** `QaRegressionTest::test_career_preferences_handles_nullable_radius_and_industry_without_sql_error`.

## 3. Medium — Hardcoded `/vikash` Demo Link on Homepage
- **Root Cause:** `resources/views/welcome.blade.php` linked `/vikash` statically even when production renamed the demo user (e.g. `rsvkg`).
- **Fix:** Replaced static `/vikash` with the first active published featured user (`$featuredUsers->first()`).
- **Regression Test:** `QaRegressionTest::test_homepage_uses_dynamic_featured_username_instead_of_hardcoded_vikash`.

## 4. Low — Fixed Sidebar Bottom Constraint in App Shell
- **Root Cause:** `.app-sidebar` in `resources/views/layouts/app-shell.blade.php` lacked `bottom: 0;` on desktop (`>= 992px`) and needed `bottom: auto;` reset at `<= 991px`.
- **Fix:** Added `bottom: 0;` to `.app-sidebar` and `bottom: auto;` in the `@media (max-width: 991px)` rule.

## 5. Agent-Readiness Enhancements (14 Checks)
- Added JSON-LD `@graph` (`Organization`, `WebSite`, `WebApplication`, `WebPage` with `sameAs`, `email`, `contactPoint`), `<meta name="description">`, `<link rel="canonical">`, `mailto:` contact, WebMCP (`navigator.modelContext.registerTool`), `/about`, `/contact`, `/terms`, `/privacy`, `/llms.txt`, `/.well-known/mcp/server-card.json`, `Accept: text/markdown` content negotiation, `Link` response headers, and `Content-Signal` + `Sitemap` in `/robots.txt`.
