<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-info elevation-4 bg-gradient-navy">
    <!-- Brand Logo -->
    <a href="<?=base_url()?>" class="brand-link">
    <img class="brand-image" alt="<?=METATITLE?>" src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" width="24">
      <span class="brand-text font-weight-bold text-sm"><?=METATITLE?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar pb-3">
      <!-- Sidebar user (optional) -->
      <?php
                if (session()->get('photo')!='') {
                  $photo_profile = session()->get('photo');
                } else {
                  $photo_profile = 'profile_avatar.jpg';
                }
        ?>
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo UPLOAD_URL.'images/photo_profile/'.$photo_profile; ?>" class="img-circle elevation-2" alt="<?=strtoupper(session()->get('nama'))?>">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?=strtoupper(session()->get('nama'))?></a>
          <a href="<?=base_url('myprofile')?>" title="Edit My Profile"><button class="btn btn-info btn-xs"><i class="fa  fa-user"></i></button></a>
                   <a href="<?=base_url('login/logout')?>" title="Keluar dari SIMRS"><button class="btn btn-danger btn-xs"><i class="fa fa-power-off"></i> Logout</button></a>
                    <button class="btn btn-success btn-xs" title="Refresh Halaman Ini" onClick="location.reload(true);"><i class="fas fa-sync-alt"></i></button>
                    <button class="btn btn-warning btn-xs" title="Kembali Ke Halaman Sebelumnya" onClick="window.history.back();"><i class="fa fa-arrow-left"></i></button>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2 text-md">
      <?=$menunav?>
      <?php
      /*   <!-- <ul class="nav nav-pills nav-child-indent nav-compact nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Dashboard
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?=base_url('pages/dt')?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Datatable</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?=base_url('pages/dt_filter')?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Datatable Filter</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?=base_url('pages/dt_sticky')?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Datatable Sticky Col</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="<?=base_url()?>" class="nav-link">
            <i class="nav-icon fas fa-info"></i>
            <p>
            Help
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?=base_url('pages/dt')?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>About</p>
              </a>
            </li>
          </ul>  
        </li> 
      
      </ul> --> */
      ?>
      
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>