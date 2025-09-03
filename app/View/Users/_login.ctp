<style>
    .inner_login {
      display: table;
      margin: 0 auto;
    }

    .outer_login {
      width:100%;
    }
</style>
<?php echo $this->Html->css('../css/clave_unica'); ?>
<html>
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
    </head>   
    <body class="hold-transition login-page">
        <div class="login-box">
            <div class="login-logo">
                <a href=""><b><?php echo __('Transversalización <br>'); ?></b><?php echo __('de Género'); ?></a>
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                <p class="login-box-msg"><?php //echo __('Sign in to start your session'); ?></p>
                
                <?php 
                    echo $this->Form->create('User', array('url' => array('controller' => 'users', 'action' => 'login')));
                ?>
                    <div class="form-group has-feedback text-center">  
                        <h1>
                            <?php echo __('La plataforma está en proceso de actualización.'); ?><br><br>
                            <span class="glyphicon glyphicon-off"></span>
                        </h1>
                        <h4><?php echo __('Espere unos minutos, antes de volver a intentarlo.'); ?></h4>
                    </div>
                <hr>
                <div style="text-align:center">
                    <?php echo __('¿Necesitas ayuda? - '); ?>
                    <?php echo $this->Html->link(__('Haz click aquí'), 'mailto:transversalizacion@mmeg.cl?subject=Ayuda - Plataforma Transversalización de Género'); ?>
                </div>    
            </div>
            <!-- /.login-box-body -->
        </div>
        <!-- /.login-box -->
    </body>
</html>
<script>
    jQuery('.creload').on('click', function() {
        var mySrc = $(this).prev().attr('src');
        var glue = '?';
        if (mySrc.indexOf('?') != -1) {
            glue = '&';
        }
        $(this).prev().attr('src', mySrc + glue + new Date().getTime());
        return false;
    });

    $(document).ready(function() {
        if ($('span').hasClass('count_down')) {
            function c() {
                var n = $('.count_down').attr('id');
                var c = n;
                $('.c').text(c);
                setInterval(function() {
                    c--;
                    if (c >= 0) {
                        $('.count_down').text(c);
                    }
                    if (c == 0) {
                        $('.count_down').text(0);
                        window.location.replace("https://minmujeryeg.gob.cl/?page_id=48741");
                    }
                }, 1000);
            }

            // Start
            c();
        }
    });

</script>