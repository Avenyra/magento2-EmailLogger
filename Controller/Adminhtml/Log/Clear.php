<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Controller\Adminhtml\Log;

use Avenyra\EmailLogger\Model\ResourceModel\EmailLog as EmailLogResource;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Action\HttpGetActionInterface;

class Clear extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Avenyra_EmailLogger::logs';

    /**
     * @param Context $context
     * @param EmailLogResource $emailLogResource
     */
    public function __construct(
        Context $context,
        private readonly EmailLogResource $emailLogResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    public function execute(): Redirect
    {
        try {
            $this->emailLogResource->truncateLogs();
            $this->messageManager->addSuccessMessage(__('All email logs have been cleared.'));
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Unable to clear email logs: %1', $e->getMessage()));
        }

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/index');
    }
}
