<div class="auth-container" style="max-width: 500px; margin: 5rem auto; margin-top: 150px; background: var(--bg-card); padding: 3rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
    <div class="text-center" style="margin-bottom: 2rem;">
        <h2 style="font-size: 2rem;">Welcome Back</h2>
        <p style="color: var(--text-secondary);">Log in to your Shoepla account</p>
    </div>
    
    <?php flash('register_success'); ?>

    <form action="<?php echo URLROOT; ?>/auth/login" method="POST">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
            <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary); transition: all var(--transition-fast);">
            <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['email_err']; ?></span>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
            <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['password_err']; ?></span>
        </div>
        
        <div class="form-options" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; font-size: 0.9rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox"> Remember me
            </label>
            <a href="#" style="color: var(--clr-accent); font-weight: 500;">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Log In</button>
    </form>

    <div class="text-center" style="margin-top: 2rem; font-size: 0.95rem;">
        <p>Don't have an account? <a href="<?php echo URLROOT; ?>/auth/register" style="color: var(--clr-accent); font-weight: 600;">Sign up</a></p>
    </div>
</div>

<style>
.form-control:focus { outline: none; border-color: var(--clr-accent); box-shadow: 0 0 0 3px rgba(255, 69, 0, 0.1); }
.is-invalid { border-color: var(--clr-danger) !important; }
</style>
