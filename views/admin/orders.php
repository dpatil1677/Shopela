<?php require_once '../views/layouts/admin.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin: 0;">Orders Management</h1>
</div>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <!-- Tools -->
    <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <div style="position: relative; width: 300px;">
            <input type="text" placeholder="Search orders..." style="width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
        </div>
        
        <select style="padding: 0.6rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <option value="all">All Status</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <!-- Table -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['orders'])): ?>
            <tr>
                <td colspan="6" class="text-center" style="padding: 3rem;">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                    <p>No orders found.</p>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach($data['orders'] as $order): ?>
                <tr>
                    <td style="font-weight: 700; color: var(--clr-accent);">#<?php echo $order->order_number; ?></td>
                    <td>
                        <div style="font-weight: 600; color: var(--text-primary);"><?php echo $order->first_name . ' ' . $order->last_name; ?></div>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($order->created_at)); ?></td>
                    <td style="font-weight: 600;">$<?php echo number_format($order->total_amount, 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $order->status; ?>">
                            <?php echo ucfirst($order->status); ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="<?php echo URLROOT; ?>/admin/order_details/<?php echo $order->id; ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                            View Details
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <span style="color: var(--text-secondary); font-size: 0.9rem;">Total <?php echo count($data['orders']); ?> orders</span>
    </div>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
