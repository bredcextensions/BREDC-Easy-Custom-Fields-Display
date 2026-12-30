# Working on BREDC Easy Custom Fields Display

Develop on `testing` in `bredcextensions/BREDC-Easy-Custom-Fields-Display`. Read [the adoption record](BREDC-GUIDELINES.md) and the BREDC Joomla extension development guidelines 1.0.0 Stable and shared AGENTS.md, revision `6c262f16e9ad0c878c292ebf0c7e507cf3fe251c`. Authorised maintainers can obtain the handbook from the internal knowledge base. Ask an authorised maintainer for the internal BREDC Easy Custom Fields Display handoff and decision log in the BREDC knowledge base. Review the current branch, open holds and unrelated edits first. Check Joomla-Brain examples against supported CMS versions.

## Product boundaries

Joomla 5.4 and 6.x. Preserve both targets and the mod_bredceasyfields identifier.

Render on single articles only. Preserve field access checks, group selection, drag order and uncached output. Compare guest and registered views with core fields and supported ACF fields.

## Local checks from the repository root

Run `php -d zend.assertions=1 tests/render.php` and `node --test tests/rows.test.cjs`. In a disposable checkout use `python3 tools/package.py v1.0.0` for the current manifest and `unzip -t mod_bredceasyfields-1.0.0.zip`. Match future tags to the manifest. Keep preview feeds local.

Preserve existing identifiers, settings, user data and supported upgrades. Check Joomla permissions, CSRF protection, output escaping, translations and keyboard access where affected. Use synthetic fixtures and simulated mail. Keep real mail and automatic installation off. Verify Akeeba and remote B2 completion before an authorised persistent development install.

## Approval and evidence

Require explicit owner approval for main promotion, stable GitHub Releases, production installs, public article changes, production feed changes, real mail, commercial publication and destructive database operations. JED submissions and listing changes require separate approval. Reuse approval only within its scope.

After each iteration update the internal knowledge base and handoff with the revision, installer digest if built, tests, failures, missing checks, retained state and next step. Correct failed checks. An exception leaves an unavailable check incomplete. Keep private details out of public records.

## Browser qualification policy

Owner policy (30 December 2026): Firefox testing is OPTIONAL and LOW PRIORITY for desktop and mobile viewport coverage and release readiness. Run it only when readily available, relevant and time permits, or when explicitly requested. Do not stage Firefox, troubleshoot its startup, repeat connection attempts, or delay other work solely to obtain optional Firefox coverage. Missing Firefox-only coverage does not by itself block promotion or require a release-specific exception. Record it as unrun with the reason; never mark it passed. Use normally sandboxed supported alternatives where authorised. Preserve prior findings, supported behaviour, all other applicable required checks, confirmed-defect investigations and explicit promotion holds. Do not bypass sandboxing or infer release approval.
