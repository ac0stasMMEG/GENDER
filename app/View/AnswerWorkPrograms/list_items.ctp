
<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-md-9 col-md-offset-2">
		<div class="box box-success">
			<div class="box-header">
                <h3 class="box-title"><?php echo $measure['WorkProgram']['question']; ?></h3> 
			</div>
			<div class="box-body table-responsive">

				<fieldset>
					<div class="form-group">
                        <table id="AnswerWorkProgram" class="table table-bordered table-striped">
                            <thead>
						        <tr>
                                    <th class="text-center"><?php echo __('Número'); ?></th>
                                    <th class="text-center"><?php echo __('Nombre'); ?></th>
                                    <th class="text-center"><?php echo __('Indicador PMG'); ?></th>
                                    <th class="text-center"><?php echo __('Acciones'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if($workPrograms): 
                                        foreach($workPrograms as $question): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <?php
                                                        $section = $question['AnswerWorkProgram']['section'];
                                                        $personId = $question['AnswerWorkProgram']['person_id'];
                                                        $peridoId = $question['AnswerWorkProgram']['period_id'];

                                                        //print_r($section.' => '.$personId.' => '.$peridoId);

                                                        $number = $this->requestAction(array('action' => 'find_field'), array($section, $personId, $peridoId, 'number')); 
                                                        
                                                        echo $number; 
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php 
                                                        $name = $this->requestAction(array('action' => 'find_field'), array($section, $personId, $peridoId, 'name')); 
                                                        
                                                        echo $name; 
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php //debug($question['AnswerWorkProgram']['id']);
                                                        $valued = $this->requestAction(array('action' => 'valued_checkbox'), array($question['AnswerWorkProgram']['section'], $question['AnswerWorkProgram']['id'])); 
                                                        $disabled = is_null($valued) ? true : !$valued;
                                                        $checked = is_null($valued) ? false :$valued;

                                                        echo $this->Form->input('pmg', array('label' => false, 'type' => 'checkbox', 'multiple' => 'checkbox', 'class' => 'read', 'id' => $question['AnswerWorkProgram']['section'], 'disabled' => $disabled, 'checked' => $checked)); 
                                                    ?>
                                                </td>
                                                <td class="text-center" style="width: 20%;">
                                                    <div class="btn-group">
                                                        <?php 
                                                            $sections[$question['AnswerWorkProgram']['section']] = $question['AnswerWorkProgram']['section'];

                                                            echo $this->Html->link(__('Editar'), array('action' => 'section_three_edit/'.$question['AnswerWorkProgram']['section'], $ministryId), array('class' => 'btn btn-success', 'escape' => false));
                                                            
                                                            echo $this->Form->postLink(__('Eliminar'), array('action' => 'delete', $question['AnswerWorkProgram']['section'], $ministryId), array('class' => 'btn btn-danger'), __('¿ Está seguro de querer eliminar %s?', $number.': '.$name));
                                                        ?>
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php endforeach; ?>
                                <?php endif?>
                            </tbody>    
						</table>
					</div><!-- .form-group -->
                    <div class="box-tools pull-left">
                        <?php 
                            echo $this->Html->link(__('Volver'), array('action' => 'section_two_edit', $ministryId), array('class' => 'btn btn-success', 'escape' => false));
                        ?>
                    </div>
                    <div class="box-tools pull-right">
                        <?php
                            $numSection = abs($section);
                            $val = $numSection;
                            $statusSection = false;
                            
                            while(!$statusSection){

                                $val += 0.01;
                                $val = number_format($val, 2);
                                
                                if(@$sections["$val"]):
                                   
                                else:    
                                    $sectionNew = $val;
                                    $statusSection = true;
                                endif;

                            }

                            echo $this->Html->link(__('Nuevo'), array('action' => 'section_three_edit', $sectionNew, $ministryId), array('class' => 'btn btn-success', 'escape' => false));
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
        $("#AnswerWorkProgram").dataTable({
            "bPaginate": false,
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

    $(".read").click(function() {
        var section = $(this).attr('id');
        var val = $(this).is(':checked');
        var check = false;
        var ministry = '<?php echo $ministryId; ?>';
        
        $.ajax({
            type: 'POST',
            dataType: 'jsonp',
            url: '<?php echo $this->Html->webroot("answer_work_programs/pmg_indicator/"); ?>' + section + '/' + val + '/' + ministry,
        });

        $('input[type=checkbox]').each(function () {
            if (this.checked) { 
                $(this).attr("disabled", false);
                check= true;
            }else{
                $(this).attr("disabled", true);
            }
        });

        if(!check){
            $('input[type=checkbox]').attr("disabled", false);
        }

    });

    $( document ).ready(function() {
        var check = false;

        $('input[type=checkbox]').each(function () {
            if (this.checked) { 
                check= true;
            }
        });

        if(!check){
            $('input[type=checkbox]').attr("disabled", false);
        }
    });

</script>