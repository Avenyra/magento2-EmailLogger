<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Cron;

use Avenyra\EmailLogger\Helper\Config;
use Avenyra\EmailLogger\Model\ResourceModel\EmailLog as EmailLogResource;
use Psr\Log\LoggerInterface;

class CleanLogs
{
    /**
     * @param Config $config
     * @param EmailLogResource $emailLogResource
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly Config $config,
        private readonly EmailLogResource $emailLogResource,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Clean expired email logs in batches
     *
     * @return void
     */
    public function execute(): void
    {
        $days = $this->config->getLogRetentionDays();
        if ($days <= 0) {
            return;
        }

        try {
            $deleted = $this->emailLogResource->deleteOlderThanBatch($days);
            if ($deleted > 0) {
                $this->logger->info(sprintf('Avenyra_EmailLogger: Cleaned %d expired email log records.', $deleted));
            }
        } catch (\Throwable $e) {
            $this->logger->error('Avenyra_EmailLogger: Failed to clean email logs: ' . $e->getMessage());
        }
    }
}
