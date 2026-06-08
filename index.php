
<?php 
// 1. Include the database connection file at the absolute top
include 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Store</title>
    <style>
        /* Base Page Styles */
        body { 
            font-family: Arial, sans-serif; 
            background-color: #7b708d; 
            margin: 0; 
            padding: 20px; 
        }
        
        /* Header Row Layout */
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: #7b708d; 
            padding: 10px 0; 
            margin-bottom: 20px;
        }
        .logo { 
            background: #ffb3ff; 
            padding: 12px 25px; 
            color: black; 
            font-weight: bold; 
            border-radius: 5px;
            text-transform: uppercase;
        }
        .search-bar { 
            flex-grow: 1;
            max-width: 600px;
            margin: 0 40px;
            padding: 12px; 
            text-align: center; 
            background: #121212; 
            border: none; 
            color: white; 
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header-icons {
            display: flex;
            gap: 20px;
            color: #ffb3ff;
            font-weight: bold;
            font-size: 14px;
        }
        .header-icons span {
            text-align: center;
            text-transform: uppercase;
        }

        /* Main Container Row (Sidebar + Product Display Area) */
        .main-container { 
            display: grid; 
            grid-template-columns: 280px 1fr; 
            gap: 30px; 
            align-items: start;
        }
        
        /* Left Sidebar styling */
        .sidebar { 
            background: #ffb3ff; 
            padding: 20px; 
            border-radius: 5px; 
        }
        .sidebar h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .sidebar h3:not(:first-child) {
            margin-top: 30px;
        }
        
        /* Product Display Area (Strict 2-Column Layout) */
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 25px; 
        }
        
        /* Individual Product Card Styling */
        .product-card { 
            background: #ffb3ff; 
            padding: 30px 20px; 
            border-radius: 5px; 
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }
        
        /* Shared layout boxes matching wireframe elements */
        .box-element { 
            background: #121212; 
            color: white; 
            padding: 12px; 
            border: none;
            border-radius: 8px; 
            text-transform: uppercase; 
            font-weight: bold;
            width: 85%;
            text-align: center;
            font-size: 14px;
        }
        .btn-cart { 
            background: #121212; 
            color: white; 
            padding: 12px; 
            border: none; 
            border-radius: 8px;
            font-weight: bold; 
            cursor: pointer; 
            width: 85%;
            font-size: 14px;
            text-transform: uppercase;
        }
        .btn-cart:hover {
            background: #262626;
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="logo">LOGO</div>
        <div class="search-bar">SEARCH BAR</div>
        <div class="header-icons">
            <?php
            // Calculate total items currently sitting in the cart table
            $cart_count = 0;
            $count_sql = "SELECT SUM(quantity) AS total_items FROM cart";
            $count_result = $conn->query($count_sql);
            
            if ($count_result && $row = $count_result->fetch_assoc()) {
                $cart_count = $row['total_items'] ? (int)$row['total_items'] : 0;
            }
            ?>
            <a href="cart.php" style="text-decoration: none; color: #ffb3ff;">
                <span>🛒<br>CART (<?php echo $cart_count; ?>)</span>
            </a>
            <span>👤<br>ACCOUNT</span>
        </div>
    </header>

    <main class="main-container">
        
        <aside class="sidebar">
            <h3>CATEGORIES</h3>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            
            <h3>PRICE RANGE</h3>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            
            <h3>BRAND</h3>
            <div class="box-element" style="width:100%; box-sizing:border-box; margin-bottom:10px;"></div>
            <div class="box-element" style="width:100%; box-sizing:border-box;"></div>
        </aside>

        <section class="product-grid">
            <?php
            // GROUP BY name filters out duplicates and keeps the list unique
            $sql = "SELECT * FROM products WHERE name IS NOT NULL AND name != '' GROUP BY name";
            $result = $conn->query($sql);

            // The loop dynamically pulls every database row item
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="product-card">
                        <div class="box-element"><?php echo htmlspecialchars($row['name']); ?></div>
                        
                        <div class="box-element">KES <?php echo number_format($row['price'], 2); ?></div>
                        
                        <form action="add_to_cart.php" method="POST" style="width: 100%; display: flex; justify-content: center;">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-cart">ADD TO CART</button>
                        </form>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='color: white; grid-column: span 2; text-align: center; padding: 20px;'>No products found.</p>";
            }

            // Close connection sequence
            $conn->close();
            ?>
        </section>

    </main>

</body>
</html>