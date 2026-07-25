<?php
/**
 * Admin Footer
 */
?>
        </div><!-- /.admin-content -->
    </div><!-- /.admin-main -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
    $('#sidebarToggle').on('click', function () {
        $('#adminSidebar').toggleClass('show');
    });
    $('[data-confirm]').on('click', function (e) {
        if (!confirm($(this).data('confirm'))) e.preventDefault();
    });
    </script>
</body>
</html>
