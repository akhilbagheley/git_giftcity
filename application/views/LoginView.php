<!DOCTYPE html>
<html>

<head>
    <title>Gujarat International Finance Tec-City | Login Page</title>
    <!-- <//?php $this->load->view('common/head'); ?>  -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/bootstrap.min.css'); ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/public/css/login-new.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/all.min.css'); ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>" />
    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/vegas.min.css'); ?>" />

    <link rel="stylesheet" type="text/css" href="<?= base_url('new_assets/css/login.css'); ?>" />

</head>

<body class="login-body-page">
    <div id="page-loader" style="display:none;">
        <div class="loading">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <span class="loading-text typing-text">Loading... Please Wait</span>
    </div>

    <!-- Login Sections Start Here -->
    <div class="login-page">
        <section class="login-banner">
            <video class="login-banner__media" autoplay muted loop playsinline>
                <source src="<?= base_url('new_assets/videos/gift-city-video.mp4'); ?>" type="video/mp4">
            </video>

            <div class="login-banner__content">
                <div class="login-brand">
                    <img class="login-brand__logo" src="<?= base_url('assets/public/images/GIFT-CITY-LOGO.webp'); ?>" alt="GIFT City Logo">
                    <h1 class="login-brand__title">Gujarat International<br>Finance <span>Tec-City</span></h1>
                    <p class="login-brand__subtitle">Integrated Infrastructure Project<br>Management System (IIPMS)</p>
                    <div class="login-brand__accent"></div>
                </div>

                <div class="login-features">
                    <div class="login-feature"><span class="login-feature__icon"><i class="far fa-building"></i></span><span>Smart<br>Infrastructure</span></div>
                    <div class="login-feature"><span class="login-feature__icon"><i class="fas fa-cog"></i></span><span>Efficient<br>Management</span></div>
                    <div class="login-feature"><span class="login-feature__icon"><i class="fas fa-chart-bar"></i></span><span>Sustainable<br>Growth</span></div>
                </div>

                <div class="login-banner__footer">
                    <div class="login-info">
                        <div class="login-info__row">
                            <i class="fas fa-globe login-info__icon"></i>
                            <span>Enabling global business<br>and innovation in Gujarat</span>
                        </div>
                        <!-- <div class="login-info__tags">People <i></i> Partnerships <i></i> Progress</div> -->
                    </div>
                </div>
            </div>
        </section>

        <section class="login-panel">
            <!-- <div class="login-language">
                <i class="fas fa-globe"></i><span>English</span><i class="fas fa-chevron-down login-language__caret"></i>
            </div> -->

            <div class="login-card">
                <form class="login-form">
                    <img class="login-card__logo" src="<?= base_url('assets/public/images/GIFT-CITY-LOGO.webp'); ?>" alt="GIFT City Logo">
                    <h2 class="login-card__title">Sign In</h2>
                    <p class="login-card__subtitle">Welcome back! Login to access IIPMS</p>

                    <div class="alert alert-warning alert-dismissible fade hide" id="error_msg" role="alert"></div>

                    <div class="login-form__group">
                        <label class="login-form__label" for="username">Username</label>
                        <div class="login-form__field">
                            <span class="login-form__icon login-form__icon--left"><i class="far fa-user"></i></span>
                            <input type="text" id="username" placeholder="Enter Username" name="username" class="login-form__control">
                            <span class="login-form__icon login-form__icon--right"><i class="fas fa-envelope"></i></span>
                        </div>
                        <span class="login-form__error error" id="ErrUsername"></span>
                    </div>

                    <div class="login-form__group">
                        <label class="login-form__label" for="password">Password</label>
                        <div class="login-form__field pass-group">
                            <span class="login-form__icon login-form__icon--left"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" placeholder="Enter Password" name="password" class="pass-input login-form__control">
                            <span class="login-form__icon login-form__icon--right login-form__icon--action fas toggle-password fa-eye-slash show_password" id="confirmPasswordEye" role="button" tabindex="0" aria-label="Show or hide password"></span>
                        </div>
                        <span class="login-form__error error" id="ErrPassword"></span>
                    </div>

                    <div class="login-form__options">
                        <label class="login-form__check" for="checkbox1">
                            <input name="remember_me" id="checkbox1" type="checkbox">
                            <span>Remember Me</span>
                        </label>
                        <!-- <a class="login-form__link" href="javascript:void(0);">Forgot Password?</a> -->
                    </div>

                    <div class="login-submit">
                        <input type="submit" name="submit" id="user_login_btn" class="login-submit__btn" value="Sign In">
                        <i class="fas fa-arrow-right login-submit__arrow"></i>
                    </div>

                    <!-- <div class="login-divider"><span>OR</span></div>

                    <button type="button" class="login-sso">
                        <i class="far fa-building"></i><span>Sign in with SSO</span>
                    </button> -->

                    <div class="login-card__footer">
                        <span class="login-card__secure"><i class="fas fa-shield-alt"></i> Secure &amp; Encrypted Login</span>
                        <p class="login-card__copyright">Copyright &copy; 2026 - <strong>GIFT City</strong>, Government of Gujarat.</p>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <?php $this->load->view('common/foot'); ?>
    <?php if (isset($_COOKIE['username']) and isset($_COOKIE['password'])) {
        $username = $_COOKIE['username'];
        $password = $_COOKIE['password'];
        echo '<script>
        document.getElementById("username").value="' . $username . '";
        document.getElementById("password").value="' . $password . '";
        
        </script>';
    } ?>
    <script type="text/javascript">
        $(document).on('click', '.toggle-password', function() {
            // Toggle icon
            $(this).toggleClass("fa-eye fa-eye-slash");

            // Toggle input type
            var input = $('#password');
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    </script>
    <script type="text/javascript">
        //User login Script

        $('#user_login_btn').click(function(e) {
            e.preventDefault();
            var username = $('#username').val();
            var password = $('#password').val();
            var secretKey = 'SIMHASTH@2025';

            var csrfName = $('input[type="hidden"]').attr('name');
            var csrfHash = $('input[type="hidden"]').val();

            // 🔐 AES Encrypt
            var encryptedPassword = CryptoJS.AES.encrypt(password, secretKey).toString();

            $('#password').val(encryptedPassword);


            // var rem = [];
            // $(".remember:checked").each(function() {
            //     rem.push($(this).val());
            // });

            var rem = [];
            $(".remember:checked").each(function() {
                rem.push($(this).val());
            });
            // var rem = chkArray.join(',') ;
            //alert(rem);
            if (username == '') {
                $('#username').show();
                $('#ErrUsername').html('Please enter username');
                return false;
            } else {
                $('#ErrUsername').html('');
            }
            if (password == '') {
                $('#password').show();
                $('#ErrPassword').html('Please enter password');
                return false;
            } else {
                $('#ErrPassword').html('');
            }
            $('#page-loader').fadeIn('slow');

            $.ajax({
                type: "POST",
                //async: true,
                url: '<?= base_url('Login/user_login'); ?>',
                data: {
                    username: username,
                    password: encryptedPassword,
                    remember: rem
                },
                success: function(response) {
                    var res = JSON.parse(response);

                    if (res.status == 1) {
                        var rediredtUrl = '<?= base_url() ?>' + res.landingPage;
                        window.location.href = rediredtUrl;
                    } else if (res.status == 2) {
                        $('.alert-warning').removeClass('hide');
                        $('.alert-warning').addClass('show');
                        $('#error_msg').show();
                        $('#error_msg').html('You are account has been suspended. Please contact to admin');
                        $('#page-loader').fadeOut('slow');
                    } else if (res.status == 0) {
                        $('.alert-warning').removeClass('hide');
                        $('.alert-warning').addClass('show');
                        $('#error_msg').show();
                        $('#error_msg').text("You are entering Wrong Username or Password");
                        $('#page-loader').fadeOut('slow');
                    } else if (res.success == false) {
                        $('#ErrUsername').text(res.message.username);
                        $('#ErrPassword').text(res.message.password);
                        $('#page-loader').fadeOut('slow');
                        //console.log(res.message);
                    }
                }
            });

        });


        $('#imgagefadding').vegas({
            overlay: false,
            transition: 'blur',
            transitionDuration: 2000,
            delay: 5000,
            color: 'black',
            animation: 'random',
            animationDuration: 10000,
            slides: [{
                    src: '<?= base_url('assets/public/images/kumbh-banner-1.jpg'); ?>'
                },
                {
                    src: '<?= base_url('assets/public/images/kumbh-banner-2.jpg'); ?>'
                },
                {
                    src: '<?= base_url('assets/public/images/kumbh-banner-1.jpg'); ?>'
                }

            ]
        });
    </script>

    <script>
        $(document).on('click', '#confirmPasswordEye', function(event) {
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            var password = $('#password');
            var passwordAttr = password.attr('type');

            if (passwordAttr == 'password') {
                $('#' + inputID).attr('type', 'text');

            } else {
                $('#' + inputID).attr('type', 'password');

            }
        });
    </script>
    <script>
        $(function() {
            const targetDate = new Date(Date.UTC(2028, 3, 9));
            const now = new Date();
            const todayUTC = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate());
            let remaining = Math.ceil((targetDate - todayUTC) / (1000 * 60 * 60 * 24));
            if (remaining < 0) remaining = 0;
            const startCount = remaining + 3;

            function animateCounter($element, from, to, duration) {
                const range = from - to;
                const startTime = performance.now();
                const stepSize = Math.max(Math.floor(range / 50), 1);

                function update(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const currentValue = Math.floor(from - progress * range);
                    const steppedValue = Math.ceil(currentValue / stepSize) * stepSize;
                    $element.text(Math.max(steppedValue, to));

                    if (progress < 1) {
                        requestAnimationFrame(update);
                    } else {
                        $element.text(to);
                    }
                }
                requestAnimationFrame(update);
            }

            // $('#daysRemaining ').text(startCount); 
            // setTimeout(() => {
            //     animateCounter($('#daysRemaining '), startCount, remaining, 2000);
            // }, 500); 
            // $('#dayModal').fadeIn(500);

            $('#closeModal').on('click', function() {
                $('#dayModal').fadeOut(400);
            });

            $('#closeModal1').on('click', function() {
                $('#dayModal').fadeOut(400);
            });

            $('#dayModal').on('click', function(e) {
                if ($(e.target).is('#dayModal')) {
                    $(this).fadeOut(400);
                }
            });
        });

        function redirectToLive() {
            var url = 'https://www.simhasthpmis.mp.gov.in';
            window.location = url;
        }
    </script>
</body>

</html>
