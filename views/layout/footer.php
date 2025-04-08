<!--begin::Footer-->
<footer class="app-footer">
  <!--begin::To the end-->
  <!--end::To the end-->
  <!--begin::Copyright-->
  <strong>
    Copyright &copy; 2025&nbsp;
    <a href="#" class="text-decoration-none">Clock Softwares</a>.
  </strong>
  All rights reserved.
  <!--end::Copyright-->
</footer>
<!--end::Footer--> <!--end::App Main-->

</div>
<!--end::App Wrapper-->
<!--begin::Script-->
<!--begin::Third Party Plugin(OverlayScrollbars)-->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script> -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script
  src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
  integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
  crossorigin="anonymous"></script>
<!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
<script
  src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
  integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
  crossorigin="anonymous"></script>
<!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
  integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
  crossorigin="anonymous"></script>
<!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
<script src="../js/adminlte.js"></script>
<!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="<?= JS_URL?>/select2.full.min.js"></script>

<script>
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
</script>
<!--end::OverlayScrollbars Configure-->
<!-- OPTIONAL SCRIPTS -->
<!-- sortablejs -->
<script
  src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
  integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ="
  crossorigin="anonymous"></script>
<!-- sortablejs -->
<script>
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
</script>
<!-- apexcharts -->
<!-- <script
 src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
  integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
  crossorigin="anonymous"></script> -->
<!-- ChartJS -->
<!-- <script>
 // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
 // IT'S ALL JUST JUNK FOR DEMO
 // ++++++++++++++++++++++++++++++++++++++++++

 const sales_chart_options = {
   series: [{
       name: 'Digital Goods',
       data: [28, 48, 40, 19, 86, 27, 90],
     },
     {
       name: 'Electronics',
       data: [65, 59, 80, 81, 56, 55, 40],
     },
   ],
   chart: {
     height: 300,
     type: 'area',
     toolbar: {
       show: false,
     },
   },
   legend: {
     show: false,
   },
   colors: ['#0d6efd', '#20c997'],
   dataLabels: {
     enabled: false,
   },
   stroke: {
     curve: 'smooth',
   },
   xaxis: {
     type: 'datetime',
     categories: [
       '2023-01-01',
       '2023-02-01',
       '2023-03-01',
       '2023-04-01',
       '2023-05-01',
       '2023-06-01',
       '2023-07-01',
     ],
   },
   tooltip: {
     x: {
       format: 'MMMM yyyy',
     },
   },
 };

 const sales_chart = new ApexCharts(
   document.querySelector('#revenue-chart'),
   sales_chart_options,
 );
 sales_chart.render();
</script> -->
<!-- jsvectormap -->
<!-- <script
 src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
 integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
 crossorigin="anonymous"></script>
<script
 src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
 integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
 crossorigin="anonymous"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>

<!-- jsvectormap -->
<script>
  //  const visitorsData = {
  //    US: 398, // USA
  //    SA: 400, // Saudi Arabia
  //    CA: 1000, // Canada
  //    DE: 500, // Germany
  //    FR: 760, // France
  //    CN: 300, // China
  //    AU: 700, // Australia
  //    BR: 600, // Brazil
  //    IN: 800, // India
  //    GB: 320, // Great Britain
  //    RU: 3000, // Russia
  //  };

  // World map by jsVectorMap
  //  const map = new jsVectorMap({
  //    selector: '#world-map',
  //    map: 'world',
  //  });

  // Sparkline charts
  const option_sparkline1 = {
    series: [{
      data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
    }, ],
    chart: {
      type: 'area',
      height: 50,
      sparkline: {
        enabled: true,
      },
    },
    stroke: {
      curve: 'straight',
    },
    fill: {
      opacity: 0.3,
    },
    yaxis: {
      min: 0,
    },
    colors: ['#DCE6EC'],
  };

  //  const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
  //  sparkline1.render();

  //  const option_sparkline2 = {
  //    series: [{
  //      data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
  //    }, ],
  //    chart: {
  //      type: 'area',
  //      height: 50,
  //      sparkline: {
  //        enabled: true,
  //      },
  //    },
  //    stroke: {
  //      curve: 'straight',
  //    },
  //    fill: {
  //      opacity: 0.3,
  //    },
  //    yaxis: {
  //      min: 0,
  //    },
  //    colors: ['#DCE6EC'],
  //  };

  //  const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
  //  sparkline2.render();

  //  const option_sparkline3 = {
  //    series: [{
  //      data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
  //    }, ],
  //    chart: {
  //      type: 'area',
  //      height: 50,
  //      sparkline: {
  //        enabled: true,
  //      },
  //    },
  //    stroke: {
  //      curve: 'straight',
  //    },
  //    fill: {
  //      opacity: 0.3,
  //    },
  //    yaxis: {
  //      min: 0,
  //    },
  //    colors: ['#DCE6EC'],
  //  };

  //  const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
  //  sparkline3.render();
  // Declare the global variable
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
          imagepath = "<?= IMG_URL ?>/users/" + image; // Assign to the global variable
          // console.log("imagepath", imagepath);
          // console.log("user", user);
          $('#username').val(user.username);
          $('#email').val(user.email);
          $('.profile-image').attr('src', imagepath);
        } else {
          // Show error using SweetAlert
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message || 'An unexpected error occurred while fetching the profile.'
          });
        }
      },
      error: function(xhr, status, error) {
        // Show error using SweetAlert when the request itself fails
        Swal.fire({
          icon: 'error',
          title: 'Request Failed',
          text: 'An error occurred while making the request: ' + error
        });
      }
    });
  }

  // You can now access 'imagepath' anywhere in your script

  // Validation rules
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

  // Function to validate a field and show error only on demand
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

  // Validate on blur (when the field loses focus)
  $('#username, #email, #password, #confirmPassword').on('blur', function() {
    validateField($(this), true); // Show error only on blur
  });

  // Special case for password: re-validate confirmPassword when password changes
  $('#password').on('blur', function() {
    const isValid = validateField($(this), true);
    if (isValid) {
      validateField($('#confirmPassword'), true); // Re-check confirm password
    }
  });

  // Form submission handler

  userProfile();
</script>
<!-- end::Script -->