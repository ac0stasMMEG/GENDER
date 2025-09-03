<div class="row">
	<div class="col-md-12">
		<div class="box-tools pull-right">
			<?php 
				$urlFormat = Router::url('/', true).'format/carga_masiva.xls'; 
				echo $this->Html->link(__('Descargar Formato'), $urlFormat, array('class' => 'btn btn-primary', 'escape' => false)); ?>
		</div>
	</div>
</div>		
<div class="row">
	<div class="col-md-4 col-md-offset-4">
			<div class="box box-primary">
				<div class="box-body table-responsive">
					<?php echo $this->Form->create('Attachment', array('role' => 'form', 'type' => 'file')); ?>
					<fieldset>
						<div class="form-group">
							<?php echo $this->Form->input('year', array('class' => 'form-control', 'label' => __('Periodo:'), 'minYear' => 2022, 'maxYear' => $maxPeriod, 'dateFormat' => 'Y', 'type' => 'date', 'required' => true, 'empty' => __('Seleccione un periodo ...'))); ?>
						</div><!-- .form-group -->
						<div class="form-group">
							<?php echo $this->Form->input('ministry', array('class' => 'form-control', 'label' => __('Servicio'), 'options' => $ministries, 'required' => true, 'empty' => __('Seleccione un servicio ...'))); ?>
						</div><!-- .form-group -->
						<div class="form-group">
							<?php echo $this->Form->input('Attachment.data', array('class' => 'form-control', 'type'=>'file', 'label' => false, 'required' => true, 'label' => __('Archivo'), 'after' => __('(*) El archivo debe ser de tipo Excel (.xls).')));  ?>
						</div><!-- .form-group -->
						<div align="center">
							<button type="submit" class="btn btn-linkedin ajax send_without">
								<?php echo __('Cargar'); ?>
							</button>
						</div>        
					</fieldset>

					<?php echo $this->Form->end(); ?>
				</div>
		</div>    
	</div>
