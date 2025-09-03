<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

    <div class="box box-primary">
		<div class="box-header">
			<h3 class="box-title"><?php echo __('Fichas de Asistencia Técnicas'); ?></h3>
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
                            <th class="text-center"><?php echo __('1er Periodo'); ?></th>
							<th class="text-center"><?php echo __('2do Periodo'); ?></th>
							<th class="text-center"><?php echo __('3er Periodo'); ?></th>
							<th class="text-center"><?php echo __('4to Periodo'); ?></th>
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
                                <?php 
                                    $firstPeriod = $this->requestAction('person_messages/periods_technical_assistance/1/'.$ministry['Ministry']['id']);

                                    echo !empty($firstPeriod[0]) ? $this->Html->link(($firstPeriod[1]) ? __('Ficha (aprobada)') : __('Ficha (pendiente)'), array('controller' => 'person_messages', 'action' => 'pdf', $firstPeriod[0], 'ext' => 'pdf'), array('class' => ($firstPeriod[1]) ? 'btn btn-success' : 'btn btn-warning', 'escape' => false, 'title' => __('Ficha Asistencia Técnica (PDF)'), 'data-toggle' => 'tooltip', 'target' => '_blank')) : 'Sin información';
                                ?>
                            </td>
							<td class="text-center">
                                <?php 
                                    $secondPeriod = $this->requestAction('person_messages/periods_technical_assistance/2/'.$ministry['Ministry']['id']);
                                    echo !empty($secondPeriod[0]) ? $this->Html->link(($secondPeriod[1]) ? __('Ficha (aprobada)') : __('Ficha (pendiente)'), array('controller' => 'person_messages', 'action' => 'pdf', $secondPeriod[0], 'ext' => 'pdf'), array('class' => ($secondPeriod[1]) ? 'btn btn-success' : 'btn btn-warning', 'escape' => false, 'title' => __('Ficha Asistencia Técnica (PDF)'), 'data-toggle' => 'tooltip', 'target' => '_blank')) : 'Sin información';
                                ?>
                            </td>
							<td class="text-center">
                                <?php 
                                    $thirdPeriod = $this->requestAction('person_messages/periods_technical_assistance/3/'.$ministry['Ministry']['id']);
                                    echo !empty($thirdPeriod[0]) ? $this->Html->link(($thirdPeriod[1]) ? __('Ficha (aprobada)') : __('Ficha (pendiente)'), array('controller' => 'person_messages', 'action' => 'pdf', $thirdPeriod[0], 'ext' => 'pdf'), array('class' => ($thirdPeriod[1]) ? 'btn btn-success' : 'btn btn-warning', 'escape' => false, 'title' => __('Ficha Asistencia Técnica (PDF)'), 'data-toggle' => 'tooltip', 'target' => '_blank')) : 'Sin información';
                                ?>
                            </td>
							<td class="text-center">
                                <?php 
                                    $fourthPeriod = $this->requestAction('person_messages/periods_technical_assistance/4/'.$ministry['Ministry']['id']);
                                    echo !empty($fourthPeriod[0]) ? $this->Html->link(($fourthPeriod[1]) ? __('Ficha (aprobada)') : __('Ficha (pendiente)'), array('controller' => 'person_messages', 'action' => 'pdf', $fourthPeriod[0], 'ext' => 'pdf'), array('class' => ($fourthPeriod[1]) ? 'btn btn-success' : 'btn btn-warning', 'escape' => false, 'title' => __('Ficha Asistencia Técnica (PDF)'), 'data-toggle' => 'tooltip', 'target' => '_blank')) : 'Sin información';
                                ?>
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
    });
    
</script>