<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<style>
    table,
    th,
    td {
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

<h3 class="box-title"><?php echo __('Reporte Medidas/Acciones/Indicadores ' . $period); ?></h3><br>

<table>
    <?php $measures = $this->requestAction(array('action' => 'info'), array(2)); ?>
    <thead>
        <tr>
            <th><?php echo __('NMinisterio'); ?></th>
            <th><?php echo __('Servicio'); ?></th>
            <th><?php echo __('N° Medida'); ?></th>
            <th><?php echo __('Medida'); ?></th>
            <th><?php echo __('Compromete'); ?></th>
            <th><?php echo __('Indicador Género PMG'); ?></th>
            <th><?php echo __('Acción/Indicador'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ministries as $num => $ministry) : ?>
            <?php $num2 = 1; ?>
            <?php foreach ($measures as $measureName) : ?>
                <?php
                $section = $num2;
                $personId = $ministry['Person'][0]['id'];
                ?>
                <tr>
                    <td><?php echo ++$num; ?></td>
                    <td><?php echo $ministry['Ministry']['name']; ?></td>
                    <td><?php echo $num2++; ?></td>
                    <td><?php echo $measureName; ?></td>
                    <td>
                        <?php
                        $op = $this->requestAction(array('action' => 'info'), array(3, $section, $personId, $periodId));

                        echo (@$op[0]['AnswerWorkProgram']['answer']) ? 'Si' : 'No';
                        ?>
                    </td>
                    <td><?php echo (@$op[1]['AnswerWorkProgram']['answer']) ? 'Si' : 'No'; ?></td>
                    <?php

                    $numbers = $this->requestAction(array('action' => 'info'), array(1, $section, $personId, $periodId));
                    ?>
                    <td>
                        <?php foreach ($numbers as $number) : ?>
                            <?php
                            $number3 = $number['AnswerWorkProgram']['section'];
                            $name = $this->requestAction(array('action' => 'find_field'), array($number3, $personId, $periodId, 'name'));
                            $valued = $this->requestAction(array('action' => 'valued_checkbox'), array($number3, $number['AnswerWorkProgram']['id']));

                            echo $number3 . ') ' . $name . ' (';
                            echo 'Indicador PMG: ';
                            echo ($valued) ? 'Si' : 'No';
                            echo ')';

                            ?><br><br>
                        <?php endforeach; ?>
                    </td>
                <?php endforeach; ?>
            <?php endforeach; ?>
    <tbody>
</table>