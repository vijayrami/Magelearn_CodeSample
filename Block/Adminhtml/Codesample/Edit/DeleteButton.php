<?php
declare(strict_types=1);

namespace Magelearn\CodeSample\Block\Adminhtml\Codesample\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    public function getButtonData(): array
    {
        if (!$this->getModelId()) {
            return [];
        }

        return [
            'label' => __('Delete Codesample'),
            'class' => 'delete',
            'on_click' => $this->getDeleteAction(),
            'sort_order' => 20,
        ];
    }

    private function getDeleteAction(): string
    {
        return sprintf(
            "if (confirm(%s)) { require(['jquery'], function ($) {
                var form = $('<form/>', {
                    method: 'POST',
                    action: %s
                });

                form.append($('<input/>', {
                    type: 'hidden',
                    name: 'form_key',
                    value: window.FORM_KEY
                }));

                form.append($('<input/>', {
                    type: 'hidden',
                    name: 'entity_id',
                    value: %d
                }));

                $('body').append(form);
                form.trigger('submit');
            }); }",
            json_encode((string) __('Are you sure you want to delete this Codesample?')),
            json_encode($this->getDeleteUrl()),
            $this->getModelId()
        );
    }

    public function getDeleteUrl(): string
    {
        return $this->getUrl('*/*/delete');
    }
}
