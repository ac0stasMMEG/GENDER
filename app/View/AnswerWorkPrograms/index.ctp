<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

    <div class="box box-primary">
		<div class="box-header">
			<h3 class="box-title"><?php echo __('Programas de Género'); ?></h3>
			<div class="box-tools pull-right">
                <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> New Answer Work Program'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
            </div>
		</div>	
			<div class="box-body table-responsive">
                <table id="AnswerWorkPrograms" class="table table-bordered table-striped">
					<thead>
						<tr>
                            <th class="text-center"><?php echo __('Nro'); ?></th>
                            <th class="text-center"><?php echo __('Periodo'); ?></th>
                            <th class="text-center"><?php echo __('Sector'); ?></th>
                            <th class="text-center"><?php echo __('Sectorialista'); ?></th>
                            <th class="text-center"><?php echo __('Ministerio'); ?></th>
                            <th class="text-center"><?php echo __('Programa Trabajo'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ($ministries as $count => $ministry): ?>
                        <tr>
                            <td class="text-center">
                                <?php echo ++$count; ?>
                            </td>
                            <td class="text-center">
                                <?php echo $year; ?>
                            </td>
                            <td class="text-center">
                                <?php echo @$ministry['Person'][0]['name'].' '.@$ministry['Person'][0]['lastname']; ?>
                            </td>
                            <td class="text-center">
                                <?php echo @$ministry['Person'][0]['ParentPerson']['name'].' '.@$ministry['Person'][0]['ParentPerson']['lastname']; ?>
                            </td>
                            <td class="text-center">
                                <?php echo $ministry['Ministry']['name']; ?>
                            </td>
                            <td class="text-center">
                                <?php echo $this->Form->input('pmg', array('label' => false, 'type' => 'checkbox', 'class' => 'read', 'id' => $ministry['Ministry']['id'], 'checked' => $ministry['Ministry']['work_program'])); ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <?php 
                                        echo $this->Html->link(__('Ver'), array('controller' => 'answer_work_programs', 'action' => 'new_pdf', $ministry['Ministry']['id']), array('class' => 'btn btn-primary', 'escape' => false, 'target' => '_blank'));

                                        /* echo $this->Html->link(
                                            '📥 Descargar PDF',
                                            array('controller' => 'answer_work_programs', 'action' => 'descargar_pdf', $ministryId),
                                            array('class' => 'btn btn-primary', 'target' => '_blank')
                                        );*/
                                        if(($groupId == '1') OR ($groupId == '3') OR ($groupId == '5')):
                                            echo $this->Html->link(__('Editar'), array('controller' => 'answer_work_programs', 'action' => 'section_two_edit', $ministry['Ministry']['id']), array('class' => 'btn btn-success', 'escape' => false));
                                        endif;
                                    ?>
                                </div>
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
        var t = $('#AnswerWorkPrograms').DataTable({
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

        $("#AnswerWorkPrograms").on("click", ".read", function() {

            var ministry = $(this).attr('id');
            var val = $(this).is(':checked');
            
            $.ajax({
                type: 'POST',
                dataType: 'jsonp',
                url: '<?php echo $this->Html->webroot("ministries/work_program/"); ?>' + ministry + '/' + val,
            });

        });
    });
    
</script>