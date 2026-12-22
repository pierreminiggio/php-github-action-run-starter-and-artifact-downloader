# AGENTS.md

Working rules for **github-action-run-starter-and-artifact-downloader** (`pierreminiggio/github-action-run-starter-and-artifact-downloader`): it starts a Github Action run, waits for it, downloads its artifacts and can delete the run.

The "start, locate, wait, retry" logic is **not** in this package: it lives in `pierreminiggio/github-action-run-starter` (shared with `pierreminiggio/voice-generator`). `ActionRunStarter` and `MostRecentRunFinder` here are thin adapters that keep this package's own exception type and class names. Do not copy that logic back: change it in the shared package.

## Delivery workflow (mandatory, every time changes are made)

1. **Return a zip of the changes**: every file **created or edited**, under its proper relative path from the repository root, no extra top-level folder, so it can be dragged and dropped onto the repository. Even if only one file changed. Do not include unchanged files.
2. **List deletions as `rm` commands in chat** (paths relative to the repository root), or say explicitly that there is nothing to delete.
3. **Say what has to be done on the user's side**, in the same reply: the **version** to tag (semantic versioning: a breaking change of the public API is a new major version, a new feature a minor, a fix a patch), and the Composer command to run when `composer.json` changed (`composer.lock` is committed in this repository and is never delivered: the user regenerates it with `composer update <package>`).
4. **Rehearse the delivery** before sending it: copy the repository (without `vendor/` history, `.git` excluded) to a clean folder, unzip the zips delivered so far on top, apply the `rm` commands, run the whole suite there.

## Development method

- **TDD**: red (a failing test that describes the behaviour or reproduces the bug, run and seen failing for the right reason), green (minimum code), refactor. No behaviour change without a test. Tests ship in the same zip as the code they cover. Run the whole suite before delivering.
- **Tests**: PHPUnit ^9.5, run with `composer test` (`vendor/bin/phpunit tests/`). Collaborators are mocked (`createMock`): the tests never call the real Github API and never need a token. The suite takes about 100 seconds because several tests wait for real: when you add a test, pass small waiting times instead of adding more waiting.
- **PHP 8.0 is the floor** (`composer.json` says `>=8.0.0`): no `readonly`, enums, `new` in initialisers, first-class callable syntax or any other 8.1+ feature.
- **Secrets never appear in chat, tests, docs or committed files.** Tokens are method arguments; examples use obviously fake tokens. An exception message never carries a token.
- **Backward compatibility**: the public API is what `README.md` documents (plus the class names and exception types that existing code catches). Changing them is a breaking change.
- **Documentation ships with the behaviour**: a new option or exception is in `README.md` in the same delivery.
- Before adding logic that another package of the family would also need (run starting, release handling, HTTP), put it in a shared package instead of duplicating it.
