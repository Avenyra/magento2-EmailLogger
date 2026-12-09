<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Block\Adminhtml\Log;

use Avenyra\EmailLogger\Model\EmailLog;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Registry;

class View extends Template
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly Registry $registry,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return EmailLog|null
     */
    public function getEmailLog(): ?EmailLog
    {
        $log = $this->registry->registry('av_email_log');
        return $log instanceof EmailLog ? $log : null;
    }

    /**
     * @return string
     */
    public function getBackUrl(): string
    {
        return $this->getUrl('*/*/index');
    }

    /**
     * @return string
     */
    public function getDeleteUrl(): string
    {
        $log = $this->getEmailLog();
        return $this->getUrl('*/*/delete', ['id' => $log?->getId()]);
    }
}
