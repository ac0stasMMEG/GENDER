<div class="row">
    <div class="col-md-12">
		<div class="box box-warning">
			<div class="box-header text-center">
                 <h3 class="box-title"><?php echo $ministry['Ministry']['name']; ?></h3><br><br>
			     <h3 class="box-title"><?php echo __('Red de Expertas de Género - Retroalimentación Informe de avance Medidas de Género'); ?></h3><br><br>
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('FormFeedback', array('role' => 'form')); ?>
            <?php if(!empty($measures)): ?>    
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><?php echo __('N°'); ?></th>
                            <th style="width:10%"><?php echo __('Medida'); ?></th>
                            <?php foreach($feedbacks as $id => $feedback): ?>
                                <th><?php echo $feedback['Feedback']['name']; ?></th>
                            <?php endforeach; ?>
                            <th><?php echo __('Acciones'); ?></th>
                        </tr>    
                        <?php $j= 0; ?>
                        <?php foreach($measures as $num => $measure): ?>
                                <tr>
                                    <td><?php echo ++$num; ?></td>
                                    <td><?php echo $measure['WorkProgram']['question']; ?></td>
                                    <?php foreach($feedbacks as $i => $feedback): ?>
                                        <td>
                                            <?php
                                            
                                                $wpId = $measure['WorkProgram']['id'];
                                                $fbId = $feedback['Feedback']['id'];
                                            
                                                $options = ($i == 8) ? $criterions[$num] : $openings;
                                                $multiple = ($i == 8) ? true : false;
                                                $empty = ($i == 8) ? false : '...';
                                                $after = ($i == 8) ? '(*) Para seleccionar más de una opción, presione la tecla CTRL.' : null;
                                                $style = ($i == 8) ? 'height:150px !important' : 'auto';
                                            
                                                ($i == 4) ? $options['No Aplica'] = 'No Aplica' : null;
                                                
                                                $id = @$values[$wpId][$fbId]['FormFeedback']['id'];
                                                $value = ($i == 8) ? explode('/', @$values[$wpId][$fbId]['FormFeedback']['name']) : @$values[$wpId][$fbId]['FormFeedback']['name'];
                                                $observation = @$values[$wpId][$fbId]['FormFeedback']['observation'];
                                                
                                                if($id):
                                                    echo $this->Form->hidden($j.'.id', array('class' => 'form-control', 'value' => $id));    
                                                else:
                                                    echo $this->Form->hidden($j.'.feedback_id', array('class' => 'form-control', 'value' => $feedback['Feedback']['id'])); 

                                                    echo $this->Form->hidden($j.'.answer_work_program_id', array('class' => 'form-control', 'value' => $measure['AnswerWorkProgram']['id'])); 
                                                endif;
                                            
                                                if(($i == 6) OR ($i == 7)):
                                                    echo $this->Form->input($j.'.name', array('class' => 'form-control', 'label' => false, 'required' => false, 'cols' => 1, 'value' => $value));
                                                else: 
                                                
                                                    $value =  ($i == 0) ? $tools[$wpId][1] : (($i == 1) ? $tools[$wpId][2] : $value);
                                                    
                                                    echo $this->Form->input($j.'.name', array('class' => 'form-control', 'label' => false, 'options' => $options, 'multiple' => $multiple, 'required' => false, 'empty' => $empty, 'default' => $value, 'after' => $after, 'style' => $style)); 
                                                endif;
                                            ?>
                                        </td>
                                        <?php $j++; ?>
                                    <?php endforeach;?> 
                                    <td>
                                        <?php $modalId = 'myModalFrame_'.$num?>
                                        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="<?php echo '#'.$modalId; ?>"><?php echo __('Informe Avance'); ?></button>
                                        <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" id="<?php echo $modalId; ?>">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" id="exampleModalLabel"><?php echo __('Retroalimentación Informe de avance Medidas de Género').$num; ?></h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php foreach($actions[$num] as $action):?>
                                                            <?php
                                                                $section = $action['AnswerWorkProgram']['section'];
                                                                $personId = $action['AnswerWorkProgram']['person_id'];
                                                                $peridoId = $action['AnswerWorkProgram']['period_id'];
                                                                $type = $action['AnswerWorkProgram']['answer'];
                                                                $view = 1;

                                                                $number = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'number'));  

                                                                $name = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'name'));
                                                            ?>
                                                            <div class="box box-default collapsed-box">
                                                                <div class="box-header with-border">
                                                                    <?php echo '<b>'.$number.'.-</b> '.$name; ?>

                                                                    <div class="box-tools pull-right">
                                                                        <button type="button" class="btn btn-box-tool" data-widget="collapse" id="<?php echo $action['AnswerWorkProgram']['id']; ?>"><i class="fa fa-plus"></i>
                                                                        </button>
                                                                    </div>
                                                                    <!-- /.box-tools -->
                                                                </div>
                                                                <!-- /.box-header -->
                                                                <div class="box-body" style="display: none;" id="<?php echo 'body_'.$action['AnswerWorkProgram']['id']; ?>">
                                                                    
                                                                </div>
                                                                <!-- /.box-body -->
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-warning" data-dismiss="modal"><?php echo __('Cerrar'); ?></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>           
                                </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td class="text-center" colspan="11"><b><?php echo 'Apreciación general Sectorialista: informe de las medidas, notas metodológicas, medios de verificación si corresponde y recomendaciones.'; ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="11">
                                <?php 
                                    echo $this->Form->input(--$j.'.observation', array('class' => 'form-control', 'label' => false, 'required' => false, 'value' => $observation)); 
                                ?>
                            </td>
                        </tr>
                    </table>
                    <div class="box-tools pull-left">
                        <?php echo $this->Html->link(__('Volver'), array('controller' => 'form_feedbacks', 'action' => 'index_feedback'), array('class' => 'btn btn-warning', 'escape' => false)); ?>
                    </div>     
                    <div class="box-tools pull-right">
					   <?php echo $this->Form->submit('Guardar', array('class' => 'btn btn-large btn-warning')); ?>
                    </div>    
                    <?php echo $this->Form->end(); ?>
                <?php else: ?>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <td class="text-center"><?php echo __('Sin Informacion'); ?></td>
                        </tr>
                <?php endif; ?>
		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->
<script>
    $("#FormFeedbackMinistryAddFormMinistryId").change(function() {
         this.form.submit();
    })    

    $(".btn-box-tool").on("click", function() {
        id = $(this).attr('id');

        $("#body_"+id).load("<?php echo $this->Html->url(array('controller' => 'form_progresses', 'action' => 'items_progress_view'), true) ?>", {
            id: $(this).attr('id'),
        });
    });
</script>    