<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magelearn\CodeSample\Model\CodesampleFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;

class Delete extends BaseController implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Magelearn_CodeSample::Codesample_delete';

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly CodesampleFactory $codesampleFactory,
        private readonly CodesampleResource $codesampleResource
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $resultRedirect = $this->resultRedirectFactory->create();

        if (!$this->getRequest()->isPost()) {
            $this->messageManager->addErrorMessage(
                __('Invalid request. Please try again.')
            );

            return $resultRedirect->setPath('*/*/');
        }

        $id = (int) $this->getRequest()->getParam('entity_id');

        if (!$id) {
            $this->messageManager->addErrorMessage(
                __("We can't find a Codesample to delete.")
            );

            return $resultRedirect->setPath('*/*/');
        }

        $model = $this->codesampleFactory->create();

        try {
            $this->codesampleResource->load($model, $id);

            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(
                    __('This Codesample no longer exists.')
                );

                return $resultRedirect->setPath('*/*/');
            }

            $this->codesampleResource->delete($model);

            $this->messageManager->addSuccessMessage(
                __('You deleted the Codesample.')
            );

            return $resultRedirect->setPath('*/*/');
        } catch (\Exception $exception) {
            $this->messageManager->addExceptionMessage(
                $exception,
                __('Something went wrong while deleting the Codesample.')
            );

            return $resultRedirect->setPath(
                '*/*/edit',
                ['entity_id' => $id]
            );
        }
    }
}
