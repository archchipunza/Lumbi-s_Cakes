<?php

namespace App\Core;

class Mailer {
    private $fromEmail;
    private $fromName;
    private $host;
    private $port;
    private $username;
    private $password;
    private $apiKey;
    private $useBrevo = false;
    
    public function __construct() {
        // Get sender information from environment variables
        $this->fromEmail = $_ENV['BREVO_SENDER_EMAIL'] ?? $_ENV['MAIL_FROM_ADDRESS'] ?? 'lumbiscakes@gmail.com';
        $this->fromName = $_ENV['BREVO_SENDER_NAME'] ?? $_ENV['MAIL_FROM_NAME'] ?? "Lumbi's Cakes";
        
        // For backward compatibility with original email settings
        $this->host = $_ENV['MAIL_HOST'] ?? 'localhost';
        $this->port = $_ENV['MAIL_PORT'] ?? 25;
        $this->username = $_ENV['MAIL_USERNAME'] ?? '';
        $this->password = $_ENV['MAIL_PASSWORD'] ?? '';
        
        // Get Brevo API key from environment variables
        if (isset($_ENV['BREVO_API_KEY']) && !empty($_ENV['BREVO_API_KEY'])) {
            $this->apiKey = $_ENV['BREVO_API_KEY'];
            $this->useBrevo = true;
        }
    }
    
    public function sendOrderConfirmation($order, $customerEmail, $ownerEmail = 'lumbiscakes@gmail.com') {
        // Send to customer
        $this->sendEmail(
            $customerEmail,
            'Your Order Confirmation - ' . $_ENV['APP_NAME'],
            $this->generateCustomerEmailContent($order)
        );
        
        // Send to site owner
        $this->sendEmail(
            $ownerEmail,
            'New Order Received - ' . $_ENV['APP_NAME'],
            $this->generateOwnerEmailContent($order, $customerEmail)
        );
        
        return true;
    }
    
    private function sendEmail($to, $subject, $body) {
        // Set headers for traditional mail method
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$this->fromName} <{$this->fromEmail}>" . "\r\n";
        $headers .= "Reply-To: {$this->fromEmail}" . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        // Always log the email for debugging
        $logMessage = "Email being sent:\n";
        $logMessage .= "To: $to\n";
        $logMessage .= "Subject: $subject\n";
        $logMessage .= "Headers: $headers\n";
        
        error_log($logMessage);
        
        // Always save emails to file for backup/debugging
        $this->saveEmailToFile($to, $subject, $body);
        
        // Try to send email
        $mailSent = false;
        
        // Check if we should use Brevo
        if ($this->useBrevo && (isset($_ENV['MAIL_FORCE_SENDING']) && $_ENV['MAIL_FORCE_SENDING'] === 'true' || $_ENV['APP_ENV'] === 'production')) {
            try {
                $mailSent = $this->sendViaBrevo($to, $subject, $body);
                error_log("Brevo email send result: " . ($mailSent ? "Success" : "Failed"));
            } catch (\Exception $e) {
                error_log("Error sending email via Brevo: " . $e->getMessage());
                // Fall back to file logging (already done above)
                $mailSent = false;
            }
        } else {
            // Just log the attempt without actually sending
            error_log("Email would have been sent to $to via traditional method");
            $mailSent = true;
        }
        
        // Log the result
        error_log("Email send result: " . ($mailSent ? "Success" : "Failed"));
        
