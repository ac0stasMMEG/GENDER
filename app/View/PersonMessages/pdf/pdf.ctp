<style>
    @media print {
        @page { margin: 0.5cm; }
            body { margin: 0.5cm; }
    }

    .bg{
        background-color: #e2e2e2;
    }

</style>
<?php 
    $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
    $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
    $stampApproval = $this->Html->assetUrl('timbre_aprobado.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
?>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
        <table style="width: 100%;">
            <tr>
                <td style="width: 25%;"><?php echo $this->Html->image($imageHead, array('width'=>'150px')); ?></td>
                <td style="width: 50%;text-align:center"><br><br><h4><?php echo __('FICHA DE REUNIÓN DE ASISTENCIA TÉCNICA<br>EQUIDAD DE GÉNERO'); ?></h4></td>
                <td style="width: 25%;text-align:right">
                    <?php echo (!empty($messageApprovedSectoralist)) ? $this->Html->image($stampApproval, array('width'=>'150px')) : null; ?>
                </td>
            </tr>
        </table>
    </head><br><br>
    <body>
        <table border="1" cellspacing="1" cellpadding="1" style="width: 100%;">
            <tr>
                <td style="width: 25%;" class="bg"><strong><?php echo __('Ministerio y/o Servicio'); ?></strong></td>
                <td><?php echo $service['Parent']['name'].' - '.$service['Ministry']['name']; 
                //debug($service['Parent']['name']);exit;?></td>
            </tr>
            <tr>
                <td style="width: 25%;" class="bg"><strong><?php echo __('Sectorialista'); ?></strong></td>
                <td><?php echo @$person['ParentPerson']['name'].' '.@$person['ParentPerson']['lastname']; ?></td>
            </tr>
        </table>
        <table border="1" cellpadding="1" cellspacing="1" style="width:100%">
            <tbody>
                <tr>
                    <td class="bg"><strong><?php echo __('Fecha reunión'); ?></strong></td>
                    <td>
                        <?php 
                            $meetDate = date_create($message['TechnicalAssistance']['meet_date']);
                            echo date_format($meetDate,"d-m-Y");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td style="width:25%" class="bg"><strong><?php echo __('Asistentes'); ?></strong></td>
                    <td><?php echo $message['TechnicalAssistance']['assistants']; 
                    //debug($message['TechnicalAssistance']['assistants']);exit;?></td>
                </tr>
                <tr>
                    <td class="bg"><strong><?php echo __('Objetivo Reunión'); ?></strong></td>
                    <td><?php echo $message['TechnicalAssistance']['target']; ?></td>
                </tr>
                <tr>
                    <td class="bg"><strong><?php echo __('Asistencia Técnica'); ?></strong></td>
                    <td style="text-align: justify;"><?php echo $message['TechnicalAssistance']['technical_assistance']; ?></td>
                </tr>
                <tr>
                    <td class="bg"><strong><?php echo __('Observaciones y Acuerdos de Trabajo'); ?></strong></td>
                    <td><?php echo $message['TechnicalAssistance']['observation']; ?></td>
                </tr>
            </tbody>
        </table>
        <br><br>
        <table border="1" cellspacing="1" cellpadding="1" style="width: 100%;">
            <tr><td class="bg" colspan="2" style="text-align:center"><strong><?php echo __('BITÁCORA'); ?></strong></td></tr>
            <tr>
                <td style="width: 25%;" class="bg"><strong><?php echo __('Fecha Emisión: '); ?></strong></td>
                <td>
                    <?php 
                        $created = date_create($message['TechnicalAssistance']['created']);
                        echo date_format($created,"d-m-Y");
                    ?>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;" class="bg"><strong><?php echo __('Fecha Aprobación (Sector): '); ?></strong></td>
                <td>
                    <?php 
                        if(empty($messageApprovedSector)):
                            echo null;
                        elseif(is_array($messageApprovedSector)):
                            $createdSector = date_create($messageApprovedSector['PersonMessage']['created']);
                            if($createdSector > $created):
                                echo date_format($createdSector,"d-m-Y");
                            endif;
                        elseif(!empty($messageApprovedSector)):
                            echo date('d-m-Y', $messageApprovedSector);
                        endif; 
                        //debug("hola");exit;
                    ?>
                </td>
            </tr>
        </table>
    </body><br><br>
    <footer>
        <?php echo $this->Html->image($imageFooter, array('width'=>'115px')); ?>
    </footer>
</html>