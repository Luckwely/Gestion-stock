<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/fontawesome6/css/all.min.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Gestion Stock | Se connecter</title>
</head>
<body>
    <div class="contain">
        <div class="contain-wrap">
            <div class="">
                <div class="contain-wrap-logo">
                    <img src="../assets/images/logo.png" alt="" class="contain-wrap-logo-item">
                </div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem; letter-spacing: -0.04em; text-align: center; line-height: 1.2;">
                    Ravi de vous revoir !
                </h1>
                <p style="text-align: center; font-size: 0.90rem; color: #616b79e5; font-weight: 400; margin-bottom: 1.8rem; line-height: 1.6; letter-spacing: 0.01em;">
                    Veuillez vous identifier pour continuer.
                </p>

                <?php if (isset($_GET['success'])) {  ?>
                    <p class="success-message">Félicitations ! Votre compte a été créé avec succès.</p>
                <?php } ?>
                <?php if (isset($errors['full'])) {  ?>
                    <p class="error-message"><?= $errors['full'] ?></p>
                <?php } ?>
                <?php if (isset($errors['email'])) {  ?>
                    <p class="error-message"><?= $errors['email'] ?></p>
                <?php } ?>

                <form method="POST" class="contain-wrap-form">
                    <div>
                        <label for="" class="contain-wrap-form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" id="" 
                            value="<?= $_POST['email'] ?? '' ?>"
                            class="contain-wrap-form-input" placeholder="Votre email@gmail.com">
                    </div> 
                    <div>
                        <label for="" class="contain-wrap-form-label">Mot de passe</label>
                        <input type="password" name="password" id="" class="contain-wrap-form-input" placeholder="Votre code secret">
                    </div>
                    <button class="contain-wrap-form-btn">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>