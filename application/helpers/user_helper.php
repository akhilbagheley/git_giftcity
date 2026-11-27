<?php
defined('BASEPATH') or exit('No direct script access allowed');

function moneyFormatIndia($num)
{
    // Convert input to string
    $numStr = (string)$num;

    // Split number into integer and decimal parts
    $parts = explode('.', $numStr);

    $integerPart = $parts[0];       // integer part before decimal
    $decimalPart = $parts[1] ?? ''; // decimal part if exists

    $explrestunits = "";

    if (strlen($integerPart) > 3) {
        $lastthree = substr($integerPart, strlen($integerPart) - 3, 3);
        $restunits = substr($integerPart, 0, strlen($integerPart) - 3);

        // Add zero if length of restunits is odd
        $restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits;

        $expunit = str_split($restunits, 2);

        for ($i = 0; $i < sizeof($expunit); $i++) {
            if ($i == 0) {
                $explrestunits .= (int)$expunit[$i] . ",";
            } else {
                $explrestunits .= $expunit[$i] . ",";
            }
        }

        $thecash = $explrestunits . $lastthree;
    } else {
        $thecash = $integerPart;
    }

    // If decimal part exists and is not just zeros, append it
    if ($decimalPart !== '' && intval($decimalPart) != 0) {
        $thecash .= '.' . $decimalPart;
    }

    return $thecash;
}


function moneyFormat($formato, $valor)
{

	// if (setlocale(LC_MONETARY, 0) == 'C') {

	// return number_format($valor, 2);
	// }
	if (setlocale(LC_MONETARY, 0) === false || setlocale(LC_MONETARY, 0) == 'C') {
		if (!isset($valor)) {
			$valor = 0; // Default value to prevent errors
		}
		return number_format($valor, 2);
	}

	$locale = localeconv();

	$regex = '/^' . // Inicio da Expressao
		'%' . // Caractere %
		'(?:' . // Inicio das Flags opcionais
		'\=([\w\040])' . // Flag =f
		'|' .
		'([\^])' . // Flag ^
		'|' .
		'(\+|\()' . // Flag + ou (
		'|' .
		'(!)' . // Flag !
		'|' .
		'(-)' . // Flag -
		')*' . // Fim das flags opcionais
		'(?:([\d]+)?)' . // W  Largura de campos
		'(?:#([\d]+))?' . // #n Precisao esquerda
		'(?:\.([\d]+))?' . // .p Precisao direita
		'([in%])' . // Caractere de conversao
		'$/';             // Fim da Expressao

	if (!preg_match($regex, $formato, $matches)) {
		trigger_error('Formato invalido: ' . $formato, E_USER_WARNING);
		return $valor;
	}

	$opcoes = array(
		'preenchimento' => ($matches[1] !== '') ? $matches[1] : ' ',
		'nao_agrupar' => ($matches[2] == '^'),
		'usar_sinal' => ($matches[3] == '+'),
		'usar_parenteses' => ($matches[3] == '('),
		'ignorar_simbolo' => ($matches[4] == '!'),
		'alinhamento_esq' => ($matches[5] == '-'),
		'largura_campo' => ($matches[6] !== '') ? (int) $matches[6] : 0,
		'precisao_esq' => ($matches[7] !== '') ? (int) $matches[7] : false,
		'precisao_dir' => ($matches[8] !== '') ? (int) $matches[8] : $locale['int_frac_digits'],
		'conversao' => $matches[9]
	);

	if ($opcoes['usar_sinal'] && $locale['n_sign_posn'] == 0) {
		$locale['n_sign_posn'] = 1;
	} elseif ($opcoes['usar_parenteses']) {
		$locale['n_sign_posn'] = 0;
	}
	if ($opcoes['precisao_dir']) {
		$locale['frac_digits'] = $opcoes['precisao_dir'];
	}
	if ($opcoes['nao_agrupar']) {
		$locale['mon_thousands_sep'] = '';
	}

	$tipo_sinal = $valor >= 0 ? 'p' : 'n';
	if ($opcoes['ignorar_simbolo']) {
		$simbolo = '';
	} else {
		$simbolo = $opcoes['conversao'] == 'n' ? $locale['currency_symbol'] : $locale['int_curr_symbol'];
	}
	$numero = number_format(abs($valor), $locale['frac_digits'], $locale['mon_decimal_point'], $locale['mon_thousands_sep']);

	$sinal = $valor >= 0 ? $locale['positive_sign'] : $locale['negative_sign'];
	$simbolo_antes = $locale[$tipo_sinal . '_cs_precedes'];

	$espaco1 = $locale[$tipo_sinal . '_sep_by_space'] == 1 ? ' ' : '';

	$espaco2 = $locale[$tipo_sinal . '_sep_by_space'] == 2 ? ' ' : '';

	$formatado = '';
	switch ($locale[$tipo_sinal . '_sign_posn']) {
		case 0:
			if ($simbolo_antes) {
				$formatado = '(' . $simbolo . $espaco1 . $numero . ')';
			} else {
				$formatado = '(' . $numero . $espaco1 . $simbolo . ')';
			}
			break;
		case 1:
			if ($simbolo_antes) {
				$formatado = $sinal . $espaco2 . $simbolo . $espaco1 . $numero;
			} else {
				$formatado = $sinal . $numero . $espaco1 . $simbolo;
			}
			break;
		case 2:
			if ($simbolo_antes) {
				$formatado = $simbolo . $espaco1 . $numero . $sinal;
			} else {
				$formatado = $numero . $espaco1 . $simbolo . $espaco2 . $sinal;
			}
			break;
		case 3:
			if ($simbolo_antes) {
				$formatado = $sinal . $espaco2 . $simbolo . $espaco1 . $numero;
			} else {
				$formatado = $numero . $espaco1 . $sinal . $espaco2 . $simbolo;
			}
			break;
		case 4:
			if ($simbolo_antes) {
				$formatado = $simbolo . $espaco2 . $sinal . $espaco1 . $numero;
			} else {
				$formatado = $numero . $espaco1 . $simbolo . $espaco2 . $sinal;
			}
			break;
	}

	if ($opcoes['largura_campo'] > 0 && strlen($formatado) < $opcoes['largura_campo']) {
		$alinhamento = $opcoes['alinhamento_esq'] ? STR_PAD_RIGHT : STR_PAD_LEFT;
		$formatado = str_pad($formatado, $opcoes['largura_campo'], $opcoes['preenchimento'], $alinhamento);
	}

	return $formatado;
}


function print_data($data = array())
{
	echo "<pre>", htmlspecialchars(print_r($data, true)), "</pre>";
	exit;
}
function check_unique($field, $value, $id = false)
{
	$ci = &get_instance();
	$ci->db->select($field)->from('member_details');
	$ci->db->where($field, $value);
	if ($id)
		$ci->db->where('id !=', $id);
	$qry = $ci->db->get();
	if ($qry->num_rows() > 0) {
		return true;
	} else {
		return false;
	}
}
function is_user($user_id)
{
	if (empty($user_id)) {
		return false;
	}
	$ci = &get_instance();
	$total = $ci->db->select('count(user_id) as total')
		->from('sr_user_login')
		->where('user_id', $user_id)
		->get()
		->row_array()['total'];
	return ($total > 0) ? true : false;
}

// This function used for 404 redirection========
function is_slug($whr, $table)
{
	$ci = &get_instance();
	$total = $ci->db->select('count(*) as total')
		->from($table)
		->where($whr)
		->get()
		->row_array()['total'];
	return ($total > 0) ? true : false;
}


// This function used for get name by user_id========
function getUserDetailsByUserId($user_id)
{
	$name = '';
	if ($user_id != '' && $user_id != '0') {
		$ci = &get_instance();
		$ci->db->select('user_name,user_full_name,user_mobile,user_email,user_image,user_designation,agency_id');
		$ci->db->from('tbl_user');
		$ci->db->where('user_id', $user_id);
		$q = $ci->db->get();
		return $q->num_rows() ? $q->row() : '';
	}
}

//// Number format////

function number_format_custom($number, $precision = 1, $decimal = '.', $seperator = ',')
{
	//print_data($number);
	setlocale(LC_MONETARY, 'en_IN');
	$number = moneyFormat('%!i', $number);
	$x = explode('.', $number);
	return $x[0];
}


function set_upload_options($path)
{
	// upload file options
	$config = array();
	$config['upload_path'] = "./$path/"; //give the path to upload the image in folder
	$config['allowed_types'] = '*';
	$config['max_size'] = '0';
	$config['overwrite'] = FALSE;
	return $config;
}


/// user role helper


function RoleAccessPanel($pageName)
{

	//if($pageName='Home-Configuration'){ echo "testtttttttttttttttttt"; die; }
	$CI = &get_instance();
	$user_role_id = $CI->session->userdata('admin_id');

	if ($user_role_id == '1') {
		return true;
	} else {
		$dataList = $CI->CommonMdl->getResult('tbl_admin_user_roles', '*', array('user_id' => $user_role_id), $order_by = '', $limit = '');
		$accessPagesDb = array();
		foreach ($dataList as $val) {
			$accessPagesDb[] = trim($val->role_access);
		}

		if (in_array($pageName, $accessPagesDb)) {
			return true;
		} else {
			return false;
		}
	}
}

function user_unread_notification_count($user_id)
{

	$ci = &get_instance();

	$ci->db->select('*')->from('tbl_user_notification');

	$ci->db->where('notification_read', 0);

	if ($user_id) {

		$ci->db->where('user_id', $user_id);
	}
	$qry = $ci->db->get();

	return  $qry->num_rows();
}

function notificationCount($user_id)
{
	if($user_id ==1){
		$user_id =0;
	}
	$ci = &get_instance();
	$query = $ci->db->query("SELECT COUNT(tbl_notification_recipient.notification_id) as notis FROM tbl_notification_recipient
		WHERE  tbl_notification_recipient.user_id='" . $user_id . "' AND tbl_notification_recipient.read_status=0
		");
	$result = $query->result_array();

	return $result[0]['notis'];
}
function user_notification($user_id = '', $status = '', $limit = '')
{
	$ci = &get_instance();
	$userPro = array();
	if ($user_id != '') {
		$project_list_arr =  $ci->CommonMdl->getUsersProject($user_id);
		foreach ($project_list_arr as $proVal) {
			array_push($userPro, $proVal->project_id);
		}
	}

	$ci->db->select('tbl_notification.*,tbl_user.user_full_name,tbl_user.user_designation');
	$ci->db->from('tbl_notification');
	$ci->db->join('tbl_notification_recipient', 'tbl_notification_recipient.notification_id = tbl_notification.notification_id');
	$ci->db->join('tbl_user', 'tbl_notification.created_by = tbl_user.user_id');
	if (!empty($userPro)) {
		$ci->db->where_in('tbl_notification.project_id', $userPro);
	}
	if ($status != '') {
		$ci->db->where('tbl_notification_recipient.read_status', $status);
	}

	if ($user_id) {
		$ci->db->where('tbl_notification_recipient.user_id', $user_id);
	}
	$ci->db->order_by('tbl_notification_recipient.notification_id', 'desc');
	if ($limit != '') {
		$ci->db->limit($limit);
	}
	$qry = $ci->db->get();
	//echo $ci->db->last_query(); die;

	return  $qry->result();
}



function user_activity_notification($user_id = '')
{

	$ci = &get_instance();

	$ci->db->select('tbl_notification.*,tbl_user.user_full_name,tbl_user.user_designation');
	$ci->db->from('tbl_notification');
	$ci->db->join('tbl_user', 'tbl_notification.created_by = tbl_user.user_id');

	$ci->db->where('tbl_notification.created_by', $user_id);

	$ci->db->order_by('tbl_notification.notification_id', 'desc');
	$qry = $ci->db->get();
	//echo $ci->db->last_query(); die;

	return  $qry->result();
}


function notification_projects($project_id){
	$ci = &get_instance();
	$ci->db->select('project_title');
	$ci->db->from('tbl_project');
	$ci->db->where('project_id', $project_id);
	$q = $ci->db->get();
	return $q->num_rows() ? $q->row() : '';
}

function tts_user_notification($user_id = '', $status = '')
{

	$ci = &get_instance();

	$ci->db->select('tbl_tts_notification.*,tbl_user.user_full_name,tbl_user.user_designation');
	$ci->db->from('tbl_tts_notification');
	$ci->db->join('tbl_tts_notification_recipient', 'tbl_tts_notification_recipient.tts_notification_id = tbl_tts_notification.tts_notification_id');
	$ci->db->join('tbl_user', 'tbl_tts_notification.created_by = tbl_user.user_id');
	if ($status != '') {
		$ci->db->where('tbl_tts_notification_recipient.read_status', $status);
	}

	if ($user_id) {
		$ci->db->where('tbl_tts_notification_recipient.user_id', $user_id);
	}
	$ci->db->order_by('tbl_tts_notification_recipient.tts_notification_id', 'desc');
	$qry = $ci->db->get();
	//echo $ci->db->last_query(); die;

	return  $qry->result();
}


function encrypt($string)
{
	return p_encrypt_decrypt('encrypt', $string);
}
function decrypt($string)
{
	return p_encrypt_decrypt('decrypt', $string);
}
function p_encrypt_decrypt($action, $string)
{
	$output = false;
	$encrypt_method = "AES-256-CBC";
	$secret_key = 'sessionID'; //'This is my secret key';
	$secret_iv = 'sessionUID; '; //'This is my secret iv';
	// hash
	$key = hash('sha256', $secret_key);
	// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
	$iv = substr(hash('sha256', $secret_iv), 0, 16);
	if ($action == 'encrypt') {
		$output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
		$output = base64_encode($output);
	} else if ($action == 'decrypt') {
		if (!empty($string)) {
			$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
		} else {
			$output = false; // Handle null case appropriately
		}
		// $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
	}
	return $output;
}

function user_unread_chat_count($user_id)
{
	$ci = &get_instance();
	$ci->db->select('*')->from('tbl_user_chat');
	$ci->db->where('receiver_user_id', $user_id);
	$ci->db->where('is_read', 'no');

	$qry = $ci->db->get();

	return  $qry->num_rows();
}
function getDaysBetween2Dates($startDate, $endDate)
{
	$interval = 0;
	if (($startDate) && ($endDate) && $startDate!='' && $endDate!='') {
		$endDate = date('Y-m-d', @strtotime($endDate . ' +1 day'));
		$date1 = new \DateTime($endDate);
		$date2 = new \DateTime($startDate);
		$interval = $date2->diff($date1)->format("%r%a");
	}
	return $interval;
}
// function getStatusColor($status = "")
// {
// 	switch ($status) {
// 		case 'ontime':
// 			$color = "#546de4";
// 			// $color = "#a7a7a7";
// 			break;
// 		case 'notstart':
// 			$color = "#a7a7a7";
// 			// $color = "#546de4";
// 			break;
// 		case 'delayed':
// 			$color = "#fa6f57";
// 			break;
// 		case 'completed':
// 			$color = "#8eb15a";
// 			break;
// 		default:
// 		case 'ontime':
// 			$color = "#a7a7a7";
// 			break;
// 	}
// 	return $color;
// }
function getStatusColor($status = ""){
	switch ($status) {
		case 'ontime':
			$color = "#86c1ffff";
			break;
		case 'notstart':
			$color = "#c1c1c1";
			break;
		case 'delayed':
			$color = "#ffa3ac";
			break;
		case 'completed':
			$color = "#d3ee67";
			break;
		default:
		case 'ontime':
			$color = "#86c1ffff";
			break;
	}
	return $color;
}
function getStatusColorPer($status = "")
{
	switch ($status) {
		case '0_10P':
			$color = "#fa6f57";
			break;
		case '11_20P':
			$color = "#de703c";
			break;
		case '21_30P':
			$color = "#fbb040";
			break;
		case '31_40P':
			$color = "#506f86";
			break;
		case '41_50P':
			$color = "#2f3c4f";
			break;
		case '51_60P':
			$color = "#546de4";
			break;
		case '61_70P':
			$color = "#a7a7a7";
			break;
		case '71_80P':
			$color = "#184d47";
			break;
		case '81_90P':
			$color = "#00587a";
			break;
		case '91_100P':
			$color = "#cdac81";
			break;
		default:
		case 'ontime':
			$color = "#a42838";
			break;
	}
	return $color;
}
function getStatusColorModified($status = "")
{
	switch ($status) {
		case 'LAST24':
			$color = "#543884";
			break;
		case 'LAST7':
			$color = "#29142c";
			break;
		case 'LAST15':
			$color = "#f67c31";
			break;
		case 'LAST30':
			$color = "#fba968";
			break;
		case 'LAST30PLUS':
			$color = "#f67c31";
			break;
		default:
		case 'ontime':
			$color = "#e3bec6";
			break;
	}
	return $color;
}
function lastModifiedInDay($startDate, $endDate)
{
	$date1 = new \DateTime($endDate);
	$date2 = new \DateTime($startDate);
	$interval = $date2->diff($date1)->format("%r%a");
	return $interval;
}


function getStatusColorDelayed($status = "")
{
	switch ($status) {
		case '1_5D':
			$color = "#fba968";
			break;
		case '6_10D':
			$color = "#543884";
			break;
		case '11_20D':
			$color = "#f67c31";
			break;
		case '21_30D':
			$color = "#a42838";
			break;
		case '30_PLUSD':
			$color = "#29142c";
			break;
			// default:
			// 	case 'ontime':
			// 	$color = "# 546de4";
			// 	break;
	}
	return $color;
}


/// user role helper


function userAccess($pageName)
{
	## role = 1 - Consulting Agency
	## role = 2 - Implementation Agency
	## role = 3 - Governing Agency   [master_all, add_edit_agency, add_edit_project, add_edit_user, tts_all, create_assign_task, manage_assign_task]
	$role3 = array('master_all', 'add_edit_agency', 'add_edit_project', 'add_edit_user', 'tts_all', 'create_assign_task', 'manage_assign_task');
	$role2 = array('master_all', 'add_edit_user');
	$role1 = array('master_all', 'add_edit_user');
	$CI = &get_instance();
	$cv_user_id = $CI->session->userdata('cv_user_id');
	$cv_agency_id = $CI->session->userdata('cv_agency_id');
	$agencyDetail = $CI->CommonMdl->getRow('tbl_agency', 'agency_name, agency_role_id', array('agency_id' => $cv_agency_id));
	if (!empty($agencyDetail)) {
		$role = $agencyDetail->agency_role_id;
		$allowPageArr = array();
		if ($role == 1) {
			$allowPageArr = $role1;
		}
		if ($role == 2) {
			$allowPageArr = $role2;
		}
		if ($role == 3) {
			$allowPageArr = $role3;
		}
		if ($role == 4) {
			$allowPageArr = $role3;
		}
		if (in_array($pageName, $allowPageArr)) {
			return true;
		} else {
			return false;
		}
	} else {
		return false;
	}
}

function isUserLoggedIn()
{
	$current_date = date('Y-m-d H:i:s');
	$ci = &get_instance();
	$data['user'] = $ci->session->userdata();
	$cond = array('user_id' => $data['user']['cv_user_id']);
	$userdata = $ci->CommonMdl->getRow('tbl_user', '*', $cond);

	$currentTime = @strtotime($current_date);

	$loginTime = @strtotime($userdata->login_time);
	$diffrenceInMinutes = ($currentTime - $loginTime) / 60;

	if ($diffrenceInMinutes > 5) {
		$ci->CommonMdl->updateData(['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'], ['user_id' => $userdata->user_id], 'tbl_user');
	}
}

// function taskSnapshot($task, $type = "")
// {
// 	$current_date = date('Y-m-d');
// 	$ci = &get_instance();
// 	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', '*', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
// 	//print_data($subTasks);
// 	if (!empty($subTasks)) {
// 		$activityData['completed'] = [];
// 		$activityData['delayed'] = [];
// 		$activityData['notstart'] = [];
// 		$activityData['ontime'] = [];
// 		$totalWeightageActivityProgress = 0;
// 		$totalWeightageActivityProgressRequired = 0;
// 		$total_activites_days = 0;
// 		$maxDelayedBy = 0;
// 		$maxUpdatedOn = 0;
// 		$isCriticalDelay = 0;
// 		$criticalActivityTitle = "";
// 		$cost_allocated = 0;
// 		$expenditure_incurred = 0;
// 		$data['url'] = "dashboard/taskreporting/" . $type;
// 		//$subTasksData = taskSnapshot($subTasks->project_task_id, $type);
// 		foreach ($subTasks as $key => $task) {
// 			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
// 		}
// 		foreach ($subTasks as $key => $task) {
// 			$taskData = taskSnapshot($task, $type);
// 			$cost_allocated = $cost_allocated + $taskData['cost_allocated'];
// 			$expenditure_incurred = $expenditure_incurred + $taskData['expenditure_incurred'];
// 			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
// 				$maxUpdatedOn = $taskData['maxUpdatedOn'];
// 			}
// 			if ($taskData['isCriticalDelay']) {
// 				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
// 				$criticalActivityTitle = $taskData['criticalActivityTitle'];
// 			}
// 			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
// 			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
// 			$task->totalWeightageProgress = $totalWeightageProgress;
// 			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
// 			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
// 			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
// 			if($task->weightage !=''){
// 				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
// 			}else{
// 				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
// 			}
// 			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
// 			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

// 			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

// 			// if(isset($task->weightage) && $task->weightage > 0){
// 			// 	$totalWeightageActivityProgress = number_format(($totalWeightageActivityProgress / 100) * $task->weightage, 2);
// 			// }

// 			## CALCULATION OF REQUIRED %
// 			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;

// 			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
// 			## CALCULATION OF REQUIRED %
// 			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
// 			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
// 			$percentageRequiredInOneDay = 0;
// 			if ($daysDiffWithEndDate) {
// 				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
// 			}

// 			$requiredPercentage = $totalWeightageRequired;
// 			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
// 			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
// 			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;

// 			// if(isset($task->weightage) && $task->weightage > 0){
// 			// 	$totalWeightageActivityProgressRequired = number_format(($totalWeightageActivityProgressRequired / 100) * $task->weightage, 2);
// 			// }
// 			## NEW
// 			$daysDelayedOrBefore = 0;
// 			if ($percentageRequiredInOneDay) {
// 				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
// 			}
// 			$taskDelayedBy = 0;

// 			if ($daysDelayedOrBefore > 0) {
// 				$delayedByLabel = "Approx. Delayed by :";
// 				$taskDelayedBy = $daysDelayedOrBefore;
// 				$unit = " days";

// 				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
// 					$maxDelayedBy = $taskData['maxDelayedBy'];
// 				}

// 			} else {
// 				$delayedByLabel = "Ahead by :";
// 				$taskDelayedBy = $daysDelayedOrBefore * (-1);
// 				$unit = " days";
// 			}
// 			if ($avgWeightageProgress == 100) {
// 				$delayedByLabel = "";
// 				$taskDelayedBy = "";
// 				$unit = "";
// 			}
// 			$task->avgWeightageProgress = $avgWeightageProgress;
// 			$task->diffrenceInProgress = $diffrenceInProgress;
// 			$task->taskDelayedBy = $taskDelayedBy;
// 			## CALCULATION OF REQUIRED %

// 			## STATUS OF TASK
// 			$current_date = date('Y-m-d');

// 			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
// 				$currentTaskStatus = "delayed";
// 				$color = getStatusColor("delayed");
// 				array_push($activityData['delayed'], $task);
// 			} else if ($avgWeightageProgress == 100) {
// 				$currentTaskStatus = "completed";
// 				$color = getStatusColor("completed");
// 				array_push($activityData['completed'], $task);
// 			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
// 				$currentTaskStatus = "delayed";
// 				$color = getStatusColor("delayed");
// 				array_push($activityData['delayed'], $task);
// 			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
// 				$currentTaskStatus = "notstart";
// 				$color = getStatusColor("notstart");
// 				array_push($activityData['notstart'], $task);
// 			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
// 				$currentTaskStatus = "ontime";
// 				$color = getStatusColor("ontime");
// 				array_push($activityData['ontime'], $task);
// 			}

// 			//return $subTasksData;
// 		}

// 		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);
// 		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
// 		$data['total_activites_days'] = $total_activites_days;
// 		$data['child'] = $activityData;

// 		$data['type'] = 'subtask';
// 		$data['childStatusLabel'] = "Subtask Status :";
// 		$data['maxDelayedBy'] = $maxDelayedBy;
// 		$data['maxUpdatedOn'] = $maxUpdatedOn;
// 		$data['isCriticalDelay'] = $isCriticalDelay;
// 		$data['criticalActivityTitle'] = $criticalActivityTitle;
// 		$data['cost_allocated'] = $cost_allocated;
// 		$data['expenditure_incurred'] = $expenditure_incurred;

// 		return $data;
// 	} else {

// 		$activityData['completed'] = [];
// 		$activityData['delayed'] = [];
// 		$activityData['notstart'] = [];
// 		$activityData['ontime'] = [];
// 		$cost_allocated = 0;
// 		$expenditure_incurred = 0;
// 		$totalWeightageActivityProgress = 0;
// 		$totalWeightageActivityProgressRequired = 0;
// 		$total_activites_days = 0;
// 		$maxUpdatedOn = 0;
// 		$isCriticalDelay = 0;
// 		$criticalActivityTitle = "";
// 		$activities = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no'));
// 		if (!empty($activities)) {
// 			$maxDelayedBy = 0;
// 			foreach ($activities as $key => $activity) {

// 				$total_activites_days = $total_activites_days +  getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

// 			}
// 			foreach ($activities as $key => $activity) {
// 				$cost_allocated = ($cost_allocated + $activity->cost_allocated);
// 				$expenditure_incurred = ($expenditure_incurred + $activity->expenditure_incurred);
// 				if (@strtotime($activity->updated_on) > $maxUpdatedOn) {
// 					$maxUpdatedOn = @strtotime($activity->updated_on);
// 				}
// 				## ACTIVITY
// 				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

// 				// if (($activity->weightage==0) || ($activity->weightage != 0 && $activity->weightage!=NULL && $activity->weightage!='')) {
// 				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {

// 					$weightageActivity = $activity->weightage;

// 				} else if($total_activites_days != 0){

// 					$weightageActivity = ($daysToCompleteActivity / $total_activites_days);

// 				}else{

// 					$weightageActivity = 0;


// 				}


// 				// if ($total_activites_days != 0) {

// 				// 	$weightageActivity = ($daysToCompleteActivity / $total_activites_days);

// 				// } else {

// 				// 	$weightageActivity = 0;

// 				// }

// 				// $weightageActivityProgress = number_format(( $activity->activity_progress * $weightageActivity ) / 100, 2);

// 				// $weightageActivityProgress = number_format( $activity->activity_progress * $weightageActivity );

// 				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {
// 					$weightageActivityProgress = number_format(( $activity->activity_progress * $weightageActivity ) / 100, 2);
// 				} else if($total_activites_days != 0){
// 					$weightageActivityProgress = number_format( $activity->activity_progress * $weightageActivity );
// 				}else{
// 					$weightageActivityProgress = number_format( $activity->activity_progress);
// 				}


// 				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

// 				// if(isset($activity->weightage)  && $activity->weightage != ''){
// 				// 		$totalWeightageActivityProgress = number_format(($totalWeightageActivityProgress / 100) * $activity->weightage, 2);
// 				// }

// 				## CALCULATION OF REQUIRED %
// 				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
// 				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
// 				$percentageRequiredInOneDay = 0;
// 				if ($daysDiffWithEndDate) {
// 					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
// 				}
// 				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

// 				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

// 				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
// 				$activity->requiredPercentage = $requiredPercentage;

// 				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
// 				$daysDelayedOrBefore = 0;
// 				if ($percentageRequiredInOneDay) {
// 					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
// 				}
// 				$taskDelayedBy = 0;
// 				## CALCULATION OF REQUIRED %
// 				if ($daysDelayedOrBefore > 0) {
// 					$delayedByLabel = "Delayed by :";
// 					$taskDelayedBy = $daysDelayedOrBefore;
// 					$unit = " days";
// 					if ($activity->activity_critical == "yes" && $activity->activity_progress != 100) {
// 						$isCriticalDelay = $isCriticalDelay + 1;
// 						$criticalActivityTitle = $activity->activity_title;
// 					}

// 					if (@strtotime($activity->activity_end_date) < @strtotime(date('Y-m-d'))) {
// 						if ($maxDelayedBy < @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
// 							$maxDelayedBy = @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
// 						}
// 					} else {
// 						if ($maxDelayedBy < @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
// 							$maxDelayedBy = @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
// 						}
// 					}
// 				} else {
// 					$delayedByLabel = "Ahead by :";
// 					$taskDelayedBy = $daysDelayedOrBefore * (-1);
// 					$unit = " days";
// 				}
// 				if ($activity->activity_progress == 100) {
// 					$delayedByLabel = "Completed On :";
// 					$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
// 					$unit = "";
// 				}


// 				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {

// 					$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ) /100 );

// 				} else if($total_activites_days != 0){

// 					$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ));
// 				}

// 				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ) /100 );
// 				// if(isset($task->weightage) && $task->weightage > 0){
// 					// 	$totalWeightageActivityProgressRequired = number_format(($totalWeightageActivityProgressRequired / 100) * $task->weightage, 2);
// 				// }

// 				$activity->delayedByLabel = $delayedByLabel;
// 				$activity->taskDelayedBy = $taskDelayedBy;
// 				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
// 					$activity->status = "delayed";
// 					$activity->color = getStatusColor("delayed");
// 					array_push($activityData['delayed'], $activity);
// 				} else if ($activity->activity_progress == 100) {
// 					$activity->status = "completed";
// 					$activity->color = getStatusColor("completed");
// 					array_push($activityData['completed'], $activity);
// 				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
// 					$activity->status = "delayed";
// 					$activity->color = getStatusColor("delayed");
// 					array_push($activityData['delayed'], $activity);
// 				} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
// 					$activity->status = "notstart";
// 					$delayedByLabel = "";
// 					$taskDelayedBy = "";
// 					$unit = "";
// 					$activity->color = getStatusColor("notstart");
// 					array_push($activityData['notstart'], $activity);
// 				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
// 					$activity->status = "ontime";
// 					$activity->color = getStatusColor("ontime");
// 					array_push($activityData['ontime'], $activity);
// 				}
// 			}
// 			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);


// 			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
// 			$data['total_activites_days'] = $total_activites_days;
// 			$data['child'] = $activityData;
// 			$data['type'] = 'Activity';
// 			$data['url'] = "dashboard/activityreport/" . $type;
// 			$data['childStatusLabel'] = "Activity Status";
// 			$data['maxDelayedBy'] = $maxDelayedBy;
// 			$data['maxUpdatedOn'] = $maxUpdatedOn;
// 			$data['isCriticalDelay'] = $isCriticalDelay;
// 			$data['criticalActivityTitle'] = $criticalActivityTitle;
// 			$data['cost_allocated'] = $cost_allocated;
// 			$data['expenditure_incurred'] = $expenditure_incurred;
// 			//echo date('Y-m-d', $maxDelayedBy);exit;
// 			return $data;
// 		} else {
// 			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
// 			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
// 			$data['total_activites_days'] = $total_activites_days;
// 			$data['child'] = $activityData;
// 			$data['type'] = 'Activity';
// 			$data['url'] = 0;
// 			$data['childStatusLabel'] = "Activity Status: ";
// 			$data['maxDelayedBy'] = 0;
// 			$data['maxUpdatedOn'] = $maxUpdatedOn;
// 			$data['isCriticalDelay'] = 0;
// 			$data['criticalActivityTitle'] = '';
// 			$data['cost_allocated'] = $cost_allocated;
// 			$data['expenditure_incurred'] = $expenditure_incurred;
// 			return $data;
// 		}
// 	}
// }

function taskSnapshot($task, $type = "")
{
	$current_date = date('Y-m-d');
	$ci = &get_instance();
	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', '*', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
	//print_data($subTasks);
	if (!empty($subTasks)) {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		$cost_allocated = 0;
		$expenditure_incurred = 0;
		$data['url'] = "dashboard/taskreporting/" . $type;
		//$subTasksData = taskSnapshot($subTasks->project_task_id, $type);
		foreach ($subTasks as $key => $task) {
			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($subTasks as $key => $task) {
			$taskData = taskSnapshot($task, $type);
			$cost_allocated = $cost_allocated + $taskData['cost_allocated'];
			$expenditure_incurred = $expenditure_incurred + $taskData['expenditure_incurred'];
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			// if(isset($task->weightage) && $task->weightage > 0){
			// 	$totalWeightageActivityProgress = number_format(($totalWeightageActivityProgress / 100) * $task->weightage, 2);
			// }

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;

			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;

			if($totalWeightageActivityProgressRequired > 100){
				$totalWeightageActivityProgressRequired = 100;
			}

			// if(isset($task->weightage) && $task->weightage > 0){
			// 	$totalWeightageActivityProgressRequired = number_format(($totalWeightageActivityProgressRequired / 100) * $task->weightage, 2);
			// }
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";

				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}

			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			$current_date = date('Y-m-d');

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}

			//return $subTasksData;
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Subtask Status :";
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		$data['cost_allocated'] = $cost_allocated;
		$data['expenditure_incurred'] = $expenditure_incurred;

		return $data;
	} else {

		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$cost_allocated = 0;
		$expenditure_incurred = 0;
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		$activities = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no'));
		if (!empty($activities)) {
			$maxDelayedBy = 0;
			$allActivityDone = 1;
			foreach ($activities as $key => $activity) {
				if($activity->activity_progress < 100){
					$allActivityDone = 0;
				}

				$total_activites_days = $total_activites_days +  getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				
			}
			foreach ($activities as $key => $activity) {
				$cost_allocated = ($cost_allocated + $activity->cost_allocated);
				$expenditure_incurred = ($expenditure_incurred + $activity->expenditure_incurred);
				if (@strtotime($activity->updated_on) > $maxUpdatedOn) {
					$maxUpdatedOn = @strtotime($activity->updated_on);
				}
				## ACTIVITY
				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);

				// if (($activity->weightage==0) || ($activity->weightage != 0 && $activity->weightage!=NULL && $activity->weightage!='')) {
				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {

					$weightageActivity = $activity->weightage;

				} else if($total_activites_days != 0){

					$weightageActivity = ($daysToCompleteActivity / $total_activites_days);

				}else{

					$weightageActivity = 0;
					

				}
				

				// if ($total_activites_days != 0) {

				// 	$weightageActivity = ($daysToCompleteActivity / $total_activites_days);

				// } else {

				// 	$weightageActivity = 0;

				// }

				// $weightageActivityProgress = number_format(( $activity->activity_progress * $weightageActivity ) / 100, 2);

				// $weightageActivityProgress = number_format( $activity->activity_progress * $weightageActivity );

				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {
					$weightageActivityProgress = number_format(( $activity->activity_progress * $weightageActivity ) / 100, 2);
				} else if($total_activites_days != 0){
					$weightageActivityProgress = number_format( $activity->activity_progress * $weightageActivity );
				}else{
					$weightageActivityProgress = number_format( $activity->activity_progress);
				}


				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

				// if(isset($activity->weightage)  && $activity->weightage != ''){
				// 		$totalWeightageActivityProgress = number_format(($totalWeightageActivityProgress / 100) * $activity->weightage, 2);
				// }

				## CALCULATION OF REQUIRED %
				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d'));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;

				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					if ($activity->activity_critical == "yes" && $activity->activity_progress != 100) {
						$isCriticalDelay = $isCriticalDelay + 1;
						$criticalActivityTitle = $activity->activity_title;
					}

					if (@strtotime($activity->activity_end_date) < @strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
				}
				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
					$unit = "";
				}


				if ($activity->weightage >= 0 && $activity->weightage!=NULL && $activity->weightage!='NULL' ) {

					$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ) /100 );

				} else if($total_activites_days != 0){
					
					$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ));
				}

				// $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ( ( $activity->requiredPercentage * $weightageActivity ) /100 );
				// if(isset($task->weightage) && $task->weightage > 0){
					// 	$totalWeightageActivityProgressRequired = number_format(($totalWeightageActivityProgressRequired / 100) * $task->weightage, 2);
				// }

				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					array_push($activityData['ontime'], $activity);
				}
			}

			if($allActivityDone ==1 ){
				$data['totalWeightageActivityProgress'] = 100;
			}else{
				$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress);
			}

			if($totalWeightageActivityProgressRequired > 100){
				$totalWeightageActivityProgressRequired = 100;
			}


			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = "dashboard/activityreport/" . $type;
			$data['childStatusLabel'] = "Activity Status";
			$data['maxDelayedBy'] = $maxDelayedBy;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = $isCriticalDelay;
			$data['criticalActivityTitle'] = $criticalActivityTitle;
			$data['cost_allocated'] = $cost_allocated;
			$data['expenditure_incurred'] = $expenditure_incurred;
			//echo date('Y-m-d', $maxDelayedBy);exit;
			return $data;
		} else {
			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = 0;
			$data['childStatusLabel'] = "Activity Status: ";
			$data['maxDelayedBy'] = 0;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = 0;
			$data['criticalActivityTitle'] = '';
			$data['cost_allocated'] = $cost_allocated;
			$data['expenditure_incurred'] = $expenditure_incurred;
			return $data;
		}
	}
}

