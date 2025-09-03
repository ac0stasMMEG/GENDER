<style>
    table,
    th,
    td {
        border: 1px solid black;
    }

    .question {
        color: #000;
        background-color: #b1b2b1;
        width: 30%;
        font-weight: bold;
    }

    .answer {
        width: 70%;
    }

    .container {
        width: 100%;
        overflow: hidden;
        /* Clear float */
    }

    .div1 {
        width: 80%;
        /* Ancho del primer div */
        float: left;

    }

    .div2 {
        width: 20%;
        /* Ancho del segundo div */
        float: right;
    }
</style>
<html>

<head>
    <div class="container">
        <div class="div1">
            <?php
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            echo $this->Html->image($imageHead, array('width' => '100px'));
            ?>
        </div>
        <div class="div2">
            <?php
            $mark = $this->Html->assetUrl('timbre_enviado.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            echo $this->Html->image($mark, array('width' => '100px'));
            ?>
        </div>
    </div>
</head><br><br>

<body>
    <h3><?php echo __('Red de Expertas de Género - Retroalimentación Informe de avance Medidas de Género ' . $period); ?></h3><br>
    <table>
        <tr>
            <th class="question"><?php echo __('Ministerio'); ?></th>
            <td><?php echo $ministry['Parent']['name']; ?></td>
        </tr>
        <tr>
            <th class="question"><?php echo __('Servicio'); ?></th>
            <td><?php echo $ministry['Ministry']['name']; ?></td>
        </tr>
        <tr>
            <th class="question"><?php echo $personPMG['Charge']['name']; ?></th>
            <td><?php echo $personPMG['Person']['name'] . ' ' . $personPMG['Person']['lastname']; ?></td>
        </tr>
        <tr>
            <th class="question"><?php echo __('Sectorislista'); ?></th>
            <td><?php echo $personPMG['ParentPerson']['name'] . ' ' . $personPMG['ParentPerson']['lastname']; ?></td>
        </tr>
        <tr>
            <th class="question"><?php echo __('Fecha Envio'); ?></th>
            <td><?php echo date('d-m-Y', strtotime($sendSectorialist['PersonMessage']['created'])); ?></td>
        </tr>
    </table><br><br>
    <?php foreach ($measures as $num => $measure) : ?>
        <table>
            <tr>
                <td class="question"><?php echo __('Medida'); ?></td>
                <td class="answer"><?php echo $measure['WorkProgram']['question']; ?></td>
            </tr>
            <?php foreach ($feedbacks as $i => $feedback) : ?>
                <tr>
                    <td class="question"><?php echo $feedback['Feedback']['name']; ?></td>
                    <td class="answer">
                        <?php
                        $wpId = $measure['WorkProgram']['id'];
                        $fbId = $feedback['Feedback']['id'];
                        $value = $values[$wpId][$fbId]['FormFeedback']['name'];
                        $observation = $values[$wpId][$fbId]['FormFeedback']['observation'];

                        //debug($i);

                        if (($i >= 0) and ($i <= 5)) :
                            echo !empty($openings[$value]) ? $openings[$value] : $value;
                        else :
                            echo $value;
                        endif;
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table><br><br>
    <?php endforeach; ?>
    <table>
        <tr>
            <td class="question"><b><?php echo __('Apreciación general Sectorialista: informe de las medidas, notas metodológicas, medios de verificación si corresponde y recomendaciones.'); ?></b></td>
        </tr>
        <tr>
            <td class="answer"><?php echo $observation; ?></td>
        </tr>
    </table><br><br>
    <?php
    $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
    echo $this->Html->image($imageFooter, array('width' => '100px'));
    ?>
</body>

</html>