<?php
// Suppress all error output to prevent JSON corruption
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../database/init.php';

// Check if database connection is valid
if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

class PricingAPI {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all pricing plans
    public function getPricingPlans() {
        try {
            $query = "SELECT * FROM pricing_plans WHERE is_active = 1 ORDER BY price ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $plans = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $plans
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Get offers and vouchers
    public function getOffersVouchers() {
        try {
            $query = "SELECT * FROM offers_vouchers WHERE is_active = 1 AND valid_until >= CURDATE() ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $offers = $stmt->fetchAll();
            
            return json_encode([
                'success' => true,
                'data' => $offers
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Validate voucher code
    public function validateVoucher($code) {
        try {
            $query = "SELECT * FROM offers_vouchers WHERE id = ? AND is_active = 1 AND valid_until >= CURDATE() AND (usage_limit IS NULL OR used_count < usage_limit)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$code]);
            $voucher = $stmt->fetch();
            
            if($voucher) {
                return json_encode([
                    'success' => true,
                    'data' => $voucher
                ]);
            } else {
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid or expired voucher code'
                ]);
            }
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    // Apply voucher discount
    public function applyVoucher($voucher_id, $amount) {
        try {
            $query = "SELECT * FROM offers_vouchers WHERE id = ? AND is_active = 1 AND valid_until >= CURDATE() AND (usage_limit IS NULL OR used_count < usage_limit)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$voucher_id]);
            $voucher = $stmt->fetch();
            
            if(!$voucher) {
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid or expired voucher'
                ]);
            }
            
            if($amount < $voucher['min_amount']) {
                return json_encode([
                    'success' => false,
                    'message' => 'Minimum amount not met for this voucher'
                ]);
            }
            
            $discount = 0;
            if($voucher['discount_type'] == 'percentage') {
                $discount = ($amount * $voucher['discount_value']) / 100;
                if($voucher['max_discount'] && $discount > $voucher['max_discount']) {
                    $discount = $voucher['max_discount'];
                }
            } else {
                $discount = $voucher['discount_value'];
            }
            
            $final_amount = $amount - $discount;
            
            // Update usage count
            $query = "UPDATE offers_vouchers SET used_count = used_count + 1 WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$voucher_id]);
            
            return json_encode([
                'success' => true,
                'discount' => $discount,
                'final_amount' => $final_amount,
                'voucher' => $voucher
            ]);
        } catch(Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

// Handle requests
$method = $_SERVER['REQUEST_METHOD'];
$pricingAPI = new PricingAPI($db);

switch($method) {
    case 'GET':
        if(isset($_GET['offers'])) {
            echo $pricingAPI->getOffersVouchers();
        } elseif(isset($_GET['validate_voucher'])) {
            echo $pricingAPI->validateVoucher($_GET['validate_voucher']);
        } else {
            echo $pricingAPI->getPricingPlans();
        }
        break;
        
    case 'POST':
        if(isset($_POST['apply_voucher'])) {
            $input = json_decode(file_get_contents('php://input'), true);
            echo $pricingAPI->applyVoucher($input['voucher_id'], $input['amount']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
?>


