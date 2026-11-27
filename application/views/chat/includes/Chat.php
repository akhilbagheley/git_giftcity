<!doctype html>
<html lang="en" style="overflow: hidden;">
   <head>
      <meta charset="utf-8" />
      <title>User-Dashboard</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <!-- App favicon -->
      <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
      <style type="text/css">
         .no-user-found{
            padding: 10px;
            text-align: center;
            margin: 0 auto;
         }
         .card_body {
             background: rgba(85,110,230,.25)!important;
             padding: 7px;
             border-radius: 5px;
         }
         .chat-list li.active a{background: rgba(85,110,230,.25);}
         .user-chat{    box-shadow: 0 0 8px 0px #bababa;
             border-radius: 5px;}
         .filename{
            display: block; padding: 1px; background: #3fc386; color: #fff; text-align: center;
         }
         .media-chat{
             display: block;
             text-align: center;
             border: 1px solid #c5c0c0;
             max-width: 120px;
             height: 123px;
             margin-right: 5px;
             margin-bottom: 5px;
             background: #fff
         }
         .media-chat img{
            padding: 2px;

         }
         .allmedia{
            display: flex;
            max-width: 470px;
            flex-wrap: wrap;
         }
         .media-chat-d{
                left: 37px;
             position: relative;
             right: 0;
             top: -120px;
             background: #556ee6;
             padding: p;
             padding-left: 5px;
             padding-right: 5px;
             height: 20px;
             color: #fff;
         }
         .media-chat-d: hover{
           left: 37px;
             position: relative;
             right: 0;
             top: -120px;
             background: #556ee6;
             padding: p;
             padding-left: 5px;
             padding-right: 5px;
             height: 20px;
             color: #fff;
         }
         .media-chat-hover{
             position: relative;
             top: -121px;
             left: 0px;
             background: #000000ab;
             padding: 16px;
             padding-bottom: 34px;
             font-size: 28px;
             display: none;
             padding-top: 24px;
             
         }
         .media-chat-hover a{
            color: #fff !important;
         }
         div#user-listing {
    overflow-y: scroll;
    height: 280px;
}
      </style>
   </head>
   <body style="overflow: hidden !important;">
      <div class="main-content">
         <div class="page-content">
            <div class="container-fluid">
               <!-- start page title -->
               <div class="row">
                  <div class="col-12">
                     <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Chat</h4>
                        <div class="page-title-right">
                           <ol class="breadcrumb m-0">
                              <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                              <li class="breadcrumb-item active">Chat</li>
                           </ol>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end page title -->
               <div class="d-lg-flex">
                  <div class="chat-leftsidebar mr-lg-4">
                     <div class="bg-soft-primary" style="background: transparent !important;">
                        <div class="py-4 border-bottom card" style="padding: 0 !important; margin-bottom: 0">
                           <div class="card_body">
                           <div class="media card-body">
                              <div class="align-self-center mr-3">
                                 <img src="<?=base_url('assets/public/images/user.jpg')?>" class="avatar-xs rounded-circle" alt="">
                              </div>
                              <div class="media-body">
                                 <h5 class="font-size-15 mt-0 mb-1" title="<?=$user['cv_user_designation']?>"><?=$user['cv_user_full_name']?></h5>
                                 <p class="text-muted mb-0"><i class="mdi mdi-circle text-success align-middle mr-1"></i> Active</p>
                              </div>
                           </div>
                           </div>
                        </div>
                        <div class="search-box chat-search-box py-2">
                           <div class="card_body">
                           <div class="position-relative">
                              <input type="text" class="form-control" placeholder="Search..." id="searchUser">
                              <i class="bx bx-search-alt search-icon"></i>
                           </div>
                           </div>
                        </div>
                        <div class="chat-leftsidebar-nav">
                           <div class="tab-content py-2">
                              <div class="card_body">
                                 <div class="tab-pane show active" id="chat" style="background: white; padding: 10px;">
                                    <div id="user-listing">
                                       <?php $this->load->view('chat/includes/user-listing');?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div id="msgthread" class="w-100">
                  <?php $this->load->view('chat/includes/messages')?>
                  </div>
               </div>
               <!-- end row -->
            </div>
            <!-- end main content-->
         </div>
      </div>
        <!-- Modal -->

      <?php $this->load->view('common/dashfooter');?>
      <?php $this->load->view('common/dashfoot');?>
   <script type="text/javascript">
      // USER SEARCH
	  
	  	 //(".simplebar-wrapper").animate({ scrollTop: $(document).height() }, "fast");
		 //$(".chat-conversation").stop().animate({ scrollTop: $(".messages")[0].scrollHeight}, 490);
	// jQuery(document).ready(function(){
		// jQuery(this).scrollTop(0);
	// });
	$('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
	
      var searchRequest = null;
      $(document).ready(function (){
         // $('.media-chat').hover(
         //   function () {
             // $(this).find('.media-chat-hover').show();
             // $(this).find('.media-chat-d').hide();
         //   }, 
         //   function () {
             // $(this).find('.media-chat-hover').hide();
             // $(this).find('.media-chat-d').show();
         //   }
         // );
         $(document).on({
              mouseenter: function () {
                $(this).find('.media-chat-hover').show();
                $(this).find('.media-chat-d').hide();
              },
              mouseleave: function () {
                $(this).find('.media-chat-hover').hide();
                $(this).find('.media-chat-d').show();
              }
          }, '.media-chat');
		  //scrollSmoothToBottom("simplebar-offset");
         var minlength = 3;
         $("#searchUser").keyup(function () {
           var that = this,
           value = $(this).val();
            if (value.length >= minlength ) {
               if (searchRequest != null) 
                  searchRequest.abort();
                  searchRequest = $.ajax({
                     type: "POST",
                     url: "<?=base_url('chat/searchUser')?>",
                     data: {
                        key : value
                     },
                     dataType:'json',
                     success: function(data){
                        if(data.status){
                           console.log(data);
                           $('#user-listing').html(data.data);
                        }
                     }
                  });
            }
         });
         // USER SEARCH CANCEL
         $('#searchUser').keyup(function(){
            if($(this).val().length<3){
               if (searchRequest != null){
                  searchRequest.abort();
               }
               searchRequest = $.ajax({
                  type: "POST",
                  url: "<?=base_url('chat/searchUser')?>",
                  data: {
                     key : ""
                  },
                  dataType:'json',
                  success: function(data){
                     if(data.status){
                        $('#user-listing').html(data.data);
                        //$('#msgthread').html(data.msgthread);
                     }
                  }
               });
            }
         })
         // USER SEARCH CANCEL

         // USERS MESSAGE THREAD
         var searchRequestThread = null;
         $(document).on('click','.getMessages',function(){
            var ele = $(this);
            $('.getMessages').removeClass('active');
            var user_id = $(this).attr('data-user');
            if (searchRequestThread != null){
               searchRequestThread.abort();
            }
            searchRequestThread = $.ajax({
               type: "POST",
               url: "<?=base_url('chat/chatThread')?>",
               data: {
                  key : user_id
               },
               dataType:'json',
               success: function(data){
                  console.log(data);
                  if(data.status){
                     ele.addClass('active');
                     $('#msgthread').html(data.msgthread);
                     $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
                  }
               }
            });
         })

         // USERS MESSAGE THREAD

         // POST MESSAGE
         $(document).on('click','.postMessage',function(e){
            e.preventDefault();
            var formData = new FormData($('#messagesForm')[0]);
            var to = $('.simplebar-content .active').attr('data-user');
            formData.append('to', to);
            // $.each($("input[type=file]")[0].files, function(i, file) {
            //     formData.append('attachment', file);
            // });
            formData.append("attachment", document.getElementById('attachment'));
            //formData.append('attachment', $('input[type=attachment]'));
             if($.trim($('#msgBox').val())=="" && $('#attachment').val()==""){
               return false;
             }
            $.ajax({
               url: "<?=base_url('chat/postMessage')?>",
               data: formData,
               contentType: false,
               processData: false,
               cache: false,
               async: false,
               type: 'POST',
               success: function(data){
                  var data = JSON.parse(data);
                  //console.log(data);
                  if(data.status){
                     $('body .fileUploaded').text('');
                     $('body .file').css('display', 'none');
                     $('#msgBox').val('');
                     $('#attachment').val('');
                    // console.log(data.returnHTML);
                     $('#current-messages').append(data.returnHTML);
      					 $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
      					 $('#user-listing').html(data.userListing);
      					 $('.getMessages').removeClass('active');
      					 $('*[data-user="'+to+'"]').addClass('active');
      					 //var to = $('.simplebar-content .active').attr('data-user');

                  }
               }
            });
         })
         $(document).on('change', '#attachment', function(e){
            if($(this).val()){
               var filename = $(this).val().split('\\').pop();
               var length = $(this)[0].files.length;
               if(length>1){
                  filename = filename +" and "+(length - 1)+ " more";
               }
               var isvalid = 1;
               if(length>8){
                  swal({
                       title: "Maximum 8 files can be selected",
                       text: "",
                       type: 'info',
                       showCancelButton: false,
                       confirmButtonColor: '#d33',
                       cancelButtonColor: '#3085d6',
                       confirmButtonText: 'Go Back',
                       allowOutsideClick: false
                   }).then((result) => {
                        if (result.value) {
                           isvalid = 0;
                           $('#attachment').val('');
                           $('body .fileUploaded').text('');
                           $('body .file').css('display', 'none');
                           $('#attachment').trigger('click');
                        }
                  })
               }
               if(isvalid){
                  $('body .fileUploaded').text(filename);
                  $('body .file').css('display', 'block');
               }else{
                  $('#attachment').val('');
                  $('body .fileUploaded').text('');
                  $('body .file').css('display', 'none');
               }
               
            }else{
               $('#attachment').val('');
               $('body .fileUploaded').text('');
               $('body .file').css('display', 'none');
            }
            
         })
         // POST MESSAGE
      });

    

 setInterval(function(){
    var user_id = $('.simplebar-content .active').attr('data-user');
    // alert(user_id);
     $.ajax({
               type: "POST",
               url: "<?=base_url('chat/chatThreadInternal')?>",
               data: {
                  key : user_id
               },
               dataType:'json',
               success: function(data){
                  console.log(data);
                  if(data.status){
                     $('#internal-chat').html(data.msgthread);
					 $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
					 $('#user-listing').html(data.userListing);
					 $('.getMessages').removeClass('active');
					 $('*[data-user="'+user_id+'"]').addClass('active');
                  }
               }
            });
    },20000); 
   
   </script>

</body>