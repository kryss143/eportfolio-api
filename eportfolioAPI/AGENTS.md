# Agent Instructions

## Lint and format (required after code changes)

After any code change or code generation (`.php` or `.blade.php`), run Laravel Pint before finishing:

1. `vendor/bin/pint <touched files>` (or `vendor/bin/pint` for all files)
2. `vendor/bin/pint --test` to confirm a clean pass

See `.agents/skills/lint-and-format/SKILL.md` for the full workflow. Do not report work as complete while Pint reports style issues in touched files.
