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

       
        g.highcharts-no-tooltip.highcharts-button.highcharts-contextbutton.highcharts-button-normal {
            display: none;
        }

        text.highcharts-title {
            display: none !important;
        }

        text.highcharts-subtitle {
            display: none;
        }

        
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
        @media only screen and (max-width:3000px) {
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
            background: #fbcaac;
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

        .card.Suvidha_1 p {
            line-height: normal !important;
        }

         
        .filterDataSection .filter {
            text-align: center;
        }

        .filterDataSection .filter select {
            color: #545a61;
            height: 30px;
            border-radius: 3px;
            border: 1px solid #ced4da !important;
            padding: 4px 7px;
            font-size: 12px;
            width: 25%;
            font-weight: 600;
            box-shadow: 0px 0px 4px 1px #00000024;
            margin-right: 21px;
        }

        .filterDataSection .projectDetails {
            display: flex;
            align-items: center;
            padding: 13px 0px 13px;
            width: 100%;
            flex-wrap: wrap;
        }

        .filterDataSection .projectDetails ul {
            display: flex;
            align-items: center;
            margin: 0px;
            padding: 0px;
            width: 86%;
            list-style: none;
        }

        .filterDataSection .projectDetails h4 {
            font-family: Poppins, sans-serif;
            font-size: .8125rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            font-weight: 600;
            margin: 0px 0px;
            padding-right: 11px;
            width: 14%;
        }

        .filterDataSection .projectDetails ul li {
            width: 25%;
            padding-right: 16px;
        }

        .filterDataSection .projectDetails ul a {
            background: #D2DFFF !important;
            font-size: 11px;
            color: #16328f;
            font-weight: 300;
            padding: 7px 11px;
            display: inline-block;
            border-radius: 7px;
            width: 100%;
            border: #6a0d0c solid 1.5px;
        }

        .filterDataSection .projectDetails ul a span {
            color: #582f6a;
            font-size: 16px;
            font-weight: 600;
            display: block;
        }

        .filterDataSection {
            padding: 12px 0px 0px;
        }

        .filterDataSection .graphSection {
            margin: 0px;
        }

        .filterDataSection .graphSection .graph h3 {
            text-align: center;
            border: none;
            border-radius: 4px;
            background: white;
            display: table;
            font-size: 12px;
            line-height: 1.5;
            padding: 2px 0px 9px;
            color: #495057;
            font-weight: 600;
            position: relative;
        }

        .filterDataSection figure.highcharts-figure {
            background: #fff;
            border: none;
        }

        .filterDataSection .border {
            border: none !important;
            background: #fff !important;
            padding: 0px 0px 0px;
        }

        .filterDataSection .graphSection .graph h3 {
            margin: 10px auto 0px auto;
        }

        .filterDataSection .bgColor {
            background: #fff;
            padding: 11px 0px 0px;
            box-shadow: 0px 0px 2px 1px #cccccc40;
            border-radius: 3px;
            margin-bottom: 20px;
        }

        .filterDataSection .graphSection .graph h3:after {
            content: "";
            width: 100%;
            height: 2px;
            background: #6a0d0c;
            position: absolute;
            bottom: 1px;
            left: 50%;
            transform: translateX(-50%);
            -moz-transform: translateX(-50%);
            -webkit-transform: translateX(-50%);
        }

        .filterDataSection .dataProjectStatus {
            width: 100%;
            padding: 0px 15px;
        }

        .filterDataSection .dataProjectStatus .dataTable thead tr {
            text-align: left;
            padding: 10px 10px;
            font-size: 11px;
            color: #fff;
            box-shadow: 0px 0px 0px 0px !important;
            border-radius: 8px !important;
        }

        .filterDataSection .dataProjectStatus .dataTable td {
            text-align: left;
            padding: 10px 10px;
            font-size: 11px;
        }

        .filterDataSection .dataProjectStatus .dataTable tr {
            box-shadow: 0px 0px 0px 1px #ccccccb0;
            margin: 0px 0px !important;
            border-radius: 8px;
        }

        .filterDataSection .dataProjectStatus .dataTables_wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .filterDataSection .dataProjectStatus .dataTables_info {
            font-size: 12px;
            color: #000;
            margin-top: 7px;
        }

        .filterDataSection .dataProjectStatus .paging_simple_numbers {
            margin-top: 7px;
        }

        .filterDataSection .dataProjectStatus .paging_simple_numbers a {
            font-size: 12px;
            padding: 0px 5px;
            color: #000;
            cursor: pointer;
        }

        .filterDataSection .dataProjectStatus .dataTables_filter input[type="search"] {
            padding: 4px 9px;
            font-size: 12px;
            margin-left: 6px;
            outline: none;
        }

        .filterDataSection .dataProjectStatus .dataTables_filter label {
            font-size: 12px;
            color: #000;
        }

        .filterDataSection .dataProjectStatus label {
            font-size: 11px;
        }

        .filterDataSection .dataProjectStatus .dataTable tbody tr {
            background: #cccccc3d;
        }

        .filterDataSection .dataProjectStatus .dataTable tr.balnk {
            box-shadow: 0px 0px 0px 0px !important;
            border-radius: 8px !important;
        }

        .filterDataSection .dataProjectStatus .dataTable tr.balnk td {
            padding: 5px 0px;
        }

        .filterDataSection .dataProjectStatus .dataTable tr td:first-child {
            border-radius: 5px !important;
        }

        .filterDataSection .dataProjectStatus .dataTable thead th {
            text-align: left;
            padding: 10px 10px;
            background: #002160;
            outline: none;
        }

        .filterDataSection .dataProjectStatus .dataTable thead th:first-child {
            border-radius: 8px 0px 0px 8px;
        }

        .filterDataSection .dataProjectStatus .dataTable thead th:last-child {
            border-radius: 0px 8px 8px 0px;
        }

        .filterDataSection .dataProjectStatus table {
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .filterDataSection .dataProjectStatus label {
            margin-bottom: 0px;
        }

        .filterDataSection .dataProjectStatus h4.titlele {
            text-align: center;
            border: none;
            border-radius: 4px;
            background: transparent;
            display: table;
            font-size: 17px;
            line-height: 1.5;
            padding: 2px 0px 9px;
            color: #495057;
            font-weight: 600;
            position: relative;
            display: table;
            margin-bottom: 22px;
            margin: 0 auto 9px auto;
        }

        .filterDataSection .dataProjectStatus h4.titlele:after {
            content: "";
            content: "";
            width: 100%;
            height: 2px;
            background: #6a0d0c;
            position: absolute;
            bottom: 1px;
            left: 50%;
            transform: translateX(-50%);
            -moz-transform: translateX(-50%);
            -webkit-transform: translateX(-50%);
        }

        .filterDataSection .isLoader {
            width: 100%;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            z-index: 999999999999;
            position: fixed;
            background-color: rgba(000, 000, 000, 0.5);
            top: 0px;
            right: 0px;
            bottom: 0px;
        }

        .filterDataSection .isLoader img {
            margin-top: -70px;
        }

        section.Recent_popup {
            z-index: 99999;
        }

        .footer_button .button_type {
            padding: 6px 2px 0px 7px;
        }

        .footer_button .button_type .icon img {
            width: 18px;
        }

        .footer_button .button_type label {
            font-size: 8px;
            line-height: 10px;
            margin-bottom: 0px;
        }

        
        .mapSection {
            background: #fff;
            padding: 0px 0px 0px;
            box-shadow: 0px 0px 2px 1px #cccccc40;
            margin-bottom: 6px;
            height: 337px;
        }

        .filterDataSection .graphSection {
            padding: 0px 7px;
        }

        /* map css */
        #map {
            height: 100%;
            width: 100%;
        }

        .map-container {
            align-items: center;
            background-color: #6a0d0c;
            border-radius: 50%;
            color: #263238;
            display: flex;
            font-size: 14px;
            gap: 15px;
            min-height: 30px;
            justify-content: center;
            padding: 4px;
            position: relative;
            position: relative;
            transition: all 0.3s ease-out;
            width: 30px;
        }

        .map-container::after {
            border-left: 9px solid transparent;
            border-right: 9px solid transparent;
            border-top: 9px solid #6a0d0c;
            content: "";
            height: 0;
            left: 50%;
            position: absolute;
            top: 90%;
            transform: translate(-50%, 0);
            transition: all 0.3s ease-out;
            width: 0;
            z-index: 1;
        }

        .map-container .icon {
            align-items: center;
            display: flex;
            justify-content: center;
            color: #FFFFFF;
            padding-left: 7px;
        }

        .map-container .icon svg {
            height: 20px;
            width: auto;
        }

        .map-container .details {
            display: none;
            flex-direction: column;
            flex: 1;
        }

        .map-container .title {
            color: var(--primary-color);
            font-size: 14px;
            margin-bottom: 5px;
            margin-top: 5px;
        }

        .map-container .features {
            align-items: flex-end;
            display: flex;
            flex-direction: row;
            gap: 10px;
        }

        .map-container .features>div {
            align-items: center;
            background: #F5F5F5;
            border-radius: 5px;
            border: 1px solid #ccc;
            display: flex;
            font-size: 10px;
            gap: 5px;
            padding: 5px;
        }

        .map-container.highlight {
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 10px 10px 5px rgba(0, 0, 0, 0.2);
            min-height: 80px;
            padding: 8px 15px;
            width: auto;
        }

        .map-container.highlight::after {
            border-top: 9px solid #FFFFFF;
        }

        .map-container.highlight .details {
            display: flex;
        }

        .map-container.highlight .icon svg {
            width: 50px;
            height: 50px;
        }

        /*end css code*/


        /*inventary management css code*/
        .inventaryManagement .filter {
            background: #fff;
            box-shadow: 0px 0px 2px 1px #f2f2f2;
            margin-top: 10px;
            padding: 18px 5px 2px;
            border-radius: 4px;
            margin-bottom: 11px;
        }

        .inventaryManagement .filter select.form-control {
            padding: 7px 7px;
            height: auto;
            font-size: 12px;
            font-weight: 500;
        }

        .inventaryManagement button.btn.btn-primary.searchBtn {
            padding: 8px 37px;
            width: 100%;
        }

        .inventaryManagement input[type="date"] {
            text-transform: uppercase;
            font-weight: 500;
        }

        .inventaryManagement .sectionBox {
            margin: 0px -7px;
        }

        .inventaryManagement .sectionBox .bg {
            background: #fbcaac;
            text-align: center;
            padding: 9px 0px;
            border-radius: 4px;
            box-shadow: 0px 0px 1px 1px #f2f2f2;
        }

        .inventaryManagement .sectionBox .bg p {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .inventaryManagement .sectionBox .bg h2 {
            font-size: 12px;
            font-weight: 500;
        }

        .inventaryManagement .sectionBox .col {
            padding: 0px 7px;
        }

        .inventaryManagement .sectionItem {
            margin: 10px -8px 0px;
            color: #fff;
        }

        .inventaryManagement .sectionItem .bg {
            border-radius: 4px;
        }

        .inventaryManagement .sectionItem .col-md-3 {
            padding: 0px 7px;
        }

        .inventaryManagement .sectionItem .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
        }

        .inventaryManagement .sectionItem .header h5 {
            font-size: 13px;
            color: #fff;
            margin-bottom: 1px;
        }

        .inventaryManagement .sectionItem .header p {
            margin: 0px 0px 0px;
            font-size: 12px;
            font-weight: 400;
            color: #fff;
        }

        .inventaryManagement .sectionItem .bg .header {
            background: #6a0d0c;
            padding: 14px 11px;
            text-align: right;
            border-radius: 4px 4px 0px 0px;
        }

        .inventaryManagement .sectionItem .body {
            background: #fbcaac;
        }

        .inventaryManagement .sectionItem .body ul {
            list-style: none;
            padding: 13px 13px;
        }

        .inventaryManagement .sectionItem .body ul li {
            display: flex;
            align-items: baseline;
            margin-bottom: 13px;
        }

        .inventaryManagement .sectionItem .body ul li .text {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: calc(100% - 14px);
        }

        .inventaryManagement .sectionItem .body ul li .text h4 {
            font-size: 13px;
            color: #fff;
        }

        .inventaryManagement .sectionItem .body ul li .text p {
            font-size: 12px;
            margin-bottom: 0px;
        }

        .inventaryManagement .sectionItem .body ul li .text .numb {
            background: #fff;
            color: #000;
            font-weight: 600;
            padding: 5px 7px;
            border-radius: 4px;
            margin-left: 11px;
        }

        .inventaryManagement .sectionItem .body ul li .text div {
            padding: 0px 8px;
        }

        .inventaryManagement .sectionItem .body ul li .num {
            font-size: 17px;
            font-weight: 600;
            padding: 0px 6px 0px 0px;
            width: 34px;
        }

        .mapSection .gmnoprint.gm-style-mtc-bbw button {
            color: #000 !important;
        }
 
    </style>
</head>
<?php $this->load->view('common/dashheader'); ?>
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
                    <!----Invoice Approvals <br>Pending---->
                    <div class="row divbox m-0">
                        <div class="col box1">
                            <a href="<?= ($pending_invoice_count) ? base_url('ProjectInvoice/index/invoice_pending') : 'javascript:void(0)' ?>"
                                title="Click here">
                                <label>Invoice Approvals <br>Pending</label><br>
                                <p class="count"><?php if (!empty($pending_invoice_count)) {
                                                        echo ($pending_invoice_count);
                                                    } else {
                                                        echo '0';
                                                    } ?></p>
                            </a>

                        </div>
                    </div>
                    <!----End----->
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
                                    <div id="currentmonth"><i class="fa fa-angle-left fa-2x" id="prevmonth" aria-hidden="true"></i> <span id="monthname"></span> <span id="yearname"></span> <i class="fa fa-angle-right fa-2x" id="nextmonth" aria-hidden="true"></i></div>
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
                    <!--
                    <div class="card-2 TaskCard mt-2">
                        <div class="card-title Left-1 text-center w-100" style="margin-bottom: 6px;">Social Sources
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
					-->
                </div>
                <!--Left Panel Ends-->
                <!--Right Panel Begins-->
                <div class="col-md-10 Right_Sec filterDataSection">
                    <div class="col-sm-12 filter">
                        <div class="filter">
                            <select name="dpt_id" id="dpt_id" onchange="filter_prolist()">
                                <option value="">Select Department</option>
                                <?php if (!empty($departmentList)) {
                                    foreach ($departmentList as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->agency_id; ?>">
                                            <?php echo $dataVal->agency_name; ?></option>
                                <?php }
                                } ?>
                            </select>

                            <select name="project_id" id="project_id">
                                <option value="">Select Project</option>
                                <?php if (!empty($user_pro_list)) {
                                    foreach ($user_pro_list as $dataVal) { ?>
                                        <option value="<?php echo $dataVal->project_id; ?>">
                                            <?php echo $dataVal->project_title; ?></option>
                                <?php }
                                } ?>
                            </select>

                            <select name="is_critical" id="is_critical">
                                <option value="">Critical Project</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>

                        </div>

                    </div>
                    <div class="isLoader" id="home_loader_img" style="display:none;">
                        <img height="" src="<?php echo base_url(); ?>assets/loaders/loader-64x/loader.gif">
                    </div>
                    <div class="row graphSection all_sections">
                        <div class="col-md-12">

                            <div class="projectDetails">
                                <h4>Project Details</h4>
                                <ul>
                                    <li>
                                        <a href="javascript:void(0)"><span id="total_project"><?php echo @$homeData['total_project']; ?></span> Total Projects Sanctioned</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)"><span id="started_project"><?php echo @$homeData['started_project']; ?></span> Total Projects Started</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)"><span id="notstarted_project"><?php echo @$homeData['notstarted_project']; ?></span> Total Projects Not Started</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)"><span id="completed_project"><?php echo @$homeData['completed_project']; ?></span> Total Projects Completed</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-12 mapSection" id="maps">
                        </div>

                        <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3>Project Status</h3>
                                <div class="border borderRight borderBottom">
                                    <figure class="highcharts-figure" style="margin-top:0px;margin-left:5px;">
                                        <div id="container" style="height: 282px;"></div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3>Activity Progress Status</h3>
                                <div class="border">
                                    <figure class="highcharts-figure" style="margin-top:0px;margin-left:5px;">
                                        <div id="ProjectsBreakup" style="height: 282px;"></div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3 class="mb-3">Project Financial Progress Summary</h3>
                                <div class="border">
                                    <figure class="highcharts-figure" style="margin-top:0px;margin-left:5px;">
                                        <div id="agencyWise" style="height: 282px;"></div>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3 class="mb-3">Third Party Inspection Status</h3>
                                <div class="border">
                                    <figure class="highcharts-figure" style="margin-top:0px;margin-left:5px;">
                                        <div id="constructionProjectSummary" style="height: 282px;"></div>
                                    </figure>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3 class="mb-3">Invoice Summary</h3>
                                <div class="border">
                                    <figure class="highcharts-figure" style="margin-top:0px;margin-left:5px;">
                                        <div id="invoice_summery" style="height: 282px;"></div>
                                    </figure>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 graph">
                            <div class="bgColor">
                                <h3 class="mb-3">Ticket Status</h3>
                                <div class="tab-teaser">
                                    <div class="tab-menu">
                                        <ul>
                                            <li>
                                                <a href="#" class="active" data-rel="tab-1" style="border-radius: 8px 0px 0px 0px;">Agency Wise</a>
                                            </li>
                                            <li>
                                                <a href="#" data-rel="tab-2" class="" style="border-radius: 0px 9px 0px 0px;">Project Wise</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="tab-main-box">
                                        <div class="tab-box" id="tab-1" style="display:block;">
                                            <div id="agencyWise1" style="height:280px"></div>
                                        </div>
                                        <div class="tab-box" id="tab-2">
                                            <div id="ProjectWise1" style="height:280px"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="dataProjectStatus">
                            <h4 class="titlele">Overall Progress</h4>
                            <table id="dataProjectStatusTable" class="display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Department Name</th>
                                        <th>Total Projects Sanctioned</th>
                                        <th>Projects Started</th>
                                        <th>Projects Not Started</th>
                                        <th>Projects Completed</th>
                                    </tr>
                                </thead>
                                <tbody id="html_overAllProgressTable">
                                    <?php echo $homeData['overAllProgressTable']; ?>
                                    <?php /*
								if(!empty($homeData['overAllProgressTable'])){ $i=0;
									foreach($homeData['overAllProgressTable'] as $tableVal){ $i++; ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
										<td><?php echo $tableVal['dpt_name']; ?></td>
                                        <td><?php echo $tableVal['total_project']; ?></td>
                                        <td><?php echo $tableVal['started_project']; ?></td>
                                        <td><?php echo $tableVal['notstarted_project']; ?></td>
                                        <td><?php echo $tableVal['completed_project']; ?></td>
                                    </tr>
							<?php }} */ ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!--tansInventary-->
            <div class="inventaryManagement container-fluid">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Dashboard</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Monitoring</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Reports</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="row filter">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select From Department</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select From Office</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select To Department</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select To Office</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Main Item</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Sub Item </option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>Select Type </option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary searchBtn">Search</button>
                            </div>
                        </div>
                        <div class="sectionBox">
                            <div class="row">
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Total Departments</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Total Offices</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Total Main Items</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Total Sub Items</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Used</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Received</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>3</p>
                                        <h2>Transferred</h2>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="bg">
                                        <p>233</p>
                                        <h2>Available</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sectionItem">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="" alt="" />
                                            </div>
                                            <div>
                                                <h5>Received Items</h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="" alt="" />
                                            </div>
                                            <div>
                                                <h5>Received Items</h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="" alt="" />
                                            </div>
                                            <div>
                                                <h5>Received Items</h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="bg">
                                        <div class="header">
                                            <div class="img">
                                                <img src="" alt="" />
                                            </div>
                                            <div>
                                                <h5>Received Items</h5>
                                                <p>Top 5 Departments </p>
                                            </div>
                                        </div>
                                        <div class="body">
                                            <ul>
                                                <li>
                                                    <div class="num">
                                                        1st
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        2nd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        3rd
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        4th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="num">
                                                        5th
                                                    </div>
                                                    <div class="text">
                                                        <div>
                                                            <h4>ENG1</h4>
                                                            <p>Office Location </p>
                                                        </div>
                                                        <div class="numb">
                                                            85
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">...</div>
                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">...</div>
                </div>
            </div>
            <!-- <div class="inventaryManagement container-fluid">

            </div> -->
            <!--emd-->
        </div>
    </div>
    <!-- JAVASCRIPT -->
    </script>
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
     <script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
    <!-- <script src="<?= base_url('assets/public/js/jquery.min.js') ?>"></script> -->
    <script>
        (g => {
            var h, a, k, p = "The Google Maps JavaScript API",
                c = "google",
                l = "importLibrary",
                q = "__ib__",
                m = document,
                b = window;
            b = b[c] || (b[c] = {});
            var d = b.maps || (b.maps = {}),
                r = new Set,
                e = new URLSearchParams,
                u = () => h || (h = new Promise(async (f, n) => {
                    await (a = m.createElement("script"));
                    e.set("libraries", [...r] + "");
                    for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                    e.set("callback", c + ".maps." + q);
                    a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                    d[q] = f;
                    a.onerror = () => h = n(Error(p + " could not load."));
                    a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                    m.head.append(a)
                }));
            d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() => d[l](f, ...n))
        })({
            key: "AIzaSyBCN_QmB39uP8c58Eo8A3rtGOEZhQK3lNQ",
            v: "weekly",

        });
    </script>

    <script>
        let map;
        let projectLatLong = <?php echo  json_encode($user_pro_list, true); ?>;
        async function initMap() {

            // Request needed libraries.
            const {
                Map,
                InfoWindow
            } = await google.maps.importLibrary("maps");
            const {
                AdvancedMarkerElement,
                PinElement
            } = await google.maps.importLibrary(
                "marker",
            );

            map = new google.maps.Map(document.getElementById("maps"), {
                center: new google.maps.LatLng(23.179300, 75.784912),
                zoom: 13,
                mapId: "DEMO_MAP_ID",
            });

            const features = (projectLatLong);
            const infoWindow = new InfoWindow();
            for (let i = 0; i < features.length; i++) {
                console.log(features[i].project_lat);
                const marker = new google.maps.marker.AdvancedMarkerElement({
                    map,
                    position: new google.maps.LatLng(features[i].project_lat, features[i].project_long),
                    content: buildContent(features[i]),
                    title: features[i].project_title,
                });

                marker.addListener("click", () => {
                    const baseUrl = '<?= base_url('dashboard/dashboardreporting'); ?>';
                    window.location.href = baseUrl + "?dpt_id=" + features[i].project_department_id + '&pro_id=' + features[i].project_id;

                });


            }

            function buildContent(feature) {
                const baseUrl = '<?= base_url('dashboard/dashboardreporting?dpt_id=0&pro_id='); ?>';
                const content = document.createElement("div");
                content.classList.add("map-container");
                content.innerHTML = `
                <div class="icon project-detail" data-url="${baseUrl+feature.project_id}">
                    <span class="fa-sr-only"></span>
                </div>`;
                return content;
            }


        }

        initMap();
    </script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
    <!-- <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://unpkg.com/@google/markerclustererplus@4.0.1/dist/markerclustererplus.min.js"></script> --> 
    <script src="<?= base_url('assets/public/js/dataTables.min.js') ?>"></script>

    <!-- <section class="social_meadia" style="">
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
    </section> -->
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
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/caleandar.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/public/js/demo.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>

    <script>
        $(document).ready(function() {


            $('.item.activecalendardate1').trigger('click');
            /*popup*/
            $('section.footer_button .button_type').click(function() {
                $('.Recent_popup').show();
            });
            $('.close_icon').click(function() {
                $('.Recent_popup').hide();
            });
        });
    </script>
    <script>
        function loader(input = 1) {
            if (!input) {
                $(".all_sections").fadeOut("fast");
                $('#home_loader_img').css('display', 'flex');
                //alert();
            } else {
                $('#home_loader_img').css('display', 'none');
                $(".all_sections").fadeIn("fast");

            }
        }

        function getPointCategoryName(point, dimension) {
            var series = point.series,
                isY = dimension === 'y',
                axis = series[isY ? 'yAxis' : 'xAxis'];
            return axis.categories[point[isY ? 'y' : 'x']];
        }


        function project_graph(garph_data) {

            Highcharts.chart('container', {
                chart: {
                    type: 'heatmap',
                    marginTop: 20,
                    marginBottom: 60,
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
                                    var dpt_id = $('#dpt_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    //window.location ="<?= base_url('Homelisting/') ?>pro_status_list/delayedontime/" + activityType + "/" + percentage + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>pro_status_list/delayedontime/" + activityType + "/" + percentage + "/" + dpt_id + "/" + project_id, '_blank');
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
                        return getPointCategoryName(this.point, 'x') + ' projects with progress between <b>' +
                            getPointCategoryName(this.point, 'y') + '</b> = <b>' + this.point.value + '</b> ';
                        return '<b>' + getPointCategoryName(this.point, 'x') + '</b>  <br><b>' + this.point.value + '</b> Projects <br> Projects <br><b>' + getPointCategoryName(this.point, 'y') + '</b>';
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
                    //data:JSON.parse(chartData)
                    data: garph_data,
                    // data: [
                    // [1, 0, 408],
                    // [1, 1, 14],
                    // [1, 2, 6],
                    // [1, 3, 3],
                    // [2, 0, 13],
                    // [2, 1, 7],
                    // [2, 2, 4],
                    // [2, 3, 7]
                    // ],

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

        function activity_graph(activity_graph_data) {
            var total_activity = (activity_graph_data.ontime_activity + activity_graph_data.delay_activity + activity_graph_data.ahead_activity + activity_graph_data.completed_activity + activity_graph_data.notstart_activity);
            Highcharts.chart('ProjectsBreakup', {
                chart: {
                    plotBackgroundColor: null,
                    plotBorderWidth: null,
                    plotShadow: false,
                    type: 'pie'
                },
                title: {
                    text: 'Browser market shares in March, 2022',
                    align: 'left'
                },
                tooltip: {
                    pointFormat: '{series.name}: {point.percentage:.1f}% <br>Total Activity: ' + total_activity + '<br> Total {point.name} Activity: {point.y}'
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
                        dataLabels: {
                            enabled: false,
                            format: '<span style="font-size: 1.2em"><b>{point.name}</b></span><br>' + '<span style="opacity: 0.6">{point.percentage:.1f} % </span>',
                        },
                        showInLegend: true
                    },
                    series: {
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function(ob) {
                                    var dpt_id = $('#dpt_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    var activity_status = ob.point.options.url;
                                    //window.location ="<?= base_url('Homelisting/') ?>activity_status_list/" + activity_status + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>activity_status_list/" + activity_status + "/" + dpt_id + "/" + project_id, '_blank');
                                    //console.log(ob.point.options.url);
                                    //console.log(this.series.data);
                                }
                            }
                        }
                    }

                },
                series: [{
                    name: 'Activity Progress',
                    colors: ['#fdddac', '#ffca6a', '#efb402', '#c89601'],
                    // colorByPoint: true,
                    data: [{
                        name: 'On Time',
                        y: activity_graph_data.ontime_activity,
                        url: 'ontime',
                        sliced: true,
                        selected: true
                    }, {
                        name: 'Delayed',
                        y: activity_graph_data.delay_activity,
                        url: 'delayed',
                    }, {
                        name: 'Ahead of Schedule',
                        y: activity_graph_data.ahead_activity,
                        url: 'ahead',
                    }, {
                        y: activity_graph_data.completed_activity,
                        name: 'Completed',
                        url: 'completed',
                    }, {
                        y: activity_graph_data.notstart_activity,
                        name: 'Not Started',
                        url: 'notstart',
                    }]
                }]
            });
        }

        function financial_graph(financial_graph_data) {

            const data = [financial_graph_data.total_fund_santioned, financial_graph_data.total_fund_released, financial_graph_data.total_fund_spent]

            const parseData = (data) => {
                const parsedData = []
                data.forEach(value => {
                    parsedData.push([-(value / 2), value / 2])
                })
                return parsedData
            }

            Highcharts.chart('agencyWise', {
                chart: {
                    type: 'columnrange',
                    inverted: true,
                    height: 300
                },
                title: {
                    text: null
                },


                yAxis: {
                    gridLineWidth: 0,
                    labels: {
                        enabled: false
                    },
                    title: null,
                },
                xAxis: {
                    categories: ['Fund Sanctioned', 'Fund Transferred', 'Fund Utilized'],
                    // options:{
                    // low:['6','4','2'],
                    // }

                },



                plotOptions: {
                    columnrange: {
                        dataLabels: {
                            enabled: true,
                            align: 'center',
                            inside: true,
                            formatter: function() {
                                return this.y * 2
                            }
                        }
                    },
                    series: {
                        point: {
                            events: {
                                click: function(obj) {
                                    //console.log(obj.point.name);
                                    var dpt_id = $('#dpt_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    var fund_type = obj.point.category;
                                    if (fund_type == 'Fund Sanctioned') {
                                        fund_type = 'Sanctioned';
                                    }
                                    if (fund_type == 'Fund Transferred') {
                                        fund_type = 'Transferred';
                                    }
                                    if (fund_type == 'Fund Utilized') {
                                        fund_type = 'Utilized';
                                    }
                                    //window.location ="<?= base_url('Homelisting/') ?>pro_fund_list/" + fund_type + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>pro_fund_list/" + fund_type + "/" + dpt_id + "/" + project_id, '_blank');
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    formatter: function() {
                        var show_per = '';
                        var fund_cat = this.point.category;
                        if (fund_cat == 'Fund Sanctioned') {}
                        if (fund_cat == 'Fund Transferred') {
                            if (financial_graph_data.total_fund_santioned > 0 && financial_graph_data.total_fund_released > 0) {
                                show_per = '% of fund sanctioned: ' + ((financial_graph_data.total_fund_released * 100) / financial_graph_data.total_fund_santioned).toFixed(2);
                            }
                        }
                        if (fund_cat == 'Fund Utilized') {
                            if (financial_graph_data.total_fund_spent > 0 && financial_graph_data.total_fund_released > 0) {
                                show_per = ' % of Fund transferred: ' + ((financial_graph_data.total_fund_spent * 100) / financial_graph_data.total_fund_released).toFixed(2);
                            }
                        }
                        return fund_cat + " in Lakhs : " + -this.y * 2 + " <br> " + show_per
                    }
                },

                legend: {
                    enabled: false
                },

                series: [{
                    pointWidth: 70,
                    name: 'Temperatures',
                    data: parseData(data),
                    color: '#fcd128'

                }]
            });

            /*
            Highcharts.chart('agencyWise', {
            	chart: {
            		type: 'column'
            	},
            	title: {
            		text: 'World\'s largest cities per 2021'
            	},
            	subtitle: {
            		//text: 'Source: <a href="https://worldpopulationreview.com/world-cities" target="_blank">World Population Review</a>'
            	},
            	xAxis: {
            		type: 'category',
            		labels: {
            			autoRotation: [-45, -90],
            			style: {
            				fontSize: '13px',
            				fontFamily: 'Verdana, sans-serif'
            			}
            		}
            	},
            	yAxis: {
            		min: 0,
            		title: {
            			text: 'Total Fund In Lakhs'
            		}
            	},
            	legend: {
            		enabled: false
            	},
            	tooltip: {
            		pointFormat: 'Total Fund: <b>{point.y} Lakhs</b>'
            	},
            	plotOptions: {
            		series: {
            			point: {
            				events: {
            					click: function(obj) {
            					//console.log(obj.point.name);
            					var dpt_id = $('#dpt_id').val();
            					var project_id = $('#project_id').val();
            					if(dpt_id == ''){ dpt_id=0; }
            					if(project_id == ''){ project_id=0; }
            					var fund_type = obj.point.name;
            					if(fund_type == 'Fund Sanctioned'){ fund_type = 'Sanctioned'; }
            					if(fund_type == 'Fund Transferred'){ fund_type = 'Transferred'; }
            					if(fund_type == 'Fund Utilized'){ fund_type = 'Utilized'; }
            					window.location ="<?= base_url('Homelisting/') ?>pro_fund_list/" + fund_type + "/" + dpt_id + "/" + project_id;
            					}
            				}
            			}
            		},
            	},
            	series: [{
            		name: '',
            		colors: [
            			'#c89601', '#efb402', '#fdddac'
            		],
            		colorByPoint: true,
            		groupPadding: 0,
            		data: [
            			['Fund Sanctioned', financial_graph_data.total_fund_santioned],
            			['Fund Transferred', financial_graph_data.total_fund_released],
            			['Fund Utilized', financial_graph_data.total_fund_spent],
            		],
            		dataLabels: {
            			enabled: true,
            			rotation: -90,
            			color: '#FFFFFF',
            			align: 'right',
            			format: '{point.y:.1f}', // one decimal
            			y: 10, // 10 pixels down from the top
            			style: {
            				fontSize: '13px',
            				fontFamily: 'Verdana, sans-serif'
            			}
            		}
            	}]
            });*/

        }

        function tpi_graph(tpi_graph_data) {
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
                    min: 0,
                    skew3d: true,
                    categories: ['Observations Identified (Compliant)', 'Observations Identified (Delayed)', 'Observations Identified (On Time)', 'Observations Identified (Action Taken)', 'Total Observations', 'Total Deviation Identified', 'Total Sites Inspected']
                },
                yAxis: {
                    skew3d: true,
                    title: {
                        text: ''
                    }
                },
                legend: {
                    reversed: false
                },
                plotOptions: {
                    series: {
                        stacking: 'normal',
                        colorByPoint: true,
                        min: 0,
                        dataLabels: {
                            enabled: true,
                        },
                        cursor: 'pointer',
                        point: {
                            events: {
                                click: function(obj) {
                                    //console.log(obj.point.name);
                                    var dpt_id = $('#dpt_id').val();
                                    var project_id = $('#project_id').val();
                                    if (dpt_id == '') {
                                        dpt_id = 0;
                                    }
                                    if (project_id == '') {
                                        project_id = 0;
                                    }
                                    var tpi_type = obj.point.category;
                                    if (tpi_type == 'Observations Identified (Compliant)') {
                                        tpi_type = 'complaint';
                                    }
                                    if (tpi_type == 'Observations Identified (Delayed)') {
                                        tpi_type = 'delayed';
                                    }
                                    if (tpi_type == 'Observations Identified (On Time)') {
                                        tpi_type = 'on_time';
                                    }
                                    if (tpi_type == 'Observations Identified (Action Taken)') {
                                        tpi_type = 'action_taken';
                                    }
                                    if (tpi_type == 'Total Observations') {
                                        tpi_type = 'total_observation';
                                    }
                                    if (tpi_type == 'Total Deviation Identified') {
                                        tpi_type = 'total_dev_ident';
                                    }
                                    if (tpi_type == 'Total Sites Inspected') {
                                        tpi_type = 'total_tpi';
                                    }
                                    //window.location ="<?= base_url('Homelisting/') ?>tpi_list/" + tpi_type + "/" + dpt_id + "/" + project_id;
                                    window.open("<?= base_url('Homelisting/') ?>tpi_list/" + tpi_type + "/" + dpt_id + "/" + project_id, '_blank');
                                }
                            }
                        },
                    }
                },
                series: [{
                    showInLegend: false,
                    name: '',
                    data: [tpi_graph_data.total_action_complaint, tpi_graph_data.total_action_delay, tpi_graph_data.total_action_open, tpi_graph_data.total_action_completed, tpi_graph_data.total_observation, tpi_graph_data.total_deviations_identified, tpi_graph_data.total_tpi],
                    colors: ['rgb(252,209,40)']
                }],
            });
        }

        $(document).ready(function() {

            var pro_graph = <?= json_encode($homeData['project_status_graph']) ?>;
            project_graph(pro_graph);

            var activity_graph_data = <?= json_encode($homeData['activity_graph']) ?>;
            activity_graph(activity_graph_data);

            var financial_graph_data = <?= json_encode($homeData['financial_graph']) ?>;
            financial_graph(financial_graph_data);

            var tpi_graph_data = <?= json_encode($homeData['tpi_graph']) ?>;
            tpi_graph(tpi_graph_data);

            var suvidha_centre_progress_summary_graph = <?= json_encode($homeData['suvidha_centre_progress_summary_graph']); ?>;
            //invoiceSummery(suvidha_centre_progress_summary_graph);

        });

        function filter_prolist() {
            var dpt_id = $('#dpt_id').val();
            if (dpt_id != '') {
                //$(".pay_frequency_tbl").show();
            }
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Reports/filter_prolist'); ?>",
                data: {
                    dpt_id: dpt_id
                },
                success: function(response) {
                    $('#project_id').html(response);
                    load_home_data();
                }
            })
        }

        $(document).on("change", '#project_id', function(e) {
            load_home_data();
        });

        $(document).on("change", '#is_critical', function(e) {
            // alert("call");
            load_home_data();
        });

        function load_home_data() {
            $("#err_msg").html('');
            var dpt_id = $('#dpt_id').val();
            var project_id = $('#project_id').val();
            var is_critical = $('#is_critical').val();
            var request_from = 'ajax';
            //alert(dpt_id);
            // if (dpt_id == '' && project_id == '') {
            // $("#err_msg").html('Seletct any department or project');
            // } else {
            //$('#filterLoader').show();

            loader(0);
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Dashboard/home_ajax_data'); ?>",
                data: {
                    dpt_id: dpt_id,
                    project_id: project_id,
                    request_from: request_from,
                    is_critical: is_critical
                },
                success: function(response) {
                    response = JSON.parse(response);
                    console.log(response);
                    $("#total_project").text(response.total_project);
                    $("#started_project").text(response.started_project);
                    $("#notstarted_project").text(response.notstarted_project);
                    $("#completed_project").text(response.completed_project);

                    project_graph(response.project_status_graph);
                    activity_graph(response.activity_graph);
                    financial_graph(response.financial_graph);
                    tpi_graph(response.tpi_graph);
                    //invoiceSummery(response.suvidha_centre_progress_summary_graph);

                    //agencyWise1(JSON.parse(response.tts_tasks_users),JSON.parse(response.user_series));
                    //projectWise1(JSON.parse(response.tts_tasks_projects),JSON.parse(response.project_series));
                    $("#html_overAllProgressTable").html(response.overAllProgressTable);
                    loader(1);
                    // $('#table1').html(response.html);
                    // $('#filterLoader').hide();
                }
            })
            // }
        }



        $(document).on("click", '#total_project', function(e) {
            var dpt_id = $('#dpt_id').val();
            var project_id = $('#project_id').val();
            var url = "<?php echo base_url('Homelisting/project?pro_type=sanctioned&dpt_id='); ?>" + dpt_id + "&project_id=" + project_id;
            window.open(url, '_blank');
        });
        $(document).on("click", '#started_project', function(e) {
            var dpt_id = $('#dpt_id').val();
            var project_id = $('#project_id').val();
            var url = "<?php echo base_url('Homelisting/project?pro_type=started&dpt_id='); ?>" + dpt_id + "&project_id=" + project_id;
            window.open(url, '_blank');
        });
        $(document).on("click", '#notstarted_project', function(e) {
            var dpt_id = $('#dpt_id').val();
            var project_id = $('#project_id').val();
            var url = "<?php echo base_url('Homelisting/project?pro_type=not_start&dpt_id='); ?>" + dpt_id + "&project_id=" + project_id;
            window.open(url, '_blank');
        });
        $(document).on("click", '#completed_project', function(e) {
            var dpt_id = $('#dpt_id').val();
            var project_id = $('#project_id').val();
            var url = "<?php echo base_url('Homelisting/project?pro_type=completed&dpt_id='); ?>" + dpt_id + "&project_id=" + project_id;
            window.open(url, '_blank');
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
        myFunctiononload();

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

        let table = new DataTable('#dataProjectStatusTable', {
            // scrollX: true,
            "autoWidth": false,
        });
        // function invoiceSummery(suvidha_centre_progress_summary_graph){
        //     Highcharts.chart('invoice_summery', {
        //         chart: {
        //             type: 'bar',
        //             backgroundColor: null,
        //             height: 280,
        //         },
        //         title: {
        //             text: ''
        //         },
        //         xAxis: {
        //             categories: ['Payment released', 'Invoice in-progress', 'Invoice submitted', 'Expenditure Incurred', 'Amount Allocated']
        //         },
        //         yAxis: {
        //             min: 0,
        //             title: {
        //                 text: 'In ₹'
        //             }
        //         },
        //         legend: {
        //             reversed: true
        //         },
        //         plotOptions: {
        //             series: {
        //                 stacking: 'normal',
        //                 colorByPoint: true,
        //                 dataLabels: {
        //                     enabled: false,
        //                 },
        //                 cursor: 'pointer',
        //                 point: {
        //                     events: {
        //                         click: function () {
        //                             var url = '';
        //                             if(this.category == 'Payment released'){
        //                                 url = '<?= base_url('dashboard/finance_kpi/invoice_approved') ?>';
        //                             }
        //                             if(this.category == 'Invoice in-progress'){
        //                                 url = '<?= base_url('dashboard/finance_kpi/invoice_inprogress') ?>';
        //                             }
        //                             if(this.category == 'Invoice submitted'){
        //                                 url = '<?= base_url('dashboard/finance_kpi/invoice_raised') ?>';
        //                             }
        //                             if(this.category == 'Expenditure Incurred'){
        //                                 url = '<?= base_url('dashboard/project_list_kpi/expenditure_incurred') ?>';
        //                             }
        //                             if(this.category == 'Amount Allocated'){
        //                                 url = '<?= base_url('dashboard/project_list_kpi/amount_allocated') ?>';
        //                             }
        //                             location.href = url;

        //                         }
        //                     }
        //                 }
        //             },
        //         },
        //         series: [ {
        //         showInLegend: false,
        //         name: '',
        //         data: suvidha_centre_progress_summary_graph,
        //         colors: ['#56b6c4', '#9567e0' , '#6f3096' , '#06114f', '#f7a579']
        //         }],

        //     });
        // }

        $('.tab-menu li a').on('click', function() {
            var target = $(this).attr('data-rel');
            $('.tab-menu li a').removeClass('active');
            $(this).addClass('active');
            $("#" + target).fadeIn('slow').siblings(".tab-box").hide();
            return false;
        });
        //agencyWise1(<?= $tts_tasks_users ?>,<?= $user_series ?>);
        // function agencyWise1(tts_tasks_users,user_series){
        //     Highcharts.chart('agencyWise1', {
        //         chart: {
        //             type: 'column',
        //             backgroundColor: null
        //         },
        //         colors: ['#56b6c4', '#9567e0' , '#6f3096' , '#06114f', '#f7a579'],

        //         title: {
        //             text: 'Agency Wise Assigned Ticket Status'
        //         },

        //         xAxis: tts_tasks_users,

        //         yAxis: {
        //             min: 0,
        //             title: {
        //                 text: 'No. of Tickets '
        //             },
        //             stackLabels: {
        //                 enabled: false,
        //                 style: {
        //                     fontWeight: 'bold',
        //                     color: ( // theme
        //                         Highcharts.defaultOptions.title.style &&
        //                         Highcharts.defaultOptions.title.style.color
        //                     ) || 'gray'
        //                 }
        //             }
        //         },
        //         legend: {
        //             align: 'center',
        //             x: 0,
        //             verticalAlign: 'bottom',
        //             y: 0,
        //             floating: false,
        //             backgroundColor:
        //                 Highcharts.defaultOptions.legend.backgroundColor || 'white',

        //             shadow: false
        //         },
        //         tooltip: {
        //             headerFormat: '<b>{point.x}</b><br/>',
        //             pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
        //         },
        //         plotOptions: {
        //             column: {
        //                 stacking: 'normal',
        //                 dataLabels: {
        //                     enabled: false
        //                 },
        //                 cursor: 'pointer',
        //                 point: {
        //                     events: {

        //                         click: function(e) {

        //                         var categories = e.point.series.xAxis.userOptions.categories;
        //                         a = categories.indexOf(e.point.category);
        //                         location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&agency_id='+e.point.series.xAxis.userOptions.users_id[a];

        //                         }
        //                     }
        //                 }
        //             }
        //         },
        //         series: user_series

        //     });
        // }

        //projectWise1(<?= $tts_tasks_projects ?>,<?= $project_series ?>);

        // function projectWise1(tts_tasks_projects,project_series){
        //     Highcharts.chart('ProjectWise1', {
        //     chart: {
        //         type: 'column'
        //     },
        //     colors: ['#56b6c4', '#9567e0' , '#6f3096' , '#06114f', '#f7a579'],

        //     title: {
        //         text: 'Project Wise Ticket Status'
        //     },
        //     xAxis:  tts_tasks_projects,
        //     yAxis: {
        //         min: 0,
        //         title: {
        //             text: 'No. of Tickets '
        //         },
        //         stackLabels: {
        //             enabled: false,
        //             style: {
        //                 fontWeight: 'bold',
        //                 color: ( // theme
        //                     Highcharts.defaultOptions.title.style &&
        //                     Highcharts.defaultOptions.title.style.color
        //                 ) || 'gray'
        //             }
        //         }
        //     },
        //     legend: {
        //         align: 'center',
        //         x: 0,
        //         verticalAlign: 'bottom',
        //         y: 0,
        //         floating: false,
        //         backgroundColor:
        //             Highcharts.defaultOptions.legend.backgroundColor || 'white',

        //         shadow: false
        //     },
        //     tooltip: {
        //         headerFormat: '<b>{point.x}</b><br/>',
        //         pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
        //     },
        //     plotOptions: {
        //         column: {
        //             stacking: 'normal',
        //             dataLabels: {
        //                 enabled: false
        //             },
        //                         point: {
        //                 events: {

        //                     click: function(e) {

        //                     var categories = e.point.series.xAxis.userOptions.categories;
        //                     a = categories.indexOf(e.point.category);
        //                     location.href = this.series.userOptions.url+'tts_task_status_id='+this.series.userOptions.datatype+'&project_id='+e.point.series.xAxis.userOptions.project_id[a];

        //                     }
        //                 }
        //             }

        //         }
        //     },
        //     series: project_series

        // });
        // }
    </script>


    </body>

</html>