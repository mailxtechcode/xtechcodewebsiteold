<?php
/**
 * Google reCAPTCHA v3 server-side verification
 */

function verifyRecaptchaV3($token) {

    $secretKey = '6Lf6qDUsAAAAAGVqfHtI-kbLS9uxPliWd7D7CORy';

    if (empty($token)) {
        return false;
    }

    $response = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify",
        false,
        stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'secret'   => $secretKey,
                    'response' => $token
                ])
            ]
        ])
    );

    if (!$response) {
        return false;
    }

    $result = json_decode($response, true);

    // v3 validation rules
    if (
        isset($result['success']) && $result['success'] === true &&
        isset($result['score']) && $result['score'] >= 0.5 &&
        isset($result['action']) && $result['action'] === 'contact'
    ) {
        return true;
    }

    return false;
}
