<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Model\ResourceModel\EmailLog;

use Avenyra\EmailLogger\Model\EmailLog;
use Avenyra\EmailLogger\Model\ResourceModel\EmailLog as EmailLogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'entity_id';

    /**
     * @inheritdoc
     */
    protected function _construct(): void
    {
        $this->_init(EmailLog::class, EmailLogResource::class);
    }
}
