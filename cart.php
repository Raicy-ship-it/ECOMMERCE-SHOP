<?php 
// Include connection to utilize the $conn object
include 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #7b708d; 
            margin: 0; 
            padding: 40px; 
            color: white;
        }
        .cart-container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffb3ff;
            padding: 30px;
            border-radius: 5px;
            color: black;
        }
        h2 { 
            margin-top: 0; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #7b708d;
        }
        th { 
            background-color: #121212; 
            color: white;
            text-transform: uppercase;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            padding-top: 20px;
        }
        .btn-back {
            background: #121212;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($grand_total > 0): ?>
        <div style="text-align: right; margin-top: 20px;">
            <form action="checkout.php" method="POST">
                <button type="submit" style="background: #121212; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-weight: bold; text-transform: uppercase; cursor: pointer; font-size: 16px;">
                    Proceed to Checkout →
                </button>
            </form>
        </div>
    <?php endif; ?>
            <?php
            $grand_total = 0;

            // This SQL INNER JOIN pulls details from products matching what is inside cart
            $sql = "SELECT p.name, p.price, c.quantity 
                    FROM cart c 
                    INNER JOIN products p ON c.product_id = p.id";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $subtotal = $row['price'] * $row['quantity'];
                    $grand_total += $subtotal;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>KES <?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>KES <?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                    <?php
                }
            } else {
                // FIXED: PHP tags are now cleanly closed before showing HTML rows
                ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px;">Your cart is completely empty.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

    <div class="total-row">
        GRAND TOTAL: KES <?php echo number_format($grand_total, 2); ?>
    </div>

    <a href="index.php" class="btn-back">← Continue Shopping</a>
</div>

</body>
</html>
<?php $conn->close(); ?>