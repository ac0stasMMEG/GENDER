<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="box box-primary">
            <div class="box-header text-center">
                <h3 class="box-title">
                    <?php 
                        $actionId = $item['AnswerWorkProgram']['id'];
                    
                        echo ($action) ? 'Acción' : 'Indicador';
                        echo '&nbsp; N° '.$number.' : '.$name; 
                    ?>
                </h3>
            </div>
            <div class="box-body table-responsive">
                <fieldset>                            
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
                                        <th> <?php echo __('Fecha'); ?> </th>
                                        <th> <?php echo __('Acciones'); ?> </th>
                                    </thead>
                                    <tbody>
                                    <?php
                                        foreach($dataAttach as $countRows => $attach): ?>
                                        <tr>
                                            <td><?php echo ++$countRows; ?></td>
                                            <td><?php echo $attach['Attachment']['name']; ?></td>
                                            <td><?php echo $attach['Attachment']['description']; ?></td>
                                            <td><?php echo $attach['Attachment']['created']; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a class="btn btn-linkedin" target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                                    
                                                    <?php 
                                                        echo $this->Form->postLink(__('Eliminar'), array('controller' => 'attachments', 'action' => 'delete', $attach['Attachment']['id']), array('class' => 'btn btn-danger'), __('Está seguro/a de eliminar el archivo: %s?', $attach   ['Attachment']['name'])); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach;?>
                                    </tbody>
                                </table>
                            </section>    
                        </div>    
                    <?php endif; ?>
                    <?php echo $this->Form->create('FormProgress', array('role' => 'form', 'type' => 'file')); ?> 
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
                                            
                                                $attachmentType = '634959d4-a6e0-4290-89df-32b03438719f'; //Informe de Avance Evaluación
                                                
                                                echo $this->Form->hidden('Attachment.data.0.attachment_type_id', array('class' => 'form-control', 'value' => $attachmentType)); 
                                                echo $this->Form->hidden('Attachment.data.0.answer_work_program_id', array('class' => 'form-control', 'value' => $actionId)); 
                                            
                                                echo $this->Form->input('Attachment.data.0', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => true, 'after' => __('(*) El peso máximo permitido por archivo es de 10(MB).<br>(**) Solo se permite un máximo de 20 archivos.<br>(***) Solo se permite la carga de 5 adjuntos por vez.'))); 
                                            ?>
                                        </td>
                                        <td> 
                                            <?php                                              
                                                echo $this->Form->input('Attachment.data.0.description', array('class' => 'form-control', 'type' => 'textarea', 'rows' => '3', 'required' => true, 'label' => false));  
                                            ?> 
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-linkedin" id="btn-success"> <?php echo __('Más Adjuntos'); ?> </button>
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
                                                echo $this->Form->input('Attachment.data.1.description', array('class' => 'form-control', 'type' => 'textarea', 'rows' => '3', 'label' => false));  
                                            ?> 
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger" id="btn-danger"> <?php echo __('Eliminar'); ?> </button>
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
                                                echo $this->Form->input('Attachment.data.2.description', array('class' => 'form-control', 'type' => 'textarea', 'rows' => '3', 'label' => false));  
                                            ?> 
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger"> <?php echo __('Eliminar'); ?> </button>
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
                                                echo $this->Form->input('Attachment.data.3.description', array('class' => 'form-control', 'type' => 'textarea', 'rows' => '3', 'label' => false));  
                                            ?> 
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger"> <?php echo __('Eliminar'); ?> </button>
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
                                                echo $this->Form->input('Attachment.data.4.description', array('class' => 'form-control', 'type' => 'textarea', 'rows' => '3', 'label' => false));  
                                            ?> 
                                        </td>
                                        <td>
                                            <a>
                                                <button type="button" class="btn btn-danger btn-flat" id="btn-danger"> <?php echo __('Eliminar'); ?> </button>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- .form-group -->
                    <?php endif; ?>    
                    <div class="box-tools pull-left">
                        <?php
                            $itemNum =  intval($item['AnswerWorkProgram']['section']);
                            echo $this->Html->link(__('Volver'), array('action' => 'items_evaluations', $itemNum, $ministryId), array('class' => 'btn btn-primary', 'escape' => false));
                        ?> </div>
                    <div class="box-tools pull-right">
                        <button type="submit" class="btn btn-primary loader"> <?php echo __('Guardar'); ?> </button>
                    </div>
                </fieldset> <?php echo $this->Form->end(); ?> </div>
            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>
<script>

    var rowCountTotal = parseInt(<?php echo json_encode(++$countRows); ?>);
    var rowCount = 1;

    $(function() {
        $(document).on('click', '#btn-success', function(event) {
            event.preventDefault();
            if (rowCount < 5) {
                if(rowCountTotal < 20){
                    rowCount++;
                    rowCountTotal++;
                    $("#addTable").find("tr:eq(" + rowCount + ")").show();
                }
            }
        });
    });
    $(function() {
        $(document).on('click', '#btn-danger', function(event) {
            event.preventDefault();
            $("#addTable").find("tr:eq(" + rowCount + ")").hide();
            rowCount--;
            rowCountTotal--;
        });
    });

    ///////////// Tamaño máximo por adjunto ////////////////////////////

    $('input[type="file"]').on('change', function(){
        
        var size = 0;
        
        for (let i = 0; i < this.files.length; i++) { 
            size += this.files[i].size;
        }
        
        size = size / Math.pow(1024,2);
        
        if ($( this ).val() != '') {
            if(size < 10){
         
            }else{
                $('.modal-title').text('<?php echo __('Alerta'); ?>');
                $('.modal-body').html("<?php echo __('Este archivo supera el peso máximo permitido (10 MB)'); ?>");
                $("#myModalFrame").modal();    
                $( this ).val('');
            }
        }
    });

    $('#FormProgressItemsProgressEvaluationsForm').submit(function() {
        $('#loader').modal({
            show: 'true',
            backdrop: 'static',
            keyboard: false
        });        
    });

</script>