<?php
/**
 * Secure Contact Form Handler
 * XTech Code Technologies
 */

header('Content-Type: application/json');

require '../config/db.php';
require '../config/mail.php';
require '../config/recaptcha.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// --------------------
// reCAPTCHA validation
// --------------------
$recaptchaToken = $_POST['recaptcha_token'] ?? '';

if (!verifyRecaptchaV3($recaptchaToken)) {
    echo json_encode([
        'success' => false,
        'message' => 'Spam detected. Please try again.'
    ]);
    exit;
}

// --------------------
// Input validation
// --------------------
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    echo json_encode([
        'success' => false,
        'message' => 'All fields are required.'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email address.'
    ]);
    exit;
}

// Limit message length (max 250 chars)
if (mb_strlen($message) > 250) {
    echo json_encode([
        'success' => false,
        'message' => 'Message must be 250 characters or less.'
    ]);
    exit;
}

// Sanitize
$name    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// --------------------
// Save to Database
// --------------------
try {
    $stmt = $pdo->prepare(
        "INSERT INTO contact_leads (name, email, message, ip_address)
         VALUES (:name, :email, :message, :ip)"
    );

    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':message' => $message,
        ':ip'      => $_SERVER['REMOTE_ADDR']
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Unable to save your message. Please try again later.'
    ]);
    exit;
}

// --------------------
// Send Email (PHPMailer)
// --------------------
try {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'mail.asianetindia.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@xtechcode.com';
    $mail->Password   = 'iNF@DAt9078$$#we';
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('info@xtechcode.com', 'XTech Code Website');
    $mail->addAddress('info@xtechcode.com');

    $mail->isHTML(true);
    $mail->Subject = 'New Contact Form Submission';
    $mail->Body    = "
        <b>Name:</b> {$name}<br>
        <b>Email:</b> {$email}<br><br>
        <b>Message:</b><br>{$message}
    ";

    $mail->send();

} catch (Exception $e) {
    // Mail failure does NOT block success
}

// --------------------
// Final Response
// --------------------
echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your message has been sent successfully.'
]);
?>