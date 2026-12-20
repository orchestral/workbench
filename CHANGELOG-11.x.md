# Changes for 11.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/workbench`.

## 11.3.2

Released: 2026-12-20

### Changes

* Sync skeleton.
* Publish workbench auth assets to public/vendor/orchestra/workbench.

## 11.3.1

Released: 2026-12-17

### Changes

* Update NPM Dependencies and assets.

### Fixes

* Fix `Orchestra\Workbench\Actions\ReplaceNamespaces` to replace each namespace only once, preventing duplicated `Workbench\` prefixes (e.g. `Workbench\Workbench\Database\Factories\UserFactory`) when files are replaced repeatedly.

## 11.3.0

Released: 2026-09-24

### Added

* Allow `--pretend` option on relevant commands.

### Changes

* Update NPM Dependencies.
* Update skeleton.
* Update `schedule:work` override command to match upstream.

## 11.2.0

Released: 2026-07-22

### Changes

* Override `schedule:work` command.
* Update NPM Dependencies.

## 11.1.0

Released: 2026-03-25

### Changes

* Replace hardcoded Workbench\App\Models\User within `Orchestra\Workbench\Http\Controllers\Auth\RegisteredUserController` class
* Resolves user model from `TESTBENCH_USER_MODEL` environment variable (if available).

## 11.0.1

Released: 2026-03-19

### Fixes

* Fix generated `user-factory.stub`.

## 11.0.0

Released: 2026-03-16

### Changes

* Update support for Laravel Framework v13.
