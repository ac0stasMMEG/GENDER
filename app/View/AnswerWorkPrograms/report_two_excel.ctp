<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
</head>
<style>
    
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }

</style>
<?php 
    $fileName = "REPORTE_" . date('Ymd') . ".xls"; 
    
    // Headers for download 
    header("Content-Disposition: attachment; filename=\"$fileName\""); 
    header("Content-Type: application/vnd.ms-excel");

?>

<h3 class="box-title"><?php echo __('Tipo y N° de medidas de género: por Servicio; por ministerio; total para el periodo '.$periodName); ?></h3><br>

<table>
    <thead>
        <tr>
            <th><?php echo __('Nro'); ?></th>
            <th><?php echo __('Medida'); ?></th>
            <th><?php echo __('Total Comprometidas'); ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($workPrograms as $num => $data): ?>
            <tr>
                <td><?php echo ++$num; ?></td>
                <td><?php echo h($data['WorkProgram']['question'])?>&nbsp;</td>
                <td><?php echo h($data[0]['count']); ?>&nbsp;</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table><br>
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
    <?php
        $num = 0; 
        foreach ($ministries as $id => $name): ?>
            <tr>
                <td><?php echo ++$num; ?></td>
                <td><?php echo $name?>&nbsp;</td>
                <?php foreach($measures as $id2 => $name2): ?>
                    <td>
                        <?php
                            $val = $this->requestAction(array('action' => 'measure'), array($id2, $id, $pmg));
                            
                            echo  is_null($val) ? '-' : (($val) ? 'Si' : 'No');
                        ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>