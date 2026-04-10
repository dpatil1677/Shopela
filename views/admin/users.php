<?php require_once '../views/layouts/admin.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin: 0;">User Management</h1>
    <a href="<?php echo URLROOT; ?>/admin/add_user" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New User</a>
</div>

<?php flash('user_message'); ?>

<div style="background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
    <!-- Tools -->
    <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <div style="position: relative; width: 300px;">
            <input type="text" placeholder="Search users..." style="width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
        </div>
    </div>

    <!-- Table -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Joined Date</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['users'])): ?>
            <tr>
                <td colspan="6" class="text-center" style="padding: 3rem;">
                    <i class="fa-solid fa-users-slash" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                    <p>No users found.</p>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach($data['users'] as $user): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user->first_name . ' ' . $user->last_name); ?>&background=random" style="width: 40px; height: 40px; border-radius: 50%;">
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo $user->first_name . ' ' . $user->last_name; ?></div>
                        </div>
                    </td>
                    <td><?php echo $user->email; ?></td>
                    <td><?php echo $user->phone ?? 'N/A'; ?></td>
                    <td>
                        <span class="status-badge <?php echo ($user->role == 'admin') ? 'status-completed' : 'status-pending'; ?>" style="font-size: 0.7rem;">
                            <?php echo ucfirst($user->role); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($user->created_at)); ?></td>
                    <td class="text-center">
                        <button class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; margin-right: 0.5rem;" onclick="alert('User profile viewing to be implemented')">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <form action="<?php echo URLROOT; ?>/admin/delete_user/<?php echo $user->id; ?>" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                            <button type="submit" style="color: var(--clr-danger); cursor: pointer; background: none; border: none; font-size: 1rem;" title="Delete User">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Info -->
    <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <span style="color: var(--text-secondary); font-size: 0.9rem;">Total Registered Users: <?php echo count($data['users']); ?></span>
    </div>
</div>

            </div> <!-- End admin-content (from layout) -->
        </main>
    </div> <!-- End admin-layout (from layout) -->

    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