function userPermission($page_action)
{
	$permissionArr = array();
	$CI = &get_instance();
	$cv_user_id = $CI->session->userdata('cv_user_id');
	$permData = $CI->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $cv_user_id));
	if (!empty($permData)) {
		if ($permData->add_task == 1) array_push($permissionArr, "add_task");
		if ($permData->edit_task == 1) array_push($permissionArr, "edit_task");
		if ($permData->delete_task == 1) array_push($permissionArr, "delete_task");
		if ($permData->add_activity == 1) array_push($permissionArr, "add_activity");
		if ($permData->edit_activity == 1) array_push($permissionArr, "edit_activity");
		if ($permData->delete_activity == 1) array_push($permissionArr, "delete_activity");
		if ($permData->decrease_progress == 1) array_push($permissionArr, "decrease_progress");
		if ($permData->increase_progress == 1) array_push($permissionArr, "increase_progress");
		if ($permData->add_agency == 1) array_push($permissionArr, "add_agency");
		if ($permData->update_agency == 1) array_push($permissionArr, "update_agency");
		if ($permData->delete_agency == 1) array_push($permissionArr, "delete_agency");
		if ($permData->add_project == 1) array_push($permissionArr, "add_project");
		if ($permData->update_project == 1) array_push($permissionArr, "update_project");
		if ($permData->delete_project == 1) array_push($permissionArr, "delete_project");
		if ($permData->add_user == 1) array_push($permissionArr, "add_user");
		if ($permData->update_user == 1) array_push($permissionArr, "update_user");
		if ($permData->delete_user == 1) array_push($permissionArr, "delete_user");
		if ($permData->add_stage == 1) array_push($permissionArr, "add_stage");
		if ($permData->update_stage == 1) array_push($permissionArr, "update_stage");
		if ($permData->add_category == 1) array_push($permissionArr, "add_category");
		if ($permData->update_category == 1) array_push($permissionArr, "update_category");
		if ($permData->delete_category == 1) array_push($permissionArr, "delete_category");
		if ($permData->create_tts_task == 1) array_push($permissionArr, "create_tts_task");
		if ($permData->update_tts_task == 1) array_push($permissionArr, "update_tts_task");
		if ($permData->delete_tts_task == 1) array_push($permissionArr, "delete_tts_task");
		if ($permData->add_update_milestone == 1) array_push($permissionArr, "add_update_milestone");
		if ($permData->add_update_invoice == 1) array_push($permissionArr, "add_update_invoice");
		if ($permData->approve_reject_invoice == 1) array_push($permissionArr, "approve_reject_invoice");
		if ($permData->add_tp_qa_plan == 1) array_push($permissionArr, "add_tp_qa_plan");
		if ($permData->edit_tp_qa_plan == 1) array_push($permissionArr, "edit_tp_qa_plan");
		if ($permData->delete_tp_qa_plan == 1) array_push($permissionArr, "delete_tp_qa_plan");
		if ($permData->add_tp_qa_category == 1) array_push($permissionArr, "add_tp_qa_category");
		if ($permData->add_tp_qa_map_project_cat == 1) array_push($permissionArr, "add_tp_qa_map_project_cat");
		if ($permData->add_tpi == 1) array_push($permissionArr, "add_tpi");
		if ($permData->edit_tpi == 1) array_push($permissionArr, "edit_tpi");
		if ($permData->delete_tpi == 1) array_push($permissionArr, "delete_tpi");
		if ($permData->add_dms == 1) array_push($permissionArr, "add_dms");
		if ($permData->view_dms == 1) array_push($permissionArr, "view_dms");
		if ($permData->tts_admin == 1) array_push($permissionArr, "tts_admin");
		if ($permData->view_default_kml	 == 1) array_push($permissionArr, "view_default_kml");
		if ($permData->add_default_kml	 == 1) array_push($permissionArr, "add_default_kml");
		if ($permData->edit_default_kml == 1) array_push($permissionArr, "edit_default_kml");
		if ($permData->delete_default_kml == 1) array_push($permissionArr, "delete_default_kml");
		if ($permData->add_kml_category == 1) array_push($permissionArr, "add_kml_category");
		if ($permData->edit_kml_category == 1) array_push($permissionArr, "edit_kml_category");
		if ($permData->delete_kml_category == 1) array_push($permissionArr, "delete_kml_category");
		if ($permData->project_list == 1) array_push($permissionArr, "project_list");

		if ($permData->add_bhumipoojan == 1) array_push($permissionArr, "add_bhumipoojan");
		if ($permData->edit_bhumipoojan == 1) array_push($permissionArr, "edit_bhumipoojan");
		if ($permData->delete_bhumipoojan == 1) array_push($permissionArr, "delete_bhumipoojan");

		if ($permData->add_review_remark == 1) array_push($permissionArr, "add_review_remark");
		if ($permData->edit_review_remark == 1) array_push($permissionArr, "edit_review_remark");
		if ($permData->delete_review_remark == 1) array_push($permissionArr, "delete_review_remark");

		if ($permData->scn_menu == 1) array_push($permissionArr, "scn_menu");
		if ($permData->add_scn == 1) array_push($permissionArr, "add_scn");
		if ($permData->edit_scn == 1) array_push($permissionArr, "edit_scn");
		if ($permData->delete_scn == 1) array_push($permissionArr, "delete_scn");


		if ($permData->invoice_dashboard == 1) array_push($permissionArr, "invoice_dashboard");
		if ($permData->add_invoice == 1) array_push($permissionArr, "add_invoice");
		if ($permData->edit_invoice == 1) array_push($permissionArr, "edit_invoice");
		if ($permData->process_invoice == 1) array_push($permissionArr, "process_invoice");
		if ($permData->delete_invoice == 1) array_push($permissionArr, "delete_invoice");

		if ($permData->action_taken_inspection_review == 1) array_push($permissionArr, "action_taken_inspection_review");

	}
	if (in_array($page_action, $permissionArr)) {
		return true;
	} else {
		return false;
	}
}

function userPermissionForAtsTask($tts_task_id, $page_action)
{
	$CI = &get_instance();
	if (userPermission($page_action)) {
		$ttsData = $CI->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $tts_task_id));
		if (!empty($ttsData)) {
			$ttsData->tts_task_assigned_to;
			if ($CI->session->userdata('cv_user_id') != $ttsData->tts_task_assigned_to) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	} else {
		return false;
	}
}
// get all current user access menus list ----------------
function userPermissionAllMenue()
{
	$permissionArr = array();
	$CI = &get_instance();
	$cv_user_id = $CI->session->userdata('cv_user_id');
	$permData = $CI->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $cv_user_id));
	return $permData;
}

function getAgencyNameByUserId($user_id){
	$CI = &get_instance();
	$CI->db->select('tbl_agency.agency_name');
	$CI->db->from('tbl_agency');
	$CI->db->join('tbl_user', 'tbl_agency.agency_id = tbl_user.agency_id');
	$CI->db->where('tbl_user.user_id', $user_id);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($user_id)){
		return $result[0]->agency_name;
	}else{
		return '';
	}
}

function getDesignationNameById($id){
	$CI = &get_instance();
	$CI->db->select('tbl_user_designation.designation_name,tbl_user_designation.gift_level');
	$CI->db->from('tbl_user_designation');
	$CI->db->where('tbl_user_designation.id', $id);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($user_id)){
		return $result[0]->designation_name. '( Level '.$result[0]->gift_level.')';
	}else{
		return '';
	}
}

function getAgencyNameById($id){
	$CI = &get_instance();
	$CI->db->select('tbl_agency.agency_name');
	$CI->db->from('tbl_agency');
	$CI->db->where('tbl_agency.agency_id', $id);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($id)){
		return $result[0]->agency_name;
	}else{
		return '';
	}
}

function projectSnapshot($project, $type = "", $status = "", $taskIds = ''){
	$ci = &get_instance();
	$stages = $ci->CommonMdl->getMappedStage($project->project_id);
	$finalData = [];
	foreach ($stages as $key => $stage) {
		$condTrack = ['project_id' => $project->project_id, 'project_stage_id' => $stage->project_stage_id];
		$tracks = $ci->CommonMdl->getResult('tbl_project_track', '*', $condTrack);
		if (!empty($tracks)) {
			$data['stage_id'] = $stage->project_stage_id;
			$data['stage_title'] = $stage->stage_name;
			$data['tracks'] = 1;
			$data['tracksTimelinedata'] = [];
			foreach ($tracks as $key => $track) {
				$trackData['track_id'] = $track->project_track_id;
				$trackData['track_title'] = $track->project_track_title;
				$cond = ['project_id' => $project->project_id, 'project_track_id' => $track->project_track_id,  'task_delete_status' => 'no', 'project_task_parent_id' => 0];
				$trackData['timelines'] = projectSnapshotCalculation($cond, $type, $status, $taskIds);
				if (!empty($trackData['timelines'])) {
					array_push($data['tracksTimelinedata'], $trackData);
				}
			}
		} else {
			$data['stage_id'] = $stage->project_stage_id;
			$data['stage_title'] = $stage->stage_name;
			$data['tracks'] = 0;
			$cond = ['project_id' => $project->project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => 0, 'project_stage_id' => $stage->project_stage_id];
			$data['timelines'] = projectSnapshotCalculation($cond, $type, $status, $taskIds);
		}
		if ($data['tracks'] == 0) {
			if (!empty($data['timelines'])) {
				array_push($finalData, $data);
			}
		} else {
			array_push($finalData, $data);
		}
	}
	return $finalData;
}

function projectSnapshotCalculation($cond, $type, $status, $taskIdsToKeep){
	$ci = &get_instance();
	$tasks = $ci->CommonMdl->getResult('tbl_project_task', '*', $cond);

	$taskList = [];
	$total_activites_days=0;


	foreach ($tasks as $key => $task) {
		$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
	}

	foreach ($tasks as $key => $id) {
		if ($taskIdsToKeep != "") {
			if (!in_array($id->project_task_id, $taskIdsToKeep)) {
				continue;
			}
		}

		$id = $id->project_task_id;
		$_SESSION['task_ids'] = array();
		$childids = $ci->CustomMdl->all_sub_tasks_ids($id);
		$ids = '(' . implode(',', $childids) . ')';

		$sql = "SELECT MIN(actual_start_date) as expected_start_date ,MAX(activity_completed_on) as completed_date  FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_task_id IN " . $ids;
		$records = $ci->CustomMdl->rawQuery($sql);

        $projectRow = $records[0] ?? [];
		$expectedStartDateRaw = $projectRow['expected_start_date'] ?? '';
        $expectedStartDateValue = formatProjectDate($expectedStartDateRaw); // Output: 27-02-2026

		$task = $ci->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $id, 'task_delete_status' => 'no'));

		// $taskChild = $ci->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));

		$taskChild = $ci->CommonMdl->getResult('tbl_project_task', 'project_task_id', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'),array('col_name'=>'sort_order','order'=>'asc'));

		$childIds = [];
		foreach ($taskChild as $key => $child) {
			array_push($childIds, $child->project_task_id);
		}
		$taskData = taskSnapshot($task);

		$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);

		$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);

		$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

		if($task->weightage !=''){
			$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
		}else{
			$weightageActivity = ($daysToCompleteActivity / $total_activites_days);

		}

		$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;

		$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;

		$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

		$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
		$percentageRequiredInOneDay = 0;
		if ($daysDiffWithEndDate) {
			$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
		}

		$requiredPercentage = $totalWeightageRequired;
		$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
		$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);

		$daysDelayedOrBefore = 0;
		if ($percentageRequiredInOneDay) {
			$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
		}
		$taskDelayedBy = 0;

		if ($daysDelayedOrBefore > 0) {
			$delayedByLabel = "Approx. Delayed by :";
			$taskDelayedBy = $daysDelayedOrBefore;
			$unit = " days<br/>";

			if ($taskData['maxDelayedBy'] == 0) {
				$expectedEndDateLabel = "Expected End Date :";
				$expectedEndDateValue = Date('M j, Y', @strtotime($task->task_end_date . ' + ' . $taskDelayedBy . ' days')) . "<br/>";
			} else {

				$expectedEndDateLabel = "Expected End Date :";
				if (@strtotime($task->task_end_date) < $taskData['maxDelayedBy']) {
					$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy']) . "<br/>";
				} else {
					$expectedEndDateValue = Date('M j, Y', @strtotime($task->task_end_date)) . "<br/>";
				}
			}
		} else {
			$delayedByLabel = "Ahead by :";
			$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
			$unit = " days<br/>";
			$expectedEndDateLabel = "Expected End Date :";
			//echo $taskDelayedBy;exit;
			$expectedEndDateValue = Date('M j, Y', @strtotime($task->task_end_date . ' - ' . $taskDelayedBy . '  days')) . "<br/>";
		}

		if ($avgWeightageProgress == 100) {
			// $delayedByLabel = "Completed On :";
			// $taskDelayedBy = date('Y-m-d', $task->completed_date);
			$delayedByLabel = "";
			$taskDelayedBy = "";
			$unit = "";
			$expectedEndDateLabel = "";
			$expectedEndDateValue = "";
		}
		## CALCULATION OF REQUIRED %

		## STATUS OF TASK
		$current_date = date('Y-m-d');

		if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
		} else if ($avgWeightageProgress == 100) {
			$currentTaskStatus = "completed";
			$color = getStatusColor("completed");
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
		} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
			$currentTaskStatus = "notstart";
			$color = getStatusColor("notstart");
			// $expectedEndDateLabel = "Expected End Date : ";
			// $expectedEndDateValue = Date('M j, Y', @strtotime($task->task_end_date))."<br/>";
			$expectedEndDateValue = "";
			$expectedEndDateLabel = "";
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
			$currentTaskStatus = "ontime";
			$color = getStatusColor("ontime");
		}
		// $avgWeightageProgress;exit;
		//print_data($taskData);
		## STATUS OF TASK
		$childStatusLabel = $taskData['childStatusLabel'];
		$childType = "";
		$url = $taskData['url'];
		if ($url) {
			//print_data($taskData);
			if ($taskData['type'] == "subtask") {

				$ids =  encrypt(implode(',', $childIds));
				$childType = 'subtask';

				//$url = $url."/".encrypt($ids)."/".$data['graphType'];
			} else {
				$childType = 'activity';
				$ids = $task->project_task_id;
				//$url = $url."/".$task->project_task_id."/".$data['graphType'];
			}
			//echo $url;exit;
		}
		$activityLabel = "Activity";
		if ($taskData['isCriticalDelay'] > 1) {
			$activityLabel = "Activities";
		}
		if ($currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {

			$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
		} else if ($taskData['isCriticalDelay']) {
			//print_data($taskData);
			$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
		} else if ($currentTaskStatus == 'delayed') {
			//print_data($taskData);
			$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
		} else {
			$delayReason = "";
		}
		//CHILD TASKS OR ACTIVITY
		$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
		$req_per = str_replace('.00', '', number_format($requiredPercentage, 2, '.', ''));
		$text = "Actual: " . $per . "%  , Required: " . $req_per . "% | Timeline: " . date('M j,Y', @strtotime($task->task_start_date)) . " - " . date('M j,Y', @strtotime($task->task_end_date)) . '';

		$dataArray = array(
			"task_id" => $task->project_task_id,
			"project_id" => $task->project_id,
			"project_task_parent_id" => $task->project_task_parent_id,
			"weightage" => $task->weightage,
			"is_for_review" => $task->is_for_review,
			"is_important" => $task->is_important,
			"track_id" => $task->project_track_id,
			"name" => $task->task_title,
			"task_unit_of_measurement" => $task->task_unit_of_measurement,
			"task_target" => $task->task_target,
			"start" => @strtotime($task->task_start_date) * 1000,
			"end" => @strtotime($task->task_end_date) * 1000,
			"task_start_date" => $task->task_start_date ,
			"task_end_date" =>$task->task_end_date,
			"completed" => $avgWeightageProgress / 100,
			"text" => $text,
			"url" => $url,
			'ids' => $ids,
			'childType' => $childType,
			'lastModified' => ($taskData['maxUpdatedOn']) ? date('M j,Y', $taskData['maxUpdatedOn']) : 'NA',
			'weightageProgress' => round($avgWeightageProgress, 2),
			"actualProgress" => $avgWeightageProgress,
			"requiredPercentage" => $requiredPercentage,
			"diffrenceInProgress" => $diffrenceInProgress,
			"delayedByLabel" => $delayedByLabel,
			"taskDelayedBy" => $taskDelayedBy . $unit,
			"expectedStartDateValue" => $expectedStartDateValue,
			"expectedEndDateLabel" => $expectedEndDateLabel,
			"expectedEndDateValue" => $expectedEndDateValue,
			"delayReason" => $delayReason,
			"status" => $currentTaskStatus,
			"color" => $color,
			"delayedChild" => $taskData['child']['delayed'],
			"completedChild" => $taskData['child']['completed'],
			"ontimeChild" => $taskData['child']['ontime'],
			"notstartedChild" => $taskData['child']['notstart'],
			'child' => $taskData['child'],
			"childStatusLabel" => $childStatusLabel,
			"childStatus" => "Not Started " . count($taskData['child']['notstart']) . ", On Time " . count($taskData['child']['ontime']) . ", Delayed " . count($taskData['child']['delayed']) . ", Completed " . count($taskData['child']['completed']),
			"tts_url" => ($task->project_task_parent_id) ? 0  : base_url('tts/task/createtask?project_id=' . $task->project_id . '&track_id=' . $task->project_track_id . '&task_id=' . $task->project_task_id . '&activity_id=0')
		);
     //  echo "aaa";
	//	print_data($dataArray);

		if ($type == "physical") {
			if ($status == $currentTaskStatus) {
				array_push($taskList, $dataArray);
			} else if ($status == '') {
				array_push($taskList, $dataArray);
			}
		} elseif ($type == "percentage") {
			if ($status == '0_10P') {
				if ($avgWeightageProgress < 11) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '11_20P') {
				if ($avgWeightageProgress >= 11 && $avgWeightageProgress < 20) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '21_30P') {
				if ($avgWeightageProgress >= 21 && $avgWeightageProgress < 30) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '31_40P') {
				if ($avgWeightageProgress >= 31 && $avgWeightageProgress < 40) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '41_50P') {
				if ($avgWeightageProgress >= 41 && $avgWeightageProgress < 50) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '51_60P') {
				if ($avgWeightageProgress >= 51 && $avgWeightageProgress < 60) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '61_70P') {
				if ($avgWeightageProgress >= 61 && $avgWeightageProgress < 70) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '71_80P') {
				if ($avgWeightageProgress >= 71 && $avgWeightageProgress < 80) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '81_90P') {
				if ($avgWeightageProgress >= 81 && $avgWeightageProgress < 90) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '91_100P') {
				if ($avgWeightageProgress >= 91) {
					array_push($taskList, $dataArray);
				}
			}
		} elseif ($type == "delayed") {

			if ($status == '1_5D') {
				if ($taskDelayedBy > 0 && $taskDelayedBy <= 5 && $diffrenceInProgress > 0) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '6_10D') {
				if ($taskDelayedBy > 5 && $taskDelayedBy <= 10 && $diffrenceInProgress > 0) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '11_20D') {
				if ($taskDelayedBy > 10 && $taskDelayedBy <= 20 && $diffrenceInProgress > 0) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '21_30D') {
				if ($taskDelayedBy > 20 && $taskDelayedBy <= 30 && $diffrenceInProgress > 0) {
					array_push($taskList, $dataArray);
				}
			}
			if ($status == '30_PLUSD') {
				if ($taskDelayedBy > 30 && $diffrenceInProgress > 0) {
					array_push($taskList, $dataArray);
				}
			}
		} else {
			array_push($taskList, $dataArray);
		}
		// print_data($taskData);exit;

	}
	return $taskList;
}


