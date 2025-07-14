<?php

namespace App\Services;

use CodeIgniter\Config\Services;

class EmailService
{
    protected $email;
    protected $emailLogModel;

    public function __construct()
    {
        $this->email = Services::email();
        $this->emailLogModel = new \App\Models\EmailLogModel();
    }

    /**
     * Send welcome email to new user
     */
    public function sendWelcomeEmail($userEmail, $userName, $password, $schoolName, $schoolId = null, $userId = null)
    {
        try {
            $subject = "Welcome to School Question Bank - Your Account Details";
            
            $message = $this->getWelcomeEmailTemplate($userName, $userEmail, $password, $schoolName);
            
            $this->email->setTo($userEmail);
            $this->email->setFrom('learner22032000@gmail.com', 'School Question Bank');
            $this->email->setSubject($subject);
            $this->email->setMessage($message);
            $this->email->setMailType('html');

            $result = $this->email->send();
            
            // Log email attempt
            $this->logEmail($schoolId, $userId, $userEmail, $subject, $message, $result ? 'sent' : 'failed');
            
            if (!$result) {
                log_message('error', 'Failed to send welcome email to: ' . $userEmail . ' - ' . $this->email->printDebugger(['headers']));
            }
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Email service error: ' . $e->getMessage());
            $this->logEmail($schoolId, $userId, $userEmail, $subject ?? 'Welcome Email', 'Error: ' . $e->getMessage(), 'failed');
            return false;
        }
    }

    /**
     * Get welcome email HTML template
     */
    private function getWelcomeEmailTemplate($userName, $userEmail, $password, $schoolName)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Welcome to School Question Bank</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .credentials { background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea; margin: 20px 0; }
                .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎓 Welcome to School Question Bank!</h1>
                    <p>Your account has been created successfully</p>
                </div>
                
                <div class='content'>
                    <h2>Hello {$userName}!</h2>
                    
                    <p>You have been added to the <strong>{$schoolName}</strong> Question Bank system. You can now access the platform to manage questions, create papers, and collaborate with your team.</p>
                    
                    <div class='credentials'>
                        <h3>🔐 Your Login Credentials:</h3>
                        <p><strong>Email:</strong> {$userEmail}</p>
                        <p><strong>Password:</strong> <code style='background: #f1f1f1; padding: 4px 8px; border-radius: 4px; font-family: monospace;'>{$password}</code></p>
                    </div>
                    
                    <div class='warning'>
                        <strong>⚠️ Important Security Notice:</strong>
                        <ul>
                            <li>Please change your password after your first login</li>
                            <li>Keep your credentials secure and don't share them</li>
                            <li>Contact your administrator if you face any issues</li>
                        </ul>
                    </div>
                    
                    <div style='text-align: center;'>
                        <a href='" . base_url('staff/login') . "' class='button'>🚀 Login to Your Account</a>
                    </div>
                    
                    <h3>📚 What you can do:</h3>
                    <ul>
                        <li>Create and manage questions</li>
                        <li>Generate question papers</li>
                        <li>Collaborate with other staff members</li>
                        <li>Track your contributions</li>
                    </ul>
                </div>
                
                <div class='footer'>
                    <p>This email was sent from School Question Bank System</p>
                    <p>If you didn't expect this email, please contact your school administrator.</p>
                    <p>&copy; " . date('Y') . " School Question Bank. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Log email to database
     */
    private function logEmail($schoolId, $userId, $emailTo, $subject, $content, $status)
    {
        try {
            $this->emailLogModel->insert([
                'school_id' => $schoolId,
                'user_id' => $userId,
                'email_to' => $emailTo,
                'subject' => $subject,
                'content' => $content,
                'status' => $status,
                'sent_at' => $status === 'sent' ? date('Y-m-d H:i:s') : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to log email: ' . $e->getMessage());
        }
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail($userEmail, $userName, $resetToken, $schoolId = null, $userId = null)
    {
        try {
            $subject = "Password Reset Request - School Question Bank";
            $resetLink = base_url("staff/reset-password/{$resetToken}");
            
            $message = "
            <h2>Password Reset Request</h2>
            <p>Hello {$userName},</p>
            <p>You requested a password reset for your School Question Bank account.</p>
            <p><a href='{$resetLink}' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn't request this, please ignore this email.</p>
            ";
            
            $this->email->setTo($userEmail);
            $this->email->setFrom('learner22032000@gmail.com', 'School Question Bank');
            $this->email->setSubject($subject);
            $this->email->setMessage($message);
            $this->email->setMailType('html');

            $result = $this->email->send();
            $this->logEmail($schoolId, $userId, $userEmail, $subject, $message, $result ? 'sent' : 'failed');
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Password reset email error: ' . $e->getMessage());
            return false;
        }
    }
}
