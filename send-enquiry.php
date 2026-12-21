<?php
/**
 * Contact form handler: emails the enquiry using PHP mail().
 * Returns JSON for fetch() requests; redirects back for plain form posts.
 */

// ---------------- Settings ----------------
$toEmail   = 'abhyudayacms@gmail.com';
// Sender address on YOUR website's domain. Create this mailbox in cPanel
// (Email Accounts) so it is a real address - that helps keep mail out of spam.
// Do not use a @gmail.com address here.
$fromEmail = 'enquiry@' . preg_replace('/^www\./i', '', strtok($_SERVER['HTTP_HOST'] ?? 'localhost', ':'));
$fromName  = 'Abhyudaya CMS Website';
// ------------------------------------------

date_default_timezone_set('Asia/Kolkata');
$wantsJson = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch');

function respond($ok, $message, $status = 200)
{
    global $wantsJson;
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message]);
    } else {
        header('Location: contact.php?sent=' . ($ok ? '1' : '0') . '#enquiry', true, 303);
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, 'Method not allowed.', 405);
}

// Hidden field that only bots fill in (no captcha needed for real visitors).
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true, 'Thank you. Your enquiry has been sent.');
}

function field($key, $max)
{
    $v = trim((string) ($_POST[$key] ?? ''));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    return mb_substr((string) $v, 0, $max);
}
function oneLine($s)
{
    return trim(str_replace(["\r", "\n"], ' ', $s));
}

$name    = oneLine(field('Name', 120));
$email   = oneLine(field('Email', 180));
$phone   = oneLine(field('Phone', 24));
$phoneOk = (bool) preg_match('/^[0-9]{10}$/', $phone);   // exactly 10 digits, numbers only
$company = oneLine(field('Company', 160));
$service = oneLine(field('Service', 80));
$message = field('Message', 1600);

$errors = [];
if ($name === '') $errors[] = 'name';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'email';
if (!$phoneOk) $errors[] = 'phone (10 digits)';
if ($service === '') $errors[] = 'service';
if ($message === '') $errors[] = 'message';
if ($errors) {
    respond(false, 'Please check these fields: ' . implode(', ', $errors) . '.', 422);
}

// ---------------- Email body ----------------
$e        = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
$when     = date('d M Y, h:i A');
$telLink  = '+91' . $phone;
$mailLink = 'mailto:' . rawurlencode($email) . '?subject=' . rawurlencode('Re: Your enquiry - ' . $service);

