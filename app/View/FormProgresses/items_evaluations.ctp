<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-md-8 col-md-offset-2">
		<div class="box box-primary">
			<div class="box-header">
                <h3 class="box-title"><?php echo $ministryName; ?></h3> 
			</div>
			<div class="box-body table-responsive">

				<fieldset>
					<div class="form-group">
                        <div style="text-align:center">
                            <h4><?php echo $measure['WorkProgram']['question']; ?></h4>
                        </div>
                        <table id="FormProgresses" class="table table-bordered table-striped">
                            <thead>
						        <tr>
                                    <th class="text-center"><?php echo __('Número'); ?></th>
                                    <th class="text-center"><?php echo __('Nombre'); ?></th>
                                    <th class="text-center"><?php echo __('Indicador PMG'); ?></th>
                                    <th class="text-center"><?php echo __('Acciones'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($workPrograms as $num => $question): ?>
                                    <tr>
                                        <td class="text-center">
                                            <?php
                                                $section = $question['AnswerWorkProgram']['section'];
                                                $personId = $question['AnswerWorkProgram']['person_id'];
                                                $peridoId = $question['AnswerWorkProgram']['period_id'];
                                                $type = $question['AnswerWorkProgram']['answer'];

                                                $number = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'number')); 
                                                echo $number; 
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                                $name = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'name')); 
                                                echo $name; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                                $valued = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'valued_checkbox'), array($question['AnswerWorkProgram']['section'], $question['AnswerWorkProgram']['id'])); 
                                                $disabled = true;
                                                $checked = is_null($valued) ? false :$valued;

                                                echo $this->Form->input('pmg', array('label' => false, 'type' => 'checkbox', 'disabled' => $disabled, 'checked' => $checked)); 
                                            ?>
                                        <td class="text-center">
                                            <?php 
                                                $action = ($question['WorkProgram']['id'] == "6183dfe0-5d70-49f8-9c24-391085ff8141") ? 0 : 1;

                                                if($checked):
                                                    if($groupId <> 4):
                                                        echo $this->Html->link(__('Ver Verificador'), array('action' => 'items_progress_evaluations_view', $question['AnswerWorkProgram']['id'], $action), array('class' => 'btn btn-primary', 'escape' => false));
                                                    else:                           
                                                        echo $this->Html->link(__('Cargar Verificadores'), array('action' => 'items_progress_evaluations', $question['AnswerWorkProgram']['id'], $action), array('class' => 'btn btn-primary', 'escape' => false));
                                                    endif;
                                                endif;
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>    
						</table>
					</div><!-- .form-group -->
                    <div class="box-tools pull-left">
                        <?php 
                            echo $this->Html->link(__('Volver'), array('action' => 'list_items_evaluations', $ministryId), array('class' => 'btn btn-primary', 'escape' => false));
                        ?>
                    </div>
                    <div class="box-tools pull-right">
                        <?php 
                            //echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> Nuevo'), array('action' => 'section_three_edit/'.$sectionNew), array('class' => 'btn btn-primary', 'escape' => false));
                        ?>
                    </div>
				</fieldset>

			<?php echo $this->Form->end(); ?>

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
        $("#FormProgresses").dataTable({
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