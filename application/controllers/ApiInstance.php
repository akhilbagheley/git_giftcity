<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ApiInstance extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    
    public function register(){
            $domain = $this->input->post('domain');
            $server_ip = $this->input->post('server_ip');
            $public_ip = $this->input->post('public_ip');
            $installation_hash = $this->input->post('installation_hash');
            $php_version = $this->input->post('php_version');
            $project_name = $this->input->post('project_name');

            $record = $this->db
                        ->where(
                            'domain_name',
                            $domain
                        )
                        ->get('tbl_project_instances')
                        ->row();
            if($record){
                $this->db
                    ->where(
                        'installation_hash',
                        $installation_hash
                    );

                $this->db->update(
                    'tbl_project_instances',
                    [
                        'domain_name'=>$domain,
                        'server_ip'=>$server_ip,
                        'public_ip'=>$public_ip,
                        'last_ping'=>date('Y-m-d H:i:s')
                    ]
                );
                echo json_encode([
                    'status'=>true,
                    'allow'=>($record->status == 1),
                    'message'=>($record->status == 1)
                        ? 'License Active'
                        : 'License Suspended'
                ]);

                return;
            }

            $data = [
                'domain_name' => $domain,
                'server_ip' => $server_ip,
                'public_ip' => $public_ip,
                'installation_hash' => $installation_hash,
                'php_version' => $php_version,
                'ci_version' => '3.1.13',
                'project_name' => $project_name,
                'status'=>1,
                'last_ping' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->insert(
                'tbl_project_instances',
                $data
            );

            echo json_encode([
                'status'=>true,
                'allow'=>true,
                'message'=>'Registration Successful'
            ]);
    }



    public function DomainList(){
        $data['domainList'] = $this->CommonMdl->getResult('tbl_project_instances', $clms = '*', $whr = '', array('col_name' => 'id', 'order' => 'acs'));
        $this->load->view('DomainListView',$data);
    }
    public function update_domain_status(){
        $domain_id = $this->input->post('domain_id');
        $domain_status = $this->input->post('domain_status');
        $res = $this->CommonMdl->updateData(array('status'=>$domain_status),array('id'=>$domain_id),'tbl_project_instances');
        if($res){
            echo json_encode(array('status'=>1,'msg'=>'Domain status changed successfully!'));
            exit;
        }else{
            echo json_encode(array('status'=>0,'msg'=>'Something went wrong!'));
            exit;
        }
    }
}