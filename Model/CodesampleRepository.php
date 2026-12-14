<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magelearn\CodeSample\Model;

use Magelearn\CodeSample\Api\CodesampleRepositoryInterface;
use Magelearn\CodeSample\Api\Data\CodesampleSearchResultsInterfaceFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as ResourceCodesample;
use Magelearn\CodeSample\Model\ResourceModel\Codesample\CollectionFactory as CodesampleCollectionFactory;
use Magento\Framework\Api\ExtensibleDataObjectConverter;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class CodesampleRepository implements CodesampleRepositoryInterface
{
    public function __construct(
        private readonly ResourceCodesample $resource,
        private readonly CodesampleFactory $codesampleFactory,
        private readonly CodesampleCollectionFactory $codesampleCollectionFactory,
        private readonly CodesampleSearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor,
        private readonly JoinProcessorInterface $extensionAttributesJoinProcessor,
        private readonly ExtensibleDataObjectConverter $extensibleDataObjectConverter
    ) {
    }

    /**
     * {@inheritdoc}
     */
    public function save(
        \Magelearn\CodeSample\Api\Data\CodesampleInterface $codesample
    ) {
        $codesampleData = $this->extensibleDataObjectConverter->toNestedArray(
            $codesample,
            [],
            \Magelearn\CodeSample\Api\Data\CodesampleInterface::class
        );
        
        $codesampleModel = $this->codesampleFactory->create()->setData($codesampleData);
        
        try {
            $this->resource->save($codesampleModel);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the codesample.'),
                $exception
            );
        }
        return $codesampleModel->getDataModel();
    }

    /**
     * {@inheritdoc}
     */
    public function get($codesampleId)
    {
        $codesample = $this->codesampleFactory->create();
        $this->resource->load($codesample, $codesampleId);
        if (!$codesample->getId()) {
            throw new NoSuchEntityException(__('Codesample with id "%1" does not exist.', $codesampleId));
        }
        return $codesample->getDataModel();
    }

    /**
     * {@inheritdoc}
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->codesampleCollectionFactory->create();
        
        $this->extensionAttributesJoinProcessor->process(
            $collection,
            \Magelearn\CodeSample\Api\Data\CodesampleInterface::class
        );
        
        $this->collectionProcessor->process($criteria, $collection);
        
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        
        $items = [];
        foreach ($collection as $model) {
            $items[] = $model->getDataModel();
        }
        
        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * {@inheritdoc}
     */
    public function delete(
        \Magelearn\CodeSample\Api\Data\CodesampleInterface $codesample
    ) {
        try {
            $codesampleModel = $this->codesampleFactory->create();
            $this->resource->load($codesampleModel, $codesample->getEntityId());
            $this->resource->delete($codesampleModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the Codesample: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function deleteById($entityId)
    {
        return $this->delete($this->get($entityId));
    }
}

