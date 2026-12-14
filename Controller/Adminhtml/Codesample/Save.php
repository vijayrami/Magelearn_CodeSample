<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magelearn\CodeSample\Model\CodesampleFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;

class Save extends BaseController
{
    public const ADMIN_RESOURCE = 'Magelearn_CodeSample::Codesample_save';

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly CodesampleFactory $codesampleFactory,
        private readonly CodesampleResource $codesampleResource,
        private readonly DataPersistorInterface $dataPersistor
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if (!is_array($data) || !$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $id = $this->getRequest()->getParam('entity_id');

        $model = $this->codesampleFactory->create();

        try {
            if ($id) {
                $this->codesampleResource->load($model, (int) $id);

                if (!$model->getId()) {
                    $this->messageManager->addErrorMessage(
                        __('This Codesample no longer exists.')
                    );

                    return $resultRedirect->setPath('*/*/');
                }
            }

            if (isset($data['product_ids']) && is_array($data['product_ids'])) {
                $data['product_ids'] = implode(
                    ',',
                    array_filter($data['product_ids'])
                );
            }

            $model->setData($data);
            $this->codesampleResource->save($model);

            $this->dataPersistor->clear('magelearn_codesample');

            $this->messageManager->addSuccessMessage(
                __('You saved the Codesample.')
            );

            if ($this->getRequest()->getParam('back')) {
                return $resultRedirect->setPath(
                    '*/*/edit',
                    ['entity_id' => $model->getId()]
                );
            }

            return $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $exception) {
            $this->messageManager->addErrorMessage(
                $exception->getMessage()
            );
        } catch (\Exception $exception) {
            $this->messageManager->addExceptionMessage(
                $exception,
                __('Something went wrong while saving the Codesample.')
            );
        }

        $this->dataPersistor->set('magelearn_codesample', $data);

        return $resultRedirect->setPath(
            '*/*/edit',
            ['entity_id' => $id]
        );
    }
}