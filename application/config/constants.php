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

// Pagination limit
defined('PAGINGNATION_LIMIT')   OR define('PAGINGNATION_LIMIT', '3');
defined('SUB_PAGINGNATION_LIMIT')   OR define('SUB_PAGINGNATION_LIMIT', '2');
defined('DISTANCE_IN_MILE')   OR define('DISTANCE_IN_MILE', '10');


//Global Config
defined('SITE_KEY')   OR define('SITE_KEY', '6LdSttEZAAAAADZ1YWnZ4Vptc2Qsk4w9lqWtiCvo');

defined('PROJECT_DOCUMENT')   OR define('PROJECT_DOCUMENT', 'uploads/project_document');
defined('PROFILE_IMAGE')   OR define('PROFILE_IMAGE', 'uploads/profile');
defined('OBSERVATION_DOCUMENT')   OR define('OBSERVATION_DOCUMENT', 'uploads/observation_document');
defined('ACTIVITY_IMAGE')   OR define('ACTIVITY_IMAGE', 'uploads/activity_images');
defined('TASK_DOCUMENT')   OR define('TASK_DOCUMENT', 'uploads/task_document');

defined('TTS_PROFILE_IMAGE')   OR define('TTS_PROFILE_IMAGE', 'uploads/profile_tts');
defined('TTS_TASK_DOCUMENT')   OR define('TTS_TASK_DOCUMENT', 'uploads/tts_task_document');
defined('CPWD_AGENCY_ID')   OR define('CPWD_AGENCY_ID', [207]);
defined('CHAT_ATTACHMENT')   OR define('CHAT_ATTACHMENT', 'uploads/chat');
defined('CHAT_OFFSET')   OR define('CHAT_OFFSET', '10');
defined('ACTIVITY_VIDEO')   OR define('ACTIVITY_VIDEO', 'uploads/activity_videos');

defined('LOCATION_DOCUMENT')   OR define('LOCATION_DOCUMENT', 'uploads/location_document');
defined('CATEGORY_ICON')   OR define('CATEGORY_ICON', 'uploads/category_icon');
defined('INSPECTION_DOCUMENT')   OR define('INSPECTION_DOCUMENT', 'uploads/inspection_document');

defined('LOCAL_CHAT')   OR define('LOCAL_CHAT', 'uploads/localfile');

// defined('MAPKEY_MAPTILER')   OR define('MAPKEY_MAPTILER', '0Kqbo9Wk0glpAaNtRKYg');
defined('MAPKEY_MAPTILER')   OR define('MAPKEY_MAPTILER', 'XY2QeAGEEAdNzIrts7ab');
// 


