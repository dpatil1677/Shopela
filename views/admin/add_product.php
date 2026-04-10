<?php require_once '../views/layouts/admin.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo URLROOT; ?>/admin/products" style="color: var(--text-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500;">
        <i class="fa-solid fa-arrow-left"></i> Back to Products
    </a>
    <h1 style="font-size: 2rem; margin-top: 1rem;">Add New Product</h1>
</div>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <form action="<?php echo URLROOT; ?>/admin/add_product" method="POST" style="padding: 2rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Left Side -->
            <div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Product Name *</label>
                    <input type="text" name="name" value="<?php echo $data['name']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['name_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                        placeholder="e.g. Air Max 270">
                    <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['name_err']; ?></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Brand *</label>
                    <input type="text" name="brand" value="<?php echo $data['brand']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                        placeholder="e.g. Nike">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Category *</label>
                    <select name="category_id" style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['category_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                        <option value="">Select Category</option>
                        <?php foreach($data['categories'] as $category): ?>
                            <option value="<?php echo $category->id; ?>" <?php echo ($data['category_id'] == $category->id) ? 'selected' : ''; ?>>
                                <?php echo $category->name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['category_err']; ?></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Description</label>
                    <textarea name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary); resize: vertical;"><?php echo $data['description']; ?></textarea>
                </div>
            </div>

            <!-- Right Side -->
            <div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Price ($) *</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $data['price']; ?>" 
                            style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['price_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                            placeholder="0.00">
                        <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['price_err']; ?></span>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Stock Quantity *</label>
                        <input type="number" name="stock" value="<?php echo $data['stock']; ?>" 
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                            placeholder="0">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Image URL</label>
                    <input type="text" name="image_url" value="<?php echo $data['image_url']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                        placeholder="https://example.com/image.jpg">
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">Enter a direct link to the product image.</p>
                </div>

                <div style="display: flex; gap: 2rem; margin-top: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_featured" <?php echo ($data['is_featured']) ? 'checked' : ''; ?>>
                        <span>Featured Product</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_trending" <?php echo ($data['is_trending']) ? 'checked' : ''; ?>>
                        <span>Trending Product</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="margin-top: 3rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
            <a href="<?php echo URLROOT; ?>/admin/products" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2.5rem;">Save Product</button>
        </div>
    </form>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
