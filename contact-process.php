<?php
/**
 * Contact form processor
 * CONTACT_METHOD in config.php:
 *   - 'mailto'  : redirects to mailto: (works everywhere; opens user's email client)
 *   - 'phpmail' : uses PHP mail() (requires hosting mail configuration)
 */
require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/contact.php');
    exit;
}

function clean_field($value) {
    $value = trim((string) $value);
    $value = strip_tags($value);
    return $value;
}

$fullName  = clean_field($_POST['fullName'] ?? '');
$phone     = clean_field($_POST['phone'] ?? '');
$email     = clean_field($_POST['email'] ?? '');
$eventType = clean_field($_POST['eventType'] ?? '');
$eventDate = clean_field($_POST['eventDate'] ?? '');
$guests    = clean_field($_POST['guests'] ?? '');
$message   = clean_field($_POST['message'] ?? '');

$errors = [];

if (strlen($fullName) < 2) {
    $errors[] = 'name';
}
if (!preg_match('/^[+0-9\s\-()]{8,15}$/', $phone)) {
    $errors[] = 'phone';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}
if ($eventType === '') {
    $errors[] = 'eventType';
}
if ($eventDate === '') {
    $errors[] = 'eventDate';
}
if (strlen($message) < 10) {
    $errors[] = 'message';
}
if ($guests !== '' && (!ctype_digit($guests) || (int) $guests < 1)) {
    $errors[] = 'guests';
}

if (!empty($errors)) {
    header('Location: ' . SITE_URL . '/contact.php?status=error');
    exit;
}

$subject = 'Catering Enquiry from ' . $fullName . ' – ' . $eventType;
$bodyLines = [
    'New catering enquiry from the Nitin Catering website',
    '',
    'Full Name: ' . $fullName,
    'Phone: ' . $phone,
    'Email: ' . $email,
    'Event Type: ' . $eventType,
    'Event Date: ' . $eventDate,
    'Number of Guests: ' . ($guests !== '' ? $guests : 'Not specified'),
    '',
    'Message:',
    $message,
    '',
    '---',
    'Sent via nitin catering website contact form',
];
$body = implode("\n", $bodyLines);

if (CONTACT_METHOD === 'phpmail') {
    $headers = [
        'From: ' . SITE_NAME . ' Website <noreply@' . parse_url(SITE_URL, PHP_URL_HOST) . '>',
        'Reply-To: ' . $fullName . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ];
    $sent = @mail(CONTACT_TO_EMAIL, $subject, $body, implode("\r\n", $headers));
    if ($sent) {
        header('Location: ' . SITE_URL . '/contact.php?status=sent');
    } else {
        header('Location: ' . SITE_URL . '/contact.php?status=error');
    }
    exit;
}

// Default: mailto fallback (works on XAMPP / static hosting without mail server)
$mailto = 'mailto:' . rawurlencode(CONTACT_TO_EMAIL)
    . '?subject=' . rawurlencode($subject)
    . '&body=' . rawurlencode($body);

header('Location: ' . $mailto);
// Also send user back with success note if mailto doesn't navigate away in some browsers
// Using meta refresh page for better UX
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Opening Email… | <?php echo htmlspecialchars(SITE_NAME); ?></title>
    <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($mailto); ?>">
    <style>
        body { font-family: Poppins, sans-serif; background: #F8F4EC; color: #171311; display: flex; align-items: center; justify-content: center; min-height: 100vh; text-align: center; padding: 2rem; }
        a { color: #581B27; }
    </style>
</head>
<body>
    <div>
        <p>Opening your email client…</p>
        <p>If nothing opens, <a href="<?php echo htmlspecialchars($mailto); ?>">click here to send your enquiry</a>
            or <a href="<?php echo htmlspecialchars(SITE_URL); ?>/contact.php?status=success">return to contact</a>.</p>
        <p><a href="<?php echo htmlspecialchars(SOCIAL_WHATSAPP); ?>">Prefer WhatsApp? Message us here.</a></p>
    </div>
    <script>window.location.href = <?php echo json_encode($mailto); ?>;</script>
</body>
</html>
