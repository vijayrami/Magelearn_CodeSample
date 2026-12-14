<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Controller\Adminhtml\Codesample;

use Magelearn\CodeSample\Controller\Adminhtml\Codesample as BaseController;
use Magelearn\CodeSample\Model\CodesampleFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as CodesampleResource;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Registry;

class InlineEdit extends BaseController
{
    public const ADMIN_RESOURCE = 'Magelearn_CodeSample::Codesample_update';

    private const EDITABLE_FIELDS = [
        'additional_text' => true,
    ];

    public function __construct(
        Context $context,
        Registry $coreRegistry,
        private readonly CodesampleFactory $codesampleFactory,
        private readonly CodesampleResource $codesampleResource,
        private readonly JsonFactory $jsonFactory
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute(): ResultInterface
    {
        $resultJson = $this->jsonFactory->create();

        $messages = [];
        $error = false;

        $postItems = $this->getRequest()->getParam('items', []);

        if (!$this->getRequest()->isAjax() || !is_array($postItems) || !$postItems) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error' => true,
            ]);
        }

        foreach ($postItems as $modelId => $itemData) {
            if (!is_array($itemData)) {
                $messages[] = __('Invalid data for Codesample ID %1.', $modelId);
                $error = true;
                continue;
            }

            $model = $this->codesampleFactory->create();

            try {
                $this->codesampleResource->load($model, (int) $modelId);

                if (!$model->getId()) {
                    throw new \Magento\Framework\Exception\NoSuchEntityException(
                        __('Codesample with ID %1 does not exist.', $modelId)
                    );
                }

                $editableData = array_intersect_key(
                    $itemData,
                    self::EDITABLE_FIELDS
                );

                if (!$editableData) {
                    continue;
                }

                $model->addData($editableData);

                $this->codesampleResource->save($model);
            } catch (\Exception $exception) {
                $messages[] = __(
                    'Codesample ID %1: %2',
                    $modelId,
                    $exception->getMessage()
                );

                $error = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error,
        ]);
    }
}