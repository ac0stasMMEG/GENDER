

<div class="row">
   <div class="col-xs-12">
      <div class="box box-primary">
         <div class="box-header">
            <h3 class="box-title"><?php  echo __('Period'); ?></h3>
            <div class="box-tools pull-right">
               <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Editar'), array('action' => 'edit', $period['Period']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
            </div>
         </div>
         <div class="box-body table-responsive">
            <table id="Periods" class="table table-bordered table-striped">
               <tbody>
                  <tr>
                     <td><strong><?php echo __('Nombre'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['name']); ?>
                        &nbsp;
                     </td>
                  </tr>
                  <tr>
                     <td><strong><?php echo __('Medidas Comprometidas'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['committed']); ?>
                        &nbsp;
                     </td>
                  </tr>
                  <tr>
                     <td><strong><?php echo __('inicio'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['start']); ?>
                        &nbsp;
                     </td>
                  </tr>
                   <tr>
                     <td><strong><?php echo __('termino'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['end']); ?>
                        &nbsp;
                     </td>
                  </tr>
                   <tr>
                     <td><strong><?php echo __('Descripción'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['description']); ?>
                        &nbsp;
                     </td>
                  </tr>
                  <tr>
                     <td><strong><?php echo __('Apertura'); ?></strong></td>
                     <td>
                        <?php echo h($openings[$period['Period']['opening']]); ?>
                        &nbsp;
                     </td>
                  </tr>
                  <tr>
                     <td><strong><?php echo __('Creado'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['created']); ?>
                        &nbsp;
                     </td>
                  </tr>
                  <tr>
                     <td><strong><?php echo __('Modificado'); ?></strong></td>
                     <td>
                        <?php echo h($period['Period']['modified']); ?>
                        &nbsp;
                     </td>
                  </tr>
               </tbody>
            </table>
            <!-- /.table table-striped table-bordered -->
         </div>
         <!-- /.table-responsive -->
      </div>
      <!-- /.view -->
      <div class="box box-primary">
         <div class="box-header">
            <h3 class="box-title"><?php echo __('Related Answer Work Programs'); ?></h3>
            <div class="box-tools pull-right">
               <?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> '.__('New Answer Work Program'), array('controller' => 'answer_work_programs', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					
            </div>
            <!-- /.actions -->
         </div>
         <?php if (!empty($period['AnswerWorkProgram'])): ?>
         <div class="box-body table-responsive">
            <table class="table table-bordered table-striped">
               <thead>
                  <tr>
                     <th class="text-center"><?php echo __('Id'); ?></th>
                     <th class="text-center"><?php echo __('Period Id'); ?></th>
                     <th class="text-center"><?php echo __('User Id'); ?></th>
                     <th class="text-center"><?php echo __('Work Program Id'); ?></th>
                     <th class="text-center"><?php echo __('Answer'); ?></th>
                     <th class="text-center"><?php echo __('Created'); ?></th>
                     <th class="text-center"><?php echo __('Modified'); ?></th>
                     <th class="text-center"><?php echo __('Actions'); ?></th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $i = 0;
                     foreach ($period['AnswerWorkProgram'] as $answerWorkProgram): ?>
                  <tr>
                     <td class="text-center"><?php echo $answerWorkProgram['id']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['period_id']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['user_id']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['work_program_id']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['answer']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['created']; ?></td>
                     <td class="text-center"><?php echo $answerWorkProgram['modified']; ?></td>
                     <td class="text-center">
                        <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('controller' => 'answer_work_programs', 'action' => 'view', $answerWorkProgram['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
                        <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('controller' => 'answer_work_programs', 'action' => 'edit', $answerWorkProgram['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
                        <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('controller' => 'answer_work_programs', 'action' => 'delete', $answerWorkProgram['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $answerWorkProgram['id'])); ?>
                     </td>
                  </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
            <!-- /.table table-striped table-bordered -->
         </div>
         <!-- /.table-responsive -->
         <?php endif; ?>
      </div>
      <!-- /.related -->
   </div>
   <!-- /#page-content .span9 -->
</div>
<!-- /#page-container .row-fluid -->

