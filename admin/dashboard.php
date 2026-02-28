<?php
require_once '../config/config.php';
require_once '../config/db.php';
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get current page/section
$page = $_GET['page'] ?? 'dashboard';

// Logout functionality
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Handle different operations based on page
$message = '';
$products = [];
$orders = [];
$users = [];

// Fetch data based on page
try {
    if ($page === 'products' || $page === 'dashboard') {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
        $product_count = $stmt->fetch()['total'];

        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 10");
        $products = $stmt->fetchAll();
    }

    if ($page === 'orders' || $page === 'dashboard') {
        // Assuming orders table exists
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
        $order_count = $stmt->fetch()['total'] ?? 0;

        $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
        $orders = $stmt->fetchAll() ?? [];
    }

    if ($page === 'users' || $page === 'dashboard') {
        // Assuming users table exists
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $user_count = $stmt->fetch()['total'] ?? 0;

        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10");
        $users = $stmt->fetchAll() ?? [];
    }

    // Handle product operations
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'products') {
        if (isset($_POST['add_product'])) {
            $name = trim($_POST['name']);
            $category = trim($_POST['category']);
            $description = trim($_POST['description']);
            $price = trim($_POST['price']);
            $image_url = trim($_POST['image_url']);

            if (empty($name) || empty($price) || !is_numeric($price) || $price < 0) {
                $message = 'Invalid input. Name and valid price are required.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO products (name, category, description, price, image_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $category, $description, $price, $image_url]);
                $message = 'Product added successfully.';
                header("Location: dashboard.php?page=products");
                exit;
            }
        } elseif (isset($_POST['edit_product'])) {
            $id = $_POST['id'];
            $name = trim($_POST['name']);
            $category = trim($_POST['category']);
            $description = trim($_POST['description']);
            $price = trim($_POST['price']);
            $image_url = trim($_POST['image_url']);

            if (empty($name) || empty($price) || !is_numeric($price) || $price < 0) {
                $message = 'Invalid input. Name and valid price are required.';
            } else {
                $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, description = ?, price = ?, image_url = ? WHERE id = ?");
                $stmt->execute([$name, $category, $description, $price, $image_url, $id]);
                $message = 'Product updated successfully.';
                header("Location: dashboard.php?page=products");
                exit;
            }
        } elseif (isset($_POST['delete_product'])) {
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Product deleted successfully.';
            header("Location: dashboard.php?page=products");
            exit;
        }
    }

} catch (PDOException $e) {
    $message = 'Database error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sweet Delights</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 2rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-logo {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-subtitle {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .sidebar-menu {
            list-style: none;
            padding: 2rem 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 1rem 2rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #fff;
        }

        .sidebar-menu i {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
        }

        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 2rem;
            color: #2d3748;
            margin: 0;
        }

        .page-subtitle {
            color: #718096;
            margin: 0.5rem 0 0 0;
            font-size: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
        }

        .stat-info h3 {
            margin: 0;
            font-size: 2rem;
            color: #2d3748;
        }

        .stat-info p {
            margin: 0.25rem 0 0 0;
            color: #718096;
            font-size: 0.9rem;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .content-title {
            font-size: 1.5rem;
            color: #2d3748;
            margin: 0;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        .btn-danger {
            background: #fed7d7;
            color: #c53030;
        }

        .btn-danger:hover {
            background: #feb2b2;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .table th, .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .table th {
            background: #f7fafc;
            font-weight: 600;
            color: #2d3748;
        }

        .table tr:hover {
            background: #f7fafc;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .message.success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }

        .message.error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #feb2b2;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-title {
            font-size: 1.5rem;
            color: #2d3748;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #718096;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">Sweet Delights</div>
                <div class="sidebar-subtitle">Admin Panel</div>
            </div>

            <ul class="sidebar-menu">
                <li><a href="?page=dashboard" class="<?php echo $page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="?page=products" class="<?php echo $page === 'products' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="?page=orders" class="<?php echo $page === 'orders' ? 'active' : ''; ?>"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="?page=users" class="<?php echo $page === 'users' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a></li>
                <li><a href="?page=content" class="<?php echo $page === 'content' ? 'active' : ''; ?>"><i class="fas fa-edit"></i> Content</a></li>
                <li><a href="?page=analytics" class="<?php echo $page === 'analytics' ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> Analytics</a></li>
                <li><a href="?page=settings" class="<?php echo $page === 'settings' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>

            <div class="sidebar-footer">
                <form method="POST" action="">
                    <button type="submit" name="logout" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">
                        <?php
                        $pageTitles = [
                            'dashboard' => 'Dashboard',
                            'products' => 'Products Management',
                            'orders' => 'Orders Management',
                            'users' => 'Customer Management',
                            'content' => 'Content Management',
                            'analytics' => 'Analytics & Reports',
                            'settings' => 'Settings'
                        ];
                        echo $pageTitles[$page] ?? 'Dashboard';
                        ?>
                    </h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($page === 'dashboard'): ?>
                <!-- Dashboard Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $product_count ?? 0; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $order_count ?? 0; ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $user_count ?? 0; ?></h3>
                            <p>Total Customers</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white;">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>$0.00</h3>
                            <p>Total Revenue</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Recent Products</h2>
                        <a href="?page=products" class="btn btn-primary">View All</a>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($products, 0, 5) as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                                    <td><span style="color: #48bb78;">Active</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page === 'products'): ?>
                <!-- Products Management -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">All Products</h2>
                        <button class="btn btn-primary" onclick="showAddModal()">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                                    <td>
                                        <button class="btn btn-secondary" onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['category']); ?>', '<?php echo addslashes($product['description']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['image_url']); ?>')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" name="delete_product" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page === 'orders'): ?>
                <!-- Orders Management -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Orders Management</h2>
                    </div>
                    <p>Orders management functionality will be implemented here.</p>
                </div>

            <?php elseif ($page === 'users'): ?>
                <!-- Users Management -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Customer Management</h2>
                    </div>
                    <p>Customer management functionality will be implemented here.</p>
                </div>

            <?php elseif ($page === 'content'): ?>
                <!-- Content Management -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Content Management</h2>
                    </div>
                    <p>Content management functionality will be implemented here.</p>
                </div>

            <?php elseif ($page === 'analytics'): ?>
                <!-- Analytics -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Analytics & Reports</h2>
                    </div>
                    <p>Analytics and reporting functionality will be implemented here.</p>
                </div>

            <?php elseif ($page === 'settings'): ?>
                <!-- Settings -->
                <div class="content-card">
                    <div class="content-header">
                        <h2 class="content-title">Settings</h2>
                    </div>
                    <p>Settings functionality will be implemented here.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Add Product Modal -->
    <div id="add-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add New Product</h3>
                <button class="modal-close" onclick="hideAddModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Price *</label>
                        <input type="number" name="price" step="0.01" min="0" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="url" name="image_url" class="form-input">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea"></textarea>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="edit-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Product</h3>
                <button class="modal-close" onclick="hideEditModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" id="edit-id" name="id">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Name *</label>
                        <input type="text" id="edit-name" name="name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <input type="text" id="edit-category" name="category" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Price *</label>
                        <input type="number" id="edit-price" name="price" step="0.01" min="0" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="url" id="edit-image_url" name="image_url" class="form-input">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea id="edit-description" name="description" class="form-textarea"></textarea>
                </div>
                <button type="submit" name="edit_product" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
            </form>
        </div>
    </div>

    <script>
        function showAddModal() {
            document.getElementById('add-modal').classList.add('show');
        }

        function hideAddModal() {
            document.getElementById('add-modal').classList.remove('show');
        }

        function showEditModal() {
            document.getElementById('edit-modal').classList.add('show');
        }

        function hideEditModal() {
            document.getElementById('edit-modal').classList.remove('show');
        }

        function editProduct(id, name, category, description, price, image) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-category').value = category;
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-price').value = price;
            document.getElementById('edit-image_url').value = image;
            showEditModal();
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('add-modal');
            const editModal = document.getElementById('edit-modal');
            if (event.target == addModal) {
                hideAddModal();
            }
            if (event.target == editModal) {
                hideEditModal();
            }
        }
    </script>
</body>
</html>