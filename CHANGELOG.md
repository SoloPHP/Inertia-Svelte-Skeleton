# Changelog

## [2.3.0] - 2026-12-30

### Added

- Live task lists and counters across tabs on the same origin. Each tab reloads its own
  filtered data when another tab sends a change notification over `BroadcastChannel`.
- New projects preserve integers outside JavaScript's safe range as `bigint` values.
  Existing projects can opt in with `INERTIA_PRESERVE_BIG_INTEGERS=true`.
- Composer suggests `solophp/auth`. The [authentication guide](https://solophp.github.io/guide/inertia-authentication.html)
  covers sign-in, a private account page and sign-out. The starter's own routes remain public.
- CI checks PHP 8.4 and 8.5 and builds the Svelte app with Node.js 24.

### Changed

- Task edits send only the fields that changed. Toggling a task inverts its current value
  in the database, and the list and counters refresh together.
- Updated to Solo Inertia 2.1 and the Inertia.js 3.11 client, with Svelte 5 and Vite 8.
  Updated the task list to use Svelte's object syntax for conditional classes.
- Raised the minimum versions of Application to 4.1, Router to 4.3, Container to 4.1,
  Contracts to 1.9.1, Dotenv and Logger to 2.0.1, HTTP Emitter and Solo Vite to 1.0.1,
  and `nyholm/psr7` to 1.8.3. The logging provider now uses the Logger 2 file API.

### Fixed

- Production builds ignore a leftover Vite `public/hot` file.
- `composer key` respects the last `APP_KEY` assignment and reports file errors.
- A failed log write no longer prevents the application from returning its error page.

### Upgrading from 2.2.2

Review the [changes since v2.2.2](https://github.com/SoloPHP/Inertia-Svelte-Skeleton/compare/v2.2.2...v2.3.0)
before merging the updated dependency constraints, providers, task module and frontend files into
an existing application. Run `composer update`, `npm install`, `composer check` and `npm run build`.
Deploy the PHP changes and built assets together. The task table needs no migration.

[Earlier releases](https://github.com/SoloPHP/Inertia-Svelte-Skeleton/releases)

[2.3.0]: https://github.com/SoloPHP/Inertia-Svelte-Skeleton/releases/tag/v2.3.0
