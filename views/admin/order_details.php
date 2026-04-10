<?php require_once '../views/layouts/admin.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo URLROOT; ?>/admin/orders" style="color: var(--text-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500;">
        <i class="fa-solid fa-arrow-left"></i> Back to Orders
    </a>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
        <h1 style="font-size: 2rem; margin: 0;">Order #<?php echo $data['order']->order_number; ?></h1>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <span class="status-badge status-<?php echo $data['order']->status; ?>" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                <?php echo ucfirst($data['order']->status); ?>
            </span>
            <form action="<?php echo URLROOT; ?>/admin/order_details/<?php echo $data['order']->id; ?>" method="POST" style="display: flex; gap: 0.5rem;">
                <select name="status" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-card); color: var(--text-primary);">
                    <option value="pending" <?php echo ($data['order']->status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo ($data['order']->status == 'processing') ? 'selected' : ''; ?>>Processing</option>
                    <option value="shipped" <?php echo ($data['order']->status == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                    <option value="delivered" <?php echo ($data['order']->status == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                    <option value="cancelled" <?php echo ($data['order']->status == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Update</button>
            </form>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Left Column: Order Items -->
    <div>
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
                <h3 style="margin: 0;">Order Items</h3>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['items'] as $item): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo $item->product_name; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Size: <?php echo $item->size; ?>, Color: <?php echo $item->color_name; ?></div>
                        </td>
                        <td>$<?php echo number_format($item->price, 2); ?></td>
                        <td><?php echo $item->quantity; ?></td>
                        <td class="text-right" style="font-weight: 600;">$<?php echo number_format($item->price * $item->quantity, 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right" style="padding: 1.5rem; font-weight: 600;">Total Amount:</td>
                        <td class="text-right" style="padding: 1.5rem; font-weight: 700; color: var(--clr-accent); font-size: 1.2rem;">
                            $<?php echo number_format($data['order']->total_amount, 2); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Right Column: Customer & Payment Info -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <!-- Customer Info -->
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); padding: 1.5rem;">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem;">Customer Details</h3>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($data['order']->first_name . ' ' . $data['order']->last_name); ?>&background=random" style="width: 50px; height: 50px; border-radius: 50%;">
                <div>
                    <div style="font-weight: 700;"><?php echo $data['order']->first_name . ' ' . $data['order']->last_name; ?></div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Customer Since: <?php echo date('M Y'); ?></div>
                </div>
            </div>
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Email</div>
                <div style="font-weight: 500;"><?php echo $data['order']->email; ?></div>
            </div>
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Phone</div>
                <div style="font-weight: 500;"><?php echo $data['order']->phone; ?></div>
            </div>
        </div>

        <!-- Shipping Info -->
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); padding: 1.5rem;">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem;">Shipping Address</h3>
            <p style="white-space: pre-line; line-height: 1.6; color: var(--text-secondary);">
                <?php echo $data['order']->shipping_address; ?>
            </p>
        </div>

        <!-- Payment Info -->
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); padding: 1.5rem;">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem;">Payment Info</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.8rem;">
                <span style="color: var(--text-secondary);">Method:</span>
                <span style="font-weight: 600; text-transform: uppercase;"><?php echo $data['order']->payment_method; ?></span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--text-secondary);">Status:</span>
                <span style="font-weight: 600; color: <?php echo ($data['order']->payment_status == 'completed') ? 'var(--clr-success)' : 'var(--clr-warning)'; ?>;">
                    <?php echo ucfirst($data['order']->payment_status); ?>
                </span>
            </div>
        </div>
    </div>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
