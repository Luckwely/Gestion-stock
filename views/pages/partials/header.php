<?php if (isset($_SESSION['success'])): ?>
    <div id="flash-message" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 4px; text-align: center; font-weight: bold; transition: opacity 0.5s ease;">
        <i class="fas fa-check-circle"></i> 
        <?= $_SESSION['success']; ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="aside-header-info">
    <?php 
        $role = $_SESSION['user']->role ?? '';
        $userId = $_SESSION['user']->id ?? '';

        if ($role === 'superAdmin') {
        $updateMeUrl = "/?url=superAdmin/updateMe";
        } elseif ($role === 'admin') {
            $updateMeUrl = "/?url=admin/updateMe";
        } else {
            $updateMeUrl = "/?url=magasinier/updateMe";
        }
    ?>
    <a href="<?= $updateMeUrl ?>">
        <span class="aside-header-info-name">
            <i class="fas fa-user-circle"></i> <?= $_SESSION['user']->nom ?? '' ?>
        </span> 
    </a> /
    <span class="aside-header-info-role">
        <?= $_SESSION['user']->role ?? '' ?>
    </span> /
    <span class="aside-header-info-location">
        <i class="fa-solid fa-location-dot"></i>
        <?= $_SESSION['user']->location_name ?? '' ?>
    </span>
</div>
<div class="main-header">
    <h2 class="main-header-h2"><?= $header ?></h2>
    <div class="main-header-account" id="account">
        <p class="main-header-account-p"></p>
        <a href="/?url=logout">
            <div class="main-header-account-photo">
                <i class="fa-solid fa-power-off" style="color: white;"></i>
            </div>
        </a>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const message = document.getElementById('flash-message');
        
        if (message) {
            setTimeout(() => {
                message.style.opacity = '0';
        
                setTimeout(() => {
                    message.remove();
                }, 500);
                
            }, 1000);
        }
    });
</script>