
<div class="row">
    <div class="col-xs-12">
		
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php  echo __('Evaluation'); ?></h3>
				<div class="box-tools pull-right">
	                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $evaluation['Evaluation']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
	            </div>
			</div>
			
			<div class="box-body table-responsive">
                <table id="Evaluations" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Type Evaluation'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($evaluation['TypeEvaluation']['name'], array('controller' => 'type_evaluations', 'action' => 'view', $evaluation['TypeEvaluation']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Name'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['name']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Info'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['info']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Question'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['question']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Order'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['order']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($evaluation['Evaluation']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->
			
		</div><!-- /.view -->

			
	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->

