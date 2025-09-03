<div class="row">
    <div class="col-md-10 col-md-offset-1">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">
                    <?php echo $ministryName; ?>
                </h3>
            </div>
            <div class="box-body table-responsive"> <?php echo $this->Form->create('FormProgress', array('role' => 'form', 'type' => 'file')); ?> 
                <fieldset>
                    <div style="text-align:center">
                        <h4>
                            <?php
                                $actionId = $item['AnswerWorkProgram']['id'];
                    
                                echo ($action) ? 'Acción' : 'Indicador';

                                echo '&nbsp; N° '.$number.' : '.$name; 
                            ?>
                        </h4>
                    </div>
                    <?php if($dataAttach): ?>
                        <div class="form-group">
                            <section>
                                <table class="table table-striped">
                                    <thead>
                                        <th> <?php echo __('N°'); ?> </th>
                                        <th> <?php echo __('Archivo'); ?> </th>
                                        <th> <?php echo __('Descripción'); ?> </th>
                                        <th width="10%"> <?php echo __('Creado'); ?> </th>
                                        <th> <?php echo __('Acciones'); ?> </th>
                                    </thead>
                                    <tbody>
                                    <?php foreach($dataAttach as $num => $attach): ?>
                                        <tr>
                                            <td><?php echo ($num + 1); ?></td>
                                            <td><?php echo str_replace('_', ' ', $attach['Attachment']['name']); ?></td>
                                            <td><?php echo str_replace('_', ' ', $attach['Attachment']['description']); ?></td>
                                            <td><?php echo $attach['Attachment']['created']; ?></td>
                                            <td>
                                                <a class="btn btn-linkedin" target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </section>    
                        </div>    
                    <?php endif; ?>
                    <!-- .form-group -->
                    <div class="box-tools pull-left"> 
                        <?php
                            $itemNum =  intval($item['AnswerWorkProgram']['section']);
                            
                            echo $this->Html->link(__('Volver'), array('action' => 'items_evaluations', $itemNum, $ministryId), array('class' => 'btn btn-primary', 'escape' => false));
                        ?> 
                    </div>

            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>