function trackProgress($track, $tracks)
{
	$ci = &get_instance();
	## TASK LEVEL PROGRESS ##
	$tasks = $ci->CommonMdl->getResult('tbl_project_task', '*', ['project_track_id' => $track->project_track_id, 'project_task_parent_id' => '0']);

	$activityData['completed'] = [];
	$activityData['delayed'] = [];
	$activityData['notstart'] = [];
	$activityData['ontime'] = [];
	$totalWeightageActivityProgress = 0;
	$totalWeightageActivityProgressRequired = 0;
	$total_activites_days = 0;
	$maxDelayedBy = 0;
	$maxUpdatedOn = 0;
	$start = 0;
	$end = 0;
	$isCriticalDelay = 0;
	$criticalActivityTitle = "";
	foreach ($tasks as $key => $task) {
		$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
	}
	foreach ($tasks as $key => $task) {
		if ($start == 0) {
			$start = $task->task_start_date;
		}
		if (@strtotime($start) > @strtotime($task->task_start_date)) {
			$start = $task->task_start_date;
		}
		if (@strtotime($end) < @strtotime($task->task_end_date)) {
			$end = $task->task_end_date;
		}
		$taskData = taskSnapshot($task);
		if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
			$maxUpdatedOn = $taskData['maxUpdatedOn'];
		}
		if ($taskData['isCriticalDelay']) {
			$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
			$criticalActivityTitle = $taskData['criticalActivityTitle'];
		}
		$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
		$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
		$task->totalWeightageProgress = $totalWeightageProgress;
		$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
		// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
		if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
		$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
		$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

		$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

		## CALCULATION OF REQUIRED %
		$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
		$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
		## CALCULATION OF REQUIRED %
		$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
		$percentageRequiredInOneDay = 0;
		if ($daysDiffWithEndDate) {
			$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
		}

		$requiredPercentage = $totalWeightageRequired;
		$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
		$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
		$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
		## NEW
		$daysDelayedOrBefore = 0;
		if ($percentageRequiredInOneDay) {
			$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
		}
		$taskDelayedBy = 0;

		if ($daysDelayedOrBefore > 0) {
			$delayedByLabel = "Approx. Delayed by :";
			$taskDelayedBy = $daysDelayedOrBefore;
			$unit = " days";
			// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
			if ($maxDelayedBy < $taskData['maxDelayedBy']) {
				$maxDelayedBy = $taskData['maxDelayedBy'];
			}
			// }
		} else {
			$delayedByLabel = "Ahead by :";
			$taskDelayedBy = $daysDelayedOrBefore * (-1);
			$unit = " days";
		}
		if ($avgWeightageProgress == 100) {
			$delayedByLabel = "";
			$taskDelayedBy = "";
			$unit = "";
		}
		$task->avgWeightageProgress = $avgWeightageProgress;
		$task->diffrenceInProgress = $diffrenceInProgress;
		$task->taskDelayedBy = $taskDelayedBy;
		## CALCULATION OF REQUIRED %

		## STATUS OF TASK
		$current_date = date('Y-m-d');

		if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			array_push($activityData['delayed'], $task);
		} else if ($avgWeightageProgress == 100) {
			$currentTaskStatus = "completed";
			$color = getStatusColor("completed");
			array_push($activityData['completed'], $task);
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			array_push($activityData['delayed'], $task);
		} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
			$currentTaskStatus = "notstart";
			$color = getStatusColor("notstart");
			array_push($activityData['notstart'], $task);
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
			$currentTaskStatus = "ontime";
			$color = getStatusColor("ontime");
			array_push($activityData['ontime'], $task);
		}
	}
	$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
	$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
	$data['total_activites_days'] = $total_activites_days;
	$data['child'] = $activityData;

	$data['type'] = 'subtask';
	$data['childStatusLabel'] = "Subtask Status :";
	$data['maxDelayedBy'] = $maxDelayedBy;
	$data['maxUpdatedOn'] = $maxUpdatedOn;
	$data['start'] = $start;
	$data['end'] = $end;
	$data['isCriticalDelay'] = $isCriticalDelay;
	$data['criticalActivityTitle'] = $criticalActivityTitle;
	$track->physicalProgress = $data;
	return $track;
}
function stageProgress($stage, $project)
{
	$ci = &get_instance();

	$tracks = $ci->CommonMdl->getResult('tbl_project_track', '*', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id]);
	//print_data($tracks);
	if (!empty($tracks)) {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_track_id' => $track->project_track_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$total_activites_days = 0;
			}
		}
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_track_id' => $track->project_track_id, 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$trackProgress = (array)trackProgress($track, $tracks);

			$taskData = $trackProgress['physicalProgress'];
			//print_data($taskData['child']['completed']);
			$activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
			$activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
			$activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
			$activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
			//print_data($activityData);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}

			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			//$total_activites_days = $trackProgress['physicalProgress']['total_activites_days'];
			// print_data($trackProgress);
			$sql = "SELECT MIN(task_start_date) as startD, MAX(task_end_date) as endD FROM tbl_project_task WHERE task_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$startD = 0;
				$endD = 0;
				$total_activites_days = 0;
			}

			if ($start == 0) {
				$start = $startD;
			}
			if (@strtotime($start) > @strtotime($startD)) {
				$start = $startD;
			}
			if (@strtotime($end) < @strtotime($endD)) {
				$end = $endD;
			}

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$track->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
			$weightageActivity = ($track->project_track_weighted) ? $track->project_track_weighted / 100 : $track->project_track_weighted;
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($track->totalWeightageProgress) ? $track->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$track->avgWeightageProgress = $avgWeightageProgress;
			$track->diffrenceInProgress = $diffrenceInProgress;
			$track->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			$current_date = date('Y-m-d');

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				//array_push($activityData['completed'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);

			} else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				//array_push($activityData['notstart'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				//array_push($activityData['ontime'], $track);

			}
		}
		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Task Status :";
		$data['child'] = $activityData;
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	} else {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";

		$tasks = $ci->CommonMdl->getResult('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
		foreach ($tasks as $key => $task) {

			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($tasks as $key => $task) {
			if ($start == 0) {
				$start = $task->task_start_date;
			}
			if (@strtotime($start) > @strtotime($task->task_start_date)) {
				$start = $task->task_start_date;
			}
			if (@strtotime($end) < @strtotime($task->task_end_date)) {
				$end = $task->task_end_date;
			}
			$taskData = taskSnapshot($task);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);

			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);

			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}

			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;

			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";

				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}

			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			$current_date = date('Y-m-d');
			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Task Status :";
		$data['child'] = $activityData;
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	}
	//return $dataArray;
}


// function activitySnapshot($activity, $condArr = array())
// {
// 	$activityData = array();
// 	$totalWeightageActivityProgress = 0;
// 	$totalWeightageActivityProgressRequired = 0;
// 	$total_activites_days = 0;
// 	$maxUpdatedOn = 0;
// 	## ACTIVITY
// 	if (!empty($condArr) && $condArr['date_on'] != '') {
// 		$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
// 	} else {
// 		$current_date = date('Y-m-d');
// 	}
// 	//echo $current_date; die;
// 	//$current_date = date('Y-m-d');
// 	$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
// 	## CALCULATION OF REQUIRED %
// 	$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
// 	$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, $current_date);
// 	$percentageRequiredInOneDay = 0;
// 	if ($daysDiffWithEndDate) {
// 		$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
// 	}
// 	$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
// 	$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

// 	$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
// 	$activity->requiredPercentage = $requiredPercentage;

// 	$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
// 	$daysDelayedOrBefore = 0;
// 	if (($percentageRequiredInOneDay > 0) && ($diffrenceInProgress > 0)) {
// 		$daysDelayedOrBefore = number_format(((float)$diffrenceInProgress / (float)$percentageRequiredInOneDay), 2);
// 	}

// 	$activity->activity_progress = number_format($activity->activity_progress, 2);
// 	$activity->requiredPercentage = number_format($requiredPercentage, 2);
// 	$taskDelayedBy = 0;
// 	## CALCULATION OF REQUIRED %
// 	## CALCULATION OF REQUIRED %

// 	if ($daysDelayedOrBefore > 0) {
// 		$delayedByLabel = "Delayed by :";
// 		$taskDelayedBy = $daysDelayedOrBefore;
// 		$unit = " days";
// 	} else {
// 		$daysDelayedOrBefore = ($daysDelayedOrBefore == -0) ? ($daysDelayedOrBefore * -1) : $daysDelayedOrBefore;
// 		$delayedByLabel = "Ahead by :";
// 		$taskDelayedBy = ((int)$daysDelayedOrBefore != 0) ? (int)$daysDelayedOrBefore * (-1) : (int)$daysDelayedOrBefore;
// 		if ($percentageRequiredInOneDay != 0) {
// 			$taskDelayedBy = number_format(abs((float)$diffrenceInProgress / (float)$percentageRequiredInOneDay), 2);
// 		} else {
// 			$taskDelayedBy = 0;
// 		}
// 		$unit = " days";
// 	}
// 	if ($activity->activity_progress == 100) {
// 		$delayedByLabel = "Completed On :";
// 		//$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
// 		$unit = "";
// 	}
// 	if ($percentageRequiredInOneDay != 0) {
// 		$activity->core = $diffrenceInProgress / $percentageRequiredInOneDay;
// 	} else {
// 		$activity->core = 0;
// 	}
// 	$activity->delayedByLabel = $delayedByLabel;
// 	$activity->taskDelayedBy = $taskDelayedBy;
// 	if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
// 		$activity->status = "delayed";
// 		$activity->color = getStatusColor("delayed");
// 		$activityData = $activity;
// 		//array_push($activityData['delayed'], $activity);
// 	} else if ($activity->activity_progress == 100) {
// 		$activity->status = "completed";
// 		$activity->color = getStatusColor("completed");
// 		$activityData = $activity;
// 		//array_push($activityData['completed'], $activity);
// 	} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
// 		$activity->status = "delayed";
// 		$activity->color = getStatusColor("delayed");
// 		$activityData = $activity;
// 		//array_push($activityData['delayed'], $activity);
// 	} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
// 		$activity->status = "notstart";
// 		$delayedByLabel = "";
// 		$taskDelayedBy = "";
// 		$unit = "";
// 		$activity->color = getStatusColor("notstart");
// 		$activityData = $activity;
// 		//array_push($activityData['notstart'], $activity);
// 	} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
// 		$activity->status = "ontime";
// 		$activity->color = getStatusColor("ontime");
// 		$activityData = $activity;
// 		//array_push($activityData['ontime'], $activity);
// 	}
// 	return json_encode($activityData);
// }

function activitySnapshot($activity, $condArr = array())
{
    $activityData = array();

    // --- date helpers ---
    $safeDate = function($d){
        $t = @strtotime($d);
        return $t ? date('Y-m-d', $t) : null;
    };
    $addDays = function($d, $days){
        $t = @strtotime($d);
        if(!$t) return null;
        $days = (int)$days;
        return date('Y-m-d', strtotime(($days >= 0 ? "+$days days" : "$days days"), $t));
    };

    if (!empty($condArr) && !empty($condArr['date_on'])) {
        $current_date = date('Y-m-d', @strtotime($condArr['date_on']));
    } else {
        $current_date = date('Y-m-d');
    }

    $start_planned = $safeDate($activity->activity_start_date ?? null);
    $end_planned   = $safeDate($activity->activity_end_date   ?? null);
    $completed_on  = $safeDate($activity->activity_completed_on ?? null);

    $daysDiffWithEndDate     = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
    $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, $current_date);

    $percentageRequiredInOneDay = 0;
    if ($daysDiffWithEndDate) {
        $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
    }

    $activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;

    $requiredPercentage = round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

    if ($requiredPercentage > 100) $requiredPercentage = 100;
    if ($requiredPercentage < 0)   $requiredPercentage = 0;

    $diffrenceInProgress = round(($requiredPercentage - (float)$activity->activity_progress), 2);

    // slippage lead/lag (days); positive => delayed
    $delayDaysFloat = 0.0;
    if ($percentageRequiredInOneDay > 0) {
        $delayDaysFloat = ($diffrenceInProgress > 0)
            ? ((float)$diffrenceInProgress / (float)$percentageRequiredInOneDay)
            : 0.0;
    }

    $delayDays      = ($delayDaysFloat > 0) ? (float)$delayDaysFloat : 0.0;

    $delayDaysCeil  = ($delayDays > 0) ? (int)ceil($delayDays) : 0;


    // labels as before
    if ($delayDays > 0) {
        $delayedByLabel = "Delayed by :";
        $taskDelayedBy  = number_format($delayDays, 2);
        $unit           = " days";
    } else {
        $delayedByLabel = ($activity->activity_progress == 100) ? "Completed On :" : "Ahead by :";
        // ahead-by days (absolute) only if needed for display
        if ($percentageRequiredInOneDay != 0) {
            $ahead = abs((float)$diffrenceInProgress / (float)$percentageRequiredInOneDay);
            $taskDelayedBy = number_format($ahead, 2);
        } else {
            $taskDelayedBy = 0;
        }
        $unit = ($activity->activity_progress == 100) ? "" : " days";
    }

    // format % strings for output (keep floats above for math)
    $activity->activity_progress  = number_format((float)$activity->activity_progress, 2);
    $activity->requiredPercentage = number_format((float)$requiredPercentage, 2);

    // core (unchanged)
    $activity->core = ($percentageRequiredInOneDay != 0)
        ? ($diffrenceInProgress / $percentageRequiredInOneDay)
        : 0;
    $activity->delayedByLabel = $delayedByLabel;
    $activity->taskDelayedBy  = $taskDelayedBy;
    // ---------- EXPECTED END DATE (new) ----------
    $expected_end_date = null;

    if ((float)$activity->activity_progress >= 100.0) {
        // completed -> use completion date if available
        $expected_end_date = $completed_on ?: $end_planned;
    } else if ($delayDaysCeil > 0 && $end_planned) { // NEED TO UPDATE DATA HERE FOR DELAY IN CURRENT DATE AVLOK
        // delayed -> slip the planned end by the slippage days
        // $expected_end_date = $addDays($end_planned, $delayDaysCeil);//CHANGED THIS ON 20-01-2026 AVLOK
		$expected_end_date = $addDays($current_date, $delayDaysCeil);
    } else {
        // on-time / ahead / not started -> planned end is still the forecast
        $expected_end_date = $end_planned;
    }

    // (Optional) Alternative forecast by actual velocity (commented):
    /*
    if (!$expected_end_date && $start_planned) {
        $daysSoFar = max(1, getDaysBetween2Dates($start_planned, $current_date));
        $actualDaily = max(0.0, (float)$activity->activity_progress) / $daysSoFar; // % per day
        if ($actualDaily > 0) {
            $rem = max(0.0, 100.0 - (float)$activity->activity_progress);
            $etaDays = (int)ceil($rem / $actualDaily);
            $expected_end_date = $addDays($current_date, $etaDays);
        }
    }
    */

    $activity->expected_end_date = $expected_end_date ?: '';


    // ---------- STATUS (as before) ----------
    if ($delayDays > 0 && (float)$activity->activity_progress != 100 && $diffrenceInProgress > 0) {
        $activity->status = "delayed";
        $activity->color  = getStatusColor("delayed");
        $activityData = $activity;
    } else if ((float)$activity->activity_progress == 100) {
        $activity->status = "completed";
        $activity->color  = getStatusColor("completed");
        $activityData = $activity;
    } else if ((float)$activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
        $activity->status = "delayed";
        $activity->color  = getStatusColor("delayed");
        $activityData = $activity;
    } else if ((float)$activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
        $activity->status = "notstart";
        $activity->color  = getStatusColor("notstart");
        // clear label/values in not-started
        $activity->delayedByLabel = "";
        $activity->taskDelayedBy  = "";
        $activityData = $activity;
    } else if ((float)$activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
        $activity->status = "ontime";
        $activity->color  = getStatusColor("ontime");
        $activityData = $activity;
    }
    return json_encode($activityData);
}



function stageProgressLog($stage, $project, $condArr)
{
	$ci = &get_instance();
	$tracks = $ci->CommonMdl->getResult('tbl_project_track', 'project_track_id, project_track_weighted', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id]);
	//print_data($tracks);
	if (!empty($tracks)) {
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', 'project_task_id,task_start_date,task_end_date', ['project_track_id' => $track->project_track_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$total_activites_days = 0;
			}
		}
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', 'project_task_id,task_start_date,task_end_date', ['project_track_id' => $track->project_track_id, 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$trackProgress = (array)trackProgressLog($track, $tracks, $condArr);

			$taskData = $trackProgress['physicalProgress'];
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}

			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			//$total_activites_days = $trackProgress['physicalProgress']['total_activites_days'];
			// print_data($trackProgress);
			$sql = "SELECT MIN(task_start_date) as startD, MAX(task_end_date) as endD FROM tbl_project_task WHERE task_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$startD = 0;
				$endD = 0;
				$total_activites_days = 0;
			}

			if ($start == 0) {
				$start = $startD;
			}
			if (@strtotime($start) > @strtotime($startD)) {
				$start = $startD;
			}
			if (@strtotime($end) < @strtotime($endD)) {
				$end = $endD;
			}

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$track->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
			$weightageActivity = ($track->project_track_weighted) ? $track->project_track_weighted / 100 : $track->project_track_weighted;
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($track->totalWeightageProgress) ? $track->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$track->avgWeightageProgress = $avgWeightageProgress;
			$track->diffrenceInProgress = $diffrenceInProgress;
			$track->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			$current_date = date('Y-m-d');

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				//array_push($activityData['completed'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);

			} else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				//array_push($activityData['notstart'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				//array_push($activityData['ontime'], $track);

			}
		}
		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Subtask Status :";
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	} else {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";

		$tasks = $ci->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_start_date,task_end_date', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
		foreach ($tasks as $key => $task) {

			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($tasks as $key => $task) {
			if ($start == 0) {
				$start = $task->task_start_date;
			}
			if (@strtotime($start) > @strtotime($task->task_start_date)) {
				$start = $task->task_start_date;
			}
			if (@strtotime($end) < @strtotime($task->task_end_date)) {
				$end = $task->task_end_date;
			}
			$taskData = taskSnapshotLog($task, $type = "", $condArr);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			if (!empty($condArr) && $condArr['date_on'] != '') {
				$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
			} else {
				$current_date = date('Y-m-d');
			}


			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Subtask Status :";
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	}
	//return $dataArray;
}

function trackProgressLog($track, $tracks, $condArr)
{
	$ci = &get_instance();
	## TASK LEVEL PROGRESS ##
	$tasks = $ci->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_start_date,task_end_date', ['project_track_id' => $track->project_track_id, 'project_task_parent_id' => '0']);

	$activityData['completed'] = [];
	$activityData['delayed'] = [];
	$activityData['notstart'] = [];
	$activityData['ontime'] = [];
	$totalWeightageActivityProgress = 0;
	$totalWeightageActivityProgressRequired = 0;
	$total_activites_days = 0;
	$maxDelayedBy = 0;
	$maxUpdatedOn = 0;
	$start = 0;
	$end = 0;
	$isCriticalDelay = 0;
	$criticalActivityTitle = "";
	foreach ($tasks as $key => $task) {
		$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
	}
	foreach ($tasks as $key => $task) {
		if ($start == 0) {
			$start = $task->task_start_date;
		}
		if (@strtotime($start) > @strtotime($task->task_start_date)) {
			$start = $task->task_start_date;
		}
		if (@strtotime($end) < @strtotime($task->task_end_date)) {
			$end = $task->task_end_date;
		}
		$taskData = taskSnapshotLog($task, $type = "", $condArr);
		if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
			$maxUpdatedOn = $taskData['maxUpdatedOn'];
		}
		if ($taskData['isCriticalDelay']) {
			$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
			$criticalActivityTitle = $taskData['criticalActivityTitle'];
		}
		$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
		$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
		$task->totalWeightageProgress = $totalWeightageProgress;
		$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
		// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
		if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
		$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
		$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

		$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

		## CALCULATION OF REQUIRED %
		$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
		$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
		## CALCULATION OF REQUIRED %
		$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
		$percentageRequiredInOneDay = 0;
		if ($daysDiffWithEndDate) {
			$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
		}

		$requiredPercentage = $totalWeightageRequired;
		$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
		$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
		$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
		## NEW
		$daysDelayedOrBefore = 0;
		if ($percentageRequiredInOneDay) {
			$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
		}
		$taskDelayedBy = 0;

		if ($daysDelayedOrBefore > 0) {
			$delayedByLabel = "Approx. Delayed by :";
			$taskDelayedBy = $daysDelayedOrBefore;
			$unit = " days";
			// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
			if ($maxDelayedBy < $taskData['maxDelayedBy']) {
				$maxDelayedBy = $taskData['maxDelayedBy'];
			}
			// }
		} else {
			$delayedByLabel = "Ahead by :";
			$taskDelayedBy = $daysDelayedOrBefore * (-1);
			$unit = " days";
		}
		if ($avgWeightageProgress == 100) {
			$delayedByLabel = "";
			$taskDelayedBy = "";
			$unit = "";
		}
		$task->avgWeightageProgress = $avgWeightageProgress;
		$task->diffrenceInProgress = $diffrenceInProgress;
		$task->taskDelayedBy = $taskDelayedBy;
		## CALCULATION OF REQUIRED %

		## STATUS OF TASK
		if (!empty($condArr) && $condArr['date_on'] != '') {
			$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
		} else {
			$current_date = date('Y-m-d');
		}

		if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			array_push($activityData['delayed'], $task);
		} else if ($avgWeightageProgress == 100) {
			$currentTaskStatus = "completed";
			$color = getStatusColor("completed");
			array_push($activityData['completed'], $task);
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			array_push($activityData['delayed'], $task);
		} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
			$currentTaskStatus = "notstart";
			$color = getStatusColor("notstart");
			array_push($activityData['notstart'], $task);
		} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
			$currentTaskStatus = "ontime";
			$color = getStatusColor("ontime");
			array_push($activityData['ontime'], $task);
		}
	}
	$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
	$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
	$data['total_activites_days'] = $total_activites_days;
	$data['child'] = $activityData;

	$data['type'] = 'subtask';
	$data['childStatusLabel'] = "Subtask Status :";
	$data['maxDelayedBy'] = $maxDelayedBy;
	$data['maxUpdatedOn'] = $maxUpdatedOn;
	$data['start'] = $start;
	$data['end'] = $end;
	$data['isCriticalDelay'] = $isCriticalDelay;
	$data['criticalActivityTitle'] = $criticalActivityTitle;
	$track->physicalProgress = $data;
	return $track;
}

function taskSnapshotLog($task, $type, $condArr)
{
	if (!empty($condArr) && $condArr['date_on'] != '') {
		$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
	} else {
		$current_date = date('Y-m-d');
	}
	$ci = &get_instance();
	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_start_date,task_end_date', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
	//print_data($subTasks);
	if (!empty($subTasks)) {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		$data['url'] = "dashboard/taskreporting/" . $type;

		foreach ($subTasks as $key => $task) {
			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($subTasks as $key => $task) {
			$taskData = taskSnapshotLog($task, $type, $condArr);

			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";

				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			if (!empty($condArr) && $condArr['date_on'] != '') {
				$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
			} else {
				$current_date = date('Y-m-d');
			}

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}

			//return $subTasksData;
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Subtask Status :";
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;

		return $data;
	} else {
		// echo "<pre>";
		// print_r($condArr);
		// die;
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";

		$actIdArr = array();
		$UsedDataLog = array();

		//$activity_from_log = $ci->CommonMdl->getActivityLogDetailsByCond($task->project_task_id, $current_date);
		$activity_from_log = $ci->CommonMdl->getResult('tbl_project_task_activity_log', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no', 'DATE(created_on) <=' => $current_date), array('col_name' => 'activity_log_id', 'order' => 'desc'));

		foreach ($activity_from_log as $logVal) {
			if (!in_array($logVal->project_task_activity_id, $actIdArr)) {
				array_push($actIdArr, $logVal->project_task_activity_id);
				$UsedDataLog[$logVal->project_task_activity_id] = $logVal;
			}
		}

		// echo "<pre>";
		// print_r($UsedDataLog);
		// die;

		$activities = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no'));
		if (!empty($activities)) {
			$maxDelayedBy = 0;
			foreach ($activities as $key => $activity) {
				$total_activites_days = $total_activites_days +  getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			}
			foreach ($activities as $key => $activity) {
				if (in_array($activity->project_task_activity_id, $actIdArr)) {
					//$activity = $UsedDataLog[$activity->project_task_activity_id];
					//$activity->updated_on = $UsedDataLog[$activity->project_task_activity_id]->created_on;
					$activity->activity_progress = $UsedDataLog[$activity->project_task_activity_id]->activity_progress;
				}


				//$activities22 = $ci->CommonMdl->getRow('tbl_project_task_activity_log', '*', array('project_task_activity_id' => $activity->project_task_activity_id, 'activity_delete_status'=>'no', 'DATE(created_on)' => $current_date), array('col_name'=>'activity_log_id','order'=>'desc'));


				if (@strtotime($activity->updated_on) > $maxUpdatedOn) {
					$maxUpdatedOn = @strtotime($activity->updated_on);
				}
				## ACTIVITY
				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
				// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
				if($task->weightage !=''){
					$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
				}else{
					$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
				}
				$weightageActivityProgress = $activity->activity_progress * $weightageActivity;
				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

				## CALCULATION OF REQUIRED %
				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, date('Y-m-d', @strtotime($current_date)));
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;

				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					if ($activity->activity_critical == "yes" && $activity->activity_progress != 100) {
						$isCriticalDelay = $isCriticalDelay + 1;
						$criticalActivityTitle = $activity->activity_title;
					}

					if (@strtotime($activity->activity_end_date) < @strtotime(date('Y-m-d', @strtotime($current_date)))) {
						if ($maxDelayedBy < @strtotime($current_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime($current_date . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
				}
				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
					$unit = "";
				}


				$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					array_push($activityData['ontime'], $activity);
				}
			}
			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);;
			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = "dashboard/activityreport/" . $type;
			$data['childStatusLabel'] = "Activity Status";
			$data['maxDelayedBy'] = $maxDelayedBy;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = $isCriticalDelay;
			$data['criticalActivityTitle'] = $criticalActivityTitle;
			//echo date('Y-m-d', $maxDelayedBy);exit;
			return $data;
		} else {
			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = 0;
			$data['childStatusLabel'] = "Activity Status: ";
			$data['maxDelayedBy'] = 0;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = 0;
			$data['criticalActivityTitle'] = '';
			return $data;
		}
	}
}


// This function is used to store all user activities in user audit log table
function add_user_audit_log($data)
{

	$ci = &get_instance();
	if (!empty($data)) {
		$user_audit_log_data = array(
			'user_id' => $ci->session->userdata('cv_user_id'),
			'action_on' => $data['action_on'],
			'action_type' => $data['action_type'],
			'action' => $data['action'],
			'description' => $data['description'],
			'created_on' => date("Y-m-d H:i:s"),
		);
		$ci->CommonMdl->insertRow($user_audit_log_data, 'tbl_user_audit_log');
	}
}

function get_user_activities($user_id)
{
	$ci = &get_instance();
	$data = $ci->CommonMdl->getResult('tbl_user_audit_log', '*', ['user_id' => $user_id], array('col_name' => 'user_audit_log_id', 'order' => 'desc'));
	return $data;
}


function get_user_alertNotification($user_id,$is_read=0, $date=''){
	$ci = &get_instance();
	if($is_read==1){
		$ci->CommonMdl->updateData(['is_read' =>$is_read], ['user_id' => $user_id], 'tbl_user_alert_log');
	}
	$condi=array(
		'user_id' => $user_id
	);
	if($date==''){
		$condi['created_on LIKE ']='%'.date('Y-m-d').'%';
	}
	$data = $ci->CommonMdl->getResult('tbl_user_alert_log', '*', $condi, array('col_name' => 'user_alert_log_id', 'order' => 'desc'));
	return $data;
}

function activitySnapshotCustom($activity, $condArr = array())
{
	/*
		## For Calling parameters
		$activity = new stdClass();
		$activity->activity_start_date = '12-02-2021';
		$activity->activity_end_date = '16-05-2021';
		$activity->activity_progress = 14;
		*/

	$activityData = array();
	$totalWeightageActivityProgress = 0;
	$totalWeightageActivityProgressRequired = 0;
	$total_activites_days = 0;
	$maxUpdatedOn = 0;
	## ACTIVITY
	if (!empty($condArr) && $condArr['date_on'] != '') {
		$current_date = date('Y-m-d', @strtotime($condArr['date_on']));
	} else {
		$current_date = date('Y-m-d');
	}
	//echo $current_date; die;
	//$current_date = date('Y-m-d');
	$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	## CALCULATION OF REQUIRED %
	$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
	$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, $current_date);
	$percentageRequiredInOneDay = 0;
	if ($daysDiffWithEndDate) {
		$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
	}



	$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
	$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

	$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
	$activity->requiredPercentage = $requiredPercentage;

	$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
	$daysDelayedOrBefore = 0;
	if ($percentageRequiredInOneDay) {
		$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
	}
	$taskDelayedBy = 0;
	## CALCULATION OF REQUIRED %
	if ($daysDelayedOrBefore > 0) {
		$delayedByLabel = "Delay by ";
		$taskDelayedBy = $daysDelayedOrBefore;
		$unit = " days";
	} else {
		$daysDelayedOrBefore = ($daysDelayedOrBefore == -0) ? ($daysDelayedOrBefore * -1) : $daysDelayedOrBefore;
		$delayedByLabel = "Ahead by ";
		$taskDelayedBy = ($daysDelayedOrBefore != 0) ? $daysDelayedOrBefore * (-1) : $daysDelayedOrBefore;
		$unit = " days";
	}
	if ($activity->activity_progress == 100) {
		$delayedByLabel = "Completed On ";
		//$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
		$unit = "";
	}
	$activity->delayedByLabel = $delayedByLabel;
	$activity->taskDelayedBy = $taskDelayedBy;


	if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
		$activity->status = "delayed";
		$activity->color = getStatusColor("delayed");
		$activityData = $activity;
		//array_push($activityData['delayed'], $activity);
	} else if ($activity->activity_progress == 100) {
		$activity->status = "completed";
		$activity->color = getStatusColor("completed");
		$activityData = $activity;
		//array_push($activityData['completed'], $activity);
	} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
		$activity->status = "delayed";
		$activity->color = getStatusColor("delayed");
		$activityData = $activity;
		//array_push($activityData['delayed'], $activity);
	} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
		$activity->status = "notstart";
		$delayedByLabel = "";
		$taskDelayedBy = "";
		$unit = "";
		$activity->color = getStatusColor("notstart");
		$activityData = $activity;
		//array_push($activityData['notstart'], $activity);
	} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
		$activity->status = "ontime";
		$activity->color = getStatusColor("ontime");
		$activityData = $activity;
		//array_push($activityData['ontime'], $activity);
	}
	return json_encode($activityData);
}

function clean($string)
{
	$string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

	return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}
function uploadFile($input_name, $configCustom)
{
	$CI = &get_instance();
	//echo $input_name."++++++".$configCustom."  ";
	$result = ['status' => 0, 'msg' => 'failed to upload file', 'data' => ''];
	if (isset($configCustom) && isset($configCustom['upload_path']) && $configCustom['upload_path'] != '') {
		//echo $config['upload_path'] = $configCustom['upload_path'];exit;
		$config['upload_path'] = "./" . $configCustom['upload_path'];
	} else {
		$result['msg'] = 'Please provide file upload path';
		return $result;
	}
	if (isset($configCustom) && isset($configCustom['allowed_types']) && $configCustom['allowed_types'] != '') {
		$config['allowed_types'] = $configCustom['allowed_types'];
	} else {
		$config['allowed_types'] = '*';
	}
	if (isset($configCustom) && isset($configCustom['max_size']) && $configCustom['max_size'] != '') {
		$config['max_size'] = $configCustom['max_size'];
	} else {
		$config['max_size'] = '0';
	}

	$originalFileName = $_FILES[$input_name]['name'];
	$extension = pathinfo($originalFileName, PATHINFO_EXTENSION);

	$fileNameAfterSanitize = clean($originalFileName);
	$fileNameAfterSanitizeWithExtention = $fileNameAfterSanitize . '.' . $extension;
	$new_name = $fileNameAfterSanitizeWithExtention;
	$config['file_name'] = $new_name;

	$config['overwrite'] = FALSE;
	$CI->load->library('upload', $config);
	$CI->upload->initialize($config);
	if (!$CI->upload->do_upload($input_name)) {
		$error = array('error' => $CI->upload->display_errors());
		$result['msg'] = $error['error'];
	} else {
		$result['status'] = 1;
		$result['msg'] = 'success';
		$data = array('upload_data' => $CI->upload->data(), 'path' => $config['upload_path']);
		$result['data'] = $configCustom['upload_path'] . $data['upload_data']['file_name'];
	}
	return $result;
}

