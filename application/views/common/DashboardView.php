<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/dashboard_new.css'); ?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
    <?php $this->load->view('common/dashheader'); ?>
    <style>
    .css-901oao {
        font-size: 14px !important;
    }

    .card-body .Twitter_Card {
        font-size: 14px !important;
    }

    .topnav {
        z-index: 999999999 !important;
    }

    #page-topbar {
        z-index: 999990 !important;
    }

    .activecalendardate .date_data,
    .active-meeting.date_data {
        color: #ff9f00;
        border: 2px solid #ff9f00;
        border-radius: 3px;
        padding-top: 9px !important;
        padding-bottom: 9px !important;
    }
    #container {
        height: 400px;
    }
    .highcharts-figure,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }
    .r-1mlwlqe {
        flex-basis: auto;
        width: 93% !important;
    }
    .Meeting_Sch {
        height: auto !important;
        padding-bottom: 7px;
    }
    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }
    .highcharts-data-table caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }
    .highcharts-data-table th {
        font-weight: 600;
        padding: 0.5em;
    }
    .highcharts-data-table td,
    .highcharts-data-table th,
    .highcharts-data-table caption {
        padding: 0.5em;
    }
    .highcharts-data-table thead tr,
    .highcharts-data-table tr:nth-child(even) {
        background: #f8f8f8;
    }
    .highcharts-data-table tr:hover {
        background: #f1f7ff;
    }
    .newcalandarwrapper {
        margin: 0px auto;
        width: 700px;
        max-width: 100%;
    }
    .newcalandarwrapper {
        margin: 0px auto;
        max-width: 100%;
        padding: 0px 0;
    }

    #calandardays,
    #smallcalandardays {
        margin: 0 auto 0;
        padding: 0;
        max-width: 100%;
        font-size: 8px;
        font-weight: 600;
    }
    ul#calandardays li,
    ul#smallcalandardays li {
        display: inline;
        /* padding: 5px 10px !important;*/
        width: 13.286%;
        float: left;
        margin-right: 1%;
        margin-bottom: 10px;
        border-radius: 4px;
        color: #000;
        position: relative;
        text-align: center;
        text-transform: uppercase;
    }
    #currentmonth i {
        font-size: 10px;
        cursor: pointer;
        margin: 0 25px;
        color: #ff8900;
        width: 10px;
        border-radius: 20px;
        padding: 0;
        margin-top: 2px;
    }
    /*body {
            overflow: hidden;
            }*/
    g.highcharts-no-tooltip.highcharts-button.highcharts-contextbutton.highcharts-button-normal {
        display: none;
    }
    text.highcharts-title {
        display: none !important;
    }
    text.highcharts-subtitle {
        display: none;
    }
    /* svg.highcharts-root {
            overflow: hidden;
            vertical-align: middle;
            height: 160px;
            width: 100% !important;
            }*/
    g.highcharts-no-tooltip.highcharts-button.highcharts-contextbutton {
        display: none;
    }
    .tab-menu {
        margin-top: 0px;
        width: 278px;
        margin: 0 auto;
        position: absolute;
        top: -10px;
        right: 12px;
        background: #f8f8fb;
    }
    .tab-menu ul {
        margin: 0;
        padding: 0;
        list-style: none;
        display: -webkit-box;
        display: -webkit-flex;
        display: -ms-flexbox;
        display: flex;
    }
    .tab-menu ul li {
        -ms-flex-preferred-size: 0;
        flex-basis: 0;
        -ms-flex-positive: 1;
        flex-grow: 1;
        max-width: 100%;
        text-align: center;
    }
    .tab-menu ul li a {
        color: #fff;
        text-transform: capitalize;
        letter-spacing: 0.44px;
        font-weight: bold;
        display: inline-block;
        padding: 18px 26px;
        display: block;
        text-decoration: none;
        transition: 0.5s all;
        background: #d0d062;
        border: 2px solid #d0d062;
        border-bottom: 0;
        border: none;
        background: none;
        color: #495057;
        padding: 2px 1px;
        border: 1px solid #ff9f00;
        font-weight: 600;
        font-size: 11px;
    }
    .tab-menu ul li a:hover {
        background: #d0d062;
        color: #fff;
        text-decoration: none;
        background: #ff9f00;
    }
    .tab-menu ul li a.active {
        background: #f4fcce;
        color: #000;
        text-decoration: none;
        color: white;
        background: #ff9f00;
        padding: 2px 1px;
        font-weight: 600;
    }
    .tab-box {
        display: none;
    }
    .tab-teaser {
        max-width: 800px;
        width: 100%;
        margin: 0 auto;
    }
    .tab-main-box {
        background: #f4fcce;
        padding: 0px 0px;
        border: 2px solid #d0d062;
        margin-top: -2px;
        background: none;
        border: 1px solid #d4d4d4;
        padding-top: 16px;
        border: none;
    }
    text.highcharts-credits {
        display: none;
    }
    .cont1 {
        width: 297px;
        margin: 0 auto;
    }
    .cont2 {
        width: 115px;
        margin: 0 auto;
        position: absolute !important;
    }
    .row.Second_Row {
        margin: 0px;
    }
    ul.verti-timeline.list-unstyled {
        margin-left: 0px;
    }
    .verti-timeline .event-list {
        padding: 0 0 10px 15px;
    }
    .verti-timeline .event-list .event-timeline-dot {
        left: 0px;
    }
    .media {
        margin: 0px 11px;
    }
    .Second_Row .Card_Border {
        height: 300px;
    }
    .waves-effect {
        border: none;
    }
    .activecalendardate .date_data {
        border: none;
    }
    .date_data {
        width: 31px;
        margin-bottom: 11px;
    }
    .activecalendardate .date_data,
    .active-meeting.date_data {
        color: #ff9f00;
        border: 1px solid #ff9f00;
        border-radius: 3px;
        padding-top: 9px !important;
        padding-bottom: 9px !important;
    }
    .activecalendardate1 .date_data {
        background: #ff9f00;
        color: #fff;
    }
    iframe#twitter-widget-0 {
        width: 197px !important;
    }
    .Card-3,
    .Card-1,
    .Card-2 {
        width: 100%;
        height: 75px !important;
        align-items: center;
        justify-content: space-around;
        margin-left: 0px;
        margin-right: 0px;
    }
    .com1 p {
        margin-bottom: 0px;
    }
    .row20 {
        text-align: center;
        border-right: 1px solid white;
    }

    .com1 h2.Project2 {
        margin-bottom: 0px;
    }

    .row20:last-child {
        border-right: 0px;
    }

    /*Responsive start*/
    @media only screen and ( max-width:3000px ){
        .card.Suvidha_1 {
            padding: 0px 14px 15px;
        }
    }

    @media screen and (max-width: 768px) {
        .col-md-3.Left_Panel {
            max-width: 20%;
        }
    }

    .media-body {
        font-size: 11px;
    }
    .media-body div {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    @media screen and (min-width: 768px) {
        .Left_Panel.col-md-2 {
            max-width: 20.66667%;
        }

        .col-md-10.Right_Sec {
            flex: 0 0 80.33333%;
            max-width: 79.33333%;
        }
    }

    ul.schedule-list {
        margin-bottom: 0px;
        margin-top: 4px;
    }

    ul.schedule-list li {
        font-size: 11px;
        display: flex;
        justify-content: space-between;
    }

    .schedule-list span {
        float: unset;
    }

    .schedule-list :before {
        left: 23px;
        height: 5px;
        width: 5px;
        margin: 5px 0 0;
    }

    #currentmonth {
        justify-content: center;
    }

    .card.Social {
        border-radius: 0px 0px 10px 10px;
    }

    .set_pd input[type=radio] {
        accent-color: #005bae !important;
    }

    .TaskCard {
        margin-top: 0px;
    }

    .card-body.Meeting_Sch {
        padding: 5px 3px;
    }

    .schedule-list :before {
        left: 7px;
    }

    .Meeting_Title {
        margin-top: 0px !important;
    }

    .card.meetingScheduler {
        border-radius: 0px 0px 10px 10px;
    }

    .card.meetingScheduler .Meeting_Title {
        padding: 0px 8px;
    }

    p.text-dark.Subtitle {
        margin-bottom: 0px;
    }

    .Project {
        width: 100%;
        padding-left: 1px;
        padding-right: 1px;
        font-size: 10px;
        font-weight: 500;
    }

    .Project2 {
        font-size: 20px;
    }

    .row20 {
        width: 50%;
    }

    .col-md-4.kpi-section {
        padding-left: 0px;
        padding-right: 10px;
    }

    @media (min-width: 1580px) and (max-width:2000px) {
        .card-body.Twitter_Card {
            height: 250px !important;
        }

        .css-1dbjc4n.r-1udh08x {
            max-height: 240px !important;
        }
    }

    .welcomeShare {
        margin-top: 18px !important;
    }

    .card.Social {
        height: 216px;
    }

    .Card-3 {
        margin-bottom: 0px;
    }

    .activecalendardate .date_data,
    .active-meeting.date_data {
        padding: 0px 0px !important;
    }

    .date_data {
        margin-bottom: 4px;
        border: none !important;
        margin-top: 3px;
    }

    .item.activecalendardate1.activecalendardate span.day {
        background: #ff9f00;
        color: white;
        padding: 3px 6px;
        border-radius: 3px;
    }

    .activecalendardate1 .date_data {
        background: none;
    }

    .active-meeting span.day {
        border: 1px solid #ff9f00;
        padding: 1px 6px;
        border-radius: 3px;
    }

    .date_data span.day {
        color: black;
    }

    .activecalendardate .date_data {
        background: none;
    }

    .activecalendardate1 span.day {
        background: #ff9f00;
        color: white;
        padding: 2px 6px;
        border-radius: 2px;
    }

    .activecalendardate .date_data span.day {
        background: #ff9f00;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
    }

    .Add-View a,
    .View_ROD a {
        color: #015aab;
    }

    .date_data span.day {
        color: black;
    }
    body[data-layout=horizontal] .page-content {
        padding-bottom: 21px;
    }

    .Left_Panel {
        height: 100vh;
    }

    .socialFortwitter::-webkit-scrollbar {
        width: 0px;
    }

    /* rack */
    .socialFortwitter::-webkit-scrollbar-track {
        background: #ffffff;
    }

    /* Handle */
    .socialFortwitter::-webkit-scrollbar-thumb {
        background: #fff;
    }

    /* Handle on hover */
    .socialFortwitter::-webkit-scrollbar-thumb:hover {
        background: #ffffff;
    }

    /* Track */
    .socialFortwitter::-webkit-scrollbar-track {
        background: white;
    }

    /* Handle */
    .socialFortwitter::-webkit-scrollbar-thumb {
        background: white;
    }

    /* Handle on hover */
    .socialFortwitter::-webkit-scrollbar-thumb:hover {
        background: white;
    }

    .financeForheight {
        height: 244px;
    }

    .recentBtn {
        margin-top: 0.5rem;
    }

    .donorWiseDis {
        width: 250px;
        margin: 0 auto;
    }

    .bordersection {
        border: 3px solid #6a0d0c;
        height: 42px;
        border-radius: 10px;
        width: 6px;
    }

    .Team_Meeting {
        font-size: 12px;
        line-height: 17px;
        margin-bottom: 0px;
    }

    .Team_Meeting span {
        font-size: 11px;
        color: #8c8686;
    }

    .meetingrow .row {
        margin: 0px;
    }

    .meetinghi {
        max-height: 123px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 8px;
    }

    .card.card_body {
        background: white;
        height: 51px;
        box-shadow: 0px 0px 3px 0px #7b7777;
        padding: 4px;
        margin-bottom: 9px;
        margin: 0px 12px;
    }

    .Team_Meeting a {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }

    .meetTeam {
        display: flex;
        align-items: center;
        padding-left: 0px;
    }

    .nomeetingavail {
        height: 36px !important;
        margin-bottom: 7px !important;
    }

    .nomeetingavail .row {
        margin: 0px !important;
    }

    .nomeetingavail .bordersection {
        height: 27px;
    }

    @media screen and (min-width: 1920px) {
        .Left_Panel {
            min-height: 100vh;
        }
        .Left-1 {
            font-size: 18px !important;
        }
        .card.Suvidha_1 h6 {
            font-size: 17px;
        }
        .card.Suvidha_1 p {
            font-size: 17px;
        }
        /* .card.Suvidha_1 {
            padding: 0px 14px;
        } */
        .Add-View {
            font-size: 17px;
        }
        .View_ROD {
            font-size: 18px;
        }
        #currentmonth {
            font-size: 19px;
            align-items: center;
        }
        #currentmonth i {
            display: flex;
            align-items: center;
            margin-top: 0px;
        }
        ul#calandardays li,
        ul#smallcalandardays li {
            font-size: 13px;
            margin-bottom: 1px;
        }

        #calandardays,
        #smallcalandardays {
            font-size: 13px;
        }

        .welcomeShare {
            margin-bottom: 17px;
        }

        .meetingSchedulerCl {
            margin-bottom: 19px;
        }

        .card-body.Twitter_Card {
            height: 333px !important;
        }

        .financeForheight {
            height: 342px;
            margin-bottom: 23px;
        }

        .card.Social.recentActivityGr {
            height: 306px;
            margin-bottom: 23px;
        }

        .Project {
            font-size: 14px;
        }

        .Card-3,
        .Card-1,
        .Card-2 {
            height: 108px !important;
        }

        .event-list .media h5 {
            font-size: 15px !important;
        }

        .media-body {
            font-size: 16px;
        }

        .verti-timeline .event-list {
            padding-bottom: 13px;
        }

        h5.card-title.Financial {
            font-size: 18px;
        }

        .donorWiseDis {
            width: 295px;
        }

        .cont1 {
            width: 355px;
        }

        .recentBtn {
            margin-top: 19px;
        }

        .date_data {
            width: 49px;
            margin-bottom: 5px;
        }

        .date_data span.day {
            font-size: 11px;
        }

        .com1 h2.Project2 {
            margin-top: 7px;
        }

        .tab-menu ul li a {
            font-size: 15px;
        }

        .tab-menu {
            width: 384px;
        }

        .tab-main-box {
            padding-top: 38px;
        }

        .cont2 {
            width: 147px;
        }

        .Second_Row .Card_Border {
            height: 338px;
        }
    }

    #container .highcharts-axis-labels.highcharts-coloraxis-labels {
        display: none;
    }

    #container .highcharts-legend-item.highcharts-undefined-series.highcharts-color-undefined {
        display: none;
    }

    #container .highcharts-legend-nav-inactive {
        display: none;
    }

    #container .highcharts-legend-navigation {
        display: none;
    }

    #container .highcharts-credits {
        display: none;
    }

    .socialFortwitter .css-1dbjc4n {
        font-family: inherit;
        display: none;
        font-size: 12px !important;
    }

    .basicseleccs .select2-hidden-accessible {
        position: relative !important;
        width: 100px !important;
        z-index: 999 !important;
        height: 0px !important;
    }

    .basicseleccs span.select2.select2-container.select2-container--default {
        width: 100% !important;
        height: 30px !important;
    }

    .basicseleccs .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
        font-size: 11px;
    }

    .basicseleccs .select2-container .select2-selection--single {
        height: 30px;
    }

    .divbox .box1:hover {
        background: #8b6191;
    }

    .clickDepartment {
        color: #545a61;
        height: 30px;
        border-radius: 3px;
        border: 1px solid #ced4da !important;
        font-size: 11px;
        width: 100%;
        padding: 4px 7px;
        margin-top: 20px !important;
    }

    .basicseleccs .select2-results__option {
        font-size: 11px;
    }

    span.select2-dropdown.select2-dropdown--below {
        width: 276px !important;
    }

    p.lable {
        font-size: 11px;
        text-align: center;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
        height: 28px;
        width: 34px;
        right: 0px;
    }

    /*my css code */
    header#page-topbar {
        position: relative;
        z-index: 9999;
    }

    .topnav.mobileNavMenu {
        position: relative;
        top: inherit !important;
    }

    .col-md-10.Right_Sec {
        overflow-y: scroll;
        height: 100vh;
        padding-bottom: 200px;
        margin-top: 0px !important;
    }

    .page-content {
        margin-top: 0px !important;
        padding-top: 0px !important;
    }

    .col-md-2.Left_Panel {
        flex: 20%;
        padding-bottom: 200px !important;
        margin-top: 0px;

        overflow-y: scroll;
    }

    html {
        overflow: hidden;
    }
    .card.Suvidha_1 p{
        line-height:normal!important;
    }
    /*end css code*/
    </style>
