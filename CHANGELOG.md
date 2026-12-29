# Changelog

All notable changes to Field Guard are documented here. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres
to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.4.2] - 2026-12-29

### Changed
- Removed duplicate checks from GitHub Actions. Drupal.org runs the shared Drupal checks.
- Drop PHPUnit 9 `@group` and `@runTestsInSeparateProcesses` annotations from
  kernel and unit tests, including Field Guard MCP. Discovery uses the PHPUnit
  10+ attributes the tests already declare. Remove the PHPUnit 9 phpstan ignore
  for the Attributes namespace. Test behavior is unchanged.
- The optional MCP submodule supports MCP Sentinel 2.22 or later and 3.x
  (`>=2.22.0, <4.0.0`), and CI tests both. The tools are unchanged. CI installs
  `drupal/core` in place of `drupal/core-recommended`, which pins a
  `masterminds/html5` version that Composer blocks over security advisories.

## [1.4.1] - 2026-12-22

### Changed
- Implement `hook_entity_field_access()` as an OOP hook class. Access results
  are unchanged.
- Release packages no longer include tests, CI configuration, or coding-standards
  and static-analysis configuration.

## [1.4.0] - 2026-12-22

### Changed
- Requires Drupal 11.4 or later. Drupal 10.6 and 11.3 reached end of life upstream on 2026-12-11; earlier releases of this module remain available for sites still on them.
- Requires PHP 8.3 or later, matching the Drupal 11.4 requirement.

## [1.3.12] - 2026-12-10

### Fixed
- Resolve base-field policy context from the concrete field entity, retain its cache dependencies, and conservatively handle definition-only checks that lack a bundle.

## [1.3.11] - 2026-11-06

### Changed
- Point Field Guard MCP Tool attribute Regex and Count constraints at the
  `MACHINE_NAME` and `MAX_FIELDS` constants the tools already use at runtime, so
  discovery and `doExecute()` revalidation cannot drift. Tool behavior is
  unchanged.

## [1.3.10] - 2026-10-29

### Changed
- Document why Field Guard MCP tools keep `McpEntityToolTrait`:
  `doExecute()` calls the trait's `checkRateLimit()`, and dropping the
  use turns every success into the catch-all refusal. Behavior is
  unchanged.
- Pin the default value-level `user.permissions` cache context, a schema
  map that includes `view_exempt_own_subject`, and
  `viewExemptsOwnSubject()` fail-closed cases. Drop unused unlimited
  cardinality from the access fixture. Document why Field Guard MCP tools
  zero cache max-age on the execution access merge. Behavior is unchanged.
- Use independent changelog fragments for pull requests and the shared validator for lossless release preparation.
- Skip Drupal.org GitLab eslint, stylelint, twigcsfixer, and Nightwatch jobs.
  This module is PHP-only, and Nightwatch would otherwise autorun on every
  opted-in core variant. phpcs, phpstan, cspell, composer-lint, and phpunit
  stay on. Module behavior is unchanged.

## [1.3.9] - 2026-10-23

### Changed
- Document why CheckAccessTool reports `allowed: null` for unguarded fields
  and treats own-subject exemption as a config flag only. Drop leftover
  ticket and job-id comments from GitHub CI and the cspell dictionary.
  Behavior is unchanged.
- The optional MCP submodule stays on `^10.6 || ^11.3` because Tool API
  declares `^10.5 || ^11`. The base module's Drupal 12 declaration is
  unchanged.

## [1.3.8] - 2026-10-19

### Changed
- Field access checks run through the `field_guard.access` service.
  Access results are unchanged.

### Fixed
- The drupal.org phpstan job no longer sends mail on every push.

## [1.3.7] - 2026-10-15

### Fixed
- Field Guard MCP tools require `mcp_sentinel.exfiltration_guard` and apply
  its response-size cap. The submodule already requires MCP Sentinel 2.22.0
  or later, which provides that service, so the tools no longer treat the
  guard as optional.

### Changed
- GitHub and GitLab CI drop unused installs and align template refs.
  Base-module runtime behavior is unchanged.

## [1.3.6] - 2026-10-02

