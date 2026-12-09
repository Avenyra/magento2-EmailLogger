<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class EmailLog extends AbstractDb
{
    private const array ALLOWED_COLUMNS = [
        'status',
        'from_email',
        'to_email',
        'cc_email',
        'bcc_email',
        'subject',
        'headers',
        'body_html',
        'body_text',
        'error_message',
    ];

    /**
     * @inheritdoc
     */
    protected function _construct(): void
    {
        $this->_init('av_email_log', 'entity_id');
    }

    /**
     * Insert a single email log record directly
     *
     * @param array $data
     * @return void
     */
    public function insertLog(array $data): void
    {
        $row = array_intersect_key($data, array_flip(self::ALLOWED_COLUMNS));
        if (empty($row)) {
            return;
        }
        $this->getConnection()->insert($this->getMainTable(), $row);
    }

    /**
     * Delete logs older than given days in batches
     *
     * @param int $days
     * @param int $batchSize
     * @return int
     */
    public function deleteOlderThanBatch(int $days, int $batchSize = 1000): int
    {
        if ($days <= 0) {
            return 0;
        }

        $connection = $this->getConnection();
        $table = $this->getMainTable();
        $totalDeleted = 0;

        do {
            $sql = sprintf(
                'DELETE FROM %s WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY) LIMIT %d',
                $connection->quoteIdentifier($table),
                $days,
                $batchSize
            );
            $affected = $connection->query($sql)->rowCount();
            $totalDeleted += $affected;
        } while ($affected >= $batchSize);

        return $totalDeleted;
    }

    /**
     * Truncate all email log records
     *
     * @return void
     */
    public function truncateLogs(): void
    {
        $this->getConnection()->truncateTable($this->getMainTable());
    }
}
