<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
</head>
<style>
    
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    .table_inner {
        border: 0px !important;
        width: 100%;
    }

    .tr_inner{
        border-bottom: 1px solid black;
    }

</style>
<?php 
    $fileName = "REPORTE_" . date('Ymd') . ".xls"; 
    
    // Headers for download 
    header("Content-Disposition: attachment; filename=\"$fileName\""); 
    header("Content-Type: application/vnd.ms-excel");

?>

<h3 class="box-title">
    <?php
        if($title):
            echo __('N° y % de medidas por cada medida: total; por Sector para el periodo '.$periodName);
        else:
            echo __('N° y % de Servicios que comprometen cada medida, por Sector para el periodo '.$periodName);
        endif;
    ?>
</h3><br>


<?php
    $data = null;

    foreach ($ministries as $idParent => $parent):
        $id = $parent['Ministry']['id'];
?>
    <table>
        <thead>
            <tr>
                <th><?php echo __('Nro'); ?></th>
                <th><?php echo __('Servicio'); ?></th>
                <?php foreach($measures as $name): ?>
                    <th><?php echo $name; ?></th>
                    <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($parent['Child'] as $idChild => $child): ?>
            
                <tr>
                    <td><?php echo ++$idChild; ?></td>
                    <td><?php echo $child['name']?>&nbsp;</td>
                    <?php foreach($measures as $id2 => $name2): ?>
                        <td>
                            <?php
                                $service = $child['id'];
                                $val = $this->requestAction(array('action' => 'measure'), array($id2, $service));
                                @$data[$id][$id2] += $val;

                                echo  is_null($val) ? '-' : (($val) ? 'Si' : 'No');
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            <tr>
            <tr>
                <td colspan="2"><?php echo $parent['Ministry']['name']?>&nbsp;</td>
                <?php foreach($measures as $id2 => $name2): ?>
                    <td>
                        <table class="table_inner">
                            <tr class="tr_inner">
                                <td class="table_inner"><?php echo __('Total'); ?></td>
                                <td class="table_inner"><?php echo $data[$id][$id2]; ?></td>
                            <tr>
                            <tr>
                                <td class="table_inner"><?php echo __('Procentaje'); ?></td>
                                <td class="table_inner"><?php echo round((($data[$id][$id2] * 100)/count($parent['Child'])), 2); ?></td>
                            <tr>
                        </table>
                    </td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table><br>
<?php endforeach; ?>