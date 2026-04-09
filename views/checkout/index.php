<div class="checkout-container" style="margin-top: var(--header-height); padding: 4rem 0; background: var(--bg-secondary); min-height: calc(100vh - var(--header-height));">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Checkout</h1>

        <form action="<?php echo URLROOT; ?>/checkout/process" method="POST" id="checkout-form">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                
                <!-- Forms Section -->
                <div class="checkout-forms" style="display: flex; flex-direction: column; gap: 2rem;">
                    
                    <!-- Contact Information -->
                    <div class="checkout-box" style="background: var(--bg-card); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                        <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">1. Contact Information</h3>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                            <input type="email" value="<?php echo $_SESSION['user_email']; ?>" readonly style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-secondary); color: var(--text-muted); cursor: not-allowed;">
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+1 (555) 000-0000" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="checkout-box" style="background: var(--bg-card); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                        <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">2. Shipping Address</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">First Name</label>
                                <input type="text" name="first_name" required style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Last Name</label>
                                <input type="text" name="last_name" required style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                            </div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Address</label>
                            <input type="text" name="address" required placeholder="Street address or P.O. Box" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                        </div>
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">City</label>
                                <input type="text" name="city" required style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">State</label>
                                <input type="text" name="state" required style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Zip Code</label>
                                <input type="text" name="zip" required style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details (Simulation) -->
                    <div class="checkout-box" style="background: var(--bg-card); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                        <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">3. Payment Details</h3>
                        
                        <div class="payment-methods" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                            <label style="flex: 1; border: 2px solid var(--clr-accent); border-radius: var(--radius-md); padding: 1rem; text-align: center; cursor: pointer; background: rgba(255, 69, 0, 0.05);">
                                <input type="radio" name="payment_method" value="credit_card" checked style="display: none;">
                                <i class="fa-regular fa-credit-card" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--clr-accent);"></i>
                                <div style="font-weight: 600; color: var(--clr-accent);">Credit Card</div>
                            </label>
                            <label style="flex: 1; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1rem; text-align: center; cursor: pointer;">
                                <input type="radio" name="payment_method" value="paypal" style="display: none;">
                                <i class="fa-brands fa-paypal" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-secondary);"></i>
                                <div style="font-weight: 600; color: var(--text-secondary);">PayPal</div>
                            </label>
                        </div>

                        <div id="credit-card-form">
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Card Number</label>
                                <div style="position: relative;">
                                    <input type="text" placeholder="0000 0000 0000 0000" style="width: 100%; padding: 0.8rem 1rem 0.8rem 2.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                                    <i class="fa-regular fa-credit-card" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Expiration Date</label>
                                    <input type="text" placeholder="MM/YY" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">CVV</label>
                                    <input type="text" placeholder="123" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="checkout-summary">
                    <div style="background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); padding: 2.5rem; position: sticky; top: calc(var(--header-height) + 2rem);">
                        <h3 style="font-size: 1.5rem; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">Order Summary</h3>
                        
                        <div class="summary-items" style="margin-bottom: 2rem;">
                            <!-- Items would be looped here in a real scenario -->
                            <p style="color: var(--text-secondary); font-size: 0.9rem; font-style: italic;">Items calculation based on cart data.</p>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-secondary);">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($data['total'], 2); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-secondary);">
                            <span>Shipping</span>
                            <span>$15.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; color: var(--text-secondary);">
                            <span>Tax (8%)</span>
                            <span>$<?php echo number_format($data['total'] * 0.08, 2); ?></span>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; padding-top: 1rem; border-top: 2px dashed var(--border-color); font-weight: 800; font-size: 1.5rem; color: var(--text-primary);">
                            <span>Total</span>
                            <span>$<?php echo number_format($data['total'] + 15 + ($data['total'] * 0.08), 2); ?></span>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; border-radius: var(--radius-md); display: flex; justify-content: center; align-items: center; gap: 0.5rem;">
                            <i class="fa-solid fa-lock"></i> Place Order
                        </button>
                        <p style="text-align: center; margin-top: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                            <i class="fa-solid fa-shield-halved"></i> Your payment information is encrypted and secure.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
