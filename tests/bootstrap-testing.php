<?php
/**
 * Purpose: provide testing tools with all missing constants and variables not reachable
 * These files exists on webserver and local development, but not in git
 * Currently in use by Psalm and PHPStan has these in its config
 * Phan is not using it
 */
// @phpcs:ignoreFile

//ini_set( 'PHP_INI_PERDIR', true); -> expected behaviour on webserver, but static tools can't read .user.ini...

// General constants.
require_once 'extra_statics_tools/constants.php';
require_once 'extra_statics_tools/functions.php';
// require_once 'extra_statics_tools/psalm-extra.php'; => never include it, not meant to be in bootstrap but started on its own
require_once 'extra_statics_tools/classes.php';

// Bootstrap
require_once 'src/vendor/autoload.php';
