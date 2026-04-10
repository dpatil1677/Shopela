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
                    <td><?php echo $order->first_name . ' ' . $order->last_name; ?></td>
                    <td style="color: var(--text-secondary);"><?php echo date('M d, Y', strtotime($order->created_at)); ?></td>
                    <td style="font-weight: 600;">$<?php echo number_format($order->total_amount, 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $order->status; ?>"><?php echo ucfirst($order->status); ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Low Stock Alerts -->
        <div style="margin-top: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="font-size: 1.5rem; margin: 0; color: var(--clr-danger);">Low Stock Alerts</h2>
                <a href="<?php echo URLROOT; ?>/admin/products" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Manage Inventory</a>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Stock Remaining</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['low_stock'])): ?>
                    <tr><td colspan="4" class="text-center">All products are well stocked.</td></tr>
                    <?php else: ?>
                        <?php foreach($data['low_stock'] as $p): ?>
                        <tr>
                            <td><?php echo $p->name; ?></td>
                            <td><span style="color: var(--clr-danger); font-weight: 700;"><?php echo $p->stock; ?> left</span></td>
                            <td>$<?php echo $p->price; ?></td>
                            <td><a href="<?php echo URLROOT; ?>/admin/edit_product/<?php echo $p->id; ?>" style="color: var(--clr-accent);"><i class="fa-solid fa-pen-to-square"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Sidebar Section -->
    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
        <!-- Recent Users -->
        <div>
            <h2 style="font-size: 1.3rem; margin-bottom: 1rem;">Recent Signups</h2>
            <div style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 1.5rem; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <?php foreach($data['recent_users'] as $u): ?>
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.2rem;">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($u->first_name); ?>&background=random" style="width: 40px; height: 40px; border-radius: 50%;">
                        <div>
                            <div style="font-weight: 600; font-size: 0.9rem;"><?php echo $u->first_name . ' ' . $u->last_name; ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($u->created_at)); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <a href="<?php echo URLROOT; ?>/admin/users" style="display: block; text-align: center; font-size: 0.85rem; color: var(--clr-accent); margin-top: 1rem; font-weight: 600;">View All Users</a>
            </div>
        </div>

        <!-- Top Selling Categories Placeholder -->
        <div>
            <h2 style="font-size: 1.3rem; margin-bottom: 1rem;">Top Categories</h2>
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
</div>

            </div> <!-- End admin-content -->
        </main>
    </div> <!-- End admin-layout -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
