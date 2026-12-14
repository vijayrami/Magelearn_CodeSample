<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magelearn\CodeSample\Model\CodesampleFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Edit extends BaseController
{
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly CodesampleFactory $codesampleFactory,
        private readonly CodesampleResource $codesampleResource,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $id = (int) $this->getRequest()->getParam('entity_id');

        $model = $this->codesampleFactory->create();

        if ($id) {
            $this->codesampleResource->load($model, $id);

            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(
                    __('This Codesample no longer exists.')
                );

                return $this->resultRedirectFactory
                    ->create()
                    ->setPath('*/*/');
            }
        }

        $this->coreRegistry->register('magelearn_codesample', $model);

        $resultPage = $this->resultPageFactory->create();

        $this->initPage($resultPage);

        $resultPage->getConfig()->getTitle()->prepend(
            $model->getId()
                ? __('Edit Codesample %1', $model->getId())
                : __('New Codesample')
        );

        return $resultPage;
    }
}