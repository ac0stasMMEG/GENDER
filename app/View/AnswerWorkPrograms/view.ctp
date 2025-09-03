<div class="row">
	<div class="col-xs-12">

		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php echo __('Answer Work Program'); ?></h3>
				<div class="box-tools pull-right">
					<?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $answerWorkProgram['AnswerWorkProgram']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
				</div>
			</div>

			<div class="box-body table-responsive">
				<table id="AnswerWorkPrograms" class="table table-bordered table-striped">
					<tbody>
						<tr>
							<td><strong><?php echo __('Id'); ?></strong></td>
							<td>
								<?php echo h($answerWorkProgram['AnswerWorkProgram']['id']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Period'); ?></strong></td>
							<td>
								<?php echo $this->Html->link($answerWorkProgram['Period']['name'], array('controller' => 'periods', 'action' => 'view', $answerWorkProgram['Period']['id']), array('class' => '')); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('User'); ?></strong></td>
							<td>
								<?php echo $this->Html->link($answerWorkProgram['User']['id'], array('controller' => 'users', 'action' => 'view', $answerWorkProgram['User']['id']), array('class' => '')); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Work Program'); ?></strong></td>
							<td>
								<?php echo $this->Html->link($answerWorkProgram['WorkProgram']['id'], array('controller' => 'work_programs', 'action' => 'view', $answerWorkProgram['WorkProgram']['id']), array('class' => '')); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Answer'); ?></strong></td>
							<td>
								<?php echo h($answerWorkProgram['AnswerWorkProgram']['answer']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Created'); ?></strong></td>
							<td>
								<?php echo h($answerWorkProgram['AnswerWorkProgram']['created']); ?>
								&nbsp;
							</td>
						</tr>
						<tr>
							<td><strong><?php echo __('Modified'); ?></strong></td>
							<td>
								<?php echo h($answerWorkProgram['AnswerWorkProgram']['modified']); ?>
								&nbsp;
							</td>
						</tr>
					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->

		</div><!-- /.view -->


	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->