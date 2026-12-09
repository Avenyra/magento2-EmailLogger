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
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class View extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Avenyra_EmailLogger::logs';

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param EmailLogFactory $emailLogFactory
     * @param EmailLogResource $emailLogResource
     * @param Registry $registry
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly EmailLogFactory $emailLogFactory,
        private readonly EmailLogResource $emailLogResource,
        private readonly Registry $registry
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    public function execute(): ResultInterface
    {
        $id = (int)$this->getRequest()->getParam('id');
        $model = $this->emailLogFactory->create();
        $this->emailLogResource->load($model, $id);

        if (!$model->getId()) {
            $this->messageManager->addErrorMessage(__('This email log no longer exists.'));
            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        $this->registry->register('av_email_log', $model);

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Avenyra_EmailLogger::logs');
        $resultPage->getConfig()->getTitle()->prepend(__('Email Log Id : %1', $model->getId()));

        return $resultPage;
    }
}
