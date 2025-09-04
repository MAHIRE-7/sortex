<?php
require_once 'config.php';
require_once 'email-config.php';

if ($_POST && isset($_POST['email'])) {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
    if (!$email) {
        echo json_encode(['success' => false, 'error' => 'Invalid email address']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        
        // Send thank you email using PHPMailer
        $subject = "Thank you for subscribing to Sortex Newsletter";
        $message = "Dear Subscriber,\n\nThank you for subscribing to our newsletter! You'll receive updates about our latest products and export opportunities.\n\nBest regards,\nSortex India Team";
        
        sendEmail($email, $subject, $message);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(['success' => false, 'error' => 'Email already subscribed']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Subscription failed']);
        }
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Email required']);
}
?>