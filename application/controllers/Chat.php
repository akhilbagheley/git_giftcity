<?php
defined('BASEPATH') or exit('Not direct script access allowed');

class  Chat extends MY_Controller
{

  public function __construct()
  {
    parent::__Construct();
    if (!$this->session->userdata('cv_user_id')) {
      redirect('login');
    }
    $this->load->model('CustomMdl');
    $this->load->model('CommonMdl');
    isUserLoggedIn();
  }

  public function index()
  {
    $data['user'] = $this->session->userdata();
    $cond = array('receiver_user_id' => $data['user']['cv_user_id']);
    ## ALL USERS LISTING
    // $data['chatUsers'] = $this->CommonMdl->getUserChats($data['user']['cv_user_id']);
    //print_data($data['chatUsers']);
    ## ALL USERS LISTING

    //my code
    $user_id = $data['user']['cv_user_id'];
    if ($user_id == 1) {
      // Admin: Load full history list
      $data['chatUsers'] = $this->CommonMdl->getUserChats($user_id);
    } else {
      // Normal User: Fetch ONLY the Admin record immediately
      $admin = $this->CommonMdl->getRow('tbl_user', 'user_id, user_full_name as user_name, login_time, is_login', array('user_id' => 1));

      $data['chatUsers'] = [
        [
          'user_id'      => $admin->user_id,
          'user_name'    => $admin->user_name,
          'is_login'     => $admin->is_login,
          'login_time'   => $admin->login_time,
          'chat_message' => 'Chat with Admin',
          'is_read'      => 'yes',
          'is_received'  => false,
          'created_on'   => date('Y-m-d H:i:s')
        ]
      ];
    }

    //end of my code

    $data['activeUser'] = (count($data['chatUsers'])) ? $data['chatUsers'][0] : [];
    if (!empty($data['activeUser'])) {
      ## ACTIVE USERS MESSAGES THREAD
      $totalMsg = count($this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $data['activeUser']['user_id']));
      $offset = ($totalMsg && ($totalMsg > CHAT_OFFSET)) ? ($totalMsg - CHAT_OFFSET) : 0;
      $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $data['activeUser']['user_id'], CHAT_OFFSET, $offset);
      // print_data($data['messages']);
      $data['maxId'] = 0;
      if (count($data['messages'])) {
        $data['maxId'] = $data['messages'][count($data['messages']) - 1]->chat_id;
        // print_data($data['maxId']);
      }

