<?php require_once '../views/layouts/admin.php'; ?>

<!-- Admin Overview Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--clr-success);">
            <i class="fa-solid fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <p>Total Revenue</p>
            <h3>$<?php echo number_format($data['total_sales'], 2); ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--clr-info);">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="stat-info">
            <p>Total Orders</p>
            <h3><?php echo number_format($data['total_orders']); ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--clr-warning);">
            <i class="fa-solid fa-box"></i>
        </div>
        <div class="stat-info">
            <p>Products</p>
            <h3><?php echo number_format($data['total_products']); ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 69, 0, 0.1); color: var(--clr-accent);">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
            <p>Customers</p>
            <h3><?php echo number_format($data['total_customers']); ?></h3>
        </div>
    </div>
</div>

<!-- Charts & Tables Layout -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Recent Orders Table -->
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="font-size: 1.5rem; margin: 0;">Recent Orders</h2>
            <a href="<?php echo URLROOT; ?>/admin/orders" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem;">View All</a>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['recent_orders'] as $order): ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo $order->order_number; ?></td>
                    <td><?php echo $order->customer; ?></td>
                    <td style="color: var(--text-secondary);"><?php echo $order->date; ?></td>
                    <td style="font-weight: 600;">$<?php echo number_format($order->total, 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $order->status; ?>"><?php echo ucfirst($order->status); ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Top Selling Categories Placeholder -->
    <div>
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Top Categories</h2>
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 1.5rem; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: rgba(255, 69, 0, 0.1); color: var(--clr-accent); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-shoe-prints"></i></div>
                    <div>
                        <div style="font-weight: 600;">Sneakers</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">45% of sales</div>
                    </div>
                </div>
                <div style="font-weight: 700; color: var(--text-primary);">$5,600</div>
            </div>
            
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1); color: var(--clr-info); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-person-running"></i></div>
                    <div>
                        <div style="font-weight: 600;">Running</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">30% of sales</div>
                    </div>
                </div>
                <div style="font-weight: 700; color: var(--text-primary);">$3,750</div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.1); color: var(--clr-success); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-mitten"></i></div>
                    <div>
                        <div style="font-weight: 600;">Casuals</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">25% of sales</div>
                    </div>
                </div>
                <div style="font-weight: 700; color: var(--text-primary);">$3,100</div>
            </div>
        </div>
    </div>
</div>

            </div> <!-- End admin-content -->
        </main>
    </div> <!-- End admin-layout -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
