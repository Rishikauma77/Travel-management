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

class FlightAPI {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all flights
    public function getFlights() {
        try {
            $query = "SELECT * FROM flights WHERE is_active = 1 ORDER BY departure_time ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $flights = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $flights
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Get flight by ID
    public function getFlightById($id) {
        try {
            $query = "SELECT * FROM flights WHERE id = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $flight = $stmt->fetch();
            
            if($flight) {
                return json_encode([
                    'success' => true,
                    'data' => $flight
                ]);
            } else {
                return json_encode([
                    'success' => false,
                    'message' => 'Flight not found'
                ]);
            }
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Search flights
    public function searchFlights($departure, $arrival, $departure_date, $passengers) {
        try {
            // If no search parameters provided, return all flights
            if (empty($departure) && empty($arrival)) {
                $query = "SELECT * FROM flights WHERE is_active = 1 ORDER BY departure_time ASC";
                $params = [];
            } else {
                $query = "SELECT * FROM flights WHERE (departure_airport LIKE ? OR departure_airport LIKE ?) AND (arrival_airport LIKE ? OR arrival_airport LIKE ?) AND is_active = 1";
                $params = ["%$departure%", "%JFK%", "%$arrival%", "%LAX%"];
            }
            
            // Remove date filter for demo purposes - show flights regardless of date
            // if($departure_date) {
            //     $query .= " AND DATE(departure_time) = ?";
            //     $params[] = $departure_date;
            // }
            
            $query .= " AND available_seats >= ? ORDER BY departure_time ASC";
            $params[] = $passengers;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $flights = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $flights
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Book flight
    public function bookFlight($data) {
        try {
            $this->conn->beginTransaction();
            
            // Get flight details
            $query = "SELECT * FROM flights WHERE id = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$data['flight_id']]);
            $flight = $stmt->fetch();
            
            if(!$flight) {
                throw new Exception('Flight not found');
            }
            
            if($flight['available_seats'] < $data['passengers']) {
                throw new Exception('Not enough seats available');
            }
            
            // Calculate total amount
            $base_price = $flight['price'];
            $multiplier = 1;
            
            switch($data['seat_class']) {
                case 'business':
                    $multiplier = 1.5;
                    break;
                case 'first':
                    $multiplier = 2.0;
                    break;
            }
            
            $total_amount = $base_price * $multiplier * $data['passengers'];
            
            // Create booking
            $query = "INSERT INTO flight_bookings (user_id, flight_id, passengers, seat_class, total_amount, special_requests) 
                     VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['user_id'],
                $data['flight_id'],
                $data['passengers'],
                $data['seat_class'],
                $total_amount,
                $data['special_requests'] ?? ''
            ]);
            
            $booking_id = $this->conn->lastInsertId();
            
            // Update available seats
            $query = "UPDATE flights SET available_seats = available_seats - ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$data['passengers'], $data['flight_id']]);
            
            $this->conn->commit();
            
            return json_encode([
                'success' => true,
                'message' => 'Flight booked successfully',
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
$flightAPI = new FlightAPI($db);

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            echo $flightAPI->getFlightById($_GET['id']);
        } elseif(isset($_GET['search'])) {
            echo $flightAPI->searchFlights(
                $_GET['departure'] ?? '',
                $_GET['arrival'] ?? '',
                $_GET['departure_date'] ?? '',
                $_GET['passengers'] ?? 1
            );
        } else {
            echo $flightAPI->getFlights();
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        echo $flightAPI->bookFlight($input);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
?>

