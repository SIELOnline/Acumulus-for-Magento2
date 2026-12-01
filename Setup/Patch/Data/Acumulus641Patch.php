<?php

declare(strict_types=1);

namespace Siel\AcumulusMa2\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Siel\Acumulus\Magento\Helpers\Registry;
use Siel\AcumulusMa2\Helper\Data;

/**
 * Class Acumulus641Patch ensures that the configVersion value gets an initial
 * value. After that, upgrading config values will be done automatically in the
 * Config class itself.
 *
 * @noinspection PhpUnused  Patches, like this one, get executed on
 *   installation, so also on installation the configVersion will be set.
 */
readonly class Acumulus641Patch implements DataPatchInterface
{
    public function __construct(private ModuleDataSetupInterface $moduleDataSetup)
    {
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }

    public function apply(): static
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        /** @var \Siel\AcumulusMa2\Helper\Data $helper */
        $helper = Registry::getInstance()->get(Data::class);
        $helper->getAcumulusContainer()->getConfigUpgrade()->upgrade('');

        $this->moduleDataSetup->getConnection()->endSetup();
        return $this;
    }
}
