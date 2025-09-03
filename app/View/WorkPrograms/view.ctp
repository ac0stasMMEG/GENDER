<div class="row">
	<div class="col-xs-12">

		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php echo __('Work Program'); ?></h3>
				<div class="box-tools pull-right">
					<?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $workProgram['WorkProgram']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
				</div>
			</div>

			<div class="box-body table-responsive">
				<table id="WorkPrograms" class="table table-bordered table-striped">
					<tbody>
						<tr>
							<td><strong><?php echo __('Id'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['id']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Section'); ?></strong></td>
							<td>
								<?php echo $this->Html->link($workProgram['Section']['name'], array('controller' => 'sections', 'action' => 'view', $workProgram['Section']['id']), array('class' => '')); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Type Question'); ?></strong></td>
							<td>
								<?php echo $this->Html->link($workProgram['TypeQuestion']['name'], array('controller' => 'type_questions', 'action' => 'view', $workProgram['TypeQuestion']['id']), array('class' => '')); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Question'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['question']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Order'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['order']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Period'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['period']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Created'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['created']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Modified'); ?></strong></td>
							<td>
								<?php echo h($workProgram['WorkProgram']['modified']); ?>
								&nbsp;
							</td>
						</tr>
					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->

		</div><!-- /.view -->


	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->