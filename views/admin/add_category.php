<?php require_once '../views/layouts/admin.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo URLROOT; ?>/admin/categories" style="color: var(--text-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500;">
        <i class="fa-solid fa-arrow-left"></i> Back to Categories
    </a>
    <h1 style="font-size: 2rem; margin-top: 1rem;">Add New Category</h1>
</div>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden; max-width: 600px;">
    <form action="<?php echo URLROOT; ?>/admin/add_category" method="POST" style="padding: 2rem;">
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Category Name *</label>
            <input type="text" name="name" value="<?php echo $data['name']; ?>" 
                style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['name_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);"
                placeholder="e.g. Trainers">
            <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['name_err']; ?></span>
        </div>

        <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="<?php echo URLROOT; ?>/admin/categories" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Save Category</button>
        </div>
    </form>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
