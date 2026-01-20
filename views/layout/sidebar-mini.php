<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!-- Sidebar Brand -->
  <div class="sidebar-brand">
    <a href="<?= PAGE_URL?>/index.php" class="brand-link">
      <img src="<?= IMG_URL?>/logo.png" alt="Bhutra Logo" class="brand-image opacity-75 shadow" />
      <!-- <span class="brand-text fw-light">Event Manager</span> -->
    </a>
  </div>

  <!-- Sidebar Wrapper -->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Master Menu -->
        <li class="nav-item <?= in_array($current_page, ['members.php', 'place.php', 'events.php','gift.php', 'categories.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link">
            <p>
              <i class="fa fa-database" aria-hidden="true"></i>
              Master
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview" style="padding-left: 15px;">
            <li class="nav-item">
              <a href="categories.php" class="nav-link <?= ($current_page == 'categories.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'categories.php') ? 'text-primary' : '' ?>"></i>
                <p>Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="place.php" class="nav-link <?= ($current_page == 'place.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'place.php') ? 'text-primary' : '' ?>"></i>
                <p>Place</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="gift.php" class="nav-link <?= ($current_page == 'gift.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'gift.php') ? 'text-primary' : '' ?>"></i>
                <p>Gift</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="members.php" class="nav-link <?= ($current_page == 'members.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'members.php') ? 'text-primary' : '' ?>"></i>
                <p>Member</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="events.php" class="nav-link <?= ($current_page == 'events.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'events.php') ? 'text-primary' : '' ?>"></i>
                <p>Event</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="invites.php" class="nav-link  <?= ($current_page == 'invites.php') ? 'active' : '' ?>">
            <p>
              <i class='fa fa-address-card'></i>
              Invites
            </p>
            <!-- <i class="nav-arrow bi bi-chevron-right"></i> -->
          </a>
        </li>
        <!-- <li class="nav-item <?= in_array($current_page, ['guest-management.php', 'stay-management.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link">
            <p>
              <i class='fa fa-bed'></i>
              Management
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="guest-management.php" class="nav-link <?= ($current_page == 'guest-management.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'guest-management.php') ? 'text-primary' : '' ?>"></i>
                <p>Travell</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="stay-management.php" class="nav-link <?= ($current_page == 'stay-management.php') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-record-circle-fill <?= ($current_page == 'stay-management.php') ? 'text-primary' : '' ?>"></i>
                <p>Stay</p>
              </a>
            </li>
          </ul>
        </li> -->


        <li class="nav-item <?= in_array($current_page, ['general-report.php', 'room-allocation-report.php', 'available-room-report.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link">
            <p>
              <i class="fa fa-database" aria-hidden="true"></i>
              Reports
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview" style="padding-left: 15px;">
            <li class="nav-item">
              <a href="general-report.php" class="nav-link <?= ($current_page == 'general-report.php') ? 'active' : '' ?>">
                <i class="nav-icon fa fa-file-text"></i>
                <p>General</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="room-allocation-report.php" class="nav-link <?= ($current_page == 'room-allocation-report.php') ? 'active' : '' ?>">
                <i class="nav-icon fa fa-door-closed"></i>
                <p>Room Allocation</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="available-room-report.php" class="nav-link <?= ($current_page == 'available-room-report.php') ? 'active' : '' ?>">
                <i class="nav-icon fa fa-door-open"></i>
                <p>Available Room</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </div>
</aside>