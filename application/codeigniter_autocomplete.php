<?php
/**
 * @property CI_Benchmark $benchmark
 * @property CI_Config $config
 * @property CI_Controller $controller
 * @property CI_Exceptions $exceptions
 * @property CI_Hooks $hooks
 * @property CI_Input $input
 * @property CI_Lang $lang
 * @property CI_Loader $load
 * @property CI_Log $log
 * @property CI_Model $model
 * @property CI_Output $output
 * @property CI_Router $router
 * @property CI_Session $session
 * @property CI_URI $uri
 * @property CI_Utf8 $utf8
 * @property CI_DB_query_builder $db
 * @property CI_Form_validation $form_validation
 * @property CI_Parser $parser
 * @property CI_Table $table
 * @property CI_Trackback $trackback
 * @property CI_Typography $typography
 * @property CI_Unit_test $unit
 * @property CI_User_agent $agent
 * @property CI_Xmlrpc $xmlrpc
 * @property CI_Xmlrpcs $xmlrpcs
 * @property CI_Zip $zip
 * @property Doctrine\ORM\EntityManager $em // Adicione isso para mapeamento do EntityManager
 * @property Doctrine\DBAL\Connection $connection 
 * // Adicione outras propriedades conforme necessário
 */
class CI_Controller {
}

/**
 * @return CI_Controller
 */
function get_instance() {
    // Esta função não precisa ter implementação real
    // É apenas para ajudar o VS Code a identificar os métodos e propriedades disponíveis
    return new CI_Controller();
}
