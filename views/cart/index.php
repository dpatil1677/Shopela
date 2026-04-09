<div class="cart-container" style="margin-top: var(--header-height); padding: 4rem 0;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Your Cart</h1>

        <?php if(empty($data['cart_items'])) : ?>
            <div class="empty-cart text-center" style="padding: 5rem 0; background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <i class="fa-solid fa-cart-arrow-down" style="font-size: 5rem; color: var(--border-color); margin-bottom: 1.5rem;"></i>
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Your cart is currently empty.</h2>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Looks like you haven't made your choice yet.</p>
                <a href="<?php echo URLROOT; ?>/shop" class="btn btn-primary" style="padding: 1rem 3rem;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout" style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                
                <!-- Cart Items List -->
                <div class="cart-items">
                    <div style="background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); overflow: hidden;">
                        <!-- Headers -->
                        <div style="display: grid; grid-template-columns: 3fr 1fr 1fr; padding: 1rem 2rem; background: var(--bg-secondary); border-bottom: 1px solid var(--border-color); font-weight: 600; font-size: 0.9rem; text-transform: uppercase;">
                            <div>Product Details</div>
                            <div class="text-center">Quantity</div>
                            <div class="text-center">Total</div>
                        </div>

                        <!-- Items -->
                        <?php foreach($data['cart_items'] as $item) : ?>
                            <div class="cart-item-row" style="display: grid; grid-template-columns: 3fr 1fr 1fr; padding: 2rem; border-bottom: 1px solid var(--border-color); align-items: center; transition: background 0.2s ease;">
                                <div style="display: flex; gap: 1.5rem;">
                                    <img src="<?php echo $item['image']; ?>" alt="Product" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-sm); box-shadow: var(--shadow-sm); transition: transform 0.3s ease;">
                                    <div>
                                        <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;"><?php echo $item['brand']; ?></span>
                                        <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;"><a href="<?php echo URLROOT; ?>/shop/show/<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a></h3>
                                        <div style="color: var(--text-secondary); font-size: 0.9rem; display: flex; gap: 1rem;">
                                            <span>Size: <?php echo $item['size']; ?></span>
                                            <span>Color: <?php echo $item['color']; ?></span>
                                        </div>
                                        <a href="<?php echo URLROOT; ?>/cart/remove/<?php echo $item['session_key']; ?>" style="color: var(--clr-danger); font-size: 0.85rem; display: inline-block; margin-top: 0.8rem;"><i class="fa-solid fa-trash-can"></i> Remove</a>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <form action="<?php echo URLROOT; ?>/cart/update" method="POST" style="display: flex; gap: 0.5rem; justify-content: center; align-items: center;">
                                        <input type="hidden" name="key" value="<?php echo $item['session_key']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="10" style="width: 60px; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); text-align: center; background: var(--bg-main); color: var(--text-primary);">
                                        <button type="submit" style="color: var(--clr-accent); cursor: pointer;"><i class="fa-solid fa-rotate-right"></i></button>
                                    </form>
                                </div>
                                
                                <div class="text-center" style="font-weight: 700; font-size: 1.1rem; color: var(--text-primary);">
                                    $<?php echo number_format($item['subtotal'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="cart-summary">
                    <div style="background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); padding: 2rem;">
                        <h3 style="font-size: 1.5rem; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">Order Summary</h3>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-secondary);">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($data['total'], 2); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-secondary);">
                            <span>Shipping</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; color: var(--text-secondary);">
                            <span>Tax</span>
                            <span>Calculated at checkout</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; padding-top: 1rem; border-top: 2px dashed var(--border-color); font-weight: 800; font-size: 1.5rem; color: var(--text-primary);">
                            <span>Total</span>
                            <span>$<?php echo number_format($data['total'], 2); ?></span>
                        </div>

                        <a href="<?php echo URLROOT; ?>/checkout" class="btn btn-primary" style="width: 100%; padding: 1rem 0; font-size: 1.1rem; border-radius: var(--radius-md);">Proceed to Checkout</a>

                        <div style="margin-top: 2rem;">
                            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.5rem;">Accepted Payment Methods</p>
                            <div style="display: flex; gap: 0.5rem; font-size: 1.5rem; color: var(--text-muted);">
                                <i class="fa-brands fa-cc-visa"></i>
                                <i class="fa-brands fa-cc-mastercard"></i>
                                <i class="fa-brands fa-cc-amex"></i>
                                <i class="fa-brands fa-cc-paypal"></i>
                                <i class="fa-brands fa-cc-apple-pay"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.cart-item-row:hover {
    background: rgba(0,0,0,0.01) !important;
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}
.cart-item-row:hover img {
    transform: scale(1.05);
}
</style>
