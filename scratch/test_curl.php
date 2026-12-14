<?php
$ch = curl_init('https://api.tabby.ai/api/v2/checkout');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    echo 'Success: Connection established.';
}
curl_close($ch);
