<?php

function generate_pagination($obj, $pagination_url, $total_pages, $limit, $search_parameter = array()) {
    
    if(isset($search_parameter) && !empty($search_parameter)) { 
        $search_para_str = '?res=1';
        
        foreach ($search_parameter as $parameter_key => $parameter_value) {
            $search_para_str .= '&' . $parameter_key . '=' . $parameter_value;
        }
        
        $config['base_url'] = base_url($pagination_url.$search_para_str);
    } else {
        $config['base_url'] = base_url($pagination_url);
    }
   
    $config['suffix'] = '';
    $config['total_rows'] = $total_pages;
    $config['per_page'] = $limit;
    $config['enable_query_strings'] = true;
    $config['reuse_query_string'] = true;
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';
    $config['use_page_numbers'] = TRUE;
    
    // config for bootstrap pagination class integration
       $config['full_tag_open'] = '<ul class="pagination d-flex">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['num_tag_close'] = '</span></li>';
    $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
    $config['cur_tag_close'] = '</span></li>';
    $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['next_tag_close'] = '</span></li>';
    $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['prev_tag_close'] = '</span></li>';
    $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['first_tag_close'] = '</span></li>';
    $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['last_tag_close'] = '</span></li>';
    
    $obj->load->library('pagination');
    $obj->pagination->initialize($config);
    return $obj->pagination->create_links();
}

function generate_pagination_for_front($obj, $pagination_url, $total_pages, $limit) {
    
    $config['base_url'] = base_url($pagination_url);
    
    $config['suffix'] = '';
    $config['total_rows'] = $total_pages;
    $config['per_page'] = $limit;
    $config['enable_query_strings'] = true;
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';
    
    // config for bootstrap pagination class integration
       $config['full_tag_open'] = '<ul class="pagination">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['num_tag_close'] = '</span></li>';
    $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
    $config['cur_tag_close'] = '</span></li>';
    $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['next_tag_close'] = '</span></li>';
    $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['prev_tag_close'] = '</span></li>';
    $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['first_tag_close'] = '</span></li>';
    $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
    $config['last_tag_close'] = '</span></li>';
    
    $obj->load->library('pagination');
    $obj->pagination->initialize($config);
    
    return $obj->pagination->create_links();
}