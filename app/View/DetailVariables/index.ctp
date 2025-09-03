<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Detalles Variables'); ?></h3>
                <div class="box-tools pull-right">
                    <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> New Detail Variable'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table id="DetailVariables" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Variable GLobal'); ?></th>
                            <th class="text-center"><?php echo __('Título / Cantidad'); ?></th>
                            <th class="text-center"><?php echo __('Activo'); ?></th>
                            <th class="text-center"><?php echo __('Creado'); ?></th>
                            <th class="text-center"><?php echo __('Modificado'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detailVariables as $detailVariable): ?>
                        <tr>
                            <td class="text-center"><?php echo h($detailVariable['GlobalVariable']['name']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($detailVariable['DetailVariable']['name']); ?>&nbsp;
                            </td>
                            <td class="text-center"><?php echo h($regional[$detailVariable['DetailVariable']['actived']]); ?>&nbsp;
                            </td>
                            <td class="text-center"><?php echo h($detailVariable['DetailVariable']['created']); ?>&nbsp;
                            </td>
                            <td class="text-center">
                                <?php echo h($detailVariable['DetailVariable']['modified']); ?>&nbsp;</td>
                            <td class="text-center">
                                <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $detailVariable['DetailVariable']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $detailVariable['DetailVariable']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'editar')); ?>
                                <?php //echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $detailVariable['DetailVariable']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $detailVariable['DetailVariable']['id'])); ?>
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
    $("#DetailVariables").dataTable({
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