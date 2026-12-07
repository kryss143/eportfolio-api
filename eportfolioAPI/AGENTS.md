# Agent Instructions

## Lint and format (required after code changes)

After any code change or code generation (`.php` or `.blade.php`), run Laravel Pint before finishing:

1. `vendor/bin/pint <touched files>` (or `vendor/bin/pint` for all files)
2. `vendor/bin/pint --test` to confirm a clean pass

## Commit (automatic after lint pass)

Once Pint passes cleanly, automatically generate a concise commit message that describes the change (why, not just what) and commit without further prompting:

1. Stage only the touched files (`git add <touched files>`).
2. Create the commit with the generated message.
3. Do **not** push to the remote unless explicitly asked.

See the commit workflow in the agent system prompt for message format and attribution footer.

See `.agents/skills/lint-and-format/SKILL.md` for the full workflow. Do not report work as complete while Pint reports style issues in touched files.
