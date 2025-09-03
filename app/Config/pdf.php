<?php
Configure::write('CakePdf', array(
    'engine' => 'CakePdf.DomPdf',
    'options' => array(
        'print-media-type' => false,
        'outline' => true,
        'dpi' => 96
    ),
    'margin' => array(
        'bottom' => 15,
        'left' => 15,
        'right' => 15,
        'top' => 15
    ),
    'orientation' => 'portrait',
    'download' => true
));
