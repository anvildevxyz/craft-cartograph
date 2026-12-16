<?php

declare(strict_types=1);

/**
 * Pure-PHP unit test bootstrap. The plugin's CP / element / queue paths require
 * a full Craft application; the suites under `tests/unit/` deliberately stay
 * narrow so they can run without it.
 */

$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    fwrite(STDERR, "Run `composer install` inside plugins/cartograph/ before phpunit.\n");
    exit(1);
}

require $autoload;

// On Craft 6, the real classes live under CraftCms\Cms\...; craft\base\Field and
// friends only resolve once craftcms/yii2-adapter's class_alias() calls have run.
// Normal app boot (Laravel's service-provider discovery) does this automatically;
// a bare `require vendor/autoload.php` here does not, so field classes like
// MapPointField (which extend craft\base\Field) fail with "Class not found" —
// not a bug in the field itself, just this bootstrap skipping a step app boot
// would otherwise do. Guarded by class_exists() so this is a no-op on Craft 5,
// where the adapter isn't installed at all.
if (class_exists(\CraftCms\Yii2Adapter\ClassAliases::class)) {
    (new \CraftCms\Yii2Adapter\ClassAliases())->register();
}
