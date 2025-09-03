<style> 

    .page_break{
        page-break-before:always;
    }

    table{
        width: 95%;
    }

    .td_one {
        width: 15px;
    }

    .td_two {
        width: 250px;
    }

    .text-center{
        text-align: center;
    }
</style>

<html>
    <head>
        <?php     
        
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
        
            echo $this->Html->image($imageHead, array('width'=>'100px')); 
        ?>
    </head>
    <body>        
        <h3><?php echo $ministry['Ministry']['name']; ?></h3>
        <h3><?php echo __('Red de Expertas de Género - Retroalimentación Informe de avance Medidas de Género '.$period); ?></h3>

        <table>
            <tr>
                <th class="text-center"><?php echo __('N°'); ?></th>
                <th class="text-center"><?php echo __('Medida'); ?></th>
                <?php foreach($feedbacks as $id => $feedback): ?>
                    <th class="text-center"><?php echo $feedback['Feedback']['name']; ?></th>
                <?php endforeach; ?>
            </tr>    
            <?php $j= 0; ?>
            <?php foreach($measures as $num => $measure): ?>
                    <tr>
                        <td class="td_one"><?php echo ++$num; ?></td>
                        <td class="td_two"><?php echo $measure['WorkProgram']['question']; ?></td>
                        <?php foreach($feedbacks as $i => $feedback): ?>
                            <td>
                                <?php  
                                    $wpId = $measure['WorkProgram']['id'];
                                    $fbId = $feedback['Feedback']['id'];
                                    $value = $values[$wpId][$fbId]['FormFeedback']['name'];
                                    $observation = $values[$wpId][$fbId]['FormFeedback']['observation'];

                                    //debug($i);

                                    if(($i >= 0) AND ($i <=5)):
                                        echo !empty($openings[$value]) ? $openings[$value] : $value;
                                    else:
                                        echo $value;
                                    endif;
                                ?>
                            </td>
                            <?php $j++; ?>
                        <?php endforeach;?>            
                    </tr>
            <?php endforeach; ?>
        </table><br><br>
        <table>
            <tr>
                <td class="text-center" colspan="11"><b><?php echo 'Apreciación general Sectorialista: informe de las medidas, notas metodológicas, medios de verificación si corresponde y recomendaciones.'; ?></b></td>
            </tr>
            <tr>
                <td colspan="11">
                    <?php 
                        echo $observation; 
                    ?>
                </td>
            </tr>
        </table><br><br>
        <?php echo $this->Html->image($imageFooter, array('width'=>'100px')); ?>
    </body>    
</html>