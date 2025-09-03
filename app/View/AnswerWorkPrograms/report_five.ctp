<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="box box-success">
            <div class="box-header">
			    <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_five_excel', false), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body">
                <p class="text-center" style="font-size:20px">
                    <strong><?php echo __('Reporte Medidas/Acciones/Indicadores') . ' ' . $period; ?></strong>
                </p>
                <fieldset>
                    <div class="form-group">
                        <table id="AnswerWorkProgram" class="table table-bordered table-striped">
                            <?php $measures = $this->requestAction(array('action' => 'info'), array(2)); ?>
                            <thead>
                                <tr>
                                    <th><?php echo __('N°'); ?></th>
                                    <th><?php echo __('Ministerio'); ?></th>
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
                                            <td><?php echo $ministry['Parent']['name']; ?></td>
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
                    </div><!-- .form-group -->
                </fieldset>
            </div><!-- /.form -->
        </div><!-- /#page-content .col-sm-9 -->
    </div><!-- /#page-container .row-fluid -->
</div>

<?php
echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    $(function() {
        $("#AnswerWorkProgram").dataTable({
            "bPaginate": false,
            language: {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                "infoEmpty": "Mostrando 0 a 0 de 0 Entradas",
                "infoFiltered": "(Filtrado de _MAX_ total entradas)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Entradas",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
        });
    });
</script>