<style>
    .inner_login {
      display: table;
      margin: 0 auto;
    }

    .outer_login {
      width:100%;
    }
    .span_w{
        width: 20px;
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
                    <div class="form-group input-group">  
                        <input name="data[User][username]" type="user" class="form-control" placeholder="<?php echo __('nombre de usuaria/o'); ?>" value="<?php echo @$user['User']['username']; ?>" required>
                        <span class="input-group-addon bg-blue">
                            <i class="fa fa-user span_w"></i>
                        </span>
                    </div>
                    <div class="form-group input-group">
                        <input name="data[User][password]" id="password" type="password" class="form-control" placeholder="<?php echo __('contraseña'); ?>" value="<?php echo @$user['User']['password']; ?>" required>
                        <span class="input-group-addon bg-blue">
                            <i class="fa fa-eye-slash span_w" id="change_password"></i>
                        </span>
                    </div>
                    <?php $this->Captcha->render(array('type'=>'image')); ?><br><br>
                    <div  class="form-group has-feedback">
                        <div class="outer_login">
                            <div class="inner_login">
                                <?php 
                                    echo $this->Form->submit(' Ingresar', array('class' => 'btn btn-block bg-blue btn-lg')); 
                                    echo $this->Form->end();
                                ?>
                            </div>    
                        </div>
                        <!-- /.col -->
                    </div>
                    <?php echo $this->Session->flash(); ?>
                <hr>
                <div style="text-align:center">
                    <?php echo __('Puedes ingresar usando tu Clave Única'); ?>
                </div><br> 
                <?php $class = ($status) ? 'btn-cu btn-m btn-color-estandar' : 'btn-cu btn-m btn-color-disabled'; ?>
                <div class="outer_login">
                    <div class="inner_login">
                        <a class="<?php echo $class; ?>" href="<?php echo $url; ?>">
                            <span class="cl-claveunica"></span>
                            <span class="texto">Iniciar sesión</span>
                        </a>
                    </div>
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

    $(document).ready(function () {
        $('#change_password').click(function () {

            var pass =$(this).attr('class');
            
            if (pass.indexOf('fa-eye-slash') > -1) {
                $('#password').attr('type', 'text');
                $("#change_password").removeClass("fa-eye-slash");
                $("#change_password").addClass('fa-eye');
            } else {
                $('#password').attr('type', 'password');
                $("#change_password").removeClass("fa-eye");
                $("#change_password").addClass('fa-eye-slash');
            }
        });
    });

</script>