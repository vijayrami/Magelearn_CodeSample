<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magelearn\CodeSample\Model\ResourceModel\Codesample\CollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Registry;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends BaseController implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Magelearn_CodeSample::Codesample_delete';

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory,
        private readonly CodesampleResource $codesampleResource
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $collection = $this->filter->getCollection(
            $this->collectionFactory->create()
        );

        $deletedCount = 0;

        foreach ($collection as $model) {
            $this->codesampleResource->delete($model);
            $deletedCount++;
        }

        $this->messageManager->addSuccessMessage(
            __(
                'A total of %1 record(s) have been deleted.',
                $deletedCount
            )
        );

        return $this->resultFactory->create(
            ResultFactory::TYPE_REDIRECT
        )->setPath('*/*/');
    }
}