</head>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid p-0">
            <div class="row">
                <!--Left Panel-->
                <div class="col-md-2 Left_Panel">
                    <p class="welcome">Welcome <?php echo @$_SESSION['cv_user_full_name']; ?>
                    </p>
                    <div class="row divbox m-0">
                        <div class="col box1">
                            <a href="<?= base_url('notification/index/' . encrypt('approval')) ?>" title="Click here">
                                <label>Approvals <br>Pending</label><br>
                                <p class="count"><?php if (!empty($approval_req)) {
                                    echo number_format_custom(count($approval_req));
                                } else {
                                    echo '0';
                                } ?></p>
                            </a>
                        </div>
                        <div class="col box1">
                            <a href="<?= ($tts_tasks_created) ? base_url('tts/dashboard/ttsTasksListCreated') : 'javascript:void(0)' ?>"
                                title="Click here">
                                <label>Tickets <br>Created <br>By You</label><br>
                                <p class="count"><?= number_format_custom($tts_tasks_created) ?></p>
                            </a>
                        </div>
                        <div class="col box1" style="z-index:9;">
                            <a href="<?= ($tts_tasks_assigned) ? base_url('tts/dashboard/ttsTasksListAssigned') : 'javascript:void(0)' ?>"
                                title="Click here">
                                <label>Tickets <br>Assigned <br>to you <br></label><br>
                                <p class="count"><?= number_format_custom($tts_tasks_assigned) ?></p>
                            </a>
                        </div>
                    </div>
                    <div class="card-2 mt-2 meetingSchedulerCl">
                        <div class="card-title Left-1 text-center" style="margin-bottom: 0px;">Meeting Schedule</div>
                        <div class="card meetingScheduler">
                            <div class="card-body Meeting_Sch">
                                <span class="meeting_schedules_hidden d-none"></span>
                                <h4 class="card-title d-flex Meeting_Title" style="justify-content: space-between;"
                                    style="padding: 0px 10px;">
                                    <span class="Add-View">
                                        <a href="<?= base_url('dashboard/createmeetingschedule'); ?>"
                                            title="Click here">Add/View Meeting</a>
                                    </span>
                                    <span class="View_ROD">
                                        <a href="<?= base_url('dashboard/viewrod'); ?>" title="Click here">View MoM</a>
                                    </span>
                                </h4>
                                <div class="col-md-12 newcalandarwrapper">
                                    <span class="total_slot_hidden"></span>
                                    <span class="booked_slot_hidden"></span>
                                    <div id="currentmonth"><i class="fa fa-angle-left fa-2x" id="prevmonth"
                                            aria-hidden="true"></i> <span id="monthname"></span> <span
                                            id="yearname"></span> <i class="fa fa-angle-right fa-2x" id="nextmonth"
                                            aria-hidden="true"></i></div>
                                    <ul id="calandardays">
                                        <ul id="smallcalandardays">
                                            <li>Mon</li>
                                            <li>Tue</li>
                                            <li>Wed</li>
                                            <li>Thu</li>
                                            <li>Fri</li>
                                            <li>Sat</li>
                                            <li>Sun</li>
                                        </ul>
                                        <div class="disablecalandar"></div>
                                        <div class="dateRange checkbox_divs" id="dateRange"></div>
                                        <div id="bookingresultdaily"></div>
                                </div>
                                <div id="schedule-list-container">
                                    <ul class="schedule-list"></ul>
                                </div>
                            </div>
                            <div class="pd" id="divMeetingSchedles">
                            </div>
                        </div>
                    </div>
                    <div class="card-2 TaskCard mt-2">
                        <div class="card-title Left-1 text-center w-100" style="    margin-bottom: 6px;">Social Sources
                        </div>
                        <div class="card Social socialFortwitter">
                            <div class="card-body Twitter_Card" style="padding:0px;font-size: 12px;">
                                <a style="font-size: 12px!important; " class="twitter-timeline"
                                    href="https://twitter.com/prayagrajkumbh?lang=en" data-widget-id="twt1"
                                    data-chrome="nofooter noborders transparent"></a>
                                <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Left Panel Ends-->
                <!--Right Panel Begins-->
                <div class="col-md-10 Right_Sec">
                    <div class="">
                        <div class="row">
                            <div class="col-md-4 col-sm-12 mt-3 text-center">
                                <strong>Uttar Pradesh</strong>
                                <div id="upmap" style="height: 300px; margin-top: -9rem; margin-left: -84px;"></div>
                            </div>
                            <div class="col-md-8 col-sm-12 mt-2">
                                <div class="row">
                                    <div class="col-md-3 col-sm-12">
                                        <div class="card-2 welcomeShare" style="padding: 0px;">
                                            <div class="card-title Left-1 mt-2 text-center project">Project Details
                                            </div>
                                            <div class="card Suvidha_1 p_d project_body">
                                                <div class="">
                                                    <div class="">
                                                        <a href="<?= base_url() ?>master/projects" target="_blank"
                                                            title="Click here">
                                                            <p class="count"><?= $project_status['total_projects'] ?>
                                                            </p>
                                                        </a>
                                                    </div>
                                                    <div class="">
                                                        <p class="lable">Total no. of Projects</p>
                                                    </div>
                                                </div>
                                                <hr
                                                    style="background: #f4ecec;opacity: 1;margin-top: 10px;margin-bottom: 10px;">
                                                <div class="">
                                                    <div class="">
                                                        <a href="<?= base_url() ?>master/projects?status=1"
                                                            target="_blank" title="Click here">
                                                            <p class="count"><?= $project_status['active_projects'] ?>
                                                            </p>
                                                        </a>
                                                    </div>
                                                    <div class="">
                                                        <p class="lable line_ma">Active no. of Projects</p>
                                                    </div>
                                                </div>
                                                <hr
                                                    style="background: #f4ecec;opacity: 1;margin-top: 10px;margin-bottom: 10px;">
                                                <div class="">
                                                    <div class="">
                                                        <a href="<?= base_url() ?>master/projects?completed=1"
                                                            target="_blank" title="Click here">
                                                            <p class="count">
                                                                <?= $project_status['completed_projects'] ?></p>
                                                        </a>
                                                    </div>
                                                    <div class="">
                                                        <p class="lable line_ma">Completed no. of Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-9 col-sm-12">
                                        <div class="row">
                                            <div class="col-md-12 text-center relative">
                                                <hr class="buttonhr">
                                                <button class="btnActivitytype" style="color: black!important;">Activity
                                                    Status</button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 text-center">
                                                <select name="" id="selectDepartment" class="mt-3 clickDepartment"
                                                    style="position: relative;z-index: 999;width:100%;">
                                                    <option value="">All Department</option>
                                                    <?php
                                                        foreach ($departentList as $dept) {
                                                            ?>
                                                    <option value="<?= $dept->agency_id ?>"><?= $dept->agency_name ?>
                                                    </option>
                                                    <?php
                                                            }
                                                            ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4 text-left basicseleccs" style="margin: 0 auto;">
                                                <select class="js-example-basic-single newselect2class"
                                                    id="projectselect" name="state"
                                                    style="position: relative;z-index: 999;">
													<?php $pro_ids = ""; ?>
                                                    <option value="All">All Projects</option>
                                                    <?php if (!empty($user_pro_list)) {
                                                                foreach ($user_pro_list as $proVal) { 
																	$pro_ids .= $proVal->project_id .',';
                                                                    ?>
                                                    <option value="<?php echo $proVal->project_id; ?>">
                                                        <?php echo $proVal->project_title; ?></option>
                                                    <?php }
                                                            } ?>
                                                </select>
												<?php $pro_ids = rtrim($pro_ids, ',');?>
												<input type="hidden" id="pro_ids" value="<?php echo $pro_ids; ?>">
                                            </div>
                                            <div class="col-md-4 text-center" style="margin: 0 auto;">
                                                <select name="critical" id="critical-pro" class="mt-3 clickDepartment"
                                                    style="position: relative;z-index: 999;">
                                                    <option value="all_activity">All Activities</option>
                                                    <option value="critical">Critical Activities</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <figure class="highcharts-figure"
                                                    style="margin-top:0px;margin-left:5px;">
                                                    <div id="container" style="height: 282px;"></div>
                                                </figure>
                                                <hr
                                                    style="background: #6a0d0c;opacity: 1;height: 1px;margin-bottom: 0px;margin-top: -55px;width: 100%;margin-left: 0px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin: 0px;">
                            <div class="col-md-4 kpi-section" style="display: none;">
                                <div class="">
                                    <div class="Card-1 card-body d-flex p-1">
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-light Project">Total No. of<br>Projects</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>master/projects" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2 "><?= $project_status['total_projects'] ?></h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row20">
                                            <div class="com1 ">
                                                <p class="text-light Project ">Active No. of<br>Projects</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>master/projects?status=1" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2"><?= $project_status['active_projects'] ?></h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-light Project">Completed No. of <br>Projects</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>master/projects?completed=1" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2"><?= $project_status['completed_projects'] ?>
                                                    </h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="Card-2 card-body d-flex p-2">
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-dark Project">Cost Allocated <br>(in ₹)</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>dashboard/project_list_kpi" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2">
                                                        <?= round($project_status['total_allocated_cost'], 4) ?></h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-dark Project">Expenditure Incurred (in ₹)</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>dashboard/project_list_kpi" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2 ">
                                                        <?= round($project_status['total_expenditure_incurred'], 4) ?>
                                                    </h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-dark Project">Funds <br>Utilized</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url() ?>dashboard/project_list_kpi" target="_blank"
                                                    title="Click here">
                                                    <h2 class="Project2 ">
                                                        <?= round($project_status['total_fund_utilized'], 4) ?></h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="Card-3 card-body d-flex p-1">
                                        <div class="row20">
                                            <?php if ($apr_type == 'approver') { ?>
                                            <div class="com1">
                                                <p class="text-dark Project">Approvals <br>
                                                    Pending</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url('notification/index/' . encrypt('approval')) ?>"
                                                    title="Click here">
                                                    <h2 class="Project2"><?php if (!empty($approval_req)) {
                                                        echo number_format_custom(count($approval_req));
                                                    } else {
                                                        echo '0';
                                                    } ?>
                                                    </h2>
                                                </a>
                                            </div>
                                            <?php } else { ?>
                                            <div class="com1">
                                                <p class="text-dark Project">Approval <br>
                                                    Request</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= base_url('notification/approvalrequest/') ?>"
                                                    title="Click here">
                                                    <h2 class="Project2"><?php if (!empty($approval_req)) {
                                                        echo number_format_custom(count($approval_req));
                                                    } else {
                                                        echo '0';
                                                    } ?>
                                                    </h2>
                                                </a>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-dark Project">Tickets Created <br>by you</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= ($tts_tasks_created) ? base_url('tts/dashboard/ttsTasksListCreated') : 'javascript:void(0)' ?>"
                                                    title="Click here">
                                                    <h2 class="Project2"><?= number_format_custom($tts_tasks_created) ?>
                                                    </h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row20">
                                            <div class="com1">
                                                <p class="text-dark Project">Tickets Assigned <br>
                                                    to you</p>
                                            </div>
                                            <div class="com1">
                                                <a href="<?= ($tts_tasks_assigned) ? base_url('tts/dashboard/ttsTasksListAssigned') : 'javascript:void(0)' ?>"
                                                    title="Click here">
                                                    <h2 class="Project2 ">
                                                        <?= number_format_custom($tts_tasks_assigned) ?></h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 Card_Border financeForheight" style="display: none;">
                                <h5 class="card-title Financial donorWiseDis"></h5>
                                <div id="finance"></div>
                            </div>
                            <div class="col-md-4" style="display: none;">
                                <div class="">
                                    <div class="card-title Left-1 text-center">Recent Activities</div>
                                    <div class="card Social recentActivityGr">
                                        <div class="card-body" style="padding:5px 6px;">
                                            <?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
                                            <ul class="verti-timeline list-unstyled">
                                                <?php if (!empty($user_activities)) {
                                                        $i = 0;
                                                        foreach ($user_activities as $user_activity) {
                                                            ?>
                                                <li class="event-list">
                                                    <div class="event-timeline-dot">
                                                        <i class="bx bx-right-arrow-circle font-size-18"></i>
                                                    </div>
                                                    <div class="media">
                                                        <div class="mr-3">
                                                            <h5 class="font-size-14">
                                                                <?= date('d M,Y', strtotime($user_activity->created_on)); ?>
                                                            </h5>
                                                        </div>
                                                        <div class="media-body">
                                                            <div>
                                                                <?= $user_activity->action ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <?php $i++;
                                                                if ($i > 3) {
                                                                    break;
                                                                }
                                                            }
                                                        } else { ?>
                                                <span class="head_notification">No activities</span>
                                                <?php } ?>
                                            </ul>
                                            <?php if (!empty($user_activities)) { ?>
                                            <div class="text-center recentBtn"><a
                                                    href="<?= base_url('dashboard/useractivitylist') ?>"
                                                    title="Click here"
                                                    class="btn btn-primary waves-effect waves-light btn-sm">View More <i
                                                        class="mdi mdi-arrow-right ml-1"></i></a></div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row Second_Row mt-4">
                        <div class="col-md-12 d-flex" style="    padding-left: 0px;">
                            <div class="kpi-section">
                            </div>
                            <div class="col-md-6 ml-2 Card_Border">
                                <h5 class="card-title Financial cont1">Project Financial Progress Summary</h5>
                                <div id="constructionProjectSummary"></div>
                            </div>
                            <div class="col-md-6 ml-2 Card_Border">
                                <h5 class="card-title Financial cont2">Ticket Status</h5>
                                <div class="tab-teaser">
                                    <div class="tab-menu">
                                        <ul>
                                            <li><a href="#" class="active" data-rel="tab-1"
                                                    style="border-radius: 8px 0px 0px 0px;">Agency Wise</a></li>
                                            <li><a href="#" data-rel="tab-2" class=""
                                                    style="border-radius: 0px 9px 0px 0px;"> Project Wise</a></li>
                                        </ul>
                                    </div>
                                    <div class="tab-main-box">
                                        <div class="tab-box" id="tab-1" style="display:block;">
                                            <div id="agencyWise" style="height:280px"></div>
                                        </div>
                                        <div class="tab-box" id="tab-2">
                                            <div id="ProjectWise" style="height:280px"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--Left Panel Ends-->
            </div>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <script type="text/javascript">
    $(document).ready(function() {
        $(this).scrollTop(0);
    });
    </script>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://unpkg.com/@google/markerclustererplus@4.0.1/dist/markerclustererplus.min.js"></script>

    <section class="social_meadia">
        <div class="main_div">
            <ul>
                <li>
                    <a href="https://www.facebook.com/PrayagrajKumbh" target="_blank">
                        <img src="<?= base_url('assets/public/images/facebook_icon.png'); ?>"><span
                            style="position: relative;font-size: 14px;color: white;margin-left: 10px;">Facebook</span>
                    </a>
                </li>
                <li>
                    <a href="https://twitter.com/prayagrajkumbh?lang=en" target="_blank">
                        <img src="<?= base_url('assets/public/images/twitter_icon.png'); ?>"><span
                            style="position: relative; font-size: 14px; color: white; margin-left: 14px;">Twitter <span
                                style="visibility: hidden;">df</span></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <section class="footer_button">
        <div class="button_type">
            <div class="icon">
                <img src="<?= base_url('assets/public/images/Recent_Activities.png'); ?>">
            </div>
            <label>Recent<br>Activities</label>
        </div>
    </section>
    <!-- pop up Recent -->
    <section class="Recent_popup" style="display: none;">
        <div class="card-header">
            <div class="card-title">Recent Activities <p class="close_icon"><i class="fa fa-times"
                        aria-hidden="true"></i></p>
            </div>
        </div>
        <div class="card-body">
            <?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?>
            <ul class="verti-timeline list-unstyled">
                <?php
                        if (!empty($user_activities)) {
                            $i = 0;
                            foreach ($user_activities as $user_activity) {
                                ?>
                <li class="event-list">
                    <div class="event-timeline-dot">
                        <i class="bx bx-right-arrow-circle font-size-18"></i>
                    </div>
                    <div class="media">
                        <div class="mr-3">
                            <h5 class="font-size-14"><?= date('d M,Y', strtotime($user_activity->created_on)); ?></h5>
                        </div>
                        <div class="media-body">
                            <div>
                                <?= $user_activity->action ?>
                            </div>
                        </div>
                    </div>
                </li>
                <?php
        $i++;
        if ($i > 4) {
            break;
        }
    }
} else {
    ?>
                <span class="head_notification">No activities</span>
                <?php } ?>
            </ul>
            <?php if (!empty($user_activities)) { ?>
            <div class="text-center mt-4"><a href="<?= base_url('dashboard/useractivitylist') ?>"
                    class="btn btn-primary waves-effect waves-light btn-sm">View More <i
                        class="mdi mdi-arrow-right ml-1"></i></a></div>
            <?php } ?>
        </div>
    </section>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js">
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    <script>
    $(document).ready(
        function() {
            $(".button_type").click(function() {
                $(".Recent_popup").show();
            });
        });
    $(document).ready(
        function() {
            $(".close_icon").click(function() {
                $(".Recent_popup").hide();
            });
        });
    Highcharts.chart('agencyWise', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Agency Wise Assigned Ticket Status'
        },
        xAxis: <?= $tts_tasks_users ?>,
        yAxis: {
            min: 0,
            title: {
                text: 'No. of Tickets '
            },
            stackLabels: {
                enabled: false,
                style: {
                    fontWeight: 'bold',
                    color: ( // theme
                        Highcharts.defaultOptions.title.style &&
                        Highcharts.defaultOptions.title.style.color
                    ) || 'gray'
                }
            }
        },
        legend: {
            align: 'center',
            x: 0,
            verticalAlign: 'bottom',
            y: 0,
            floating: false,
            backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
            shadow: false
        },
        tooltip: {
            headerFormat: '<b>{point.x}</b><br/>',
            pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
        },
        plotOptions: {
            column: {
                stacking: 'normal',
                dataLabels: {
                    enabled: false
                },
                cursor: 'pointer',
                point: {
                    events: {
                        click: function(e) {
                            var categories = e.point.series.xAxis.userOptions.categories;
                            a = categories.indexOf(e.point.category);
                            location.href = this.series.userOptions.url + 'tts_task_status_id=' + this
                                .series.userOptions.datatype + '&agency_id=' + e.point.series.xAxis
                                .userOptions.users_id[a];
                        }
                    }
                }
            }
        },
        series: <?= $user_series ?>,
        // series: [ {
        //     showInLegend: false, 
        //     name: '',
        //     data: <?= $user_series ?>,
        //     colors: ['#43baee', '#a78ca5' , '#00c583' , '#1572a1', '#e28d00']
        //     }],
    });
    Highcharts.chart('ProjectWise', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Project Wise Ticket Status'
        },
        xAxis: <?= $tts_tasks_projects ?>,
        yAxis: {
            min: 0,
            title: {
                text: 'No. of Tickets '
            },
            stackLabels: {
                enabled: false,
                style: {
                    fontWeight: 'bold',
                    color: ( // theme
                        Highcharts.defaultOptions.title.style &&
                        Highcharts.defaultOptions.title.style.color
                    ) || 'gray'
                }
            }
        },
        legend: {
            align: 'center',
            x: 0,
            verticalAlign: 'bottom',
            y: 0,
            floating: false,
            backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || 'white',
            shadow: false
        },
        tooltip: {
            headerFormat: '<b>{point.x}</b><br/>',
            pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
        },
        plotOptions: {
            column: {
                stacking: 'normal',
                dataLabels: {
                    enabled: false
                },
                point: {
                    events: {
                        click: function(e) {
                            var categories = e.point.series.xAxis.userOptions.categories;
                            a = categories.indexOf(e.point.category);
                            location.href = this.series.userOptions.url + 'tts_task_status_id=' + this
                                .series.userOptions.datatype + '&project_id=' + e.point.series.xAxis
                                .userOptions.project_id[a];
                        }
                    }
                }
            }
        },
        series: <?= $project_series ?>
    });
    var donor_funds = <?= json_encode($donor_funds) ?>;
    console.log(donor_funds);
    Highcharts.chart('finance', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie',
            height: 220,
            backgroundColor: null
        },
        title: {
            text: 'Donor Wise Fund Distribution',
            align: 'center'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                depth: 35,
                dataLabels: {
                    enabled: false,
                    format: '{point.name}'
                },
                showInLegend: true
            },
            series: {
                cursor: 'pointer',
                point: {
                    events: {
                        click: function(e) {
                            console.log(this);
                            console.log(this.agency_id);
                            var donarUrl = '<?= base_url('dashboard/donor_fund/') ?>' + this.agency_id;
                            window.location.href = donarUrl;
                            //console.log('okkkkkkkkkkkkk');
                        }
                    }
                }
            }
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle',
            itemStyle: {
                fontSize: '10px',
            },
        },
        series: [{
            name: '',
            showInLegend: true,
            colorByPoint: true,
            data: donor_funds
        }],
    });
    Highcharts.chart('constructionProjectSummary', {
        chart: {
            type: 'bar',
            backgroundColor: null,
            height: 280,
        },
        title: {
            text: ''
        },
        xAxis: {
            categories: ['Payment released', 'Invoice in-progress', 'Invoice submitted', 'Expenditure Incurred',
                'Cost Allocated'
            ]
        },
        yAxis: {
            min: 0,
            title: {
                text: 'In ₹'
            }
        },
        legend: {
            reversed: true
        },
        plotOptions: {
            series: {
                stacking: 'normal',
                colorByPoint: true,
                dataLabels: {
                    enabled: false,
                },
                cursor: 'pointer',
                point: {
                    events: {
                        click: function() {
                            //console.log(this);
                            //console.log(this.category);
                            var url = '';
                            if (this.category == 'Payment released') {
                                url = '<?= base_url('dashboard/finance_kpi/invoice_approved') ?>';
                            }
                            if (this.category == 'Invoice in-progress') {
                                url = '<?= base_url('dashboard/finance_kpi/invoice_inprogress') ?>';
                            }
                            if (this.category == 'Invoice submitted') {
                                url = '<?= base_url('dashboard/finance_kpi/invoice_raised') ?>';
                            }
                            if (this.category == 'Expenditure Incurred') {
                                url = '<?= base_url('dashboard/project_list_kpi/expenditure_incurred') ?>';
                            }
                            if (this.category == 'Cost Allocated') {
                                url = '<?= base_url('dashboard/project_list_kpi/amount_allocated') ?>';
                            }
                            location.href = url;
                            //Add URl
                        }
                    }
                }
            },
        },
        series: [{
            showInLegend: false,
            name: '',
            data: <?= json_encode($suvidha_centre_progress_summary_graph) ?>,
            colors: ['#ff7510', '#fde92e', '#935f8f', '#e28d00', '#6a0d0c']
        }],
    });
    // Highcharts.chart('constructionProjectSummary', {
    //     chart: {
    //         type: 'column'
    //     },
    //     title: {
    //         text: 'World\'s largest cities per 2021'
    //     },
    //     subtitle: {
    //         text: 'Source: <a href="https://worldpopulationreview.com/world-cities" target="_blank">World Population Review</a>'
    //     },
    //     xAxis: {
    //         type: 'category',
    //         labels: {
    //             rotation: -45,
    //             style: {
    //                 fontSize: '13px',
    //                 fontFamily: 'Verdana, sans-serif'
    //             }
    //         }
    //     },
    //     yAxis: {
    //         min: 0,
    //         title: {
    //             text: 'Population (millions)'
    //         }
    //     },
    //     legend: {
    //         enabled: false
    //     },
    //     tooltip: {
    //         pointFormat: 'Population in 2021: <b>{point.y:.1f} millions</b>'
    //     },
    //     series: [{
    //         name: 'Population',
    //         data: [
    //         ['Tokyo', 37.33],
    //         ['Delhi', 31.18],
    //         ['Shanghai', 27.79],
    //         ['Sao Paulo', 22.23],
    //         ['Mexico City', 21.91],
    //         ['Dhaka', 21.74],
    //         ['Cairo', 21.32],
    //         ],
    //         dataLabels: {
    //             enabled: true,
    //             rotation: -90,
    //             color: '#FFFFFF',
    //             align: 'right',
    //             format: '{point.y:.1f}', // one decimal
    //             y: 10, // 10 pixels down from the top
    //             style: {
    //                 fontSize: '13px',
    //                 fontFamily: 'Verdana, sans-serif'
    //             }
    //         }
    //     }]
    // });
    </script>
    <script>
    $(document).ready(function() {
        myFunctiononload();
        $('.item.activecalendardate1').trigger('click');
    });
    </script>
    <script>
    function get_meeting_schedules(meeting_date) {
        $.ajax({
            type: "POST",
            url: '<?= base_url('dashboard/getActiveMeetingSchedules'); ?>',
            data: {
                meeting_date: meeting_date,
            },
            success: function(response) {
                //$("#schedule-list-container").html(response['_html']);
                $("#divMeetingSchedles").html(response['_html']);
            }
        });
    }
    </script>
    <script>
    // Calender script end
    var global_arr = '';
    var month = new Array();
    month[0] = "Jan";
    month[1] = "Feb";
    month[2] = "Mar";
    month[3] = "Apr";
    month[4] = "May";
    month[5] = "Jun";
    month[6] = "Jul";
    month[7] = "Aug";
    month[8] = "Sep";
    month[9] = "Oct";
    month[10] = "Nov";
    month[11] = "Dec";
    var abc = new Date().getFullYear();
    var d = new Date();
    var sdf = d;
    var kkk = month[d.getMonth()];
    var x = month[d.getMonth() + 1];
    var n = d.getMonth();

    function myFunctiononload() {
        var today1 = new Date();
        var llll = today1.getDate();
        todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
        jQuery("#dateRange").empty();
        // Get meeting schedules
        $.ajax({
            type: "POST",
            async: false,
            url: '<?= base_url('dashboard/checkMeetingSchedules'); ?>',
            success: function(res) {
                var result = JSON.parse(res);
                $('.meeting_schedules_hidden').text(result.test);
                var brt = [];
                var mgh = $('.meeting_schedules_hidden').text();
                brt = mgh.split(',');
                global_arr = brt;
                // populateCalendar(brt);
            }
        });
        var lastday = function(y, m) {
            return new Date(y, m + 1, 0).getDate();
        }
        var count1 = lastday(abc, n);
        i = 1;
        for (i; i <= count1; i++) {
            var getDaysInweek = function(year, month, i) {
                return new Date(year, month, i).getDate();
            };
            var ndf = new Date(abc, n, i);
            daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
            //alert(daysformatted);
            var bbb = ndf.toString();
            var cdf = bbb.split(month[n])[0];
            // var brt = [];
            // var mgh = $('.total_slot_hidden').text();
            // brt = mgh.split(',');
            // var lrt = [];
            // var gyu = $('.booked_slot_hidden').text();
            // lrt = gyu.split(',');
            var classname = '';
            if (global_arr[i - 1] == 1) {
                classname = 'active-meeting';
            } else {
                classname = '';
            }
            if (todayfomatted == daysformatted) {
                jQuery("#dateRange").append(
                    '<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' +
                    classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf +
                    '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
            } else {
                jQuery("#dateRange").append('<div class="item"><a href="javascript:void(0)"><div class="date_data ' +
                    classname + '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf +
                    '</span><span class="day">' + i + '</span> <span class="availableseat"></span></div></a></div>');
            }
            jQuery("#monthname").html(month[n]);
            jQuery("#yearname").html(abc);
        }
        var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
        qqq = rrr.toLowerCase();
        jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
    }
    // myFunctiononload();
    function myFunction() {
        var today1 = new Date();
        var llll = today1.getDate();
        jQuery("#dateRange").empty();
        var lastday = function(y, m) {
            return new Date(y, m + 1, 0).getDate();
        }
        var count1 = lastday(abc, n);
        i = 1;
        for (i; i <= count1; i++) {
            var getDaysInweek = function(year, month, i) {
                return new Date(year, month, i).getDate();
            };
            var ndf = new Date(abc, n, i);
            var bbb = ndf.toString();
            var cdf = bbb.split(month[n])[0];
            var lrt = [];
            var gyu = $('.meeting_schedules_hidden').text();
            lrt = gyu.split(',');
            jQuery("#dateRange").append(
                '<div class="item"><a href="javascript:void(0)"><div class="date_data"><input type="radio" name="rGroup" value="1" /><span class="week">' +
                cdf + '</span><span class="day">' + i + '</span> <span class="availableseat">' + lrt[i - 1] +
                '/<span class="total_slot">' + brt[i - 1] + '</span></span></div></a></div>');
            jQuery("#monthname").html(month[n]);
            jQuery("#yearname").html(abc);
        }
        var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
        qqq = rrr.toLowerCase();
        jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
        $('.date_data').each(function() {
            $(this).removeClass("fullfilled,fullavailable,fewavailable");
            var mgh = $(this).find('.availableseat').text();
            var mmm = mgh.split('/')[0];
            var rrr = mgh.split('/')[1];
            mmm = Number(mmm);
            rrr = Number(rrr);
            if (mmm == rrr) {
                $(this).addClass("fullfilled");
            }
            if (mmm < rrr) {
                $(this).addClass("fewavailable");
            }
            if (mmm == 0) {
                $(this).removeClass('fewavailable').addClass("fullavailable")
            };
            if (mmm == 0 & rrr == 0) {
                $(this).removeClass('fullfilled fullavailable').addClass('disabledate');
            };
        });
    }
    //  Calender script end
    // Get upcoming meeting schedules via ajax 
    jQuery("#nextmonth").on("click", function() {
        var today1 = new Date();
        var llll = today1.getDate();
        todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
        // Clear active date meetings list
        $("#schedule-list-container").html('');
        var month = new Array();
        month[0] = "Jan";
        month[1] = "Feb";
        month[2] = "Mar";
        month[3] = "Apr";
        month[4] = "May";
        month[5] = "Jun";
        month[6] = "Jul";
        month[7] = "Aug";
        month[8] = "Sep";
        month[9] = "Oct";
        month[10] = "Nov";
        month[11] = "Dec";
        var abc = jQuery("#yearname").text();
        var hhh = jQuery("#monthname").text();

        function nextmonth(month) {
            return month == hhh;
        }
        var d = new Date();
        var n = d.getMonth();
        var d = new Date();
        var sdf = d;
        var ttt = month.findIndex(nextmonth);
        var x = month[ttt + 1];
        var n = d.getMonth();
        setTimeout(function() {
            jQuery("#monthname").html(x);
            var n = ttt + 1;
            jQuery("#dateRange").empty();
            var lastday = function(y, m) {
                return new Date(y, m + 1, 0).getDate();
            }
            // Get meeting schedules
            $.ajax({
                type: "POST",
                async: false,
                url: '<?= base_url('dashboard/checkMeetingSchedules'); ?>',
                data: {
                    month: month,
                    year: year
                },
                success: function(res) {
                    var result = JSON.parse(res);
                    $('.meeting_schedules_hidden').text(result.test);
                    var brt = [];
                    var mgh = $('.meeting_schedules_hidden').text();
                    brt = mgh.split(',');
                    global_arr = brt;
                    // populateCalendar(brt);
                }
            });
            var count1 = lastday(abc, n);
            i = 1;
            for (i; i <= count1; i++) {
                var getDaysInweek = function(year, month, i) {
                    return new Date(year, month, i).getDate();
                };
                var ndf = new Date(abc, n, i);
                daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
                var bbb = ndf.toString();
                if (todayfomatted == daysformatted) {
                    jQuery("#dateRange").append(
                        '<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' +
                        classname +
                        '"><input type="radio" name="rGroup" value="1" /><span class="week">' +
                        cdf + '</span><span class="day">' + i +
                        '</span> <span class="availableseat"></span></div></a></div>');
                    setTimeout(function() {
                        jQuery('.item.activecalendardate1').next('.item').remove();
                        $('.item.activecalendardate1').trigger('click');
                    }, 100);
                } else {}
                if (hhh == "Dec") {
                    jQuery("#monthname").text("Jan");
                    jQuery("#yearname").text(Number(abc) + 1);
                    var cdf = bbb.split("Jan")[0];
                } else {
                    jQuery("#monthname").html(x);
                    jQuery("#yearname").html(abc);
                    var cdf = bbb.split(month[n])[0];
                }
                var classname = '';
                if (global_arr[i - 1] == 1) {
                    classname = 'active-meeting';
                } else {
                    classname = '';
                }
                jQuery("#dateRange").append(
                    '<div class="item"><a href="javascript:void(0)"><div class="date_data ' +
                    classname +
                    '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf +
                    '</span><span class="day">' + i + '</span></div></a></div>');
            }
            var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
            qqq = rrr.toLowerCase();
            jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
            $('.date_data').each(function() {
                var mgh = $(this).find('.availableseat').text();
                var mmm = mgh.split('/')[0];
                var rrr = mgh.split('/')[1];
                mmm = Number(mmm);
                rrr = Number(rrr);
                if (mmm == rrr) {
                    $(this).addClass("fullfilled");
                }
                if (mmm < rrr) {
                    $(this).addClass("fewavailable");
                }
                if (mmm == 0) {
                    $(this).removeClass('fewavailable').addClass("fullavailable")
                };
                if (mmm == 0 & rrr == 0) {
                    $(this).removeClass('fullfilled fullavailable').addClass('disabledate');
                };
            });
            var acd = $("#sportspopup ul li.selected .sport_name").text();
            $("#s_text").text(acd);
        }, 100);
        //var month =$("#monthname").text();
        var month = x;
        var year = $("#yearname").text();
        if (month == undefined) {
            var month = 'Jan';
            year = Number(year) + 1;
        }
        // alert(year);
        // alert(month+year);
    });
    jQuery("#prevmonth").on("click", function() {
        var today1 = new Date();
        var llll = today1.getDate();
        todayfomatted = today1.getFullYear() + " " + today1.getMonth() + " " + today1.getDate();
        // Clear active date meetings list
        $("#schedule-list-container").html('');
        var month = new Array();
        month[0] = "Jan";
        month[1] = "Feb";
        month[2] = "Mar";
        month[3] = "Apr";
        month[4] = "May";
        month[5] = "Jun";
        month[6] = "Jul";
        month[7] = "Aug";
        month[8] = "Sep";
        month[9] = "Oct";
        month[10] = "Nov";
        month[11] = "Dec";
        var abc = jQuery("#yearname").text();
        var hhh = jQuery("#monthname").text();

        function nextmonth(month) {
            return month == hhh;
        }
        var d = new Date();
        var sdf = d;
        var ttt = month.findIndex(nextmonth);
        var x = month[ttt - 1];
        var n = d.getMonth();
        setTimeout(function() {
            jQuery("#monthname").html(x);
            var n = ttt - 1;
            jQuery("#dateRange").empty();
            var lastday = function(y, m) {
                return new Date(y, m + 1, 0).getDate();
            }
            // Get meeting schedules
            $.ajax({
                type: "POST",
                async: false,
                url: '<?= base_url('dashboard/checkMeetingSchedules'); ?>',
                data: {
                    month: month,
                    year: year
                },
                success: function(res) {
                    var result = JSON.parse(res);
                    $('.meeting_schedules_hidden').text(result.test);
                    var brt = [];
                    var mgh = $('.meeting_schedules_hidden').text();
                    brt = mgh.split(',');
                    global_arr = brt;
                }
            });
            var count1 = lastday(abc, n);
            i = 1;
            for (i; i <= count1; i++) {
                var getDaysInweek = function(year, month, i) {
                    return new Date(year, month, i).getDate();
                };
                var ndf = new Date(abc, n, i);
                daysformatted = ndf.getFullYear() + " " + ndf.getMonth() + " " + ndf.getDate();
                var bbb = ndf.toString();
                if (todayfomatted == daysformatted) {
                    jQuery("#dateRange").append(
                        '<div class="item activecalendardate1"><a href="javascript:void(0)"><div class="date_data ' +
                        classname +
                        '"><input type="radio" name="rGroup" value="1" /><span class="week">' +
                        cdf + '</span><span class="day">' + i +
                        '</span> <span class="availableseat"></span></div></a></div>');
                    setTimeout(function() {
                        jQuery('.item.activecalendardate1').next('.item').remove();
                        $('.item.activecalendardate1').trigger('click');
                    }, 100);
                } else {}
                if (hhh == "Jan") {
                    jQuery("#monthname").text("Dec");
                    jQuery("#yearname").text(Number(abc) - 1);
                    var cdf = bbb.split("Dec")[0];
                } else {
                    jQuery("#monthname").html(x);
                    jQuery("#yearname").html(abc);
                    var cdf = bbb.split(month[n])[0];
                }
                var brt = [];
                var mgh = $('.total_slot_hidden').text();
                brt = mgh.split(',');
                var lrt = [];
                var gyu = $('.booked_slot_hidden').text();
                lrt = gyu.split(',');
                var classname = '';
                if (global_arr[i - 1] == 1) {
                    classname = 'active-meeting';
                } else {
                    classname = '';
                }
                jQuery("#dateRange").append(
                    '<div class="item"><a href="javascript:void(0)"><div class="date_data ' +
                    classname +
                    '"><input type="radio" name="rGroup" value="1" /><span class="week">' + cdf +
                    '</span><span class="day">' + i + '</span></div></a></div>');
            }
            var rrr = jQuery("#dateRange .item:nth-child(1)").find(".week").text();
            qqq = rrr.toLowerCase();
            jQuery("#dateRange .item:nth-child(1)").addClass(qqq);
            $('.date_data').each(function() {
                var mgh = $(this).find('.availableseat').text();
                var mmm = mgh.split('/')[0];
                var rrr = mgh.split('/')[1];
                mmm = Number(mmm);
                rrr = Number(rrr);
                if (mmm == rrr) {
                    $(this).addClass("fullfilled");
                }
                if (mmm < rrr) {
                    $(this).addClass("fewavailable");
                }
                if (mmm == 0) {
                    $(this).removeClass('fewavailable').addClass("fullavailable")
                };
                if (mmm == 0 & rrr == 0) {
                    $(this).removeClass('fullfilled fullavailable').addClass('disabledate');
                };
            });
            var acd = $("#sportspopup ul li.selected .sport_name").text();
            $("#s_text").text(acd);
        }, 1500);
        /*Ajax start*/
        var sport_id = $("input[name='sport_id']:checked").val();
        var fac_id = $("#headeracademyfacility option:selected").val();
        var fac_name = $("#headeracademyfacility option:selected").text();
        var sport_id = $("input[name='sport_id']:checked").val();
        var fac_type = $("#headeracademyfacility option:selected").attr('fac_type');
        var sport_name = $(this).find('.sport_name').text();
        var month = x;
        var year = $("#yearname").text();
        if (month == undefined) {
            var month = 'Dec';
            year = Number(year) - 1;
        }
        // showingLoader();
        /*Ajax End*/
    });
    /*    function calandardate(){
     jQuery(".date_data.selected").parents('.owl-item').each(function(){var yyy = jQuery("#monthname").text(); var ddd = jQuery("#yearname").text(); var mgh = jQuery(this).find(".day").text(); var cdf = mgh.split(" "); var kkk = cdf[0]; var eee = ddd + "-" + yyy + "-" + kkk; jQuery(this).append('<div style="display:none" id="ymd">'+eee+'</div>') });
             
     jQuery(".date_data.selected").parents(".owl-item").each(function(){var mgh = jQuery(this).find("#ymd").text(); var mghweek = jQuery(this).find(".week").text(); });
     }
             
     calandardate();*/
    $(document).on("click", '.item', function(e) {
        var month = new Array();
        month[0] = "Jan";
        month[1] = "Feb";
        month[2] = "Mar";
        month[3] = "Apr";
        month[4] = "May";
        month[5] = "Jun";
        month[6] = "Jul";
        month[7] = "Aug";
        month[8] = "Sep";
        month[9] = "Oct";
        month[10] = "Nov";
        month[11] = "Dec";
        $(this).addClass('activecalendardate');
        var today1 = new Date();
        var yyy = jQuery("#monthname").text();

        function nextmonth(month) {
            return month == yyy;
        }
        var ttt = month.findIndex(nextmonth);
        var ddd = jQuery("#yearname").text();
        var mgh = jQuery(this).find(".day").text();
        var monthpop = jQuery('#monthname').text();
        var cdf = mgh.split(" ");
        var kkk = cdf[0];
        var datetime = ddd + "-" + (ttt + 1) + "-" + kkk;
        $('.item').removeClass('activecalendardate');
        $(this).addClass('activecalendardate');
        // alert(ddd+ '-'+monthpop+ '-' + mgh) ;
        if (mgh >= 1 && mgh <= 9) {
            mgh = '0' + mgh;
        }
        var today = ddd + '-' + monthpop + '-' + mgh;
        // get meeting schedules via ajax
        get_meeting_schedules(today);
        // alert(eee);
        var fac_id = $("#headeracademyfacility option:selected").val();
        var sport_id = $("input[name='sport_id']:checked").val();
        var fac_type = $("#headeracademyfacility option:selected").attr('fac_type');
        //var datetime = $(this).find('#ymd').text();
        var day = $(this).find('.week').text();
        //alert(sport_id);
    });
    $('.tab-menu li a').on('click', function() {
        var target = $(this).attr('data-rel');
        $('.tab-menu li a').removeClass('active');
        $(this).addClass('active');
        $("#" + target).fadeIn('slow').siblings(".tab-box").hide();
        return false;
    });

    function getPointCategoryName(point, dimension) {
        var series = point.series,
            isY = dimension === 'y',
            axis = series[isY ? 'yAxis' : 'xAxis'];
        return axis.categories[point[isY ? 'y' : 'x']];
    }
    $('#projectselect, #critical-pro, #selectDepartment').change(function() {
        if ($(this).attr('id') == 'selectDepartment') {
            $('#projectselect').val('All');
            getDepartmentProjects();
        }
        chartdataByProject();

    });
    $(document).ready(function() {
        chartdataByProject();
    })

    function getDepartmentProjects() {
        var department = $('#selectDepartment').val();
        $.ajax({
            type: "POST",
            async: false,
            url: '<?= base_url('dashboard/projectByDepartment'); ?>',
            data: {
                department: department
            },
            success: function(res) {
                $('#projectselect').select2('destroy');
                var str_option = '<option value="All">All Projects</option>';
                for (let i = 0; i < res.length; i++) {
                    str_option += '<option value="' + res[i].project_id + '">' + res[i].project_title +
                        '</option>';
                }
                $('#projectselect').html(str_option);
                $('#projectselect').select2();
            }
        });
    }

    function chartdataByProject() {
        var department = $('#selectDepartment').val();
        var project_id = $('#projectselect').val();
        var pro_ids = $('#pro_ids').val();
        var activity_type = $('#critical-pro').val();
        $.ajax({
            type: "POST",
            async: false,
            url: '<?= base_url('dashboard/getactivityChartData'); ?>',
            data: {
                project_id: project_id,
                pro_ids: pro_ids,
                activity_type: activity_type,
                department: department
            },
            success: function(res) {
                activityStatus(res);
            }
        });
    }

    function activityStatus(chartData) {
        console.log($.type(JSON.parse(chartData)))
        Highcharts.chart('container', {
            chart: {
                backgroundColor: 'transparent',
                type: 'heatmap',
                marginTop: 10,
                marginBottom: 80,
                plotBorderWidth: 1
            },
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function() {
                                // alert('Category: ' + this.x + ', value: ' + this.y);
                                var activityType = this.x;
                                var percentage = this.y;
                                var distict = $('#critical-pro').val();
                                var project = $('#projectselect').val();
                                var donarUrl = '<?= base_url('dashboard/donor_fund/') ?>' + this.agency_id;
                                window.location =
                                    "<?= base_url('dashboard/') ?>proActivityListing/delayedontime/" +
                                    activityType + "/" + percentage + "/" + distict + "/" + project;
                            }
                        }
                    }
                }
            },
            title: {
                text: '',
                display: false
            },
            xAxis: {
                categories: ['', 'Delayed', 'Ontime'],
                labels: {
                    rotation: 0
                }
            },
            yAxis: {
                categories: ['0% - 25%', '26% - 50%', '51% - 75%', '76% - 100%'],
                text: '',
                display: true,
                title: {
                    text: 'Physical Progress'
                }
            },
            colorAxis: {
                min: 0,
                minColor: '#fceabd',
                maxColor: '#fccb06'
            },
            legend: {
                align: 'right',
                layout: 'vertical',
                margin: 0,
                verticalAlign: 'top',
                y: 25,
                symbolHeight: 280
            },
            tooltip: {
                formatter: function() {
                    return getPointCategoryName(this.point, 'x') + ' activities with progress between <b>' +
                        getPointCategoryName(this.point, 'y') + '</b> = <b>' + this.point.value + '</b> ';
                    //return '<b>' + getPointCategoryName(this.point, 'x') + '</b>  <br><b>' +this.point.value + '</b> Activities <br> Activities <br><b>' + getPointCategoryName(this.point, 'y') + '</b>';
                }
            },
            exporting: {
                buttons: {
                    contextButton: {
                        enabled: false
                    }
                }
            },
            series: [{
                name: 'Activity Status',
                borderWidth: 1,
                data: JSON.parse(chartData),
                dataLabels: {
                    enabled: true,
                    color: '#000000'
                }
            }],
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 100
                    },
                    chartOptions: {
                        yAxis: {
                            labels: {
                                formatter: function() {
                                    return this.value.charAt(0);
                                }
                            }
                        }
                    }
                }]
            }
        });
    }
    </script>
    <script>
    var simplemaps_countrymap_mapdata = {
        main_settings: {
            //General settings
            width: "responsive", //or 'responsive'
            background_color: "#FFFFFF",
            background_transparent: "yes",
            border_color: "#ffffff",
            pop_ups: "detect",
            // height:"500px",
            //State defaults
            state_description: "",
            state_color: "#6a0d0c",
            state_hover_color: "#6a0d0c",
            state_url: "https://vibescom.org/vibesdesign/baltoli_new/",
            border_size: 1.5,
            all_states_inactive: "no",
            all_states_zoomable: "yes",
            //Location defaults
            location_description: "Location description",
            location_color: "#FF0067",
            location_opacity: 0.8,
            location_hover_opacity: 1,
            location_url: "",
            location_size: 25,
            location_type: "square",
            location_image_source: "frog.png",
            location_border_color: "#FFFFFF",
            location_border: 2,
            location_hover_border: 2.5,
            all_locations_inactive: "no",
            all_locations_hidden: "no",
            //Label defaults
            label_color: "#d5ddec",
            label_hover_color: "#d5ddec",
            label_size: 22,
            label_font: "Arial",
            hide_labels: "no",
            hide_eastern_labels: "no",
            //Zoom settings
            zoom: "no",
            back_image: "no",
            initial_back: "no",
            initial_zoom: "no",
            initial_zoom_solo: "no",
            region_opacity: 1,
            region_hover_opacity: 0.6,
            zoom_out_incrementally: "no",
            //Popup settings
            popup_color: "white",
            popup_opacity: 0.9,
            popup_shadow: 1,
            popup_corners: 5,
            popup_font: "12px/1.5 Verdana, Arial, Helvetica, sans-serif",
            popup_nocss: "no",
            //Advanced settings
            div: "upmap",
            auto_load: "yes",
            url_new_tab: "no",
            images_directory: "default",
            fade_time: 0.1,
            link_text: "View Website",
        },
        state_specific: {
            "1": {
                name: "Uttar Pradesh",
                description: "default",
                color: "default",
                hover_color: "default",
                url: "default"
            }
        },
        // locations: {
        //   "0": {
        //     lat: 25.4358,
        //     lng: 81.8463,
        //     name: "Prayagraj "
        //   }
        labels: {}
    };
    $(document).ready(function() {
        $('#projectselect').select2();
    });
    </script>
    <script src="<?= base_url('assets/public/'); ?>countrymap_up.js"></script>
    </body>

</html>