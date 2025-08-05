<!doctype html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">

    <!-- Title & SEO -->
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>
    <meta name="description" content="A modern dashboard for mobile presence system.">
    <meta name="keywords" content="dashboard, mobile, presence, laravel, UI kit">

    <!-- Favicon & Icons -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/img/favicon.png')); ?>" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('assets/img/icon/192x192.png')); ?>">

    <!-- Style -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">

    <!-- jQuery UI CSS untuk Datepicker -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- SweetAlert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Manifest -->
    <link rel="manifest" href="<?php echo e(asset('__manifest.json')); ?>">

    <!-- Optional: Ionicons jika memang digunakan -->
    
</head>

<body style="background-color: #e9ecef;">

    <!-- Loader -->
    <div id="loader">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    <!-- * Loader -->

    <?php echo $__env->yieldContent('header'); ?>

    <!-- App Capsule -->
    <div id="appCapsule">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    <!-- * App Capsule -->

    <?php echo $__env->make('layouts.bottomNav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- jQuery & jQuery UI -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    <!-- Stack Custom Script dari Halaman -->
    <?php echo $__env->yieldPushContent('myscript'); ?>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\presensigps\resources\views/layouts/presensi.blade.php ENDPATH**/ ?>