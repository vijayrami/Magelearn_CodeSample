<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Model\Codesample;

use Magelearn\CodeSample\Model\ResourceModel\Codesample\CollectionFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class DataProvider extends AbstractDataProvider
{
    private ?array $loadedData = null;

    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        $this->loadedData = [];

        foreach ($this->collection->getItems() as $model) {
            $data = $model->getData();
            $productIds = (string) ($data['product_ids'] ?? '');

            $data['product_ids'] = $productIds !== ''
                ? explode(',', $productIds)
                : [];

            $this->loadedData[$model->getId()] = $data;
        }

        $persistedData = $this->dataPersistor->get('magelearn_codesample');

        if (!empty($persistedData)) {
            $model = $this->collection->getNewEmptyItem();
            $model->setData($persistedData);

            $this->loadedData[$model->getId() ?: 0] = $model->getData();

            $this->dataPersistor->clear('magelearn_codesample');
        }

        return $this->loadedData;
    }
}
