<?php
// Suppress all error output to prevent JSON corruption
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../database/init.php';

// Check if database connection is valid
if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

class ContactAPI {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Submit contact form
    public function submitContact($data) {
        try {
            // Validate required fields
            if(empty($data['name']) || empty($data['email']) || empty($data['message'])) {
                return json_encode([
                    'success' => false,
                    'message' => 'Name, email, and message are required'
                ]);
            }
            
            // Validate email format
            if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid email format'
                ]);
            }
            
            $query = "INSERT INTO contact_messages (name, email, phone, country, state, subject, message) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['name'],
                $data['email'],
                $data['phone'] ?? '',
                $data['country'] ?? '',
                $data['state'] ?? '',
                $data['subject'] ?? '',
                $data['message']
            ]);
            
            $message_id = $this->conn->lastInsertId();
            
            // Send email notification (optional)
            $this->sendEmailNotification($data);
            
            return json_encode([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.',
                'message_id' => $message_id
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Get all contact messages (admin only)
    public function getMessages() {
        try {
            $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $messages = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $messages
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Update message status
    public function updateMessageStatus($id, $status) {
        try {
            $query = "UPDATE contact_messages SET status = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$status, $id]);
            
            return json_encode([
                'success' => true,
                'message' => 'Message status updated successfully'
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    private function sendEmailNotification($data) {
        // Email configuration
        $to = "admin@travelmanagement.com";
        $subject = "New Contact Form Submission - " . $data['subject'];
        
        $message = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
        </head>
        <body>
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> " . $data['name'] . "</p>
            <p><strong>Email:</strong> " . $data['email'] . "</p>
            <p><strong>Phone:</strong> " . ($data['phone'] ?? 'Not provided') . "</p>
            <p><strong>Country:</strong> " . ($data['country'] ?? 'Not provided') . "</p>
            <p><strong>State:</strong> " . ($data['state'] ?? 'Not provided') . "</p>
            <p><strong>Subject:</strong> " . ($data['subject'] ?? 'No subject') . "</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br($data['message']) . "</p>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: noreply@travelmanagement.com" . "\r\n";
        
        // Uncomment to send email
        // mail($to, $subject, $message, $headers);
    }
}

// Handle requests
$method = $_SERVER['REQUEST_METHOD'];
$contactAPI = new ContactAPI($db);

switch($method) {
    case 'GET':
        echo $contactAPI->getMessages();
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        echo $contactAPI->submitContact($input);
        break;
        
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        if(isset($input['id']) && isset($input['status'])) {
            echo $contactAPI->updateMessageStatus($input['id'], $input['status']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
?>


