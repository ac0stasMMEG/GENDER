<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box-header">
                            <div class="box-tools pull-right">
                                <?php echo ($ministryId == '62a9db2b-7e54-4402-94cc-4ac485ff8141') ? $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_four_excel'), array('class' => 'btn btn-primary', 'escape' => false)) : null; ?>
                            </div>
                        </div>
                        <div class="box-body table-responsive">
                            <p class="text-center" style="font-size:20px">
                                <strong><?php echo __('N° y % de medidas aprobadas/No aprobadas: total, por Servicio; por Sector para el periodo ').' '.$periodName; ?></strong>
                            </p>
                            <table id="Reports" class="table table-bordered table-striped">
                                <thead>
						            <tr>
                                        <th><?php echo __('Nro'); ?></th>
                                        <th><?php echo __('Servicio'); ?></th>
                                        <th><?php echo __('Total/Aprobadas'); ?></th>
                                        <th><?php echo __('Procentaje/Aprobadas'); ?></th>
                                        <th><?php echo __('Total/No AProbadas'); ?></th>
                                        <th><?php echo __('Procentaje/No Aprobadas'); ?></th>
                                        <th><?php echo __('Total'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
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
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><br>
            </div>
        </div>
    </div>
</div>
<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    $(function() {
        $("#Reports").dataTable({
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