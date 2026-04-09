<header class="main-header">
    <div class="header-container">
        <a href="<?php echo URLROOT; ?>" class="logo">
            Shoe<span>pla</span>.
        </a>

        <button class="mobile-menu-toggle" aria-label="Toggle menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="main-nav">
            <ul class="nav-list">
                <li><a href="<?php echo URLROOT; ?>" class="nav-link">Home</a></li>
                <li><a href="<?php echo URLROOT; ?>/shop" class="nav-link">Shop</a></li>
                <li><a href="<?php echo URLROOT; ?>/shop/category/men" class="nav-link">Men</a></li>
                <li><a href="<?php echo URLROOT; ?>/shop/category/women" class="nav-link">Women</a></li>
                <li><a href="<?php echo URLROOT; ?>/shop/category/kids" class="nav-link">Kids</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <!-- Theme Toggle -->
            <button id="theme-toggle" class="action-btn" aria-label="Toggle dark mode">
                <i class="fa-solid fa-moon"></i>
            </button>
            
            <!-- Search -->
            <button class="action-btn search-btn" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <!-- User Auth / Profile -->
            <div class="dropdown-wrapper">
                <button class="action-btn user-btn" aria-label="User account">
                    <i class="fa-regular fa-user"></i>
                </button>
                <div class="dropdown-menu">
                    <?php if(isset($_SESSION['user_id'])) : ?>
                        <a href="<?php echo URLROOT; ?>/user/profile" class="dropdown-item">My Profile</a>
                        <a href="<?php echo URLROOT; ?>/user/orders" class="dropdown-item">Orders</a>
                        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') : ?>
                            <a href="<?php echo URLROOT; ?>/admin" class="dropdown-item">Admin Panel</a>
                        <?php endif; ?>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo URLROOT; ?>/auth/logout" class="dropdown-item text-danger">Logout</a>
                    <?php else : ?>
                        <a href="<?php echo URLROOT; ?>/auth/login" class="dropdown-item">Log In</a>
                        <a href="<?php echo URLROOT; ?>/auth/register" class="dropdown-item">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Cart -->
            <a href="<?php echo URLROOT; ?>/cart" class="action-btn cart-btn" aria-label="Shopping cart">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-badge" id="cart-count">0</span>
            </a>
        </div>
    </div>
</header>