function getProjectStatus($project_id)
{

	$ci = &get_instance();
	$ci->load->model('CustomMdl');
	$cond = ['project_type' => 'cv', 'project_id' => $project_id];
	$project = $ci->CommonMdl->getRow('tbl_project', '*', $cond);
	//print_data($project);
	$project->completed = '';
	$project->actualProgress = '';
	$project->total_project_allocated_cost = '';
	$project->total_project_expenditure_incurred = '';


	$fundData = $ci->CustomMdl->rawQuery("SELECT SUM(donar_amount_utilised) as fund_utilized FROM tbl_project_donar_agency_mapping WHERE project_id = " . $project->project_id);

	$sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
	$projectDats = $ci->CustomMdl->rawQuery($sql);
	if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
		return $project;
	}
	$project->project_start_date = $projectDats[0]['startPD'];
	$project->project_completion_date = $projectDats[0]['endPD'];
	$activityData['completed'] = [];
	$activityData['delayed'] = [];
	$activityData['notstart'] = [];
	$activityData['ontime'] = [];
	$childType = "Stage";
	$totalWeightageActivityProgress = 0;
	$totalWeightageActivityProgressRequired = 0;
	$total_activites_days = 0;
	$total_project_allocated_cost = 0;
	$total_project_expenditure_incurred = 0;
	$maxDelayedBy = 0;
	$maxUpdatedOn = 0;
	$isCriticalDelay = 0;
	$start = 0;
	$end = 0;
	$stages = $ci->CommonMdl->getMappedStage($project->project_id);

	foreach ($stages as $key => $stage) {
		$tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
		if (empty($tasks)) {
			continue;
		}
		$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD,SUM(cost_allocated) as total_cost_allocated, SUM(expenditure_incurred) as total_expenditure_incurred FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;

		$records = $ci->CustomMdl->rawQuery($sql);
		if (!empty($records)) {
			$startD = $records[0]['startD'];
			$endD = $records[0]['endD'];
			$total_cost_allocated = $records[0]['total_cost_allocated'];
			$total_expenditure_incurred = $records[0]['total_expenditure_incurred'];
			$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
		} else {
			$startD = 0;
			$endD = 0;
			$total_cost_allocated = 0;
			$total_expenditure_incurred = 0;
			$total_activites_days = 0;
		}
		$total_project_allocated_cost = $total_project_allocated_cost + $total_cost_allocated;
		$total_project_expenditure_incurred = $total_project_expenditure_incurred + $total_expenditure_incurred;
		$taskData = stageProgress($stage, $project);
		//print_data($taskData);
		$activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
		$activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
		$activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
		$activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
		if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
			$maxUpdatedOn = $taskData['maxUpdatedOn'];
		}
		if ($taskData['isCriticalDelay']) {
			$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
		}
		//print_data($taskData);
		$stage->physicalProgress = $taskData;

		//print_data($taskData);
		$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
		$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
		$stage->totalWeightageProgress = $totalWeightageProgress;
		$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
		$weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
		$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
		$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
		$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

		## CALCULATION OF REQUIRED %
		$avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
		$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
		## CALCULATION OF REQUIRED %
		$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
		$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
		$percentageRequiredInOneDay = 0;
		if ($daysDiffWithEndDate) {
			$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
		}
		$requiredPercentage = $totalWeightageRequired;
		$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
		$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
		$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
		## NEW
		$daysDelayedOrBefore = 0;
		if ($percentageRequiredInOneDay) {
			$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
		}
		$taskDelayedBy = 0;
		if ($daysDelayedOrBefore > 0) {
			$delayedByLabel = "Approx. Delayed by :";
			$taskDelayedBy = $daysDelayedOrBefore;
			$unit = " days";
			// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
			if ($maxDelayedBy < $taskData['maxDelayedBy']) {
				$maxDelayedBy = $taskData['maxDelayedBy'];
			}
			// }
		} else {
			$delayedByLabel = "Ahead by :";
			$taskDelayedBy = $daysDelayedOrBefore * (-1);
			$unit = " days";
		}
		if ($avgWeightageProgress == 100) {
			$delayedByLabel = "";
			$taskDelayedBy = "";
			$unit = "";
		}
		$stage->avgWeightageProgress = $avgWeightageProgress;
		$stage->diffrenceInProgress = $diffrenceInProgress;
		$stage->taskDelayedBy = $taskDelayedBy;
		## CALCULATION OF REQUIRED %
		## STATUS OF TASK
		$current_date = date('Y-m-d');

		if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			//array_push($activityData['delayed'], $stage);
		} else if ($avgWeightageProgress == 100) {
			$currentTaskStatus = "completed";
			$color = getStatusColor("completed");
			//array_push($activityData['completed'], $stage);
		} else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
			$currentTaskStatus = "delayed";
			$color = getStatusColor("delayed");
			//array_push($activityData['delayed'], $stage);
		} else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
			$currentTaskStatus = "notstart";
			$color = getStatusColor("notstart");
			//array_push($activityData['notstart'], $stage);
		} else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
			$currentTaskStatus = "ontime";
			$color = getStatusColor("ontime");
			//array_push($activityData['ontime'], $stage);
		}
	}
	$totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
	$totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
	## CALCULATION OF REQUIRED %
	$avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
	## CALCULATION OF REQUIRED %
	$daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
	$daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
	$percentageRequiredInOneDay = 0;
	if ($daysDiffWithEndDate) {
		$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
	}
	$requiredPercentage = $totalWeightageRequired;
	$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
	$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
	## NEW
	$daysDelayedOrBefore = 0;
	if ($percentageRequiredInOneDay) {
		$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
	}
	$taskDelayedBy = 0;
	if ($daysDelayedOrBefore > 0) {
		$delayedByLabel = "Approx. Delayed by :";
		$taskDelayedBy = $daysDelayedOrBefore;
		$unit = " days<br/>";
		if ($maxDelayedBy == 0) {
			$expectedEndDateLabel = "Expected End Date :";
			$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
		} else {
			// $expectedEndDateLabel = "Expected End Date :";
			//$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
			$expectedEndDateLabel = "Expected End Date :";
			if (@strtotime($project->project_completion_date) < $maxDelayedBy) {

				$expectedEndDateValue = Date('M j, Y', $maxDelayedBy);

			}else if(strtotime($project->project_completion_date) > $maxDelayedBy){

				$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));

			} else {
				$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
			}
		}
	} else {
		$delayedByLabel = "Ahead by :";
		$taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
		$unit = " days<br/>";
		$expectedEndDateLabel = "Expected End Date :";
		$expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
	}

	if ($avgWeightageProgress == 100) {
		// $delayedByLabel = "Completed On :";
		// $taskDelayedBy = date('Y-m-d', $task->completed_date);
		$delayedByLabel = "";
		$taskDelayedBy = "";
		$unit = "";
		$expectedEndDateLabel = "";
		$expectedEndDateValue = "";
	}
	## CALCULATION OF REQUIRED %
	## STATUS OF TASK
	$current_date = date('Y-m-d');

	if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
		$currentTaskStatus = "delayed";
		$color = getStatusColor("delayed");
	} else if ($avgWeightageProgress == 100) {
		$currentTaskStatus = "completed";
		$color = getStatusColor("completed");
	} else if ($avgWeightageProgress < 100 && (@strtotime($project->project_completion_date) < @strtotime($current_date))) {
		$currentTaskStatus = "delayed";
		$color = getStatusColor("delayed");
	} else if ($avgWeightageProgress == 0 && (@strtotime($project->project_start_date) > @strtotime($current_date))) {
		$currentTaskStatus = "notstart";
		$color = getStatusColor("notstart");
		// $expectedEndDateLabel = "Expected End Date : ";
		// $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
		$expectedEndDateValue = "";
		$expectedEndDateLabel = "";
	} else if ($avgWeightageProgress < 100 && (@strtotime($project->project_start_date) >= @strtotime($current_date))) {
		$currentTaskStatus = "ontime";
		$color = getStatusColor("ontime");
	}
	$taskData['isCriticalDelay'] = $isCriticalDelay;
	$activityLabel = "Activity";
	if ($taskData['isCriticalDelay'] > 1) {
		$activityLabel = "Activities";
	}

	if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
		$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
		$currentTaskStatus = "delayed";
		$color = getStatusColor("delayed");
	} else if ($taskData['isCriticalDelay']) {
		//print_data($taskData);
		$delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
		$currentTaskStatus = "delayed";
		$color = getStatusColor("delayed");
	} else if (@$currentTaskStatus == 'delayed') {
		//print_data($taskData);
		$delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
		$currentTaskStatus = "delayed";
		$color = getStatusColor("delayed");
	} else {
		$delayReason = "";
	}
	$finalUserProject = [];
	$usersProject = $ci->CommonMdl->getUsersProject($ci->session->userdata('cv_user_id'));
	foreach ($usersProject as $key => $p) {
		array_push($finalUserProject, $p->project_id);
	}
	//CHILD TASKS OR ACTIVITY
	$per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
	$req_per = str_replace('.00', '', number_format($requiredPercentage, 2, '.', ''));
	$text = "Actual: " . $per . "%  , Required: " . $req_per . "% | Timeline: " . date('M j,Y', @strtotime($project->project_start_date)) . " - " . date('M j,Y', @strtotime($project->project_completion_date)) . '';

	//$text = $per . "% (Start: " . date('M j,Y', @strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', @strtotime($project->project_completion_date)) . ')';
	$dataArray = array(
		"p_id" => $project->project_id,
		"hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
		"name" => $project->project_title,
		"start" => @strtotime($project->project_start_date) * 1000,
		"end" => @strtotime($project->project_completion_date) * 1000,
		"completed" => $avgWeightageProgress / 100,
		"text" => $text,
		"childType" => $childType,
		'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
		'weightageProgress' => round($avgWeightageProgress, 2),
		"actualProgress" => $avgWeightageProgress,
		"requiredPercentage" => $requiredPercentage,
		"total_project_allocated_cost" => $total_project_allocated_cost,
		"total_project_expenditure_incurred" => $total_project_expenditure_incurred,
		"diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
	);
	$project->completed = $avgWeightageProgress / 100;
	$project->actualProgress = $avgWeightageProgress;
	$project->total_project_allocated_cost = $total_project_allocated_cost;
	$project->total_project_expenditure_incurred = $total_project_expenditure_incurred;

	return $project;
}

//Format Decimal Without roundoff
function formatDecimalNumberNoRound($number, $places = 4)
{
	if ($number == '' || $number == null) {
		return '';
	} else {
		$number = (string)$number;
		$temp = explode('.', $number);
		if (isset($temp[1]) && strlen($temp[1]) > $places) {
			$temp[1] = substr($temp[1], 0, $places);
			$number = $temp[0] . '.' . $temp[1];
		}

		return $number;
	}
}


## addon 04-06-2024---
function stageProgressMonth($stage, $project)
{
	$ci = &get_instance();

	$tracks = $ci->CommonMdl->getResult('tbl_project_track', '*', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id]);
	//print_data($tracks);
	if (!empty($tracks)) {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_track_id' => $track->project_track_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$total_activites_days = 0;
			}
		}
		foreach ($tracks as $key => $track) {
			$tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_track_id' => $track->project_track_id, 'project_task_parent_id' => '0']);
			if (empty($tasks)) {
				continue;
			}
			$trackProgress = (array)trackProgress($track, $tracks);

			$taskData = $trackProgress['physicalProgress'];
			//print_data($taskData['child']['completed']);
			$activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
			$activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
			$activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
			$activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
			//print_data($activityData);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}

			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			//$total_activites_days = $trackProgress['physicalProgress']['total_activites_days'];
			// print_data($trackProgress);
			$sql = "SELECT MIN(task_start_date) as startD, MAX(task_end_date) as endD FROM tbl_project_task WHERE task_delete_status='no' AND project_track_id =" . $track->project_track_id;
			$records = $ci->CustomMdl->rawQuery($sql);
			if (!empty($records)) {
				$startD = $records[0]['startD'];
				$endD = $records[0]['endD'];
				$total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
			} else {
				$startD = 0;
				$endD = 0;
				$total_activites_days = 0;
			}

			if ($start == 0) {
				$start = $startD;
			}
			if (@strtotime($start) > @strtotime($startD)) {
				$start = $startD;
			}
			if (@strtotime($end) < @strtotime($endD)) {
				$end = $endD;
			}

			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$track->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
			$weightageActivity = ($track->project_track_weighted) ? $track->project_track_weighted / 100 : $track->project_track_weighted;
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($track->totalWeightageProgress) ? $track->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$track->avgWeightageProgress = $avgWeightageProgress;
			$track->diffrenceInProgress = $diffrenceInProgress;
			$track->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			$current_date = date('Y-m-d');

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				//array_push($activityData['completed'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				//array_push($activityData['delayed'], $track);

			} else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				//array_push($activityData['notstart'], $track);

			} else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				//array_push($activityData['ontime'], $track);

			}
		}
		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Task Status :";
		$data['child'] = $activityData;
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	} else {
		$date_30days_before = date("Y-m-d", strtotime("-4 week"));
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$start = 0;
		$end = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";

		$tasks = $ci->CommonMdl->getResult('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'project_id' => $project->project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
		foreach ($tasks as $key => $task) {

			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($tasks as $key => $task) {
			if ($start == 0) {
				$start = $task->task_start_date;
			}
			if (@strtotime($start) > @strtotime($task->task_start_date)) {
				$start = $task->task_start_date;
			}
			if (@strtotime($end) < @strtotime($task->task_end_date)) {
				$end = $task->task_end_date;
			}
			$taskData = taskSnapshotWeek($task);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}
			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, date('Y-m-d'));
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			//$current_date = date('Y-m-d');
			$current_date = $date_30days_before;

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		//$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Task Status :";
		$data['child'] = $activityData;
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['start'] = $start;
		$data['end'] = $end;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		return $data;
	}
	//return $dataArray;
}


function taskSnapshotWeek($task, $type = "")
{
	$date_30days_before = date("Y-m-d", strtotime("-4 week"));
	//$current_date = date('Y-m-d');
	$current_date = $date_30days_before;

	$ci = &get_instance();

	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', '*', array('project_task_parent_id' => $task->project_task_id, 'task_delete_status' => 'no'));
	//print_data($subTasks);
	if (!empty($subTasks)) {
		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxDelayedBy = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		$cost_allocated = 0;
		$expenditure_incurred = 0;
		$data['url'] = "dashboard/taskreporting/" . $type;
		//$subTasksData = taskSnapshotWeek($subTasks->project_task_id, $type);
		foreach ($subTasks as $key => $task) {
			$total_activites_days = $total_activites_days +  getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
		}
		foreach ($subTasks as $key => $task) {

			$taskData = taskSnapshotWeek($task, $type);
			$cost_allocated = $cost_allocated + $taskData['cost_allocated'];
			$expenditure_incurred = $expenditure_incurred + $taskData['expenditure_incurred'];

			//print_data($taskData);
			if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
				$maxUpdatedOn = $taskData['maxUpdatedOn'];
			}
			if ($taskData['isCriticalDelay']) {
				$isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
				$criticalActivityTitle = $taskData['criticalActivityTitle'];
			}
			$totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
			$totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
			$task->totalWeightageProgress = $totalWeightageProgress;
			$daysToCompleteActivity = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			// $weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			if($task->weightage !=''){
				$weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;
			}else{
				$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
			}

			// $weightageActivity = (float)($task->weightage) ? $task->weightage / 100 : $task->weightage;

			$weightageActivityProgress = $totalWeightageProgress * $weightageActivity;

			$totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

			$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

			## CALCULATION OF REQUIRED %
			$avgWeightageProgress = ($task->totalWeightageProgress) ? $task->totalWeightageProgress : 0;
			$avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
			## CALCULATION OF REQUIRED %
			$daysDiffWithEndDate = getDaysBetween2Dates($task->task_start_date, $task->task_end_date);
			$daysDiffWithCurrentDate = getDaysBetween2Dates($task->task_start_date, $date_30days_before);
			$percentageRequiredInOneDay = 0;
			if ($daysDiffWithEndDate) {
				$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
			}

			$requiredPercentage = $totalWeightageRequired;
			$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
			$diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
			$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
			## NEW
			$daysDelayedOrBefore = 0;
			if ($percentageRequiredInOneDay) {
				$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
			}
			$taskDelayedBy = 0;

			if ($daysDelayedOrBefore > 0) {
				$delayedByLabel = "Approx. Delayed by :";
				$taskDelayedBy = $daysDelayedOrBefore;
				$unit = " days";
				// if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
				if ($maxDelayedBy < $taskData['maxDelayedBy']) {
					$maxDelayedBy = $taskData['maxDelayedBy'];
				}
				// }
			} else {
				$delayedByLabel = "Ahead by :";
				$taskDelayedBy = $daysDelayedOrBefore * (-1);
				$unit = " days";
			}
			if ($avgWeightageProgress == 100) {
				$delayedByLabel = "";
				$taskDelayedBy = "";
				$unit = "";
			}
			$task->avgWeightageProgress = $avgWeightageProgress;
			$task->diffrenceInProgress = $diffrenceInProgress;
			$task->taskDelayedBy = $taskDelayedBy;
			## CALCULATION OF REQUIRED %

			## STATUS OF TASK
			//$current_date = date('Y-m-d');
			$current_date = $date_30days_before;

			if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 100) {
				$currentTaskStatus = "completed";
				$color = getStatusColor("completed");
				array_push($activityData['completed'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) < @strtotime($current_date))) {
				$currentTaskStatus = "delayed";
				$color = getStatusColor("delayed");
				array_push($activityData['delayed'], $task);
			} else if ($avgWeightageProgress == 0 && (@strtotime($task->task_start_date) > @strtotime($current_date))) {
				$currentTaskStatus = "notstart";
				$color = getStatusColor("notstart");
				array_push($activityData['notstart'], $task);
			} else if ($avgWeightageProgress < 100 && (@strtotime($task->task_end_date) >= @strtotime($current_date))) {
				$currentTaskStatus = "ontime";
				$color = getStatusColor("ontime");
				array_push($activityData['ontime'], $task);
			}

			//return $subTasksData;
		}

		$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);
		$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
		$data['total_activites_days'] = $total_activites_days;
		$data['child'] = $activityData;

		$data['type'] = 'subtask';
		$data['childStatusLabel'] = "Subtask Status :";
		$data['maxDelayedBy'] = $maxDelayedBy;
		$data['maxUpdatedOn'] = $maxUpdatedOn;
		$data['isCriticalDelay'] = $isCriticalDelay;
		$data['criticalActivityTitle'] = $criticalActivityTitle;
		$data['cost_allocated'] = $cost_allocated;
		$data['expenditure_incurred'] = $expenditure_incurred;

		return $data;
	} else {

		$activityData['completed'] = [];
		$activityData['delayed'] = [];
		$activityData['notstart'] = [];
		$activityData['ontime'] = [];
		$cost_allocated = 0;
		$expenditure_incurred = 0;
		$totalWeightageActivityProgress = 0;
		$totalWeightageActivityProgressRequired = 0;
		$total_activites_days = 0;
		$maxUpdatedOn = 0;
		$isCriticalDelay = 0;
		$criticalActivityTitle = "";
		$activities = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $task->project_task_id, 'activity_delete_status' => 'no'));
		if (!empty($activities)) {
			$maxDelayedBy = 0;
			foreach ($activities as $key => $activity) {
				$total_activites_days = $total_activites_days +  getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
			}
			foreach ($activities as $key => $activity) {
				$cost_allocated = ($cost_allocated + $activity->cost_allocated);
				$expenditure_incurred = ($expenditure_incurred + $activity->expenditure_incurred);
				if (@strtotime($activity->updated_on) > $maxUpdatedOn) {
					$maxUpdatedOn = @strtotime($activity->updated_on);
				}
				## ACTIVITY
				$daysToCompleteActivity = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				if ($total_activites_days != 0) {
					$weightageActivity = ($daysToCompleteActivity / $total_activites_days);
				} else {
					$weightageActivity = 0;
				}
				$weightageActivityProgress = $activity->activity_progress * $weightageActivity;
				$totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

				## CALCULATION OF REQUIRED %
				$activity->daysDiffWithEndDate = $daysDiffWithEndDate = getDaysBetween2Dates($activity->activity_start_date, $activity->activity_end_date);
				$activity->daysDiffWithCurrentDate = $daysDiffWithCurrentDate = getDaysBetween2Dates($activity->activity_start_date, $date_30days_before);
				$percentageRequiredInOneDay = 0;
				if ($daysDiffWithEndDate) {
					$percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
				}
				$activity->percentageRequiredInOneDay = $percentageRequiredInOneDay;
				$requiredPercentage = (round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2) > 100) ? 100 : round($percentageRequiredInOneDay * $daysDiffWithCurrentDate, 2);

				$requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
				$activity->requiredPercentage = $requiredPercentage;

				$diffrenceInProgress = round(($requiredPercentage - $activity->activity_progress), 2);
				$daysDelayedOrBefore = 0;
				if ($percentageRequiredInOneDay) {
					$daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
				}
				$taskDelayedBy = 0;
				## CALCULATION OF REQUIRED %
				if ($daysDelayedOrBefore > 0) {
					$delayedByLabel = "Delayed by :";
					$taskDelayedBy = $daysDelayedOrBefore;
					$unit = " days";
					if ($activity->activity_critical == "yes" && $activity->activity_progress != 100) {
						$isCriticalDelay = $isCriticalDelay + 1;
						$criticalActivityTitle = $activity->activity_title;
					}

					if (@strtotime($activity->activity_end_date) < @strtotime(date('Y-m-d'))) {
						if ($maxDelayedBy < @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime(date('Y-m-d') . ' + ' . $taskDelayedBy . ' days');
						}
					} else {
						if ($maxDelayedBy < @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days')) {
							$maxDelayedBy = @strtotime($activity->activity_end_date . ' + ' . $taskDelayedBy . ' days');
						}
					}
				} else {
					$delayedByLabel = "Ahead by :";
					$taskDelayedBy = $daysDelayedOrBefore * (-1);
					$unit = " days";
				}
				if ($activity->activity_progress == 100) {
					$delayedByLabel = "Completed On :";
					$taskDelayedBy = date('Y-m-d', @strtotime($activity->activity_completed_on));
					$unit = "";
				}


				$totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + ($activity->requiredPercentage * $weightageActivity);
				$activity->delayedByLabel = $delayedByLabel;
				$activity->taskDelayedBy = $taskDelayedBy;
				if ($taskDelayedBy && $activity->activity_progress != 100 && $diffrenceInProgress > 0) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 100) {
					$activity->status = "completed";
					$activity->color = getStatusColor("completed");
					array_push($activityData['completed'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) < @strtotime($current_date))) {
					$activity->status = "delayed";
					$activity->color = getStatusColor("delayed");
					array_push($activityData['delayed'], $activity);
				} else if ($activity->activity_progress == 0 && (@strtotime($activity->activity_start_date) > @strtotime($current_date))) {
					$activity->status = "notstart";
					$delayedByLabel = "";
					$taskDelayedBy = "";
					$unit = "";
					$activity->color = getStatusColor("notstart");
					array_push($activityData['notstart'], $activity);
				} else if ($activity->activity_progress < 100 && (@strtotime($activity->activity_end_date) >= @strtotime($current_date))) {
					$activity->status = "ontime";
					$activity->color = getStatusColor("ontime");
					array_push($activityData['ontime'], $activity);
				}
			}
			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : round($totalWeightageActivityProgress, 2);;
			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = "dashboard/activityreport/" . $type;
			$data['childStatusLabel'] = "Activity Status";
			$data['maxDelayedBy'] = $maxDelayedBy;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = $isCriticalDelay;
			$data['criticalActivityTitle'] = $criticalActivityTitle;
			$data['cost_allocated'] = $cost_allocated;
			$data['expenditure_incurred'] = $expenditure_incurred;
			//echo date('Y-m-d', $maxDelayedBy);exit;
			return $data;
		} else {
			$data['totalWeightageActivityProgress'] = ($totalWeightageActivityProgress > 100) ? 100 : $totalWeightageActivityProgress;
			$data['totalWeightageActivityProgressRequired'] = $totalWeightageActivityProgressRequired;
			$data['total_activites_days'] = $total_activites_days;
			$data['child'] = $activityData;
			$data['type'] = 'Activity';
			$data['url'] = 0;
			$data['childStatusLabel'] = "Activity Status: ";
			$data['maxDelayedBy'] = 0;
			$data['maxUpdatedOn'] = $maxUpdatedOn;
			$data['isCriticalDelay'] = 0;
			$data['criticalActivityTitle'] = '';
			$data['cost_allocated'] = $cost_allocated;
			$data['expenditure_incurred'] = $expenditure_incurred;
			return $data;
		}
	}
}

function convertToReadableFormatData($number) {
    if ($number >= 10000000) {
          $crore = round($number / 10000000, 2);
        return number_format($crore, 2) . ' Cr.';
    } elseif ($number >= 100000) {

        $lakh = round($number / 100000, 2);
        return number_format($lakh, 2) . ' Lakh';
    } else {
        return number_format($number, 2);
    }
}
function convertToReadableFormatDataNumericSmall($number) {
    // Check karein ki number khali na ho, null na ho aur 0 se bada ho
    if (isset($number) && !empty($number) && (float)$number > 0) {

        if ($number >= 10000000) {
            $crore = round($number / 10000000, 2);
            return number_format($crore, 2) . '<small> Cr.</small>';
        } elseif ($number >= 100000) {
            $lakh = round($number / 100000, 2);
            return number_format($lakh, 2) . '<small> Lakh</small>';
        } else {
            return number_format($number, 2);
        }

    } else {
        // Agar value 0 ya khali hai toh zero return karein (Aap chahein toh '' khali string bhi de sakte hain)
        return '0.00';
    }
}

function getDistrictName($district_id){
	$ci = &get_instance();
	$ci->db->select('district_name')->from('tbl_districts');
	$ci->db->where('id',$district_id);
	$qry = $ci->db->get();
	if ($qry->num_rows() > 0) {
		 $result = $qry->result();
		  return $result[0]->district_name;
	} else {
		return '';
	}

}
function output_kml_file($fullpath, $filename)
{
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, ['kml', 'kmz']) || !file_exists($fullpath)) {
        show_404();
    }

    $mime = ($ext === 'kmz') ? 'application/vnd.google-earth.kmz' : 'application/vnd.google-earth.kml+xml';
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: $mime");
    readfile($fullpath);
    exit;
}

