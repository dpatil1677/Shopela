<?php require_once '../views/layouts/admin.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin: 0;">Category Management</h1>
    <a href="<?php echo URLROOT; ?>/admin/add_category" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Category</a>
</div>

<?php flash('category_message'); ?>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <!-- Table -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Slug</th>
                <th>Created At</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['categories'])): ?>
            <tr>
                <td colspan="5" class="text-center" style="padding: 3rem;">
                    <i class="fa-solid fa-layer-group" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                    <p>No categories found.</p>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach($data['categories'] as $category): ?>
                <tr>
                    <td>#<?php echo $category->id; ?></td>
                    <td style="font-weight: 600; color: var(--text-primary);"><?php echo $category->name; ?></td>
                    <td><code><?php echo $category->slug; ?></code></td>
                    <td><?php echo date('M d, Y', strtotime($category->created_at)); ?></td>
                    <td class="text-center">
                        <a href="<?php echo URLROOT; ?>/admin/edit_category/<?php echo $category->id; ?>" style="color: var(--text-secondary); margin-right: 1rem;" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="<?php echo URLROOT; ?>/admin/delete_category/<?php echo $category->id; ?>" method="POST" style="display: inline-block;" onsubmit="return confirm('Deleting this category will affect all products assigned to it. Continue?')">
                            <button type="submit" style="color: var(--clr-danger); cursor: pointer; background: none; border: none;" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
