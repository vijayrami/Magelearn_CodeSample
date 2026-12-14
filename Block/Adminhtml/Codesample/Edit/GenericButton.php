<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Block\Adminhtml\Codesample\Edit;

use Magento\Backend\Block\Widget\Context;

abstract class GenericButton
{
    public function __construct(
        private readonly Context $context
    ) {
    }

    public function getModelId(): ?int
    {
        $id = $this->context->getRequest()->getParam('entity_id');

        return $id !== null ? (int) $id : null;
    }

    public function getUrl(
        string $route = '',
        array $params = []
    ): string {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }
}