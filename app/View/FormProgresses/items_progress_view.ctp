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
            <div class="box-body table-responsive"> <?php echo $this->Form->create('FormProgress', array('role' => 'form', 'type' => 'file')); ?> 
                <fieldset>
                    <div class="form-group">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <?php if($action): ?>
                                    <?php foreach($progresses as $count => $progress): ?>
                                        <tr>
                                            <th>
                                                <?php echo $progress['Progress']['name']; ?>:
                                            </th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <?php
                                                
                                                    $value = null;
                                                
                                                    if(@$progress['FormProgress']['id']):
        
                                                        $value = $progress['FormProgress']['name'];                                                
                                                    endif;

                                                    echo $value;
                                                ?>
                                            </td>    
                                        </tr>   
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <?php $minus = 3; ?>    
                                        <?php foreach($progresses as $count => $progress): ?>
                                            <th>
                                                <?php 
                                                
                                                    $year = (($count < 6) AND ($count > 1)) ? (date('Y') - $minus--) : '';
                                                
                                                    echo $progress['Progress']['name'].' '.$year; 
                                                ?>
                                            </th>
                                            <?php if($count == 6): break; endif; ?>
                                        <?php endforeach; ?>
                                    </tr>
                                    <tr>
                                        <?php foreach($progresses as $count => $progress): ?>
                                            <th>
                                                <?php
                                                
                                                    $value = null;
                                                
                                                    if(@$progress['FormProgress']['id']):
                                                    
                                                        $value = $progress['FormProgress']['name'];
                                                
                                                    endif;

                                                    echo $value;
                                                ?>
                                            </th>
                                            <?php if($count == 6): break; endif; ?>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php foreach($progresses as $count => $progress): ?>
                                        <?php if($count > 6): ?>
                                            <tr>
                                                <th colspan="7">
                                                    <?php echo $progress['Progress']['name']; ?>
                                                </th>
                                            </tr> 
                                            <tr>
                                                <td colspan="7">
                                                    <?php    
                                                    
                                                        if(@$progress['FormProgress']['id']):
                                                    
                                                            $value = $progress['FormProgress']['name']; 

                                                        endif;

                                                        echo $value;
                                                    ?>
                                                </td>
                                            </tr> 
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </tbody>
                        </table>
                    </div>                            
                    <?php if($dataAttach): ?>
                        <div class="form-group">
                            <section>
                                <legend><?php echo __('Adjuntos'); ?></legend>
                                <table class="table table-striped">
                                    <thead>
                                        <th> <?php echo __('N°'); ?> </th>
                                        <th> <?php echo __('Archivo'); ?> </th>
                                        <th> <?php echo __('Descripción'); ?> </th>
                                        <th> <?php echo __('Acciones'); ?> </th>
                                    </thead>
                                    <tbody>
                                    <?php foreach($dataAttach as $num => $attach): ?>
                                        <tr>
                                            <td><?php echo ($num + 1); ?></td>
                                            <td><?php echo $attach['Attachment']['name']; ?></td>
                                            <td><?php echo $attach['Attachment']['description']; ?></td>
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
                            echo $this->Html->link(__('Volver'), array('action' => 'items', $item['AnswerWorkProgram']['section'], $ministryId), array('class' => 'btn btn-warning', 'escape' => false));
                        ?> 
                    </div>

            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>