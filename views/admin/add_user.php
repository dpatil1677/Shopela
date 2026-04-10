<?php require_once '../views/layouts/admin.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo URLROOT; ?>/admin/users" style="color: var(--text-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500;">
        <i class="fa-solid fa-arrow-left"></i> Back to Users
    </a>
    <h1 style="font-size: 2rem; margin-top: 1rem;">Add New User</h1>
</div>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <form action="<?php echo URLROOT; ?>/admin/add_user" method="POST" style="padding: 2rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Left Side -->
            <div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">First Name *</label>
                    <input type="text" name="first_name" value="<?php echo $data['first_name']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['first_name_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['first_name_err']; ?></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Last Name</label>
                    <input type="text" name="last_name" value="<?php echo $data['last_name']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Role *</label>
                    <select name="role" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                        <option value="customer" <?php echo ($data['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                        <option value="admin" <?php echo ($data['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                    </select>
                </div>
            </div>

            <!-- Right Side -->
            <div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email Address *</label>
                    <input type="email" name="email" value="<?php echo $data['email']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['email_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['email_err']; ?></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Phone Number</label>
                    <input type="text" name="phone" value="<?php echo $data['phone']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password *</label>
                    <input type="password" name="password" value="<?php echo $data['password']; ?>" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid <?php echo (!empty($data['password_err'])) ? 'var(--clr-danger)' : 'var(--border-color)'; ?>; border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    <span style="color: var(--clr-danger); font-size: 0.8rem;"><?php echo $data['password_err']; ?></span>
                </div>
            </div>
        </div>

        <div style="margin-top: 3rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
            <a href="<?php echo URLROOT; ?>/admin/users" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2.5rem;">Create User</button>
        </div>
    </form>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
