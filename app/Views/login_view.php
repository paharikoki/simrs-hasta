<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ESIRS | <?=METATITLE?></title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="<?=METADESC?>">
  <meta name="keywords" content="<?=METAKEYWORD?>">
  <meta name="author" content="irfani@gmail.com">
  <meta name="licence" content="<?=LICKEY?> / <?=ID_CLIENT?>">
  <link rel="apple-touch-icon" href="<?=UPLOAD_URL?>images/ico/apple-icon-120.png">
  <link rel="shortcut icon" type="image/x-icon" href="<?=UPLOAD_URL?>images/ico/<?=LOGO_ICON?>">
  <link rel="stylesheet" href="<?=CSS_URL?>fonts.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?=CSS_URL?>adminlte.min.css">
</head>
<body class="hold-transition login-page bg-full-screen-image"   style="background-image: url(<?=UPLOAD_URL?>images/logo/<?=BGROUND?>); background-repeat: no-repeat;
     background-size: 100% 100%;
     min-height: 100vh;">
<div class="login-box" style="opacity: 0.90;">
  <!-- /.login-logo -->
  <div class="card card-outline card-info">
    <div class="card-header text-center">
      <div class="row">
        <div class="col-4 text-center">
            <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_BESAR?>" alt="<?=METATITLE?>" width="150" class="img-fluid">
        </div>
        <div class="col-8 text-sm">
                      <strong><?=METATITLE?></strong><br>
                    
                      <i class="fa fa-map-marker-alt"></i> <?=CONTACT_ADDRESS?><br>
                      <?php if (WEBSITE!=''): ?>
                      <i class="fa fa-globe"></i> <?=WEBSITE?><br>
                      <?php endif; ?>
                      <h5 class="text-center" id="jam"></h5>
        </div>             
      </div>
    </div> 
    <div class="card-body">
      <p class="login-box-msg text-bold">Login SIMRS</p>
      <div  align="center" style="color:#F00;" ><strong>
	      <?php
		      if(session()->getFlashdata('msg')):
            echo '<div id="errmsg" class="alert alert-danger">'.session()->getFlashdata('msg').'</div>';
          endif; 
        ?>
         </strong></div>
      <form action="<?=base_url('login/process')?>" method="post" enctype="application/x-www-form-urlencoded" name="myform">
        <div class="input-group mb-3">
       
         <input type="text" name="txtusername" maxlength="30" class="form-control form-control-md" id="txtusername" placeholder="[ ID Pengguna ]"
                        required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
        <input type="password" name="txtpassword" maxlength="20" class="form-control form-control-md" id="txtpassword" placeholder="[ Password ]" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
        
          <div class="col-12">
            <button type="submit" name="txtsubmit" id="txtsubmit" class="btn btn-info btn-block">Login</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      
      <p class="mt-4 mb-1 text-left text-sm">
        Lupa Password? Hubungi : <br>
        <i class="fa fa-phone-square"></i> <?=CONTACT_PHONE?> 
        <?php if (CONTACT_EMAIL!=''): ?>
        / <i class="fa fa-envelope"></i> <?=CONTACT_EMAIL?>
        <?php endif; ?>
                    
      </p>
     
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->
<script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui.min.js"></script>
<script>  
function updateJakartaTime() {
  let currentDate = new Date();
  let options = {
    timeZone: 'Asia/Jakarta',
    hour12: false, 
    hour: '2-digit', 
    minute: '2-digit', 
    second: '2-digit' 
  };
  
  // Get the date and time in Jakarta time
  var jakartaTime = currentDate.toLocaleString('en-US', options);
  var [jam, menit, detik] = jakartaTime.split(":");
  $("#jam").text(jam + ":" + menit + ":" + detik);
}
  
$(document).ready(function() {
  setInterval(updateJakartaTime, 1000);
  if ($("#errmsg").length > 0 ) {
      $( ".login-box" ).effect( "shake" );
  }
});
</script>  
</body>
</html>
