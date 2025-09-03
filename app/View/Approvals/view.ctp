<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">
		
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php  echo __('Detalle de Aprobaciones'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('Volver'), $this->request->referer(), array('class' => 'btn btn-primary', 'escape' => false)); ?>					
                </div><!-- /.actions -->
			</div>
			
			<div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
					<tbody>
                        <tr>		
                                <td><strong><?php echo __('Servicio'); ?></strong></td>
                                <td>
                                    <?php echo h($approvals[0]['Ministry']['name']); ?>
                                    &nbsp;
                                </td>
                        </tr>
                        <tr>		<td><strong><?php echo __('Periodo'); ?></strong></td>
                                <td>
                                    <?php echo h($approvals[0]['Approval']['period']); ?>
                                    &nbsp;
                                </td>
                        </tr>
					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->
			
		</div><br><!-- /.view -->
        
        <div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Aprobaciones'); ?></h3>
					<div class="box-tools pull-right">
						<?php //echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> '.__('Nuevo Servicio'), array('controller' => 'ministries', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					
                    </div><!-- /.actions -->
				</div>
					
                <div class="box-body table-responsive">
                    <table id="Approvals" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center"><?php echo __('Nro.'); ?></th>
                                <th class="text-center"><?php echo __('Nivel Aprobacion'); ?></th>
                                <th class="text-center"><?php echo __('Tipo Aprobacion'); ?></th>
                                <th class="text-center"><?php echo __('Observacion'); ?></th>
                                <th class="text-center"><?php echo __('Creada'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approvals as $count => $approval): ?>
                                <tr>
                                    <td class="text-center"><?php echo ++$count; ?></td>
                                    <td class="text-center"><?php echo $approval['Level']['name']; ?></td>
                                    <td class="text-center">
                                        <?php if($approval['Approval']['approved'] === '1'): ?>
                                            <span data-toggle="tooltip" title="" class="badge bg-green" data-original-title="Favorable"><?php echo __('Favorable') ?></span>
                                        <?php else: ?>
                                            <span data-toggle="tooltip" title="" class="badge bg-red" data-original-title="No Favorable"><?php echo __('No Favorable') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?php echo $approval['Approval']['observation']; ?></td>
                                    <td class="text-center"><?php echo $approval['Approval']['created']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table><!-- /.table table-striped table-bordered -->
                </div><!-- /.table-responsive -->
			</div><!-- /.related -->	
	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->
<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    $(function() {
        $("#Approvals").dataTable({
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
