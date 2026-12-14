<?php
/**
 * Copyright © All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magelearn\CodeSample\Model\Data;

use Magelearn\CodeSample\Api\Data\CodesampleExtensionInterface;
use Magelearn\CodeSample\Api\Data\CodesampleInterface;
use Magento\Framework\Api\AbstractExtensibleObject;

/**
 * Codesample data object.
 */
class Codesample extends AbstractExtensibleObject implements CodesampleInterface
{
    /**
     * Get entity ID.
     */
    public function getEntityId(): ?int
    {
        $entityId = $this->_get(self::ENTITY_ID);

        return $entityId !== null ? (int) $entityId : null;
    }

    /**
     * Set entity ID.
     */
    public function setEntityId(int $entityId): CodesampleInterface
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * Get extension attributes.
     */
    public function getExtensionAttributes(): ?CodesampleExtensionInterface
    {
        return $this->_getExtensionAttributes();
    }

    /**
     * Set extension attributes.
     */
    public function setExtensionAttributes(
        CodesampleExtensionInterface $extensionAttributes
    ): CodesampleInterface {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get product IDs.
     */
    public function getProductIds(): ?string
    {
        $productIds = $this->_get(self::PRODUCT_IDS);

        return $productIds !== null ? (string) $productIds : null;
    }

    /**
     * Set product IDs.
     */
    public function setProductIds(?string $productIds): CodesampleInterface
    {
        return $this->setData(self::PRODUCT_IDS, $productIds);
    }

    /**
     * Get additional text.
     */
    public function getAdditionalText(): ?string
    {
        $additionalText = $this->_get(self::ADDITIONAL_TEXT);

        return $additionalText !== null ? (string) $additionalText : null;
    }

    /**
     * Set additional text.
     */
    public function setAdditionalText(?string $additionalText): CodesampleInterface
    {
        return $this->setData(self::ADDITIONAL_TEXT, $additionalText);
    }
}
