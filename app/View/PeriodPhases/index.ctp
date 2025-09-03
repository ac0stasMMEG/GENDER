<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Fases del Período'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-chevron-left"></i> Volver'), array('controller' => 'periods', 'action' => 'index'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table id="PeriodPhases" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Fase'); ?></th>
                            <th class="text-center"><?php echo __('Inicia'); ?></th>
                            <th class="text-center"><?php echo __('Termina'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($periodPhases as $periodPhase): ?>
                        <tr>
                            <td class="text-center">
                                <?php 
                                
                                    $id = $periodPhase['Phase']['id'];
                                
                                    if(($id == '627a7982-e180-4574-a1a8-4c2485ff8141') OR ($id == '640a6aa3-65c4-449f-97ae-3a0c3438719f')):
                                        $class = 'label label-success';
                                    elseif(($id == '627a7a15-0e40-4d16-9773-4c2485ff8141') OR ($id == '63a06996-2ed8-4d71-9393-50ed0a500003')):
                                        $class = 'label label-blue';
                                    else:
                                        $class = 'label label-warning';
                                    endif;
                                ?>
                                <span class="<?php echo $class; ?>">
                                    <?php echo $periodPhase['Phase']['name']; ?>
                                </span>    
                            </td>
                            <td class="text-center"><?php echo h($periodPhase['PeriodPhase']['start']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($periodPhase['PeriodPhase']['end']); ?>&nbsp;</td>
                            <td class="text-center">
                                <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $periodPhase['PeriodPhase']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $periodPhase['PeriodPhase']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'editar')); ?>
                                <?php //echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $periodPhase['PeriodPhase']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $periodPhase['Phase']['name'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div><!-- /.table-responsive -->


        </div><!-- /.index -->

    </div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->

<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    $(function() {
        $("#PeriodPhases").dataTable({
            language: {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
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