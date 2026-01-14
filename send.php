<?php

use Infobip\Configuration;
use Infobip\Api\SmsApi;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;
use Infobip\Model\SmsAdvancedTextualRequest;

$number = $_POST["number"];
$message = $_POST["message"];

if ($_POST["provider"] === "infobi ") {

$base_url = "https://your-base-url.infobip.com";
$api_key = "your-api-key";

$configuration = new Configuration($base_url, $api_key);

$api = new SmsApi($configuration);

$destination = new SmsDestination(to: $number);

$message = new SmsTextualMessage(
    destinations: [$destination],
    text: $message,
    from: "Hamilton Migwambo"
);

$request = new SmsAdvancedTextualRequest(
    messages: [$message]
);

$response = $api->sendSmsMessage($request);

}

echo "Message sent!";
?>