      ## ACTIVE USERS MESSAGES THREAD
    }
    $this->load->view('chat/Chat', $data);
  }

  public function searchUser()
  {
    $key = $this->input->post('key');
    $data['status'] = 1;
    $data['user'] = $this->session->userdata();
    $cond = array('receiver_user_id' => $data['user']['cv_user_id']);
    $data['chatUsers'] = $this->CommonMdl->getUserChats($data['user']['cv_user_id'], '', '', $key);


    //my code
    $user_id = $data['user']['cv_user_id'];
    if ($user_id != 1) {
      $data['status'] = 0;
      $data['data'] = ""; // Return empty content
      echo json_encode([
        'status' => 0,
        'data' => ''
      ]);
      exit;
    }

    //end of my code


    if (count($data['chatUsers'])) {
      //$data['activeUser'] = $data['chatUsers'][0];
      ## ALL USERS LISTING
      $data['data'] = $this->load->view('chat/includes/user-listing', $data, TRUE);
      ## ALL USERS LISTING
    } else {
      $data['data'] = "<div class='card no-user-found'>No users found</div>";
    }
    echo json_encode($data);
    exit;
  }

  public function chatThread()
  {
    $data['status'] = 1;
    $data['user'] = $this->session->userdata();
    $key = $this->input->post('key');
      //my code
    $user_id = $data['user']['cv_user_id'];

    if ($user_id != 1 && $key != 1) {
      $data['status'] = 0;
      $data['msg'] = "Unauthorized access to this thread.";
      echo json_encode($data);
      exit;
    }

    //end of my code



    ## ACTIVE USERS MESSAGES THREAD
    $data['activeUser'] = (array)$this->CommonMdl->getRow('tbl_user', '*, user_full_name as user_name', array('user_id' => $key));

    $dataToupdate = array("is_read" => "yes");
    $where = array('sender_user_id' => $data['user']['cv_user_id'], "receiver_user_id" => $key);
    $orwhere = array('sender_user_id' => $key, "receiver_user_id" => $data['user']['cv_user_id']);
    $this->CommonMdl->updateDataOrCond($dataToupdate, $where, $orwhere, 'tbl_user_chat');
    $totalMsg = count($this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $data['activeUser']['user_id']));
    $offset = ($totalMsg && ($totalMsg > CHAT_OFFSET)) ? ($totalMsg - CHAT_OFFSET) : 0;
    $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $key, CHAT_OFFSET, $offset);
    $data['maxId'] = 0;
    if (count($data['messages'])) {
      $data['maxId'] = $data['messages'][count($data['messages']) - 1]->chat_id;
    }
    $data['msgthread'] = $this->load->view('chat/includes/messages', $data, TRUE);

    ## ACTIVE USERS MESSAGES THREAD

    echo json_encode($data);
    exit;
  }

  public function postMessage()
  {
    $data['user'] = $this->session->userdata();
    $to = $this->input->post('to');
    $message = $this->input->post('msgBox');
    $attachment = $this->input->post('attachment');
    // echo "<pre>";
    // print_r($_FILES['attachment']);exit;
    $original_name = "";
    $file_name = "";
    if (isset($_FILES['attachment'])) {
      for ($i = 0; $i < count($_FILES['attachment']['name']); $i++) {
        $original_name1 = $_FILES['attachment']['name'][$i];
        $_FILES['attachment' . $i]['name'] =  $_FILES['attachment']['name'][$i];
        $_FILES['attachment' . $i]['type'] =  $_FILES['attachment']['type'][$i];
        $_FILES['attachment' . $i]['tmp_name'] =  $_FILES['attachment']['tmp_name'][$i];
        $_FILES['attachment' . $i]['error'] =  $_FILES['attachment']['error'][$i];
        $_FILES['attachment' . $i]['size'] =  $_FILES['attachment']['size'][$i];
        $user_attachment = '';
        $this->upload->initialize(set_upload_options(CHAT_ATTACHMENT));
        if ($this->upload->do_upload('attachment' . $i)) {
          $user_attachment = $this->upload->data();
        }
        if (isset($user_attachment['file_name'])) {
          if ($file_name == "") {
            $file_name = $user_attachment['file_name'];
            $original_name = $_FILES['attachment']['name'][$i];
          } else {
            $file_name = $file_name . "," . $user_attachment['file_name'];
            $original_name = $original_name . "," . $original_name1;
          }
        }
      }
    }
    $data['status'] = 1;
    $sender = $data['user']['cv_user_full_name'];
    //print_data($user_attachment);

    $array = array(
      'sender_user_id' => $this->session->userdata('cv_user_id'),
      'receiver_user_id' => $to,
      'chat_message' => $message,
      'attachment' => $file_name,
      'attachment_orginal_name' => $original_name,
      'created_on' => date("Y-m-d H:i:s")
    );
    $current_date = date("d M, Y h:i A");

    $array = $this->security->xss_clean($array);
    $this->CommonMdl->insertRow($array, 'tbl_user_chat');

    if ($user_attachment == "") {
      $data['returnHTML'] = '<li class="right"> <div class="conversation-list"> <div class="ctext-wrap"> <div class="conversation-name">' . $sender . '</div> <p> ' . nl2br($message) . ' </p> <p class="chat-time mb-0"><i class="bx bx-time-five align-middle mr-1"></i> ' . $current_date . '</p> </div> </div> </li>';
    } else {
      $fileLoadArray = explode(",", $file_name);
      $imagString = '';
      foreach ($fileLoadArray as $key => $file_name) {
        $imgArrayExtention = ['jpg', 'jpeg', 'png', 'JPG', 'JPG', 'PNG'];
        $excelArrayExtention = ['xls', 'xlsx', 'XLS', 'XLSX'];
        $pdfArrayExtention = ['pdf', 'PDF'];
        $docArrayExtention = ['doc', 'docx', 'DOC', 'DOCX'];
        $file = explode(".", $file_name);
        $ext = end(($file));
        $title = $file_name;
        if (strlen($original_name) > 12) {
          $stringCut = substr($original_name, 0, 12);
          $endPoint = strrpos($stringCut, ' ');
          //if the string doesn't contain any space then it will cut without word basis.
          $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
          $string .= '...';
          $original_name = $string;
        }
        if (in_array($ext, $imgArrayExtention)) {
          $imagString .= '<span class="media-chat"><img src="' . base_url('uploads/chat/' . $file_name) . '" width="100" height="100"><span class="filename" title="' . $title . '">' . $original_name . '</span></span>';
        } else if (in_array($ext, $excelArrayExtention)) {
          $imagString .= '<span class="media-chat"><img src="' . base_url('uploads/chat/default/excel.png') . '" width="100" height="100"><span class="filename" title="' . $title . '">' . $original_name . '</span></span>';
        } else if (in_array($ext, $pdfArrayExtention)) {
          $imagString .= '<span class="media-chat"><img src="' . base_url('uploads/chat/default/pdf.png') . '" width="100" height="100"><span class="filename" title="' . $title . '">' . $original_name . '</span></span>';
        } else if (in_array($ext, $docArrayExtention)) {
          $imagString .= '<span class="media-chat"><img src="' . base_url('uploads/chat/default/word.png') . '" width="100" height="100"> <span class="filename" title="' . $title . '">' . $original_name . '</span></span>';
        } else {
          $imagString .= '<span class="media-chat"><img src="' . base_url('uploads/chat/default/file.png') . '" width="100" height="100"> <span class="filename" title="' . $title . '">' . $original_name . '</span></span>';
        }
      }
      $data['returnHTML'] = '<li class="right"> <div class="conversation-list"> <div class="ctext-wrap"> <div class="conversation-name">' . $sender . '</div><div class="allmedia"> ' . $imagString . '</div> <p><span class="msgText" style="display: block; padding: 3px; text-align: left;">' . nl2br($message) . '</span> </p> <p class="chat-time mb-0"><i class="bx bx-time-five align-middle mr-1"></i> ' . $current_date . '</p> </div> </div> </li>';
    }
    $data['chatUsers'] = $this->CommonMdl->getUserChats($data['user']['cv_user_id']);
    $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $to);
    $data['maxId'] = 0;
    if (count($data['messages'])) {
      $data['maxId'] = $data['messages'][count($data['messages']) - 1]->chat_id;
    }
    $data['userListing'] = $this->load->view('chat/includes/user-listing', $data, TRUE);
    echo json_encode($data);
    exit;
  }

  public function chatThreadInternal()
  {
    $data['status'] = 1;

    $data['user'] = $this->session->userdata();
    $key = $this->input->post('key');
    $chatMinId = $this->input->post('chatMinId');
    ## ACTIVE USERS MESSAGES THREAD
    $data['activeUser'] = (array)$this->CommonMdl->getRow('tbl_user', '*, user_full_name as user_name', array('user_id' => $key));

    $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $key, '', '', $chatMinId);
    $data['msgthread'] = $this->load->view('chat/includes/internal-chat', $data, TRUE);
    $data['chatUsers'] = $this->CommonMdl->getUserChats($data['user']['cv_user_id']);
    $data['userListing'] = $this->load->view('chat/includes/user-listing', $data, TRUE);
    $data['minId'] = 0;
    if (count($data['messages'])) {
      $data['minId'] = $data['messages'][0]->chat_id;
    }
    $data['maxId'] = 0;
    if (count($data['messages'])) {
      $data['maxId'] = $data['messages'][count($data['messages']) - 1]->chat_id;
    }
    //print_data($data['messages']);
    ## ACTIVE USERS MESSAGES THREAD
    ##UPDATE READ COUNT
    // $dataToupdate = array("is_read"=> "yes");
    // $where = array('sender_user_id' => $data['user']['cv_user_id'], "receiver_user_id" => $key);
    // $orwhere = array('sender_user_id' => $key, "receiver_user_id" => $data['user']['cv_user_id']);
    // $this->CommonMdl->updateDataOrCond($dataToupdate, $where, $orwhere,'tbl_user_chat');
    echo json_encode($data);
    exit;
  }

  // public function paginate()
  // {

  //   $limit = CHAT_OFFSET;
  //   $data['status'] = 1;
  //   $data['user'] = $this->session->userdata();
  //   $key = $this->input->post('key');
  //   $offset = $this->input->post('offset');
  //   $data['activeUser'] = (array)$this->CommonMdl->getRow('tbl_user', '*, user_full_name as user_name', array('user_id' => $key));
  //   $totalMsg = count($this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $data['activeUser']['user_id']));
  //   // print_data($totalMsg);
  //   $offset = ($totalMsg && ($totalMsg > $offset)) ? ($totalMsg - $offset) : 0;
  //   $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'], $key, $limit, $offset);
  //   $data['msgthread'] = $this->load->view('chat/includes/internal-chat', $data, TRUE);
  //   $data['offset'] = $offset;
  //   $data['msg'] = $data['messages'];
  //   echo json_encode($data);
  //   exit;
  // }

public function paginate()
{
    $limit = CHAT_OFFSET;
    $data['status'] = 1;
    $data['user'] = $this->session->userdata();
    $key = $this->input->post('key');
    $offset = (int)$this->input->post('offset');

    $data['activeUser'] = (array)$this->CommonMdl->getRow('tbl_user','*, user_full_name as user_name',['user_id' => $key]);

    $totalMsg = (int)count($this->CommonMdl->getUserChatThread($data['user']['cv_user_id'],$data['activeUser']['user_id']));

//   if ($totalMsg > 0 && $offset >= $totalMsg) {
//     echo json_encode([
//         'status' => false,
//         'msgthread' => 'NO message left'
//     ]);
//     exit;
// }


    $offset = max($totalMsg - $offset - $limit, 0);

    $data['messages'] = $this->CommonMdl->getUserChatThread($data['user']['cv_user_id'],$key,$limit,$offset);

    if (empty($data['messages'])) {
      echo json_encode(['status'    => false,'msgthread' => 'NO message left']);
      exit;
    }
    $data['msgthread'] = $this->load->view('chat/includes/internal-chat',$data,true);

    echo json_encode($data);
    exit;
}





}
