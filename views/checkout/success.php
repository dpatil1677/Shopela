<div class="success-container" style="margin-top: var(--header-height); padding: 8rem 0; min-height: calc(100vh - var(--header-height)); display: flex; align-items: center; justify-content: center;">
    <div class="text-center" style="max-width: 600px; padding: 4rem; background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-xl);">
        <div class="icon-wrapper" style="width: 100px; height: 100px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; color: var(--clr-success); font-size: 3rem;">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-primary);">Order Confirmed!</h1>
        <p style="font-size: 1.1rem; color: var(--text-secondary); margin-bottom: 2rem;">Thank you for your purchase. Your order has been received and is currently being processed. You will receive an email confirmation shortly.</p>
        
        <div class="order-details" style="background: var(--bg-secondary); padding: 2rem; border-radius: var(--radius-md); margin-bottom: 2.5rem; text-align: left;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <span style="color: var(--text-muted);">Order Number</span>
                <span style="font-weight: 600; color: var(--text-primary);">#SHP-<?php echo rand(100000, 999999); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted);">Estimated Delivery</span>
                <span style="font-weight: 600; color: var(--text-primary);"><?php echo date('M d, Y', strtotime('+3 days')); ?></span>
            </div>
        </div>

        <div class="actions" style="display: flex; align-items: center; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="<?php echo URLROOT; ?>/user/orders" class="btn btn-outline">View Order Details</a>
            <a href="<?php echo URLROOT; ?>/shop" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</div>
