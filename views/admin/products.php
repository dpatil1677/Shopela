<?php require_once '../views/layouts/admin.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin: 0;">Product Inventory</h1>
    <a href="<?php echo URLROOT; ?>/admin/products/add" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Product</a>
</div>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <!-- Tools -->
    <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <div style="position: relative; width: 300px;">
            <input type="text" placeholder="Search products..." style="width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
        </div>
        
        <select style="padding: 0.6rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <option value="all">All Categories</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
            <option value="kids">Kids</option>
        </select>
    </div>

    <!-- Table -->
    <table class="admin-table">
        <thead>
            <tr>
                <th width="50"><input type="checkbox"></th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['products'])): ?>
            <tr>
                <td colspan="7" class="text-center" style="padding: 3rem;">
                    <i class="fa-solid fa-box-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                    <p>No products found in the database.</p>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach($data['products'] as $product): ?>
                <tr>
                    <td><input type="checkbox"></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img src="https://via.placeholder.com/40" style="width: 40px; height: 40px; border-radius: var(--radius-sm); object-fit: cover;">
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary);"><?php echo $product->name; ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;"><?php echo $product->brand; ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?php echo $product->category_name; ?></td>
                    <td style="font-weight: 600;">$<?php echo number_format($product->price, 2); ?></td>
                    <td>
                        <?php if($product->stock > 10): ?>
                            <span style="color: var(--clr-success); font-weight: 600;"><i class="fa-solid fa-circle-check" style="margin-right:0.3rem;"></i><?php echo $product->stock; ?></span>
                        <?php else: ?>
                            <span style="color: var(--clr-warning); font-weight: 600;"><i class="fa-solid fa-circle-exclamation" style="margin-right:0.3rem;"></i><?php echo $product->stock; ?></span>
                        <?php endif; ?>
                    </td>
                    <td><span class="status-badge status-completed">Active</span></td>
                    <td class="text-center">
                        <a href="<?php echo URLROOT; ?>/admin/products/edit/<?php echo $product->id; ?>" style="color: var(--text-secondary); margin-right: 0.8rem;" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="<?php echo URLROOT; ?>/admin/products/delete/<?php echo $product->id; ?>" method="POST" style="display: inline-block;">
                            <button type="submit" style="color: var(--clr-danger); cursor: pointer;" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <span style="color: var(--text-secondary); font-size: 0.9rem;">Showing 1 to 10 of <?php echo count($data['products']); ?> entries</span>
        <div style="display: flex; gap: 0.5rem;">
            <button class="btn btn-outline" style="padding: 0.3rem 0.8rem;" disabled>Prev</button>
            <button class="btn btn-primary" style="padding: 0.3rem 0.8rem;">1</button>
            <button class="btn btn-outline" style="padding: 0.3rem 0.8rem;">Next</button>
        </div>
    </div>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
