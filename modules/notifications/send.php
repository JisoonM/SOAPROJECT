<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
$config = require __DIR__ . '/../../config/notifications.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

function send_email($to_email, $subject, $body, $config) {
    // Use PHPMailer if available
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            if (!empty($config['smtp_host'])) {
                $mail->isSMTP();
                $mail->Host = $config['smtp_host'];
                $mail->SMTPAuth = true;
                $mail->Username = $config['smtp_user'];
                $mail->Password = $config['smtp_pass'];
                $mail->SMTPSecure = $config['smtp_secure'] ?? 'tls';
                $mail->Port = $config['smtp_port'] ?? 587;
            }
            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($to_email);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Fallback to mail()
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headers .= 'From: ' . ($config['from_name'] ?? '') . ' <' . ($config['from_email'] ?? '') . '>' . "\r\n";
    $ok = mail($to_email, $subject, $body, $headers);
    return ['success' => (bool)$ok, 'message' => $ok ? '' : 'mail() returned false'];
}

// send single notification
function send_notification($pdo, $n, $config) {
    $method = $n['method'];
    $success = false;
    $err = '';

    if ($method === 'email') {
        $to = $n['email'] ?? null;
        if (!$to) {
            return ['success' => false, 'message' => 'No email provided'];
        }
        $subject = 'Tuition Payment Reminder';
        $body = '<p>' . nl2br(htmlspecialchars($n['message'])) . '</p>';
        $res = send_email($to, $subject, $body, $config['email']);
        $success = $res['success'];
        $err = $res['message'] ?? '';
    } else {
        // SMS sending not implemented for MVP
        return ['success' => false, 'message' => 'SMS sending not configured'];
    }

    if ($success) {
        $stmt = $pdo->prepare('UPDATE notifications SET status = ?, sent_at = NOW() WHERE id = ?');
        $stmt->execute(['sent', $n['id']]);
        return ['success' => true];
    } else {
        $stmt = $pdo->prepare('UPDATE notifications SET status = ?, sent_at = NOW() WHERE id = ?');
        $stmt->execute(['failed', $n['id']]);
        return ['success' => false, 'message' => $err];
    }
}

// Handle requests
$action = $_REQUEST['action'] ?? '';
if ($action === 'send_all') {
    $stmt = $pdo->prepare('SELECT n.*, g.email FROM notifications n LEFT JOIN guardians g ON n.guardian_id = g.id WHERE n.status = ?');
    $stmt->execute(['queued']);
    $rows = $stmt->fetchAll();
    $results = [];
    foreach ($rows as $r) {
        $results[] = send_notification($pdo, $r, $config);
    }
    header('Location: index.php');
    exit;
}

if ($action === 'send_selected' && !empty($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = array_map('intval', $_POST['ids']);
    $in  = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT n.*, g.email FROM notifications n LEFT JOIN guardians g ON n.guardian_id = g.id WHERE n.id IN ($in)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    foreach ($rows as $r) {
        send_notification($pdo, $r, $config);
    }
    header('Location: index.php');
    exit;
}

// If reached directly, redirect to queue
header('Location: index.php');
exit;
