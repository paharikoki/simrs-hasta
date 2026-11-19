<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=$content_title?> - ESIRS @ <?=METATITLE?></title>
  <meta name="description" content="<?=METADESC?>">
  <meta name="keywords" content="<?=METAKEYWORD?>">
  <meta name="author" content="irfani@gmail.com">
  <meta name="cid" content="<?=APP_CLIENT_ID?>">
  <meta http-equiv="refresh" content="14400;url=<?=base_url()?>login/logout" />
  <link rel="apple-touch-icon" href="<?=UPLOAD_URL?>images/ico/apple-icon-120.png">
  <link rel="shortcut icon" type="image/x-icon" href="<?=UPLOAD_URL?>images/ico/<?=LOGO_ICON?>">
  <link rel="stylesheet" href="<?=CSS_URL?>fonts.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?=CSS_URL?>adminlte.min.css">
  <link rel="stylesheet" href="<?=CSS_URL?>ai-chat.css">
  <link rel="stylesheet" type="text/css" href="<?=PLUGIN_URL?>jquery-ui/jquery-ui.min.css">
  <link rel="stylesheet" type="text/css" href="<?=PLUGIN_URL?>medical-icon/css/wfmi-style.css">
  <link rel="stylesheet"  type="text/css" href="<?=PLUGIN_URL?>offline/offline-theme-dark.css">
  <link rel="stylesheet"  type="text/css" href="<?=PLUGIN_URL?>offline/offline-language-english.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="<?=PLUGIN_URL?>datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>datatables-select/css/select.bootstrap4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?=PLUGIN_URL?>select2/css/select2.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <link rel="stylesheet" href="<?=PLUGIN_URL?>toastr/toastr.min.css">
  <!-- jQuery -->
  <script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
  <script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?=PLUGIN_URL?>bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?=PLUGIN_URL?>jquery-validation/jquery.validate.min.js"></script>
	<script src="<?=PLUGIN_URL?>jquery-validation/additional-methods.min.js"></script>
	<style>
			.ui-autocomplete {
			max-height: 100px;
			overflow-y: auto;
			overflow-x: hidden;
			position: absolute;
			top: 0;
			left: 0;

			cursor: default;
			z-index:9999 !important;
			}
			* html .ui-autocomplete {
			height: 100px;
			}

			.ui-autocomplete-loading {
			background: white url("<?=IMG_URL?>ajax-loader.gif") right center no-repeat;
			}

	</style>
  <script>
  $.validator.setDefaults({
    errorPlacement: function(error, element) {
      if (element.attr("type") === "radio" || element.attr("type") === "checkbox") {
        error.appendTo(element.closest('.form-group')); 
      } 
      else if (element.closest('.input-group').length) {
        error.insertAfter(element.closest('.input-group'));
      } 
      else {
        error.insertAfter(element);
      }
    },
    highlight: function(element) {
      $(element).addClass("is-invalid");
    },
    unhighlight: function(element) {
      $(element).removeClass("is-invalid");
    }
  });
	</script>