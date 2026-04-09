<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? SITENAME; ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
</head>
<body class="light-mode">
    <!-- Notification Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <?php require_once '../views/layouts/header.php'; ?>

    <main class="main-content">
        <?php 
        if (isset($content)) {
            echo $content;
        }
        ?>
    </main>

    <?php require_once '../views/layouts/footer.php'; ?>

    <!-- Custom JS -->
    <script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
