<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Index extends BaseController
{
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $resultPage = $this->resultPageFactory->create();

        $this->initPage($resultPage);

        $resultPage->getConfig()->getTitle()->prepend(
            __('Codesamples')
        );

        return $resultPage;
    }
}