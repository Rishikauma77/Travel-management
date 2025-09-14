<?php
// Suppress all error output to prevent JSON corruption
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../database/init.php';

// Check if database connection is valid
if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

class HotelAPI {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all hotels
    public function getHotels() {
        try {
            $query = "SELECT * FROM hotels WHERE is_active = 1 ORDER BY rating DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $hotels = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $hotels
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Get hotel by ID
    public function getHotelById($id) {
        try {
            $query = "SELECT * FROM hotels WHERE id = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $hotel = $stmt->fetch();
            
            if($hotel) {
                return json_encode([
                    'success' => true,
                    'data' => $hotel
                ]);
            } else {
                return json_encode([
                    'success' => false,
                    'message' => 'Hotel not found'
                ]);
            }
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Search hotels
    public function searchHotels($location, $check_in, $check_out, $guests) {
        try {
            $query = "SELECT * FROM hotels WHERE location LIKE ? AND is_active = 1";
            $params = ["%$location%"];
            
            if($check_in && $check_out) {
                // Add availability check logic here
                $query .= " AND id NOT IN (
                    SELECT DISTINCT hotel_id FROM hotel_bookings 
                    WHERE booking_status IN ('confirmed', 'pending')
                    AND ((check_in_date <= ? AND check_out_date > ?) 
                    OR (check_in_date < ? AND check_out_date >= ?))
                )";
                $params[] = $check_out;
                $params[] = $check_in;
                $params[] = $check_out;
                $params[] = $check_in;
            }
            
            $query .= " ORDER BY rating DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $hotels = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $hotels
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Book hotel
    public function bookHotel($data) {
        try {
            $this->conn->beginTransaction();
            
            // Calculate total amount
            $check_in = new DateTime($data['check_in_date']);
            $check_out = new DateTime($data['check_out_date']);
            $nights = $check_out->diff($check_in)->days;
            
            $query = "SELECT price_per_night FROM hotels WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$data['hotel_id']]);
            $hotel = $stmt->fetch();
            
            if(!$hotel) {
                throw new Exception('Hotel not found');
            }
            
            $total_amount = $hotel['price_per_night'] * $nights * $data['rooms'];
            
            // Create booking
            $query = "INSERT INTO hotel_bookings (user_id, hotel_id, check_in_date, check_out_date, guests, rooms, total_amount, special_requests) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['user_id'],
                $data['hotel_id'],
                $data['check_in_date'],
                $data['check_out_date'],
                $data['guests'],
                $data['rooms'],
                $total_amount,
                $data['special_requests'] ?? ''
            ]);
            
            $booking_id = $this->conn->lastInsertId();
            
            $this->conn->commit();
            
            return json_encode([
                'success' => true,
                'message' => 'Hotel booked successfully',
                'booking_id' => $booking_id,
                'total_amount' => $total_amount
            ]);
        } catch(Exception $e) {
            $this->conn->rollBack();
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

// Handle requests
$method = $_SERVER['REQUEST_METHOD'];
$hotelAPI = new HotelAPI($db);

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            echo $hotelAPI->getHotelById($_GET['id']);
        } elseif(isset($_GET['search'])) {
            echo $hotelAPI->searchHotels(
                $_GET['location'] ?? '',
                $_GET['check_in'] ?? '',
                $_GET['check_out'] ?? '',
                $_GET['guests'] ?? 1
            );
        } else {
            echo $hotelAPI->getHotels();
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        echo $hotelAPI->bookHotel($input);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
?>

