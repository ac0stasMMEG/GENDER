
<div class="row">
    <div class="col-md-6 col-md-offset-3">
		<div class="box box-success">
			<div class="box-header">
			<h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3>    
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>

				<fieldset>
                    <div style="text-align:center"><h4><?php //echo $workPrograms[0]['Section']['name']; ?></h4></div>
                    <?php //debug($workPrograms); ?>
					<div class="form-group">
						
					</div><!-- .form-group -->
					<div class="form-group">
						
					</div><!-- .form-group -->
					<div class="form-group">
                        <?php foreach($workPrograms as $count => $question): ?>
                            <?php 
                        
                                if(@$question['AnswerWorkProgram']['id']){
                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id'])); 
                                }
                        
                                echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                            ?>
                            <?php 
                                $value = NULL;
                                $readonly = false;
                        
                                if($question['WorkProgram']['id'] == '6183cd7c-eaf4-443a-a4c7-391085ff8141'):
                                    $value = $dataMinistry['Ministry']['name'];
                                    $readonly = true;
                                elseif($question['WorkProgram']['id'] == '6183cdb8-a328-47b2-99f9-391085ff8141'):
                                    $value = $dataMinistry['Parent']['name'];
                                    $readonly = true;
                                elseif($question['WorkProgram']['id'] == '6183cdff-c390-402b-bf7b-391085ff8141'):
                                    $value = $dataPersonBoss['Person']['name'].' '.$dataPersonBoss['Person']['lastname'];
                                    $readonly = true;
                                elseif($question['WorkProgram']['id'] == '6183ceb3-db5c-4a04-9107-391085ff8141'):
                                    $value = $dataPersonAttendant['Person']['name'].' '.$dataPersonAttendant['Person']['lastname'].' - '.$dataPersonAttendant['Charge']['name'];
                                    $readonly = true;
                                endif; //debug($dataPersonBoss);
                            ?>
                            <b><?php echo $question['WorkProgram']['question']; ?></b><br>
                            <?php echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'required' => true, 'value' => $value, 'readonly' => $readonly, 'type' => 'text')); ?><br>
                        <?php endforeach; ?>
						
					</div><!-- .form-group -->
                    <div class="box-tools pull-right">
                        <?php echo $this->Form->submit(__('Siguiente'), array('class' => 'btn btn-large btn-success')); ?>
                    </div>
				</fieldset>

			<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->