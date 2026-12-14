<?php
/**
 * Copyright © All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Magelearn\CodeSample\Block;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Element\Template;
use Magelearn\CodeSample\Model\CodesampleFactory;

class Index extends Template
{
    protected $jsLayout = [];

    public function __construct(
        Template\Context $context,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly CodesampleFactory $dataFactory,
        private readonly Json $serializer,
        private readonly ProductCollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->jsLayout = isset($data['jsLayout']) && is_array($data['jsLayout'])
            ? $data['jsLayout']
            : [];
    }

    /**
     * Prepare the Knockout component configuration.
     */
    public function getJsLayout(): string
    {
        $componentData = $this->jsLayout['components']['challenge'] ?? [];

        $componentData['items'] = $this->getProductData();
        $componentData['notice'] = $this->scopeConfig->getValue(
            'codesample/general/notice_text'
        );

        $this->jsLayout['components']['challenge'] = $componentData;

        return $this->serializer->serialize($this->jsLayout);
    }

    /**
     * Prepare CodeSample records with their associated product SKUs.
     */
    private function getProductData(): array
    {
        $codesampleCollection = $this->dataFactory->create()->getCollection();

        $records = $codesampleCollection->getItems();

        if ($records === []) {
            return [];
        }

        $productIds = [];

        foreach ($records as $record) {
            $ids = $this->extractProductIds(
                (string) $record->getData('product_ids')
            );

            $productIds = array_merge($productIds, $ids);
        }

        $productIds = array_values(array_unique($productIds));

        $skuById = [];

        if ($productIds !== []) {
            $productCollection = $this->productCollectionFactory->create();
            $productCollection->addIdFilter($productIds);
            $productCollection->addAttributeToSelect('sku');

            foreach ($productCollection as $product) {
                $skuById[(int) $product->getId()] = (string) $product->getSku();
            }
        }

        $productData = [];

        foreach ($records as $record) {
            $recordProductIds = $this->extractProductIds(
                (string) $record->getData('product_ids')
            );

            $skus = [];

            foreach ($recordProductIds as $productId) {
                if (isset($skuById[$productId])) {
                    $skus[] = $skuById[$productId];
                }
            }

            $productData[] = [
                'entity_id' => (int) $record->getData('entity_id'),
                'product_ids' => implode(',', $skus),
                'additional_text' => (string) $record->getData('additional_text')
            ];
        }

        return $productData;
    }

    /**
     * Extract unique positive product IDs.
     */
    private function extractProductIds(string $productIds): array
    {
        return array_values(
            array_unique(
                array_filter(
                    array_map('intval', explode(',', $productIds)),
                    static fn (int $id): bool => $id > 0
                )
            )
        );
    }
}