// One detail row: small grey label above a bold value
$row = function ($label, $valueHtml, $last = false) {
    $border = $last ? '' : 'border-bottom:1px solid #eef1f5;';
    return '<tr><td style="padding:14px 0;' . $border . '">'
         . '<div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#8a94a6;font-weight:bold;margin-bottom:4px">' . $label . '</div>'
         . '<div style="font-size:15px;color:#07183f;font-weight:bold">' . $valueHtml . '</div>'
         . '</td></tr>';
};
$linkStyle = 'color:#07183f;text-decoration:none';

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>New enquiry</title></head>'
  . '<body style="margin:0;padding:0;background:#f2f4f8;font-family:Arial,Helvetica,sans-serif">'
  . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f4f8;padding:28px 12px"><tr><td align="center">'
  . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 6px 24px rgba(7,24,63,.08)">'

  // Header
  . '<tr><td style="background:#07183f;background-image:linear-gradient(135deg,#07183f,#123a6b);padding:30px 32px">'
  .   '<div style="font-size:20px;font-weight:bold;color:#ffffff">Abhyudaya <span style="color:#f5c461">CMS</span></div>'
  .   '<div style="font-size:12px;color:#aab6cc;margin-top:2px">Consultants &amp; Management Services</div>'
  .   '<div style="margin-top:22px;font-size:24px;font-weight:bold;color:#ffffff">New Website Enquiry</div>'
  .   '<div style="font-size:13px;color:#cfd8e6;margin-top:6px">Received on ' . $e($when) . '</div>'
  . '</td></tr>'
  . '<tr><td style="height:4px;background:#f5c461;background-image:linear-gradient(90deg,#9b5d0a,#f5c461)"></td></tr>'

  // Details
  . '<tr><td style="padding:14px 32px 0"><table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
  .   $row('Name', $e($name))
  .   $row('Email', '<a href="mailto:' . $e($email) . '" style="' . $linkStyle . '">' . $e($email) . '</a>')
  .   $row('Phone', '<a href="tel:' . $e($telLink) . '" style="' . $linkStyle . '">' . $e($phone) . '</a>')
  .   $row('Company', $company !== '' ? $e($company) : '<span style="color:#8a94a6;font-weight:normal">Not provided</span>')
  .   $row('Service Interested In', $e($service), true)
  . '</table></td></tr>'

  // Message
  . '<tr><td style="padding:8px 32px 0">'
  .   '<div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#8a94a6;font-weight:bold;margin-bottom:8px">Message</div>'
  .   '<div style="background:#f7f8fa;border-left:4px solid #f5c461;border-radius:8px;padding:16px 18px;font-size:14px;line-height:1.7;color:#43516b">' . nl2br($e($message)) . '</div>'
  . '</td></tr>'

  // Action buttons
  . '<tr><td style="padding:26px 32px 30px"><table role="presentation" cellpadding="0" cellspacing="0"><tr>'
  .   '<td style="padding-right:10px"><a href="' . $e($mailLink) . '" style="display:inline-block;background:#07183f;color:#ffffff;text-decoration:none;font-size:14px;font-weight:bold;padding:12px 22px;border-radius:10px">Reply by Email</a></td>'
  .   '<td><a href="tel:' . $e($telLink) . '" style="display:inline-block;background:#f5c461;color:#07183f;text-decoration:none;font-size:14px;font-weight:bold;padding:12px 22px;border-radius:10px">Call ' . $e($phone) . '</a></td>'
  . '</tr></table></td></tr>'

  // Footer
  . '<tr><td style="background:#f7f8fa;border-top:1px solid #eef1f5;padding:18px 32px;font-size:12px;color:#8a94a6;line-height:1.6">'
  .   'This enquiry was submitted through the contact form on the Abhyudaya CMS website. '
  .   'Replying to this email will go directly to ' . $e($name) . '.'
  . '</td></tr>'

  . '</table></td></tr></table></body></html>';

$text = "NEW WEBSITE ENQUIRY\n"
      . "Received on $when\n\n"
      . "Name:     $name\n"
      . "Email:    $email\n"
      . "Phone:    $phone\n"
      . 'Company:  ' . ($company !== '' ? $company : 'Not provided') . "\n"
      . "Service:  $service\n\n"
      . "Message:\n$message\n\n"
      . "--\nSubmitted through the Abhyudaya CMS website contact form.\nReply to this email to respond to $name.\n";

// Quoted-printable keeps the body readable to spam filters (better than base64)
$boundary = 'b_' . bin2hex(random_bytes(12));
$body  = "This is a multi-part message in MIME format.\r\n\r\n"
       . "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
       . quoted_printable_encode(str_replace("\n", "\r\n", $text)) . "\r\n"
       . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n"
       . quoted_printable_encode($html) . "\r\n"
       . "--$boundary--";

$subject = '=?UTF-8?B?' . base64_encode('New enquiry from ' . $name . ' - ' . $service) . '?=';
$domain  = substr(strrchr($fromEmail, '@'), 1);

$headers  = 'From: ' . $fromName . ' <' . $fromEmail . ">\r\n";
$headers .= 'Reply-To: =?UTF-8?B?' . base64_encode($name) . '?= <' . $email . ">\r\n";
$headers .= 'Date: ' . date('r') . "\r\n";
$headers .= 'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $domain . ">\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';

// "-f" sets the envelope sender to match From (helps SPF / spam checks).
$sent = @mail($toEmail, $subject, $body, $headers, '-f' . $fromEmail);

if ($sent) {
    respond(true, 'Thank you. Your enquiry has been sent. We will get back to you soon.');
}
error_log('[enquiry] mail() failed for enquiry from ' . $email);
respond(false, 'Sorry, your enquiry could not be sent right now. Please call +91 82962 39898.', 500);
