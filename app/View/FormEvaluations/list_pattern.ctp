<div class="row">
    <div class="col-md-8 col-md-offset-2">
		<div class="box box-gray">
			<div class="box-header">
			<h3 class="box-title"><?php echo $ministryName; ?></h3>    
			</div>
			<div class="box-body table-responsive">

				<fieldset>
                    <div style="text-align:center"><h4><?php echo @$workPrograms[0]['Section']['name']; ?></h4></div>
					<div class="form-group">
                        <?php if(!empty($workPrograms)): ?>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center"><?php echo __('Nro'); ?></th>
                                        <th class="text-center"><?php echo __('Medidas'); ?></th>
                                        <th class="text-center"><?php echo __('Compromete'); ?></th>
                                        <th class="text-center"><?php echo __('En Indicador Género PMG'); ?></th>
                                        <th class="text-center"><?php echo __('Acciones'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $count = $i = 0; ?>
                                    <?php foreach($workPrograms as $num => $question): ?>
                                        <?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): ?>
                                            <tr>
                                                <td><?php echo ++$i; ?></td>
                                                <td><?php echo $question['WorkProgram']['question']; ?></td>
                                                <td>
                                                    <?php 

                                                        $value = $question['AnswerWorkProgram']['answer'];
                                                        $value2 = $workPrograms[($num + 1)]['AnswerWorkProgram']['answer'];
                                                        $section = $question['AnswerWorkProgram']['section'];                 

                                                        echo $this->Form->input($count.'.answer', array('class' => 'form-control select1', 'label' => false, 'options' => $openings, 'disabled' => 'disabled', 'default' => $value)); 
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        $btn = $count;
                                                        $count++;

                                                        echo $this->Form->input($count.'.answer', array('class' => 'form-control select2', 'label' => false, 'options' => $openings, 'required' => true, 'default' => $value2, 'disabled' => 'disabled')); 
                                                    ?>
                                                </td>
                                                <td style="width:30%" class="text-center">
                                                    <div class="btn-group">
                                                        <?php 
                                                            if(($value) AND ($value2)):

                                                                echo $this->Html->link(__('Pauta N°1'), array('action' => 'pattern_one', abs($section), $ministryId), array('class' => 'btn btn-primary', 'escape' => false)); 

                                                                echo $this->Html->link(__('Pauta N°2'), array('action' => 'pattern_two', abs($section),$ministryId), array('class' => 'btn btn-primary', 'escape' => false)); 

                                                                echo $this->Html->link(__('Pauta N°3'), array('action' => 'pattern_three', abs($section), $ministryId), array('class' => 'btn btn-primary', 'escape' => false)); 
                                                            
                                                            endif;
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
                                                        echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $question['AnswerWorkProgram']['answer'], 'readonly' => true)); 

                                                        $count++;
                                                    ?>
                                            </td>
                                            <?php endif;?>
                                        </tr>    
                                    <?php endforeach; ?>
                                </tfoot>
                            </table>
                        <?php else: ?>
                        <table class="table table-bordered table-striped">
                            <tr>
                                <td class="text-center"><?php echo __('Sin Informacion'); ?></td>
                            </tr>
                        </table>
                        <?php endif; ?>
					</div><!-- .form-group -->
				</fieldset>

			<?php echo $this->Form->end(); ?>
                <div class="box-tools pull-left">
                        <?php echo $this->Html->link(__('Volver'), array('action' => 'index_evaluations'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                    </div>  
		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid --> 
<script>
    $("#FormEvaluationMinistryId").change(function() {
         this.form.submit();
    })    
</script>     