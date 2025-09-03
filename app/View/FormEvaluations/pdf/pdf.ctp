<style>
    
    .frames{
        padding-left: 20px;
        padding-right: 20px;
        padding-bottom: 20px;
    }
    
    .total{
        color: #fff;
        background-color: #000;
    }
    
    .text-center{
        text-align: center;
    }
    .more{
        font-size: 10px;
    }
    .watermark{
        position: absolute;
        width: 800px;
    }
    .page_break{
        page-break-before:always;
    }
    td{
        padding: 7px;
        text-align:justify;
    }
</style>

<html>
    <head>
        <?php 
            $okSub = false;
        
            if((@$statusSub['Approval']['approved'] === '0') OR (@$statusSub['Approval']['approved'] === '1')):
                $okSub = true;
            endif;
        
            $waterMark = $this->Html->assetUrl('watermark.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
        
            echo ($okSub) ? null : $this->Html->image($waterMark, array('class' => 'watermark'));
        
            echo $this->Html->image($imageHead, array('width'=>'100px')); 
        ?>
    </head>
    <?php //if(($myMinistry  <> '62a9db2b-7e54-4402-94cc-4ac485ff8141') AND (!$okSub)): // Ministerio de la Mujer ?>
        <!--<body>        
            <h3><?php //echo __('SE ENCUENTRA PENDIENTE DE APROBACIÓN.'); ?></h3>
        </body>-->
    <?php //else: ?>
        <body>        
            <?php 
                 $dateCreated = (@$statusFP['Approval']['created']) ? date('d/m/Y', strtotime($statusFP['Approval']['created'])) : null;
                 $dateCreatedSub = (@$statusSub['Approval']['created']) ? date('d/m/Y', strtotime($statusSub ['Approval']['created'])) : null;
                 $yearCreated = !empty($statusFP['Approval']['period']) ? $statusFP['Approval']['period'] : null;
            ?>
            <h3><?php echo __('INFORME DE OPINIÓN TÉCNICA DE RED DE EXPERTAS'); ?></h3>
            <h3><?php echo __('INDICADOR DE MEDIDAS DE EQUIDAD DE GÉNERO'); ?></h3>
            <h3><?php echo __('PMG/MEI/PMG ADSCRITOS ').$yearCreated; ?></h3><br><br>
            
            <div style="text-align: right;">
                <?php 
                    echo __('Fecha: ');
                    echo ($dateCreatedSub) ? $dateCreatedSub : $dateCreated; 
                ?>
            </div>
            
            <span>Datos del Servicio:</span><br>
            
            <table>
                <tr>
                    <th>Ministerio</th>
                    <td><?php echo $ministry['Parent']['name']; ?></td>
                </tr>
                <tr>
                    <th>Servicio</th>
                    <td><?php echo $ministry['Ministry']['name']; ?></td>
                </tr>
            </table><br><br>
            
            <div class="frames" align="justify">
                La Subsecretaría de la Mujer y la Equidad de Género, en su calidad de Red de Expertas para el Indicador de Género del PMG y cumpliendo con el requisito técnico que señala que una medida se considerará implementada cuando “cuente con la opinión técnica de la Subsecretaría de la Mujer y la Equidad de Género respecto a que dicha medida, contribuye a la disminución de inequidad(es), brecha(s) y/o barrera(as) de género correspondiente al ámbito de acción del Servicio, que se realizó en su totalidad y que cuenta con la documentación de respaldo”, informa el siguiente resultado de las medidas comprometidas por <?php echo strtoupper($ministry['Ministry']['name']); ?>:
            </div><br>
            
            <span>Tabla resultados:</span><br>
            
            <table>
                <tr>
                    <th class="text-center">Medida de Género</th>
                    <th class="text-center">Descripción Medida</th>
                    <th class="text-center">Evaluación</th>
                </tr>
                <?php 
                    $countTotal = $countMeasures = 0;
                    $showNegation = false; 
                ?>
                <?php foreach($measures2 as $num => $measure): ?>
                    <?php if (($measure['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051') AND ($measures2[($num + 1)]['AnswerWorkProgram']['answer'])): // Tipo Indicador ?>
                    <?php 
                        $total = 0;
                        $countMeasures++; 
                    ?>
                    <tr>
                        <td><?php echo $measure['WorkProgram']['question']; ?></td>
                        <td>
                            <?php 
                                $descriptions = $this->requestAction(array('action' => 'description'), array($measure['AnswerWorkProgram']['id']));
                                
                                foreach($descriptions as $section => $description):
                                    $valued = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'valued_checkbox'), array($section, $measure['AnswerWorkProgram']['id'])); 

                                    if($valued):
                                        echo $description; break;
                                    endif;    
                                endforeach; 
            
                            ?>
                        </td>
                        <td>
                            <table>
                                <tr>
                                    <th class="more">
                                        Contribuye a la disminución de inequidad(es), brecha(s) y/o barrera(as) de género correspondiente al ámbito de acción del Servicio.
                                    </th>
                                    <td class="text-center more">
                                        <?php
                                            $patternOne = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 1, $ministry['Ministry']['id'])); debug($measure['AnswerWorkProgram']['id']);
                                            
                                            ($patternOne === 'Si') ? $total++ : null;
                                        
                                            echo $patternOne;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="more">
                                        Se realizó en su totalidad.
                                    </th>
                                    <td class="text-center more">
                                        <?php 
                                            $patternTwo = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 2, $ministry['Ministry']['id']));
                                        
                                            ($patternTwo === 'Si') ? $total++ : null;
                                        
                                            echo $patternTwo;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="more">
                                        Cuenta con la documentación de respaldo.
                                    </th>
                                    <td class="text-center more">
                                        <?php 
                                            $patternThree = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 3, $ministry['Ministry']['id'])); 
                                        
                                            ($patternThree === 'Si') ? $total++ : null;
                                        
                                            echo $patternThree;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="total more">
                                        MEDIDA IMPLEMENTADA
                                    </th>
                                    <td class="text-center more">
                                        <?php 
                                            if($total == 3): 
                                                echo 'Si'; 
                                                $countTotal++;
                                            else:
                                                $showNegation = true;
                                                echo 'No';
                                            endif; 
                                        ?>
                                    </td>
                                </tr>
                            </table> 
                        </td>
                    </tr>
                    <?php endif; ?>
               <?php endforeach; ?>
            </table><br><br>
            
            <?php if($showNegation): ?>
                <span>Tabla Opinión Técnica de medidas No implementadas</span><br>
            
                <table>
                    <tr>
                        <th><?php echo __('Medida de Género no implementada'); ?></th>
                        <th><?php echo __('Descripción Medida'); ?></th>
                        <th><?php echo __('Opinión Técnica de medidas no implementadas'); ?></th>
                    </tr>  
                    <?php foreach($measures2 as $num => $measure): ?>
                        <?php if (($measure['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051') AND ($measures2[($num + 1)]['AnswerWorkProgram']['answer'])): // Tipo Indicador ?>
                            <?php 
                                $patternOne = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 1, $ministry['Ministry']['id'], 1)); 

                                $patternTwo = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 2, $ministry['Ministry']['id'], 1));

                                $patternThree = $this->requestAction(array('controller' => 'form_evaluations', 'action' => 'pattern_count'), array($measure['AnswerWorkProgram']['id'], 3, $ministry['Ministry']['id'], 1)); 
                            ?>
                            <?php if(($patternOne) OR ($patternTwo) OR ($patternThree)): ?>
                                <tr>
                                    <td><?php echo $measure['WorkProgram']['question']; ?></td>
                                    <td>
                                        <?php 
                                            $descriptions = $this->requestAction(array('action' => 'description'), array($measure['AnswerWorkProgram']['id']));
                                            
                                            foreach($descriptions as $section => $description):
                                                $valued = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'valued_checkbox'), array($section, $measure['AnswerWorkProgram']['id'])); 
                
                                                if($valued):
                                                    echo $description; break;
                                                endif;    
                                            endforeach;
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $patternOne; ?>
                                        <?php echo $patternTwo; ?>
                                        <?php echo $patternThree; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endif; ?>     
                    <?php endforeach; ?>
                </table><br><br>
            <?php endif; ?>
            <div class="page_break">
                <span>Resumen:</span><br>
                
                <table>
                    <tr>
                        <th>Total medidas de género comprometidas</th>
                        <th class="text-center"><?php echo $countMeasures; ?></th>
                    </tr>
                    <tr>
                        <th>Total medidas de género implementadas</th>
                        <th class="text-center"><?php echo $countTotal; ?></th>
                    </tr>
                </table><br><br>
                
                <div class="frames" style="text-align:justify">
                    Los medios de verificación revisados por esta Red de Género se encuentran disponibles en la plataforma web https://transversalizaciongenero.minmujeryeg.gob.cl y fueron cargados por el Servicio.<br><br>

                    <b>Por lo anterior, la Opinión Técnica de la Subsecretaría de la Mujer y la Equidad de Género respecto de las medidas revisadas, es que éstas <?php echo ($showNegation) ? 'no han sido implementadas' : 'han sido implementadas'?>.</b>

                </div><br>
                <br>
            
            
                <div style="text-align:center">
                    <?php 
                        
                        $sign = @$authority['Authority']['sign'];
                        $name = @$authority['Authority']['name'];
                    
                        echo ($okSub) ? $this->Html->image($sign, array('width' => '250px')) : null;
                    
                    ?><br><br>
                    <?php echo strtoupper($name); ?><br>
                    <?php echo (@$authority['Authority']['person_id'] == '63b59f1e-e85c-440a-bb4d-248f0a500003') ? '(S)' : NULL; ?>
                    <?php echo __('Subsecretaria de la Mujer y la Equidad de Género'); ?>
                    <?php //echo __('Subsecretaria de la Mujer y la Equidad de Género (S)'); ?>
                </div>
                <?php echo $this->Html->image($imageFooter, array('width'=>'100px')); ?>
            </div>
        </body>
    <?php //endif; ?>
</html>