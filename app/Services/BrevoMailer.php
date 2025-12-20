<?php

namespace App\Services;

use Brevo\Client\Api\TransactionalEmailsApi;
use Brevo\Client\Configuration;
use Brevo\Client\Model\SendSmtpEmail;
use GuzzleHttp\Client;

class BrevoMailer
{
    protected $apiInstance;

    public function __construct()
    {
        $config = Configuration::getDefaultConfiguration()
            ->setApiKey('api-key', config('services.brevo.key'));

        // Configure Guzzle client with SSL certificate verification disabled for local development
        $guzzleConfig = [
            'verify' => false, // Disable SSL verification for local development
            'timeout' => 30,
        ];
        
        // If cacert.pem exists, use it
        $certPath = base_path('certs/cacert.pem');
        if (file_exists($certPath)) {
            $guzzleConfig['verify'] = $certPath;
        }

        $this->apiInstance = new TransactionalEmailsApi(new Client($guzzleConfig), $config);
    }

    public function send($to, $subject, $htmlContent)
    {
        $email = new SendSmtpEmail([
            'sender' => [
                'email' => config('mail.from.address'),
                'name' => config('mail.from.name'),
            ],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $htmlContent,
        ]);

        try {
            $result = $this->apiInstance->sendTransacEmail($email);
            \Log::info('Brevo email sent successfully', ['to' => $to, 'messageId' => $result->getMessageId()]);
            return $result;
        } catch (\Exception $e) {
            \Log::error('Brevo send failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
