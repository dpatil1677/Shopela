<?php $product = $data['product']; ?>
<div class="product-details-container" style="margin-top: var(--header-height); padding: 4rem 0;">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav style="margin-bottom: 2rem; font-size: 0.9rem; color: var(--text-secondary);">
            <a href="<?php echo URLROOT; ?>" style="color: var(--clr-accent);">Home</a> &gt; 
            <a href="<?php echo URLROOT; ?>/shop/category/<?php echo strtolower($product->category_name); ?>" style="color: var(--text-secondary);"><?php echo $product->category_name; ?></a> &gt; 
            <span style="color: var(--text-primary);"><?php echo $product->name; ?></span>
        </nav>

        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 4rem; margin-bottom: 5rem;">
            <!-- Images Gallery -->
            <div class="product-gallery" style="display: flex; gap: 1rem;">
                <div class="thumbnail-list" style="display: flex; flex-direction: column; gap: 1rem; width: 80px;">
                    <!-- Placeholder Thumbnails -->
                    <div style="width: 100%; aspect-ratio: 1; border: 2px solid var(--clr-accent); border-radius: var(--radius-sm); overflow: hidden; cursor: pointer;">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="width: 100%; aspect-ratio: 1; border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden; cursor: pointer;">
                        <img src="https://images.unsplash.com/photo-1608231387042-66d1f73070ea?q=80&w=200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                
                <div class="main-image" style="flex-grow: 1; border-radius: var(--radius-md); overflow: hidden; background: var(--bg-secondary); position: relative; cursor: crosshair;">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200&auto=format&fit=crop" id="zoom-img" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php if($product->discount_price) : ?>
                        <span style="position: absolute; top: 1.5rem; left: 1.5rem; background: var(--clr-danger); color: #FFF; padding: 0.4rem 1rem; border-radius: var(--radius-full); font-weight: 700;">SALE</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-panel">
                <span style="color: var(--clr-accent); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;"><?php echo $product->brand; ?></span>
                <h1 style="font-size: 2.5rem; margin-bottom: 1rem; line-height: 1.1;"><?php echo $product->name; ?></h1>
                
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                    <div style="color: var(--clr-warning); font-size: 1.1rem;">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star-half-stroke"></i>
                    </div>
                    <a href="#reviews" style="color: var(--text-muted); text-decoration: underline;">(124 Reviews)</a>
                </div>

                <div class="price-block" style="margin-bottom: 2rem; display: flex; align-items: flex-end; gap: 1rem;">
                    <?php if($product->discount_price) : ?>
                        <span style="font-size: 2.5rem; font-weight: 800; color: var(--text-primary);">$<?php echo number_format($product->discount_price, 2); ?></span>
                        <span style="font-size: 1.5rem; color: var(--text-muted); text-decoration: line-through; margin-bottom: 0.3rem;">$<?php echo number_format($product->price, 2); ?></span>
                    <?php else: ?>
                        <span style="font-size: 2.5rem; font-weight: 800; color: var(--text-primary);">$<?php echo number_format($product->price, 2); ?></span>
                    <?php endif; ?>
                </div>

                <p style="color: var(--text-secondary); margin-bottom: 2.5rem; font-size: 1.05rem; line-height: 1.7;">
                    <?php echo $product->description ?? 'Experience unparalleled comfort and futuristic design. This premium shoe brings you the best of both world: durability and aesthetics.'; ?>
                </p>

                <hr style="border: 0; border-top: 1px solid var(--border-color); margin-bottom: 2rem;">

                <!-- Options -->
                <form id="addToCartForm" style="margin-bottom: 2.5rem;">
                    <!-- Color Selection -->
                    <div style="margin-bottom: 2rem;">
                        <h4 style="margin-bottom: 0.8rem; font-size: 1rem; color: var(--text-primary);">Color</h4>
                        <div style="display: flex; gap: 1rem;">
                            <label class="color-option" style="cursor: pointer;">
                                <input type="radio" name="color" value="Red" checked style="display: none;">
                                <span style="display: inline-block; width: 36px; height: 36px; border-radius: 50%; background-color: #E53E3E; border: 2px solid transparent; outline: 2px solid var(--border-color); outline-offset: 2px;"></span>
                            </label>
                            <label class="color-option" style="cursor: pointer;">
                                <input type="radio" name="color" value="Black" style="display: none;">
                                <span style="display: inline-block; width: 36px; height: 36px; border-radius: 50%; background-color: #1A202C; border: 2px solid transparent; outline: 2px solid var(--border-color); outline-offset: 2px;"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Size Selection -->
                    <div style="margin-bottom: 2rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.8rem; align-items: baseline;">
                            <h4 style="font-size: 1rem; color: var(--text-primary);">Size</h4>
                            <a href="#" style="color: var(--clr-accent); font-size: 0.9rem; text-decoration: underline;">Size Guide</a>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.8rem;">
                            <?php foreach(['US 7', 'US 8', 'US 9', 'US 10', 'US 11'] as $size): ?>
                                <label style="cursor: pointer;">
                                    <input type="radio" name="size" value="<?php echo $size; ?>" style="display: none;" class="size-radio">
                                    <div class="size-box" style="padding: 0.8rem 1.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-weight: 500; transition: all 0.2s;"><?php echo $size; ?></div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div style="display: flex; gap: 1rem; margin-top: 3rem; flex-wrap: wrap;">
                        <div style="display: flex; border: 1px solid var(--border-color); border-radius: var(--radius-full); overflow: hidden; min-width: 130px;">
                            <button type="button" style="padding: 1rem; width: 40px; text-align: center; cursor: pointer; color: var(--text-primary); font-size: 1.2rem;">-</button>
                            <input type="number" value="1" min="1" style="width: 50px; text-align: center; font-size: 1.1rem; font-weight: 600; color: var(--text-primary); background: transparent;">
                            <button type="button" style="padding: 1rem; width: 40px; text-align: center; cursor: pointer; color: var(--text-primary); font-size: 1.2rem;">+</button>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="flex-grow: 1; font-size: 1.1rem; min-width: 200px;"><i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
                        
                        <button type="button" class="btn btn-outline" style="width: 60px; padding: 0; color: var(--text-secondary); border-color: var(--border-color); flex-shrink: 0;" title="Add to Wishlist">
                            <i class="fa-regular fa-heart" style="font-size: 1.3rem;"></i>
                        </button>
                    </div>
                </form>

                <div style="display: flex; flex-direction: column; gap: 1rem; color: var(--text-secondary); font-size: 0.95rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;"><i class="fa-solid fa-truck-fast"></i> Free worldwide shipping on orders over $150</div>
                    <div style="display: flex; align-items: center; gap: 1rem;"><i class="fa-solid fa-rotate-left"></i> Easy 30-day return policy</div>
                    <div style="display: flex; align-items: center; gap: 1rem;"><i class="fa-solid fa-shield-halved"></i> 1-year warranty included</div>
                </div>
            </div>
        </div>

        <!-- Description & Specifications Tabs -->
        <div style="margin-bottom: 5rem;">
            <div style="display: flex; gap: 3rem; border-bottom: 1px solid var(--border-color); margin-bottom: 2rem;">
                <h3 style="padding-bottom: 1rem; border-bottom: 3px solid var(--clr-accent); color: var(--text-primary); cursor: pointer;">Description</h3>
                <h3 style="padding-bottom: 1rem; color: var(--text-secondary); cursor: pointer; font-weight: 500;">Specifications</h3>
                <h3 style="padding-bottom: 1rem; color: var(--text-secondary); cursor: pointer; font-weight: 500;" id="reviews">Reviews (124)</h3>
            </div>
            
            <div style="max-width: 800px; color: var(--text-secondary); line-height: 1.8;">
                <p>The <?php echo $product->name; ?> redefines what a modern shoe can be. Combining ultra-lightweight materials with a structure built for extreme endurance, it provides an out-of-this-world walking experience. The breathable mesh upper keeps your feet cool, while the customized sole geometry delivers targeted cushioning exactly where you need it.</p>
                <ul style="margin-top: 1.5rem; padding-left: 1.5rem; list-style-type: disc;">
                    <li>High-traction rubber outsole</li>
                    <li>Adaptive fit technology</li>
                    <li>Eco-friendly recycled materials</li>
                    <li>Reflective details for night visibility</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
/* CSS logic for size boxes selection simulation */
.size-radio:checked + .size-box {
    border-color: var(--clr-accent);
    background-color: var(--clr-accent);
    color: #FFF;
}
</style>
