<!-- App Bottom Menu -->
<div class="appBottomMenu">
    <a href="/dashboard" class="item <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
        <div class="col">
            <ion-icon name="home-outline"></ion-icon>
            <strong>Home</strong>
        </div>
    </a>

    <a href="/presensi/history" class="item <?php echo e(request()->is('presensi/history') ? 'active' : ''); ?>">
        <div class="col">
            <ion-icon name="document-text-outline"></ion-icon>
            <strong>Histori</strong>
        </div>
    </a>

    <a href="/presensi/create" class="item">
        <div class="col">
            <div class="action-button large">
                <ion-icon name="camera-outline"></ion-icon>
            </div>
        </div>
    </a>

    <a href="/presensi/izin" class="item <?php echo e(request()->is('presensi/izin') ? 'active' : ''); ?>">
        <div class="col">
            <ion-icon name="calendar-outline"></ion-icon>
            <strong>Izin</strong>
        </div>
    </a>

    <a href="/presensi/editprofile" class="item <?php echo e(request()->is('presensi/editprofile') ? 'active' : ''); ?>">
        <div class="col">
            <ion-icon name="person-outline"></ion-icon>
            <strong>Profile</strong>
        </div>
    </a>
</div>
<!-- * App Bottom Menu -->
<?php /**PATH C:\xampp\htdocs\presensigps\resources\views/layouts/bottomNav.blade.php ENDPATH**/ ?>