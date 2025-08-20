<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

defined('MAIL_CONTACT') OR define('MAIL_CONTACT', 'tecnologiaeinovacao@franciscobeltrao.pr.gov.br');
defined('MAIL_USERNAME') OR define('MAIL_USERNAME', 'tecnologiaeinovacao@franciscobeltrao.pr.gov.br');
defined('MAIL_PASSWORD') OR define('MAIL_PASSWORD', 'Plan1357');
defined('MAIL_HOST') OR define('MAIL_HOST', 'smtp.franciscobeltrao.pr.gov.br'); 

//defined('MAIL_CONTACT') OR define('MAIL_CONTACT', 'contato@Sigarp.com.br');
//defined('MAIL_USERNAME') OR define('MAIL_USERNAME', 'noreply@Sigarp.com.br');
//defined('MAIL_PASSWORD') OR define('MAIL_PASSWORD', 'aplk352dtksl');
//defined('MAIL_HOST') OR define('MAIL_HOST', 'server1.pureteserver.com'); 

defined('REDIS_USERNAME') OR define('REDIS_USERNAME', 'default');
defined('REDIS_PASSWORD') OR define('REDIS_PASSWORD', 'BRBdet47626');
defined('REDIS_HOST') OR define('REDIS_HOST', 'tcp://200.150.197.95:6379');

//defined('DB_USERNAME') OR define('DB_USERNAME', 'root');
//defined('DB_PASSWORD') OR define('DB_PASSWORD', '');
//defined('DB_HOST') OR define('DB_HOST', '127.0.0.1');
//defined('DB_NAME') OR define('DB_NAME', 'db_sigarp');

//defined('DB_USERNAME') OR define('DB_USERNAME', 'cronos');
//defined('DB_PASSWORD') OR define('DB_PASSWORD', 'crns458!fb');
//defined('DB_HOST') OR define('DB_HOST', 'localhost');
//defined('DB_NAME') OR define('DB_NAME', 'cronos');

defined('DB_USERNAME') OR define('DB_USERNAME', 'imaxis_diariof');
defined('DB_PASSWORD') OR define('DB_PASSWORD', 'diariof_dtk398!');
defined('DB_HOST') OR define('DB_HOST', 'server1.pureteserver.com');
defined('DB_NAME') OR define('DB_NAME', 'imaxis_diariof');

defined('HASHID_KEY') OR define('HASHID_KEY', 'K5f4L');
defined('DB_DRIVER') OR define('DB_DRIVER', 'mysqli');
defined('DB_PORT') OR define('DB_PORT', 3306);
defined('JS_PLUGINS_VERSION') OR define('JS_PLUGINS_VERSION', '0.0.10');
defined('JS_VERSION') OR define('JS_VERSION', '0.0.21');
defined('CSS_PLUGINS_VERSION') OR define('CSS_PLUGINS_VERSION', '0.0.12');
defined('CSS_VERSION') OR define('CSS_VERSION', '0.0.16');