### Changed
- Drupal.org cspell: add `exfiltration`, `parentless`, and `unrecognised` to
  the project dictionary from the latest failed job. Previous-major stays on;
  the PHP 8.1 floor already matches Drupal 10.6.

## [1.3.5] - 2026-09-30

### Changed
- ProtectedFieldMap reads each field map entry once. An empty-string
  permission is still treated as unset. The public permission checks are
  unchanged.

## [1.3.4] - 2026-09-29

### Changed
- Trim leftover PHPUnit 9 data-provider essay wording from unit and kernel
  tests. Behavior is unchanged.

## [1.3.3] - 2026-09-28

### Changed
- Shorten the PHPStan baseline note about PHPUnit attributes. Two comments
  that restated the acting-account rule are removed from the check-access
  tool. Behavior is unchanged.

## [1.3.2] - 2026-09-24

### Removed
- `_field_guard_has_explicit_permission()` wrapper. Call
  `ExplicitPermissionChecker::hasExplicitPermission()` (service
  `field_guard.explicit_permission_checker`) directly. The access hook already
  did.

## [1.3.1] - 2026-09-19

### Changed
- Kernel and unit tests declare PHPUnit 9 `@group` and
  `@runTestsInSeparateProcesses` annotations so both test trees are
  discovered on Drupal 10.6's PHPUnit 9.

## [1.3.0] - 2026-09-19

