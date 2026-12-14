<?php
/**
 * Copyright © All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Magelearn\CodeSample\Block;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\View\Element\Template;
use Magelearn\CodeSample\Model\CodesampleFactory;

class Grid extends Template
{
    private const PAGER_NAME = 'magelearn.grid.record.pager';

    public function __construct(
        Template\Context $context,
        private readonly CodesampleFactory $gridFactory,
        private readonly ProductCollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $collection = $this->gridFactory->create()->getCollection();
        $this->setCollection($collection);

        $this->pageConfig->getTitle()->set(__('My Grid List'));
    }

    protected function _prepareLayout(): self
    {
        parent::_prepareLayout();

        $collection = $this->getCollection();

        if ($collection !== null) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                self::PAGER_NAME
            );

            $pager->setCollection($collection);
            $this->setChild('pager', $pager);
        }

        return $this;
    }

    public function getPagerHtml(): string
    {
        return $this->getChildHtml('pager');
    }

    /**
     * Return product SKUs for the supplied comma-separated product IDs.
     */
    public function getProductSkus(string $productIds): string
    {
        $ids = array_values(
            array_unique(
                array_filter(
                    array_map('intval', explode(',', $productIds)),
                    static fn (int $id): bool => $id > 0
                )
            )
        );

        if ($ids === []) {
            return '';
        }

        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addIdFilter($ids);
        $productCollection->addAttributeToSelect('sku');

        $skuById = [];

        foreach ($productCollection as $product) {
            $skuById[(int) $product->getId()] = (string) $product->getSku();
        }

        // Preserve the original product ID order.
        $skus = [];

        foreach ($ids as $id) {
            if (isset($skuById[$id])) {
                $skus[] = $skuById[$id];
            }
        }

        return implode(',', $skus);
    }
}
