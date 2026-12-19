# Security Audit Report

## Security Controls Verified
1. **Authentication & Throttling:** Login & registration throttled (`throttle:10,1`), password reset (`throttle:5,1`), email verification (`signed`, `throttle:6,1`), public contact form (`throttle:5,1` + honeypot `website_hp`), and AI Career endpoints throttled.
2. **Authorization & User Isolation (IDOR Prevention):** All Dashboard, Resume, and Career Intelligence update/delete routes check `$record->user_id !== Auth::id()` (`abort(403)`). Admin routes are protected by `['auth', 'active', 'admin']` middleware; verified non-admin requests receive `403 Forbidden`.
3. **Private File Storage:** Uploaded resumes and CV files are stored on the `local` private disk (`storage/app/private/...`) and streamed only after ownership verification (`Resume::forUser(Auth::user(), ...)`).
4. **Iframe / XSS Protection:** `Portfolio::isTrustedMapUrl()` restricts `map_embed_url` to HTTPS `www.google.com` or `maps.google.com` embed URLs. Blade `{{ }}` escaping is used for user-supplied fields.
5. **AI Consent & Privacy:** External AI provider calls require explicit `ai_consent_given` opt-in; portfolio analytics do not store raw visitor IP addresses (`ip_address => null`).
6. **Credential Hygiene:** No secrets, `.env` values, or API keys are exposed in frontend JS or QA documentation.
