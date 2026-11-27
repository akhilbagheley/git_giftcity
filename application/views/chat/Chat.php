<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <?php $this->load->view('common/dashhead'); ?>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-2">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>User Support</h2>
                </div>
            </div>
        </div>
        <!-- ./header -->

        <div class="container-fluid">

            <!-- end page title -->
            <div class="simhasth-chatbox">
                <div class="chat-leftsidebar simhasth-chat-sidebar" style="<?= ($this->session->userdata('cv_user_id') != 1) ? 'display:none;' : '' ?>">
                    <div class="chat-sidebar-header bg-primary-sidebar">
                        <div class="user-profile">
                            <img src="<?= base_url('assets/public/images/user.jpg') ?>" class="img-fluid" alt="User Profile" />
                        </div>
                        <h2 class="user-info-name">
                            <?= $user['cv_user_full_name'] ?>
                            <span class="user-status stats-point active__stats">Active</span>
                        </h2>
                        <div class="close-sidebar-mobile text-white">
                            <i class="fa fa-times"></i>
                        </div>
                    </div>
                    <div class="bg-soft-primary chat-history-list custom_scrollbar">
                        <!-- Only Admin sees the Search Box -->
                        <?php if ($this->session->userdata('cv_user_id') == 1): ?>
                            <div class="icon-field-search mb-2">
                                <input type="text" id="searchUser" class="form-control" placeholder="Type Name..." />
                                <i class="fa fa-search"></i>
                            </div>
                        <?php endif; ?>

                        <div class="chat-leftsidebar-nav">
                            <div class="tab-content">
                                <div class="tab-pane show active" id="chat">
                                    <div id="user-listing">
                                        <!-- This MUST load for everyone so JS can find the Admin ID -->
                                        <?php $this->load->view('chat/includes/user-listing'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Overlay -->
                <div class="simhasth-chat-overlay"></div>
                <div id="msgthread" class="simhasth-message-content">
                    <?php $this->load->view('chat/includes/messages') ?>
                </div>
            </div>
            <!-- end row -->
        </div>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script>
       const textarea = document.querySelector("textarea.form-control");

textarea.addEventListener("input", function () {
  this.style.height = "auto";
  this.style.height = this.scrollHeight + "px";
});

    </script>
    <script>
        $(document).ready(function() {
            var $sidebar = $('.simhasth-chat-sidebar');
            var $overlay = $('.chat-overlay');
            var $icon = $('.chat-toggle-btn i');
            $sidebar.removeClass('active');
            $overlay.hide();
            $icon.attr('class', 'fa fa-bars');

            function openSidebar() {
                $sidebar.addClass('active');
                $overlay.show();
                $icon.attr('class', 'fa fa-times');
            }

            function closeSidebar() {
                $sidebar.removeClass('active');
                $overlay.hide();
                $icon.attr('class', 'fa fa-bars');
            }
            $(document).on('click', '.chat-toggle-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openSidebar();
            });
            $(document).on('click', '.simhasth-chat-overlay', function() {
                closeSidebar();
            });
            $(document).on('click', '.close-sidebar-mobile', function() {
                closeSidebar();
            });
            $(document).on('click', '.getMessages', function() {
                if (window.innerWidth <= 1440) {
                    closeSidebar();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            function setChatSidebarHeight() {
                var windowHeight = $(window).height();
                var offset = 20;

                // 🔹 Sidebar elements
                var sidebarHeaderHeight = $('.chat-sidebar-header').outerHeight(true) || 0;
                var searchHeight = $('.icon-field-search').outerHeight(true) || 0;

                var sidebarHeight = windowHeight - (sidebarHeaderHeight + searchHeight + offset);

                $('.chat-history-list').css({
                    height: Math.max(sidebarHeight, 100) + 'px',
                    overflowY: 'auto'
                });

                // 🔹 Chat conversation elements
                var pageHeaderHeight = $('.page-title').outerHeight(true) || 0;
                var topNavbarHeight = $('.top-navbar').outerHeight(true) || 0;
                var inputAreaHeight = $('.typing-message-area').outerHeight(true) || 0;

                var messageHeight =
                    windowHeight -
                    (pageHeaderHeight + topNavbarHeight + inputAreaHeight + offset);

                $('.chat-conversation').css({
                    height: Math.max(messageHeight, 150) + 'px',
                    overflowY: 'auto'
                });
            }

            // Initial load
            setChatSidebarHeight();

            // On window resize
            $(window).on('resize', function() {
                setChatSidebarHeight();
            });

        });
    </script>
    <script type="text/javascript">
        $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);


        var searchRequest = null;
        var isScrolled = 0;
        var isLoading = false;
        var hasMoreMessages = true;
        var offset = parseInt('<?= CHAT_OFFSET ?>');
        $(document).ready(function() {
            loader(1);
            $(document).on({
                mouseenter: function() {
                    $(this).find('.media-chat-hover').show();
                    $(this).find('.media-chat-d').hide();
                },
                mouseleave: function() {
                    $(this).find('.media-chat-hover').hide();
                    $(this).find('.media-chat-d').show();
                }
            }, '.media-chat');
            //scrollSmoothToBottom("simplebar-offset");
            var minlength = 3;
            $("#searchUser").keyup(function() {
                var that = this,
                    value = $(this).val();
                if (value.length >= minlength) {
                    if (searchRequest != null)
                        searchRequest.abort();
                    searchRequest = $.ajax({
                        type: "POST",
                        url: "<?= base_url('chat/searchUser') ?>",
                        data: {
                            key: value
                        },
                        dataType: 'json',
                        success: function(data) {
                            if (data.status) {
                                console.log(data);
                                $('#user-listing').html(data.data);
                            }
                        }
                    });
                }
            });
            // USER SEARCH CANCEL
            $('#searchUser').keyup(function() {
                if ($(this).val().length < 3) {
                    if (searchRequest != null) {
                        searchRequest.abort();
                    }
                    searchRequest = $.ajax({
                        type: "POST",
                        url: "<?= base_url('chat/searchUser') ?>",
                        data: {
                            key: ""
                        },
                        dataType: 'json',
                        success: function(data) {
                            if (data.status) {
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
            $(document).on('click', '.getMessages', function() {
                var ele = $(this);
                $('.getMessages').removeClass('active');
                var user_id = $(this).attr('data-user');
                if (searchRequestThread != null) {
                    searchRequestThread.abort();
                }
                searchRequestThread = $.ajax({
                    type: "POST",
                    url: "<?= base_url('chat/chatThread') ?>",
                    data: {
                        key: user_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        if (data.status) {
                            ele.addClass('active');
                            $('#msgthread').html(data.msgthread);
                            $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
                        }
                    }
                });
            })

            // USERS MESSAGE THREAD

            // POST MESSAGE
            $(document).on('click', '.postMessage', function(e) {
                e.preventDefault();
                var formData = new FormData($('#messagesForm')[0]);
                var to = $('.simplebar-content .active').attr('data-user');
                formData.append('to', to);
                // $.each($("input[type=file]")[0].files, function(i, file) {
                //     formData.append('attachment', file);
                // });
                formData.append("attachment", document.getElementById('attachment'));
                //formData.append('attachment', $('input[type=attachment]'));
                if ($.trim($('#msgBox').val()) == "" && $('#attachment').val() == "") {
                    return false;
                }
                $.ajax({
                    url: "<?= base_url('chat/postMessage') ?>",
                    data: formData,
                    contentType: false,
                    processData: false,
                    cache: false,
                    async: false,
                    type: 'POST',
                    success: function(data) {
                        var data = JSON.parse(data);
                        //console.log(data);
                        if (data.status) {
                            $('body .fileUploaded').text('');
                            $('body .file').css('display', 'none');
                            $('#msgBox').val('');
                            $('#attachment').val('');
                            $('#current-messages').attr('data-maxId', data.maxId);
                            // console.log(data.returnHTML);
                            $('#current-messages').append(data.returnHTML);
                            $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
                            $('#user-listing').html(data.userListing);
                            $('.getMessages').removeClass('active');
                            $('*[data-user="' + to + '"]').addClass('active');
                            //var to = $('.simplebar-content .active').attr('data-user');

                        }
                    }
                });
            })
            $(document).on('change', '#attachment', function(e) {
                if ($(this).val()) {
                    var filename = $(this).val().split('\\').pop();
                    var length = $(this)[0].files.length;
                    if (length > 1) {
                        filename = filename + " and " + (length - 1) + " more";
                    }
                    var isvalid = 1;
                    if (length > 8) {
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
                    if (isvalid) {
                        $('body .fileUploaded').text(filename);
                        $('body .file').css('display', 'block');
                    } else {
                        $('#attachment').val('');
                        $('body .fileUploaded').text('');
                        $('body .file').css('display', 'none');
                    }

                } else {
                    $('#attachment').val('');
                    $('body .fileUploaded').text('');
                    $('body .file').css('display', 'none');
                }

            })
            // POST MESSAGE
            // $(document).on('scroll', '#current-messages', function(){ 
            //      console.log('scroll happened');
            // });
            // $('#current-messages').on('scroll', function() {
            //     var topLocation = $('#current-messages').scrollTop();
            //     console.log(topLocation);
            //     if (topLocation <= 20 && isScrolled==0) {
            //         isScrolled = 1;
            //         var user_id = $('.simplebar-content .active').attr('data-user');
            //         offset = offset + parseInt('<?= CHAT_OFFSET ?>');
            //         $.ajax({
            //             type: "POST",
            //             url: "<?= base_url('chat/paginate') ?>",
            //             data: {
            //                 key: user_id,
            //                 offset: offset
            //             },
            //             dataType: 'json',
            //             success: function(data) {
            //                 console.log(data);
            //                 if (data.status) {
            //                     $('#current-messages').prepend(data.msgthread);
            //                     $('#current-messages').animate({
            //                         scrollTop: 100
            //                     });;
            //                 }
            //             }
            //         });
            //     }
            //     // if(topLocation>=900){
            //     isScrolled = 0;
            //     // }
            // });
            $('#current-messages').on('scroll', function() {
                var $container = $(this);
                var scrollTop = $container.scrollTop();

                if (scrollTop > 20 || isLoading || !hasMoreMessages) return;
                isLoading = true;

                var user_id = $('.simplebar-content .active').attr('data-user');
                offset += parseInt('<?= CHAT_OFFSET ?>');

                var previousHeight = $container[0].scrollHeight;

                $.ajax({
                    type: "POST",
                    url: "<?= base_url('chat/paginate') ?>",
                    data: {
                        key: user_id,
                        offset: offset
                    },
                    dataType: 'json',
                    success: function(data) {

                        if (!data.status || $.trim(data.msgthread) === '') {
                            hasMoreMessages = false;

                            if (!$container.find('.no-more-msg').length) {
                                $container.prepend(
                                    '<div class="no-more-msg text-center text-muted">No more messages</div>'
                                );
                            }
                            return;
                        }

                        $container.prepend(data.msgthread);

                        var newHeight = $container[0].scrollHeight;
                        $container.scrollTop(newHeight - previousHeight);
                    },
                    complete: function() {
                        isLoading = false;
                    }
                });
            });
            loader(0);

        });



        setInterval(function() {
            var user_id = $('.simplebar-content .active').attr('data-user');
            // alert(user_id);
            var currentMaxId = $('#current-messages').attr('data-maxId');
            $.ajax({
                type: "POST",
                url: "<?= base_url('chat/chatThreadInternal') ?>",
                data: {
                    key: user_id,
                    chatMinId: currentMaxId
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    if (data.status) {

                        var minId = data.minId;
                        var maxId = data.maxId;
                        if (currentMaxId < maxId) {
                            $('#current-messages').attr('data-maxId', data.maxId);
                            $('#current-messages').append(data.msgthread);
                        }

                        if (!isScrolled) {
                            $('#current-messages').scrollTop($('#current-messages')[0].scrollHeight);
                        }

                        $('#user-listing').html(data.userListing);
                        $('.getMessages').removeClass('active');
                        $('*[data-user="' + user_id + '"]').addClass('active');
                    }
                }
            });
        }, 20000);
    </script>

</body>