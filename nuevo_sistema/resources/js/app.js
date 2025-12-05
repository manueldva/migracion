import './bootstrap';

// jQuery
import $ from 'jquery';
window.$ = window.jQuery = $;

// Bootstrap 4 (AdminLTE dependency)
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// AdminLTE
import 'admin-lte/dist/js/adminlte.min.js';

// SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

// Toast Mixin
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});
window.Toast = Toast;
