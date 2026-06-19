<?php

require '../vendor/autoload.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$dompdf->loadHtml('<h1>PDF de prueba</h1>');

$dompdf->render();

file_put_contents(
'../cotizaciones_pdf/prueba.pdf',
$dompdf->output()
);

echo "PDF generado";