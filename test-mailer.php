<?php
require 'vendor/autoload.php';

use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

$transport = Transport::fromDsn('smtp://d6fb50cfd290f2:4313b475f4cdf1@sandbox.smtp.mailtrap.io:2525');
$mailer = new Mailer($transport);

$email = (new Email())
    ->from('no-reply@example.com')
    ->to('test@example.com')
    ->subject('Test Email')
    ->text('Sending emails with Symfony Mailer is fun and easy!');

$mailer->send($email);
echo "Email sent!";