function projectPhysicalProgressNew($project_id = 0, $condArr = array(),$not_assigned=0)
    {
		$ci = &get_instance();
        $department_id = [];
        $is_critical = '';
        $start_date = '';
        $end_date = '';
        $project_category_id = '';

		$startD = 0;
        $endD = 0;

        if (!empty($condArr)) {
            if (isset($condArr['department_id'])) {
                $department_id = $condArr['department_id'];
            }
            if (isset($condArr['is_critical'])) {
                $is_critical = $condArr['is_critical'];
            }
            if (isset($condArr['start_date'])) {
                $start_date = $condArr['start_date'];
            }
            if (isset($condArr['end_date'])) {
                $end_date = $condArr['end_date'];
            }
            if (isset($condArr['project_category_id'])) {
                $project_category_id = $condArr['project_category_id'];
            }
        }

        if ($start_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
        }
        if ($end_date != '') {
            $end_date = date('Y-m-d', strtotime($end_date));
        }

		 $whereCondi = '';
        if(!empty($ci->session->userdata('cv_user_id')) && $not_assigned==0){
			 $user_id = $ci->session->userdata('cv_user_id');
              $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' ) ';
		}

        if ($project_id > 0) {
            $cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
            $whereCondi .= " AND project_type ='cv' AND project_status =1 AND project_id='$project_id'";
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
            $whereCondi .= " AND project_type ='cv' AND project_status =1";
        }
        $data = [];


        if (!empty($department_id)){
            $departmentids = implode(',', $department_id);
            $departmentids = str_replace("Select Department,", "", $departmentids);
            // $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE project_status=1 AND project_department_id=$department_id");
            if ($departmentids != '') {

                $whereCondi .= " AND (project_department_id IN($departmentids) OR executing_agency_id IN($departmentids))";
            }
            if ($is_critical != '') {
                $whereCondi .= " AND tbl_project.is_critical_project = $is_critical";
            }

            if ($start_date != '' && $end_date != '') {
                $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
            } elseif ($start_date != '') {
                $whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
            } elseif ($end_date != '') {
                $whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
            }

            if ($project_category_id != '') {
                $whereCondi .= " AND tbl_project.project_category_id='$project_category_id'";
            }

            $projects = $ci->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE 1 $whereCondi");
			//echo "SELECT * FROM tbl_project WHERE 1 $whereCondi";die;

            if (empty($projects)) {
                $projects = array();
            } else {
                if (!empty($projects)) {
                    foreach ($projects as $key => $project) {
                        $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
                        $projectDats = $ci->CustomMdl->rawQuery($sql);
                        if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
                            continue;
                        }
                        $project->project_start_date = $projectDats[0]['startPD'];
                        $project->project_completion_date = $projectDats[0]['endPD'];
                        $activityData['completed'] = [];
                        $activityData['delayed'] = [];
                        $activityData['notstart'] = [];
                        $activityData['ontime'] = [];
                        $childType = "Stage";
                        $totalWeightageActivityProgress = 0;
                        $totalWeightageActivityProgressRequired = 0;
                        $total_activites_days = 0;
                        $maxDelayedBy = 0;
                        $maxUpdatedOn = 0;
                        $isCriticalDelay = 0;
                        $start = 0;
                        $end = 0;
                        $stages = $ci->CommonMdl->getMappedStage($project->project_id);
                        //print_data($stages);
                        foreach ($stages as $key => $stage) {
                            $tasks = $ci->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
                            if (empty($tasks)) {
                                continue;
                            }
                            $sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
                            $records = $ci->CustomMdl->rawQuery($sql);
                            if (!empty($records[0]['startD']) && !empty($records[0]['endD'])) {
                                $startD = $records[0]['startD'];
                                $endD = $records[0]['endD'];
                                $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
                            } else {
                                $startD = 0;
                                $endD = 0;
                                $total_activites_days = 0;
                            }
                            $taskData = stageProgress($stage, $project);
                            // print_data($taskData);
                            $activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
                            $activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
                            $activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
                            $activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
                            if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
                                $maxUpdatedOn = $taskData['maxUpdatedOn'];
                            }
                            if ($taskData['isCriticalDelay']) {
                                $isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
                            }
                            //print_data($taskData);
                            $stage->physicalProgress = $taskData;

                            //print_data($taskData);
                            $totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
                            $totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
                            $stage->totalWeightageProgress = $totalWeightageProgress;
                            $daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);


                            $weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
                            $weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
                            $totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;

                            $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

                            ## CALCULATION OF REQUIRED %
                            $avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
                            $avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
                            ## CALCULATION OF REQUIRED %
                            $daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
                            $daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
                            $percentageRequiredInOneDay = 0;

                            if ($daysDiffWithEndDate) {
                                $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                            }

                            $requiredPercentage = $totalWeightageRequired;
                            $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                            $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                            $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
                            ## NEW
                            $daysDelayedOrBefore = 0;
                            if ($percentageRequiredInOneDay) {
                                $daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
                            }
                            $taskDelayedBy = 0;
                            if ($daysDelayedOrBefore > 0) {
                                $delayedByLabel = "Approx. Delayed by :";
                                $taskDelayedBy = $daysDelayedOrBefore;
                                $unit = " days";
                                // if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
                                if ($maxDelayedBy < $taskData['maxDelayedBy']) {
                                    $maxDelayedBy = $taskData['maxDelayedBy'];
                                }

                                // }
                            } else {
                                $delayedByLabel = "Ahead by :";
                                $taskDelayedBy = $daysDelayedOrBefore * (-1);
                                $unit = " days";
                            }
                            if ($avgWeightageProgress == 100) {
                                $delayedByLabel = "";
                                $taskDelayedBy = "";
                                $unit = "";
                            }
                            $stage->avgWeightageProgress = $avgWeightageProgress;
                            $stage->diffrenceInProgress = $diffrenceInProgress;
                            $stage->taskDelayedBy = $taskDelayedBy;
                            ## CALCULATION OF REQUIRED %

                            ## STATUS OF TASK
                            $current_date = date('Y-m-d');

                            if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                                $currentTaskStatus = "delayed";
                                $color = getStatusColor("delayed");
                                //array_push($activityData['delayed'], $stage);
                            } else if ($avgWeightageProgress == 100) {
                                $currentTaskStatus = "completed";
                                $color = getStatusColor("completed");
                                //array_push($activityData['completed'], $stage);
                            } else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
                                $currentTaskStatus = "delayed";
                                $color = getStatusColor("delayed");
                                //array_push($activityData['delayed'], $stage);
                            } else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
                                $currentTaskStatus = "notstart";
                                $color = getStatusColor("notstart");
                                //array_push($activityData['notstart'], $stage);
                            } else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
                                $currentTaskStatus = "ontime";
                                $color = getStatusColor("ontime");
                                //array_push($activityData['ontime'], $stage);
                            }
                        }
                        $totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
                        $totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
                        ## CALCULATION OF REQUIRED %
                        $avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
                        ## CALCULATION OF REQUIRED %
                        $daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
                        $daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
                        $percentageRequiredInOneDay = 0;
                        if ($daysDiffWithEndDate) {
                            $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                        }
                        $requiredPercentage = $totalWeightageRequired;
                        $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                        $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                        ## NEW
                        $daysDelayedOrBefore = 0;
                        if ($percentageRequiredInOneDay) {
                            $daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
                        }
                        $taskDelayedBy = 0;

                        if ($daysDelayedOrBefore > 0) {
                            $delayedByLabel = "Approx. Delayed by :";
                            $taskDelayedBy = $daysDelayedOrBefore;
                            $unit = " days<br/>";

                            if ($maxDelayedBy == 0) {

                                $expectedEndDateLabel = "Expected End Date :";

                                $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));

                            } else {

                                $expectedEndDateLabel = "Expected End Date :";


                                if (strtotime($project->project_completion_date) < $maxDelayedBy) {

                                    // $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
									$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));

                                }else if(strtotime($project->project_completion_date) > $maxDelayedBy){

									$expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));

								} else {

                                    $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                                }

								// echo Date('M j, Y', $maxDelayedBy)."<br>";
								// echo $expectedEndDateValue;
								// die;

                            }
                        } else {
                            $delayedByLabel = "Ahead by :";
                            $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                            $unit = " days<br/>";
                            $expectedEndDateLabel = "Expected End Date :";
                            $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
                        }

                        if ($avgWeightageProgress == 100) {
                            // $delayedByLabel = "Completed On :";
                            // $taskDelayedBy = date('Y-m-d', $task->completed_date);
                            $delayedByLabel = "";
                            $taskDelayedBy = "";
                            $unit = "";
                            $expectedEndDateLabel = "";
                            $expectedEndDateValue = "";
                        }
                        ## CALCULATION OF REQUIRED %
                        ## STATUS OF TASK
                        $current_date = date('Y-m-d');

                        if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                            $currentTaskStatus = "delayed";
                            $color = getStatusColor("delayed");
                        } else if ($avgWeightageProgress == 100) {
                            $currentTaskStatus = "completed";
                            $color = getStatusColor("completed");
                        } else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
                            $currentTaskStatus = "delayed";
                            $color = getStatusColor("delayed");
                        } else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
                            $currentTaskStatus = "notstart";
                            $color = getStatusColor("notstart");
                            // $expectedEndDateLabel = "Expected End Date : ";
                            // $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                            $expectedEndDateValue = "";
                            $expectedEndDateLabel = "";
                        } else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
                            $currentTaskStatus = "ontime";
                            $color = getStatusColor("ontime");
                        } else if ($avgWeightageProgress < 100 && $avgWeightageProgress > 0 && $avgWeightageProgress >= $requiredPercentage) {
                            $currentTaskStatus = "ontime";
                            $color = getStatusColor("ontime");
                        }


                        $taskData['isCriticalDelay'] = $isCriticalDelay;
                        $activityLabel = "Activity";
                        if ($taskData['isCriticalDelay'] > 1) {
                            $activityLabel = "Activities";
                        }
                        if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
                            $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                            $currentTaskStatus = "delayed";
                            $color = getStatusColor("delayed");
                        } else if ($taskData['isCriticalDelay']) {
                            //print_data($taskData);
                            $delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                            $currentTaskStatus = "delayed";
                            $color = getStatusColor("delayed");
                        } else if (@$currentTaskStatus == 'delayed') {
                            //print_data($taskData);
                            $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
                            $currentTaskStatus = "delayed";
                            $color = getStatusColor("delayed");
                        } else {
                            $delayReason = "";
                        }
                        $finalUserProject = [];
                        $usersProject =  $ci->CommonMdl->getUsersProject( $ci->session->userdata('cv_user_id'));
                        foreach ($usersProject as $key => $p) {
                            array_push($finalUserProject, $p->project_id);
                        }
                        //CHILD TASKS OR ACTIVITY
                        $per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
                        $req_per = str_replace('.00', '', number_format($requiredPercentage, 2, '.', ''));
                        $text = "Actual: " . $per . "%  , Required: " . $req_per . "% | Timeline: " . date('M j,Y', strtotime($project->project_start_date)) . " - " . date('M j,Y', strtotime($project->project_completion_date)) . '';


						$futureProjection = [];

						$currentProgress = round($avgWeightageProgress, 2);

						$expectedDate = '';

						if (!empty($expectedEndDateValue)) {
							$expectedDate =date('Y-m-d',strtotime($expectedEndDateValue));
						}

						$currentMonth =date('Y-m');

						$remainingMonths = 1;

						if (!empty($expectedDate)) {

							$remainingMonths =((date('Y', strtotime($expectedDate))-date('Y')) * 12)+(date('m', strtotime($expectedDate))-date('m'));

							$remainingMonths = max(1, $remainingMonths);

						}
						$monthlyIncrement =round((100 - $currentProgress) / $remainingMonths,2);

						$predictedProgress = $currentProgress;

						for ($i = 1; $i <= $remainingMonths; $i++) {

							$futureMonth =date('Y-m',strtotime($currentMonth . '-01 +' . $i . ' month'));

							$predictedProgress =min(100,round($predictedProgress + $monthlyIncrement,2));

							$futureProjection[] = [
								'actual' => (float)$predictedProgress,
								'target' => (float)$predictedProgress,
								'month' => $futureMonth,
								'progress' => $predictedProgress
							];
							if ($predictedProgress >= 100) {
								break;
							}
						}

                        $dataArray = array(
                            "p_id" => $project->project_id,
                            "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                            "name" => $project->project_title,
                            "start" => strtotime($project->project_start_date) * 1000,
                            "end" => strtotime($project->project_completion_date) * 1000,
							'project_start_date' =>$project->project_start_date,
                			'project_completion_date' =>$project->project_completion_date,
                            "completed" => $avgWeightageProgress / 100,
                            "text" => $text,
                            "childType" => $childType,
                            'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                            'weightageProgress' => round($avgWeightageProgress, 2),
                            "actualProgress" => $avgWeightageProgress,
                            "requiredPercentage" => $requiredPercentage,
                            "diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
                            "delayedByLabel" => $delayedByLabel,
                            // "taskDelayedBy" => $taskDelayedBy . $unit,
							"taskDelayedBy" => $taskDelayedBy,
							"expectedStartDateValue" => $startD,
                            "expectedEndDateLabel" => $expectedEndDateLabel,
                            "expectedEndDateValue" => $expectedEndDateValue,
                            "status" => @$currentTaskStatus,
                            //"color" => @$color,
                            "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                            "delayReason" => $delayReason,
                            "delayedChild" => $activityData['delayed'],
                            "completedChild" => $activityData['completed'],
                            "ontimeChild" => $activityData['ontime'],
                            "notstartedChild" => $activityData['notstart'],
                            'child' => $activityData,
                            "childStatusLabel" => "Task Status:",
                            "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed']),
							'futureProjection' => $futureProjection
                        );
                        array_push($data, $dataArray);
                    }
                }
            }
        } else {
            // $projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
        }
        // print_data($data);
        return $data;
}



function NumberProjectTaskActivity($project_id){
	$ci = &get_instance();
	$noOfProjectTaskActivity = '0';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id));
	if(!empty($subTasks)){
		$noOfProjectTaskActivity = count($subTasks);
	}
	return $noOfProjectTaskActivity;
}

function completedProjectTaskActivity($project_id){
	$ci = &get_instance();
	$noOfProjectTaskActivity = '0';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_id' => $project_id,'activity_progress'=>'100'));
	if(!empty($subTasks)){
		$noOfProjectTaskActivity = count($subTasks);
	}
	return $noOfProjectTaskActivity;
}

function NumberofProjectTask($project_id){
	$ci = &get_instance();
	$noOfTask = '0';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $project_id, 'task_delete_status' => 'no'));
	if(!empty($subTasks)){
		$noOfTask = count($subTasks);
	}
	return $noOfTask;
}

function isProjectPlanReady($project_id){
	$ci = &get_instance();
	$planReady = 'No';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_task', '*', array('project_id' => $project_id, 'task_delete_status' => 'no'));
	if(!empty($subTasks)){
		$planReady = 'Yes';
	}
	return $planReady;
}

//================Akhil 14-07-2025=================
function isProjectFeatures($project_id){
	$ci = &get_instance();
	$response = 'No';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_features', '*', array('project_id' => $project_id, 'is_deleted' => 1));
	if(!empty($subTasks)){
		$response = 'Yes';
	}
	return $response;
}

function isProjectKPI($project_id){
	$ci = &get_instance();
	$response = 'No';

	$subTasks = $ci->CommonMdl->getResult('tbl_project_kpis', '*', array('project_id' => $project_id));
	if(!empty($subTasks)){
		$response = 'Yes';
	}
	return $response;
}

function isProjectNoc($project_id,$type){
	$ci = &get_instance();
	$response = '-';
    if($type=='NOC_CREATED'){
		$response = 'No';
			$subTasks = $ci->CommonMdl->getResult('tbl_project_noc', '*', array('project_id' => $project_id));
			if(!empty($subTasks)){
				$response = 'Yes';
			}
			return $response;
			exit;

	}

	 if($type=='NOC_NUMBER'){
		$response = '0';
			$NocNumber = $ci->CommonMdl->getResult('tbl_project_noc', '*', array('project_id' => $project_id));
			if(!empty($NocNumber )){
				$response = count($NocNumber);
			}
			return $response;
			exit;

	}

	 if($type=='NOC_PENDING'){
		$response = '0';
			$NocPendingNumber = $ci->CommonMdl->getResult('tbl_project_noc', '*', array('project_id' => $project_id,'noc_status'=>'0'));
			if(!empty($NocPendingNumber )){
				$response = count($NocPendingNumber);
			}
			return $response;
			exit;

	}




}







function isMyAgencyProject($project_id){
	$CI = &get_instance();
	$user_agency_id = $CI->session->userdata('cv_agency_id');

	if($user_agency_id ==222 || $user_agency_id==207){
		return 1;
	}else{
		if($project_id > 0 && $project_id!=''){
			$getprojectDetails = $CI->CommonMdl->getResult('tbl_project','*',array('executing_agency_id'=>$user_agency_id,'project_id'=>$project_id));
			if(!empty($getprojectDetails)){
				return 1;
			}else{
				return 0;
			}
		}else{
			return 1;
		}
	}
}
function getBudgetHeadsCommaSalarated($head_ids){
	$return ='';
	if(isset($head_ids) && $head_ids!='' && trim($head_ids)!=''){
		$getAllIds = explode(',',$head_ids);
		if(!empty($getAllIds)){
			foreach($getAllIds as $key=>$id){
				if($key==0){
					$return .=getAgencyNameById($id);
				}else{
					$return .=', '.getAgencyNameById($id);
				}
			}

		}else{
			$return= '-';
		}
	}else{
		$return= '-';
	}
	return  $return;

}

function getcategoryNameById($cat_id){
	$CI = &get_instance();
	$planReady = '';
	$subTasks = $CI->CommonMdl->getRow('tbl_project_category', 'category_name', array('project_category_id' => $cat_id, 'category_delete_status' => 'no'));
	if(!empty($subTasks)){
		$planReady = $subTasks->category_name;
	}
	return $planReady;
}


function getTenderUpdatedCallByProjectId($project_id){
	$CI = &get_instance();

	$whereCondiTender = '';
	$whereCondisubtenderTender = '';
	$userId = $CI->session->userdata('cv_user_id');

	if ($project_id > 0) {
		$whereCondiTender = " AND p.project_id = '$project_id'";
		$whereCondisubtenderTender = " AND project_id = '$project_id'";
	}
	$ordinals = [
		" -",
		"First Call",
		"Second Call",
		"Third Call",
		"Fourth Call",
		"Fifth Call",
		"Sixth Call",
		"Seventh Call",
		"Eighth Call",
		"Ninth Call",
		"Tenth Call",
		"Eleventh Call",
		"Twelfth Call",
		"Thirteenth Call",
		"Fourteenth Call",
		"Fifteenth Call",
		"Sixteenth Call",
		"Seventeenth Call",
		"Eighteenth Call",
		"Nineteenth Call",
		"Twentieth Call",
		"Twenty-First Call",
		"Twenty-Second Call",
		"Twenty-Third Call",
		"Twenty-Fourth Call",
		"Twenty-Fifth Call",
		"Twenty-Sixth Call",
		"Twenty-Seventh Call",
		"Twenty-Eighth Call",
		"Twenty-Ninth Call",
		"Thirtieth Call"
	];


        $tenderCallArrayData = $CI->CommonMdl->rawQueryObj("
					SELECT c.*,
						p.project_title,
						a.agency_name AS department_name,
						cnt.cntCall
					FROM tbl_project_add_new_call c
					LEFT JOIN tbl_project p ON p.project_id = c.project_id
					LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
					-- Subquery for last inserted record per project
					INNER JOIN (
						SELECT project_id, MAX(id) AS max_id
						FROM tbl_project_add_new_call
						WHERE status = 0 $whereCondisubtenderTender
						GROUP BY project_id
					) latest ON latest.project_id = c.project_id AND latest.max_id = c.id
					-- Subquery for count of all calls per project
					LEFT JOIN (
						SELECT project_id, COUNT(*) AS cntCall
						FROM tbl_project_add_new_call
						WHERE status = 0 $whereCondisubtenderTender
						GROUP BY project_id
					) cnt ON cnt.project_id = c.project_id
					WHERE c.status = 0 $whereCondiTender
				");

				$tenderCallArr = [];

				if (!empty($tenderCallArrayData)) {
					foreach ($tenderCallArrayData as $tenpubDAta) {
						// print_data($tenpubDAta);
						$tenpubDAta->cntCall = $ordinals[(int)$tenpubDAta->cntCall];
						$tenpubDAta->callStatus = $tenpubDAta->tender_successful;
						$tenderCallArr[$tenpubDAta->project_id] = $tenpubDAta;
					}
				}
                if(isset($tenderCallArr[$project_id])){
					return $tenderCallArr[$project_id];
				}else{
					return  $tenderCallArr;
				}

}



function cs_committee_approval($csCommitteeApprovalVal){

	 $csCommitteeApprovalResponse = '-';
		if (isset($csCommitteeApprovalVal)) {
			switch ($csCommitteeApprovalVal) {
				case 1:
					$csCommitteeApprovalResponse = 'Completed';
					break;
				case 2:
					$csCommitteeApprovalResponse = 'Pending';
					break;
				case 3:
					$csCommitteeApprovalResponse = 'Not Required';
					break;
			}
		}
	return  $csCommitteeApprovalResponse;
}


function mantri_parishad_approval($mantriParishadApprovalVal){

	$mantriCommitteeApprovalResponse = '-';
	if (isset($mantriParishadApprovalVal)) {
		switch ($mantriParishadApprovalVal) {
			case 1:
				$mantriCommitteeApprovalResponse = 'Completed';
				break;
			case 2:
				$mantriCommitteeApprovalResponse = 'Pending';
				break;
			case 3:
				$mantriCommitteeApprovalResponse = 'Not Required';
				break;
		}
	}
	return  $mantriCommitteeApprovalResponse;
}

function sfc_efc_psc_approvals($sfcEfcPscApprovalsVal){
 $sfcEfcPscApprovalsValResponse ='';
	if (isset($sfcEfcPscApprovalsVal)) {
		switch ($sfcEfcPscApprovalsVal) {
			case 1:
				$sfcEfcPscApprovalsValResponse = 'Completed';
				break;
			case 2:
				$sfcEfcPscApprovalsValResponse = 'Pending';
				break;
			case 3:
				$sfcEfcPscApprovalsValResponse = 'Not Required';
				break;
		}
	}
	return  $sfcEfcPscApprovalsValResponse;
}

function project_priority($projectPriorityVal){

		$response = '';
		if ($projectPriorityVal == 1) {
			$response =  "High";
		} elseif ($projectPriorityVal == 2) {
			$response =  "Medium";
		} elseif ($projectPriorityVal == 3) {
			$response = "Low";
		}
	return $response ;
}

function is_critical_project($criticalProject){
	$response = '';
		if ($criticalProject == '1') {
			$response =  "Yes";
		} elseif ($criticalProject == '0') {
			$response =  "No";
		}
	return $response ;


}

function remark_letest($projectId){
    $CI = &get_instance();

	if($projectId > 0){

		$query = "
			SELECT r.*, u.user_full_name AS created_by_name
			FROM tbl_project_remark r
			LEFT JOIN tbl_user u ON u.user_id = r.created_by
			WHERE r.fk_project_id = $projectId
			ORDER BY r.id DESC
			LIMIT 1
		";

		$LastRemarkDetails = $CI->CommonMdl->SinglerawQueryObj($query);
	}else{
		$LastRemarkDetails =[];
	}

    return $LastRemarkDetails;
}


function getAgencyWiseFundingProjectAndAmount($agency_id){
    $CI = &get_instance();
	$data['simhasthProjects'] = 0;
	$data['departmentProject'] = 0;
	$getprojectDetails = $CI->CommonMdl->getResult('tbl_project','*',array('executing_agency_id'=>$agency_id,'project_status'=>1));
	if(!empty($getprojectDetails) && count($getprojectDetails) > 0){
		foreach($getprojectDetails as $key=>$project){
			if(isset($project->budget_type) && $project->budget_type!=''){
				$fundingAgencies = explode(",",$project->budget_type);
				if(!empty($fundingAgencies) && count($fundingAgencies)> 0){
					foreach($fundingAgencies as $akey=>$agency){
						if($agency==223){
							$data['simhasthProjects'] = $data['simhasthProjects'] + 1;
						}else{
							$data['departmentProject'] = $data['departmentProject'] + 1;
						}
					}
				}
			}
		}
	}
	return $data;
}

function projectTenderUpdatedCall($condi=[]){
	$CI = &get_instance();
	$user_id = $CI->session->userdata('cv_user_id');
            $query = "SELECT
                    tbl_project.*,
                    SUM(CASE WHEN tbl_project.call_count = 1 THEN 1 ELSE 0 END) AS first_call_ongoing,
                    SUM(CASE WHEN tbl_project.call_count = 2 THEN 1 ELSE 0 END) AS second_call_ongoing,
                    SUM(CASE WHEN tbl_project.call_count = 3 THEN 1 ELSE 0 END) AS third_call_ongoing,
                    SUM(CASE WHEN tbl_project.call_count = 4 THEN 1 ELSE 0 END) AS fourth_call_ongoing,
                    SUM(CASE WHEN tbl_project.call_count = 5 THEN 1 ELSE 0 END) AS fifth_call_ongoing,
                    SUM(CASE WHEN tbl_project.call_count = 6 THEN 1 ELSE 0 END) AS six_call_ongoing
                FROM
                    tbl_project
				LEFT JOIN tbl_project_add_new_call ON tbl_project_add_new_call.project_id = tbl_project.project_id
                WHERE tbl_project.project_status = 1 AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ";

        $result = $CI->CommonMdl->SinglerawQueryObj($query);


    return $result;

}

function getProjectwiseManpowerDetails($project_id){

	$manPowerCount = 'NO';
	$ci = &get_instance();
	$total = $ci->db->select('SUM(no_of_manpower) as totalManpower')
		->from('tbl_project_manpower_machinery')
		->where('project_id', $project_id)
		->get()
		->row_array()['totalManpower'];
	return ($total > 0) ? $total : $manPowerCount;

}

function getStackHolderIdsByAgencyId($agency_id){
	$manPowerCount = 'NO';
	$ci = &get_instance();
	$commaSaperated =[];
	$allStackHolders = $ci->CommonMdl->getResult('tbl_agency_mapped_stackholders', '*', array('executing_agency_id' => $agency_id,'is_mapped' =>1));
	if(!empty($allStackHolders)){
		foreach($allStackHolders as $key=>$stack){
			// if($key==0){
				array_push($commaSaperated,$stack->project_department_id);
			// }else{
			// 	$commaSaperated .=', '.$stack->project_department_id;
			// }
		}
	}
	return $commaSaperated ;
}

#===================================04-08-2025 BY Akhil ==========================
if (!function_exists('geFrequencyType')) {
    function geFrequencyType($code) {
        switch ($code) {
            case '1':
                return 'Weekly';
            case '2':
                return 'Fortnightly';
            case '3':
                return 'Monthly';
            case '4':
                return 'Quarterly';
            default:
                return 'N/A';
        }
    }
}

if (!function_exists('get_status_badge')) {
    function get_status_badge($status) {
        if ($status == 1) {
            return '<span class="badge bg-success">Completed</span>';
        } else {
            return '<span class="badge bg-danger">Pending</span>';
        }
    }
}


#===================================06-08-2025 BY Akhil ==========================

if (!function_exists('get_inspection_photos')) {
    function get_inspection_photos($inspection_reports_id) {
        $CI =& get_instance();
        $CI->load->database(); // Load DB instance if not already loaded

        $CI->db->select('photo_path');
        $CI->db->from('tbl_project_inspection_photos');
        $CI->db->where('inspection_reports_id', $inspection_reports_id);
        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return $query->result(); // returns array of objects with photo_path
        } else {
            return [];
        }
    }
}


if (!function_exists('get_inspection_photos_by_inspection_summary_id')) {
    function get_inspection_photos_by_inspection_summary_id($inspection_summary_id) {

        $CI =& get_instance();
        $CI->load->database();

        // Step 1: Get all inspection report IDs from action_taken_summary_id
        $CI->db->select('id');
        $CI->db->from('tbl_project_inspection_reports');
        $CI->db->where('inspection_summary_id', $inspection_summary_id);
        $reportQuery = $CI->db->get();

        if ($reportQuery->num_rows() == 0) {
            return [];
        }

        $inspection_report_ids = array_column($reportQuery->result_array(), 'id');

        // Step 2: Get all photos for those inspection report IDs
        $CI->db->select('inspection_reports_id, photo_path');
        $CI->db->from('tbl_project_inspection_photos');
        $CI->db->where_in('inspection_reports_id', $inspection_report_ids);
        $photoQuery = $CI->db->get();

        if ($photoQuery->num_rows() > 0) {
            return $photoQuery->result(); // All photos
        } else {
            return [];
        }
    }
}


if (!function_exists('get_inspection_photos_by_action_taken')) {
    function get_inspection_photos_by_action_taken($action_taken_summary_id) {

        $CI =& get_instance();
        $CI->load->database();

        // Step 1: Get all inspection report IDs from action_taken_summary_id
        $CI->db->select('id');
        $CI->db->from('tbl_project_inspection_reports');
        $CI->db->where('action_taken_summary_id', $action_taken_summary_id);
        $reportQuery = $CI->db->get();

        if ($reportQuery->num_rows() == 0) {
            return [];
        }

        $inspection_report_ids = array_column($reportQuery->result_array(), 'id');

        // Step 2: Get all photos for those inspection report IDs
        $CI->db->select('inspection_reports_id, photo_path');
        $CI->db->from('tbl_project_inspection_photos');
        $CI->db->where_in('inspection_reports_id', $inspection_report_ids);
        $photoQuery = $CI->db->get();

        if ($photoQuery->num_rows() > 0) {
            return $photoQuery->result(); // All photos
        } else {
            return [];
        }
    }
}


if (!function_exists('getstatusFormInspectionSummaryId')) {

    function getstatusFormInspectionSummaryId($summary_id)
    {
          $CI =& get_instance();

			$CI->db->select('tbl_project_inspection_reports.*, tbl_inspection_action_taken_summery.atr_observation_status');
			$CI->db->from('tbl_project_inspection_reports');

			// The JOIN condition
			$CI->db->join(
				'tbl_inspection_action_taken_summery',
				'tbl_inspection_action_taken_summery.id = tbl_project_inspection_reports.action_taken_summary_id',
				'left' // Use 'left', 'inner', or 'right' depending on your requirements
			);

			$CI->db->where('tbl_project_inspection_reports.inspection_summary_id', $summary_id);
			$CI->db->order_by('tbl_project_inspection_reports.id', 'DESC'); // latest pehle

			$allData = $CI->db->get()->result();



			$inspection_remark = '';
			$report_file = '';
			$inspection_date = '';
			$action_taken_date = '';
			$action_taken_approved_date = '';
			$action_taken_approved_remark = '';
			$action_taken_approved_user_id = 0;

			$inspection_status = 0;
			$action_taken_status = 0;
			$atr_summery_closer_status = 0;
			$action_taken_approved_status = 0;
			$action_taken_summary_id = '';
			$atr_observation_status = 0;


			foreach ($allData as $row) {

				// ✅ MAX type status
				if ($row->inspection_status == 1) {
					$inspection_status = 1;
				}

				if ($row->atr_observation_status == 1) {
					$atr_observation_status = 1;
				}

				if ($row->action_taken_status == 1) {
					$action_taken_status = 1;
				}
				if ($row->atr_summery_closer_status == 1) {
					$atr_summery_closer_status = 1;
				}

				if ($row->action_taken_approved_status == 1) {
					$action_taken_approved_status = 1;
				}
				if ($row->action_taken_summary_id == 1) {
					$action_taken_summary_id =  $row->action_taken_summary_id;
				}

				// ✅ NON EMPTY TEXT / FILE / DATES (jo pehle mile wahi set)
				if (empty($inspection_remark) && !empty($row->inspection_remark)) {
					$inspection_remark = $row->inspection_remark;
				}

				if (empty($report_file) && !empty($row->report_file)) {
					$report_file = $row->report_file;
				}

				if (empty($inspection_date) && !empty($row->inspection_date)) {
					$inspection_date = $row->inspection_date;
				}

				if (empty($action_taken_date) && !empty($row->action_taken_date)) {
					$action_taken_date = $row->action_taken_date;
				}

				if (empty($action_taken_approved_date) && !empty($row->action_taken_approved_date)) {
					$action_taken_approved_date = $row->action_taken_approved_date;
				}

				if (empty($action_taken_approved_remark) && !empty($row->action_taken_approved_remark)) {
					$action_taken_approved_remark = $row->action_taken_approved_remark;
				}

				if ($action_taken_approved_user_id == 0 && !empty($row->action_taken_approved_user_id)) {
					$action_taken_approved_user_id = $row->action_taken_approved_user_id;
				}
			}

				$finalData = [
				'action_taken_summary_id' => $action_taken_summary_id,
				'atr_observation_status' => $atr_observation_status,
				'inspection_status' => $inspection_status,
				'action_taken_status' => $action_taken_status,
				'atr_summery_closer_status' => $atr_summery_closer_status,
				'action_taken_approved_status' => $action_taken_approved_status,

				'inspection_remark' => $inspection_remark,
				'report_file' => $report_file,
				'inspection_date' => $inspection_date,
				'action_taken_date' => $action_taken_date,
				'action_taken_approved_date' => $action_taken_approved_date,
				'action_taken_approved_remark' => $action_taken_approved_remark,
				'action_taken_approved_user_id' => $action_taken_approved_user_id
			];

			return $finalData;

    }
}

