<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? 'Admin Panel'; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: var(--bg-secondary); }
        .admin-sidebar { width: 280px; background: var(--bg-card); border-right: 1px solid var(--border-color); flex-shrink: 0; display: flex; flex-direction: column; overflow-y: auto; }
        .admin-main { flex-grow: 1; display: flex; flex-direction: column; overflow-y: auto; overflow-x: hidden; }
        .admin-header { height: var(--header-height); background: var(--bg-card); border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; }
        .admin-content { padding: 2.5rem; }
        
        .sidebar-brand { height: var(--header-height); display: flex; align-items: center; justify-content: center; border-bottom: 1px solid var(--border-color); font-size: 1.5rem; font-weight: 800; color: var(--text-primary); }
        .sidebar-brand span { color: var(--clr-accent); }
        
        .nav-vertical { list-style: none; padding: 1.5rem 0; margin: 0; }
        .nav-vertical li { margin-bottom: 0.5rem; }
        .nav-vertical a { display: flex; align-items: center; gap: 1rem; padding: 1rem 2rem; color: var(--text-secondary); font-weight: 500; transition: all var(--transition-fast); }
        .nav-vertical a:hover, .nav-vertical a.active { background: rgba(255, 69, 0, 0.05); color: var(--clr-accent); border-right: 3px solid var(--clr-accent); }
        .nav-vertical i { font-size: 1.2rem; width: 20px; text-align: center; }
        
        .stat-card { background: var(--bg-card); border-radius: var(--radius-lg); padding: 1.5rem; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); display: flex; align-items: center; gap: 1.5rem; transition: transform var(--transition-fast); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
        .stat-icon { width: 60px; height: 60px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .stat-info h3 { font-size: 2rem; margin-bottom: 0; color: var(--text-primary); }
        .stat-info p { margin-bottom: 0; color: var(--text-secondary); font-size: 0.9rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
        
        table.admin-table { width: 100%; border-collapse: collapse; background: var(--bg-card); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
        table.admin-table th, table.admin-table td { padding: 1rem 1.5rem; text-align: left; border-bottom: 1px solid var(--border-color); }
        table.admin-table th { background: var(--bg-secondary); color: var(--text-secondary); font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        table.admin-table tr:last-child td { border-bottom: none; }
        table.admin-table tr:hover td { background: var(--bg-card-hover); }
        
        .status-badge { padding: 0.3rem 0.8rem; border-radius: var(--radius-full); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: rgba(245, 158, 11, 0.1); color: var(--clr-warning); }
        .status-completed { background: rgba(16, 185, 129, 0.1); color: var(--clr-success); }
        .status-cancelled { background: rgba(239, 68, 68, 0.1); color: var(--clr-danger); }
    </style>
</head>
<body class="light-mode">
    <div id="toast-container" class="toast-container"></div>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <a href="<?php echo URLROOT; ?>/admin">Shoe<span>pla</span>.</a>
            </div>
            
            <ul class="nav-vertical">
                <li><a href="<?php echo URLROOT; ?>/admin" class="<?php echo ($data['title'] == 'Dashboard') ? 'active' : ''; ?>"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="<?php echo URLROOT; ?>/admin/products" class="<?php echo ($data['title'] == 'Manage Products' || $data['title'] == 'Add New Product' || $data['title'] == 'Edit Product') ? 'active' : ''; ?>"><i class="fa-solid fa-box"></i> Products</a></li>
                <li><a href="<?php echo URLROOT; ?>/admin/orders" class="<?php echo ($data['title'] == 'Manage Orders' || $data['title'] == 'Order Details') ? 'active' : ''; ?>"><i class="fa-solid fa-cart-arrow-down"></i> Orders</a></li>
                <li><a href="<?php echo URLROOT; ?>/admin/users" class="<?php echo ($data['title'] == 'Manage Users') ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i> Users</a></li>
                <li><a href="<?php echo URLROOT; ?>/admin/categories"><i class="fa-solid fa-layer-group"></i> Categories</a></li>
                <li><a href="<?php echo URLROOT; ?>/admin/settings"><i class="fa-solid fa-gear"></i> Settings</a></li>
                <li><a href="<?php echo URLROOT; ?>" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Live Site</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div style="font-weight: 500; color: var(--text-secondary);">
                    Overview / <span style="color: var(--text-primary);"><?php echo $data['title']; ?></span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <button id="theme-toggle" class="action-btn" aria-label="Toggle dark mode">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=random" style="width: 40px; height: 40px; border-radius: 50%;">
                        <div>
                            <div style="font-weight: 600; font-size: 0.9rem;"><?php echo $_SESSION['user_name']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Administrator</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="admin-content">
                <?php 
                // Render the specific admin view here
                // Note: MVC view function doesn't easily let us wrap layouts like this cleanly without capturing output buffer
                // For simplicity, we assume this file includes the actual component below it, OR this layout is loaded manually.
                ?>
