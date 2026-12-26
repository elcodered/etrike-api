# E-Trike Tracking API

See the [project README](../README.md) for database setup, authentication, API routes, tests, and deployment.

Start the local API with `composer dev` (or `sh scripts/serve.sh`). The launcher
uses PHP 8.2–8.5, falling back to Homebrew PHP 8.3 when the default PHP is
incompatible. Set `PHP_BIN=/path/to/php` to choose an executable explicitly.
Direct `php artisan serve` launches also use this selector on unsupported PHP.
Stop any existing API server before restarting so port 8017 uses the new runtime.
PHP 8.6 causes session-handler errors and HTML warning output instead of valid
sign-in JSON with the current locked dependencies.
