<!-- jQuery (Paling atas & versi CDN tanpa integrity error) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Popper.js dan Bootstrap -->
<script src="<?php echo e(asset('assets/js/lib/popper.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/lib/bootstrap.min.js')); ?>"></script>

<!-- Bootstrap Datepicker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Owl Carousel -->
<script src="<?php echo e(asset('assets/js/plugins/owl-carousel/owl.carousel.min.js')); ?>"></script>

<!-- jQuery Circle Progress -->
<script src="<?php echo e(asset('assets/js/plugins/jquery-circle-progress/circle-progress.min.js')); ?>"></script>

<!-- amCharts -->
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>

<!-- Pie Chart 3D dari amCharts -->
<script>
    am4core.ready(function () {
        am4core.useTheme(am4themes_animated);

        var chart = am4core.create("chartdiv", am4charts.PieChart3D);
        chart.hiddenState.properties.opacity = 0;

        chart.legend = new am4charts.Legend();

        chart.data = [
            { category: "Hadir", value: 501.9 },
            { category: "Sakit", value: 301.9 },
            { category: "Izin", value: 201.1 },
            { category: "Terlambat", value: 165.8 }
        ];

        var series = chart.series.push(new am4charts.PieSeries3D());
        series.dataFields.value = "value";
        series.dataFields.category = "category";

        series.alignLabels = false;
        series.labels.template.text = "{value.percent.formatNumber('#.0')}%";
        series.labels.template.radius = am4core.percent(-40);
        series.labels.template.fill = am4core.color("white");

        series.colors.list = [
            am4core.color("#1171ba"),
            am4core.color("#fca903"),
            am4core.color("#37db63"),
            am4core.color("#ba113b")
        ];
    });
</script>

<!-- WebcamJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- Ionicons -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<!-- Materialize JS (opsional) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/js/materialize.min.js"></script>

<<script>
    $(document).ready(function () {
        console.log("jQuery is loaded and ready.");

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            orientation: "bottom auto"
        });

        // Validasi manual sebelum submit
        $('#formKaryawan').on('submit', function (e) {
            let nik = $('#nik').val().trim();
            let nama = $('#nama_lengkap').val().trim();
            let jabatan = $('#jabatan').val().trim();
            let kode_dept = $('#kode_dept').val().trim();
            let no_hp = $('#no_hp').val().trim();

            if (nik === '' || nama === '' || jabatan === '' || kode_dept === '' || no_hp === '') {
                e.preventDefault(); // Hentikan submit
                Swal.fire({
                    icon: 'warning',
                    title: 'Data tidak lengkap!',
                    text: 'Mohon isi semua kolom wajib seperti NIK, Nama, Jabatan, Departemen, dan No HP.',
                    showConfirmButton: true
                });
                return false;
            }

            // Submit tetap jalan jika valid
        });

        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo e(session('success')); ?>',
                showConfirmButton: false,
                timer: 2500
            });
        <?php endif; ?>

        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?php echo e(session('error')); ?>',
                showConfirmButton: true
            });
        <?php endif; ?>
    });
</script>

<!-- Base Custom JS -->
<script src="<?php echo e(asset('assets/js/base.js')); ?>"></script>

<!-- Tambahan script dari halaman lain -->
<?php echo $__env->yieldPushContent('myscript'); ?>
<?php /**PATH C:\xampp\htdocs\presensigps\resources\views/layouts/script.blade.php ENDPATH**/ ?>