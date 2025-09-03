
<div class="row">
    <div class="col-md-8 col-md-offset-2">
		<div class="box box-warning">
			<div class="box-header">
			    <div class="pull-right">
                    <?php echo !empty($sendSectorialist) ? $this->Html->link(__('Retroalimentación Informe de avance Medidas de Género (PDF)'), array('controller' => 'form_feedbacks', 'action' => 'pdf/'.$ministryId), array('class' => 'btn btn-warning', 'escape' => false, 'data-toggle' => 'tooltip', 'target' => '_blank')) : null;?>
                </div>   
			</div>
			<div class="box-body table-responsive">
				<fieldset>
                    <div style="text-align:center"><h4><?php echo $workPrograms[0]['Section']['name']; ?></h4></div>
					<div class="form-group">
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
                                <?php 
                                    $count = 0;
                                    $i = 0;
                                    
                                    foreach($workPrograms as $num => $question):
                                        if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): 
                                ?>
                                        <tr>
                                            <td><?php echo ++$i; ?></td>
                                            <td><?php echo $question['WorkProgram']['question']; ?></td>
                                            <td>
                                                <?php 
                                                
                                                    $value = $question['AnswerWorkProgram']['answer'];
                                                    $section = $question['AnswerWorkProgram']['section'];                 
                                                    
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select1', 'label' => false, 'options' => $openings, 'disabled' => 'disabled', 'default' => $value)); 
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $btn = $count;
                                                    $count++;
                                                
                                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control select2', 'label' => false, 'options' => $openings, 'required' => true, 'default' => $workPrograms[($num + 1)]['AnswerWorkProgram']['answer'], 'disabled' => 'disabled')); 
                                                ?>
                                            </td>
                                            <td>
                                                <div>
                                                    <?php 
                                                        if($groupId <> 4):
                                                            if($value):
                                                                echo $this->Html->link(__('Ver'), array('action' => 'items', $section, $ministryId), array('class' => 'btn btn-warning', 'escape' => false));
                                                            endif;
                                                        else:
                                                            if($value):
                                                                echo $this->Html->link(__('Listar'), array('action' => 'items', $section, $ministryId), array('class' => 'btn btn-warning', 'escape' => false));
                                                            endif;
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
					</div><!-- .form-group -->
				</fieldset>
                <div class="box-tools pull-left">
                    <?php 
                        $home = $this->Session->read('Auth.User.Person.home');

                        echo $this->Html->link(__('Volver'), array('controller' => 'people', 'action' => $home), array('class' => 'btn btn-warning', 'escape' => false));
                    ?>
                </div>

			<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid --> 