### Added
- Optional `field_guard_mcp` submodule: two read-only Tool API plugins governed by MCP
  Sentinel. `field_guard_list_guarded` lists the guarded fields of an entity type with the
  permission each operation requires. `field_guard_check_access` reports the guard's verdict
  on up to 50 fields for the acting account only. Names only, never field values. The base
  module's dependencies are unchanged. The submodule requires Tool API and MCP Sentinel and
  declares Drupal `^10.6 || ^11.3` only, because MCP Sentinel does not declare Drupal 12 yet.
  [#3624447](https://www.drupal.org/project/field_guard/issues/3624447)
- `field_guard.explicit_permission_checker` service
  (`ExplicitPermissionChecker::hasExplicitPermission()`) holds the explicit-permission rule.
  The access hook, the tools and other modules share it.
- `ProtectedFieldMap::guardedFields()` lists the guarded fields of an entity type, names
  only.

### Changed
- `_field_guard_has_explicit_permission()` stays and now calls the service. Run database
  updates after deploying: a post-update rebuilds the container so the new service is
  registered before the access hook asks for it.

## [1.2.2] - 2026-09-16

### Changed
- Drop unused logger channel, stale phpstan ignore, and File Gate leftover LICENSE title.

## [1.2.1] - 2026-09-15

### Fixed
- **Unprotected-field neutrals now carry the map's cache tags.** An untagged
  `neutral()` could outlive the config change that starts protecting the field.

### Changed
- Maintainer author homepage now points at the drupal.org profile.

## [1.2.0] - 2026-08-27

### Added

- **Opt-in own-subject view exemption (`view_exempt_own_subject`).** A guarded
  field may declare that its **view** guard stands aside when the entity
  carrying the field ultimately roots at the acting user's own account — for
  records about a user stored on that user's account, directly or on a nested
  composition entity. The host chain is duck-typed on `getParentEntity()`
  (new `field_guard.host_chain_walker` service), depth-capped, cycle-guarded,
  and fail-closed: an unresolvable chain, an orphan root, or anonymous exempts
  nothing. The module still never grants — the exempt verdict is neutral, and
  it carries the `user` cache context plus every chain entity as a cacheable
  dependency, while the non-subject verdict on a flagged field keeps the
  role/permission cache contexts alongside `user`. Edit guards, the
  definition-level (filter/sort) deny, and the deny against every
  non-subject — administrators and uid 1 included — are untouched; only
  boolean `true` enables the flag.

### Changed

- **CI: the attribution check is now the shared workflow.**
  `.github/workflows/attribution.yml` becomes a thin caller pinned to
  `Wilkes-Liberty/shared-ci@v1`, and the vendored `.github/scripts/` copies are
  removed. One implementation for every repository makes copy drift structurally
  impossible instead of merely detectable.

## [1.1.0] - 2026-08-02

### Fixed
- **Access verdicts now invalidate when the map changes (#7).** `ProtectedFieldMap`
  implements `CacheableDependencyInterface`, delegating to the settings config
  object, and both verdict paths add it as a cacheable dependency — so every
  verdict carries `config:field_guard.settings`. Without it a cached verdict
  outlived the config change that produced it, and because this module only ever
  denies, the stale direction was a field staying readable after it was
  protected. This metadata is consumed on exactly the path the module exists to
  close: JSON:API's `FieldResolver::getFieldAccess()` folds it into the cacheable
  response; the render path discards it.
- **The definition-level (NULL `$items`) verdict no longer carries
  `user.permissions` (#7).** That verdict never consults the account — it is
  identical for everyone — and the context only fragmented the cache per
  permission set. The value-level verdict keeps its user contexts; both now also
  carry the config dependency.
- **A typo in the operation key is now a schema violation (#7).** The operation
  level of `field_guard.settings` is a closed `view`/`edit` mapping instead of an
  open sequence. Previously `viewed:` or `Edit:` validated silently and left the
  field unprotected while the config claimed otherwise. A `ConfigSchemaTest`
  pins typo-rejection; a 216-line `CacheabilityTest` pins the metadata above.

### Changed
- **One `loadMultiple()` instead of a `load()` per role** in the explicit-
  permission check. Field access runs once per field per entity, so listings
  reach it N×M times; the per-role loop made each pass a storage call per role.
- **README now warns against guarding workflow fields on `edit`.** Field
  edit-access is checked against the *stored* value during a JSON:API/REST
  PATCH (`EntityResource::checkPatchFieldAccess()`), so mapping
  `moderation_state` or `status` on `edit` forbids legitimate transitions
  computed against the wrong value.
- The forbidden reason on definition-level checks and an interior docblock no
  longer say "personnel" — leftovers from the codebase this module was
  extracted from.

## [1.0.1] - 2026-07-30

### Changed
- **`composer.json` now declares `"php": ">=8.1"`.** It previously specified no PHP
  constraint at all, so the effective floor came only from whatever core happened to
  require — the supported surface was implied rather than stated, and a reader had
  to trace Drupal's own requirements to find it.

  8.1 is the real floor, checked rather than assumed: PHPCompatibility reports the
  codebase clean from 8.1 upward, Drupal 10.6 requires `>=8.1.0`, and this module
  takes no runtime dependency beyond core. It is also already verified — the
  drupal.org previous-major lane runs this suite on PHP 8.1.34 and passes.

  This does not change which sites can install today: `^10.6 || ^11.3 || ^12`
  already implies the same floor. What it changes is that the claim is stated where
  Composer and a human both read it, and it stops moving silently if core's floor
  moves or this module adopts newer syntax.

## [1.0.0] - 2026-07-28

First stable release.

### Added

- **Initial release.** Config-driven per-field access control that denies with
  `AccessResult::forbidden()` — a verdict no permission, `is_admin` role or user 1
  can override, because `EntityAccessControlHandler::fieldAccess()` performs no
  admin check and folds hook results with `orIf()`, where forbidden is contagious.
- **Fails closed on definition-level checks.** JSON:API's
  `FieldResolver::getFieldAccess()` and Views' `EntityField::access()` both ask
  whether a field may be filtered or sorted on, passing no entity. Returning
  neutral there leaves the Views handler in place and permits the JSON:API filter,
  so a guarded value can be probed by an exposed filter even though it is never
  rendered. Field Guard denies instead. Guarded fields are consequently
  unfilterable and unsortable for everyone, including permission holders; that is
  the intended trade and is pinned by a test.
- **Explicit-grant checking.** Access is not resolved through
  `AccountInterface::hasPermission()`, which returns TRUE for every permission on an
  `is_admin` role or user 1 and would silently exempt exactly the accounts most
  worth constraining. Field Guard walks the account's roles, skips `is_admin` roles,
  and asks each remaining role directly — so a grant is a reviewable line in a
  configuration diff rather than an inheritance.
- **No permissions of its own.** The module names no permissions; it checks
  whichever permission the site nominates in its map. Installing it changes nothing
  until it is configured.