        return $mailSent;
    }
    
    /**
     * Send email via Brevo API
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email HTML content
     * @return bool Success status
     */
    private function sendViaBrevo($to, $subject, $body) {
        // Don't proceed if no API key
        if (empty($this->apiKey)) {
            error_log("No Brevo API key set");
            return false;
        }
        
        try {
            // Create Brevo API client
            $config = array(
                'api-key' => $this->apiKey
            );
            
            $curl = curl_init();
            
            // Prepare the request data
            $data = array(
                'sender' => array(
                    'name' => $this->fromName,
                    'email' => $this->fromEmail
                ),
                'to' => array(
                    array(
                        'email' => $to
                    )
                ),
                'subject' => $subject,
                'htmlContent' => $body
            );
            
            // Configure the request
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.brevo.com/v3/smtp/email',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => array(
                    'accept: application/json',
                    'api-key: ' . $this->apiKey,
                    'content-type: application/json'
                ),
            ));
            
            // Execute the request
            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $error = curl_error($curl);
            
            curl_close($curl);
            
            // Check for success (status codes 200-299)
            if ($httpCode >= 200 && $httpCode < 300) {
                error_log("Email sent successfully via Brevo API. Response: " . $response);
                return true;
            } else {
                error_log("Brevo API error: HTTP Code $httpCode. Response: " . $response . ". Error: " . $error);
                return false;
            }
            
        } catch (\Exception $e) {
            error_log("Exception sending via Brevo: " . $e->getMessage());
            return false;
        }
    }
    
    private function saveEmailToFile($to, $subject, $body) {
        // Use the logs directory which should already exist and have proper permissions
        $emailDir = __DIR__ . '/../../logs';
        
        // Make sure we can write to this directory
        if (!is_writable($emailDir)) {
            error_log("Cannot write to directory: $emailDir");
            return false;
        }
        
        // Create a unique filename based on timestamp and recipient
        $filename = $emailDir . '/email_' . date('Y-m-d_H-i-s') . '_' . substr(md5($to), 0, 8) . '.html';
        
        // Create email content with headers
        $content = "<!DOCTYPE html>\n<html>\n<head>\n";
        $content .= "<meta charset=\"UTF-8\">\n";
        $content .= "<title>Email: $subject</title>\n";
        $content .= "<style>\n";
        $content .= "body { font-family: Arial, sans-serif; margin: 20px; }\n";
        $content .= ".email-header { background-color: #f0f0f0; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; }\n";
        $content .= ".email-body { border: 1px solid #ddd; padding: 20px; }\n";
        $content .= "</style>\n";
        $content .= "</head>\n<body>\n";
        $content .= "<div class=\"email-header\">\n";
        $content .= "<p><strong>To:</strong> $to</p>\n";
        $content .= "<p><strong>Subject:</strong> $subject</p>\n";
        $content .= "<p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>\n";
        $content .= "</div>\n";
        $content .= "<div class=\"email-body\">\n$body\n</div>\n";
        $content .= "</body>\n</html>";
        
        // Try to save the file with error handling
        try {
            if (@file_put_contents($filename, $content)) {
                // Log that we saved the email
                error_log("Email saved to file: $filename");
                return true;
            } else {
                // If file_put_contents fails, log the error
                error_log("Failed to save email to file: $filename");
                
                // Fallback: Log a summary of the email content to the error log
                $summary = "EMAIL CONTENT SUMMARY:\n";
                $summary .= "To: $to\n";
                $summary .= "Subject: $subject\n";
                $summary .= "Content Length: " . strlen($body) . " bytes\n";
                error_log($summary);
                
                return false;
            }
        } catch (\Exception $e) {
            // Log any exceptions
            error_log("Exception saving email: " . $e->getMessage());
            return false;
        }
    }
    
    private function generateCustomerEmailContent($order) {
        $items = $order['items'];
        $total = $order['total'];
        $customerInfo = $order['customer'];
        
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "<tr>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['name']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['quantity']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . number_format($item['price'], 2) . " zł</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . number_format($item['price'] * $item['quantity'], 2) . " zł</td>
            </tr>";
        }
        
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #ff6b6b; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .footer { background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #f4f4f4; text-align: left; padding: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Order Confirmation</h1>
                </div>
                <div class='content'>
                    <p>Dear {$customerInfo['name']},</p>
                    <p>Thank you for your order with {$_ENV['APP_NAME']}! We're excited to create your delicious cake(s).</p>
                    
                    <h2>Order Details</h2>
                    <p><strong>Order ID:</strong> {$order['id']}</p>
                    <p><strong>Order Date:</strong> " . date('F j, Y') . "</p>
                    
                    <h3>Items Ordered</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {$itemsHtml}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan='3' style='text-align: right; padding: 10px;'><strong>Total:</strong></td>
                                <td style='padding: 10px;'><strong>" . number_format($total, 2) . " zł</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <h3>Shipping Information</h3>
                    <p>
                        {$customerInfo['name']}<br>
                        {$customerInfo['address']}<br>
                        {$customerInfo['city']}, {$customerInfo['state']} {$customerInfo['zip']}
                    </p>
                    
                    <p>If you have any questions about your order, please contact us at {$this->fromEmail}.</p>
                    
                    <p>Thank you for choosing {$_ENV['APP_NAME']}!</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " {$_ENV['APP_NAME']}. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function generateOwnerEmailContent($order, $customerEmail) {
        $items = $order['items'];
        $total = $order['total'];
        $customerInfo = $order['customer'];
        
        $itemsHtml = '';
        foreach ($items as $item) {
            $details = '';
            if (isset($item['details'])) {
                $details = "<br><small>Size: {$item['details']['size']}\", 
                            Flavor: {$item['details']['flavor']}, 
                            Frosting: {$item['details']['frosting']}";
                
                if (!empty($item['details']['message'])) {
                    $details .= ", Message: \"{$item['details']['message']}\"";
                }
                
                if (!empty($item['details']['special_instructions'])) {
                    $details .= ", Special Instructions: \"{$item['details']['special_instructions']}\"";
                }
                
                $details .= "</small>";
            }
            
            $itemsHtml .= "<tr>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['name']} {$details}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['quantity']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . number_format($item['price'], 2) . " zł</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . number_format($item['price'] * $item['quantity'], 2) . " zł</td>
            </tr>";
        }
        
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #4ecdc4; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .footer { background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #f4f4f4; text-align: left; padding: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>New Order Received</h1>
                </div>
                <div class='content'>
                    <p>A new order has been placed on your website.</p>
                    
                    <h2>Order Details</h2>
                    <p><strong>Order ID:</strong> {$order['id']}</p>
                    <p><strong>Order Date:</strong> " . date('F j, Y') . "</p>
                    
                    <h3>Customer Information</h3>
                    <p>
                        <strong>Name:</strong> {$customerInfo['name']}<br>
                        <strong>Email:</strong> {$customerEmail}<br>
                        <strong>Address:</strong> {$customerInfo['address']}<br>
                        <strong>City:</strong> {$customerInfo['city']}<br>
                        <strong>State:</strong> {$customerInfo['state']}<br>
                        <strong>ZIP:</strong> {$customerInfo['zip']}
                    </p>
                    
                    <h3>Items Ordered</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {$itemsHtml}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan='3' style='text-align: right; padding: 10px;'><strong>Total:</strong></td>
                                <td style='padding: 10px;'><strong>" . number_format($total, 2) . " zł</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <p>Please process this order as soon as possible.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " {$_ENV['APP_NAME']}. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
