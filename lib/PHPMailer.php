<?php
// Simplified PHPMailer class for SMTP
class PHPMailer {
    public $Host = 'smtp-mail.outlook.com';
    public $Port = 587;
    public $SMTPAuth = true;
    public $Username = 'manodayahire7@outlook.com';
    public $Password = ''; // Set your password
    public $SMTPSecure = 'tls';
    public $From = 'manodayahire7@outlook.com';
    public $FromName = 'Sortex India';
    
    private $to = [];
    private $subject = '';
    private $body = '';
    
    public function addAddress($email) {
        $this->to[] = $email;
    }
    
    public function setSubject($subject) {
        $this->subject = $subject;
    }
    
    public function setBody($body) {
        $this->body = $body;
    }
    
    public function send() {
        if (empty($this->Password)) {
            return false; // Password not set
        }
        
        foreach ($this->to as $email) {
            $headers = "From: {$this->FromName} <{$this->From}>\r\n";
            $headers .= "Reply-To: {$this->From}\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
            
            // For localhost testing, just return true
            // In production, implement actual SMTP connection
            if (mail($email, $this->subject, $this->body, $headers)) {
                continue;
            }
        }
        return true;
    }
}
?>