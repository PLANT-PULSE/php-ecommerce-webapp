<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Adi Store Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <header class="bg-indigo-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <a href="admin_dashboard.php" class="text-2xl font-bold">Adi Store Admin</a>
                <nav>
                    <ul class="flex space-x-4">
                        <li><a href="admin_dashboard.php" class="hover:text-indigo-200 transition-colors">Dashboard</a></li>
                        <li><a href="admin_products.php" class="hover:text-indigo-200 transition-colors">Products</a></li>
                        <li><a href="admin_orders.php" class="hover:text-indigo-200 transition-colors">Orders</a></li>
                        <li><a href="admin_add_blog.php" class="hover:text-indigo-200 transition-colors">Blog</a></li>
                        <li><a href="admin_users.php" class="hover:text-indigo-200 transition-colors">Users</a></li>
                        <li><a href="logout.php" class="hover:text-indigo-200 transition-colors">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-8">
        <?php echo $content; ?>
    </main>

    <footer class="bg-gray-800 text-white py-4">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Adi Store Admin. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>