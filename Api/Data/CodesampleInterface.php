<?php
/**
 * Copyright © All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magelearn\CodeSample\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Codesample data interface.
 */
interface CodesampleInterface extends ExtensibleDataInterface
{
    public const ENTITY_ID = 'entity_id';
    public const PRODUCT_IDS = 'product_ids';
    public const ADDITIONAL_TEXT = 'additional_text';

    /**
     * Get entity ID.
     *
     * @return int|null
     */
    public function getEntityId(): ?int;

    /**
     * Set entity ID.
     *
     * @param int $entityId
     * @return \Magelearn\CodeSample\Api\Data\CodesampleInterface
     */
    public function setEntityId(int $entityId): CodesampleInterface;

    /**
     * Get extension attributes.
     *
     * @return \Magelearn\CodeSample\Api\Data\CodesampleExtensionInterface|null
     */
    public function getExtensionAttributes(): ?CodesampleExtensionInterface;

    /**
     * Set extension attributes.
     *
     * @param \Magelearn\CodeSample\Api\Data\CodesampleExtensionInterface $extensionAttributes
     * @return \Magelearn\CodeSample\Api\Data\CodesampleInterface
     */
    public function setExtensionAttributes(
        CodesampleExtensionInterface $extensionAttributes
    ): CodesampleInterface;

    /**
     * Get product IDs.
     *
     * @return string|null
     */
    public function getProductIds(): ?string;

    /**
     * Set product IDs.
     *
     * @param string|null $productIds
     * @return \Magelearn\CodeSample\Api\Data\CodesampleInterface
     */
    public function setProductIds(?string $productIds): CodesampleInterface;

    /**
     * Get additional text.
     *
     * @return string|null
     */
    public function getAdditionalText(): ?string;

    /**
     * Set additional text.
     *
     * @param string|null $additionalText
     * @return \Magelearn\CodeSample\Api\Data\CodesampleInterface
     */
    public function setAdditionalText(?string $additionalText): CodesampleInterface;
}
