<?php

declare(strict_types=1);

namespace Siel\Acumulus\Tests\Magento;

use Magento\TestFramework\Helper\Bootstrap;
use Siel\Acumulus\Tests\AcumulusTestUtils as BaseAcumulusTestUtils;

use Siel\AcumulusMa2\Helper\Data;

use function dirname;

/**
 * AcumulusTestUtils contains Magento specific test functionalities.
 */
trait AcumulusTestUtils
{
    use BaseAcumulusTestUtils {
        copyLatestTestSources as protected parentCopyLatestTestSources;
    }

    protected static string $shopNamespace = 'Magento\TestWebShop';
    protected static string $language = 'nl';

    protected static function getTestsPath(): string
    {
        return dirname(__FILE__, 2);
    }

    protected static function getHelper(): ?Data
    {
        return Bootstrap::getObjectManager()?->get(Data::class);
    }

    public function copyLatestTestSources(): void
    {
        $this->parentCopyLatestTestSources();
    }

    /** Overrides of the {@see \Siel\Acumulus\Tests\Utils\Mail} trait. */
    /**
     * Returns the file path with the server path replaced by the path as it is
     * linked/mounted in this test setup.
     */
    protected static function getEmlFileLink(string $emlFile): string
    {
        return str_replace(
            ['C:\ProgramData\Changemaker Studios\Papercut SMTP\Incoming\\', 'C:\Users\erwin\AppData\Roaming\Changemaker Studios\Papercut SMTP\\'],
            ['/home/erwin/Papercut-SMTP-ProgramData/', '/home/erwin/Papercut-SMTP-AppData/'],
            $emlFile
        );
    }

    protected static function getPapercutFolderUI(): string
    {
        return '/home/erwin/Papercut-SMTP-AppData';
    }

    protected static function getPapercutFolderService(): string
    {
        return '/home/erwin/Papercut-SMTP-ProgramData';
    }
}
