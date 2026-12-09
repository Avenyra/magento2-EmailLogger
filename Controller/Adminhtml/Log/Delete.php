<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Controller\Adminhtml\Log;

use Avenyra\EmailLogger\Model\EmailLogFactory;
use Avenyra\EmailLogger\Model\ResourceModel\EmailLog as EmailLogResource;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Action\HttpGetActionInterface;

class Delete extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Avenyra_EmailLogger::logs';

    /**
     * @param Context $context
     * @param EmailLogFactory $emailLogFactory
     * @param EmailLogResource $emailLogResource
     */
    public function __construct(
        Context $context,
        private readonly EmailLogFactory $emailLogFactory,
        private readonly EmailLogResource $emailLogResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    public function execute(): Redirect
    {
        $id = (int)$this->getRequest()->getParam('id');
        if ($id > 0) {
            try {
                $model = $this->emailLogFactory->create();
                $this->emailLogResource->load($model, $id);
                if ($model->getId()) {
                    $this->emailLogResource->delete($model);
                    $this->messageManager->addSuccessMessage(__('Email log has been deleted.'));
                } else {
                    $this->messageManager->addErrorMessage(__('Email log not found.'));
                }
            } catch (\Throwable $e) {
                $this->messageManager->addErrorMessage(__('Unable to delete email log: %1', $e->getMessage()));
            }
        }

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/index');
    }
}
