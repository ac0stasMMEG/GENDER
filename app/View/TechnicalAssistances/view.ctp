
<div class="row">
    <div class="col-xs-12">
		
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php  echo __('Technical Assistance'); ?></h3>
				<div class="box-tools pull-right">
	                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $technicalAssistance['TechnicalAssistance']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
	            </div>
			</div>
			
			<div class="box-body table-responsive">
                <table id="TechnicalAssistances" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Meet Date'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['meet_date']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Assistants'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['assistants']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Target'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['target']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Technical Assistance'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['technical_assistance']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Observation'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['observation']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($technicalAssistance['TechnicalAssistance']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->
			
		</div><!-- /.view -->

					
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Related Person Messages'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> '.__('New Person Message'), array('controller' => 'person_messages', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div><!-- /.actions -->
				</div>
				<?php if (!empty($technicalAssistance['PersonMessage'])): ?>
					
					<div class="box-body table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
											<th class="text-center"><?php echo __('Id'); ?></th>
		<th class="text-center"><?php echo __('Period Id'); ?></th>
		<th class="text-center"><?php echo __('Person Id'); ?></th>
		<th class="text-center"><?php echo __('Message Type Id'); ?></th>
		<th class="text-center"><?php echo __('Technical Assistance Id'); ?></th>
		<th class="text-center"><?php echo __('Ministry Id'); ?></th>
		<th class="text-center"><?php echo __('To'); ?></th>
		<th class="text-center"><?php echo __('Message'); ?></th>
		<th class="text-center"><?php echo __('Phase'); ?></th>
		<th class="text-center"><?php echo __('Created'); ?></th>
		<th class="text-center"><?php echo __('Modified'); ?></th>
									<th class="text-center"><?php echo __('Actions'); ?></th>
								</tr>
							</thead>
							<tbody>
									<?php
										$i = 0;
										foreach ($technicalAssistance['PersonMessage'] as $personMessage): ?>
		<tr>
			<td class="text-center"><?php echo $personMessage['id']; ?></td>
			<td class="text-center"><?php echo $personMessage['period_id']; ?></td>
			<td class="text-center"><?php echo $personMessage['person_id']; ?></td>
			<td class="text-center"><?php echo $personMessage['message_type_id']; ?></td>
			<td class="text-center"><?php echo $personMessage['technical_assistance_id']; ?></td>
			<td class="text-center"><?php echo $personMessage['ministry_id']; ?></td>
			<td class="text-center"><?php echo $personMessage['to']; ?></td>
			<td class="text-center"><?php echo $personMessage['message']; ?></td>
			<td class="text-center"><?php echo $personMessage['phase']; ?></td>
			<td class="text-center"><?php echo $personMessage['created']; ?></td>
			<td class="text-center"><?php echo $personMessage['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('controller' => 'person_messages', 'action' => 'view', $personMessage['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('controller' => 'person_messages', 'action' => 'edit', $personMessage['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('controller' => 'person_messages', 'action' => 'delete', $personMessage['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $personMessage['id'])); ?>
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

