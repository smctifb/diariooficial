<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$route['translate_uri_dashes'] = FALSE;
$route['404_override'] = 'admin/error404';

// Classe para controle de acessos Manuais
$route['anything'] = 'anything/index';

// Classe para controle de acessos Manuais
$route['api'] = 'api/index';

// Redirecionamento Inicial
$route['default_controller'] = 'Site';


/* * ******************************************************** */
/* * ************ DIRECIONAMENTO DO SITE ***************** */
/* * ******************************************************** */
$route['index']['GET'] = 'site';
$route['index/']['GET'] = 'site';
$route['login']['GET'] = 'site/login';
$route['form-confirm']['GET'] = 'site/formConfirm';
$route['home']['GET'] = 'site';
$route['contact']['POST'] = 'site/contact';
$route['show-document/(:any)']['GET'] = 'site/showDocumentFile/$1';
$route['show-edition/(:any)']['GET'] = 'site/showEditionFile/$1';



/* * ******************************************************** */
/* * ************ DIRECIONAMENTO DO SISTEMA ***************** */
/* * ******************************************************** */

//Redirecionamento de Login, Logoff, Recuperação de Senha e Cadastro de Nova Senha
$route['login']['GET'] = 'login';
$route['login/validate']['POST'] = 'login/validate';
$route['forgot']['GET'] = 'forgot';
$route['recover-password']['POST'] = 'forgot/send';
$route['recover']['GET'] = 'recover/index';
$route['recover/validate']['POST'] = 'recover/validate';
$route['valid']['GET'] = 'valid';
$route['valid/validate']['POST'] = 'valid/validate';
$route['recover/(:any)'] = 'recover/index/$1';
$route['setpass/(:any)'] = 'Recover/setPassword/$1';
$route['logoff/'] = 'logoff';

//Rotas 
$route['cron/check-notification-schedule']['GET'] = 'Cron/checkNotificationSchedule';

//Rota advindas de e-mails
$route['email/actions/confirm/(:any)'] = 'EmailActions/confirm/$1';


//Redirecionamentos do SISTEMA
$route['admin']['GET'] = 'admin/index/Init';
$route['admin/']['GET'] = 'admin/index/Init';
#$route['admin/quantitative']['GET'] = 'admin/index/Quantitative';
$route['admin/(:any)']['GET'] = 'admin/index/$1';
$route['admin/(:any)/(:any)']['GET'] = 'admin/index/$1/$2';
$route['admin/(:any)/List/Search']['GET'] = 'admin/Search/$1';
$route['admin/(:any)/Form']['POST'] = 'admin/index/$1/Form/null/true';
$route['admin/(:any)/(:any)/(:num)']['GET'] = 'admin/index/$1/$2/$3';
$route['admin/(:any)/(:any)/(:any)/(:num)']['GET'] = 'admin/index/$1/$2/$3';
$route['delete/(:any)/(:num)']['GET'] = 'admin/delete/$1/$2';
$route['cancel/(:any)/(:num)']['GET'] = 'admin/cancel/$1/$2';
$route['export/(:any)']['POST'] = 'Listing/export/$1';
$route['doc-preview']['POST'] = 'Site/previewDocumentForm';
$route['export-form-data/(:any)']['GET'] = 'Export/exportForm/$1';

//Processamento dos Formulários
$route['Form']['POST'] = 'form/index';

//Processamento dos Formulários
$route['Report']['POST'] = 'report/index';

//Processamento das importações
$route['Import']['POST'] = 'import/index';

//Listagens do Sistema
$route['ajax/list']['POST'] = 'Listing/index';

//Metodos Adicionais para validação
$route['ajax/additionalValidationMethod']['POST'] = 'AdditionalMethods/index';

//Relacionamentos
$route['ajax/updateRemoteSelect']['POST'] = 'UpdateRemoteSelect/index';
$route['ajax/remoteSelect']['POST'] = 'RemoteSelect/index';
$route['ajax/searchRemoteSelect']['POST'] = 'SearchRemoteSelect/index';
$route['ajax/remoteUtil']['POST'] = 'RemoteUtil/index';
$route['ajax/remoteUtilExternal']['POST'] = 'RemoteUtilExternal/index';

//Funções de Submição de Formulário
$route['ajax/submitFormFunction']['POST'] = 'SubmitFormFunction/index';

//Funções de Recorte de Imagens
$route['cropper']['POST'] = 'Cropper/index';

//Controle de acesso ao arquivos carregados no sistema
$route['upload/temp/(:any)']['GET'] = 'FileUploadAccess/temp/$1';
$route['upload/(:any)']['GET'] = 'FileUploadAccess/index/$1';

//Processamento Atomaticos
$route['cron']['GET'] = 'cron/index';