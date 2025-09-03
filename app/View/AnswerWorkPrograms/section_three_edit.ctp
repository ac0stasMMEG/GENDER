<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3>
            </div>
            <div class="box-body table-responsive">
                <?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>
                <fieldset>
                    <div style="text-align:center">
                        <h4><?php echo $workPrograms[0]['Section']['name']; ?></h4>
                    </div>
                    <!-- .form-group -->
                    <?php $count = 0; ?>
                    <?php foreach($workPrograms as $question_count => $question): ?>
                        <?php if($question_count == 0): ?>
                            <div class="form-group"><b><?php echo $question['WorkProgram']['question']; ?></b></div>
                            <div class="form-group">
                                <?php
                                    echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                    echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                    echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                    echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                    echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));
                                
                                    echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'options' => $measures, 'default' => $measuresSelect, 'empty' => 'Seleccione una medida...')); //debug($measuresSelect);
                            
                                    $count++;
                                ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <br>
                    <fieldset>
                        <?php foreach($workPrograms as $question_count => $question): ?>
                            <?php if($question_count == 1): ?>
                                <div class="form-group"><b><?php echo $question['WorkProgram']['question']; ?></b></div>
                                <div class="form-group col-lg-5">
                                    <?php 
                                        echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                        echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                        echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                        echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                        echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));

                                         echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'options' => $options, 'empty' => 'Seleccione un tipo de medida...', 'required' => true, 'default' => $measureTypeSelect)); 

                                        $count++;
                                    ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>	
                    </fieldset> 
                    <?php foreach($workPrograms as $question_count => $question): ?>
                        <?php if($question_count == 2): ?>
                            <div class="form-group">
                                <b><?php echo $question['WorkProgram']['question']; ?></b>
                            </div>
                            <?php
                                echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['AnswerWorkProgram']['id']));
                                echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
                                echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
                                echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
                                echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $section, 'label' => false));
                    
                                $readonly = ($indicatorPMG === 'true') ? true : false;
                                echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'cols' => 2, 'value' => $question['AnswerWorkProgram']['answer'], 'readonly' => $readonly)); 
                            ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </fieldset><br>
                <div class="box-tools pull-right">
                    <?php echo $this->Form->submit(__('Guardar y Seguir'), array('class' => 'btn btn-large btn-success')); ?>
                </div>
                <?php echo $this->Form->end(); ?>
            </div>
            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
</div>    
<!-- /#page-container .row-fluid -->

