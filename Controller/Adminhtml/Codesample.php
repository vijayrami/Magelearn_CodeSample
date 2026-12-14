<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\Registry;

abstract class Codesample extends Action
{
    private const MENU_ID = 'Magelearn::top_level';

    public function __construct(
        Context $context,
        protected readonly Registry $coreRegistry
    ) {
        parent::__construct($context);
    }

    protected function initPage(Page $resultPage): Page
    {
        return $resultPage->setActiveMenu(self::MENU_ID)
            ->addBreadcrumb(__('Magelearn'), __('Magelearn'))
            ->addBreadcrumb(__('Codesample'), __('Codesample'));
    }
}