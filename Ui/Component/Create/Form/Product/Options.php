<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Ui\Component\Create\Form\Product;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class Options implements OptionSourceInterface
{
    private ?array $productsArray = null;

    public function __construct(
        private readonly ProductCollectionFactory $productCollectionFactory
    ) {
    }

    public function toOptionArray(): array
    {
        if ($this->productsArray !== null) {
            return $this->productsArray;
        }

        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addAttributeToSelect('sku');

        $this->productsArray = [];

        foreach ($productCollection as $product) {
            $this->productsArray[] = [
                'value' => (int) $product->getId(),
                'label' => (string) $product->getSku(),
            ];
        }

        return $this->productsArray;
    }
}
