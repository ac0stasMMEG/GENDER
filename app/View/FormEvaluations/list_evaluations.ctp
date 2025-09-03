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
                            <th class="text-center"><?php echo __('Verificadores'); ?></th>
                            <!-- <th class="text-center"><?php //echo __('Estado IEPG'); ?></th> -->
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
                                <?php
                                    $phase = 3;
                                    $verifiersStatus = $this->requestAction(array('action' => 'verifiers_status'), array($ministry['Ministry']['id'], $phase)); 
                                    
                                    echo $verifiersStatus;
                                ?>
                            </td>
                            <!--<td class="text-center">
                                <?php //echo $this->requestAction(array('controller' => 'attachments', 'action' => 'status_program_evaluation_view'), array($ministry['Ministry']['id'], $periodId)); ?>
                            </td>-->
                            <td class="text-center">
                                <?php 
                                    if($view == 1):
                                        echo $this->Html->link(__('<i class="glyphicon glyphicon-check"></i>  Informe Evaluación Programa de Género'), array('controller' => 'attachments', 'action' => 'program_evaluation_view', $ministry['Ministry']['id']), array('class' => 'btn btn-primary btn-large', 'escape' => false));
                                    elseif($view == 2):
                                        echo $this->Html->link(__('<i class="glyphicon glyphicon-check"></i>  Repositorio'), array('controller' => 'attachments', 'action' => 'repository_view', $ministry['Ministry']['id']), array('class' => 'btn btn-primary btn-large', 'escape' => false)); 
                                    else:
                                        echo $this->Html->link(__('<i class="glyphicon glyphicon-check"></i>  Informe Resultados'), array('controller' => 'form_progresses', 'action' => 'list_items_evaluations', $ministry['Ministry']['id']), array('class' => 'btn btn-primary btn-large', 'escape' => false));
                                    endif;
                                ?>
                            </td></th> 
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
        $("#AnswerWorkPrograms").dataTable({
            "aaSorting": [],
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