if (!function_exists('getstatusFormActiontakenSummaryId')) {

    function getstatusFormActiontakenSummaryId($summary_id)
    {
          $CI =& get_instance();



			$CI->db->select('tbl_project_inspection_reports.*, tbl_inspection_action_taken_summery.atr_observation_status');
			$CI->db->from('tbl_project_inspection_reports');

			// The JOIN condition
			$CI->db->join(
				'tbl_inspection_action_taken_summery',
				'tbl_inspection_action_taken_summery.id = tbl_project_inspection_reports.action_taken_summary_id',
				'left' // Use 'left', 'inner', or 'right' depending on your requirements
			);

			$CI->db->where('tbl_project_inspection_reports.action_taken_summary_id', $summary_id);
			$CI->db->order_by('tbl_project_inspection_reports.id', 'DESC'); // latest pehle

			$allData = $CI->db->get()->result();

			$inspection_remark = '';
			$report_file = '';
			$inspection_date = '';
			$action_taken_date = '';
			$action_taken_approved_date = '';
			$action_taken_approved_remark = '';
			$action_taken_approved_user_id = 0;

			$inspection_status = 0;
			$action_taken_status = 0;
			$action_taken_approved_status = 0;
			$action_taken_summary_id = '';
			$atr_observation_status = 0;


			foreach ($allData as $row) {

				// ✅ MAX type status
				if ($row->inspection_status == 1) {
					$inspection_status = 1;
				}
				if ($row->atr_observation_status == 1) {
					$atr_observation_status = 1;
				}

				if ($row->action_taken_status == 1) {
					$action_taken_status = 1;
				}

				if ($row->action_taken_approved_status == 1) {
					$action_taken_approved_status = 1;
				}
				if ($row->action_taken_summary_id == 1) {
					$action_taken_summary_id =  $row->action_taken_summary_id;
				}

				// ✅ NON EMPTY TEXT / FILE / DATES (jo pehle mile wahi set)
				if (empty($inspection_remark) && !empty($row->inspection_remark)) {
					$inspection_remark = $row->inspection_remark;
				}

				if (empty($report_file) && !empty($row->report_file)) {
					$report_file = $row->report_file;
				}

				if (empty($inspection_date) && !empty($row->inspection_date)) {
					$inspection_date = $row->inspection_date;
				}

				if (empty($action_taken_date) && !empty($row->action_taken_date)) {
					$action_taken_date = $row->action_taken_date;
				}

				if (empty($action_taken_approved_date) && !empty($row->action_taken_approved_date)) {
					$action_taken_approved_date = $row->action_taken_approved_date;
				}

				if (empty($action_taken_approved_remark) && !empty($row->action_taken_approved_remark)) {
					$action_taken_approved_remark = $row->action_taken_approved_remark;
				}

				if ($action_taken_approved_user_id == 0 && !empty($row->action_taken_approved_user_id)) {
					$action_taken_approved_user_id = $row->action_taken_approved_user_id;
				}
			}

				$finalData = [
				'action_taken_summary_id' => $action_taken_summary_id,
				'inspection_status' => $inspection_status,
				'atr_observation_status' => $atr_observation_status,
				'action_taken_status' => $action_taken_status,
				'action_taken_approved_status' => $action_taken_approved_status,
				'inspection_remark' => $inspection_remark,
				'report_file' => $report_file,
				'inspection_date' => $inspection_date,
				'action_taken_date' => $action_taken_date,
				'action_taken_approved_date' => $action_taken_approved_date,
				'action_taken_approved_remark' => $action_taken_approved_remark,
				'action_taken_approved_user_id' => $action_taken_approved_user_id
			];



			return $finalData;

    }
}




if (!function_exists('get_project_inspection_summary')) {
    function get_project_inspection_summary($projectId)
    {
        $CI =& get_instance();

        $sql = "SELECT
                    COUNT(r.id) AS total_inspections,
                    SUM(CASE WHEN r.inspection_status = 0 THEN 1 ELSE 0 END) AS total_pending,
                    SUM(CASE WHEN r.inspection_status = 1 THEN 1 ELSE 0 END) AS total_completed,
                    MAX(r.inspection_date) AS last_inspection_date
                FROM tbl_project_inspection_reports r
                JOIN tbl_project_inspection_allotments a ON r.inspection_allotments_id = a.id
                WHERE a.project_id = ?
                AND a.is_deleted = 0";

        $query = $CI->db->query($sql, [$projectId]);
        $result = $query->row();

        return [
            'total' => (int) ($result->total_inspections ?? 0),
            'pending' => (int) ($result->total_pending ?? 0),
            'completed' => (int) ($result->total_completed ?? 0),
            'last_inspection_date' => $result->last_inspection_date ?: null
        ];
    }
}


if (!function_exists('get_project_photo_summary')) {
    function get_project_photo_summary($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        // Count total photos and get latest created_on
        $CI->db->select('COUNT(*) as total_photos, MAX(created_on) as last_uploaded');
        $CI->db->from('tbl_project_photo');
        $CI->db->where('project_id', $project_id);
        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return $query->row(); // returns ->total_photos and ->last_uploaded
        } else {
            return (object)[
                'total_photos' => 0,
                'last_uploaded' => null
            ];
        }
    }
}



if (!function_exists('get_manpower_machinery_summary')) {
    function get_manpower_machinery_summary($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        // Prepare query
        $CI->db->select('MAX(created_on) as last_created, COUNT(DISTINCT manpower_machinery_date) as total_days');
        $CI->db->from('tbl_project_manpower_machinery');
        $CI->db->where('project_id', $project_id);
        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return $query->row(); // returns ->last_created and ->total_days
        } else {
            return (object)[
                'last_created' => null,
                'total_days' => 0
            ];
        }
    }
}


if (!function_exists('get_kpi_summary')) {
    function get_kpi_summary($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select('COUNT(*) as total_kpi');
        $CI->db->from('tbl_project_kpis');
        $CI->db->where('project_id', $project_id);
        $query = $CI->db->get();

        $result = $query->row();
        $total = $result->total_kpi;

        return (object)[
            'is_kpi_added' => $total > 0 ? 'Yes' : 'No',
            'total_kpi' => $total
        ];
    }
}

if (!function_exists('get_project_feature_summary')) {
    function get_project_feature_summary($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select('COUNT(*) as total');
        $CI->db->from('tbl_project_features');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('is_deleted !=', 2); // Ignore deleted features
        $query = $CI->db->get();

        $result = $query->row();
        $total = $result->total;

        return (object)[
            'has_features' => $total > 0 ? 'Yes' : 'No',
            'total_features' => $total
        ];
    }
}


if (!function_exists('get_design_drawing_summary')) {
    function get_design_drawing_summary($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        // Status mapping
        $statusMap = [
            1 => 'Submitted',
            2 => 'Approval Pending',
            3 => 'Approved',
            4 => 'Rejected'
        ];

        // Initialize summary with default values
        $summary = [
            'total_drawings' => 0,
            'status_counts'  => [
              //  'Not Updated' => 0,
                'Submitted' => 0,
                'Approval Pending' => 0,
                'Approved' => 0,
             //   'Rejected' => 0
            ],
          //  'last_status' => 'Not Updated',
            'last_updated_on' => null
        ];

        // Get status-wise counts (including blank)
        $CI->db->select('design_drawing_status, COUNT(*) as cnt');
        $CI->db->from('tbl_project_design_drawing');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('is_deleted !=', 2);
        $CI->db->group_by('design_drawing_status');
        $statusCounts = $CI->db->get()->result();

        // Calculate total and map counts
        $total = 0;
        foreach ($statusCounts as $row) {
            $total += $row->cnt;

            if (!empty($row->design_drawing_status) && isset($statusMap[$row->design_drawing_status])) {
                $summary['status_counts'][$statusMap[$row->design_drawing_status]] = $row->cnt;
            } else {
              //  $summary['status_counts']['Not Updated'] += $row->cnt;
            }
        }
        $summary['total_drawings'] = $total;

        // Get last status and last updated date
        if ($total > 0) {
            $CI->db->select('design_drawing_status, created_on');
            $CI->db->from('tbl_project_design_drawing');
            $CI->db->where('project_id', $project_id);
            $CI->db->where('is_deleted !=', 2);
            $CI->db->order_by('created_on', 'DESC');
            $CI->db->limit(1);
            $last = $CI->db->get()->row();

            if (!empty($last)) {
                if (!empty($last->design_drawing_status) && isset($statusMap[$last->design_drawing_status])) {
                    $summary['last_status'] = $statusMap[$last->design_drawing_status];
                } else {
                    $summary['last_status'] = 'Not Updated';
                }
                $summary['last_updated_on'] = $last->created_on;
            }
        }

        return (object)$summary;
    }
}


if (!function_exists('getApprovalClass')) {
    function getApprovalClass($approvalStatus)
    {
        switch ($approvalStatus) {
            case 1:
                return 'bg-green text-white';
            case 2:
                return 'bg-red text-white';
            case 3:
                return 'bg-gray';
            default:
                return '';
        }
    }
}

if (!function_exists('getTenderCallStatusClass')) {
    function getTenderCallStatusClass($status)
    {
        switch ($status) {
            case 1:
                return 'bg-green-text-white';
            case 0:
                return 'bg-red-text-white';
            default:
                return 'bg-yellow';
        }
    }
}


if (!function_exists('get_last_photo_info')) {
    function get_last_photo_info($project_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        // Fetch latest photo date and total count in one go
        $result = $CI->db
            ->select('MAX(created_on) as last_date, COUNT(*) as total_photos')
            ->from('tbl_project_photo')
            ->where('project_id', $project_id)
            ->get()
            ->row();

        // Handle cases with no records
        $lastDate = !empty($result->last_date) ? $result->last_date : null;
        $totalPhotos = !empty($result->total_photos) ? (int)$result->total_photos : 0;

        return [
            'last_date' => $lastDate,          // Latest photo upload date (raw DB format)
            // 'last_date' => $lastDate ? date('d-m-Y', strtotime($lastDate)) : null,  // uncomment for formatted date
            'total_photos' => $totalPhotos     // Total photo count
        ];
    }
}

if (!function_exists('get_last_photo_task_activity_info')) {

    function get_last_photo_task_activity_info($project_id)
    {
        $CI =& get_instance(); //  CodeIgniter instance
        $CI->load->model('CommonMdl');

        // ---------------- Get project photos ----------------
        $photoList = $CI->CommonMdl->getResult('tbl_project_photo', '*',['project_id' => $project_id], ['col_name' => 'id', 'order' => 'DESC']);

        foreach ($photoList as &$p) {
            $p->type = 'photo';
            $p->file_name = $p->photo_name;
            $p->file_title = $p->photo_title;

            $fileExt = strtolower(pathinfo($p->photo_name, PATHINFO_EXTENSION));
            $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
            $p->media_type = $isVideo ? 'video' : 'image';
            $folderPath = $isVideo ? 'uploads/location_document/' : 'uploads/location_document/';
            $p->file_url = base_url($folderPath . $p->photo_name);
        }
        unset($p);

        // ---------------- Get task/activity media ----------------
        $taskActivityList = $CI->CommonMdl->getResult(
            'tbl_project_task_activity',
            '*',
            ['project_id' => $project_id],
            ['col_name' => 'project_task_activity_id', 'order' => 'DESC']
        );

        $activityMedia = [];
        foreach ($taskActivityList as $activity) {
            $mediaFields = [
                $activity->activity_image1,
                $activity->activity_image2,
                $activity->activity_image3,
                $activity->activity_image4,
                $activity->activity_image5,
                $activity->activity_video1,
                $activity->activity_video2,
            ];

            foreach ($mediaFields as $file) {
                if (empty($file)) continue;

                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
                $mediaType = $isVideo ? 'video' : 'image';
                $folderPath = $isVideo ? 'uploads/activity_videos/' : 'uploads/activity_images/';

                $activityMedia[] = (object)[
                    'type' => 'task_activity',
                    'media_type' => $mediaType,
                    'file_name' => $file,
                    'file_title' => $activity->activity_title,
                    'file_url' => base_url($folderPath . $file),
                    'created_on' => $activity->created_on,
                    'created_by' => $activity->created_by
                ];
            }
        }

        // ---------------- Merge both ----------------
        $combinedMedia = array_merge($photoList, $activityMedia);

        // ---------------- Get summary ----------------
        $totalPhotos = count($combinedMedia);
        $lastDate = !empty($combinedMedia)
            ? max(array_map(function ($m) { return $m->created_on; }, $combinedMedia))
            : null;

        // ---------------- Return compact result ----------------
        return [
            'last_date' => $lastDate,
            // 'last_date' => $lastDate ? date('d-m-Y', strtotime($lastDate)) : null, // optional formatted date
            'total_photos' => $totalPhotos
        ];
    }
}


if (!function_exists('get_project_combined_media')) {

    function get_project_combined_media($project_id)
    {
        $CI =& get_instance();
        $CI->load->model('CommonMdl');

        $photoList = $CI->CommonMdl->getResult(
            'tbl_project_photo',
            '*',
            ['project_id' => $project_id,'is_deleted'=>0],
            ['col_name' => 'id', 'order' => 'DESC']
        );

        foreach ($photoList as &$p) {
            $p->type = 'photo';
            $p->file_name = $p->photo_name;
            $p->file_title = $p->photo_title;

            // File extension check
            $fileExt = strtolower(pathinfo($p->photo_name, PATHINFO_EXTENSION));
			$webImageName = pathinfo($p->photo_name, PATHINFO_FILENAME);
            $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);

            $p->media_type = $isVideo ? 'video' : 'image';
            $folderPath = $isVideo ? 'uploads/location_document/' : 'uploads/location_document/';
			if(!$isVideo){
				$p->file_url = base_url($folderPath . $webImageName.'.webp');
			}else{
            	$p->file_url = base_url($folderPath . $p->photo_name);
			}
        }
        unset($p);

        // ---------------- Get task/activity media ----------------
        $taskActivityList = $CI->CommonMdl->getResult(
            'tbl_project_task_activity',
            '*',
            ['project_id' => $project_id],
            ['col_name' => 'project_task_activity_id', 'order' => 'DESC']
        );

        $activityMedia = [];
        foreach ($taskActivityList as $activity) {
            $mediaFields = [
                $activity->activity_image1,
                $activity->activity_image2,
                $activity->activity_image3,
                $activity->activity_image4,
                $activity->activity_image5,
                $activity->activity_video1,
                $activity->activity_video2,
            ];

            foreach ($mediaFields as $file) {
                if (empty($file)) continue;

                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
				$webImageName = pathinfo($file, PATHINFO_FILENAME);
                $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
                $mediaType = $isVideo ? 'video' : 'image';
                $folderPath = $isVideo ? 'uploads/activity_videos/' : 'uploads/activity_images/';

				if($mediaType=='image'){
					$urlupdated = base_url($folderPath . $webImageName.'.webp');
				}else{
					$urlupdated = base_url($folderPath . $file);
				}

                $activityMedia[] = (object)[
                    'type' => 'task_activity',
                    'media_type' => $mediaType,
                    'file_name' => $file,
                    'file_title' => $activity->activity_title,
                    'file_url' =>$urlupdated ,
                    'created_on' => $activity->updated_on,
                    'created_by' => $activity->updated_by,
                ];
            }
        }

        // ---------------- Merge both ----------------
        $combinedMedia = array_merge($photoList, $activityMedia);

        // ---------------- Sort by date ----------------
        usort($combinedMedia, function ($a, $b) {
            return strtotime($b->created_on) - strtotime($a->created_on);
        });

        return $combinedMedia;
    }
}



if (!function_exists('get_project_activity_imageVideo')) {

    function get_project_activity_imageVideo($activity_id = 8315)
    {
        $CI =& get_instance();
        $CI->load->model('CommonMdl');

        $taskActivityList = $CI->CommonMdl->getResult(
            'tbl_project_task_activity',
            '*',
            ['project_task_activity_id' => $activity_id],
            ['col_name' => 'project_task_activity_id', 'order' => 'DESC']
        );

        $activityMedia = [];
        foreach ($taskActivityList as $activity) {
            $mediaFields = [
                $activity->activity_image1,
                $activity->activity_image2,
                $activity->activity_image3,
                $activity->activity_image4,
                $activity->activity_image5,
                $activity->activity_video1,
                $activity->activity_video2,
            ];

            foreach ($mediaFields as $file) {
                if (empty($file)) continue;

                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $isVideo = in_array($fileExt, ['mp4', 'mov', 'avi', 'webm']);
                $mediaType = $isVideo ? 'video' : 'image';
                $folderPath = $isVideo ? 'uploads/activity_videos/' : 'uploads/activity_images/';

                $activityMedia[] = (object)[
                    'type' => 'task_activity',
                    'media_type' => $mediaType,
                    'file_name' => $file,
                    'file_title' => $activity->activity_title,
                    'file_url' => base_url($folderPath . $file),
                    'created_on' => $activity->created_on,
                    'created_by' => $activity->created_by
                ];
            }
        }

        // ---------------- Merge both ----------------
        $combinedMedia =  $activityMedia;

        // ---------------- Sort by date ----------------
        usort($combinedMedia, function ($a, $b) {
            return strtotime($b->created_on) - strtotime($a->created_on);
        });

        // ---------------- Return data ----------------
        return $combinedMedia;
    }
}




// if (!function_exists('get_last_photo_info')) {
//     function get_last_photo_info($project_id)
//     {
//         $CI =& get_instance();
//         $CI->load->database();

//         // Get last photo date
//         $CI->db->select('created_on');
//         $CI->db->from('tbl_project_photo');
//         $CI->db->where('project_id', $project_id);
//         $CI->db->where('status', 0);
//         $CI->db->order_by('created_on', 'DESC');
//         $CI->db->limit(1);
//         $query = $CI->db->get();

//         $lastPhotoDate = null;
//         if ($query->num_rows() > 0) {
//             $lastPhotoDate = $query->row()->created_on;
//         }

//         // Get total photos count
//         $CI->db->from('tbl_project_photo');
//         $CI->db->where('project_id', $project_id);
//         $CI->db->where('status', 0);
//         $totalPhotos = $CI->db->count_all_results();

//         return [
//             'last_date' => $lastPhotoDate, // last photo date
//             'total_photos' => $totalPhotos // total count
//         ];
//     }
// }

if (!function_exists('getDonorAgenciesAndAmounts')) {
    function getDonorAgenciesAndAmounts($project_id) {
        $CI = &get_instance();

        $CI->db->select('project_id,agency_id, fund_sanctioned_amount');
        $CI->db->from('tbl_project_donar_agency_mapping');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        }

        return [];
    }
}

if (!function_exists('getLatestManpowerMachineryData')) {
    function getLatestManpowerMachineryData($project_id) {
        $CI = &get_instance();

        $CI->db->where('project_id', $project_id);
        $CI->db->order_by('created_on', 'DESC');
        $CI->db->limit(1);
        $query = $CI->db->get('tbl_project_manpower_machinery');

        if ($query->num_rows() > 0) {
            return $query->row();  // returns single object
        }

        return null;
    }
}

if (!function_exists('getProjectNocStatusCount')) {
    function getProjectNocStatusCount($project_id) {
        $ci =& get_instance();
        $ci->load->database();

        $query = $ci->db->query("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN noc_status = 0 THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN noc_status = 1 THEN 1 ELSE 0 END) AS completed
            FROM tbl_project_noc
            WHERE project_id = ?", [$project_id]);

        return $query->row_array();  // returns associative array: ['total' => x, 'pending' => y, 'completed' => z]
    }
}

function getQuarterNumber($date){
    $time = strtotime($date);
    $year = (int)date('Y', $time);
    $month = (int)date('n', $time);
    // Determine quarter (1 to 4)
    if ($month >= 1 && $month <= 3) {
        $quarter = 1;
    } elseif ($month >= 4 && $month <= 6) {
        $quarter = 2;
    } elseif ($month >= 7 && $month <= 9) {
        $quarter = 3;
    } else {
        $quarter = 4;
    }
    $baseYear = 2024;
    $yearDiff = $year - $baseYear;

    return ($yearDiff * 4) + $quarter;
}


if (!function_exists('get_project_fund_sources')) {
    function get_project_fund_sources($project_id, $status = 1) // Added a default status parameter
    {
        $CI =& get_instance(); // Get CI instance
        $CI->load->database(); // Load DB if not loaded

        $sql = "
            SELECT
                pam.project_id,
                pam.fund_sanctioned_amount,
                pam.agency_id,
                a.agency_name,
                ar.agency_role_name,
                ar.agency_role_id,
                CASE
                    WHEN ar.agency_role_id = 4 THEN 'Department Fund'
                    ELSE CONCAT(a.agency_name, ' ')
                END AS fund_source
            FROM tbl_project_donar_agency_mapping pam
            JOIN tbl_agency a ON pam.agency_id = a.agency_id
            JOIN tbl_agency_role ar ON a.agency_role_id = ar.agency_role_id
            WHERE pam.project_id = ? AND pam.status = ?
        ";

        // Pass both variables in the array. Removed the trailing ', 1'
        $query = $CI->db->query($sql, [$project_id, $status]);

        return $query->result(); // return result as array of objects
    }
}

if (!function_exists('get_project_profile_photos')) {
    function get_project_profile_photos($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select('id, project_id, photo_path, created_on');
        $CI->db->from('tbl_project_profile_photos');
        $CI->db->where('project_id', $project_id);
        $CI->db->order_by('id', 'DESC'); // latest first
        $query = $CI->db->get();

        return $query->result(); // returns array of objects
    }
}

function getProjectNameById($pid){
	$CI = &get_instance();
	$CI->db->select('tbl_project.project_title');
	$CI->db->from('tbl_project');
	$CI->db->where('tbl_project.project_id', $pid);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($pid)){
		return $result[0]->project_title;
	}else{
		return '';
	}
}


function getKmlCategoryNameById($cid){
	$CI = &get_instance();
	$CI->db->select('tbl_kml_category.category_name');
	$CI->db->from('tbl_kml_category');
	$CI->db->where('tbl_kml_category.kml_category_id', $cid);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($cid)){
		return $result[0]->category_name;
	}else{
		return '';
	}
}


function getUserNameById($id){
	$CI = &get_instance();
	$CI->db->select('tbl_user.user_full_name');
	$CI->db->from('tbl_user');
	$CI->db->where('tbl_user.user_id', $id);
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($id)){
		return $result[0]->user_full_name;
	}else{
		return '';
	}
}


function getLandingPage(){
	$CI = &get_instance();
	$cv_user_id = $CI->session->userdata('cv_user_id');
	$permData = $CI->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $cv_user_id));
	if (!empty($permData)) {
		if ($permData->officer_dashboard == 1 || $permData->officer_dashboard_menu == 1){
			return "PrimaryDashboard";
		}else if($permData->project_list == 1){
			return "master/projects";
		}else if($permData->project_list==1){
			return "master/Project_list";
		}else if($permData->view_map==1){
			return "Map";
		}else if($permData->edit_activity==1){
			return "askactivity/projectprogress";
		}else if($permData->view_demand==1){
			return "FundDemand/FundDemandList";
		}else if($permData->inspection==1){
			return "ProjectInspection/projectAssignedInspection";
		}else if($permData->field_testing==1){
			return "Fieldtest/manageAllotment";
		}else if($permData->upload_photo_video==1 || $permData->view_photo_video==1){
			return "ProjectPhotos/ProjectPhotoVideo";
		}else if($permData->manuals==1){
			return "training/manualView";
		}
	}else{
		return "PrimaryDashboard";
	}
}

function getTasksHierarchy($project_id, $parent_id = 0,$for_review = 0, $is_important=0) {
    $ci =& get_instance();
	$ci->db->select('*');
	$ci->db->from('tbl_project_task');
    $ci->db->where('project_id', $project_id);
	if($for_review==1){
		$ci->db->where('is_for_review',1);
	}
	if($is_important==1){
		$ci->db->where('is_important',1);
	}
    $ci->db->where('project_task_parent_id', $parent_id);
	$ci->db->where('task_delete_status','no');
	$ci->db->order_by('sort_order', 'ASC');
    $query = $ci->db->get();
    $tasks = $query->result_array();
	if(!empty($tasks)){
		foreach ($tasks as &$task) {
			$cond = ['project_id' => $project_id, 'project_task_id' => $task['project_task_id'],  'task_delete_status' => 'no', 'project_task_parent_id' => $parent_id];
			$type = ""; $status = ""; $taskIds = '';
			$timelines = projectSnapshotCalculation($cond, $type, $status, $taskIds);

			if(!empty($timelines)){
				unset($timelines[0]['delayedChild']);
				unset($timelines[0]['completedChild']);
				unset($timelines[0]['ontimeChild']);
				unset($timelines[0]['notstartedChild']);
				unset($timelines[0]['child']);
				$task['timelines'] = $timelines[0];
			}else{
				$task['timelines'] = [];
			}
			$task['subtasks'] = getTasksHierarchy($project_id, $task['project_task_id'],$for_review,0);

			if(empty($task['subtasks']) ){
				$task['activityList']= array();
				$ci->db->select('*');
				$ci->db->from('tbl_project_task_activity');
				$ci->db->where('project_id', $project_id);
				if($for_review==1){
					$ci->db->where('is_for_review',1);
				}
				$ci->db->where('project_task_id',$task['project_task_id']);
				$ci->db->where('activity_delete_status','no');
				$ci->db->order_by('sortOrder','asc');
				$query = $ci->db->get();
				$activityList = $query->result();
				if(!empty($activityList)){
					foreach($activityList as $akey=>$activity){
						array_push($task['activityList'], json_decode(activitySnapshot($activity)));
					}
				}
			}
		}
	}
    return $tasks;
}
function buildGanttLinks(array $nodes, $parentTaskId = null, array &$links = []) {
    foreach ($nodes as $n) {
        $thisTaskId = (int)$n['project_task_id'];
        if ($parentTaskId) {
            $links[] = [
                'id'     => "L{$parentTaskId}_{$thisTaskId}",
                'source' => $parentTaskId,
                'target' => $thisTaskId,
                'type'   => 0
            ];
        }

        if (!empty($n['activityList']) && is_array($n['activityList'])) {
            foreach ($n['activityList'] as $a) {
                $actId = is_array($a) ? $a['project_task_activity_id'] : $a->project_task_activity_id;
                $links[] = [
                    'id'     => "L{$thisTaskId}_A{$actId}",
                    'source' => $thisTaskId,
                    'target' => "A{$actId}",
                    'type'   => 0
                ];
            }
        }
        if (!empty($n['subtasks'])) {
            buildGanttLinks($n['subtasks'], $thisTaskId, $links);
        }
    }
    return $links;
}
if (!function_exists('pp_has_dep')) {
  // Try multiple ways to decide “Has Dependency”
  function pp_has_dep($idStr, $row, $map) {
    // direct flag on row wins
    $flag = pp_val($row,'has_dependency', null);
    if ($flag !== null) return (bool)$flag;

    // by hierarchical id string used in the table (e.g. "1.2.3")
    if (isset($map['idStr'][$idStr])) return true;

    // by DB-ish ids if present on the row
    foreach (['project_task_id','task_id','activity_id','id'] as $k) {
      $key = pp_val($row, $k);
      if ($key !== null && isset($map['dbId'][(string)$key])) return true;
    }
    return false;
  }
}

function getActualStartDateofTaskAndActivity($id,$text){
	$ci = &get_instance();
	$returndate = '';
	if($text=='TASK'){
		$activityIDarray=array();
		$activities = $ci->CommonMdl->getResult('tbl_project_task_activity', '*', array('project_task_id' => $id, 'activity_delete_status' => 'no'));
		if(!empty($activities)){
			foreach($activities as $key=>$activity){
				array_push($activityIDarray,$activity->project_task_activity_id);
			}
		}else{
			$subtaskIDarray=array();
			$subTasks=$ci->CommonMdl->getResult('tbl_project_task', '*', array('project_task_parent_id' => $id, 'task_delete_status' => 'no'));
			if(!empty($subTasks)){
				foreach($subTasks as $key=>$task){
					array_push($subtaskIDarray,$task->project_task_id);
				}
			}
			if(!empty($subtaskIDarray) && count($subtaskIDarray) > 0){
				$ids = implode(", ", $subtaskIDarray);
				$sql = "SELECT * FROM tbl_project_task_activity WHERE project_task_id IN ($ids) AND activity_delete_status = 'no' ";
				$activities = $ci->CustomMdl->rawQuery($sql);
				if(!empty($activities)){
					foreach($activities as $key=>$activity){
						$activity = (object)$activity;
						array_push($activityIDarray,$activity->project_task_activity_id);
					}
				}
				if(!empty($activityIDarray) && count($activityIDarray) > 0){
					$ids = implode(", ", $activityIDarray);
					// $sql = "SELECT MIN(created_on) as actual_start_date  FROM tbl_observation_history WHERE project_task_activity_id IN ($ids) ";
					$sql = "SELECT MIN(actual_start_date) as actual_start_date  FROM tbl_project_task_activity WHERE project_task_activity_id IN ($ids) ";
					$records = $ci->CustomMdl->rawQuery($sql);
					if(!empty($records)){
						$returndate  =($records[0]['actual_start_date']!='')?date('Y-m-d',strtotime($records[0]['actual_start_date'])):'';
					}
				}
			}
		}
		if(!empty($activityIDarray) && count($activityIDarray) > 0){
			$ids = implode(", ", $activityIDarray);
			// $sql = "SELECT MIN(created_on) as actual_start_date  FROM tbl_observation_history WHERE project_task_activity_id IN ($ids) ";
			$sql = "SELECT MIN(actual_start_date) as actual_start_date  FROM tbl_project_task_activity WHERE project_task_activity_id IN ($ids) ";
			$records = $ci->CustomMdl->rawQuery($sql);
			if(!empty($records)){
				$returndate  = ($records[0]['actual_start_date']!='')?date('Y-m-d',strtotime($records[0]['actual_start_date'])):'';
			}
		}
	}
	if($text=='ACTIVITY'){
		// $sql = "SELECT MIN(created_on) as actual_start_date  FROM tbl_observation_history WHERE project_task_activity_id= $id ";
		// $records = $ci->CustomMdl->rawQuery($sql);
		// if(!empty($records)){
		// 	$returndate  = ($records[0]['actual_start_date']!='')?date('Y-m-d',strtotime($records[0]['actual_start_date'])):'';
		// }
		$sql = "SELECT MIN(actual_start_date) as actual_start_date  FROM tbl_project_task_activity WHERE project_task_activity_id= $id ";
		$records = $ci->CustomMdl->rawQuery($sql);
		if(!empty($records)){
			$returndate  = ($records[0]['actual_start_date']!='')?date('Y-m-d',strtotime($records[0]['actual_start_date'])):'';
		}
	}
	return $returndate;
}
function getActivityRemarkCount($id){
	$ci = &get_instance();
	$ci->db->select('*');
	$ci->db->from('tbl_observation_history');
	$ci->db->where('remark_message !=','');
	$ci->db->where('project_task_activity_id',$id);
	$qry = $ci->db->get();
	$totalRemarks =$qry->num_rows();
	return $totalRemarks;
}

