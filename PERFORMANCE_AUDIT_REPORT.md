# Performance Audit Report

## Observed Response Times (Local `1440px` Playwright Audit)
All tested routes returned `HTTP 200` within normal single-process PHP dev-server bounds:
- Homepage (`/`): `335ms`
- Login (`/login`): `646ms`
- Public Portfolio (`/rsvkg`): `935ms`
- Dashboard (`/dashboard`): `847ms`
- Career Intelligence (`/dashboard/career`): `403ms`
- Admin Panel (`/admin`): `462ms`

## Optimizations Verified
- Eager loading (`User::with([...])`) on `PublicPortfolioController@show`, `DashboardController@index`, `CareerIntelligenceController@index`, and `AdminController@index` to prevent N+1 queries.
- Uploaded profile, hero, and OG images are resized and compressed via `App\Services\ImageOptimizer` before storage and PDF generation.
- Job API searches are cached (`Cache::remember` / DB snapshots) and rate-limited (`throttle:10,1`).
- Markdown content negotiation (`Accept: text/markdown`) on `/` reduces payload size and token overhead for AI agents.
