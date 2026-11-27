<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/* -------- small utils -------- */
if (!function_exists('pp_val')) {
  function pp_val($item, $key, $default = null) {
    if (is_array($item))  return array_key_exists($key, $item) ? $item[$key] : $default;
    if (is_object($item)) return isset($item->$key) ? $item->$key : $default;
    return $default;
  }
}
if (!function_exists('pp_to_array')) {
  function pp_to_array($v) {
    if (is_array($v))  return $v;
    if (is_object($v)) return array_values(get_object_vars($v));
    return [];
  }
}

/* Try multiple likely id keys */
if (!function_exists('pp_guess_task_id')) {
  function pp_guess_task_id($node) {
    foreach (['task_id','id','taskId','project_task_id','taskID'] as $k) {
      $v = pp_val($node, $k, null);
      if ($v !== null && $v !== '') return $v;
    }
    return null;
  }
}

/* Try multiple likely children keys */
if (!function_exists('pp_children_of')) {
  function pp_children_of($node) {
    foreach (['subtasks','subTasks','children','child','nodes'] as $k) {
      $arr = pp_to_array(pp_val($node, $k, []));
      if (!empty($arr)) return $arr;
    }
    return [];
  }
}

/* Build map: DB task_id -> "1.2.3" path */
if (!function_exists('pp_build_task_path_map')) {
  function pp_build_task_path_map($rootList) {
    $map = [];
    $roots = pp_to_array($rootList);

    $walk = function($node, $path) use (&$map, &$walk) {
      $tid = pp_guess_task_id($node);
      if ($tid !== null) $map[(string)$tid] = implode('.', $path);
      $i = 0;
      foreach (pp_children_of($node) as $sub) {
        $i++;
        $walk($sub, array_merge($path, [$i]));
      }
    };

    $i = 0;
    foreach ($roots as $node) { $i++; $walk($node, [$i]); }
    return $map;
  }
}

/**
 * Fetch & map dependencies for the plan (or for one task).
 * Returns entries in the view-ready shape:
 *   [ ['from'=>'1.2', 'to'=>'1.3.4', 'type'=>'FS', 'from_task_id'=>45, 'to_task_id'=>78], ... ]
 */
if (!function_exists('pp_get_task_dependencies')) {
  function pp_get_task_dependencies($project_id, $tree, $task_id = null, array $opts = []) {
    $defaults = [
      'direction'        => 'both',   // 'incoming' | 'outgoing' | 'both'
      'include_incoming' => true,     // include rows where dependent_project_id = project_id
      'type_column'      => null,     // if you add a column like 'dependency_type'
      'default_type'     => 'FS',
      'skip_unmapped'    => true,     // skip if either endpoint not found in $tree
    ];
    $opts = array_merge($defaults, $opts);

    $CI = &get_instance();
    if (!isset($CI->db)) $CI->load->database();

    // Build query
    $CI->db->start_cache();
    $select = 'project_id, project_task_id, dependent_project_id, dependent_project_task_id, flow_type';
    if (!empty($opts['type_column'])) $select .= ', '.$opts['type_column'].' AS dep_type';
    $CI->db->select($select)->from('tbl_project_task_dependencies');

    if ($opts['include_incoming']) {
      $CI->db->group_start()
               ->where('project_id', $project_id)
               ->or_where('dependent_project_id', $project_id)
             ->group_end();
    } else {
      $CI->db->where('project_id', $project_id);
    }

    if ($task_id !== null) {
      $task_id = (int)$task_id;
      if ($opts['direction']==='incoming') {
        $CI->db->where('project_task_id', $task_id);
      } elseif ($opts['direction']==='outgoing') {
        $CI->db->where('dependent_project_task_id', $task_id);
      } else {
        $CI->db->group_start()
                 ->where('project_task_id', $task_id)
                 ->or_where('dependent_project_task_id', $task_id)
               ->group_end();
      }
    }
    $CI->db->stop_cache();

    $rows = $CI->db->get()->result_array();
    $CI->db->flush_cache();

    $pathMap = pp_build_task_path_map($tree);

    $out = [];
    foreach ($rows as $r) {
      $succId = (string)$r['project_task_id'];             
      $predId = (string)$r['dependent_project_task_id'];   

      $fromPath = isset($pathMap[$predId]) ? $pathMap[$predId] : null;
      $toPath   = isset($pathMap[$succId]) ? $pathMap[$succId] : null;

      if ($opts['skip_unmapped'] && (!$fromPath || !$toPath)) continue;

      $type = $r['flow_type'];

      $out[] = [
        'from'         => $fromPath,
        'to'           => $toPath,
        'type'         => in_array($type, ['SF','SS','FF','FS']) ? $type : 'FS',
        'from_task_id' => (int)$r['dependent_project_task_id'],
        'to_task_id'   => (int)$r['project_task_id'],
      ];
    }
    return $out;
  }
}