if (!function_exists('getProjectInspectionSummary')) {
    function getProjectInspectionSummary($project_id) {
        // Join allotments with reports
		$ci = &get_instance();
        $ci->db->select('r.inspection_status');
        $ci->db->from('tbl_project_inspection_allotments a');
        $ci->db->join('tbl_project_inspection_reports r', 'a.id = r.inspection_allotments_id', 'left');
        $ci->db->where('a.project_id', $project_id);
        $ci->db->where('a.is_deleted', 0);
        $query = $ci->db->get();

        $total = 0;
        $completed = 0;
        $pending = 0;

        foreach ($query->result() as $row) {
            $total++;
            if ($row->inspection_status == 1) $completed++;
            elseif ($row->inspection_status == 0) $pending++;
        }

        return [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
        ];
    }
}


if (!function_exists('getProjectBhoomiRecords')) {
    function getProjectBhoomiRecords($project_id) {
		$ci = &get_instance();
        $ci->db->select('event_type, event_date, document, photos, remark, status');
        $ci->db->from('tbl_project_bhoomipoojan_records');
        $ci->db->where('project_id', $project_id);
        $ci->db->where('is_deleted', 0);
        $ci->db->order_by('event_date', 'ASC');
        $query = $ci->db->get();
        return $query->result();
    }
}

function taskDependsOn($task_id){
	$ci = &get_instance();
	$taskName ='';
	$ci->db->select('dependent_project_task_id');
	$ci->db->from('tbl_project_task_dependencies');
	$ci->db->where('project_task_id', $task_id);
	$query = $ci->db->get();
	$depandent =  $query->result();

	if(!empty($depandent) && count($depandent)> 0){
		foreach($depandent as $key=>$task){
			if($key==0){
				$taskName .=''.getTaskNameByTaskId($task->dependent_project_task_id);
			}else{
				$taskName .=', '.getTaskNameByTaskId($task->dependent_project_task_id);
			}
		}
	}
	return $taskName;
}

function getTaskNameByTaskId($id){
	$CI = &get_instance();
	$CI->db->select('task_title');
	$CI->db->from('tbl_project_task');
	$CI->db->where('project_task_id', $id);
	$CI->db->where('task_delete_status', 'no');
	$query = $CI->db->get();
	$result =  $query->result();
	if(!empty($result) && !empty($id)){
		return $result[0]->task_title;
	}else{
		return '';
	}
}

function getProjectPlanDetails($project_id) {
    $ci =& get_instance();
    $ci->db->select('*');
    $ci->db->from('tbl_project_task');
    $ci->db->where('project_id', $project_id);
    $ci->db->where('task_delete_status', 'no');
    $ci->db->order_by('sort_order', 'ASC');
    $tasks_q = $ci->db->get();
    $tasks = $tasks_q->result_array();
    $ci->db->select('*');
    $ci->db->from('tbl_project_task_activity');
    $ci->db->where('project_id', $project_id);
    $ci->db->where('activity_delete_status', 'no');
    $acts_q = $ci->db->get();
    $activities = $acts_q->result_array();
    $activities_by_task = [];
    foreach ($activities as $act) {
        $tid = !empty($act['project_task_id']) ? $act['project_task_id'] : 0;
        if (!isset($activities_by_task[$tid])) $activities_by_task[$tid] = [];
        $activities_by_task[$tid][] = $act;
    }

    $tasks_by_id = [];
    $children_map = [];
    foreach ($tasks as $t) {
        $tasks_by_id[$t['project_task_id']] = $t;
        $pid = isset($t['project_task_parent_id']) && $t['project_task_parent_id'] ? $t['project_task_parent_id'] : 0;
        if (!isset($children_map[$pid])) $children_map[$pid] = [];
        $children_map[$pid][] = $t['project_task_id'];
    }

    $buildNode = function($taskId) use (&$buildNode, &$tasks_by_id, &$children_map, &$activities_by_task) {
        $task = $tasks_by_id[$taskId];
        $node = $task;
        $node['children'] = [];
        $node['activities'] = isset($activities_by_task[$taskId]) ? $activities_by_task[$taskId] : [];

        if (isset($children_map[$taskId]) && !empty($children_map[$taskId])) {
            foreach ($children_map[$taskId] as $childId) {
                $node['children'][] = $buildNode($childId);
            }
        }
        return $node;
    };

    $roots = isset($children_map[0]) ? $children_map[0] : [];
    $tree = [];
    foreach ($roots as $rootId) {
        $tree[] = $buildNode($rootId);
    }

    $totalTasks = 0;
    $totalActivities = 0;
    $is_valid = true;
    $invalid_leaves = [];

    $traverse = function($node) use (&$traverse, &$totalTasks, &$totalActivities, &$is_valid, &$invalid_leaves) {
        $totalTasks++;
        $acts = isset($node['activities']) ? $node['activities'] : [];
        $totalActivities += count($acts);

        if (empty($node['children']) || !is_array($node['children']) || count($node['children']) === 0) {
            if (count($acts) === 0) {
                $is_valid = false;
                $invalid_leaves[$node['project_task_id']] = $node;
            }
        } else {
            foreach ($node['children'] as $child) {
                $traverse($child);
            }
        }
    };

    foreach ($tree as $r) {
        $traverse($r);
    }
    return [
        'total_tasks' => $totalTasks,
        'total_activities' => $totalActivities,
        'is_valid' => ($is_valid==true && $totalTasks > 0 && $totalActivities > 0)?'Valid':'Not Valid'
    ];
}


function getProjectPlanTaskValidDetails($project_id) {
    $ci =& get_instance();
    $ci->db->from('tbl_project_task');
    $ci->db->where('project_id', $project_id);
    $ci->db->where('task_delete_status', 'no');
    $ci->db->order_by('sort_order', 'ASC');
    $tasks = $ci->db->get()->result_array();
    $ci->db->from('tbl_project_task_activity');
    $ci->db->where('project_id', $project_id);
    $ci->db->where('activity_delete_status', 'no');
    $activities = $ci->db->get()->result_array();
    $activities_by_task = [];
    foreach ($activities as $act) {
        $tid = (int)$act['project_task_id'];
        $activities_by_task[$tid][] = $act;
    }
    $tasks_by_id = [];
    $children_map = [];
    foreach ($tasks as $t) {
        $id  = (int)$t['project_task_id'];
        $pid = (int)($t['project_task_parent_id'] ?? 0);
        $tasks_by_id[$id] = $t;
        $children_map[$pid][] = $id;
    }
    $buildNode = function ($taskId) use (&$buildNode, $tasks_by_id, $children_map, $activities_by_task) {
        $node = $tasks_by_id[$taskId];
        $node['children']   = [];
        $node['activities'] = $activities_by_task[$taskId] ?? [];
        if (!empty($children_map[$taskId])) {
            foreach ($children_map[$taskId] as $childId) {
                $node['children'][] = $buildNode($childId);
            }
        }
        return $node;
    };
    $tree = [];
    foreach ($children_map[0] ?? [] as $rootId) {
        $tree[] = $buildNode($rootId);
    }
    $totalTasks      = 0;
    $totalActivities = 0;
    $invalid_tasks   = [];
    $validate = function ($node) use (&$validate, &$totalTasks, &$totalActivities, &$invalid_tasks) {

        $totalTasks++;
        $hasChildren   = !empty($node['children']);
        $hasActivities = !empty($node['activities']);
        $totalActivities += count($node['activities']);
        if (!$hasChildren && !$hasActivities) {
            $invalid_tasks[] = $node['task_title'];
            return false;
        }
        if ($hasChildren) {
            foreach ($node['children'] as $child) {
                if (!$validate($child)) {
                    $invalid_tasks[] = $node['task_title'];
                    return false;
                }
            }
        }
        return true;
    };
    $is_valid = true;
    foreach ($tree as $root) {
        if (!$validate($root)) {
            $is_valid = false;
        }
    }
    return [
        'total_tasks'      => $totalTasks,
        'total_activities' => $totalActivities,
        'is_valid'         => ($is_valid && $totalActivities > 0) ? 'Valid' : 'Not Valid',
        'invalid_tasks'    => array_values(array_unique($invalid_tasks))
    ];
}




function sendWhatsappTemplate($mobileNumber, $templateId, $templateData = []){
	// Base API URL
	$apiUrl = 'https://api.nextel.io/API_V2/Whatsapp/send_template/ZDMvQ2hvd3k5U0cvV0poMnZ2TkEwQT09';

	// Prepare payload
	$payload = [
		"type" => "buttonTemplate",
		"templateId" => $templateId,
		"templateLanguage" => "en",
		"sender_phone" => $mobileNumber,
		"templateArgs" => $templateData
	];

	// Encode to JSON
	$jsonPayload = json_encode($payload);

	// print_data($jsonPayload);
		// Initialize cURL
		$proxyHost = '10.115.203.2';
		$proxyPort = 8080;
		$proxyUsername = 'aamir';
		$proxyPassword = '123qwe,.';


		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $apiUrl,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $jsonPayload,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json'
			],
		]);
		// curl_setopt($curl, CURLOPT_PROXY, $proxyHost);
		// curl_setopt($curl, CURLOPT_PROXYPORT, $proxyPort);
		// curl_setopt($curl, CURLOPT_PROXYUSERPWD, "$proxyUsername:$proxyPassword");
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

		// Execute and get response
		$response = curl_exec($curl);
		// Error handling
		if (curl_errno($curl)) {
			$error_msg = curl_error($curl);
			curl_close($curl);
			return ['status' => false, 'error' => $error_msg];
		}

		curl_close($curl);

		// Return decoded response
		return json_decode($response, true);
}


if (!function_exists('get_fund_summary')) {
    function get_fund_summary($project_id, $agency_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select("
            SUM(CASE WHEN fund_request_type = 1 AND fund_amount IS NOT NULL AND fund_amount != ''
                     THEN fund_amount ELSE 0 END) AS total_fund_demand_amount,
            SUM(CASE WHEN fund_request_type = 2 AND fund_amount IS NOT NULL AND fund_amount != ''
                     THEN fund_amount ELSE 0 END) AS total_fund_relase_amount
        ");
        $CI->db->from('tbl_project_agency_fund_relase');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('agency_id', $agency_id);

        $query = $CI->db->get();
        return $query->row();
    }
}



if (!function_exists('getProjectDistrictList')) {
    function getProjectDistrictList()
    {
        $CI = &get_instance();
        $CI->load->database();

        // Fetch all project district IDs
        $projects = $CI->db->select('project_districts_id')->where('is_deleted', 0)->get('tbl_project')->result();
        $districtIds = [];

        foreach ($projects as $p) {
            if (!empty($p->project_districts_id)) {
                $ids = explode(",", $p->project_districts_id);
                foreach ($ids as $id) {
                    $districtIds[] = trim($id);
                }
            }
        }

        // Unique district IDs
        $districtIds = array_unique($districtIds);

        if (empty($districtIds)) {
            return [];
        }
        // Get district names for these IDs
        $CI->db->where_in('id', $districtIds);
        $CI->db->order_by('district_name', 'ASC');
        return $CI->db->get('tbl_districts')->result();
    }
}

if (!function_exists('getDepartmentAgencies')) {
    function getDepartmentAgencies()
    {
        $CI = &get_instance();
        $CI->load->database();

        return $CI->db
            ->order_by('agency_name', 'ASC')
            ->get('tbl_agency')
            ->result();
    }
}


if (!function_exists('getUsersAssignedProject')) {
    function getUsersAssignedProject()
    {
	    $CI = &get_instance();
        $CI->load->database();
		$userId = $CI->session->userdata('cv_user_id');


        if (empty($userId)) {
            return [];
        }

        // Where conditions
        $whereCondi  = " AND tbl_project.project_id IN (
                            SELECT project_id FROM tbl_user_project
                            WHERE user_id = " . (int)$userId . "
                            AND allowed_status = 1
                        ) ";
        $whereCondi .= " AND tbl_project.project_status = 1
                         AND tbl_project.is_deleted = 0";

        // Final SQL query
        $sql = "SELECT tbl_project.project_id, tbl_project.project_title
                FROM tbl_project
                WHERE 1 $whereCondi
                ORDER BY tbl_project.project_title ASC";

        return $CI->db->query($sql)->result();
    }
}


if (!function_exists('getInspectionReportCount')) {
    function getInspectionReportCount($projectId,$startDate)
    {
	   $CI =& get_instance();


		$result = $CI->db->select("tpia.id AS allotment_id,tpia.project_id,tpia.start_date,
				-- Completed count (inspection_status = 1)
				SUM(CASE WHEN tpir.inspection_status = 1 THEN 1 ELSE 0 END) AS completed,

				-- Pending count (0 OR NULL)
				SUM(CASE WHEN tpir.inspection_status = 0 OR tpir.inspection_status IS NULL THEN 1 ELSE 0 END) AS pending
			")
			->from('tbl_project_inspection_allotments tpia')
			->join('tbl_project_inspection_reports tpir', 'tpia.id = tpir.inspection_allotments_id', 'left')
			->where('tpia.project_id', $projectId)
			->where('tpia.start_date', $startDate)
			->where('tpia.is_deleted', 0)
			->where('tpia.allotment_status', 1)
			->group_by('tpia.project_id, tpia.start_date')   // <-- सही GROUP BY
			->get()
			->row();
        return $result;
    }
}

function getProjectPlanApprovalStatus($porject_id){
	$CI =& get_instance();
	$projectStatus = $CI->CommonMdl->getRow('tbl_project_plan_approval', '*', array('project_id' => $porject_id));
	if(!empty($projectStatus)){
		return $projectStatus->project_plan_status;
	}else{
		return 0;
	}
}

function getProjectPlanApprovalDetails($porject_id){
	$CI =& get_instance();
	$projectStatus = $CI->CommonMdl->getRow('tbl_project_plan_approval', '*', array('project_id' => $porject_id));
	if(!empty($projectStatus)){
		return $projectStatus;
	}else{
		return [];
	}
}

function getProjectProgressDetails($porject_id){
	$CI =& get_instance();
	$projectStatus = $CI->CommonMdl->getRow('tbl_project_progress_updated', '*', array('project_id' => $porject_id));
	if(!empty($projectStatus)){
		return $projectStatus;
	}else{
		return [];
	}
}

function getProjectTaskAndActivityCount($project_id){
	$CI =& get_instance();
	$totalTask = $CI->CommonMdl->getResultTask('tbl_project_task', '*', ["project_id"=>$project_id,"project_task_parent_id" => 0, "task_delete_status" => "no"]);

	$totalActivity = $CI->CommonMdl->getResultTask('tbl_project_task_activity', '*', ["project_id"=>$project_id,"activity_delete_status" => "no"]);
	$data['totalTask'] = count($totalTask);
	$data['totalActivity'] = count($totalActivity);
	return $data;
}
function getAllReviewRemark($project_id){
	$CI =& get_instance();
	$order_by['col_name']='review_id';
	$order_by['order']='ASC';
	$reviewList = $CI->CommonMdl->getResult('tbl_project_review_remark', '*', ["project_id"=>$project_id, "is_deleted" => 0],$order_by);
	return $reviewList;
}



if (!function_exists('projectWiseDemandAndProcessAmount')) {

    function projectWiseDemandAndProcessAmount($fundDemandId, $projectId)
    {
        if (empty($fundDemandId) || empty($projectId)) {
            return (object)[
                'demand_amount'  => 0,
                'process_amount' => 0,
            ];
        }
        $CI =& get_instance();
        $sql = "
            SELECT IFNULL(SUM(project_demand_amount), 0)  AS demand_amount,
                IFNULL(SUM(project_process_amount), 0) AS process_amount,
                IFNULL(SUM(project_surrender_amount), 0) AS surrender_amt
            FROM tbl_project_wise_fund_demand_process
            WHERE fund_demand_id = $fundDemandId
            AND project_id =  $projectId
        ";

        return $CI->db->query($sql)->row();
    }
}



function getProjectContactDetails($project_id){
	$CI =& get_instance();
	$reviewList = $CI->CommonMdl->getResult('tbl_project_contact_user', '*', ["project_id"=>$project_id,'contact_user_officer_type' => 'Nodal Officer']);
	return (!empty($reviewList))?$reviewList[0]:[];

}


 function getFinancialYears($startYear = 2020)
    {
      $financialYears = [];
      $currentYear = date('Y');
      $currentYear = $currentYear + 3;
      $currentMonth = date('n'); // 1-12

      // Determine current financial year start
      if ($currentMonth < 4) {
        $fyStart = $currentYear - 1;
      } else {
        $fyStart = $currentYear;
      }

      // Add one more year ahead
      $endYear = $fyStart + 1;

      for ($year = $startYear; $year <= $endYear; $year++) {
        $financialYears[] = $year . '-' . $year + 1;
      }

      return [$financialYears, $fyStart . '-' . $fyStart + 1];
    }
function numberToIndianWords($number)
{
    if (empty($number) || $number <= 0) return 'Zero Only';

    $words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
        50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );

    // 1. Number ko clean float format me set karein
    $number = (float)$number;

    // 2. Rupee aur Paise part ko alag karein (Error se bachne ke liye floor use kiya)
    $rupeePart = (int)floor($number);
    // Paise nikalne ke liye round use kiya taaki precision error na aaye (e.g., 64 Paise)
    $paisePart = (int)round(($number - $rupeePart) * 100);

    // 3. Rupee part calculations (using integer math to prevent PHP 8 errors)
    $crore = (int)floor($rupeePart / 10000000);
    $remainder = $rupeePart % 10000000; // Ab % bilkul sahi chalega kyuki ye pure integer hai

    $str = "";

    // Agar value Crore mein hai
    if ($crore > 0) {
        $str .= convertLargeNumbers($crore, $words) . " Crore ";
    }

    // Baaki bache hue (Lakh, Thousand, Hundred)
    if ($remainder > 0) {
        $lakh = (int)floor($remainder / 100000);
        $remainder %= 100000;
        if ($lakh > 0) {
            $str .= convertChunk($lakh, $words) . " Lakh ";
        }

        $thousand = (int)floor($remainder / 1000);
        $remainder %= 1000;
        if ($thousand > 0) {
            $str .= convertChunk($thousand, $words) . " Thousand ";
        }

        if ($remainder > 0) {
            $str .= convertChunk($remainder, $words);
        }
    }

    $finalStr = ucfirst(trim(strtolower($str)));

    // 4. Agar Paise hain to unhe bhi words me jodein
    if ($paisePart > 0) {
        $paiseStr = convertChunk($paisePart, $words);
        if (!empty($finalStr)) {
            $finalStr .= " and " . strtolower($paiseStr) . " Paise";
        } else {
            $finalStr = ucfirst(trim(strtolower($paiseStr))) . " Paise";
        }
    }

    return $finalStr . " only";
}

// Ye function 100 se upar ki kisi bhi value ko words mein badal dega
function convertLargeNumbers($num, $words) {
    if ($num < 100) return convertChunk($num, $words);

    $res = "";
    if ($num >= 1000) {
        $res .= convertLargeNumbers(floor($num / 1000), $words) . " Thousand ";
        $num %= 1000;
    }

    if ($num > 0) {
        $res .= convertChunk($num, $words);
    }
    return trim($res);
}

function convertChunk($num, $words) {
    $out = "";
    if ($num >= 100) {
        $out .= $words[floor($num / 100)] . " Hundred ";
        $num %= 100;
    }
    if ($num > 0) {
        if ($num < 20) $out .= $words[$num];
        else {
            $out .= $words[floor($num / 10) * 10];
            if ($num % 10) $out .= " " . $words[$num % 10];
        }
    }
    return trim($out);
}

	function formatNumberIntl($number)
    {
      if (!$number || $number == 0) {
        return ""; // zero ko blank
      }
      // Fractional part check
      $fraction = $number - floor($number);
      if ($fraction == 0) {
        return number_format($number, 0, '.', ','); // decimal zero nahi dikhayega
      } else {
        return number_format($number, 2, '.', ','); // 2 decimals dikhayega
      }
    }



	function showCreatedOrUpdatedDate($created = null, $updated = null, $format = 'd-m-Y H:i')
{
    $invalidDates = ['0000-00-00', '0000-00-00 00:00:00', '1970-01-01', ''];

    // helper closure to validate date
    $isValidDate = function ($date) use ($invalidDates) {
        if (empty($date) || in_array($date, $invalidDates, true)) {
            return false;
        }

        $timestamp = strtotime($date);

        // strtotime failed OR epoch time
        if ($timestamp === false || $timestamp <= 0) {
            return false;
        }

        // final formatted check (extra safe)
        if (date('Y-m-d', $timestamp) === '1970-01-01') {
            return false;
        }

        return true;
    };

    // prefer updated date
    if ($isValidDate($updated)) {
        return date($format, strtotime($updated));
    }

    // fallback to created date
    if ($isValidDate($created)) {
        return date($format, strtotime($created));
    }

    return '';
}


if (!function_exists('amount_in_cr')) {
    function amount_in_cr($amount, $decimal = 2)
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        // 1 Crore = 10,000,000
        $crAmount = $amount / 10000000;

        return number_format($crAmount, $decimal);
    }
}



function count_pdf_pages($file_name) {
    // 1. File ka full server path banayein
    $file_path = FCPATH .  $file_name;

	  // 2. Check karein ki file name empty nahi hai aur file folder mein exist karti hai
    if (!empty($file_name) && file_exists($file_path)) {

        $data = @file_get_contents($file_path);

        if (!$data) {
            return 0;
        }

        // PDF structure se count nikalne ka accurate tarika
        if (preg_match("/\/Count\s+(\d+)/", $data, $matches)) {
            return intval($matches[1]);
        }
        elseif (preg_match_all("/\/Page\W/", $data, $matches)) {
            return count($matches[0]);
        }

        return 0; // Agar PDF format sahi nahi mila
    } else {
        // Agar file exist nahi karti toh seedha 0 return karega
        return 0;
    }
}


function getProjectFundSummary($projectId) {
    $ci =& get_instance(); // CI instance lene ke liye

    $sql = "SELECT
                p.project_id, p.project_title,
                IFNULL(donor_mapping.total_sanctioned, 0) AS total_fund_sanctioned,
                (IFNULL(sim_data.sim_demand,0) + IFNULL(non_sim_demand.demand,0)) AS total_demand,
                (IFNULL(sim_data.sim_process,0) + IFNULL(non_sim_process.process,0)) AS total_process,
                (IFNULL(sim_uc.total_uc,0)) AS total_uc_released,
                IFNULL(uc_count.total_uc_count,0) AS total_uc_count
            FROM tbl_project p

            /* FUND SANCTIONED */
            LEFT JOIN (
                SELECT project_id, SUM(fund_sanctioned_amount) AS total_sanctioned
                FROM tbl_project_donar_agency_mapping
                WHERE project_id = $projectId And status = 1
            ) donor_mapping ON donor_mapping.project_id = p.project_id

            /* DEMAND (Simhasth) */
            LEFT JOIN (
                SELECT project_id, SUM(project_demand_amount) AS sim_demand, SUM(project_process_amount) AS sim_process
                FROM tbl_project_wise_fund_demand_process
                WHERE is_deleted = 0 AND project_id = $projectId
            ) sim_data ON sim_data.project_id = p.project_id

            /* DEMAND (Non-Simhasth) */
            LEFT JOIN (
                SELECT project_id, SUM(fund_amount) AS demand
                FROM tbl_project_agency_fund_relase
                WHERE fund_request_type = 1 AND project_id = $projectId
            ) non_sim_demand ON non_sim_demand.project_id = p.project_id

            /* PROCESS (Non-Simhasth) */
            LEFT JOIN (
                SELECT project_id, SUM(fund_amount) AS process
                FROM tbl_project_agency_fund_relase
                WHERE fund_request_type = 2 AND project_id = $projectId
            ) non_sim_process ON non_sim_process.project_id = p.project_id

            /* UC DATA Combined */
            LEFT JOIN (
                SELECT project_id, SUM(uc_amount) AS total_uc
                FROM tbl_project_agency_uc
                WHERE project_id = $projectId
            ) sim_uc ON sim_uc.project_id = p.project_id

            LEFT JOIN (
                SELECT project_id, COUNT(id) AS total_uc_count
                FROM tbl_project_agency_uc
                WHERE project_id = $projectId
            ) uc_count ON uc_count.project_id = p.project_id

            WHERE p.project_id = $projectId";

    $result = $ci->db->query($sql)->row();
    return $result;
}


function getProjectATRSummaryData($ProjectId) {
    $ci =& get_instance();

    // 1. Initial SQL Query
    $sql = "SELECT id, COUNT(id) AS total_alloted_inspection
            FROM tbl_inspection_summary
            WHERE is_deleted = 0 AND start_date < CURDATE() AND project_id = $ProjectId
            GROUP BY start_date, end_date";

    $result = $ci->db->query($sql)->result();

    // 2. Variables Initialize
    $res = [
        'alloted'            => 0,
        'ins_completed'      => 0,
        'ins_pending'        => 0,
        'action_completed'   => 0,
        'action_pending'     => 0,
		'atr_closer_completed'   => 0,
        'atr_closer_pending'     => 0,
        'approved_completed' => 0,
        'approved_pending'   => 0
    ];

    if (!empty($result)) {
        foreach ($result as $row) {
            $res['alloted'] += $row->total_alloted_inspection;

            // ATR status fetch karne ke liye aapka existing function
            $atr = getstatusFormInspectionSummaryId($row->id);

            // Inspection Status Logic
            if ($atr['inspection_status'] == 1) {
                $res['ins_completed']++;
            } else {
                $res['ins_pending']++;
            }

            // Action Taken Status Logic
            if ($atr['inspection_status'] == 1) {
                if ($atr['action_taken_status'] == 1) {
                    $res['action_completed']++;
                } else if (empty($atr['action_taken_status'])) {
                    $res['action_pending']++;
                }
            }

            // Action Taken Closer
            if ($atr['inspection_status'] == 1) {
                if ($atr['action_taken_status'] == 1 && $atr['atr_summery_closer_status']==1) {

                    $res['atr_closer_completed']++;
                } else if (empty($atr['atr_summery_closer_status']) && $atr['action_taken_approved_status']!=1) {
                    $res['atr_closer_pending']++;
                }
            }

            // Approval Status Logic
            if ($atr['inspection_status'] == 1) {
                if ($atr['action_taken_approved_status'] == 1) {
                    $res['approved_completed']++;
                } else if ($atr['action_taken_status'] == 1 && empty($atr['action_taken_approved_status'])) {
                    $res['approved_pending']++;
                }
            }
        }
    }

    return (object) $res;
}

