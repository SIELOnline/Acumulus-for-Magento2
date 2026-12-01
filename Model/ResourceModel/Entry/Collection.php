<?php

declare(strict_types=1);

namespace Siel\AcumulusMa2\Model\ResourceModel\Entry;

use Siel\AcumulusMa2\Model\Entry as EntryModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Siel\AcumulusMa2\Model\ResourceModel\Entry as EntryResourceModel;

/**
 * Acumulus Entries collection
 */
class Collection extends AbstractCollection
{
    /**
     * Defines model and resource model.
     *
     * @noinspection MagicMethodsValidityInspection _construct is the Magento way to
     *   have your own constructor.
     */
    protected function _construct(): void
    {
        $this->_init(EntryModel::class, EntryResourceModel::class);
    }
}
