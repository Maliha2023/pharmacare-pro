<?php
include('db.php');
session_start();

// Redirect to login if session is not active
if(!isset($_SESSION['user'])){
    header("location: login.php");
    exit();
}

$username = $_SESSION['user'];
$role = $_SESSION['role'];

// Fetch Current User ID from Database
$user_res = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user_data = mysqli_fetch_assoc($user_res);
$user_id = $user_data['id'];

// --- ADMIN FUNCTIONALITIES ---
if($role == 'admin'){
    // Add New Product
    if(isset($_POST['add_product'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        mysqli_query($conn, "INSERT INTO products (name, price, stock) VALUES ('$name', '$price', '$stock')");
    }
    // Delete Product
    if(isset($_GET['delete_id'])){
        $id = $_GET['delete_id'];
        mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    }
    // Update Order & Delivery Status
    if(isset($_POST['update_order'])){
        $oid = $_POST['order_id'];
        $status = $_POST['status'];
        $dm_name = mysqli_real_escape_string($conn, $_POST['dm_name']);
        $dm_phone = mysqli_real_escape_string($conn, $_POST['dm_phone']);
        mysqli_query($conn, "UPDATE orders SET status='$status', delivery_man_name='$dm_name', delivery_man_phone='$dm_phone' WHERE id=$oid");
    }
}

// --- CUSTOMER FUNCTIONALITIES ---
if($role == 'customer'){
    // Add Item to Cart
    if(isset($_GET['add_to_cart'])){
        $p_id = $_GET['add_to_cart'];
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$p_id");
        if(mysqli_num_rows($check) > 0){
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$p_id");
        } else {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $p_id, 1)");
        }
        header("location: index.php"); exit();
    }
    // Finalize Order (Checkout)
    if(isset($_POST['place_order'])){
        $cart_items = mysqli_query($conn, "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id=$user_id");
        $details = ""; $total = 0;
        while($item = mysqli_fetch_assoc($cart_items)){
            $details .= $item['name'] . " (" . $item['quantity'] . "x), ";
            $total += $item['price'] * $item['quantity'];
            mysqli_query($conn, "UPDATE products SET stock = stock - ".$item['quantity']." WHERE id=".$item['product_id']);
        }
        if($total > 0){
            mysqli_query($conn, "INSERT INTO orders (user_id, product_details, total_price) VALUES ($user_id, '$details', $total)");
            mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
            header("location: index.php"); exit();
        }
    }
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare | Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .navbar { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #2ecc71; padding-bottom: 15px; margin-bottom: 25px; }
        .section-card { background: #fff; margin-bottom: 30px; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        h3 { margin-top: 0; color: #2c3e50; border-left: 5px solid #2ecc71; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { background: #fafafa; color: #666; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-block; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-primary { background: #3498db; color: white; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-in { background: #e8f8f0; color: #1e7e34; }
        .badge-out { background: #fdecea; color: #bd2130; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 5px 0; }
        .logout-link { color: #e74c3c; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1 style="margin:0; color:#2ecc71; font-size: 24px;">PharmaCare Pro</h1>
            <div>
                Logged in as: <b><?php echo $username; ?></b> <span style="color:#7f8c8d;">(<?php echo strtoupper($role); ?>)</span> | 
                <a href="logout.php" class="logout-link">Logout</a>
            </div>
        </div>

        <?php if($role == 'admin'): ?>
            <!-- ADMIN SECTION: ONLY VISIBLE TO ADMIN -->
            <div class="section-card">
                <h3>Add New Stock</h3>
                <form method="POST" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    <input type="text" name="name" placeholder="Medicine Name" required>
                    <input type="number" step="0.01" name="price" placeholder="Price (Tk)" required>
                    <input type="number" name="stock" placeholder="Initial Stock" required>
                    <button type="submit" name="add_product" class="btn btn-success">Add to Inventory</button>
                </form>
            </div>
        <?php else: ?>
            <!-- CUSTOMER SECTION: ONLY VISIBLE TO CUSTOMER -->
            <div class="section-card">
                <h3>🛒 My Current Cart</h3>
                <?php
                $cart_query = mysqli_query($conn, "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id=$user_id");
                if(mysqli_num_rows($cart_query) > 0){
                    $grand_total = 0;
                    echo "<ul>";
                    while($item = mysqli_fetch_assoc($cart_query)){
                        $subtotal = $item['price'] * $item['quantity'];
                        $grand_total += $subtotal;
                        echo "<li><b>" . $item['name'] . "</b> - " . $item['quantity'] . " pcs x Tk " . $item['price'] . " = <b>Tk " . $subtotal . "</b></li>";
                    }
                    echo "</ul><p><b>Grand Total: Tk " . $grand_total . "</b></p>";
                    echo "<form method='POST'><button type='submit' name='place_order' class='btn btn-success'>Confirm Purchase</button></form>";
                } else { 
                    echo "<p style='color:#999;'>Your cart is empty. Please add medicines from the list below.</p>"; 
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- COMMON SECTION: MEDICINE LIST (ACTIONS CHANGE BASED ON ROLE) -->
        <div class="section-card">
            <h3>Medicine Inventory</h3>
            <table>
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Price per Unit</th>
                        <th>Availability</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><b><?php echo $row['name']; ?></b></td>
                        <td>Tk <?php echo $row['price']; ?></td>
                        <td>
                            <?php if($row['stock'] > 0): ?>
                                <span class="badge badge-in">IN STOCK: <?php echo $row['stock']; ?></span>
                            <?php else: ?>
                                <span class="badge badge-out">OUT OF STOCK</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($role == 'admin'): ?>
                                <!-- Admin sees Remove button -->
                                <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Remove item?')">Remove</a>
                            <?php else: ?>
                                <!-- Customer sees Add to Cart button -->
                                <?php if($row['stock'] > 0): ?>
                                    <a href="index.php?add_to_cart=<?php echo $row['id']; ?>" class="btn btn-primary">Add to Cart</a>
                                <?php else: ?>
                                    <button disabled class="btn" style="background:#ccc; color:#666;">Unavailable</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- ORDERS SECTION: ADMIN SEES ALL, CUSTOMER SEES THEIR OWN -->
        <div class="section-card">
            <h3>Order History & Delivery Tracking</h3>
            <table style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Items Ordered</th>
                        <th>Total Bill</th>
                        <th>Current Status</th>
                        <th>Delivery Details</th>
                        <?php if($role == 'admin') echo "<th>Control Panel</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $order_sql = ($role == 'admin') ? "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id=u.id" : "SELECT * FROM orders WHERE user_id=$user_id";
                    $orders_res = mysqli_query($conn, $order_sql);
                    while($order = mysqli_fetch_assoc($orders_res)):
                    ?>
                    <tr>
                        <td><?php if($role == 'admin') echo "<b>Buyer: ".$order['username']."</b><br>"; echo $order['product_details']; ?></td>
                        <td>Tk <?php echo $order['total_price']; ?></td>
                        <td><span class="badge" style="background:#f0f0f0; color:#333;"><?php echo $order['status']; ?></span></td>
                        <td>
                            <b>Rider:</b> <?php echo $order['delivery_man_name']; ?><br>
                            <b>Phone:</b> <?php echo $order['delivery_man_phone']; ?>
                        </td>
                        <?php if($role == 'admin'): ?>
                        <td>
                            <form method="POST" style="background:#f9f9f9; padding:5px; border-radius:5px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" style="font-size: 11px;">
                                    <option <?php if($order['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                    <option <?php if($order['status']=='Processing') echo 'selected'; ?>>Processing</option>
                                    <option <?php if($order['status']=='Out for Delivery') echo 'selected'; ?>>Out for Delivery</option>
                                    <option <?php if($order['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                                </select>
                                <input type="text" name="dm_name" placeholder="Rider Name" value="<?php echo $order['delivery_man_name']; ?>" style="font-size: 11px; width:70px;">
                                <input type="text" name="dm_phone" placeholder="Phone" value="<?php echo $order['delivery_man_phone']; ?>" style="font-size: 11px; width:70px;">
                                <button type="submit" name="update_order" class="btn btn-success" style="padding:2px 5px; font-size:10px;">Save</button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>