function getActivityUpWardHierarchy($activity_id = 0){
	$user_id = 0;
	$ci =& get_instance();
	if($ci->session->userdata('cv_user_id')){
		$user_id = $ci->session->userdata('cv_user_id');
	}
	$project_idsArr=array();
	$task_idsArr=array();
	$activity_idsArr=array();
    $ci->db->select('tbl_project_task_activity.project_task_activity_id, tbl_project_task_activity.project_task_id, tbl_project_task_activity.project_id');
    $ci->db->from('tbl_project_task_activity');
	$ci->db->join('tbl_project','tbl_project.project_id = tbl_project_task_activity.project_id');
	$ci->db->join('tbl_project_task','tbl_project_task.project_task_id = tbl_project_task_activity.project_task_id');
	$ci->db->where('tbl_project.is_deleted', 0);
	$ci->db->where('tbl_project.project_status', 1);
    $ci->db->where('tbl_project_task_activity.activity_delete_status', 'no');
	$ci->db->where('tbl_project_task.task_delete_status', 'no');
    if ($activity_id > 0) {
        $ci->db->where('project_task_activity_id', $activity_id);
    }
    $activities = $ci->db->get()->result_array();
    if (empty($activities)) {
        return [];
    }
    $result = [];
    foreach ($activities as $activity) {
        $taskIds = [];
        $currentTaskId = (int)$activity['project_task_id'];
        while ($currentTaskId > 0) {
            $taskIds[] = $currentTaskId;
            $ci->db->select('project_task_parent_id');
            $ci->db->from('tbl_project_task');
            $ci->db->where('project_task_id', $currentTaskId);
            $ci->db->where('task_delete_status', 'no');
            $task = $ci->db->get()->row_array();
            if (empty($task) || empty($task['project_task_parent_id'])) {
                break;
            }
            $currentTaskId = (int)$task['project_task_parent_id'];
        }
        $row = [
            'activity_id' => (int)$activity['project_task_activity_id'],
            'project_id'  => (int)$activity['project_id'],
            'task_ids'    => array_values(array_unique($taskIds))
        ];
        $result[] = $row;
    }
	$logArray=array();
	if(!empty($result) && count($result) > 0){
		foreach($result as $key=>$activity){
			$project = $ci->CommonMdl->getRow('tbl_project', '*', array('project_id' =>$activity['project_id'],'is_deleted'=>0,'project_status'=>1));

			$conArray = array('department_id' => array($project->project_department_id));

			$getProjectSnap = projectPhysicalProgressNew($activity['project_id'], $conArray);

			$activityDetails = $ci->CommonMdl->getRow('tbl_project_task_activity', '*', array('project_task_activity_id' =>$activity['activity_id'],'activity_delete_status'=>'no'));
			$getactivitySnapData = activitySnapshot($activityDetails);
			$getactivitySnap =json_decode($getactivitySnapData);
			if(!empty($activity['task_ids'])){
				foreach($activity['task_ids'] as $tkey=>$task){
					$taskDetails = $ci->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' =>$task,'task_delete_status'=>'no'));
					$getTaskSnap = taskSnapshot($taskDetails);
					if(!empty($getTaskSnap) && !empty($getactivitySnap) && !empty($getProjectSnap)){
						$todaysDate=date('Y-m-d');
						$logRecordArray = array(
							'project_id'=>$activity['project_id'],
							'physical_progress'=>$getProjectSnap[0]['actualProgress'],
							'requiredPhysicalPercentage'=>$getProjectSnap[0]['requiredPercentage'],
							'project_task_id'=>$task,
							'task_physical_progress'=>$getTaskSnap['totalWeightageActivityProgress'],
							'task_requiredPhysicalPercentage'=>$getTaskSnap['totalWeightageActivityProgressRequired'],
							'project_task_activity_id'=>$activity['activity_id'],
							'activity_physical_progress'=>$getactivitySnap->activity_progress,
							'activity_requiredPhysicalPercentage'=>$getactivitySnap->requiredPercentage,
							'updated_on'=>$todaysDate,
							'created_on'=>date('Y-m-d H:i:s'),
							'updated_by'=>$user_id
						);
						$checkLogHistoryForNewLog = $ci->CommonMdl->getRow('tbl_project_progress_history','*',array('project_id'=>$activity['project_id'],'project_task_id'=>$task,'project_task_activity_id'=>$activity['activity_id'],'updated_on'=>$todaysDate));
						if(empty($checkLogHistoryForNewLog)){
							array_push($logArray,$logRecordArray);
						}else{
							unset($logRecordArray['updated_by']);
							unset($logRecordArray['updated_on']);
							$ci->CommonMdl->updateData($logRecordArray, ['id' => $checkLogHistoryForNewLog->id], 'tbl_project_progress_history');
						}
					}
				}
			}
		}
	}
	// echo $todaysDate;
	// print_data($logArray);
	if(!empty($logArray)){
		$insert = $ci->CommonMdl->insertinBatch($logArray, 'tbl_project_progress_history');
	}else{
		$insert =[];
	}
	return $insert;
}

function getTask7DaysBeforeData($taskId)
{
    $ci =& get_instance();
    $sevenDaysBefore = date('Y-m-d', strtotime('-6 days'));
    $sql = " SELECT  updated_on, id AS record_id, task_physical_progress AS task_physical_progress,
                task_requiredPhysicalPercentage AS task_requiredPhysicalPercentage
        FROM tbl_project_progress_history
        WHERE project_task_id = '$taskId' AND updated_on = '$sevenDaysBefore'
        ORDER BY id DESC
        LIMIT 1
    ";

    return $ci->db->query($sql)->row();
}



function getActivity7DaysBeforeData($activityId)
{
    $ci =& get_instance();
    $sevenDaysBefore = date('Y-m-d', strtotime('-6 days'));
    $sql = " SELECT   activity_physical_progress AS activity_physical_progress,
                activity_requiredPhysicalPercentage AS activity_requiredPhysicalPercentage
        FROM tbl_project_progress_history
        WHERE project_task_activity_id = '$activityId' AND updated_on = '$sevenDaysBefore'
        ORDER BY id DESC
        LIMIT 1
    ";

    return $ci->db->query($sql)->row();
}



function getProject7DaysBeforeData($projectId)
{
    $ci =& get_instance();
    $sevenDaysBefore = date('Y-m-d', strtotime('-6 days'));
    $sql = " SELECT   physical_progress AS physical_progress,
                requiredPhysicalPercentage AS requiredPhysicalPercentage
        FROM tbl_project_progress_history
        WHERE project_id = '$projectId' AND updated_on = '$sevenDaysBefore'
        ORDER BY id DESC
        LIMIT 1
    ";

    return $ci->db->query($sql)->row();
}


if (!function_exists('getProgressDiffClass')) {
    function getProgressDiffClass($progressDiff, $requiredDiff)
    {

        if ($progressDiff >= 0 && $requiredDiff > 0) {
            if ($requiredDiff < $progressDiff) {
                return 'bg-green text-white';
            } elseif ($requiredDiff > $progressDiff) {
                return 'bg-red text-white';
            }
        }

        return '';
    }
}


if (!function_exists('getDelayClass')) {
    function getDelayClass($actualNum, $requiredNum)
    {
        $actualNum   = (float)$actualNum;
        $requiredNum = (float)$requiredNum;

        if ($requiredNum <= 0 || $actualNum < 0) {
            return '';
        }

        // Delay percentage
        $delayPercent = ($requiredNum - $actualNum) ;

        if ($delayPercent <= 0) {
            return 'bg-on-track  text-white '.$delayPercent;
        } elseif ($delayPercent < 10) {
            return 'bg-delay-low '.$delayPercent;
        } else {
            return 'bg-delay-high '.$delayPercent;
        }
    }
}


if (!function_exists('getLandAcquisitionData')) {
    function getLandAcquisitionData($data)
    {
        return [
            'land_acquisition_req' =>
                ($data->land_acquisition_req == 1) ? 'Yes' : 'No',

            'land_acquisition_status' => [
                1 => 'Started',
                2 => 'To be Started',
                3 => 'Pending for Approval',
				4 => 'Comlpeted'
            ][$data->land_acquisition_status] ?? '-',

            'land_type' => [
                1 => 'Public',
                2 => 'Private',
                3 => 'Public + Private'
            ][$data->land_type] ?? '-',

            'land_description' => $data->land_description ?: '-',
			'la_area_unit_name'      => $data->la_area_unit_name ?: '-',
            'land_area'        => $data->land_area ?: '-',
            'land_amount'      => $data->land_acquisition_amount ?: '-',
            'land_compensation_amount'      => $data->land_compensation_amount ?: '-',
            'la_progress'      => $data->la_progress ?: '-',
            'la_paid_amount'      => $data->la_paid_amount ?: '-',

        ];
    }
}


if (!function_exists('generateDynamicToken')) {
    function generateDynamicToken($key = 'custom_token')
    {
        $CI = &get_instance();

        if (!$CI->session->userdata($key)) {
            $CI->session->set_userdata(
                $key,
                bin2hex(random_bytes(32)) // secure random token
            );
        }

        return $CI->session->userdata($key);
    }
}

function numberToWords($number)
{
    if ($number == 0) return 'Zero';
    if ($number < 0) return 'Minus ' . numberToWords(abs($number));

    $words = [
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
        50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    ];

    $levels = [
        10000000 => 'Crore',
        100000   => 'Lakh',
        1000     => 'Thousand',
        100      => 'Hundred'
    ];

    $result = '';

    foreach ($levels as $value => $name) {
        if ($number >= $value) {
            $count = intdiv($number, $value);
            $number %= $value;
            $result .= numberToWords($count) . " $name ";
        }
    }

    if ($number > 0) {
        if ($number < 21) {
            $result .= $words[$number];
        } else {
            $result .= $words[intdiv($number, 10) * 10];
            if ($number % 10) {
                $result .= '-' . $words[$number % 10];
            }
        }
    }

    return trim($result);
}




if (!function_exists('get_agency_0fficer_inspection_photos')) {
    function get_agency_0fficer_inspection_photos($agency_0fficer_inspection_id) {

        $CI =& get_instance();
        $CI->load->database();


        $CI->db->select('*');
        $CI->db->from('tbl_agency_officer_inspection_photo');
        $CI->db->where_in('inspection_id', $agency_0fficer_inspection_id);
        $photoQuery = $CI->db->get();

        if ($photoQuery->num_rows() > 0) {
            return $photoQuery->result(); // All photos
        } else {
            return [];
        }
    }
}





 function getPertData($project_id){

    $nodes = [];
    $edges = [];
	$CI =& get_instance();
    $tasks = $CI->db
        ->where('project_id', $project_id)
        ->get('tbl_project_task')
        ->result();

    foreach ($tasks as $task) {

        $planned = (strtotime($task->planned_end_date) - strtotime($task->planned_start_date)) / 86400;
        $actual  = (strtotime($task->actual_end_date) - strtotime($task->actual_start_date)) / 86400;

        $variance = $actual - $planned;

        if ($variance > 0) {
            $color = 'red';
        } elseif ($variance == 0) {
            $color = 'green';
        } else {
            $color = 'orange';
        }

        $nodes[] = [
            'id'    => 'task_'.$task->task_id,
            'label' => $task->task_name .
                        "\nPlanned: {$planned}d" .
                        "\nActual: {$actual}d",
            'color' => $color
        ];

        $activities = $CI->db
            ->where('task_id', $task->task_id)
            ->get('tbl_project_activity')
            ->result();

        foreach ($activities as $act) {

            $plannedAct = (strtotime($act->planned_end_date) - strtotime($act->planned_start_date)) / 86400;
            $actualAct  = (strtotime($act->actual_end_date) - strtotime($act->actual_start_date)) / 86400;
            $varianceAct = $actualAct - $plannedAct;

            $colorAct = $varianceAct > 0 ? 'red' : 'green';

            $nodes[] = [
                'id'    => 'act_'.$act->activity_id,
                'label' => $act->activity_name .
                            "\nPlanned: {$plannedAct}d" .
                            "\nActual: {$actualAct}d",
                'color' => $colorAct
            ];

            $edges[] = [
                'from' => 'task_'.$task->task_id,
                'to'   => 'act_'.$act->activity_id
            ];
        }
    }

    return [
        'nodes' => $nodes,
        'edges' => $edges
    ];
}


if (!function_exists('getinspectionObservationDataBySummaryId')) {

    function getinspectionObservationDataBySummaryId($inspectionSummaryId = NULL)
    {
        $CI =& get_instance(); // CodeIgniter instance
        $CI->load->database();

        $observations = [];

        if (!empty($inspectionSummaryId)) {

            $CI->db->select('
                r.id as id,
                r.action_taken_summary_id,
                r.inspection_date,
                r.report_file,
                r.copy_source_report_id as copy_source_report_id,
                o.id as observation_id,
                o.observation_text,
                o.observation_answer
            ');

            $CI->db->from('tbl_project_inspection_reports as r');
            $CI->db->join('tbl_project_inspection_observations as o','o.inspection_report_id = r.id','left');

            $CI->db->where('r.inspection_summary_id', $inspectionSummaryId);

            $reports = $CI->db->get()->result_array();


           // print_r( $reports);
			//echo $CI->db->last_query();

            // Original reports
            $originalReportIds = [];
            foreach ($reports as $r) {
                if ($r['copy_source_report_id'] === NULL) {
                    $originalReportIds[] = $r['id'];
                }
            }

			//print_r($reports);

            if (!empty($originalReportIds)) {
                $observations = $CI->db
                    ->where_in('inspection_report_id', $originalReportIds)
                    ->order_by('id', 'ASC')
                    ->get('tbl_project_inspection_observations')
                    ->result_array();
            }

            // If original empty, check copied
            if (empty($observations)) {

                $copyReportIds = [];
                foreach ($reports as $r) {
                    if ($r['copy_source_report_id'] != NULL) {
                        $copyReportIds[] = $r['id'];
                    }
                }

                if (!empty($copyReportIds)) {
                    $observations = $CI->db
                        ->where_in('inspection_report_id', $copyReportIds)
                        ->order_by('id', 'ASC')
                        ->get('tbl_project_inspection_observations')
                        ->result_array();
                }
            }
        }

        return $observations;
    }
}



if (!function_exists('get_latest_date')) {
    function get_latest_date($date1, $date2)
    {
        // clean invalid values
        $date1 = (!empty($date1) && $date1 != '0000-00-00') ? $date1 : null;
        $date2 = (!empty($date2) && $date2 != '0000-00-00') ? $date2 : null;

        if (!$date1 && !$date2) return '';

        if (!$date1) {
            return date('d M Y, h:i A', strtotime($date2));
        }

        if (!$date2) {
            return '(' . date('d-m-Y', strtotime($date1)) . ')';
        }

        $t1 = strtotime($date1);
        $t2 = strtotime($date2);

        // agar progress wali latest hai → bracket format
        if ($t1 > $t2) {
            return date('d M Y, H:i ', $t1) ;
        } else {
            return date('d M Y, H:i ', $t2);
        }
    }
}

function getProjectByDepartmentId($user_id, $department, $district){
		$ci = &get_instance();
        $sql = "
          SELECT p.project_id,
          p.project_department_id,
          b.agency_name as agency_name,
          p.project_title as title,
          p.project_title_hi as title_hi,

		  p.project_department_id as project_department_id,
		  p.executing_agency_id as executing_agency_id,

          ROUND(p.proposed_tentative_cost / 10000000, 2) AS total_cost,
          p.mantri_approval_date,
          p.technical_sanction_date,
          DATEDIFF(CURDATE(), p.technical_sanction_date) as technical_sanction_day,
          p.technical_sanction_amount,
          ROUND(p.technical_sanction_amount / 10000000, 2) AS technical_sanction_amounts,
          p.administrative_sanction_date,
          DATEDIFF(CURDATE(), p.administrative_sanction_date) as administrative_sanction_day,
          p.administrative_sanction_amount,
          ROUND(p.administrative_sanction_amount / 10000000, 2) AS administrative_sanction_amounts,
          p.work_order_issued_date,
          DATEDIFF(CURDATE(),p.work_order_issued_date) as work_order_issued_day,
          p.project_completion_date,
          DATEDIFF(CURDATE(),p.project_completion_date) as project_completion_day,
          p.expected_completion_date,
          DATEDIFF(CURDATE(),p.expected_completion_date) as expected_completion_day,
          p.physical_progress,
          p.loi_date,
          DATEDIFF(CURDATE(),p.loi_date) as loi_day,
          p.agreement_date,
          DATEDIFF(CURDATE(),p.agreement_date) as agreement_day,
          p.pro_completion_date,
          DATEDIFF(CURDATE(),p.pro_completion_date) as pro_completion_day,
          p.tender_published_date,
          DATEDIFF(CURDATE(),p.tender_published_date) as tender_published_day,
          count(tender_call.project_id) as tender_call,
          p.technical_evaluation,
          p.technical_evaluation_date,
          DATEDIFF(CURDATE(),p.technical_evaluation_date) as technical_evaluation_day,
          p.financial_evaluation,
          p.financial_evaluation_date,
          DATEDIFF(CURDATE(),p.financial_evaluation_date) as financial_evaluation_day,

          p.tender_successful,
          p.requiredPhysicalPercentage,
          p.land_acquisition_req,
          p.land_acquisition_status,
          p.land_type,
          p.land_description,
          p.land_area,
          p.land_acquisition_amount,
          p.land_compensation_amount,
          p.la_progress,
          p.financial_progress,
          remark.project_remark AS latest_remark,
          remark.creator_name AS remark_by,
          remark.created_date AS remark_date,
          ROUND(IFNULL(d_agg.simhasth_sanctioned, 0) / 10000000, 2) AS simhasth_cost,
            ROUND(IFNULL(d_agg.dept_sanctioned, 0) / 10000000, 2) AS department_cost,
            ROUND(IFNULL(d_agg.pp_sanctioned, 0) / 10000000, 2) AS pp_cost,
            ROUND((IFNULL(d_agg.simhasth_sanctioned, 0) +  IFNULL(d_agg.dept_sanctioned, 0) +  IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS total_cost,
          Max(CASE
                  WHEN dam.agency_id = 223 THEN 'simhasth'
                  WHEN dam.agency_id = p.project_department_id OR dam.agency_id = 258 THEN 'departmental'
                  ELSE 'ppp'
              END ) AS agency_category,
          p.dpr_status,
          p.financial_sanction,
          p.agreement_amount,
          ROUND(p.agreement_amount / 10000000, 2) AS agreement_amounts,
          p.technical_sanction,
          p.administrative_sanction,
          p.tender_published,
          p.loi_issued,
          p.agreement_signed,
          p.work_order_issued
          FROM tbl_project p
          JOIN tbl_user_project up ON up.project_id= p.project_id
          LEFT JOIN  tbl_agency b ON b.agency_id=p.executing_agency_id OR  b.agency_id=p.project_department_id
          Left JOIN tbl_project_donar_agency_mapping dam ON dam.project_id =p.project_id
          Left JOIN tbl_project_add_new_call tender_call ON tender_call.project_id =p.project_id
          LEFT JOIN (
              SELECT r1.fk_project_id, r1.project_remark, u.user_full_name AS creator_name,r1.created_date as created_date
              FROM tbl_project_remark r1
              LEFT JOIN tbl_user u ON u.user_id = r1.created_by
              WHERE r1.id = (
                  SELECT MAX(r2.id)
                  FROM tbl_project_remark r2
                  WHERE r2.fk_project_id = r1.fk_project_id
              )
          )remark ON remark.fk_project_id = p.project_id
          LEFT JOIN (
              SELECT
                  dam.project_id,
                  SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
                  SUM(CASE WHEN dam.agency_id = p_inner.project_department_id  OR dam.agency_id=258 THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
                  SUM(CASE WHEN dam.agency_id NOT IN (223, p_inner.project_department_id,258) THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
              FROM tbl_project_donar_agency_mapping dam
              JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
              GROUP BY dam.project_id
          ) d_agg ON d_agg.project_id = p.project_id
          WHERE  p.is_deleted = 0
			AND p.project_department_id = $department
			AND FIND_IN_SET('$district', p.project_districts_id)
            AND p.project_status = 1
            AND up.user_id = {$user_id}
            AND up.allowed_status = 1

          GROUP BY p.project_id
          ORDER BY
          CASE
              WHEN p.dpr_status = 1 OR p.dpr_status IS NULL THEN 1
              WHEN (p.technical_sanction = 0 OR p.technical_sanction IS NULL) THEN 2
              WHEN (p.administrative_sanction = 0 OR p.administrative_sanction IS NULL) THEN 3
              WHEN (p.tender_published = 0 OR p.tender_published IS NULL) THEN 4
              WHEN (p.loi_issued = 0 OR p.loi_issued IS NULL) THEN 5
              WHEN (p.agreement_signed = 0 OR p.agreement_signed IS NULL) THEN 6
              WHEN (p.work_order_issued = 0 OR p.work_order_issued IS NULL) THEN 7
              WHEN p.work_order_issued = 1 THEN 8
              ELSE 2
          END ASC
		";
        return  $ci->CustomMdl->rawQueryObject($sql);
}


function getDepartmentAndDistrictByusersProject($user_id){
	$ci =& get_instance();
	$sql =" SELECT
				tp.project_id,
				tp.project_title,
				tp.project_department_id AS department_id,
				tp.project_districts_id AS district_id,
				tup.user_id
			FROM tbl_project tp
			INNER JOIN tbl_user_project tup
				ON tup.project_id = tp.project_id
			WHERE tp.project_status = 1 AND tup.allowed_status = 1 AND tup.user_id = $user_id;";
			$records = $ci->CustomMdl->rawQuery($sql);
			return $records;
}

function viewedDailyStausReport($user_id){
	$ci = &get_instance();
	if($user_id!='' && $user_id > 0){
		$data = $ci->CommonMdl->getRow('tbl_user', '*', array('user_id' => $user_id));
		if (!empty($data)) {
			$thisdata = date("Y-m-d H:i:s");
			$user_audit_log_data = array(
				'user_id' => $user_id,
				'user_full_name' =>$data->user_full_name,
				'designation' => $data->user_designation,
				'user_mobile' => $data->user_mobile,
				'user_email' => $data->user_email,
				'is_viewed' => 1,
				'is_downloaded'=>0,
				'created_on' => date("Y-m-d H:i:s"),
			);
			$sql = "SELECT * FROM tbl_daily_status_report_viedBy WHERE DATE(created_on) = CURDATE() AND user_id = $user_id;";
			$getRecord = $ci->CustomMdl->rawQuery($sql);
			if(empty($getRecord)){
				$ci->CommonMdl->insertRow($user_audit_log_data, 'tbl_daily_status_report_viedBy');
			}
		}else{
			return false;
		}
	}else{
		return false;
	}
}


function convertToHighestDenominationWords($number) {
    $number = (float)trim($number);

    if ($number == 0) {
        return 'Zero Only';
    }

    $words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
        20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
        60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );

    // Inner helper function taaki code repeat na ho 1-99 range ke liye
    $convert_two_digits = function($val) use ($words) {
        if ($val < 20) {
            return $words[$val];
        }
        return $words[floor($val / 10) * 10] . ' ' . $words[$val % 10];
    };

    // 1. Agar number CRORE me hai (>= 1,00,00,000)
    if ($number >= 10000000) {
        $crore_value = floor($number / 10000000);
        $crore_string = '';

        if ($crore_value < 100) {
            $crore_string = $convert_two_digits($crore_value);
        } else {
            $hundreds = floor($crore_value / 100);
            $remainder = $crore_value % 100;
            $crore_string = $words[$hundreds] . ' Hundred ' . ($remainder > 0 ? 'and ' . $convert_two_digits($remainder) : '');
        }
        return trim($crore_string) . ' Crore Only';
    }

    // 2. Agar number LAKH me hai (>= 1,00,000)
    if ($number >= 100000) {
        $lakh_value = floor($number / 100000);
        return trim($convert_two_digits($lakh_value)) . ' Lakh Only';
    }

    // 3. Agar number THOUSAND me hai (>= 1,000)
    if ($number >= 1000) {
        $thousand_value = floor($number / 1000);
        return trim($convert_two_digits($thousand_value)) . ' Thousand Only';
    }

    // 4. Agar number 1000 se chhota hai (Hundreds/Tens)
    if ($number >= 100) {
        $hundred_value = floor($number / 100);
        $remainder = $number % 100;
        return $words[$hundred_value] . ' Hundred ' . ($remainder > 0 ? 'and ' . $convert_two_digits($remainder) : '') . ' Only';
    }

    // Default lower numbers ke liye
    return trim($convert_two_digits(floor($number))) . ' Only';
}


function formatProjectDate($date, $format = 'd-m-Y') {
    // Ye null, empty string, false aur '01-01-1970' sabko ek baar mein check kar lega
    if (empty($date) || $date == '01-01-1970' || $date == '00-00-0000') {
        return '';
    }
    // Jo format pass hoga usme convert karega (Default: d-m-Y)
    return date($format, strtotime($date));
}


if (!function_exists('get_project_inspection_observations')) {
    /**
     * Project ID ke mutabik saare inspection observations fetch karne ke liye helper
     * * @param int $project_id
     * @return array
     */
    function get_project_inspection_observations($project_id) {
        // CodeIgniter ki instance ka reference lene ke liye
        $ci =& get_instance();

        // Agar database library loaded nahi hai toh use load karein
        if (!isset($ci->db)) {
            $ci->load->database();
        }

        $ci->db->select('
            obs.*,
            rep.inspection_date,
            rep.report_file,
            rep.inspection_remark,
            rep.inspection_status,
            summary.project_id,
            summary.start_date,
            summary.end_date,
            summary.summary_inspection_status
        ');

        $ci->db->from('tbl_project_inspection_observations as obs');
        $ci->db->join('tbl_project_inspection_reports as rep', 'obs.inspection_report_id = rep.id', 'inner');
        $ci->db->join('tbl_inspection_summary as summary', 'rep.inspection_summary_id = summary.id', 'inner');

        $ci->db->where('summary.project_id', $project_id);
        $ci->db->where('summary.is_deleted', 0);

        $ci->db->order_by('obs.id', 'DESC');

        $query = $ci->db->get();
        return $query->result(); // Array of objects return karega
    }
}
if (!function_exists('get_project_amount_difference')) {
    function get_project_amount_difference($project_id) {
        $CI =& get_instance();
        $CI->load->database();

        // Exact 15 Din Pehle ki Date & Time
        $fifteen_days_ago = date('Y-m-d H:i:s', strtotime('-15 days'));

        // -------------------------------------------------------------
        // 1. Sabse Latest / Current Expense Data (Today's Entry)
        // -------------------------------------------------------------
        $CI->db->select('expense_amount, expense_percentage, total_amount');
        $CI->db->from('tbl_project_finance_history');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('finance_distribution_type_id', 2);
        $CI->db->order_by('created_date', 'DESC');
        $CI->db->limit(1);
        $latest_query = $CI->db->get();

        $latest_expense_amount = 0;
        $latest_expense_percentage = 0;
        $total_project_amount = 0;

        if ($latest_query && $latest_query->num_rows() > 0) {
            $row = $latest_query->row();
            $latest_expense_amount     = (float)$row->expense_amount;
            $latest_expense_percentage = (float)$row->expense_percentage;
            $total_project_amount       = (float)$row->total_amount;
        }

        // -------------------------------------------------------------
        // 2. Exact 15 Din Pehle Kya Expense Data Tha (Cut-off Point)
        // -------------------------------------------------------------
        $CI->db->select('expense_amount, expense_percentage');
        $CI->db->from('tbl_project_finance_history');
        $CI->db->where('project_id', $project_id);
        $CI->db->where('finance_distribution_type_id', 2);
        $CI->db->where('created_date <=', $fifteen_days_ago); // 15 din pehle tak ka record
        $CI->db->order_by('created_date', 'DESC');
        $CI->db->limit(1);
        $previous_query = $CI->db->get();

        $previous_expense_amount = 0;
        $previous_expense_percentage = 0;

        if ($previous_query && $previous_query->num_rows() > 0) {
            $prev_row = $previous_query->row();
            $previous_expense_amount     = (float)$prev_row->expense_amount;
            $previous_expense_percentage = (float)$prev_row->expense_percentage;
        }

        // -------------------------------------------------------------
        // 3. Pichle 15 Dino ka Progress Calculations
        // -------------------------------------------------------------
        // Expense Amount me kitna increment hua
        $amount_difference = $latest_expense_amount - $previous_expense_amount;

        // Percentage me kitna jump/growth hua
        $percentage_difference_15_days = $latest_expense_percentage - $previous_expense_percentage;

        // Agar percentage direct calculate karna ho total amount ke reference se
        $calculated_percentage_from_total = 0;
        if ($total_project_amount > 0) {
            $calculated_percentage_from_total = ($amount_difference / $total_project_amount) * 100;
        }

        // -------------------------------------------------------------
        // 4. Return Output Array
        // -------------------------------------------------------------
        return [
            'total_project_amount'          => $total_project_amount,
            'latest_expense_amount'         => $latest_expense_amount,
            'previous_expense_amount'       => $previous_expense_amount,
            'amount_difference_15_days'     => $amount_difference,
            
            'actual_expense_percentage'     => round($latest_expense_percentage, 2), // Total Financial % as on today
            'calculated_percentage_15_days' => round($percentage_difference_15_days, 2) // Pichle 15 dino ka Financial Progress %
        ];
    }
}

function generateTPIandNCRids($tpi_id){
		$ci = &get_instance();
		$tpiData = $ci->CommonMdl->getResult('tbl_tpi',  '*', array('tpi_id' =>$tpi_id));
		if(!empty($tpiData)){
			foreach($tpiData as $key=>$tpi){
				$tpiCode = NULL;
				$getproject_code = $ci->CommonMdl->getRow('tbl_project','project_code',array('project_id'=>$tpi->project_id));

				$getcountNCR = $ci->CommonMdl->getResult('tbl_tpi_observation','*',array('tpi_id'=>$tpi->tpi_id,'is_delete'=>0));

				if(!empty($getproject_code) && empty($getcountNCR)){

					$tpiCode = $getproject_code->project_code.'/IR/'.$tpi->tpi_id;
					$res = $ci->CommonMdl->updateData(array('tpi_code' => $tpiCode), array('tpi_id' => $tpi->tpi_id), 'tbl_tpi');

				}

				if(!empty($getproject_code) && !empty($getcountNCR)){
					$tpiCode = $getproject_code->project_code.'/IR/'.$tpi->tpi_id;
					$res = $ci->CommonMdl->updateData(array('tpi_code' => $tpiCode), array('tpi_id' => $tpi->tpi_id), 'tbl_tpi');
					if($res){
						foreach($getcountNCR as $nkey=>$ncr){
							$count = '';
							if($nkey < 10){
								$count = '0'.($nkey + 1);
							}else{
								$count = ($nkey + 1);
							}
							$res2 = $ci->CommonMdl->updateData(array('ncr_code' => $tpiCode.'/'.$count), array('tpi_observation_id' => $ncr->tpi_observation_id), 'tbl_tpi_observation');
						}
						return 1;
					}else{
						echo $tpi->tpi_id.' not Updated.<br>';
					}

				}else{
					return 0;
				}
			}
		}else{
			return 0;
		}
}
function gettpiCodeByTPIid($tpi_id){
	$ci = &get_instance();
		$tpiData = $ci->CommonMdl->getRow('tbl_tpi',  '*', array('tpi_id' =>$tpi_id));
		if(!empty($tpiData)){
			return $tpiData->tpi_code;
		}else{
			return '';
		}

}

if (!function_exists('cap_at_hundred')) {
    /**
     * Cap value at 100. If less than 100, format to 2 decimal places.
     * Preserves trailing '%' sign if provided in input.
     *
     * @param int|float|string $value
     * @return string|int
     */
    function cap_at_hundred($value)
    {
        $stringValue = trim((string) $value);

        // Check if % exists in the input
        $hasPercent = str_ends_with($stringValue, '%');

        // Clean value by removing % for calculation
        $numericValue = (float) str_replace('%', '', $stringValue);

        if ($numericValue >= 100) {
            $formatted = 100;
        } else {
            // Format to 2 decimal places
            $formatted = number_format($numericValue, 2, '.', '');
        }

        // Re-attach % if original input had it
        return $hasPercent ? $formatted . '%' : $formatted;
    }
}