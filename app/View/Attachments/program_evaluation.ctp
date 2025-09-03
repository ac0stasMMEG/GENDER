<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="box box-primary">
            <div class="box-header text-center">
                <h3 class="box-title">
                    <?php echo __('Evaluación del Programa de Género ').$period['Period']['name']; ?>
                </h3>
            </div>
            <div class="box-body table-responsive"> <?php echo $this->Form->create('Attachments', array('role' => 'form', 'type' => 'file')); ?> 
                <fieldset>                            
                    <?php
                        $report = false;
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
                                        <th> <?php echo __('Tipo'); ?> </th>
                                        <th> <?php echo __('Descripción'); ?> </th>
                                        <th> <?php echo __('Fecha'); ?> </th>
                                        <th> <?php echo __('Acciones'); ?> </th>
                                    </thead>
                                    <tbody>
                                    <?php
                                        foreach($dataAttach as $countRows => $attach): 

                                            if($attach['AttachmentType']['id'] == '63bc6b4a-cb14-43bd-9c73-419c3438719f'):  
                                                $report = true;
                                            endif; 
                                    ?>
                                        <tr>
                                            <td><?php echo ++$countRows; ?></td>
                                            <td><?php echo $attach['Attachment']['name']; ?></td>
                                            <td><?php echo $attach['AttachmentType']['name']; ?></td>
                                            <td><?php echo $attach['Attachment']['description']; ?></td>
                                            <td><?php echo $attach['Attachment']['created']; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a class="btn btn-linkedin" target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                                    
                                                    <?php echo $this->Html->link(__('Eliminar'), array('controller' => 'attachments', 'action' => 'delete', $attach['Attachment']['id']), array('class' => 'btn btn-danger')); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach;?>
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
                                    <th> <?php echo __('Tipo'); ?> </th>
                                    <th> <?php echo __('Descripción'); ?> </th>
                                    <th> <?php echo __('Acciones'); ?> </th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.0', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => true, 'after' => __('(*) El peso máximo permitido por archivo es de 10(MB).<br>(**) Solo se permite un máximo de 20 archivos.<br>(***) Solo se permite la carga de 5 adjuntos por vez.'))); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.0.attachment_type_id', array('class' => 'form-control', 'options' => ($report) ? $attachmentTypeCheckers : $attachmentTypes, 'required' => true, 'label' => false,)); 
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
                                            <?php echo $this->Form->input('Attachment.data.1', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.1.attachment_type_id', array('class' => 'form-control', 'options' => $attachmentTypeCheckers, 'label' => false)); 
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
                                                echo $this->Form->input('Attachment.data.2', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.2.attachment_type_id', array('class' => 'form-control', 'options' => $attachmentTypeCheckers, 'label' => false)); 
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
                                                echo $this->Form->input('Attachment.data.3', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.3.attachment_type_id', array('class' => 'form-control', 'options' => $attachmentTypeCheckers, 'label' => false)); 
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
                                                echo $this->Form->input('Attachment.data.4', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => false)); 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $this->Form->input('Attachment.data.4.attachment_type_id', array('class' => 'form-control', 'options' => $attachmentTypeCheckers, 'label' => false));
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
                        <?php echo $this->Html->link(__('Volver'), array('controller' => 'people', 'action' => 'home_sector'), array('class' => 'btn btn-primary', 'escape' => false)); ?> 
                    </div>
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