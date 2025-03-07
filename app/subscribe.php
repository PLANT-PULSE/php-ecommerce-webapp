<?php
require 'vendor/autoload.php';

use SendinBlue\Client\Configuration;
use SendinBlue\Client\Api\TransactionalEmailsApi;
use GuzzleHttp\Client;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if ($email) {
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', 'YOUR-API-KEY'); // Replace with your Brevo API key
        $apiInstance = new TransactionalEmailsApi(new Client(), $config);

        $sendSmtpEmail = new \SendinBlue\Client\Model\SendSmtpEmail([
            'to' => [['email' => $email]],
            'sender' => ['email' => 'lemonadimat@gmail.com'], // Replace with your sender email
            'subject' => 'Welcome to Adi Store Newsletter',
            'textContent' => 'Thank you for subscribing to our newsletter!'
        ]);

        try {
            $response = $apiInstance->sendTransacEmail($sendSmtpEmail);
            echo 'Email sent successfully.';
            var_dump($response); // Debugging information
        } catch (Exception $e) {
            echo 'Exception when sending email: ', $e->getMessage(), PHP_EOL;
        }
    } else {
        echo 'Invalid email address.';
    }
}
?>