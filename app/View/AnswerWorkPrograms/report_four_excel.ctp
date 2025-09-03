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
<table>
    <tr>
        <th><?php echo __('Nro'); ?></th>
        <th><?php echo __('Servicio'); ?></th>
        <th><?php echo __('Total/Aprobadas'); ?></th>
        <th><?php echo __('Procentaje/Aprobadas'); ?></th>
        <th><?php echo __('Total/No AProbadas'); ?></th>
        <th><?php echo __('Procentaje/No Aprobadas'); ?></th>
        <th><?php echo __('Total'); ?></th>
    </tr>
    <?php foreach($ministries as $num => $ministry): ?>
        <tr>
            <td><?php echo ++$num; ?></td>
            <td><?php echo $ministry['Ministry']['name']; ?></td>
            <?php
                $serviceId = $ministry['Ministry']['id'];
                $approved = $approvedNot = $total = 0;

                if(!empty($measuresByServices[$serviceId])):
                    $data = $measuresByServices[$serviceId];
                    foreach($data as $answerWorkProgramId):

                        $patternOne = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($answerWorkProgramId, 1, $serviceId));

                        $patternTwo = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($answerWorkProgramId, 2, $serviceId));                                                

                        $patternThree = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($answerWorkProgramId, 3, $serviceId));

                        if(($patternOne === 'Si') AND ($patternTwo === 'Si') AND ($patternThree === 'Si')):
                            ++$approved;
                        else:
                            ++$approvedNot;
                        endif;

                    endforeach;
                endif;

                $total = $approved + $approvedNot;
                $approvedPercentage = ($total > 0) ? round((($approved * 100)/$total),2) : 0;
                $approvedNotPercentage = ($total > 0) ? round((($approvedNot * 100)/$total),2) : 0;
            ?>
            <td><?php echo $approved; ?></td>
            <td><?php echo $approvedPercentage; ?></td>
            <td><?php echo $approvedNot; ?></td>
            <td><?php echo $approvedNotPercentage; ?></td>
            <td><?php echo $total; ?></td>
        </tr>
    <?php endforeach; ?>
</table>