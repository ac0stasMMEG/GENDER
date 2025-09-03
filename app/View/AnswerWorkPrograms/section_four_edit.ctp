<?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>
<?php
    $count = 0;
    if($typeMeasure['AnswerWorkProgram']['answer'] == 'action'): 
?>
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header">
                <h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3>    
                </div>
                <div class="box-body table-responsive">
                    <fieldset>
                        <div style="text-align:center"><h4><?php echo $workProgramsOne[0]['Section']['name']; ?></h4></div>
                        <div class="form-group">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <?php foreach($workProgramsOne as $count => $question): ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce5e-6e54-4d3e-8acc-2e5c3438719f'): ?>
                                            <tr>
                                                <td style="width: 20%;">
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                                <td colspan="2">
                                                    <?php 
                                                            echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                            echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                            echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                            echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                            echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                                            $readonly = (!empty($disabled[$question['WorkProgram']['id']])) ? true : false;

                                                            echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'required' => true, 'value' => ($readonly) ? '-' : $question['AnswerWorkProgram']['answer'], 'readonly' => $readonly)); 
                                                        ?> 
                                                </td>
                                            </tr>    
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                    <tr>
                                        <?php foreach($workProgramsOne as $count => $question): ?>
                                            <?php if($question['TypeQuestion']['id'] == '63ebce64-359c-4267-bc27-2e5c3438719f'): ?>
                                                <td>
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif ?> 
                                        <?php endforeach; ?>
                                    </tr> 
                                    <tr>
                                        <?php foreach($workProgramsOne as $count => $question): ?>
                                            <?php if($question['TypeQuestion']['id'] == '63ebce64-359c-4267-bc27-2e5c3438719f'): ?>
                                                <td>
                                                    <?php 
                                                        echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id'])); 
                                                        echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                        echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                        echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                        echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));
                                                    
                                                        $valueInput = $question['AnswerWorkProgram']['answer'];
                                                        $readonly = false;

                                                        if($question['WorkProgram']['id'] == '6183ded3-15ac-413d-82b7-391085ff8141'):
                                                            $valueInput = $this->requestAction(array('action' => 'find_field'), array($section, $personId, $periodId, 'clone_name'));
                                                            $readonly = true;
                                                        endif;

                                                        echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3,'value' => $valueInput, 'required' => true, 'readonly' => $readonly)); 
                                                    ?>
                                                </td>    
                                            <?php endif ?> 
                                        <?php endforeach; ?>
                                    </tr> 
                                    <?php foreach($workProgramsOne as $count => $question): ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce6a-34d4-433a-8fc5-2e5c3438719f'): ?>
                                            <tr>
                                                <td colspan="3">
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php 
                                                        echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                        echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                        echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                        echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                        echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                                        $readonly = (!empty($disabled[$question['WorkProgram']['id']])) ? true : false;

                                                        echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'cols' => 2, 'value' => ($readonly) ? '-' : $question['AnswerWorkProgram']['answer'], 'required' => true, 'readonly' => $readonly)); 
                                                    ?>
                                                </td>
                                            </tr>    
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                </tbody>    
                            </table>
                        </div><!-- .form-group -->

                        <?php //echo $this->Form->submit('Submit', array('class' => 'btn btn-large btn-primary')); ?>

                    </fieldset>
                </div>
            </div>
        </div>  
    </div><br>
