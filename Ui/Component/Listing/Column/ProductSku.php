<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Ui\Component\Listing\Column;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class ProductSku extends Column
{
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly CollectionFactory $productCollectionFactory,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (empty($dataSource['data']['items'])) {
            return $dataSource;
        }

        $productIds = [];

        foreach ($dataSource['data']['items'] as $item) {
            $ids = array_filter(
                array_map('intval', explode(',', (string) ($item['product_ids'] ?? ''))),
                static fn (int $id): bool => $id > 0
            );

            $productIds = array_merge($productIds, $ids);
        }

        $productIds = array_values(array_unique($productIds));
        $skuById = [];

        if ($productIds !== []) {
            $collection = $this->productCollectionFactory->create();
            $collection->addIdFilter($productIds);
            $collection->addAttributeToSelect('sku');

            foreach ($collection as $product) {
                $skuById[(int) $product->getId()] = (string) $product->getSku();
            }
        }

        foreach ($dataSource['data']['items'] as &$item) {
            $ids = array_filter(
                array_map('intval', explode(',', (string) ($item['product_ids'] ?? ''))),
                static fn (int $id): bool => $id > 0
            );

            $skus = [];

            foreach ($ids as $id) {
                if (isset($skuById[$id])) {
                    $skus[] = $skuById[$id];
                }
            }

            $item['product_ids'] = implode(',', $skus);
        }

        unset($item);

        return $dataSource;
    }
}
