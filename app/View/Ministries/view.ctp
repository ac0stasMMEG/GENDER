<div class="row">
    <div class="col-xs-12">

        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php  echo __('Ministerios'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Editar'), array('action' => 'edit', $ministry['Ministry']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table id="Ministries" class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <td><strong><?php echo __('Ministerio'); ?></strong></td>
                            <td>
                                <?php echo $this->Html->link($ministry['Parent']['name'], array('controller' => 'ministries', 'action' => 'view', $ministry['Parent']['id']), array('class' => '')); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Nombre'); ?></strong></td>
                            <td>
                                <?php echo h($ministry['Ministry']['name']); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Código Indicador'); ?></strong></td>
                            <td>
                                <?php echo h($ministry['Ministry']['code']); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Activo'); ?></strong></td>
                            <td>
                                <?php echo ($ministry['Ministry']['actived']) ? __('Si') : __('No'); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Regional'); ?></strong></td>
                            <td>
                                <?php echo ($ministry['Ministry']['regional']) ? __('Si') : __('No'); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Creado'); ?></strong></td>
                            <td>
                                <?php echo h($ministry['Ministry']['created']); ?>
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td><strong><?php echo __('Modificado'); ?></strong></td>
                            <td>
                                <?php echo h($ministry['Ministry']['modified']); ?>
                                &nbsp;
                            </td>
                        </tr>
                    </tbody>
                </table><!-- /.table table-striped table-bordered -->
            </div><!-- /.table-responsive -->

        </div><!-- /.view -->


        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Servicios Relacionados'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> '.__('Nuevo Servicio'), array('controller' => 'ministries', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?> </div><!-- /.actions -->
            </div>
            <?php if (!empty($ministry['Child'])): ?>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Nombre'); ?></th>
                            <th class="text-center"><?php echo __('Código Indicador'); ?></th>
                            <th class="text-center"><?php echo __('Creado'); ?></th>
                            <th class="text-center"><?php echo __('Modificado'); ?></th>
                            <th class="text-center"><?php echo __('Actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                                    $i = 0;
                                    foreach ($ministry['Child'] as $childMinistry): 
                                ?>
                        <tr>
                            <td class="text-center"><?php echo $childMinistry['name']; ?></td>
                            <td class="text-center"><?php echo $childMinistry['code']; ?></td>
                            <td class="text-center"><?php echo $childMinistry['created']; ?></td>
                            <td class="text-center"><?php echo $childMinistry['modified']; ?></td>
                            <td class="text-center">
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('controller' => 'ministries', 'action' => 'view', $childMinistry['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('controller' => 'ministries', 'action' => 'edit', $childMinistry['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
                                <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('controller' => 'ministries', 'action' => 'delete', $childMinistry['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $childMinistry['id'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table><!-- /.table table-striped table-bordered -->
            </div><!-- /.table-responsive -->

            <?php endif; ?>



        </div><!-- /.related -->


        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Personas Relacionadas'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> '.__('Nueva Persona'), array('controller' => 'people', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?> </div><!-- /.actions -->
            </div>
            <?php if (!empty($ministry['Person'])): ?>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Cargo'); ?></th>
                            <th class="text-center"><?php echo __('Sectorialista'); ?></th>
                            <th class="text-center"><?php echo __('Nombres'); ?></th>
                            <th class="text-center"><?php echo __('Apellidos'); ?></th>
                            <th class="text-center"><?php echo __('E-mail'); ?></th>
                            <th class="text-center"><?php echo __('Teléfono'); ?></th>
                            <th class="text-center"><?php echo __('Creado'); ?></th>
                            <th class="text-center"><?php echo __('Modificado'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
										$i = 0;
										foreach ($ministry['Person'] as $person): ?>
                        <tr>
                            <td class="text-center"><?php echo $person['Charge']['name']; ?></td>
                            <td class="text-center"><?php echo $person['ParentPerson']['name'].' '.$person['ParentPerson']['lastname']; ?></td>
                            <td class="text-center"><?php echo $person['name']; ?></td>
                            <td class="text-center"><?php echo $person['lastname']; ?></td>
                            <td class="text-center"><?php echo $person['email']; ?></td>
                            <td class="text-center"><?php echo $person['phone']; ?></td>
                            <td class="text-center"><?php echo $person['created']; ?></td>
                            <td class="text-center"><?php echo $person['modified']; ?></td>
                            <td class="text-center">
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('controller' => 'people', 'action' => 'view', $person['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'ver')); ?>
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('controller' => 'people', 'action' => 'edit', $person['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'editar')); ?>
                                <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('controller' => 'people', 'action' => 'delete', $person['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'eliminar'), __('Are you sure you want to delete # %s?', $person['id'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table><!-- /.table table-striped table-bordered -->
            </div><!-- /.table-responsive -->

            <?php endif; ?>



        </div><!-- /.related -->


    </div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->