<?php else: // Indicador ?>
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-body table-responsive">                
                    <fieldset>
                        <div style="text-align:center"><h4><?php echo $workProgramsTwo[0]['Section']['name']; ?></h4></div>
                        <div class="form-group">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <?php 
                                        $count2 = ++$count;
                                        foreach($workProgramsTwo as $count => $question): 
                                    ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce5e-6e54-4d3e-8acc-2e5c3438719f'): ?>
                                            <tr>
                                                <td colspan="2">
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                                <td colspan="4">
                                                    <?php 
                                                        echo $this->Form->hidden($count2.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                        echo $this->Form->hidden($count2.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                        echo $this->Form->hidden($count2.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                        echo $this->Form->hidden($count2.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                        echo $this->Form->hidden($count2.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                                        $readonly = (!empty($disabled[$question['WorkProgram']['id']])) ? true : false;

                                                        echo $this->Form->input($count2.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3,'value' => ($readonly) ? '-' : $question['AnswerWorkProgram']['answer'], 'required' => true, 'readonly' => $readonly)); 

                                                        $count2++;
                                                    ?>
                                                </td>
                                            </tr>    
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                    <tr>
                                        <?php foreach($workProgramsTwo as $count => $question): ?>
                                            <?php if($question['TypeQuestion']['id'] == '63ebce64-359c-4267-bc27-2e5c3438719f'): ?>
                                                <td>
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif ?> 
                                        <?php endforeach; ?>
                                    </tr>
                                    <tr>
                                        <?php foreach($workProgramsTwo as $count => $question): ?>
                                            <?php if($question['TypeQuestion']['id'] == '63ebce64-359c-4267-bc27-2e5c3438719f'): ?>
                                                <?php if($question['WorkProgram']['id'] == '6183e006-c8b0-4fd7-b98c-391085ff8141'): ?>
                                                    <td>
                                                        <?php 
                                                            echo $this->Form->hidden($count2.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                            echo $this->Form->hidden($count2.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                            echo $this->Form->hidden($count2.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                            echo $this->Form->hidden($count2.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                            echo $this->Form->hidden($count2.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                                            echo $this->Form->hidden($count2.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'id' => $question['WorkProgram']['id'], 'value' => $question['AnswerWorkProgram']['answer'], 'required' => true));

                                                            $count2++;
                                                        ?>
                                                        <?php 

                                                            $separate = array_filter(explode("/", $question['AnswerWorkProgram']['answer']));

                                                            echo $this->Form->input('Data.merge', array('class' => 'form-control', 'label' => false, 'placeholder' => $period - 1, 'type' => 'text', 'value' => @$separate[0], 'required' => true));

                                                            echo $this->Form->input('Data.merge', array('class' => 'form-control', 'label' => false, 'placeholder' => $period - 2, 'type' => 'text', 'value' => @$separate[1], 'required' => true));

                                                            echo $this->Form->input('Data.merge', array('class' => 'form-control', 'label' => false, 'placeholder' => $period - 3, 'type' => 'text', 'value' => @$separate[2], 'required' => true));
                                                        ?>
                                                    </td>
                                                <?php else: ?>
                                                    <td>
                                                        <?php 
                                                            echo $this->Form->hidden($count2.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                            echo $this->Form->hidden($count2.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                            echo $this->Form->hidden($count2.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                            echo $this->Form->hidden($count2.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                            echo $this->Form->hidden($count2.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));
                                                        
                                                            $valueInput = $question['AnswerWorkProgram']['answer'];
                                                            $readonly = false;
                                                            
                                                            if($question['WorkProgram']['id'] == '6183dfed-ccfc-48b4-a0fd-391085ff8141'):
                                                                $valueInput = $this->requestAction(array('action' => 'find_field'), array($section, $personId, $periodId, 'clone_name'));
                                                                $readonly = true;
                                                            endif;
                                                        
                                                            echo $this->Form->input($count2.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'rows' => 3, 'value' => $valueInput, 'required' => true, 'readonly' => $readonly));

                                                            $count2++;
                                                        ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endif ?> 
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php foreach($workProgramsTwo as $count => $question): ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce6a-34d4-433a-8fc5-2e5c3438719f'): ?>
                                            <tr>
                                                <td colspan="6">
                                                    <b>
                                                        <?php echo $question['WorkProgram']['question']; ?>
                                                    </b>
                                                    <?php if($question['WorkProgram']['info']): ?>
                                                        <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo $question['WorkProgram']['info']; ?>" data-widget="chat-pane-toggle">
                                                            <i class="fa fa-info-circle"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php 
                                                        echo $this->Form->hidden($count2.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                                        echo $this->Form->hidden($count2.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                                        echo $this->Form->hidden($count2.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                                        echo $this->Form->hidden($count2.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                                        echo $this->Form->hidden($count2.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                                        $readonly = (!empty($disabled[$question['WorkProgram']['id']])) ? true : false;

                                                        echo $this->Form->input($count2.'.answer', array('class' => 'form-control', 'label' => false, 'cols' => 2, 'value' => ($readonly) ? '-' : $question['AnswerWorkProgram']['answer'], 'required' => true, 'readonly' => $readonly)); 
                                                    
                                                        $count2++;
                                                    ?>
                                                </td>
                                            </tr>    
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                </tbody>    
                            </table>

                        </div><!-- .form-group -->
                    </fieldset>
                </div><!-- /.form -->
           </div><!-- /#page-content .col-sm-9 -->
        </div><!-- /#page-container .row-fluid -->
    </div>
<?php endif; ?>
<br>
<div class="row">
    <div class="col-md-12">
		<div class="box box-success">
            <div class="box-body table-responsive">
                <div class="box-tools pull-left">
                    <?php echo $this->Form->submit('Finalizar', array('class' => 'btn btn-large btn-success', 'name' => 'end')); ?>
                </div>
                <div class="box-tools pull-right">
                    <?php echo $this->Form->submit('Guardar y Editar Nueva Medida', array('class' => 'btn btn-large btn-success', 'name' => 'more')); ?>
                </div>
            </div>    
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $(".btn").hover(function(e) {
            var str = "";
            $("input[id^=DataMerge]").each(function(index) {
                str = str + $(this).val()+'/';
            });
            
            $('#6183e006-c8b0-4fd7-b98c-391085ff8141').val(str);
        });    
    });
</script>