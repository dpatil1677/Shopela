<?php flash('login_success'); ?>

<!-- Hero Section -->
<section class="hero-section" style="position: relative; height: 80vh; min-height: 600px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: -var(--header-height);">
    <div class="hero-bg" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
        <!-- Simulated dynamic background, wait I can use a premium unsplash link -->
        <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?q=80&w=2000&auto=format&fit=crop" alt="Hero Shoes" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>
    
    <div class="container text-center">
        <h1 style="color: #FFF; font-size: 4.5rem; font-weight: 800; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 4px 20px rgba(0,0,0,0.5);">
            Step Into The <span style="color: var(--clr-accent);">Future</span>
        </h1>
        <p style="color: #F1F3F5; font-size: 1.25rem; max-width: 600px; margin: 0 auto 2.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            Discover our latest collection of premium footwear. Engineered for absolute comfort, designed for undeniable style.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo URLROOT; ?>/shop" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Shop Collection</a>
            <a href="#featured" class="btn btn-outline" style="border-color: #FFF; color: #FFF; padding: 1rem 2.5rem; font-size: 1.1rem; background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">View Trending</a>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section id="featured" class="section py-5" style="padding: 6rem 0;">
    <div class="container">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
            <div>
                <h2 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Featured Drops</h2>
                <p style="color: var(--text-secondary);">Handpicked premium selections for you.</p>
            </div>a
            <a href="<?php echo URLROOT; ?>/shop" class="view-all-link" style="color: var(--clr-accent); font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                View All <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
            <?php if(empty($data['featured'])) : ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--bg-card); border-radius: var(--radius-lg);">
                    <p style="color: var(--text-muted); font-size: 1.1rem;">No featured products available at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach($data['featured'] as $product) : ?>
                    <div class="product-card glass-panel" style="overflow: hidden; transition: transform 0.3s ease; display: flex; flex-direction: column;">
                        <a href="<?php echo URLROOT; ?>/shop/show/<?php echo $product->id; ?>" style="display: block; position: relative; padding-top: 100%; background: var(--bg-secondary);">
                            <?php $img = $product->main_image ?? 'https://via.placeholder.com/400x400?text=No+Image'; ?>
                            <img src="<?php echo $img; ?>" alt="<?php echo $product->name; ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                            <?php if($product->is_featured) : ?>
                                <span class="badge" style="position: absolute; top: 1rem; left: 1rem; background: var(--clr-accent); color: #FFF; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; z-index: 2;">HOT</span>
                            <?php endif; ?>
                        </a>
                        <div class="product-info" style="padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1;">
                            <span style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.3rem;"><?php echo $product->brand; ?></span>
                            <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; font-weight: 600;">
                                <a href="<?php echo URLROOT; ?>/shop/show/<?php echo $product->id; ?>"><?php echo $product->name; ?></a>
                            </h3>
                            <div class="price-box" style="margin-top: auto; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <?php if($product->discount_price) : ?>
                                        <span style="text-decoration: line-through; color: var(--text-muted); font-size: 0.9rem; margin-right: 0.5rem;">$<?php echo number_format($product->price, 2); ?></span>
                                        <span style="font-weight: 700; color: var(--text-primary); font-size: 1.2rem;">$<?php echo number_format($product->discount_price, 2); ?></span>
                                    <?php else : ?>
                                        <span style="font-weight: 700; color: var(--text-primary); font-size: 1.2rem;">$<?php echo number_format($product->price, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-primary add-to-cart-btn" data-id="<?php echo $product->id; ?>" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Trending Collections / Brands Highlights -->
<section class="brand-highlights" style="padding: 6rem 0; background: var(--bg-card);">
    <div class="container">
        <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="collection-banner" style="position: relative; overflow: hidden; border-radius: var(--radius-lg); height: 400px; box-shadow: var(--shadow-md);">
                <img src="https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?q=80&w=800&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);">
                <div class="overlay" style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent 80%); padding: 3rem; display: flex; flex-direction: column; justify-content: flex-end; transition: background 0.3s;">
                    <h3 style="color: #FFF; font-size: 2rem; margin-bottom: 0.5rem; transform: translateY(0); transition: transform 0.3s;">Street Elegance</h3>
                    <p style="color: #DDD; margin-bottom: 1.5rem; opacity: 0.9;">Explore the urban jungle in style.</p>
                    <a href="<?php echo URLROOT; ?>/shop" class="btn btn-primary" style="align-self: flex-start; z-index: 10;">Explore Now</a>
                </div>
            </div>
            
            <div class="collection-banner" style="position: relative; overflow: hidden; border-radius: var(--radius-lg); height: 400px; box-shadow: var(--shadow-md);">
                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?q=80&w=800&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);">
                <div class="overlay" style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent 80%); padding: 3rem; display: flex; flex-direction: column; justify-content: flex-end; transition: background 0.3s;">
                    <h3 style="color: #FFF; font-size: 2rem; margin-bottom: 0.5rem; transform: translateY(0); transition: transform 0.3s;">Performance Boost</h3>
                    <p style="color: #DDD; margin-bottom: 1.5rem; opacity: 0.9;">Running shoes engineered for speed.</p>
                    <a href="<?php echo URLROOT; ?>/shop/category/performance" class="btn btn-primary" style="align-self: flex-start; z-index: 10;">Shop Pro</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials" style="padding: 6rem 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 3rem;">What Our Clients Say</h2>
        <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="testimonial-card glass-panel" style="padding: 2rem;">
                <div class="stars" style="color: var(--clr-warning); margin-bottom: 1rem;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p style="font-size: 1.1rem; font-style: italic; margin-bottom: 1.5rem;">"The most professional shopping experience I've had. The premium quality is unmatched, and delivery was incredibly fast!"</p>
                <div class="client-info">
                    <h4 style="margin-bottom: 0.2rem;">Sarah J.</h4>
                    <span style="color: var(--text-muted); font-size: 0.9rem;">Verified Buyer</span>
                </div>
            </div>
            <!-- More testimonials can be added similarly -->
        </div>
    </div>
</section>

<style>
.product-card:hover { transform: translateY(-10px); }
.product-card:hover img { transform: scale(1.05); }
.collection-banner:hover img { transform: scale(1.05); }
</style>
