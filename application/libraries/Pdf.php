<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;

class Pdf {

    public function generate($html, $filename = '')
    {
        require_once FCPATH . 'vendor/autoload.php';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream($filename.".pdf", ["Attachment"=>0]);
    }
}