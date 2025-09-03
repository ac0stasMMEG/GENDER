<div class="row">
    <div class="col-md-6 col-md-offset-3">
		<div class="box box-success">
			<div class="box-header">
			<h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3>    
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>

				<fieldset>
                    <div style="text-align:center"><h4><?php echo $workPrograms[0]['Section']['name']; ?></h4></div>
					<div class="form-group">
                        <table class="table table-bordered table-striped">
                            <thead>
						        <tr>
                                    <th><?php echo __('N°'); ?></th>
                                    <th><?php echo __('Medidas'); ?></th>
                                    <th><?php echo __('Compromete'); ?></th>
                                    <th><?php echo __('En Indicador Género PMG'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = $i = $j = 0; ?>
                                <?php foreach($workPrograms as $num => $question): ?>
                                    
                                    <?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): ?>
                                        <tr>
                                            <td><?php echo ++$j; ?></td>
                                            <td><?php echo $question['WorkProgram']['question']; ?></td>
                                            <td>
                                                <?php 
                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'type' => 'text', 'value' => ++$i));
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select1', 'label' => false, 'options' => $openings, 'required' => true, 'empty' => '', 'id' => $count)); 
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $count++;
                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[($num + 1)]['WorkProgram']['id']));
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select2', 'label' => false, 'options' => $openings, 'required' => true, 'empty' => '', 'disabled' => true)); 
                                                ?>
                                            </td>
                                        </tr>       
                                        <?php $count++; ?>
                                    <?php endif;?>
                                <?php endforeach; ?>
                            </tbody>    
                            <tfoot>
                                <?php foreach($workPrograms as $question): ?>
                                    <tr>
                                        <?php if ( $question['WorkProgram']['type_question_id'] == '6183cb97-66a0-4226-abe5-391085ff8141'): ?>
                                            <td colspan="2"><?php echo $question['WorkProgram']['question']; ?></td>
                                            <td colspan="2">
                                                <?php 
                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'readonly' => true, 'value' => 0)); 
                                                    
                                                    $count++;
                                                ?>
                                        </td>
                                        <?php endif;?>
                                    </tr>    
                                <?php endforeach; ?>
                            </tfoot>
						</table>
					</div><!-- .form-group -->
                    <div class="box-tools pull-right">
                        <?php echo $this->Form->submit(__('Siguiente'), array('class' => 'btn btn-large btn-success')); ?>
                    </div>
				</fieldset>

			<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->
<script>
    
    var num1 = 0;
    var num2 = 0;
    var value = null;
    var max = <?php echo $max; ?>;
    
    $('select.select1').on('change', function () {
        var id = parseInt($(this).attr("id")) + 1;
        var val = parseInt($(this).val());
        
        if (val) {
            $("#AnswerWorkProgram"+id+"Answer").removeAttr("disabled"); 
            $("#AnswerWorkProgram"+id+"Answer").attr('required', true); 
            
        }else {            
            $("#AnswerWorkProgram"+id+"Answer").val(0);
            $("#AnswerWorkProgram"+id+"Answer").removeAttr("disabled"); 
            $("#AnswerWorkProgram"+id+"Answer").attr('required', false);
        }
        
        num1 = 0;
        
        $("select.select1").each(function() {
            val_select = $(this).val();
            id_select = $(this).attr("id");
            //$("#AnswerWorkProgram"+id_select+"Section").val(value);
            if (val_select === '1') {
                num1 = num1 + 1;
                //$("#AnswerWorkProgram"+id_select+"Section").val(num1);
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