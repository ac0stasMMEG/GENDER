<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

    <div class="box box-primary">
		<div class="box-header">
			<h3 class="box-title"><?php echo __('Ministerios/Servicios'); ?></h3>
			<div class="box-tools pull-right">
                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> Nueva Ministerio/Servicio'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
            </div>
		</div>	
			<div class="box-body table-responsive">
                <table id="Ministries" class="table table-bordered table-striped">
					<thead>
						<tr>
                            <th class="text-center"><?php echo __('Nro'); ?></th>
                            <th class="text-center"><?php echo __('Ministerio'); ?></th>
                            <th class="text-center"><?php echo __('Servicio'); ?></th>
                            <th class="text-center"><?php echo __('Código Indicador'); ?></th>
                            <th class="text-center"><?php echo __('Activo'); ?></th>
                            <th class="text-center"><?php echo __('Regional'); ?></th>
                            <th class="text-center"><?php echo __('Creado'); ?></th>
                            <th class="text-center"><?php echo __('Modificado'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ($ministries as $ministry): ?>
                            <tr>
                                <td></td>
                                <td class="text-center">
                                    <?php echo $this->Html->link($ministry['Parent']['name'], array('controller' => 'ministries', 'action' => 'view', $ministry['Parent']['id'])); ?>
                                </td>
                                <td class="text-center"><?php echo h($ministry['Ministry']['name']); ?>&nbsp;</td>
                                <td class="text-center"><?php echo h($ministry['Ministry']['code']); ?>&nbsp;</td>
                                <td class="text-center">
                                    <?php 
                                        echo ($ministry['Ministry']['actived']) ? __('Si') : __('No'); 
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        echo ($ministry['Ministry']['regional']) ? __('Si') : __('No'); 
                                    ?>
                                </td>
                                <td class="text-center"><?php echo h($ministry['Ministry']['created']); ?>&nbsp;</td>
                                <td class="text-center"><?php echo h($ministry['Ministry']['modified']); ?>&nbsp;</td>
                                <td class="text-center">
                                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $ministry['Ministry']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false)); ?>
                                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $ministry['Ministry']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false)); ?>
                                    <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $ministry['Ministry']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false), __('Are you sure you want to delete # %s?', $ministry['Ministry']['name'])); ?>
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
    $(document).ready(function () {
        var t = $('#Ministries').DataTable({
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
            columnDefs: [
                {
                    searchable: false,
                    orderable: false,
                    targets: 0,
                },
            ],
            order: [[1, 'asc']],
        });

        t.on('order.dt search.dt', function () {
            let i = 1;

            t.cells(null, 0, { search: 'applied', order: 'applied' }).every(function (cell) {
                this.data(i++);
            });
        }).draw();
    });
    
</script>