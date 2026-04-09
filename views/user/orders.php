<div class="user-container" style="margin-top: var(--header-height); padding: 4rem 0;">
    <div class="container" style="display: grid; grid-template-columns: 250px 1fr; gap: 3rem;">
        
        <!-- Sidebar Navigation (Same as profile) -->
        <aside class="user-sidebar" style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); height: fit-content;">
            <div style="text-align: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 2rem;">
                <h3 style="font-size: 1.2rem; margin-bottom: 0.2rem;"><?php echo $_SESSION['user_name']; ?></h3>
            </div>
            
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;"><a href="<?php echo URLROOT; ?>/user/profile" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--text-secondary); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-regular fa-user"></i> Account Details</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="<?php echo URLROOT; ?>/user/orders" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--clr-accent); background: rgba(255, 69, 0, 0.05); border-radius: var(--radius-sm); font-weight: 600;"><i class="fa-solid fa-box-open"></i> Order History</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--text-secondary); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-solid fa-location-dot"></i> Saved Addresses</a></li>
                <li style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color);"><a href="<?php echo URLROOT; ?>/auth/logout" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--clr-danger); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="user-content">
            <h1 style="font-size: 2rem; margin-bottom: 2rem;">Order History</h1>
            
            <?php if(empty($data['orders'])) : ?>
                <div style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 5rem 3rem; text-align: center; box-shadow: var(--shadow-sm);">
                    <i class="fa-solid fa-box-open" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">No orders found.</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 2rem;">You haven't placed any orders yet. Start exploring our premium collection.</p>
                    <a href="<?php echo URLROOT; ?>/shop" class="btn btn-primary">Browse Shop</a>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php foreach($data['orders'] as $order): ?>
                        <div class="order-card" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                    <h3 style="font-size: 1.2rem; margin: 0;"><?php echo $order->order_number; ?></h3>
                                    <?php if($order->status == 'delivered'): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: var(--clr-success); padding: 0.2rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">Delivered</span>
                                    <?php else: ?>
                                        <span style="background: rgba(59, 130, 246, 0.1); color: var(--clr-info); padding: 0.2rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">Processing</span>
                                    <?php endif; ?>
                                </div>
                                <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">Placed on <?php echo date('F j, Y', strtotime($order->date)); ?></p>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 800; font-size: 1.3rem; color: var(--text-primary); margin-bottom: 0.5rem;">$<?php echo number_format($order->total, 2); ?></div>
                                <a href="#" style="color: var(--clr-accent); font-weight: 600; font-size: 0.9rem;">View Details <i class="fa-solid fa-arrow-right" style="margin-left: 0.3rem;"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
