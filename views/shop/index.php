<!-- Shop Header -->
<div class="shop-header" style="background: var(--bg-card); padding: 3rem 0; text-align: center; border-bottom: 1px solid var(--border-color); margin-top: var(--header-height);">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem;">Explore The Collection</h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Find the perfect pair that defines your journey. Filter through our premium selections.</p>
    </div>
</div>

<div class="container" style="display: flex; gap: 3rem; margin-top: 3rem; margin-bottom: 5rem;">
    <!-- Sidebar Filters -->
    <aside class="shop-sidebar" style="width: 250px; flex-shrink: 0;">
        <!-- Search -->
        <div class="filter-group" style="margin-bottom: 2rem;">
            <div class="search-box" style="position: relative;">
                <input type="text" placeholder="Search products..." style="width: 100%; padding: 0.8rem 1rem 0.8rem 2.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-card); color: var(--text-primary);">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            </div>
        </div>

        <!-- Categories -->
        <div class="filter-group" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <h4 style="margin-bottom: 1rem; font-size: 1.1rem; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                Categories <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
            </h4>
            <ul style="display: flex; flex-direction: column; gap: 0.5rem;">
                <?php foreach($data['categories'] as $cat): ?>
                <?php 
                    $slug = strtolower($cat);
                    $isActive = strpos($_SERVER['REQUEST_URI'], '/category/' . $slug) !== false;
                ?>
                <li>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-secondary);">
                        <input type="checkbox" style="accent-color: var(--clr-accent);" <?php echo $isActive ? 'checked' : ''; ?> onclick="window.location.href='<?php echo URLROOT; ?>/shop/category/<?php echo $slug; ?>'"> <?php echo $cat; ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Price Range -->
        <div class="filter-group" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <h4 style="margin-bottom: 1rem; font-size: 1.1rem; display: flex; justify-content: space-between; align-items: center;">
                Price Range <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
            </h4>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="number" placeholder="Min" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: var(--bg-card); color: var(--text-primary);">
                <span>-</span>
                <input type="number" placeholder="Max" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: var(--bg-card); color: var(--text-primary);">
            </div>
            <button class="btn btn-outline" style="width: 100%; margin-top: 1rem; padding: 0.5rem;">Apply Range</button>
        </div>

        <!-- Brands -->
        <div class="filter-group" style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem; font-size: 1.1rem; display: flex; justify-content: space-between; align-items: center;">
                Brands <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
            </h4>
            <ul style="display: flex; flex-direction: column; gap: 0.5rem;">
                <?php foreach($data['brands'] as $brand): ?>
                <li>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-secondary);">
                        <input type="checkbox" style="accent-color: var(--clr-accent);"> <?php echo $brand; ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>

    <!-- Product Grid Area -->
    <div class="shop-content" style="flex-grow: 1;">
        <!-- Toolbar -->
        <div class="shop-toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 1rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
            <p style="margin: 0; color: var(--text-secondary);">Showing <strong><?php echo count($data['products']); ?></strong> items</p>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <label style="color: var(--text-secondary); font-size: 0.9rem;">Sort by:</label>
                <select style="padding: 0.5rem 2rem 0.5rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: var(--bg-main); color: var(--text-primary); cursor: pointer; -webkit-appearance: none;">
                    <option>Recommended</option>
                    <option>Newest Arrivals</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                </select>
            </div>
        </div>

        <!-- Grid -->
        <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
            <?php if(empty($data['products'])) : ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 5rem 0;">
                    <i class="fa-solid fa-box-open" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--text-primary); margin-bottom: 0.5rem;">No products found</h3>
                    <p style="color: var(--text-secondary);">Try adjusting your filters or search term.</p>
                </div>
            <?php else: ?>
                <?php foreach($data['products'] as $product) : ?>
                    <div class="product-card glass-panel" style="overflow: hidden; transition: transform 0.3s ease; display: flex; flex-direction: column;">
                        <a href="<?php echo URLROOT; ?>/shop/show/<?php echo $product->id; ?>" style="display: block; position: relative; padding-top: 100%; background: var(--bg-secondary);">
                            <?php $img = $product->main_image ?? 'https://via.placeholder.com/400x400?text=No+Image'; ?>
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($product->name); ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        </a>
                        <div class="product-info" style="padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1;">
                            <span style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.3rem;"><?php echo $product->brand; ?></span>
                            <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; font-weight: 600;">
                                <a href="<?php echo URLROOT; ?>/shop/show/<?php echo $product->id; ?>"><?php echo $product->name; ?></a>
                            </h3>
                            <div class="price-box" style="margin-top: auto; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <span style="font-weight: 700; color: var(--text-primary); font-size: 1.2rem;">$<?php echo number_format($product->price, 2); ?></span>
                                </div>
                                <button class="btn btn-primary add-to-cart-btn" data-id="<?php echo $product->id; ?>" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;" title="Add to Cart">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Pagination Component -->
        <div style="margin-top: 4rem; display: flex; justify-content: center; gap: 0.5rem;">
            <button class="btn btn-outline" style="padding: 0.5rem 1rem;" disabled><i class="fa-solid fa-chevron-left"></i></button>
            <button class="btn btn-primary" style="padding: 0.5rem 1rem;">1</button>
            <button class="btn btn-outline" style="padding: 0.5rem 1rem;">2</button>
            <button class="btn btn-outline" style="padding: 0.5rem 1rem;">3</button>
            <button class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
</div>
