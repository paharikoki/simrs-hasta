<?php
/**
 * Created by irfani@gmail.com.
 */
$array_items = array('progress_key' => '');
session()->get($array_items);

  /* File upload progress in PHP 5.4 */

  /* needs a 5.4+ version */
  $version = explode( '.', phpversion() );
  if ( ($version[0] * 10000 + $version[1] * 100 + $version[2]) < 50400 )
      die( 'PHP 5.4.0 or higher is required' );

  if ( !intval(ini_get('session.upload_progress.enabled')) )
      die( 'session.upload_progress.enabled is not enabled' );

  //session_start();

  if ( isset( $_GET['progress'] ) ) {

      $progress_key = strtolower(ini_get("session.upload_progress.prefix").'demo');

      //print_r( $upload_progress);
      echo $progress_key;

      if (!empty(session()->get('progress_key')) ) exit( "uploading..." );
      $array_items = array('progress_key' => $progress_key);
      $upload_progress = session()->get('progress_key');
      /* get percentage */
      $progress = round( ($upload_progress['bytes_processed'] / $upload_progress['content_length']) * 100, 2 );


      exit( "$progress" );
  } else
  {
      ;    //Print_r($_SESSION);
  }

?>
  <script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
<style type="text/css">
    /*iframe*/
    #upload_frame {
        border:0px;
        height:40px;
        width:290px;
        display:none;
    }
    #progress_container {
        width: 290px;
        height: 15px;
        border: 1px solid #CCCCCC;
        background-color:#EBEBEB;
        display: block;
        margin:5px 0px -15px 0px;
    }
    #progress_bar {
        position: relative;
        height: 15px;
        background-color: #abe5f0;
        width: 0%;
        z-index:10;
    }
    #progress_completed {
        font-size:16px;
        z-index:40;
        line-height:15px;
        padding-left:4px;
        color:#000000;
    }

</style>
<script>
    $(document).ready(function() {
//

        setInterval(function()
        {
            $.get("<?php echo base_url('radiologi/progress_upload'); ?>?progress&randval="+ Math.random(), {

//get request to the current URL (upload_frame.php) which calls the code at the top of the page.  It checks the file's progress based on the file id "progress-key=" and returns the value with the function below:
                },
                function(data)	//return information back from jQuery's get request
                {
                    $('#progress_container').fadeIn(100);	//fade in progress bar
                    $('#progress_bar').width(data +"%");	//set width of progress bar based on the $status value (set at the top of this page)
                    $('#progress_completed').html(parseInt(data) +"%");	//display the % completed within the progress bar
                }
            )},1200);	//Interval is set at 500 milliseconds (the progress bar will refresh every .5 seconds)

    });


</script>

<body style="margin:0px">
<font style="font-size: 12px;">Uploading files...</font>
<!--Progress bar divs-->
<div id="progress_container">
    <div id="progress_bar">
        <div id="progress_completed"></div>
    </div>
</div>
<!---->
</body>
