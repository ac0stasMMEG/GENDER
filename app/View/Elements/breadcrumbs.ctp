<i class="fa fa-home"></i>&nbsp;
<?php 
    $home = $this->Session->read('Auth.User.Person.home');
    echo $this->Html->getCrumbs(' &nbsp; > &nbsp; ', array(
        'text' => __('Menú inicial'),
        'url' => Router::url('/people/'.$home, true),
        'escape' => false,
    )); 
?>
