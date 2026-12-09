<?php
/**
 * Copyright © Avenyra. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Avenyra\EmailLogger\Plugin;

use Avenyra\EmailLogger\Helper\Config;
use Avenyra\EmailLogger\Model\ResourceModel\EmailLog as EmailLogResource;
use Magento\Framework\Mail\EmailMessageInterface;
use Magento\Framework\Mail\TransportInterface;
use Psr\Log\LoggerInterface;

class TransportPlugin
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
     * Intercept outgoing emails, log to database, and optionally skip actual sending
     *
     * @param TransportInterface $subject
     * @param \Closure $proceed
     * @return void
     * @throws \Throwable
     */
    public function aroundSendMessage(TransportInterface $subject, \Closure $proceed): void
    {
        if (!$this->config->isEnabled()) {
            $proceed();
            return;
        }

        $data = $this->extractMessageData($subject);

        if ($this->config->isSendingDisabled()) {
            $data['status'] = 'intercepted';
            $this->saveLog($data);
            return;
        }

        try {
            $proceed();
            $data['status'] = 'sent';
            $this->saveLog($data);
        } catch (\Throwable $e) {
            $data['status'] = 'failed';
            $data['error_message'] = $e->getMessage();
            $this->saveLog($data);
            throw $e;
        }
    }

    /**
     * @param TransportInterface $subject
     * @return array
     */
    private function extractMessageData(TransportInterface $subject): array
    {
        $message = $subject->getMessage();
        $data = [
            'from_email' => null,
            'to_email' => null,
            'cc_email' => null,
            'bcc_email' => null,
            'subject' => null,
            'headers' => '{}',
            'body_html' => null,
            'body_text' => null,
        ];

        try {
            if ($message instanceof EmailMessageInterface) {
                $data['from_email'] = $this->formatAddresses($message->getFrom());
                $data['to_email'] = $this->formatAddresses($message->getTo());
                $data['cc_email'] = $this->formatAddresses($message->getCc());
                $data['bcc_email'] = $this->formatAddresses($message->getBcc());
                $data['subject'] = $message->getSubject();
                $data['headers'] = json_encode($message->getHeaders(), JSON_PRETTY_PRINT) ?: '{}';

                $bodyText = $message->getBodyText();
                if (is_string($bodyText) && $bodyText !== '') {
                    $bodyText = $this->decodeBody($bodyText);
                    if (stripos($bodyText, '<html') !== false || stripos($bodyText, '<body') !== false || stripos($bodyText, '<table') !== false) {
                        $data['body_html'] = $bodyText;
                    } else {
                        $data['body_text'] = $bodyText;
                    }
                }

                $body = $message->getBody();
                if (is_object($body) && method_exists($body, 'getParts')) {
                    foreach ($body->getParts() as $part) {
                        $type = method_exists($part, 'getType') ? (string)$part->getType() : '';
                        $content = method_exists($part, 'getRawContent')
                            ? (string)$part->getRawContent()
                            : (method_exists($part, 'getContent') ? (string)$part->getContent() : '');
                        $content = $this->decodeBody($content);
                        if (str_contains($type, 'text/html')) {
                            $data['body_html'] = $content;
                        } elseif (str_contains($type, 'text/plain')) {
                            $data['body_text'] = $content;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            $this->logger->error('Avenyra_EmailLogger: Failed to extract email data: ' . $e->getMessage());
        }

        return $data;
    }

    /**
     * Decode quoted-printable email content if encoded
     *
     * @param string $content
     * @return string
     */
    private function decodeBody(string $content): string
    {
        if (str_contains($content, '=3D') || str_contains($content, "=\r\n") || str_contains($content, "=\n")) {
            return quoted_printable_decode($content);
        }
        return $content;
    }

    /**
     * @param array|null $addresses
     * @return string|null
     */
    private function formatAddresses(?array $addresses): ?string
    {
        if (empty($addresses)) {
            return null;
        }

        $formatted = [];
        foreach ($addresses as $address) {
            if (is_object($address) && method_exists($address, 'getEmail')) {
                $email = $address->getEmail();
                $name = method_exists($address, 'getName') ? $address->getName() : '';
                $formatted[] = $name ? sprintf('%s <%s>', $name, $email) : $email;
            } elseif (is_string($address)) {
                $formatted[] = $address;
            }
        }

        return !empty($formatted) ? implode(', ', $formatted) : null;
    }

    /**
     * @param array $data
     * @return void
     */
    private function saveLog(array $data): void
    {
        try {
            $this->emailLogResource->insertLog($data);
        } catch (\Throwable $e) {
            $this->logger->error('Avenyra_EmailLogger: Failed to save email log: ' . $e->getMessage());
        }
    }
}
