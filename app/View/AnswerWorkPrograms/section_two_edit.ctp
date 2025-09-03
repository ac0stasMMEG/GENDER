<div class="row">
    <div class="col-md-8 col-md-offset-2">
		<div class="box box-success">
			<div class="box-header">
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('Ejes Transversalización'), array('action' => 'summary', $ministryId), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
                <h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3><br>    
			</div>
			<div class="box-body table-responsive">

				<fieldset>
                    <div style="text-align:center"><h4><?php echo $workPrograms[0]['Section']['name']; ?></h4></div>
					<div class="form-group">
                        <table class="table table-bordered table-striped">
                            <thead>
						        <tr>
                                    <th class="text-center"><?php echo __('N°'); ?></th>
                                    <th class="text-center"><?php echo __('Medidas'); ?></th>
                                    <th class="text-center"><?php echo __('Compromete'); ?></th>
                                    <th class="text-center"><?php echo __('En Indicador Género PMG'); ?></th>
                                    <th class="text-center"><?php echo __('Acciones'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = $i = 0; ?>
                                <?php foreach($workPrograms as $num => $question): ?>
                                    <?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): debug($question);// Tipo Indicador ?>
                                        <tr>
                                            <td><?php echo ++$i; ?></td>
                                            <td><?php echo $question['WorkProgram']['question']; ?></td>
                                            <td>
                                                <?php 
                                                    echo $this->Form->create('AnswerWorkProgram', array('role' => 'form'));  
                                                
                                                    $value = $question['AnswerWorkProgram']['answer'];
                                                    $section = $question['AnswerWorkProgram']['section'];
                                                    $disabled = !($value) ? true : false;
                                                    
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id'])); 

                                                    //print_r($question['AnswerWorkProgram']['id']);
                                                    //METAS DUPLICADAS - BORRAR 2DO DATO DUPLICADO
                                                    
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select1', 'label' => false, 'options' => $openings, 'required' => true, 'default' => $value, 'id' => $count)); 
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $btn = $count;
                                                    //$value2 =  (!$value) ? 0 : $workPrograms[($num + 1)]['AnswerWorkProgram']['answer']
                                                    $value2 = $workPrograms[($num + 1)]['AnswerWorkProgram']['answer'];
                                                    $count++;
                                          
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[($num + 1)]['AnswerWorkProgram']['id'])); 

                                                    //print_r($workPrograms[($num + 1)]['AnswerWorkProgram']['id']);
                                                    //METAS DUPLICADAS - BORRAR 2DO DATO DUPLICADO

                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select2', 'label' => false, 'options' => $openings, 'required' => true, 'default' => $value2, 'empty' => '', 'disabled' => (!$value) ? 'disabled' : null)); 
                                                ?>
                                            </td>
                                            <td>
                                                <div>
                                                    <?php 
                                                        echo $this->Form->submit('Editar', array('disabled' => $disabled, 'class' => 'btn btn-success', 'id' => 'btn_'.$btn, 'name' => $question['WorkProgram']['id']));
                                                    ?>
                                                </div>    
                                            </td>
                                        </tr>    
                                        <?php $count++; ?>
                                    <?php endif;?>
                                <?php endforeach; ?>
                            </tbody>    
                            <tfoot>
                                <?php foreach($workPrograms as $question): ?>
                                    <tr>
                                        <?php if ($question['WorkProgram']['type_question_id'] == '6183cb97-66a0-4226-abe5-391085ff8141'): ?>
                                            <td colspan="2"><?php echo $question['WorkProgram']['question']; ?></td>
                                            <td colspan="3">
                                                <?php
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id'], 'readonly' => true)); 
                                                    //print_r($question['AnswerWorkProgram']['id']);
                                                    //METAS DUPLICADAS - BORRAR 2DO DATO DUPLICADO
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $question['AnswerWorkProgram']['answer'], 'readonly' => true)); 
                                                    
                                                    $count++;
                                                ?>
                                        </td>
                                        <?php endif;?>
                                    </tr>    
                                <?php endforeach; ?>
                            </tfoot>
						</table>
					</div><!-- .form-group -->
                    <div class="box-tools pull-left">
                        <?php 
                            $home = $this->Session->read('Auth.User.Person.home');
                        
                            echo $this->Html->link(__('Volver'), array('controller' => 'people', 'action' => $home), array('class' => 'btn btn-success', 'escape' => false));
                        ?>
                    </div>
                    <div class="box-tools pull-right">
                        <?php 
                            echo $this->Form->submit('Salir y Guardar', array('class' => 'btn btn-large btn-success', 'name' => 'exit'));
                        ?>
                    </div>
				</fieldset>

			<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->
    
<script>
    
    var num1 = 0;
    var num2 = 0;
    var max = <?php echo $max; ?>;
   
    $('select.select1').on('change', function () {
        var id = parseInt($(this).attr("id")) + 1;
        var val = parseInt($(this).val());
        var btn = id - 1;
        
        if (val) {    
            $("#AnswerWorkProgram"+id+"Answer").removeAttr("disabled"); 
            $("#AnswerWorkProgram"+id+"Answer").attr('required', true); 
            $("#btn_"+btn).removeAttr("disabled");
            
        }else {       
            $("#AnswerWorkProgram"+id+"Answer").val(0);
            $("#AnswerWorkProgram"+id+"Answer").prop('disabled', 'disabled');
            $("#AnswerWorkProgram"+id+"Answer").attr('required', false);
            $("#btn_"+btn).attr('disabled', 'disabled');
        }
        
        num1 = 0;
        
        $("select.select1").each(function() {
            val_select = $(this).val();
            if (val_select === '1') {
                num1 = num1 + 1;
            }
            $("#AnswerWorkProgram16Answer").val(num1);
        });
        
        num2 = 0;
        
        $("select.select2").each(function() {
            val_select = $(this).val();
            if (val_select === '1') {
                num2 = num2 + 1;
            }
            $("#AnswerWorkProgram17Answer").val(num2);
        });
    });
    
    $('select.select2').on('change', function () {
        num2 = 0;
        var id = $(this).attr("id");
        
        $("select.select2").each(function() {
            val_select = $(this).val();
            if (val_select === '1') {
                num2 = num2 + 1;
            }
            
            if(num2 > parseInt(max)){ 
                $("#"+id).val('');
                num2 = num2 - 1;
                
                $('.modal-title').text('<?php echo __('Alerta'); ?>');
                $('.modal-body').html("<?php echo __('Se ha excedido el límite de variables permitidas.'); ?>");
                $("#myModalFrame").modal();
            }
            
            $("#AnswerWorkProgram17Answer").val(num2); 
        });
    });
    

</script>      