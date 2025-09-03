
<div class="row">
    <div class="col-xs-12">
		
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php  echo __('Person Message'); ?></h3>
				<div class="box-tools pull-right">
	                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $personMessage['PersonMessage']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
	            </div>
			</div>
			
			<div class="box-body table-responsive">
                <table id="PersonMessages" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($personMessage['PersonMessage']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Period'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($personMessage['Period']['name'], array('controller' => 'periods', 'action' => 'view', $personMessage['Period']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Person'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($personMessage['Person']['name'], array('controller' => 'people', 'action' => 'view', $personMessage['Person']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Message Type'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($personMessage['MessageType']['name'], array('controller' => 'message_types', 'action' => 'view', $personMessage['MessageType']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Attachment'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($personMessage['Attachment']['name'], array('controller' => 'attachments', 'action' => 'view', $personMessage['Attachment']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('To'); ?></strong></td>
		<td>
			<?php echo h($personMessage['PersonMessage']['to']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Message'); ?></strong></td>
		<td>
			<?php echo h($personMessage['PersonMessage']['message']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($personMessage['PersonMessage']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($personMessage['PersonMessage']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->
			
		</div><!-- /.view -->

			
	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->

