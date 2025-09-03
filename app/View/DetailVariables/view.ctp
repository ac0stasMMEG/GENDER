
<div class="row">
    <div class="col-xs-12">
		
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php  echo __('Detail Variable'); ?></h3>
				<div class="box-tools pull-right">
	                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i> Edit'), array('action' => 'edit', $detailVariable['DetailVariable']['id']), array('class' => 'btn btn-primary', 'escape' => false)); ?>
	            </div>
			</div>
			
			<div class="box-body table-responsive">
                <table id="DetailVariables" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($detailVariable['DetailVariable']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Global Variable'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($detailVariable['GlobalVariable']['name'], array('controller' => 'global_variables', 'action' => 'view', $detailVariable['GlobalVariable']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Name'); ?></strong></td>
		<td>
			<?php echo h($detailVariable['DetailVariable']['name']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Actived'); ?></strong></td>
		<td>
			<?php echo h($detailVariable['DetailVariable']['actived']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($detailVariable['DetailVariable']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($detailVariable['DetailVariable']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table><!-- /.table table-striped table-bordered -->
			</div><!-- /.table-responsive -->
			
		</div><!-- /.view -->

			
	</div><!-- /#page-content .span9 -->

</div><!-- /#page-container .row-fluid -->

