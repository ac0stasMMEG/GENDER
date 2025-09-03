<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Controller', 'Controller');

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		https://book.cakephp.org/2.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller {
    
    public $components = array(
        'Acl',
        'Auth' => array(
            'authorize' => array(
                'Actions' => array('actionPath' => 'controllers')
            )
        ),
        'Session',
        'Cookie'
    );
    
    public $theme = "CakeAdminLTE";
    
    public $helpers = array('Html', 'Form', 'Session');
    
    public function beforeFilter() {
        
        //Configure AuthComponent
        $this->Auth->loginAction = array(
          'controller' => 'users',
          'action' => 'login'
        );
        $this->Auth->logoutRedirect = array(
          'controller' => 'users',
          'action' => 'login'
        );
        $this->Auth->loginRedirect = array(
          'controller' => 'posts',
          'action' => 'add'
        ); 
         
        $this->active = array(0 => __('No'), 1 => __('Si'));
        $this->approve = array(0 => __('No Favorable'), 1 => __('Favorable'));

        $this->months = array(
            '01' => __('Enero'), 
            '02' => __('Febrero'),
            '03' => __('Marzo'),
            '04' => __('Abril'),
            '05' => __('Mayo'),
            '06' => __('Junio'),
            '07' => __('Julio'),
            '08' => __('Agosto'),
            '09' => __('Septiembre'),
            '10' => __('Octubre'),
            '11' => __('Noviembre'),
            '12' => __('Diciembre'),
        );
         
        $this->criterions = array(
            1 => array(
                'Diagnóstico' => __('Diagnóstico'), 
                'Instrumentos' => __('Instrumentos'),
                'Transverlización Género' => __('Transverlización Género'),
                'Presupuesto' => __('Presupuesto'),
                'Competencias' => __('Competencias'),
                'Paridad' => __('Paridad'),
                'Gobernanza interna género' => __('Gobernanza interna género')
            ),
            2 => array(
                'Diagnóstico' => __('Diagnóstico'), 
                'Instrumentos' => __('Instrumentos'),
                'Contenidos' => __('Contenidos'),
                'Transversalización Género' => __('Transversalización Género'),
                'Competencias' => __('Competencias'),
                'Paridad' => __('Paridad'),
                'Difusión' => __('Difusión')
            ),
            3 => array(
                'Perfil' => __('Perfil'), 
                'Cobertura' => __('Cobertura'),
                //'Aprobación' => __('Aprobación'),
                'Certificación' => __('Certificación'),
                'Extensión' => __('Extensión'),
                'Formalización' => __('Formalización'),
                'Contenidos' => __('Contenidos'),
                'Innovación' => __('Innovación')
            ),
            4 => array(
                'Diagnóstico' => __('Diagnóstico'), 
                'Instrumentos' => __('Instrumentos'),
                'Contenidos' => __('Contenidos'),
                'Transversalización Género' => __('Transversalización Género'),
                'Competencias' => __('Competencias'),             
                'Paridad' => __('Paridad'),
                'Mecanismos' => __('Mecanismos')
                //'Difusión' => __('Difusión')
                //'Mecanismo' => __('Mecanismo')
            ),
            5 => array(
                'Transversalización Género' => __('Transversalización Género'),
                'Instrumentos' => __('Instrumentos'),
                'Paridad' => __('Paridad'),
                'Difusión' => __('Difusión'),
                'Competencias' => __('Competencias'),
                'Consultas' => __('Consultas'),
                'Datos' => __('Datos'),
                'Contenidos' => __('Contenidos')
            ),
            6 => array(
                'Difusión' => __('Difusión'),
                'Material Técnico' => __('Material Técnico'),
                'Transversalización' => __('Transversalización'),
                'Metodología' => __('Metodología'),
                'Presupuesto' => __('Presupuesto'),
                'Competencias' => __('Competencias')
            ),
            7 => array(
                'Agenda Legislativa' => __('Agenda Legislativa'),
                'Instrumentos' => __('Instrumentos'),
                'Fiscalizaciones' => __('Fiscalizaciones'),
                'Competencias' => __('Competencias'),
                'Transversalización' => __('Transversalización'),
            ),
            8 => array(
                'Diagnóstico' => __('Diagnóstico'),
                'Instrumentos' => __('Instrumentos'),
                'Contenidos' => __('Contenidos'),
                'Transverlización Género' => __('Transverlización Género'),
                'Competencias' => __('Competencias'),
                'Análisis' => __('Análisis'),
                'Difusión' => __('Difusión')
            ),
        ); 

        $this->basePeriod = '2022';
         
        $this->url_gob = 'https://accounts.claveunica.gob.cl/openid/authorize/?';
        $this->client_id = 'client_id=364e8666ea5c424186bfdda989f186a9&'; // Produccion
        $this->reponse_type = 'response_type=code&';
        $this->scope = 'scope=openid run name&';
        $this->uri = 'redirect_uri=https%3A%2F%2Ftransversalizaciongenero.minmujeryeg.gob.cl%2Fusers%2Flogin&';
        
        //$this->Auth->allow('display');
        
    }
    
}
