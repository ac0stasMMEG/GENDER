<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="box box-warning">
            <div class="box-header text-center">
                <h3 class="box-title">
                    <?php 
                        $actionId = $item['AnswerWorkProgram']['id'];
                    
                        echo ($action) ? 'Acción' : 'Indicador';
                        echo '&nbsp; N° '.$item['AnswerWorkProgram']['answer']; 
                    ?>
                </h3>
            </div>
            <div class="box-body table-responsive">
                <?php echo $this->Form->create('FormProgress', array('role' => 'form', 'type' => 'file')); ?>
                <fieldset>
                    <div class="form-group">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <?php
                                    if($action): 
                                        foreach($progresses as $count => $progress): 
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $progress['Progress']['name']; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <?php
                                                
                                            $value = null;
                                        
                                            if(@$progress['FormProgress']['id']):
                                            
                                                $value = $progress['FormProgress']['name'];
                                        
                                                echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['FormProgress']['id']));
                                        
                                            else:
                                        
                                                echo $this->Form->hidden($count.'.progress_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['Progress']['id']));
                                        
                                                echo $this->Form->hidden($count.'.answer_work_program_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $actionId)); 
                                        
                                            endif;

                                            echo $this->Form->input($count.'.name', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'required' => true, 'cols' => 2, 'value' => $value));
                                        ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <?php $minus = 3; ?>
                                    <?php foreach($progresses as $count => $progress): ?>
                                    <td>
                                        <?php 
                                                
                                            $year = (($count < 6) AND ($count > 1)) ? (date('Y') - $minus--) : '';
                                        
                                            echo $progress['Progress']['name'].' '.$year; 
                                        ?>
                                    </td>
                                    <?php if($count == 6): break; endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <?php foreach($progresses as $count => $progress): ?>
                                    <td>
                                        <?php
                                                
                                            $value = null;
                                        
                                            if(@$progress['FormProgress']['id']):
                                            
                                                $value = $progress['FormProgress']['name'];
                                        
                                                echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['FormProgress']['id']));
                                        
                                            else:
                                        
                                                echo $this->Form->hidden($count.'.progress_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['Progress']['id']));
                                        
                                                echo $this->Form->hidden($count.'.answer_work_program_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $actionId)); 
                                        
                                            endif;

                                            echo $this->Form->input($count.'.name', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'required' => true, 'value' => $value));
                                        ?>
                                    </td>
                                    <?php if($count == 6): break; endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                                <?php foreach($progresses as $count => $progress): ?>
                                <?php if($count > 6): ?>
                                <tr>
                                    <td colspan="7">
                                        <?php echo $progress['Progress']['name']; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7">
                                        <?php    
                                                    
                                            if(@$progress['FormProgress']['id']):
                                        
                                                $value = $progress['FormProgress']['name'];

                                                echo $this->Form->hidden($count.'.id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['FormProgress']['id']));

                                            else:

                                                echo $this->Form->hidden($count.'.progress_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $progress['Progress']['id']));

                                                echo $this->Form->hidden($count.'.answer_work_program_id', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'value' => $actionId)); 

                                            endif;

                                            echo $this->Form->input($count.'.name', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'required' => true, 'cols' => 2, 'value' => $value));
                                        ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php endforeach; ?>
                                <?php endif;?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                        $countRows = 0;   
                        
                        if($dataAttach): 
                    ?>
                    <div class="form-group">
                        <section>
                            <legend><?php echo __('Adjuntos'); ?></legend>
                            <table class="table table-striped">
                                <thead>
                                    <th> <?php echo __('Nro'); ?> </th>
                                    <th> <?php echo __('Archivo'); ?> </th>
                                    <th> <?php echo __('Descripción'); ?> </th>
                                    <th> <?php echo __('Acciones'); ?> </th>
                                </thead>
                                <tbody>
                                    <?php foreach($dataAttach as $attach): ?>
                                    <tr>
                                        <td><?php echo ++$countRows; ?></td>
                                        <td><?php echo $attach['Attachment']['name']; ?></td>
                                        <td><?php echo $attach['Attachment']['description']; ?></td>
                                        <td>
                                            <a class="btn btn-linkedin" target="_blank"
                                                href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </section>
                    </div>
                    <?php endif; ?>
                    <?php if($countRows < intval($maxUpload)): ?>
                        <div class="form-group">
                            <table class="table table-striped" id="addTable">
                                <thead>
                                    <th> <?php echo __('Archivo'); ?> </th>
                                    <th> <?php echo __('Descripción'); ?> </th>
                                    <th> <?php echo __('Acciones'); ?> </th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <?php 
                                            
                                                $attachmentType = '6261bd64-b64c-44a0-9c74-59cc85ff8141'; //Informe de Avance
                                                
                                                echo $this->Form->hidden('Attachment.data.0.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.0.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.0', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false, 'after' => __('(*) El peso máximo permitido por archivo es de 10(MB).'))); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php                                              
                                                echo $this->Form->text('Attachment.data.0.description', array('class' => 'form-control'));  
                                            ?>
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-linkedin" id="btn-success">
                                                    <?php echo __('Más Adjuntos'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="display: none;">
                                        <td>
                                            <?php 
                                                
                                                echo $this->Form->hidden('Attachment.data.1.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.1.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.1', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php                                              
                                                echo $this->Form->text('Attachment.data.1.description', array('class' => 'form-control'));  
                                            ?>
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger" id="btn-danger">
                                                    <?php echo __('Eliminar'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="display: none;">
                                        <td>
                                            <?php 
                                                
                                                echo $this->Form->hidden('Attachment.data.2.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.2.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.2', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php                                              
                                                echo $this->Form->text('Attachment.data.2.description', array('class' => 'form-control'));  
                                            ?>
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger">
                                                    <?php echo __('Eliminar'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="display: none;">
                                        <td>
                                            <?php 
                                                
                                                $actionId = $item['AnswerWorkProgram']['id'];
                                                
                                                echo $this->Form->hidden('Attachment.data.3.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.3.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.3', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php                                              
                                                echo $this->Form->text('Attachment.data.3.description', array('class' => 'form-control'));  
                                            ?>
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger">
                                                    <?php echo __('Eliminar'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="display: none;">
                                        <td>
                                            <?php 
                                                
                                                $actionId = $item['AnswerWorkProgram']['id'];
                                                
                                                echo $this->Form->hidden('Attachment.data.4.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.4.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.4', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php                                              
                                                echo $this->Form->text('Attachment.data.4.description', array('class' => 'form-control'));  
                                            ?>
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger">
                                                    <?php echo __('Eliminar'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- .form-group -->
                    <?php endif; ?>    
                    <div class="box-tools pull-left"> <?php 
                            echo $this->Html->link(__('Volver'), array('action' => 'items', $item['AnswerWorkProgram']['section'], $ministryId), array('class' => 'btn btn-warning', 'escape' => false));
                        ?> </div>
                    <div class="box-tools pull-right">
                        <button type="submit" class="btn btn-warning"> <?php echo __('Guardar'); ?> </button>
                    </div>
                </fieldset> <?php echo $this->Form->end(); ?>
            </div>
            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>
<script>
var rowCount = 1;

$(function() {
    $(document).on('click', '#btn-success', function(event) {
        event.preventDefault();
        if (rowCount < 5) {
            rowCount++;
            $("#addTable").find("tr:eq(" + rowCount + ")").show();
        }
    });
});
$(function() {
    $(document).on('click', '#btn-danger', function(event) {
        event.preventDefault();
        $("#addTable").find("tr:eq(" + rowCount + ")").hide();
        rowCount--;
    });
});

///////////// Tamaño máximo por adjunto ////////////////////////////

$('input[type="file"]').on('change', function() {

    var size = 0;

    for (let i = 0; i < this.files.length; i++) {
        size += this.files[i].size;
    }

    size = size / Math.pow(1024, 2);

    if ($(this).val() != '') {
        if (size < 10) {

        } else {
            $('.modal-title').text('<?php echo __('Alerta'); ?>');
            $('.modal-body').html("<?php echo __('Este archivo supera el peso máximo permitido (10 MB)'); ?>");
            $("#myModalFrame").modal();
            $(this).val('');
        }
    }
});
</script>