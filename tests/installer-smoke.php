<?php

$sourceRoot = dirname(__DIR__);
$testRoot = sys_get_temp_dir().'/keenly-app-installer-'.uniqid('', true);

function fail($message)
{
    fwrite(STDERR, $message.PHP_EOL);
    exit(1);
}

function copyDirectory($source, $destination)
{
    if (!is_dir($destination) && !mkdir($destination, 0755, true) && !is_dir($destination)) {
        fail('Unable to create test directory: '.$destination);
    }

    foreach (scandir($source) as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }

        $from = $source.'/'.$entry;
        $to = $destination.'/'.$entry;

        if (is_dir($from)) {
            copyDirectory($from, $to);
        } elseif (!copy($from, $to)) {
            fail('Unable to copy test fixture: '.$from);
        }
    }
}

function removeDirectory($path)
{
    if (!is_dir($path)) {
        return;
    }

    foreach (scandir($path) as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }

        $target = $path.'/'.$entry;
        is_dir($target) ? removeDirectory($target) : unlink($target);
    }

    rmdir($path);
}

try {
    mkdir($testRoot.'/models', 0755, true);
    mkdir($testRoot.'/vendor/keenlysoft/keenly/config', 0755, true);
    copy($sourceRoot.'/models/keenly.php', $testRoot.'/models/keenly.php');

    foreach (array('config', 'database', 'routes', 'session') as $template) {
        file_put_contents(
            $testRoot.'/vendor/keenlysoft/keenly/config/'.$template.'.tpl',
            '<?php return array();'
        );
    }

    require $testRoot.'/models/keenly.php';
    \models\keenly::run();

    $expectedFiles = array(
        'keenly',
        'keenly.install',
        'web/index.php',
        'config/config.php',
        'config/database.php',
        'config/routes.php',
        'config/session.php',
    );

    foreach ($expectedFiles as $file) {
        if (!is_file($testRoot.'/'.$file)) {
            fail('Installer did not generate expected file: '.$file);
        }
    }

    if (is_file($testRoot.'/models/keenly.php')) {
        fail('Installer hook should remove itself after project creation.');
    }

    $frontController = file_get_contents($testRoot.'/web/index.php');
    if (strpos($frontController, "require __DIR__ . '/../vendor/autoload.php';") === false) {
        fail('Generated front controller does not use a stable autoload path.');
    }
    if (strpos($frontController, 'index;') === false) {
        fail('Generated front controller does not dispatch the default route.');
    }

    echo "Installer smoke test passed.\n";
} finally {
    removeDirectory($testRoot);
}
