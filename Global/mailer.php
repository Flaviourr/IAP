<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class mailer {
    private $mail;
    private $conf;
    
    public function __construct($conf) {
        $this->conf = $conf;
        require_once __DIR__ . '/../Plugins/PHPMailer/vendor/autoload.php';
        
        $this->mail = new PHPMailer(true);
        $this->setupSMTP();
    }
    
    private function setupSMTP() {
        try {
            $this->mail->SMTPDebug = 0;                                   //Disable debug output for production
            $this->mail->isSMTP();                                        //Send using SMTP
            $this->mail->Host       = 'smtp.gmail.com';                   //Set the SMTP server to send through (Gmail SMTP)
            $this->mail->SMTPAuth   = true;                               //Enable SMTP authentication
            $this->mail->Username   = 'flaviour.muiga@strathmore.edu';       //SMTP username (must match Gmail account)
            $this->mail->Password   = 'azrm gbxq tdos jeig';              //SMTP password (Gmail App Password)
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;     //Enable explicit TLS encryption
            $this->mail->Port       = 587;                                //TCP port for STARTTLS
            $this->mail->setFrom('flaviour.muiga@strathmore.edu', 'ICS 2.2 Admin');
        } catch (Exception $e) {
            error_log("SMTP setup failed: " . $e->getMessage());
        }
    }
    
    public function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        $domain = substr(strrchr($email, "@"), 1);
        if (!checkdnsrr($domain, "MX")) {
            return false;
        }
        
        return true;
    }
    
    public function sendWelcomeEmail($userEmail, $userName) {
        if (!$this->validateEmail($userEmail)) {
            throw new Exception("Invalid email address provided.");
        }
        
        try {
            $this->mail->clearAddresses();
            
            $this->mail->addAddress($userEmail, $userName);
            
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Welcome to ICS 2.2! Account Verified';
            
            $verificationLink = $this->conf['site_url'] . '/verify.php?email=' . urlencode($userEmail);
            
            $this->mail->Body = $this->getWelcomeEmailHTML($userName, $verificationLink);
            $this->mail->AltBody = $this->getWelcomeEmailText($userName, $verificationLink);
            
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }
    
    private function getWelcomeEmailHTML($userName, $verificationLink) {
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #333;'>Welcome to ICS 2.2! Account Verification</h2>
            <p>Hello " . htmlspecialchars($userName) . ",</p>
            
            <p>You requested an account for ICS 2.2.</p>
            
            <p>In order to use this account you need to <a href='" . htmlspecialchars($verificationLink) . "' style='color: #007bff; text-decoration: none;'>Click Here</a> to complete the registration.</p>
            
            <div style='margin: 20px 0; padding: 15px; background-color: #f8f9fa; border-radius: 5px;'>
                <p style='margin: 0;'><strong>Regards,</strong><br>
                Admin<br>
                ICS 2.2.</p>
            </div>
            
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='font-size: 12px; color: #666;'>This is an automated message, you do not need to reply to this email.</p>
        </div>";
    }
    
    private function getWelcomeEmailText($userName, $verificationLink) {
        return "Hello " . $userName . ",

You requested an account for ICS 2.2.

In order to use this account you need to click the following link to complete the registration process:
" . $verificationLink . "

Your's truly,
Admin
ICS 2.2.

This is an automated message, you do not need to reply to this email.";
    }
}