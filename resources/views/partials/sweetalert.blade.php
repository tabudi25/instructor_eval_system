{{-- SweetAlert2: consistent notifications (success, error, warning, info) and confirmations --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.min.css" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js" crossorigin="anonymous"></script>
<script>
(function () {
    var primary = '#800020';
    var neutral = '#6c757d';

    window.AppNotify = {
        success: function (message, title) {
            return Swal.fire({
                icon: 'success',
                title: title || 'Success',
                text: message || '',
                confirmButtonColor: primary
            });
        },
        error: function (message, title) {
            return Swal.fire({
                icon: 'error',
                title: title || 'Error',
                text: message || '',
                confirmButtonColor: primary
            });
        },
        warning: function (message, title) {
            return Swal.fire({
                icon: 'warning',
                title: title || 'Warning',
                text: message || '',
                confirmButtonColor: primary
            });
        },
        info: function (message, title) {
            return Swal.fire({
                icon: 'info',
                title: title || 'Notice',
                text: message || '',
                confirmButtonColor: primary
            });
        }
    };

    /**
     * Promise-based confirm dialog. Use: appConfirm({...}).then(function (r) { if (r.isConfirmed) { ... } });
     */
    window.appConfirm = function (opts) {
        opts = opts || {};
        return Swal.fire({
            icon: opts.icon || 'warning',
            title: opts.title || 'Are you sure?',
            text: opts.text !== undefined && opts.text !== null ? String(opts.text) : '',
            html: opts.html,
            showCancelButton: opts.showCancelButton !== false,
            confirmButtonText: opts.confirmButtonText || 'Yes',
            cancelButtonText: opts.cancelButtonText || 'Cancel',
            confirmButtonColor: primary,
            cancelButtonColor: neutral,
            reverseButtons: true
        });
    };
})();
</script>
