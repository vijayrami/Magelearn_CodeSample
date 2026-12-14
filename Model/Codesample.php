<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magelearn\CodeSample\Model;

use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magelearn\CodeSample\Api\Data\CodesampleInterface;
use Magelearn\CodeSample\Api\Data\CodesampleInterfaceFactory;
use Magelearn\CodeSample\Model\ResourceModel\Codesample as ResourceCodesample;
use Magelearn\CodeSample\Model\ResourceModel\Codesample\Collection as CodesampleCollection;
use Magento\Framework\Api\DataObjectHelper;

class Codesample extends \Magento\Framework\Model\AbstractModel
{

    protected $_eventPrefix = 'magelearn_codesample';

    public function __construct(
        Context $context,
        Registry $registry,
        private readonly CodesampleInterfaceFactory $codesampleDataFactory,
        private readonly DataObjectHelper $dataObjectHelper,
        ResourceCodesample $resource,
        CodesampleCollection $resourceCollection,
        array $data = []
    ) {
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
    }

    /**
     * Retrieve codesample model with codesample data
     * @return CodesampleInterface
     */
    public function getDataModel(): CodesampleInterface
    {
        $codesampleData = $this->getData();
        
        $codesampleDataObject = $this->codesampleDataFactory->create();
        $this->dataObjectHelper->populateWithArray(
            $codesampleDataObject,
            $codesampleData,
            CodesampleInterface::class
        );
        
        return $codesampleDataObject;
    }
}

