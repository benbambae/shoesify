<?php
# Enable error reporting for debugging during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'include/db_connect.php';
include 'include/header.php';

# Redirect to login if user not authenticated
# Why check session? To prevent unauthorized checkout access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

try {
    $user_id = $_SESSION['user_id'];

    # Fetch cart items with product details using JOIN
    # Why JOIN? Get all related data in single query for efficiency
    $stmt = $pdo->prepare("SELECT c.*, p.product_name, p.price, 
        (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as image
        FROM cart c
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    # Get user's saved shipping addresses
    # Why order by DESC? Show most recently added addresses first
    $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$user_id]);
    $saved_addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    # Calculate order total from cart items
    $total = 0;
    foreach($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    # Handle checkout form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        try {
            # Validate address fields if new address
            $errors = [];
            if (!isset($_POST['address_selection']) || $_POST['address_selection'] === 'new') {
                $address_line1 = trim($_POST['address_line1'] ?? '');
                $city = trim($_POST['city'] ?? '');
                $state = trim($_POST['state'] ?? '');
                $postal_code = trim($_POST['postal_code'] ?? '');
                $country = trim($_POST['country'] ?? '');

                if (!preg_match('/^[a-zA-Z0-9\s\.,#-]{5,100}$/', $address_line1)) {
                    $errors['address_line1'] = "Please enter a valid street address (5-100 characters)";
                }
                if (!preg_match('/^[a-zA-Z\s-]{2,50}$/', $city)) {
                    $errors['city'] = "Please enter a valid city name (2-50 characters)";
                }
                if (!preg_match('/^[a-zA-Z\s-]{2,50}$/', $state)) {
                    $errors['state'] = "Please enter a valid state name (2-50 characters)";
                }
                if (!preg_match('/^[a-zA-Z0-9-]{4,10}$/', $postal_code)) {
                    $errors['postal_code'] = "Please enter a valid postal code (4-10 characters)";
                }
                if (!preg_match('/^[a-zA-Z\s-]{2,50}$/', $country)) {
                    $errors['country'] = "Please enter a valid country name (2-50 characters)";
                }
            }

            if (empty($errors)) {
                # Use transaction to ensure data consistency across tables
                # Why transaction? To prevent partial order creation on error
                $pdo->beginTransaction();
                
                # Handle shipping address - either use saved or create new
                $address_id = null;
                if (isset($_POST['address_selection']) && $_POST['address_selection'] === 'saved') {
                    $address_id = $_POST['saved_address_id'];
                } else {
                    # Insert new shipping address and get its ID
                    $stmt = $pdo->prepare("INSERT INTO addresses 
                        (user_id, address_line1, city, state, postal_code, country) 
                        VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $user_id,
                        $address_line1,
                        $city,
                        $state,
                        $postal_code,
                        $country
                    ]);
                    $address_id = $pdo->lastInsertId();
                }

                # Create new order record with pending status
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address_id) 
                                      VALUES (?, ?, 'Pending', ?)");
                $stmt->execute([$user_id, $total, $address_id]);
                $order_id = $pdo->lastInsertId();
                
                # Transfer cart items to order_items table
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, size, quantity, price) 
                                     VALUES (?, ?, ?, ?, ?)");
                
                foreach($cart_items as $item) {
                    $stmt->execute([
                        $order_id,
                        $item['product_id'],
                        $item['size'],
                        $item['quantity'],
                        $item['price']
                    ]);
                }
                
                # Clear user's cart after successful order creation
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmt->execute([$user_id]);
                
                # Commit transaction if all operations successful
                $pdo->commit();
                
                # Store order ID for confirmation page
                $_SESSION['last_order_id'] = $order_id;
                
                # Redirect to order confirmation
                header("Location: order_confirmation.php");
                exit();
            }
            
        } catch (Exception $e) {
            # Rollback transaction on error to maintain data integrity
            $pdo->rollBack();
            $error = "Error processing order: " . $e->getMessage();
            error_log("Checkout error: " . $e->getMessage());
        }
    }
} catch (Exception $e) {
    # Log any errors during checkout process
    $error = "An error occurred. Please try again later.";
    error_log("Checkout error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Shoesify</title>
    <link rel="stylesheet" href="assets/css/checkout.css">
    <style>
        .form-group {
            position: relative;
            margin-bottom: 2.5rem; /* Increased from 1.5rem to accommodate error message */
        }
        .error-tooltip {
            display: none;
            position: absolute;
            bottom: -25px; /* Adjusted to prevent overlap */
            left: 0;
            color: #dc3545;
            font-size: 0.8rem;
            animation: fadeIn 0.3s ease-in;
            white-space: nowrap; /* Prevent wrapping of error message */
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control.error {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        .form-control.valid {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <?php if (isset($error)): ?>
            <!-- Display error message if any errors occurred during checkout -->
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <!-- Show empty cart message and redirect button if cart is empty -->
            <div class="checkout-form" style="grid-column: 1 / -1;">
                <h2>Your cart is empty</h2>
                <a href="index.php" class="btn-submit" style="display: inline-block; text-align: center; text-decoration: none;">
                    Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <!-- Display checkout form for shipping information -->
            <div class="checkout-form">
                <h2>Shipping Information</h2>
                <form method="POST" action="checkout.php" id="checkoutForm" novalidate>
                    <div class="address-selection">
                        <!-- Radio buttons for address selection type -->
                        <div class="address-type-selector">
                            <label>
                                <input type="radio" name="address_selection" value="new" class="radio-input" 
                                       <?php echo empty($saved_addresses) ? 'checked' : ''; ?>>
                                Enter New Address
                            </label>
                            <?php if (!empty($saved_addresses)): ?>
                                <label>
                                    <input type="radio" name="address_selection" value="saved" class="radio-input" checked>
                                    Use Saved Address
                                </label>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($saved_addresses)): ?>
                            <!-- Display saved addresses if available -->
                            <div class="saved-addresses active" id="savedAddresses">
                                <?php foreach ($saved_addresses as $address): ?>
                                    <div class="saved-address-card" onclick="selectAddress(this, <?php echo $address['id']; ?>)">
                                        <input type="radio" name="saved_address_id" value="<?php echo $address['id']; ?>" 
                                               <?php echo $address === reset($saved_addresses) ? 'checked' : ''; ?>>
                                        <strong><?php echo htmlspecialchars($address['address_line1']); ?></strong><br>
                                        <?php echo htmlspecialchars($address['city']); ?>, 
                                        <?php echo htmlspecialchars($address['state']); ?> 
                                        <?php echo htmlspecialchars($address['postal_code']); ?><br>
                                        <?php echo htmlspecialchars($address['country']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Form for entering new address -->
                        <div class="new-address-form <?php echo empty($saved_addresses) ? 'active' : ''; ?>" id="newAddressForm">
                            <div class="form-group">
                                <label for="address_line1">Street Address</label>
                                <input type="text" id="address_line1" name="address_line1" class="form-control">
                                <div class="error-tooltip" id="address_line1Error"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="form-control">
                                <div class="error-tooltip" id="cityError"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" id="state" name="state" class="form-control">
                                <div class="error-tooltip" id="stateError"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <input type="text" id="postal_code" name="postal_code" class="form-control">
                                <div class="error-tooltip" id="postal_codeError"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" id="country" name="country" class="form-control">
                                <div class="error-tooltip" id="countryError"></div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Place Order</button>
                </form>
            </div>
            
            <!-- Display order summary with cart items -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                <?php foreach($cart_items as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                            <p>Size: <?php echo $item['size']; ?></p>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="total">
                    Total: $<?php echo number_format($total, 2); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
// Form validation patterns
const patterns = {
    address_line1: /^[a-zA-Z0-9\s\.,#-]{5,100}$/,
    city: /^[a-zA-Z\s-]{2,50}$/,
    state: /^[a-zA-Z\s-]{2,50}$/,
    postal_code: /^[a-zA-Z0-9-]{4,10}$/,
    country: /^[a-zA-Z\s-]{2,50}$/
};

const errorMessages = {
    address_line1: "Please enter a valid street address (5-100 characters)",
    city: "Please enter a valid city name (2-50 characters)", 
    state: "Please enter a valid state name (2-50 characters)",
    postal_code: "Please enter a valid postal code (4-10 characters)",
    country: "Please enter a valid country name (2-50 characters)"
};

// Add validation to form fields
document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('blur', function() {
        validateField(this);
    });
});

function validateField(field) {
    const pattern = patterns[field.id];
    const errorElement = document.getElementById(field.id + 'Error');
    
    if (pattern.test(field.value)) {
        field.classList.remove('error');
        field.classList.add('valid');
        errorElement.style.display = 'none';
        return true;
    } else {
        field.classList.remove('valid');
        field.classList.add('error');
        errorElement.textContent = errorMessages[field.id];
        errorElement.style.display = 'block';
        return false;
    }
}

// Handle address selection type toggle
document.querySelectorAll('input[name="address_selection"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const newAddressForm = document.getElementById('newAddressForm');
        const savedAddresses = document.getElementById('savedAddresses');
        const addressInputs = newAddressForm.querySelectorAll('input[type="text"]');
                
        if (this.value === 'new') {
            newAddressForm.classList.add('active');
            if (savedAddresses) savedAddresses.classList.remove('active');
            addressInputs.forEach(input => input.required = true);
        } else {
            newAddressForm.classList.remove('active');
            if (savedAddresses) savedAddresses.classList.add('active');
            addressInputs.forEach(input => input.required = false);
        }
    });
});

// Handle saved address selection
function selectAddress(card, addressId) {
    document.querySelectorAll('.saved-address-card').forEach(c => {
        c.classList.remove('selected');
    });
    card.classList.add('selected');
    card.querySelector('input[type="radio"]').checked = true;
}

// Form submission validation
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    if (document.querySelector('input[name="address_selection"]:checked').value === 'new') {
        let isValid = true;
        document.querySelectorAll('.form-control').forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        if (!isValid) {
            e.preventDefault();
        }
    }
});
</script>
    <?php include 'include/footer.php'; ?>
</body>
</html>