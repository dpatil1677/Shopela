<div class="auth-container" style="max-width: 600px; margin: 5rem auto; margin-top: 150px; background: var(--bg-card); padding: 3rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
    <div class="text-center" style="margin-bottom: 2rem;">
        <h2 style="font-size: 2rem;">Create Account</h2>
        <p style="color: var(--text-secondary);">Join Shoepla for a premium shopping experience</p>
    </div>
    
    <form action="<?php echo URLROOT; ?>/auth/register" method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="first_name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">First Name</label>
                <input type="text" name="first_name" class="form-control <?php echo (!empty($data['first_name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['first_name']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary); transition: all var(--transition-fast);">
            </div>
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="last_name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Last Name</label>
                <input type="text" name="last_name" class="form-control <?php echo (!empty($data['last_name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['last_name']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary); transition: all var(--transition-fast);">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
            <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['email_err']; ?></span>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Mobile Number</label>
            <input type="text" name="phone" class="form-control <?php echo (!empty($data['phone_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['phone']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
            <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['phone_err']; ?></span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['password_err']; ?></span>
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="confirm_password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_password']; ?>" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-main); color: var(--text-primary);">
                <span class="text-danger" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"><?php echo $data['confirm_password_err']; ?></span>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; margin-top: 1rem;">Create Account</button>
    </form>

    <div class="text-center" style="margin-top: 2rem; font-size: 0.95rem;">
        <p>Already have an account? <a href="<?php echo URLROOT; ?>/auth/login" style="color: var(--clr-accent); font-weight: 600;">Log in</a></p>
    </div>
</div>

<style>
.form-control:focus { outline: none; border-color: var(--clr-accent); box-shadow: 0 0 0 3px rgba(255, 69, 0, 0.1); }
.is-invalid { border-color: var(--clr-danger) !important; }
</style>
