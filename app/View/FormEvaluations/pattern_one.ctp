
<div class="row">
    <div class="col-md-10 col-md-offset-1">
		<div class="box box-primary">
			<div class="box-header">
			<h3 class="box-title"><?php echo $ministryName; ?></h3>
			</div>
			<div class="box-body table-responsive">
                <?php echo $this->Form->create('FormEvaluation', array('role' => 'form')); ?>

                    <fieldset>
                        <div style="text-align:center">
                            <h4><?php echo __('Pauta1: Criterios y preguntas para evaluar las medidas comprometidas.'); ?></h4>
                            <h3><?php echo $measure['WorkProgram']['question']; ?></h3>
                        </div>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo __('Cristerios de Evaluación'); ?></th>
                                    <th><?php echo __('Pregunta'); ?></th>
                                    <th><?php echo __('Respuesta'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($evaluations as $count => $evaluation): ?>
                                    <tr>
                                        <th>
                                            <?php echo $evaluation['Evaluation']['name']; ?>
                                            <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $evaluation['Evaluation']['info']; ?>" data-widget="chat-pane-toggle">
                                                <i class="fa fa-info-circle"></i>
                                            </button>
                                        </th> 
                                        <?php 
                                            $colspan = ($evaluation['Evaluation']['name'] === 'Tabla Opinión Técnica de medidas No implementadas') ? 2 : 1;
                                        ?>
                                        <td style='width: 60%' colspan="<?php echo $colspan; ?>">
                                            <?php
                                                if($colspan == 1): 
                                                    echo $evaluation['Evaluation']['question']; 
                                                else:
                                                    $default = 'sin información';
                                                
                                                    if(@$evaluation['FormEvaluation']['name']):
                                                
                                                        $default = $evaluation['FormEvaluation']['name'];
                                                
                                                        echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'value' => $evaluation['FormEvaluation']['id']));
                                                
                                                    else:
                                                        echo $this->Form->hidden($count.'.answer_work_program_id', array('class' => 'form-control', 'value' => $measure['AnswerWorkProgram']['id']));
                                                        
                                                        echo $this->Form->hidden($count.'.evaluation_id', array('class' => 'form-control', 'value' => $evaluation['Evaluation']['id']));
                                                    endif;    
                                                
                                                    echo $this->Form->input($count.'.name', array('class' => 'form-control observation', 'type' => 'text', 'label' => false, 'empty'=> '...', 'required' => false, 'rows' => 2, 'readonly' => true, 'value' => $default));
                                                endif;        
                                            ?>
                                        </td>
                                        <?php if($colspan == 1): ?>
                                            <td>
                                                <?php 
                                                
                                                    $default = '';
                                                
                                                    if(@$evaluation['FormEvaluation']['name']):
                                                
                                                        $default = $evaluation['FormEvaluation']['name'];
                                                
                                                        echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'value' => $evaluation['FormEvaluation']['id']));
                                                
                                                    else:
                                                        
                                                        echo $this->Form->hidden($count.'.evaluation_id', array('class' => 'form-control', 'value' => $evaluation['Evaluation']['id']));

                                                        echo $this->Form->hidden($count.'.answer_work_program_id', array('class' => 'form-control', 'value' => $measure['AnswerWorkProgram']['id']));
                                                        
                                                        echo $this->Form->hidden($count.'.evaluation_id', array('class' => 'form-control', 'value' => $evaluation['Evaluation']['id']));
                                                
                                                    endif;
                                                
                                                    echo $this->Form->input($count.'.name', array('class' => 'form-control select', 'options' => $options, 'label' => false, 'empty'=> '...', 'required' => true, 'default' => $default)); 
                                                ?> 
                                            </td>    
                                        <?php endif; ?>       
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>    
                        </table> 
                        <div class="box-tools pull-left">
                            <?php echo $this->Html->link(__('Volver'), array('action' => 'list_pattern', $ministryId), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                        </div>     
                        <div class="box-tools pull-right">
                           <?php echo $this->Form->submit('Guardar', array('class' => 'btn btn-large btn-primary')); ?>
                        </div>
                    </fieldset>
                <?php echo $this->Form->end(); ?>

		  </div><!-- /.form -->
			
	   </div><!-- /#page-content .col-sm-9 -->

    </div><!-- /#page-container .row-fluid -->
</div>
<script>
    function negation() {   
        var count = false;
        $(".select").each(function() {
            if($(this).val() === 'No'){
                count = true;
            }
        });

        if(count == true){
            $('.observation').prop('readonly', false);
            $('.observation').prop('required', true);
        }else{
            $('.observation').prop('readonly', true);
            $('.observation').prop('required', false);
            $('.observation').val('sin información');
        }
    };  

    $( document ).ready(function() { negation(); });

    $('.select').change(function() { negation(); });

</script>    