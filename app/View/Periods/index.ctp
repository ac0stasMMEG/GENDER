<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

    <div class="box box-primary">
		<div class="box-header">
			<h3 class="box-title"><?php echo __('Periodos'); ?></h3>
			<div class="box-tools pull-right">
                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> Nuevos Periodos'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> Determinar Fecha/Fases'), array('controller' => 'period_phases', 'action' => 'index'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
            </div>
		</div>	
			<div class="box-body table-responsive">
                <table id="Periods" class="table table-bordered table-striped">
					<thead>
						<tr>
                            <th class="text-center"><?php echo __('Periodo'); ?></th>
                            <th class="text-center"><?php echo __('Medidas Comprometidas en Indicador Género PMG'); ?></th>
                            <th class="text-center"><?php echo __('Descripción'); ?></th>
                            <th class="text-center"><?php echo __('Apertura'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
						</tr>
					</thead>
					<tbody>
                        <?php foreach ($periods as $period): ?>
                            <tr>
                                <td class="text-center"><?php echo h($period['Period']['name']); ?>&nbsp;</td>
                                <td class="text-center"><?php echo h($period['Period']['committed']); ?>&nbsp;</td>
                                <td class="text-center"><?php echo h($period['Period']['description']); ?>&nbsp;</td>
                                <td class="text-center"><?php echo h($openings[$period['Period']['opening']]); ?>&nbsp;</td>
                                <td class="text-center">
                                    <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $period['Period']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip')); ?>
                                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $period['Period']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip')); ?>
                                    <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $period['Period']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip'), __('Are you sure you want to delete # %s?', $period['Period']['name'])); ?>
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
        $("#Periods").dataTable({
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