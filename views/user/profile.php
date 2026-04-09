<div class="user-container" style="margin-top: var(--header-height); padding: 4rem 0;">
    <div class="container" style="display: grid; grid-template-columns: 250px 1fr; gap: 3rem;">
        
        <!-- Sidebar Navigation -->
        <aside class="user-sidebar" style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); height: fit-content;">
            <div style="text-align: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 2rem;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--clr-accent); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1rem; font-weight: 700;">
                    <?php echo substr($data['user']->first_name, 0, 1) . substr($data['user']->last_name, 0, 1); ?>
                </div>
                <h3 style="font-size: 1.2rem; margin-bottom: 0.2rem;"><?php echo $_SESSION['user_name']; ?></h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;"><?php echo $_SESSION['user_email']; ?></p>
            </div>
            
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;"><a href="<?php echo URLROOT; ?>/user/profile" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--clr-accent); background: rgba(255, 69, 0, 0.05); border-radius: var(--radius-sm); font-weight: 600;"><i class="fa-regular fa-user"></i> Account Details</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="<?php echo URLROOT; ?>/user/orders" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--text-secondary); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-solid fa-box-open"></i> Order History</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--text-secondary); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-solid fa-location-dot"></i> Saved Addresses</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="#" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--text-secondary); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-regular fa-heart"></i> Wishlist</a></li>
                <li style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color);"><a href="<?php echo URLROOT; ?>/auth/logout" style="display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1rem; color: var(--clr-danger); border-radius: var(--radius-sm); transition: all 0.2s;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="user-content">
            <h1 style="font-size: 2rem; margin-bottom: 2rem;">Account Details</h1>
            
            <form action="<?php echo URLROOT; ?>/user/update" method="POST" style="background: var(--bg-card); border-radius: var(--radius-lg); padding: 3rem; box-shadow: var(--shadow-sm);">
                
                <h3 style="margin-bottom: 1.5rem; font-size: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Personal Information</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">First Name</label>
                        <input type="text" value="<?php echo $data['user']->first_name; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Last Name</label>
                        <input type="text" value="<?php echo $data['user']->last_name; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 3rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                        <input type="email" value="<?php echo $data['user']->email; ?>" readonly style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-secondary); color: var(--text-muted); cursor: not-allowed;">
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 0.3rem;">Contact support to change email.</span>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
                        <input type="tel" value="<?php echo $data['user']->phone; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    </div>
                </div>

                <h3 style="margin-bottom: 1.5rem; font-size: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Change Password</h3>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Current Password</label>
                    <input type="password" style="width: 100%; max-width: 400px; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem; max-width: 800px;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">New Password</label>
                        <input type="password" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Confirm New Password</label>
                        <input type="password" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                    </div>
                </div>

                <div style="text-align: right; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.user-sidebar a:hover { background: var(--bg-secondary); color: var(--text-primary); }
</style>
