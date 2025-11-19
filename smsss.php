<?php
require 'C:\xampp\htdocs\twilio-php-main\twilio-php-main\src\Twilio\autoload.php';

// Your Account SID and Auth Token from console.twilio.com
$twilio_sid = getenv("TWILIO_SID");  // safer

$token = "86b31a0b90b39bef87c8c98209fd5227";
$client = new Twilio\Rest\Client($sid, $token);

// Use the Client to make requests to the Twilio REST API
$client->messages->create(
    // The number you'd like to send the message to
    '+919371493392',
    [
        // A Twilio phone number you purchased at https://console.twilio.com
        'from' => '+15169904787',
        // The body of the text message you'd like to send
        'body' => "Hey Jenny! Good luck on the bar exam!"
    ]
);
?>