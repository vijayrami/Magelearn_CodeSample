<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Model\ResourceModel\Codesample;

use Magelearn\CodeSample\Model\Codesample as CodesampleModel;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'entity_id';

    protected function _construct(): void
    {
        $this->_init(CodesampleModel::class, CodesampleResource::class);

        $this->_map['fields']['entity_id'] = 'main_table.entity_id';
    }
}