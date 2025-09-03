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
                        $countRows = 0; 
                        if($data): 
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
                                        foreach($data as $countRows => $attach): ?>
                                        <tr>
                                            <td><?php echo ++$countRows; ?></td>
                                            <td><?php echo $attach['Attachment']['name']; ?></td>
                                            <td><?php echo $attach['AttachmentType']['name']; ?></td>
                                            <td><?php echo $attach['Attachment']['description']; ?></td>
                                            <td><?php echo $attach['Attachment']['created']; ?></td>
                                            <td>
                                                <a class="btn btn-linkedin" target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach;?>
                                    </tbody>
                                </table>
                            </section>    
                        </div>    
                        <?php else: ?>
                            <table class="table table-striped">
                                        <tr>
                                            <td>
                                            <?php echo "No existe información a evaluar."; ?>
                                            </td>
                                        </tr>
                                        </table>
                                    <?php
                                    endif;
                                    ?>
                    <div class="box-tools pull-left">
                        <?php
                            $home = $this->Session->read('Auth.User.Person.home');
                            
                            echo $this->Html->link(__('Volver'), $this->request->referer(), array('class' => 'btn btn-primary', 'escape' => false));
                        ?>
                    </div>
                </fieldset> <?php echo $this->Form->end(); ?> </div>
            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>