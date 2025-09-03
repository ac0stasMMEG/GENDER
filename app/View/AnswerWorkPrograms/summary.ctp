<?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>
<div class="row">
    <div class="col-md-12">
		<div class="box box-success">
			<div class="box-header">
                <h3 class="box-title"><?php echo __('Relación de Medidas con Ejes Estrategia Transversalización'); ?></h3><br>    
			</div>
			<div class="box-body table-responsive">

				<fieldset>
					<div class="form-group">
                        <table class="table table-bordered table-striped">
                            <thead>
						        <tr>
                                    <th class="text-center"><?php echo __('Nro'); ?></th>
                                    <th class="text-center"><?php echo __('Medida'); ?></th>
                                    <th><?php echo $workPrograms[0]['WorkProgram']['question']; ?></th>
                                    <th><?php echo $workPrograms[1]['WorkProgram']['question']; ?></th>
                                    <th><?php echo $workPrograms[2]['WorkProgram']['question']; ?></th>
                                    <th><?php echo $workPrograms[3]['WorkProgram']['question']; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = $i = 0; ?>
                                <?php foreach($workPrograms as $num => $question): ?>
                                    <?php if($question['WorkProgram']['info']): ?>
                                        <tr>
                                            <td><?php echo ++$i; ?></td>
                                            <td><?php echo $workPrograms[$num]['WorkProgram']['info']; ?></td>
                                            <td>
                                                <?php
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => @$workPrograms[$num]['AnswerWorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));

                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[$num]['WorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $i, 'label' => false));

                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'value' => @$workPrograms[$num]['AnswerWorkProgram']['answer'])); 

                                                    $count++;
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => @$workPrograms[$num + 1]['AnswerWorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));

                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[$num + 1]['WorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $i, 'label' => false));

                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'value' => @$workPrograms[$num + 1]['AnswerWorkProgram']['answer']));

                                                    $count++;
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => @$workPrograms[$num + 2]['AnswerWorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));

                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[$num + 2]['WorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $i, 'label' => false));

                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'value' => @$workPrograms[$num + 2]['AnswerWorkProgram']['answer']));
                                                    
                                                    $count++;
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => @$workPrograms[$num + 3]['AnswerWorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));

                                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[$num + 3]['WorkProgram']['id']));

                                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $i, 'label' => false));

                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'value' => @$workPrograms[$num + 3]['AnswerWorkProgram']['answer']));

                                                    $count++;
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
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
                            echo $this->Form->submit('Guardar', array('class' => 'btn btn-large btn-success'));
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