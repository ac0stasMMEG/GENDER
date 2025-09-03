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

<h3 class="box-title"><?php echo __('N° de Servicios con Programas de Género: total; total x por ministerio; total nivel central/regiones para el periodo '.$periodName); ?></h3><br>

<table>
    <tr>
        <th><?php echo __('Regional'); ?></th>
        <td><?php echo $totalRegional; ?></td>
    </tr> 
    <tr>
        <th><?php echo __('Central'); ?></th>
        <td><?php echo $totalCentral; ?></td>
    </tr> 
    <tr>
        <th><?php echo __('Servicios'); ?></th>
        <td><?php echo $totalServices; ?></td>
    </tr> 
    <tr>
        <th><?php echo __('Ministerios'); ?></th>
        <td><?php echo $totalMinistries; ?></td>
    </tr>    
</table><br>
<table>
    <thead>
        <tr>
            <th><?php echo __('Nro'); ?></th>
            <th><?php echo __('Ministerio'); ?></th>
            <th><?php echo __('Servicio'); ?></th>
            <th><?php echo __('Regional'); ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ministries as $num => $ministry): ?>
            <tr>
                <td><?php echo ++$num; ?></td>
                <td><?php echo h($ministry['Parent']['name'])?>&nbsp;</td>
                <td><?php echo h($ministry['Ministry']['name']); ?>&nbsp;</td>
                <td>
                    <?php 
                        echo ($ministry['Ministry']['regional']) ? __('Si') : __('No'); 
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>