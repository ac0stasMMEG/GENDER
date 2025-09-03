<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-3 col-md-offset-4">
                    <p class="text-center" style="font-size:20px">
                                <strong><?php echo __('Medidas de Género Programadas').' '.$periodName; ?></strong>
                            </p>
                            <div class="box box-success">
                                <div class="box-body table-responsive">
                                    <?php echo $this->Form->create('Type', array('role' => 'form')); ?>
                                    <fieldset>
                                        <div class="form-group">
                                            <?php echo $this->Form->input('options', array('class' => 'form-control', 'label' => false, 'options' => $options, 'empty' => __('Seleecciones una opción ...'), 'required' => true)); ?>
                                        </div><!-- .form-group -->
                                        <div align="center">
                                            <button type="submit" class="btn btn-success ajax send_without">
                                                <?php echo __('Cambiar'); ?>
                                            </button>
                                        </div>        
                                    </fieldset>

                                    <?php echo $this->Form->end(); ?>
                                </div>
                        </div>    
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-md-12">
                        <div class="box-body table-responsive">
                            <?php if(!empty($workPrograms)): ?>
                                <?php foreach($workPrograms as $measure): ?>
                                    <div class="progress-group">
                                        <span class="progress-text"><?php echo $measure['WorkProgram']['question']; ?></span>
                                        <span class="progress-number" style="font-size:30px"><b><?php echo $measure[0]['count']; ?></b></span>

                                        <div class="progress sm" style="margin-right:30px">
                                            <div class="progress-bar progress-bar-green" style="<?php echo 'width: '.$measure[0]['count'].'%'; ?>"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div><br>
            </div>
            <?php if($ministryId == '62a9db2b-7e54-4402-94cc-4ac485ff8141'): ?>
                <div class="box-footer">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><?php echo __('Nro'); ?></th>
                            <th><?php echo __('Reporte'); ?></th>
                            <th><?php echo __('Acción'); ?></th>
                        </tr>
                        <tr>
                            <td>1</td>
                            <th><?php echo __('Tipo y N° de medidas de género: por Servicio; por ministerio; total para el periodo '.$periodName); ?></th>
                            <td class="text-center"><?php echo $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_two_excel', false), array('class' => 'btn btn-primary', 'escape' => false)); ?></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <th><?php echo __('Tipo y N° de medidas de género: por Servicio; por ministerio; total para el periodo '.$periodName.'(PMG)'); ?></th>
                            <td class="text-center"><?php echo $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_two_excel', true), array('class' => 'btn btn-primary', 'escape' => false)); ?></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <th><?php echo __('N° y % de medidas por cada medida: total; por Sector para el periodo '.$periodName); ?></th>
                            <td class="text-center"><?php echo $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_three_excel', true), array('class' => 'btn btn-primary', 'escape' => false)); ?></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <th><?php echo __('N° y % de Servicios que comprometen cada medida, por Sector para el periodo '.$periodName); ?></th>
                            <td class="text-center"><?php echo $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_three_excel', false), array('class' => 'btn btn-primary', 'escape' => false)); ?></td>
                        </tr>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>