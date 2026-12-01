<?php
/**
 * Acumulus integration tests entry point.
 *
 * Copied and adapted from bin/magento. Main changes:
 * - This script is supposed to run in phpunit, so we do not do exception handling
 *   ourselves, we leave that to phpunit.
 * - This script is supposed to only initialise the Magento environment, not run anything
 */

declare(strict_types=1);

use Magento\Framework\App\ErrorHandler;
use Magento\Framework\Console\Cli;

if (!defined('MAGENTO_ROOT')) {
    define('MAGENTO_ROOT', '/var/www/html');// Assume running in a container.
}

$magentoRoot = MAGENTO_ROOT;
$acumulusTestDir = "$magentoRoot/vendor/siel/acumulus-ma2/tests";

// Edited: Do not check we are in a CLI.
// Edited: Try-catch statement removed.
require "$magentoRoot/app/bootstrap.php";

// Edited: Try-catch statement removed.
$handler = new ErrorHandler();
set_error_handler($handler->handler(...));
$application = new Cli('Magento CLI');
// Edited: Do NOT run the application, phpunit will now start running the tests.
