<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;

class Status extends Column
{
    /**
     * @inheritdoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['status']) && $item['status'] !== '') {
                    $status = strtolower((string)$item['status']);
                    [$color, $bg] = match ($status) {
                        'sent' => ['#15803d', '#f0fdf4'],
                        'intercepted' => ['#1d4ed8', '#eff6ff'],
                        'failed' => ['#b91c1c', '#fef2f2'],
                        default => ['#374151', '#f3f4f6'],
                    };
                    $item[$this->getData('name')] = sprintf(
                        '<span style="display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600;text-transform:capitalize;color:%s;background:%s;">%s</span>',
                        $color,
                        $bg,
                        htmlspecialchars($status, ENT_QUOTES, 'UTF-8')
                    );
                }
            }
        }

        return $dataSource;
    }
}
