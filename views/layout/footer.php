<!--begin::Footer-->
<footer class="app-footer">
  <!--begin::Copyright-->
  <strong>
    Copyright © 2025
    <a href="#" class="text-decoration-none">Clock Softwares</a>.
  </strong>
  All rights reserved.
  <!--end::Copyright-->
</footer>
<!--end::Footer-->

<!--end::App Main-->
</div>
<!--end::App Wrapper-->

<!--begin::Script-->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= JS_URL ?>/select2.full.min.js"></script>

<!-- Popper.js (required for Bootstrap 5) -->
<!-- Popper.js (required for Bootstrap 5) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DataTables Core -->
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
<!-- <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.min.js"></script> -->

<!-- DataTables Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.min.js"></script>
<!-- <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.bootstrap5.min.js"></script> -->
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.min.js"></script>
<!-- <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script> -->
<!-- PDF Export Dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/3.0.1/jspdf.umd.min.js" integrity="sha512-ad3j5/L4h648YM/KObaUfjCsZRBP9sAOmpjaT2BDx6u9aBrKFp7SbeHykruy83rxfmG42+5QqeL/ngcojglbJw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>

<!-- SheetJS library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

<!-- Moment.js -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.30.0/moment.min.js"></script>

<!-- AdminLTE -->

<!-- AdminLTE -->
<script src="../js/adminlte.js"></script>

<script>
  $(document).ready(function() {
    // Profile Form Submission
    $('#profileForm').on('submit', function(e) {
      e.preventDefault(); // Prevent default form submission
      console.log("imagepath");

      const $form = $(this);
      let isValid = true;

      // Validate all fields and show errors
      $form.find('.form-control[required]').each(function() {
        isValid &= validateField($(this), true); // Show errors on submit
      });

      // If form is invalid, stop here
      if (!isValid) {
        return;
      }

      // Prepare form data for AJAX (including file upload)
      const formData = new FormData(this);

      // AJAX submission
      $.ajax({
        url: '<?= CONTROLLER_URL ?>/auth/profile-update.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        beforeSend: function() {
          $form.find('.invalid-feedback').text('');
          $form.find('.form-control').removeClass('is-invalid');
        },
        success: function(response) {
          if (response.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: response.message || 'Profile updated successfully!',
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false
            }).then(() => {
              $form.closest('.modal').modal('hide'); // Close modal on success
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: response.message || 'An error occurred while updating the profile.'
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Request Failed',
            text: 'An error occurred while making the request: ' + error
          });
        },
        complete: function() {
          $form.find('.btn-primary').prop('disabled', false).text('Update Profile');
        }
      });
    });

    // Fetch User Profile
    function userProfile() {
      const userId = <?= $_SESSION['user_id'] ?>;
      $.ajax({
        url: '<?= CONTROLLER_URL ?>/auth/profile.php',
        type: 'POST',
        data: {
          user_id: userId
        },
        success: function(response) {
          if (response.status === 'success') {
            const user = response.user;
            const image = response.user.image;
            imagepath = "<?= IMG_URL ?>/users/" + image; // Assign to global variable
            $('#username').val(user.username);
            $('#email').val(user.email);
            $('.profile-image').attr('src', imagepath);
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: response.message || 'An unexpected error occurred while fetching the profile.'
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Request Failed',
            text: 'An error occurred while making the request: ' + error
          });
        }
      });
    }

    // Validation Rules
    const validators = {
      username: {
        fn: value => value.length > 0,
        message: 'Username is required.'
      },
      email: {
        fn: value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
        message: 'Please enter a valid email address.'
      },
      password: {
        fn: value => value.length >= 8,
        message: 'Password must be at least 8 characters long.'
      },
      confirmPassword: {
        fn: value => value === $('#password').val() && value.length > 0,
        message: 'Passwords do not match.'
      }
    };

    // Validate Field Function
    function validateField($input, showError = false) {
      const value = $input.val().trim();
      const validator = validators[$input.attr('id')];
      const $errorDiv = $input.next('.invalid-feedback');

      if (!validator.fn(value)) {
        $input.addClass('is-invalid');
        if (showError) {
          $errorDiv.text(validator.message).show();
        }
        return false;
      } else {
        $input.removeClass('is-invalid');
        $errorDiv.hide();
        return true;
      }
    }

    // Validate on Blur
    $('#username, #email, #password, #confirmPassword').on('blur', function() {
      validateField($(this), true); // Show error on blur
    });

    // Re-validate confirmPassword when password changes
    $('#password').on('blur', function() {
      const isValid = validateField($(this), true);
      if (isValid) {
        validateField($('#confirmPassword'), true); // Re-check confirm password
      }
    });

    // Initialize Profile
    userProfile();

    // OverlayScrollbars Configuration
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
      scrollbarTheme: 'os-theme-light',
      scrollbarAutoHide: 'leave',
      scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function() {
      const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
      if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
          scrollbars: {
            theme: Default.scrollbarTheme,
            autoHide: Default.scrollbarAutoHide,
            clickScroll: Default.scrollbarClickScroll,
          },
        });
      }
    });

    // SortableJS Configuration
    const connectedSortables = document.querySelectorAll('.connectedSortable');
    connectedSortables.forEach((connectedSortable) => {
      let sortable = new Sortable(connectedSortable, {
        group: 'shared',
        handle: '.card-header',
      });
    });

    const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
    cardHeaders.forEach((cardHeader) => {
      cardHeader.style.cursor = 'move';
    });
  });
</script>
<!--end::Script-->

</body>

</html>