</div>
<hr>
<?php if(!empty($excel)): ?>
	<div class="row">
		<div class="col-xs-12">
			<div class="row">
				<div class="col-md-6 col-md-offset-3">
					<div class="box box-success">
						<div class="box-header">
						<h3 class="box-title"><?php echo __('Formulario Programa de Trabajo Género'); ?></h3>    
						</div>
						<div class="box-body table-responsive">
					
						<?php echo $this->Form->create('AnswerWorkProgram', array('role' => 'form')); ?>

							<fieldset>
								<div style="text-align:center"><h4><?php echo $workPrograms[0]['Section']['name']; ?></h4></div>
								<div class="form-group">
									<table class="table table-bordered table-striped">
										<thead>
											<tr>
												<th><?php echo __('N°'); ?></th>
												<th><?php echo __('Medidas'); ?></th>
												<th><?php echo __('Compromete'); ?></th>
												<th><?php echo __('En Indicador Género PMG'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php $count = $i = $j = $count1 = $count2 = 0; ?>
											<?php foreach($workPrograms as $num => $question): ?>
												
												<?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): ?>
													<tr>
														<td><?php echo ++$j; ?></td>
														<td><?php echo $question['WorkProgram']['question']; ?></td>
														<td>
															<?php 
																echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
																echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
																echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
																echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'type' => 'text', 'value' => ++$i));
																echo $this->Form->input($count.'.answer', array('class' => 'form-control select1', 'label' => false, 'options' => $openings, 'default' => $excel[($j) + 1][3], 'readonly' => true)); 

																$count1 += $excel[($j) + 1][3];
															?>
														</td>
														<td>
															<?php
																$count++;
																echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
																echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
																echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $workPrograms[($num + 1)]['WorkProgram']['id']));
																echo $this->Form->input($count.'.answer', array('class' => 'form-control select2', 'label' => false, 'options' => $openings, 'default' => $excel[($j) + 1][4], 'readonly' => true)); 

																$count2 += $excel[($j) + 1][4];
															?>
														</td>
													</tr>       
													<?php $count++; ?>
												<?php endif;?>
											<?php endforeach; ?>
										</tbody>    
										<tfoot>
											<?php foreach($workPrograms as $question): ?>
												<tr>
													<?php if ( $question['WorkProgram']['type_question_id'] == '6183cb97-66a0-4226-abe5-391085ff8141'): ?>
														<td colspan="2"><?php echo $question['WorkProgram']['question']; ?></td>
														<td colspan="2">
															<?php 

																$workProgramId = $question['WorkProgram']['id'];

																echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
																echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
																echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
																echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'readonly' => true, 'value' => ($workProgramId == '6183d6bb-c2b8-41b2-8a8c-391085ff8141') ? $count1 : $count2)); 
																
																$count++;
															?>
													</td>
													<?php endif;?>
												</tr>    
											<?php endforeach; ?>
										</tfoot>
									</table>
								</div><!-- .form-group -->
							</fieldset>
					</div><!-- /.form -->
				</div><!-- /#page-content .col-sm-9 -->
			</div><!-- /#page-container .row-fluid -->
		</div>	
	</div>
	<hr>
	<div class="row">
		<div class="col-xs-12">
			<div class="row">
				<div class="col-md-10 col-md-offset-1">
					<div class="box box-success">
						<div class="box-body table-responsive">
							<fieldset>
								<!-- .form-group -->
								<table class="table table-bordered table-striped">
									<tr>
										<th><?php echo __('Nro'); ?></th>
										<th><?php echo __('Medida'); ?></th>
										<th><?php echo __('Tipo de Medida'); ?></th>
										<th><?php echo __('Acciones estratégicas para el cumplimiento de la medida'); ?></th>
									</tr>
									<?php
										$countExcel = count($excel) - 11;

										for($i=1;$i<=$countExcel;$i++):
									?>
									<tr>
										<td><?php echo $i; ?></td>
										<td>
											<?php foreach($workPrograms2 as $question_count => $question): ?>
												<?php if($question_count == 0): ?>
														<?php

															$section = $excel[$i+11][1].'.00';
															$sectionName = $measuresSection[$section];

															$sectionVar[$section] = (isset($sectionVar[$section])) ? $sectionVar[$section] + 0.01 : $section;

															echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
															echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
															echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
															echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $sectionVar[$section]));
															echo $this->Form->input($count.'.answer', array('class' => 'form-control select', 'label' => false, 'options' => $measures, 'default' => $sectionName, 'readonly' => true));
														
															$count++;
														?>
												<?php endif; ?>
											<?php endforeach; ?>
										</td>
										<td>
											<?php foreach($workPrograms2 as $question_count => $question): ?>
												<?php if($question_count == 1): ?>
														<?php 
															echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
															echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
															echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id']));
															echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'options' => $options, 'default' => ($excel[$i+11][2] == 'Accion') ? 'action' : 'indicator', 'readonly' => true));
															echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $sectionVar[$section]));

															$count++;
														?>
												<?php endif; ?>
											<?php endforeach; ?>	
										</td>
										<td>
											<?php foreach($workPrograms2 as $question_count => $question): ?>
												<?php if($question_count == 2): ?>
													<?php 
														echo $this->Form->hidden($count.'.period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 
														echo $this->Form->hidden($count.'.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $personId));
														echo $this->Form->hidden($count.'.work_program_id', array('class' => 'form-control', 'type' => 'text', 'value' => $question['WorkProgram']['id'])); 
														echo $this->Form->hidden($count.'.section', array('class' => 'form-control', 'value' => $sectionVar[$section]));

														echo $this->Form->input($count.'.answer', array('class' => 'form-control', 'label' => false, 'type' => 'text', 'cols' => 2, 'value' => $excel[$i+11][3], 'readonly' => true));

														$count++;
													?>                            
												<?php endif; ?>
											<?php endforeach; ?>
										</td>
									<?php endfor;?>
								</table>
							</fieldset>
							<div class="box-tools text-center">
								<?php echo $this->Form->submit(__('Guardar'), array('class' => 'btn btn-lg btn-success')); ?>
							</div>
							<?php echo $this->Form->end(); ?>
						</div>
						<!-- /.form -->
					</div>
					<!-- /#page-content .col-sm-9 -->
				</div>
			</div>  
		</div>	
	</div>  
<?php endif; ?>
<?php
	//debug($excel);
	//print_r($data);
	//echo $data->dump(true,true);
?>