<?php
require APPPATH.'Libraries/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
$dompdf = new Dompdf(array('enable_remote' => true));

/*$nama = 'PATALOGI ANATOMI';*/

$html='';
$html .='Helllo';


    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("triase.pdf", array("Attachment" => 0));
    
    // Optionally, to save the PDF on the server
    // file_put_contents('path/to/save/sample_with_css.pdf', $dompdf->output());

    echo $html;

  ?>  