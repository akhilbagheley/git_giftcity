<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>TPI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php //include 'includes/dashhead.php'; 
    ?>
    <?php $this->load->view('common/dashhead'); ?>
    <!-- Summernote css -->
    <!-- <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" /> -->
    <link href="<?= base_url('assets/public/css/summernote-bs4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/public/css/fund_module.css'); ?>" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link href="<?= base_url('assets/public/css/style-new.css'); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />


    <style type="text/css">
        hr.Projecthr {
            width: 100%;
            margin-left: 0px;
            margin-top: 0px;
            position: absolute;
            top: 10px;
            left: 0px;
            border: 1px solid #ff9f00;
        }


        .selectInputDept input {
            box-shadow: none !important;
            border: 1px solid var(--primary-color) !important;
            font-size: 11px !important;
            border-radius: 5px !important;

        }

        .selectInputDept {

            margin: 13px 0px;
        }

        .selectInputDept.row {
            margin: 9px 0px;
            align-items: center;
        }

        .selectInputDept label {
            font-size: 12px;
            margin-bottom: 0px;
        }

        .uploadDocDropify .dropify-wrapper {
            padding: 0px !important;
            height: 41px !important;
            border: none;
        }

        .uploadDocDropify {
            position: relative;
        }

        .dropify-message {
            margin: 0px !important;
            left: 0px !important;
            top: 18px !important;
            width: 168px;
        }

        .dropify-wrapper .dropify-message {
            transform: translateY(-50%);
        }

        .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
            display: flex;
            color: black;
            align-items: center;
        }

        .uploadDocDropify .dropify-font-upload:before,
        .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
            font-size: 25px;
            color: var(--secondary-color);
            margin-right: 11px;
            content: "\f0ee";
            font-family: fontawesome;
        }

        .uploadDocDropify .dropify-wrapper .dropify-message p {
            margin-top: 0px;
            font-size: 11px;
            line-height: 17px;
            color: #1a1a1a !important;
            float: left;
            position: relative;
            display: block !important;
            font-weight: 500;
            font-family: Poppins;
        }

        .uploadDocDropify .dropify-wrapper .dropify-clear {
            left: unset;
            position: absolute;
            opacity: 1;
            border: none;
            font-size: 0px;
            padding: 0px;
            width: 12%;
            right: 27px;
            top: 19px;
        }

        .uploadDocDropify .dropify-wrapper .dropify-preview {
            background: #f1f1f1;
            border: 1px solid #d2d2d2;
            width: 100%;
        }

        .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos {
            opacity: 1;
            background: none;
            left: 27px;
            width: 100%;
        }

        .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p {
            font-size: 10px;
            color: black;
            white-space: unset;
            line-height: 13px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            margin-top: -6px;
            margin-left: -10px;
        }

        .uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p.dropify-infos-message {
            margin-top: 0px;
            display: none;
        }

        .dropify-wrapper .dropify-message p {}

        .uploadDocDropify .dropify-wrapper .dropify-message .dropify-error {
            display: none !important;
        }

        label {
            font-size: 12px;
        }

        .selectInputDept textarea {
            box-shadow: none !important;
            border: 1px solid var(--primary-color) !important;
        }

        .remarks-history {
            padding-bottom: 0px;
            max-height: 195px;
            overflow: auto;
            padding-top: 0px;
        }

        #remark-list {
            padding-left: 0px;
            margin-bottom: 0px;
        }

        .remarks-history {
            padding-left: 0px;
        }

        .card-body.bg-gray.obsvText {
            border-radius: 0px 0px 9px 9px;
            padding-top: 8px;
            padding-bottom: 13px;
        }

        a.btn-raised {
            background: var(--secondary-color);
            padding: 4px 15px;
            margin-bottom: 15px;
            border-radius: 9px;
        }

        .commentsSelect {
            height: 70px;
        }

        .Social {
            margin-top: 7px;
        }

        .invoiceUp {
            display: flex;
            align-items: center;
        }


        ul.new_listing {
            padding-left: 0px;
            margin-bottom: 0px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            overflow-y: auto;
            height: 35px;
            overflow-x: hidden;
            grid-gap: 7px;
            grid-row-gap: 11px;
            padding-right: 12px;
            margin-right: 12px;
        }

        ul.new_listing a {
            font-size: 18px;
            padding: 0px 4px;
            margin: 0px 3px;
            border-radius: 5px;
            color: var(--primary-color) !important;
        }

        a.crossIocn {
            position: absolute;
            left: 0px;
            top: 0px;
        }

        li.box_styles span {
            position: relative;
        }

        .crossIocn i {
            top: -17px !important;
            font-size: 8px !important;
            background: #ff000b !important;
            border-radius: 50% !important;
            padding: 1px 2px !important;
            color: #fff !important;
            height: 11px !important;
            left: 10px;
        }

        li.box_styles.relative {
            border: 1px solid silver;
        }

        .buttonSlink button {
            margin-right: 17px;
            margin-left: 8px;
            width: 100px;
        }

        .buttonSlink {
            text-align: center;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .selectInputDept .form-control {
            font-size: 11px !important;
        }

        textarea.form-control.tpiTextarea {
            height: 42px;
        }

        textarea.form-control.commentsSelect {
            height: 70px;
        }

        .slidebox.active {
            right: 0;
            box-shadow: -2px 0px 5px #0000006b;
            overflow-x: hidden;
            width: 439px;
        }

        .slidebox.active .single_project_report h4.card-title {
            background: var(--primary-color);
            padding: 12px 0;
            color: #fff;
            margin-bottom: 15px;

        }

        .overlay {
            position: absolute;
            right: 0;
            left: 0;
            top: 0;
            bottom: 0;
            background: #0000004f;
            z-index: 19;
            display: none;
            transition: .5s ease-in-out;
        }

        .overlay.active {
            display: block;
        }

        .user_img {
            float: left;
            width: 40px;
            position: relative;
            top: 3px;
        }

        .user_img img {
            width: 30px;
            border: 1px solid #ccc;
            border-radius: 20px;
        }

        .single_project_report #remark-list {
            padding-left: 18px;
            padding-right: 18px;
        }

        .single_project_report i.fa.fa-times {
            background: red;
            position: absolute;
            top: 0px;
            left: 1px;
            font-size: 13px;
            width: 25px;
            height: 25px;
            line-height: 21px;
        }

        .obvhistoru {
            width: 100%;
        }

        .selectInputDept .disabled {
            background: #d9d9d9 !important;
            border: 1px solid #a8a8a8 !important;
        }

        .redcls {
            color: red;
            font-size: 12px;
            display: block;
            width: 100%;
            position: relative;
            bottom: -7px;
        }

        .datepicker {
            width: 120px;
        }

        .p_event {
            pointer-events: none;
        }

        .selectAgencyName {

            margin-left: -7px;
        }

        .inspect_align {
            width: 100%;
            display: flex;
        }

        /*.inspection_status {
    width: 72%;
}

.imspection_Date {
    width: 50%;
    margin-right: 15px;
}*/
        .textprimise {
            margin-left: -10px;
            flex: 0 0 80%;
            max-width: 80%;
            padding: 0px;
        }

        .inspectCls {
            padding: 0px;
            margin-left: -10px;
        }

        .remarks-history ul#remark-list li:last-child {
            position: absolute;
            bottom: -12px;
            left: 50%;
            background: var(--secondary-color);
            padding-top: 6px;
            padding-bottom: 6px;
            color: white !important;
            border-radius: 10px;
            cursor: pointer;
            width: 115px;
            transform: translate(-50%);
        }

        .remarks-history ul li:last-child {
            margin-bottom: 0;
            text-align: center;
        }

        .uploadDocScroll1 {
            display: grid;
            margin-top: -12px;
            position: absolute;
            bottom: -4px;
            right: 0px;
            grid-template-columns: repeat(4, 1fr);
            overflow-y: auto;
            height: 26px;
        }

        p.listeon {
            margin-bottom: 0px;
            position: relative;
            margin-right: 4px;
            margin-left: 7px;
        }

        .listeon .framheico i {
            font-size: 15px;

            color: black;
        }

        .comment-details {
            position: relative;
        }

        .crossIocn12 i.fa.fa-times {
            position: absolute;
            top: -3px;
            left: 6px;
            right: unset;
            font-size: 7px;
            height: 9px;
        }

        p.nodatefound {
            text-align: center;
            font-size: 19px;
            font-weight: 300;
            margin-top: 28px;
        }

        a.crossIocn11 {
            position: absolute;
            top: -14px;
            left: 16px;
            height: 21px;
        }

        .crossIocn11 i.fa.fa-times {
            position: unset;
            height: unset;
            font-size: unset;
            font-size: 9px;
        }

        .uploadDocScroll ul.new_listing {
            height: 35px;
            padding-top: 4px;
            padding-bottom: 3px;
        }

        .Observation_tpi {
            margin: 0px 13px;
            border: 2px solid var(--secondary-color);
            border-radius: 5px;
            position: relative;
            padding: 0px 15px;
        }

        h4.headingTpi_obse {
            background: #ffffff;
            position: absolute;
            top: -11px;
            left: 50%;
            transform: translate(-50%);
            padding: 0px 5px;
        }




        .selectagencyNew {
            width: 50%;
        }

        .columnblock {
            border: 1px solid #b39292;
            border-radius: 8px;
            margin-top: 29px;
        }

        .left-block {

            width: 50%;

        }


        .endPara {
            max-height: 31px;
            overflow-y: auto;
        }

        .endPara p {
            font-size: 11px;
            border-bottom: 1px solid #cfcbcb;
            margin-bottom: 0px;
            padding: 5px 0px;
        }

        .leftetxtarea {
            font-size: 11px;
            margin-bottom: 0px;
            background: #dfdfdf !important;
            padding: 6px 12px;
            box-shadow: 1px 1px 1px 1px #6e6e6e;
            margin-right: 0px;
            border-radius: 8px 0px 0px 8px;
            height: 67px !important;
        }

        .right-block {
            padding: 7px 4px;
            width: 50%;
            position: relative;
            border: 1px solid #b6b6b6;
            padding-left: 11px;
            border-left: 0px;
            border-radius: 0px 8px 8px 0px;
        }

        .endPara p:first-child {
            padding-top: 0px;
        }

        a.viewallHistory {
            position: absolute;
            top: 7px;
            right: 12px;
            color: var(--secondary-color);
            border-bottom: 1px solid var(--secondary-color);
            font-size: 10px;
        }

        textarea.leftetxtarea.form-control:focus {
            box-shadow: 1px 1px 1px 1px #6e6e6e;
            margin-right: 0px;
            border-radius: 8px 0px 0px 8px;
            border: none;
        }

        .switch_btn {
            display: flex;
            align-items: center;
        }

        a.addview {
            padding: 0px 4px;
            color: #3d921b;
        }

        a.delview {
            padding: 0px 4px;
            color: #ef0000;
        }

        h4.historytab {
            font-size: 12px;
        }

        .uploadInvoice1 .uploadDocDropify .dropify-wrapper .dropify-message p {
            font-size: 0px;
        }

        .ypisection {
            margin: 0px 13px;
        }

        .createInstance::before {
            padding-right: 3px;
            content: "\f067";
            font-family: fontawesome;
        }

        .popupsame .selectInputDept {
            margin-top: 0px;
        }

        .tpiedit-body {
            padding: 10px 14px;
            padding-bottom: 0px;
        }

        .tpi-edit-footer {
            justify-content: center;
            border: none;
            padding: 0px;
            margin-bottom: 9px;
        }

        .tpi-edit-content {
            border: 2px solid var(--secondary-color);
        }

        .tpihead {
            font-size: 14px;
            font-weight: 700;
        }

        .newsection_tpi .card-header {
            width: 100%;
            background: var(--primary-color);
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .newsection_tpi .card {
            margin-bottom: 7px !important;
        }

        .accordionMainSec {
            margin: 0px 15px;
        }

        .iconall a {
            padding: 0px 8px;
            font-size: 18px;
        }


        .newsection_tpi .card-header h5 button,
        .newsection_tpi .card-header h5 {
            width: 85%;

            text-align: left;
        }

        .newsection_tpi .card-header h5 button {
            width: 100%;
        }

        .commentsec {
            display: flex;
            width: 100%;
        }

        .commenttextare {
            width: 100%;
            box-shadow: 1px 1px 1px 1px #d0d0d0;
        }

        .commentsec label.form-label {
            margin-bottom: 0px;
            padding-right: 9px;
        }

        .doctypeforComment {
            padding: 0px 12px;
        }

        .btnforSave button {
            background: var(--secondary-color);
            box-shadow: none;
            border: 0px;
            padding: 6px 5px;
            width: 60px;
            border-radius: 3px;
            font-size: 12px;
        }

        .doctypeforComment .invoiceUp {
            justify-content: space-evenly;
        }

        .doctypeforComment .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
            display: inline-block;
            text-align: center;
            line-height: 10px;
            margin-top: 2px;
        }

        .doctypeforComment .dropify-message {
            width: 63px;
        }

        .doctypeforComment .uploadDocDropify .dropify-wrapper {
            width: 68px !important;
        }

        .doctypeforComment .uploadDocDropify .dropify-font-upload:before,
        .doctypeforComment .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:after {
            font-size: 25px;
            color: var(--secondary-color);
            margin-right: 11px;
            content: "\f0ee";
            font-family: fontawesome;
        }

        .doctypeforComment .uploadDocDropify .dropify-font-upload:before,
        .doctypeforComment .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
            content: none;
        }

        .commentsec .form-control:focus {
            box-shadow: 1px 1px 1px 1px #d0d0d0;
        }

        .gridTemp {
            display: grid;
            grid-template-columns: 13% 10% 77%;

        }

        .grid-1Temp {}

        .imagefor_profile img {
            width: 50px;
            height: 50px;
            object-fit: scale-down;
            border-radius: 50%;
            z-index: 1;
            position: relative;
        }

        #timeline_for_history {

            height: 173px;
            overflow-y: auto;
            padding: 17px;
            padding-bottom: 0px;
        }

        .grid-3Temp {
            padding-left: 9px;
        }

        .text_timeline h4 {
            font-size: 14px;
            margin-bottom: 1px;
        }

        .text_timeline .user_info {
            margin-bottom: 6px;
        }

        .imagefor_profile {
            text-align: center;
            border: 1px solid grey;
            border-radius: 50%;
            width: 51px;
            height: 51px;
            margin: 0 auto;
        }

        .imagefor_profile::after {
            content: "";
            display: block;
            width: 1px;
            background: var(--primary-color);
            position: absolute;
            top: 0px;
            left: 50%;
            transform: translate(-50%);
            height: 100%;
        }

        .grid-2Temp {
            position: relative;
        }

        .gridTemp .imagefor_profile:last-child ::after {}

        .borderstatus::after {
            content: "";
            display: block;
            height: 5px;
            width: 5px;
            background: var(--primary-color);
            border-radius: 50%;
            position: absolute;
            bottom: 59px;
            left: 223px;
            transform: translate(-50%);
        }

        .borderstatus::after,
        .borderstatus::before {
            content: none !important;
        }

        .borderstatus::before {
            content: "";
            display: block;
            height: 5px;
            width: 5px;
            background: var(--primary-color);
            border-radius: 50%;
            position: absolute;
            top: 7px;
            left: 223px;
            transform: translate(-50%);
        }

        .borderstatus {
            position: relative;
            border-radius: 5px;
        }

        .gridTemp:first-child .imagefor_profile::before {
            content: "";
            display: block;
            width: 1px;
            background: var(--primary-color);
            position: absolute;
            top: -16px;
            left: 50%;
            transform: translate(-50%);
            height: 100%;
        }

        .borderstatus {
            padding: 8px;
            border: 1px solid var(--secondary-color);
            width: 100%;
            margin: 0 auto;

            border-radius: 6px;
        }

        .invoiceUp .uploadDocDropify {
            width: 40px;
        }

        .popupsame1 {
            text-align: center;
        }

        .popupsame1 p {
            font-size: 15px;
            font-weight: 400;
            text-align: center;
            margin-bottom: 0px;
        }

        .popupsame1 {
            padding: 12px 14px;
            padding-top: 0px;
        }

        .functionOnBtn {
            text-align: center;
        }

        .functionOnBtn button {
            border: none;
            background: none;
        }

        .functionOnBtn i {
            font-size: 37px;
            font-weight: 300;
        }

        .doctypeforComment .uploadDocDropify {
            width: 68px;
        }

        .inforcirccle {
            font-size: 52px;
            color: #cecece;
        }

        button.closeYes {
            background: green;
            border-radius: 10px;
            padding: 4px 13px;
        }

        button.closeYes i,
        button.closeNo i {
            font-size: 13px;
            padding-right: 6px;
        }

        button.closeNo {
            background: red;
            border-radius: 10px;
            padding: 4px 13px;
        }

        .functionOnBtn {
            margin-top: 10px;
        }

        .modal-dialog {
            top: 50%;
            transform: translate(0%, -50%) !important;
            margin-top: 0px;
        }

        #reviewTabModal .modal-dialog {
            width: 27%;
        }

        .btn.focus,
        .btn:focus {
            box-shadow: none;
            text-decoration: none;
        }

        .editiconTpi i:hover {
            color: #f3e97a;
            transform: scale(1.1);
        }

        .editiconTpi i,
        .commenticonTpi i,
        .checkiconTpi a i {
            transition: 0.1s;
        }

        .commenticonTpi i:hover {
            color: orange;
            transform: scale(1.1);
        }

        .checkiconTpi i:hover {
            color: #05d505;
            transform: scale(1.1);
        }

        .checkiconTpi i:hover {
            color: #05d505;
            transform: scale(1.1);
        }

        .deliconTpi i:hover {
            color: #f93b3b;
            transform: scale(1.1);
        }

        .eyeiconTpi i:hover {
            color: #41b7e7;
            transform: scale(1.1);
        }

        a.eyeiconTpi {
            display: flex;
            width: 109px;
            justify-content: space-between;
            align-items: center;
        }

        span.markasaddress {
            font-size: 11px;
            color: white;
            padding-right: 6px;
        }

        .savbtnall button {
            background: #f77d2e;
            border: none;
            border-radius: 5px;
            padding: 6px 12px;
        }

        .savbtnall {
            text-align: center;
            margin-bottom: 19px;
            margin-top: 8px;
        }

        /*observation popup css*/
        .tpiObservationText .tpiedit-body {
            padding: 0px 0px 0px;
        }

        .tpiObservationText .tpiedit-body th,
        .tpiObservationText .tpiedit-body td {
            font-size: 12px;
            text-align: center;
            padding: 11px 8px;
        }

        .tpiObservationText {
            border: 2px solid var(--secondary-color);
        }

        .tpiObservationText .tpiedit-body td {
            font-size: 11px;
            padding: 9px 9px !important;
        }

        .tpiObservationText .tpiedit-body th {
            background: #ccccccd6;
        }

        .tpiObservationText .tpiedit-body tr:nth-of-type(even) {
            background: #f6f6f6;
        }

        div#tpiObservation .modal-dialog {
            max-width: 600px;
        }

        .tpiObservationText .popupsame {
            padding: 24px 22px 9px;
        }

        .tpiObservationText .popupsame .title h2 {
            font-size: 12px;
            font-weight: 700;
        }

        .tpiObservationText .popupsame .title p {
            font-size: 12px;
            background: #f6f6f6;
            padding: 10px 11px;
            border: 1px solid var(--primary-color) !important;
            border-radius: 5px;
        }

        .tpiObservationText .popupsame .viewdatadoc {
            font-size: 12px;
            background: #f6f6f6;
            padding: 13px 14px;
            margin: 0px 0px 15px;
            overflow-x: auto;
        }

        .tpiObservationText .popupsame .viewdatadoc i.fa {
            font-size: 16px;
            margin: 0px 4px 9px 0px;
        }

        .newsection_tpi .card-header h5 button:hover span,
        .newsection_tpi .card-header h5 button:hover {
            color: #f27c2e !important;
            text-decoration: none;
        }

        .newsection_tpi .card-header .markasaddress:hover {
            color: #f27c2e !important;
        }

        .text_timeline .viewdatadoc {
            display: flex;
            margin: -8px 0px 19px;
            font-size: 11px;
            font-weight: 600;
        }

        .text_timeline .viewdatadoc .title {
            margin-right: 9px;
        }

        .text_timeline .viewdatadoc i.fa {
            font-size: 14px;
            margin-right: 4px;
        }

        .tpiObservationText .popupsame .viewdatadoc {
            background: transparent;
            padding: 6px 0px 0px;
        }

        .tpiObservationText .popupsame .observationData {
            display: flex;
            justify-content: space-between;
        }

        .tpiObservationText .popupsame .observationData .title {
            width: 50%;
        }

        .tpiObservationText .popupsame .observationData .title p {
            background: transparent;
            border: none !important;
            padding: 4px 0px 0px;
        }

        .tpiObservationText .popupsame .observationData .title.files .viewdatadoc {
            overflow-y: scroll;
            height: 29px;
            margin-right: 75px;
        }

        .statusAgency {
            width: 432px;
            padding: 0px 20px;
            padding-top: 0px;
        }

        .statusAgency div {
            display: flex;
            align-items: baseline;
        }

        .statusAgency div select {
            height: auto;
            width: 145px;
            padding: 0.47rem 0.75rem;
            font-size: 11px;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            border: 1px solid var(--primary-color) !important;
            margin-left: 11px;
            margin-bottom: 8px;
            border-radius: 4px;
        }

        .card-body .commentsec textarea.form-control {
            height: 76px;
        }

        .statusAgency div select:focus {
            outline: none;
        }

        .statusAgency div label {
            width: 74px;
            font-size: 11px;
        }

        .doctypeSave .doctypeforComment {
            padding: 0px;
            margin-top: -5px;
        }

        .doctypeSave .btnforSave button {
            padding: 3px 0px;
            margin-top: 8px;
        }

        .accordionMainSec button.btn.btn-link {
            display: flex;
            padding: 10px 5px;
        }

        .accordionMainSec button.btn.btn-link .descriptionTooltip {
            width: 644px;
            position: relative;
            padding-left: 9px;
        }

        .accordionMainSec button.btn.btn-link .descriptionTooltip .desText p {
            white-space: nowrap;
            width: 100%;
            overflow: hidden;
            padding-left: 4px;
            text-overflow: ellipsis;
            margin-bottom: 0px;
        }

        .accordionMainSec button.btn.btn-link .descriptionTooltip .desText {
            display: flex;
        }

        .accordionMainSec button.btn .desTooltip {
            position: absolute;
            top: 24px;
            width: auto;
            border-radius: 4px;
            z-index: 999;
            font-size: 10px;
            background: #fff;
            color: #272727;
            padding: 15px 16px 0px;
            box-shadow: 0px 0px 14px 1px var(--primary-color);
            display: none;
        }

        .accordionMainSec button.btn .descriptionTooltip .desTooltip:after {
            content: "";
            border-width: 15px;
            border-style: solid;
            border-color: #fff transparent transparent transparent;
            position: absolute;
            top: -22px;
            left: 7px;
            transform: rotate(180deg);
            -moz-transform: rotate(180deg);
            -webkit-transform: rotate(180deg);
            z-index: 999;
        }

        .accordionMainSec button.btn.btn-link .descriptionTooltip:hover .desTooltip {
            display: block;
        }

        .tpi-edit-footer button.btn.btn-primary {
            padding: 6px 15px;
        }

        /* .grid-3Temp .text_timeline i {font-style: inherit;font-weight: 700;} */
        .userAgency {
            margin-bottom: 17px;
        }

        .userAgency p {
            margin-bottom: 4px;
        }

        .borderstatus {
            position: relative;
        }

        .borderstatus span.historyHeading {
            position: absolute;
            top: -11px;
            font-size: 12px;
            font-weight: 500;
            left: 21px;
            display: table;
            background: #f27b2e;
            padding: 0px 11px;
            color: #fff;
            border-radius: 4px;
        }

        .disabledCtm {
            background: #d9d9d9 !important;
            border: 1px solid #a8a8a8 !important;
        }

        span.redcls.err_tpi_observation_add {
            position: absolute;
            bottom: -30px;
            width: 300px;
        }

        .selectagencyNew {
            flex-wrap: wrap;
        }

        .selectagencyNew .formView {
            display: flex;
            margin: 8px 0px 0px;
        }

        .selectagencyNew span.redcls {
            margin: 0px 0px 12px;
        }

        .accordionMainSec .gridTemp .text_timeline,
        .accordionMainSec .commentsec,
        .accordionMainSec .statusAgency {
            text-align: left;
        }

        .accordionMainSec .commentsec {
            flex-wrap: wrap;
        }

        .accordionMainSec .commentsec .commentView {
            width: 100%;
            display: flex;
        }

        .accordionMainSec .commentsec span.redcls {
            margin: 4px 0px 13px;
        }

        .accordionMainSec .statusAgency div {
            flex-wrap: wrap;
        }

        .accordionMainSec .statusAgency .agencyView {
            display: flex;
            flex-wrap: initial;
        }

        .doctypeSave .btnforSave {
            text-align: left;
        }

        .notFoundData {
            display: flex;
            justify-content: center;
            /* align-items: center; */
            font-weight: 600;
            color: #878787;
            font-size: 14px;
        }

        .notFoundData img {
            width: 19px;
            margin-right: 6px;
        }

        .doctypeSave .btnforSave button {
            background: var(--primary-color);
        }

        i.fa.fa-file-image-o {
            color: green !important;
        }

        i.fa.fa-file-pdf-o {
            color: #db0000 !important;
        }

        .media {
            margin: 0px 11px;
        }

        .uploadInvoice1 span.redcls {
            position: absolute;
            left: 15px;
            bottom: 4px;
        }

        .doctypeSave .doctypeforComment .uploadDocScroll li.box_styles {
            position: relative;
        }

        .doctypeSave .doctypeforComment .uploadDocScroll li.box_styles a.crossIocn11 {
            position: absolute !important;
            right: -13px;
            left: inherit;
        }

        .text_timeline .viewdatadoc .title {
            margin-right: 9px;
            font-style: italic;
            font-weight: 400;
        }

        .userAgency p span {
            font-style: italic;
        }

        .userAgency p span i {
            font-style: normal;
        }

        .grid-3Temp .text_timeline p {
            font-size: 10px;
        }

        .text_timeline .viewdatadoc .title {
            font-size: 10px;
        }

        .identifiedRadio .checkRadio {
            display: flex;
            padding: 0px 0px 0px 13px;
        }

        .identifiedRadio .checkRadio input[type="radio"] {
            position: absolute;
            font-size: 0px !important;
            width: 0px;
        }

        .identifiedRadio .checkRadio input[type="radio"]:checked+span,
        .identifiedRadio .checkRadio input[type="radio"]+span {
            display: inline-block;
            background: #8e8484;
            color: #fff;
            padding: 3px 12px;
            cursor: pointer;
        }

        .identifiedRadio .checkRadio label {
            font-size: 10px;
        }

        .identifiedRadio .checkRadio input[type="radio"]:checked+span {
            background: green;
        }

        .identifiedRadio .checkRadio label:first-child span {
            border-radius: 5px 0px 0px 5px;
        }

        .identifiedRadio .checkRadio label:last-child span {
            border-radius: 0px 4px 4px 0px;
        }

        /*end*/
        body[data-layout=horizontal] .page-content {
            padding: calc(13px + 24px) calc(24px / 2) 60px calc(24px / 2) !important;
        }

        div#tpiobsModal .modal-dialog {
            width: 50%;
            max-width: 46%;
        }

        .imspection_Date .observData .uploadDocScroll {
            overflow-y: hidden;
            width: 63px;
            overflow-x: hidden;
        }

        .uploadDocScroll ul.new_listing {
            grid-template-columns: repeat(1, 1fr);
        }

        .swal2-shown .swal2-container.swal2-center {
            z-index: 9999999999;
        }



        .accordionMainSec .statusAgency .complaintMain {
            display: none;
        }

        .accordionMainSec .card.gridChange .complaintMain {
            display: block;
            display: none;
        }

        .accordionMainSec .statusAgency .complaintMain div {
            width: 50%;
            align-items: center;
        }

        .accordionMainSec .statusAgency .complaintMain div label {
            width: calc(222px - 100%);
            margin: 0px;
        }

        .complaintMain {
            display: flex;
        }

        .complaintMain select {
            font-size: 11px;
            padding: 4px 6px;
            border-radius: 4px;
            margin-right: 10px;
            background: var(--primary-color);
            color: #fff;
            border: #fff solid 1px !important;
        }

        span.redcls.errDeviationDoc {
            font-size: 12px;
            width: 100%;
            position: absolute;
            left: 12px;
        }

        span.redcls.err_inspection_date {
            padding: 0px 0px 0px !important;
        }

        .complaintMain span.requiredFields {
            order: 1;
            position: absolute;
            width: 137px;
            color: red;
            right: 100%;
            margin-right: 6px;
        }

        .complaintMain {
            position: relative;
        }

        .complaintMain select {
            order: 2;
        }

        .addTask_project_drop select#project_id {
            width: 217px;
        }

        .selectMultipleProjects .select2-selection {
            border-radius: 5px !important;
            font-size: 11px;
            border: 1px solid var(--primary-color) !important;
            height: auto;
            padding: 3px 0px;
        }

        span.select2-dropdown {
            width: 407px !important;
        }

        .select2-container--open .select2-results__option {
            font-size: 12px;
        }

        .select2-container--default .select2-search--dropdown input.select2-search__field {
            border-radius: 12px;
            border: #000 solid 1px;
            outline: none;
            font-size: 12px;
            padding: 5px 10px;
        }

        .selectMultipleProjects span.select2-selection__placeholder {
            width: 100%;
            text-align: left;
            display: flex;
            color: #000;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #000;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 33px;
        }

        .select2-dropdown span.select2-results .select2-results__option:before {
            display: none;
        }
        .createBordergray{
            border: 1px solid #d4cdcd;
            border-radius: 5px;
        }
    </style>


<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php $this->load->view('common/dashheader'); ?>
        <div class="main-content">
            <div class="page-content">
                <form action="" class="sm_inputs" id="manageInvoiceForm" enctype="multipart/form-data">
                    <div class="container-fluid">
                        <div class="projectline topspace-20">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18">Third Party Inspection</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?php echo base_url('TPI/listing'); ?>">Third Party Inspection</a></li>

                                        <!-- <li class="breadcrumb-item"><a href="http://4.224.39.171/kumbh/taskactivity/edittasklist/">Task List</a></li> -->
                                        <li class="breadcrumb-item active"><?php if (!empty($tpiDetails)) {
                                                                                echo 'Update';
                                                                            } else {
                                                                                echo 'Create';
                                                                            } ?> TPI</li>
                                    </ol>
                                </div>
                            </div>
                            <hr class="Projecthr">
                        </div>
                        <div class="card tpiinnerview">
                            <div class="row">
                                <?php
                                $set_defalut_tpi_id = '12345';
                                $set_user_tpi = $this->session->userdata('cv_user_id');
                                ?>

                                <div class="col-lg-5">
                                    <div class="selectInputDept row">
                                        <?php if (!empty($tpiDetails)) {
                                            $cls_disable = 'disabled p_event';
                                        } else {
                                            $cls_disable = '';
                                        }  ?>
                                        <input type="hidden" name="edit_id" id="edit_id" value="<?php if (!empty($tpiDetails)) {
                                                                                                    echo $tpiDetails->tpi_id;
                                                                                                } ?>">
                                        <input type="hidden" name="set_tpi_id" id="set_tpi_id" value="<?php if (!empty($tpiDetails)) {
                                                                                                            echo $tpiDetails->tpi_id;
                                                                                                        } else {
                                                                                                            echo $set_defalut_tpi_id.$set_user_tpi;
                                                                                                        } ?>">
                                        <div class="col-md-3">
                                            <label class="form-label">Department</label>
                                        </div>
                                        <div class="col-lg-9">
                                            <select class="form-control <?php echo $cls_disable; ?>" name="dpt_id" id="dpt_id" onchange="filter_prolist()">
                                                <option value="">Select Department</option>
                                                <?php if (!empty($departmentList)) {
                                                    foreach ($departmentList as $dataVal) { ?>
                                                        <option value="<?php echo $dataVal->agency_id; ?>" <?php if (!empty($tpiDetails) && $tpiDetails->dpt_id == $dataVal->agency_id) {
                                                                                                                echo 'selected';
                                                                                                            } ?>><?php echo $dataVal->agency_name; ?></option>
                                                <?php }
                                                } ?>
                                            </select>
                                            <span class="redcls err_dpt_id"> </span>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-lg-7">
                                    <div class="selectInputDept row">
                                        <div class="col-lg-1">
                                            <label for="taskname" class="form-label">Project</label>
                                        </div>
                                        <div class="col-lg-11">
                                         

                                            <div class="input-group selectMultipleProjects" style="border:1px solid #d2cece;border-radius:5px;">
                                                <select class="js-select2 form-control" name="project_id" id="project_id" multiple="multiple" onchange="filter_agencylist()">
                                                    <option value=''>Select Project</option>
                                                    <?php if (!empty($usersProjectList)) {
                                                        foreach ($usersProjectList as $dataVal) { ?>
                                                            <option value="<?php echo $dataVal->project_id; ?>" <?php if (!empty($tpiDetails) && $tpiDetails->project_id == $dataVal->project_id) {
                                                                                                                    echo 'selected';
                                                                                                                } ?>><?php echo $dataVal->project_title; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <span class="redcls err_project_id"> </span>
                                                <!-- <input type="hidden" name="project_task_id" id="project_task_id"> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="selectInputDept row">
                                        <div class="col-lg-4">
                                            <label class="form-label">TPI Agency Name</label>
                                        </div>

                                        <div class="col-lg-8 selectAgencyName">
                                            <select class="form-control <?php echo $cls_disable; ?>" name="agency_id" id="agency_id" onchange="filter_agency_user_list()">
                                                <option value="">Select Agency</option>
                                                <?php if (!empty($agencyList)) {
                                                    foreach ($agencyList as $dataVal) { ?>
                                                        <option value="<?php echo $dataVal->agency_id; ?>" <?php if (!empty($tpiDetails) && $tpiDetails->agency_id == $dataVal->agency_id) {
                                                                                                                echo 'selected';
                                                                                                            } ?>><?php echo $dataVal->agency_name; ?></option>
                                                <?php }
                                                } ?>
                                            </select>
                                            <span class="redcls err_agency_id"> </span>
                                        </div>
                                    </div>
                                    <div>

                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="selectInputDept row">
                                        <div class="col-md-5" style="padding: 0px;">
                                            <label class="form-label">Supervisor Name</label>
                                        </div>
                                        <div class="col-lg-7" style="padding: 0px;">
                                            <select class="form-control <?php echo $cls_disable; ?>" name="supervisor_user_id" id="supervisor_user_id">
                                                <option value="">Select Supervisor</option>
                                                <?php $user_email = '';
                                                $user_mobile = '';
                                                if (!empty($userList)) {
                                                    foreach ($userList as $dataVal) {
                                                        if (!empty($tpiDetails) && $tpiDetails->supervisor_user_id == $dataVal->user_id) {
                                                            $user_email = $dataVal->user_email;
                                                            $user_mobile = $dataVal->user_mobile;
                                                        } ?>
                                                        <option data-user_email="<?php echo $dataVal->user_email; ?>" data-user_mobile="<?php echo $dataVal->user_mobile; ?>" value="<?php echo $dataVal->user_id; ?>" <?php if (!empty($tpiDetails) && $tpiDetails->supervisor_user_id == $dataVal->user_id) {
                                                                                                                                                                                                                            echo 'selected';
                                                                                                                                                                                                                        } ?>><?php echo $dataVal->user_full_name; ?></option>
                                                <?php }
                                                } ?>
                                            </select>
                                        </div>
                                        <span class="redcls err_supervisor_user_id"> </span>
                                    </div>
                                </div>
                                <div class="col-lg-3" style="flex: 0 0 21%;">
                                    <div class="selectInputDept row">
                                        <div class="col-lg-2">
                                            <label for="taskname" class="form-label">Email</label>
                                        </div>
                                        <div class="col-lg-10">
                                            <input type="text" name="user_email" id="user_email" value="<?php echo $user_email; ?>" class="form-control disabled" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2" style=" flex: 0 0 20.66667%;max-width: 20.66667%;">
                                    <div class="selectInputDept row">
                                        <div class="col-lg-4" style="    padding: 0px;">
                                            <label for="taskname" class="form-label">Contact No.</label>
                                        </div>
                                        <div class="col-lg-8">
                                            <input type="text" name="user_mobile" id="user_mobile" value="<?php echo $user_mobile; ?>" class="form-control disabled" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="premised_tpi">
                                        <div class="selectInputDept row mb-3">
                                            <div class="col-lg-3" style="    flex: 0 0 23%;">
                                                <label for="taskname" class="form-label">TPI Conducted Premises</label>
                                            </div>
                                            <div class="col-lg-9" style="padding-left: 0px;border:1px solid #d2cece;border-radius:5px;">
                                                <textarea name="tpi_premises" id="tpi_premises" class="form-control tpiTextarea <?php echo $cls_disable; ?>"><?php if (!empty($tpiDetails)) {
                                                                                                                                                                    echo $tpiDetails->tpi_premises;
                                                                                                                                                                } ?></textarea>
                                                <span class="redcls err_tpi_premises"> </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="premised_tpi">
                                        <div class="selectInputDept row mb-3 identifiedRadio">
                                            <div class="col-lg-4" style="padding:0px;">
                                                <label for="taskname" class="form-label">Deviation <br>Identified</label>
                                            </div>
                                            <div class="col-lg-8" style="padding-left: 0px;">
                                                <div class="checkRadio ">
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="1" name="deviation_identified" class="deviation_identified" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->deviation_identified != 0) {
                                                                echo 'checked';
                                                            } else {
                                                                echo 'checked';
                                                            } ?>>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="0" name="deviation_identified" class="deviation_identified" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->deviation_identified == 0) {
                                                                    echo 'checked';
                                                                } ?>>
                                                        <span>No</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="premised_tpi">
                                        <div class="selectInputDept row mb-3 identifiedRadio">
                                            <div class="col-lg-4" style="padding:0px;">
                                                <label for="taskname" class="form-label">SCADA <br>available</label>
                                            </div>
                                            <div class="col-lg-8" style="padding-left: 0px;">
                                                <div class="checkRadio ">
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="1" name="scada_available" class="scada_available" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->scada_available != 0) {
                                                                echo 'checked';
                                                            } else {
                                                                echo 'checked';
                                                            } ?>>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="0" name="scada_available" class="scada_available" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->scada_available == 0) {
                                                                    echo 'checked';
                                                                } ?>>
                                                        <span>No</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-lg-3">
                                    <div class="premised_tpi">
                                        <div class="selectInputDept row mb-3 identifiedRadio">
                                            <div class="col-lg-4" style="padding:0px;">
                                                <label for="taskname" class="form-label">Material<br>testing</label>
                                            </div>
                                            <div class="col-lg-8" style="padding-left: 0px;">
                                                <div class="checkRadio ">
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="1" name="material_testing" class="material_testing" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->material_testing != 0) {
                                                                echo 'checked';
                                                            } else {
                                                                echo 'checked';
                                                            } ?>>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label class="<?php echo $cls_disable; ?>">
                                                        <input type="radio" value="0" name="material_testing" class="material_testing" 
                                                        <?php if (!empty($tpiDetails)  && @$tpiDetails->material_testing == 0) {
                                                                    echo 'checked';
                                                                } ?>>
                                                        <span>No</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-lg-3 p-0">
                                    <div class="imspection_Date">
                                        <div class="selectInputDept row">
                                            <div class="col-lg-5" style="text-align: center;padding-right: 0px;padding-left: 0px;">
                                                <label for="taskname" class="form-label" style="text-align:left;">Inspection date</label>
                                            </div>
                                            <div class="col-lg-7" style="border:1px solid #d2cece;border-radius:5px;">
                                                <input type="text" data-provide="datepicker" name="inspection_date" id="inspection_date" autocomplete="off" value="<?php if (!empty($tpiDetails)) { echo date('d-m-Y', strtotime($tpiDetails->inspection_date)); } ?>" class="form-control <?php echo $cls_disable; ?>">
                                            </div>

                                        </div>
                                        <span style="padding:0px 14px 8px;" class="redcls err_inspection_date"> </span>
                                    </div>
                                </div>

                                <div class="col-lg-3 p-0">
                                    <div class="inspection_status">
                                        <div class="selectInputDept row mb-3">
                                            <div class="col-lg-5">
                                                <label for="taskname" class="form-label">Inspection Status</label>
                                            </div>
                                            <div class="col-lg-7" class="inspectCls" style="padding-left:0px;">
                                                <select class="form-control disabled p_event <?php echo $cls_disable; ?>" name="inspection_status" id="inspection_status">
                                                    <!--<option value="">Select Status</option>-->
                                                    <option value="1" <?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 1) {
                                                                            echo 'selected';
                                                                        } ?>>In Progress</option>
                                                    <option value="2" <?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 2) {
                                                                            echo 'selected';
                                                                        } ?>>Completed</option>
                                                    <option value="3" <?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 3) {
                                                                            echo 'selected';
                                                                        } ?>>Verified</option>
                                                    <option value="4" <?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 4) {
                                                                            echo 'selected';
                                                                        } ?>>Delayed</option>
                                                </select>
                                                <span class="redcls err_inspection_status"> </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 hde" id="thirdPrtDoc">
                                    <div class="imspection_Date d-flex">
                                        <div class="selectInputDept row">
                                            <label for="taskname" class="form-label">Inspection Report<div></div></label>
                                        </div>
                                        <div class="observData">
                                            <div class="invoiceUp ">
                                                <div class="uploadDocDropify <?php echo $cls_disable; ?>">
                                                    <input type="file" id="upload_deviation_doc" class="img-input dropify" multiple="multiple" data-height="100">
                                                    <span id="deleteDeviationDoc"> </span>
                                                </div>
                                                <div class="uploadDocScroll">
                                                    <ul class="new_listing" id="scroll_deviation_section_images">
                                                        <?php if (!empty($deviation_doc_list)) {
                                                            foreach ($deviation_doc_list as $deviationDocVal) { ?>
                                                                <li class="box_styles relative img_deviation ">
                                                                    <span class="img_bottom section_area">
                                                                        <div>
                                                                            <a style="" href="<?php echo base_url($deviationDocVal->file_name); ?>" target="_balnk"><i class="fa fa-file-o"></i></a>
                                                                            <a href="javascript:void(0)" class="crossIocn11"></a>
                                                                        </div>
                                                                    </span>
                                                                </li>
                                                        <?php }
                                                        } ?>
                                                    </ul>
                                                </div>


                                            </div>
                                            <span class="redcls errDeviationDoc"> </span>
                                        </div>
                                    </div>
                                    <span style="padding:0px 14px 8px;" class="redcls err_inspection_date"> </span>
                                </div>

                                <div class="col-lg-3 hde" id="thirdPrtDoc">
                                    <div class="imspection_Date d-flex">
                                        <div class="selectInputDept row">
                                            <label for="taskname" class="form-label">Material & Lab <br>Tesing Report<div></div></label>
                                        </div>
                                        <div class="observData">
                                            <div class="invoiceUp ">
                                                <div class="uploadDocDropify <?php echo $cls_disable; ?>">
                                                    <input type="file" id="upload_labTesting_doc" class="img-input dropify" multiple="multiple" data-height="100">
                                                    <span id="deleteDeviationDoc"> </span>
                                                </div>
                                                <div class="uploadDocScroll">
                                                    <ul class="new_listing" id="scroll_deviation_section_images_lab">
                                                        <?php if (!empty($labreport_doc_list)) {
                                                            foreach ($labreport_doc_list as $labReportDocVal) { ?>
                                                                <li class="box_styles relative lab_img_deviation ">
                                                                    <span class="img_bottom section_area">
                                                                        <div>
                                                                            <a style="" href="<?php echo base_url($labReportDocVal->file_name); ?>" target="_balnk"><i class="fa fa-file-o"></i></a>
                                                                            <a href="javascript:void(0)" class="crossIocn11"></a>
                                                                        </div>
                                                                    </span>
                                                                </li>
                                                        <?php }
                                                        } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                            <!-- <span class="redcls errDeviationDoc"> </span> -->
                                        </div>
                                    </div>
                                    <span style="padding:0px 14px 8px;" class="redcls err_upload_labTesting_doc"> </span>
                                </div>
                            </div>

                            <div class="newsection_tpi" id="tpi_oservation_sec" <?php if (!empty($tpiDetails)  && @$tpiDetails->deviation_identified != 1) {
                                                                                    echo 'style="display:none"';
                                                                                } ?>>
                                <div class="ypisection" style="position: relative;">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <ul class="list-inline project_name_drop">
                                            <li class="list-inline-item">
                                                <span class="redcls err_tpi_observation_add"> </span>
                                                <h4 class="" style="margin-bottom: 0px;background: white;">TPI Observation</h4>
                                            </li>
                                            <?php
                                            $accessMenu = userPermissionAllMenue();
                                            if ((!empty($accessMenu)) && ($accessMenu->add_tpi == 1)) { ?>
                                                <li class="list-inline-item">
                                                    <button type="button" class="btn btn-primary createInstance" data-toggle="modal" onclick="forObservationFrom();">Create TPI Observation</button>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                    <hr class="Projecthr">
                                </div>

                                <div id="accordion" class="accordionMainSec text-center mb-2">
                                    <!-- <img src="../assets/public/images/no-results.png"/>
							<?php //if(empty($tpiDetails)){ echo 'No Observations found'; } 
                            ?> -->

                                    <div class="notFoundData">

                                        <?php if (empty($tpiDetails)) {
                                            echo '<img src="../assets/public/images/no-results.png"/> No Observation Added';
                                        } ?>
                                    </div>
                                    <?php if (isset($html)) {
                                        echo $html;
                                    } ?>
                                </div>

                            </div>
                            <?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 2) {
                                echo '<input type="hidden" id="inspection_status_new" name="inspection_status" value="3">';
                            } ?>
                            <?php if ((!empty($tpiDetails) && $tpiDetails->inspection_status == 2) && ($tpiDetails->created_by == $this->session->userdata('cv_user_id') || $this->session->userdata('cv_user_id') == $tpiDetails->supervisor_user_id)) { ?>
                                <div class="savbtnall">
                                    <span id="loader_icon" style="display: none;"><img src="<?php echo base_url(); ?>/assets/public/loading_icon.gif" class="menu-icon"></span>
                                    <button type="button" id="saveData"><?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 2) {
                                                                            echo 'Mark As Verified';
                                                                        } else {
                                                                            echo 'Submit';
                                                                        } ?></button>
                                </div>
                            <?php }
                            if (empty($tpiDetails)) { ?>
                                <div class="savbtnall">
                                    <span id="loader_icon" style="display: none;"><img src="<?php echo base_url(); ?>/assets/public/loading_icon.gif" class="menu-icon"></span>
                                    <button type="button" id="saveData"><?php if (!empty($tpiDetails) && $tpiDetails->inspection_status == 2) {
                                                                            echo 'Mark As Verified';
                                                                        } else {
                                                                            echo 'Submit';
                                                                        } ?></button>
                                </div>
                            <?php } ?>
                        </div>

                    </div>
                </form>


                <div class="slidebox">
                    <?php if (!empty($historyLogArr)) {  ?>
                        <div class="">
                            <div class="single_project_report">
                                <i class="fa fa-times active"></i>
                                <div class="row" style="margin: 0px;">
                                    <div class="obvhistoru">
                                        <h4 class="card-title">Inspection History</h4>
                                    </div>
                                    <ul id="remark-list">
                                        <?php $k = 0;
                                        foreach ($historyLogArr as $key => $logVal) {  ?>
                                            <li class="comment clearfix" id="">
                                                <div class="comment-container clearfix">
                                                    <div class="comment-details">
                                                        <div class="posted-by clearfix">
                                                            <div class="user_img">
                                                                <?php if ($logVal['user_image'] != '') {  ?>
                                                                    <img src="<?php echo base_url('uploads/profile/' . $logVal['user_image']); ?>" alt="">
                                                                <?php } else { ?>
                                                                    <img src="<?php echo base_url(); ?>assets/public/images/dummy-user.png" alt="">
                                                                <?php } ?>
                                                            </div>
                                                            <h6>Inspection Supervisor <span class="" title=""> (<?php echo $logVal['user_full_name']; ?>) </span></h6>
                                                            <div class="user_info">
                                                                <span class="usermail"><i class="fas fa-landmark"></i> <?php echo $logVal['agency_name']; ?></span>
                                                                <span class="usermail"><i class="fas fa-envelope"></i> <?php echo $logVal['user_email']; ?></span>
                                                                <span class="timeago"><i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($logVal['created_on'])); ?></span>
                                                            </div>
                                                        </div>
                                                        <p>
                                                            <?php echo $logVal['custom_msg']; ?> <br><?php if ($logVal['comments'] != '') {
                                                                                                            echo '<br>Comment - ' . $logVal['comments'];
                                                                                                        } ?>
                                                        <div class="uploadDocScroll1">
                                                            <p class="listeon">
                                                                <span>
                                                                    <a href="#" target="_balnk" class="framheico"><i class="fa fa-file-o"></i></a>

                                                                </span>
                                                            </p>
                                                            <p class="listeon">
                                                                <span>
                                                                    <a href="#" target="_balnk" class="framheico"><i class="fa fa-file-o"></i></a>

                                                                </span>
                                                            </p>
                                                            <p class="listeon">
                                                                <span>
                                                                    <a href="#" target="_balnk" class="framheico"><i class="fa fa-file-o"></i></a>

                                                                </span>
                                                            </p>
                                                            <p class="listeon">
                                                                <span>
                                                                    <a href="#" target="_balnk" class="framheico"><i class="fa fa-file-o"></i></a>
                                                                    <!--  <a href="" class="crossIocn12"><i class="fa fa-times" aria-hidden="true"></i></a> -->
                                                                </span>
                                                            </p>
                                                        </div>
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="overlay"></div>
            </div>
        </div>



        <!-- Modal 1-->
        <div class="modal fade" id="tpiobsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpi-edit-content" id="tpiobsModalForm">


                </div>
            </div>
        </div>




        <!-- Modal 2 -->
        <div class="modal fade" id="reviewTabModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpi-edit-content">
                    <!-- <div class="modal-header" style=" border: none; padding: 0px;">
       <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="    z-index: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div> -->
                    <div class="modal-body tpiedit-body">
                        <div class="popupsame1">
                            <i class="fa fa-info-circle inforcirccle" aria-hidden="true"></i>
                            <p>Are you sure you want to mark it addressed?</p>
                            <div class="functionOnBtn">
                                <button class="closeYes"><i class="fa fa-check-circle-o" aria-hidden="true"></i>Confirm</button>
                                <button class="closeNo" data-dismiss="modal"><i class="fa fa-times-circle-o" aria-hidden="true"></i>Close</button>
                            </div>
                        </div>
                    </div>
                    <!--  <div class="modal-footer tpi-edit-footer">
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
                </div>
            </div>
        </div>


        <!-- Modal 3 -->
        <div class="modal fade" id="DelTabModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpi-edit-content">
                    <div class="modal-body tpiedit-body">
                        <div class="popupsame1">
                            <i class="fa fa-info-circle inforcirccle" aria-hidden="true"></i>
                            <p>Are you sure you want to delete the observation?</p>
                            <div class="functionOnBtn">
                                <input type="hidden" name="delete_observation_id" id="delete_observation_id" value="">
                                <button class="closeYes" id="deleteObservationBtn"><i class="fa fa-check-circle-o" aria-hidden="true"></i>Confirm</button>
                                <button class="closeNo" data-dismiss="modal" id="closeObrDelModel"><i class="fa fa-times-circle-o" aria-hidden="true"></i>Close</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Modal 4 -->
        <div class="modal fade" id="tpiObservation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpiObservationText">
                    <div class="modal-header" style=" border: none; padding: 0px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="    z-index: 1;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body tpiedit-body">
                        <div class="popupsame">
                            <!-- <div class="title">
                    <h2>Observation Title</h2>
                    <p>Mela Admistration</p>
                </div> -->
                            <div class="title">
                                <h2>TPI Observation Description</h2>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos magnam iste sequi necessitatibus repellat, non accusantium accusamus sit ut distinctio, molestias voluptate doloribus alias, cupiditate aliquid at atque! Expedita, a!</p>
                            </div>
                            <div class="observationData">
                                <div class="title files">
                                    <h2>TPI Documents View</h2>
                                    <div class="viewdatadoc">
                                        <a title="View PPt" style="color: #df5800;" class="downTpi1"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i> </a>
                                        <a title="View Excel" style="color: green;" class="downTpi1"><i class="fa fa-file-excel-o" aria-hidden="true"></i> </a>
                                        <a title="View PDF" style="color: green;" class="downTpi1"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                        <a title="View Image" style="color: #db0000;" class="downTpi1"><i class="fa fa-file-image-o" aria-hidden="true"></i></a>
                                        <a title="View PPt" style="color: #db0000;" class="downTpi1"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i> </a>
                                        <a title="View Excel" style="color:#556ee6;" class="downTpi1"><i class="fa fa-file-excel-o" aria-hidden="true"></i> </a>
                                    </div>
                                </div>
                                <div class="title">
                                    <h2>Agency</h2>
                                    <p>Airport authority</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <?php $this->load->view('common/dashfoot'); ?>
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
        <!-- Summernote js -->
        <script src="<?= base_url('assets/public/js/bootstrap.min.js'); ?>"></script>
        <script src="<?= base_url('assets/public/js/summernote-bs4.min.js'); ?>"></script>
        <!-- form repeater js -->
        <script src="<?= base_url('assets/public/js/jquery.repeater.min.js'); ?>"></script>
        <script src="<?= base_url('assets/public/js/task-create.init.js'); ?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>


        <script>
            $(document).on('change', '#supervisor_user_id', function() {
                var user_email = $("#supervisor_user_id option:selected").attr("data-user_email");
                var user_mobile = $("#supervisor_user_id option:selected").attr("data-user_mobile");
                $('#user_email').val(user_email);
                $('#user_mobile').val(user_mobile);
            });


            $(document).on("click", ".deviation_identified", function() {
                var deviation_identified_val = $('input[name=deviation_identified]:checked').val();
                //alert(deviation_identified_val);
                $("#inspection_status option[value='1']").prop("selected", true);
                if (deviation_identified_val == 0) {
                    //$("#inspection_status option[value='2']").attr("selected", "selected");
                    $("#inspection_status option[value='2']").prop("selected", true);
                    $("#tpi_oservation_sec").hide();
                    $('#thirdPrtDoc').show();
                } else {
                    //$("#inspection_status option[value='1']").attr("selected", "selected");
                    $("#inspection_status option[value='1']").prop("selected", true);
                    $("#tpi_oservation_sec").show();
                    $('#thirdPrtDoc').show();;
                }
            });

            function filter_prolist() {
                var dpt_id = $('#dpt_id').val();
                if (dpt_id != '') {
                    //$(".pay_frequency_tbl").show();
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/filter_prolist'); ?>",
                    data: {
                        dpt_id: dpt_id
                    },
                    success: function(response) {
                        $('#project_id').html(response);
                        filter_agencylist();
                    }
                })
            }

            function filter_agencylist() {

                var project_id = $('#project_id').val();
                console.log("<?php echo base_url('TPI/filter_agencylist'); ?>", ' base_url ');
                if (project_id != '') {
                    //$(".pay_frequency_tbl").show();
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/filter_agencylist'); ?>",
                    data: {
                        project_id: project_id
                    },
                    success: function(response) {
                        $('#agency_id').html(response);
                        filter_agency_user_list();
                    }
                })
            }

            function filter_agency_user_list() {
                var agency_id = $('#agency_id').val();
                if (agency_id != '') {
                    //$(".pay_frequency_tbl").show();
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/filter_agency_user_list'); ?>",
                    data: {
                        agency_id: agency_id
                    },
                    success: function(response) {
                        $('#supervisor_user_id').html(response);
                    }
                })
            }


            // Save observation accordion data here----------------
            $(document).on("click", "#observationSave", function() {
                var is_form_valid = true;
                var description = $("#description").val();
                var observation_Type = $("#observation_Type").val();
                var observation_agency_id = $("#observation_agency_id").val();
                if (description == '') {
                    $('#description').focus();
                    $('.err_description').html('Please enter any observation description');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_description').html('');
                }

                var observationImgCount = $('.img_top').length;
                if (observationImgCount == 0) {
                    $('.errObservaionDoc').html('Please upload supporting document');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.errObservaionDoc').html('');
                }

                if (observation_Type == '') {
                    $('#observation_Type').focus();
                    $('.err_observation_Type').html('Please select observation type');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_observation_Type').html('');
                }





                if (observation_agency_id == '') {
                    $('#observation_agency_id').focus();
                    $('.err_observation_agency_id').html('Please select any agency');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_observation_agency_id').html('');
                }
                if (is_form_valid) {
                    var formData = new FormData($('#manageObservationForm')[0]);
                    var set_tpi_id = $("#set_tpi_id").val();
                    var project_id = $("#project_id").val();
                    formData.append('tpi_id', set_tpi_id);
                    formData.append('project_id', project_id);
                    $("#loader_icon2").show();
                    $("#observationSave").hide();
                    //return false;
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/submit_tpi_observation'); ?>",
                        data: formData,
                        mimeType: "multipart/form-data",
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(response) {
                            response = JSON.parse(response);
                            //console.log(response);
                            if (response.status == 1) {
                                $('#closeAbservationModel').trigger('click');
                                swal({
                                    title: response.msg,
                                    html: '',
                                    type: 'success'
                                }).then((result) => {
                                    if (result.value) {
                                        //console.log('hereeeeeeee='+set_tpi_id);
                                        //window.location.href = "<php echo base_url('TPI/listing'); ?>";
                                        $('.err_tpi_observation_add').html('');
                                        forObservationAccordionView(set_tpi_id);
                                    }
                                })
                            }
                            $("#loader_icon2").hide();
                            $("#observationSave").show();
                        }
                    });
                }

            });


            // save observation child data here ----------------------------
            $(document).on("click", ".saveChildData", function() {
                var is_form_valid = true;
                var tpi_id = $('#edit_id').val();
                var project_id = $('#project_id').val();
                var supervisor_user_id = $('#supervisor_user_id').val();
                var observation_id = $(this).attr('id');
                var description = $("#clild_description_" + observation_id).val();
                var old_agency_id = $("#old_child_agency_id_" + observation_id).val();
                var agency_id = $("#child_agency_id_" + observation_id).val();
                var observation_status = $("#child_observation_status_" + observation_id).val();

                var child_oservation_doc_name_arr = [];
                var child_oservation_doc_name = $('input[name="child_oservation_doc_name_' + observation_id + '[]"]');
                $.each(child_oservation_doc_name, function(i, v) {
                    if ($(child_oservation_doc_name).eq(i).val()) {
                        child_oservation_doc_name_arr.push($(child_oservation_doc_name).eq(i).val());
                    }
                });
                if (tpi_id == '') {
                    alert('Please submit the TPI form value first');
                }
                if (description == '') {
                    $('#clild_description_' + observation_id).focus();
                    $('.err_clild_description_' + observation_id).html('Please enter any description');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_clild_description_' + observation_id).html('');
                }
                if (agency_id == '') {
                    $('#child_agency_id_' + observation_id).focus();
                    $('.err_child_agency_id_' + observation_id).html('Please select any agency');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_child_agency_id_' + observation_id).html('');
                }
                if (observation_status == '') {
                    $('#child_observation_status_' + observation_id).focus();
                    $('.err_child_observation_status_' + observation_id).html('Please select any status');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_child_observation_status_' + observation_id).html('');
                }

                if (old_agency_id != '' && observation_status == 2 && old_agency_id != agency_id) {
                    $('#child_observation_status_' + observation_id).focus();
                    $('.err_child_observation_status_' + observation_id).html('Agency name cannot be changed on completing the observation.');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_child_observation_status_' + observation_id).html('');
                }


               
                    var observationChildImgCount = $('.child_doc_li').length;
                  
                    if (observationChildImgCount == 0) {
                            swal({
                                title: " No document uploaded.",
                                text: "Do you still wish to proceed?",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonColor: '#DD6B55',
                                confirmButtonText: 'Yes',
                                cancelButtonText: "No",
                                closeOnConfirm: false,
                                closeOnCancel: false
                            }).then((confirmed) => {
                                if (confirmed.value) {
                                    if (is_form_valid) {
                                        $.ajax({
                                            type: "POST",
                                            url: "<?php echo base_url('TPI/submit_observation_child_history'); ?>",
                                            data: {
                                                tpi_id: tpi_id,
                                                observation_id: observation_id,
                                                description: description,
                                                agency_id: agency_id,
                                                observation_status: observation_status,
                                                child_oservation_doc_name_arr: child_oservation_doc_name_arr,
                                                project_id: project_id,
                                                supervisor_user_id: supervisor_user_id
                                            },
                                            success: function(response) {
                                                response = JSON.parse(response);
                                                if (response.status == 1) {
                                                    swal({
                                                        title: response.msg,
                                                        html: '',
                                                        type: 'success'
                                                    }).then((result) => {
                                                        if (result.value) {
                                                            forObservationAccordionView(tpi_id, observation_id);
                                                            $('.dropify').dropify();

                                                        }
                                                    })
                                                }
                                            }
                                        });
                                    }
                                }else{
                                    is_form_valid = false;
                                }
                            });
                    } else {
                        $('.err_child_oservation_docs_' + observation_id).html('');
                        if (is_form_valid) {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url('TPI/submit_observation_child_history'); ?>",
                                data: {
                                    tpi_id: tpi_id,
                                    observation_id: observation_id,
                                    description: description,
                                    agency_id: agency_id,
                                    observation_status: observation_status,
                                    child_oservation_doc_name_arr: child_oservation_doc_name_arr,
                                    project_id: project_id,
                                    supervisor_user_id: supervisor_user_id
                                },
                                success: function(response) {
                                    response = JSON.parse(response);
                                    if (response.status == 1) {
                                        swal({
                                            title: response.msg,
                                            html: '',
                                            type: 'success'
                                        }).then((result) => {
                                            if (result.value) {
                                                forObservationAccordionView(tpi_id, observation_id);
                                                $('.dropify').dropify();

                                            }
                                        })
                                    }
                                }
                            });
                        }
                    }

            });

            //********* Add master doc  here **////////// upload_master_doc
            $(document).on('change', '#upload_observation_doc', function() {
                var elements = $(this);
                var upload_master_doc = $(this).val().split('.').pop().toLowerCase();
                //console.log(upload_master_doc);
                if ($.inArray(upload_master_doc, ['PDF', 'pdf', 'DOC', 'doxs', 'docx', 'doc', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG','mp3','mp4','mov','MOV']) == -1) {
                    swal('', 'Only pdf,DOC,jpg,png supported', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else if ($(this)[0].files[0].size > 104857600) { //5000000
                    swal('', 'Please attach document less then 100 MB', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else {
                    var formData = new FormData();
                    var files = $(this)[0].files;
                    if (this.files[0].size > 104857600) { //5000000
                        swal('', 'Please attach document less then 100 MB', 'error');
                        $(this).parent().find('.dropify-clear').trigger('click');
                        return false;
                    }

                    for (var i = 0; i < files.length; i++) {
                        formData.append('file[]', files[i]);
                    }
                    formData.append('upload_master_doc', upload_master_doc);
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/uploadMasterRelevantDoc'); ?>",
                        data: formData,
                        mimeType: "multipart/form-data",
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(response) {
                            $('#scroll_section_images').prepend(response);
                            //elements.hide();  
                            //$(".dropify-clear").click();
                            elements.parent().find('.dropify-clear').trigger('click');
                        }
                    })
                }
            });


            //********* Delete Add master doc  here **//////////	
            $(document).on('click', '#removeRelevantDoc', function() {
                var image_id = $(this).attr('data-uniqueDocId');
                var elements = $(this).parents('.box_styles ');
                // console.log(elements);
                if (image_id > 111110) {
                    swal({
                        title: "Are you sure?",
                        text: "you want to delete!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: "No, keep it",
                        closeOnConfirm: false,
                        closeOnCancel: false
                    }).then((confirmed) => {
                        if (confirmed.value) {
                            elements.remove();
                            /*
                            $.ajax({
                            	type: "POST",
                            	url: '<?php echo base_url(); ?>monitoring/MoniteringSewerage/removeTenderImages',
                            	data: {
                            		image_id: image_id
                            	},
                            	success: function(response) {
                            		console.log(response);
                            		var res = JSON.parse(response);
                            		console.log(res.status);
                            		if (res.status == '1') {
                            			elements.remove();
                            		}
                            	}
                            });
                            */
                        }
                    });
                } else {
                    $(elements[0]).remove();
                    if (image_id) {
                        $('#deleteObservationDoc').append('<input type="hidden" name="deleteObservationIdArr[]" value="' + image_id + '">');
                    }

                }
            })


            //********* Add obsrvation child documents here doc  ------------
            $(document).on('change', '#child_oservation_docs', function() {
                var elements = $(this);
                var tpi_observation_id = $(this).attr('data-tpi_observation_id');
                var child_oservation_docs = $(this).val().split('.').pop().toLowerCase();
                var formData = new FormData();

                var files = $(this)[0].files;
                if (files.length > 5) {
                    swal('', 'Only 5 images allowed', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                }
                console.log('hereeee');
                console.log(files);
                formData.append('tpi_observation_id', tpi_observation_id);
                for (var i = 0; i < files.length; i++) {
                    if ($.inArray(files[i].name.split('.').pop().toLowerCase(), ['PDF', 'pdf', 'DOC', 'doxs', 'docx', 'doc', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG','mp3','mp4','mov','MOV']) == -1) {
                        swal('', 'Only pdf, DOC, jpg, png, mp3/mp4 supported', 'error');
                        $(this).parent().find('.dropify-clear').trigger('click');
                        return false;
                    } else if (files[i].size > 104857600) { 
                        swal('', 'Please attach document less then 100 MB', 'error');
                        $(this).parent().find('.dropify-clear').trigger('click');
                        return false;
                    } else {
                        formData.append('file[]', files[i]);
                    }
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/uploadObservationChildDoc'); ?>",
                    data: formData,
                    mimeType: "multipart/form-data",
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(response) {
                        // elements.parents('.tenderdeataildiv').find('#tenderImagesFiles').html('');
                        $('#child_oservation_docs_list_' + tpi_observation_id).append(response);
                        // var allTenderImages = elements.parents('.tenderdeataildiv').find('#tenderImagesFiles').find('.relative');
                        elements.parent().find('.dropify-clear').trigger('click')
                    }
                })
            });

            // remove observation child document here-------------
            $(document).on('click', '#removeObrChildDoc', function() {
                //var image_id = $(this).attr('data-uniqueDocId');
                var image_id = 11111;
                var elements = $(this).parents('.child_doc_li');
                if (image_id > 111110) {
                    swal({
                        title: "Are you sure?",
                        text: "you want to delete!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: "No, keep it",
                        closeOnConfirm: false,
                        closeOnCancel: false
                    }).then((confirmed) => {
                        if (confirmed.value) {
                            elements.remove();
                        }
                    });
                } else {
                    $(elements[0]).remove();
                }
            })





            // Show observation modal form here------------------------------
            function forObservationFrom(observation_id = "") {
                var project_id = $("#project_id").val();
                //var project_id = $("#project_id option:selected").val();
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/observation_form_view_ajax'); ?>",
                    data: {
                        project_id: project_id,
                        observation_id: observation_id
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        $('#tpiobsModalForm').html(response.html);
                        $('#tpiobsModal').modal('show');
                        $('.dropify').dropify();
                    }
                })
            }

            function forObservationAccordionView(tpi_id, observation_id = '') {
                var project_id = $('#project_id').val();
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/observation_accordion_view_ajax'); ?>",
                    data: {
                        tpi_id: tpi_id,
                        project_id: project_id
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        $('#accordion').html(response.html);
                        // $('.collapse').collapse('hide');
                        $('.dropify').dropify();
                        $('.dropify-message span.file-icon p').text('Document');
                        $('#collapse_' + observation_id).collapse('show');
                    }
                })
            }

            // set observation deleted id here-------------------------------
            function setDeleteObservationId(observation_id) {
                $("#delete_observation_id").val(observation_id);
            }

            // delete observation accordion here ----------------------------
            $(document).on("click", "#deleteObservationBtn", function() {
                var tpi_id = $('#edit_id').val();
                var project_id = $('#project_id').val();
                var delete_observation_id = $('#delete_observation_id').val();
                if (tpi_id != '' && delete_observation_id != '') {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/delete_observation'); ?>",
                        data: {
                            tpi_id: tpi_id,
                            delete_observation_id: delete_observation_id,
                            project_id: project_id
                        },
                        success: function(response) {
                            response = JSON.parse(response);
                            if (response.status == 1) {
                                swal({
                                    title: response.msg,
                                    html: '',
                                    type: 'success'
                                }).then((result) => {
                                    if (result.value) {
                                        $('#closeObrDelModel').trigger('click');
                                        forObservationAccordionView(tpi_id);
                                    }
                                })
                            }
                        }
                    });
                }
            });

            // Save Observation data here------------------------------------ 

            $(document).on("click", "#saveData", function() {

                var is_form_valid = true;
                var dpt_id = $("#dpt_id").val();
                var project_id = $("#project_id").val();
                var agency_id = $("#agency_id").val();
                var inspection_date = $("#inspection_date").val();
                var supervisor_user_id = $("#supervisor_user_id").val();
                var tpi_premises = $("#tpi_premises").val();
                var inspection_status = $("#inspection_status").val();
                var inspection_status_new = $("#inspection_status_new").val();
                var deviation_identified = $('input[name=deviation_identified]:checked').val();
                var material_testing = $('input[name=material_testing]:checked').val();
                var upload_deviation_doc = $('input[name="deviation_doc_name[]"]').val();
               
                
                
               

                if (dpt_id == '') {
                    $('#dpt_id').focus();
                    $('.err_dpt_id').html('Please select any department');
                    is_form_valid = false;
                    return false;
                } else {
                    //$('#invoice_doc').removeClass('is-invalid');
                    $('.err_dpt_id').html('');
                }
                if (project_id == '') {
                    $('#project_id').focus();
                    $('.err_project_id').html('Please select any project');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_project_id').html('');
                }
                if (agency_id == '') {
                    $('#agency_id').focus();
                    $('.err_agency_id').html('Please select TPI Agency');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_agency_id').html('');
                }
                if (supervisor_user_id == '') {
                    $('#supervisor_user_id').focus();
                    $('.err_supervisor_user_id').html('Please select any Supervisor Name');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_supervisor_user_id').html('');
                }

                if (tpi_premises == '') {
                    $('#tpi_premises').focus();
                    $('.err_tpi_premises').html('Please enter any TPI Conducted Premises');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_tpi_premises').html('');
                }
                if (inspection_date == '') {
                    $('#inspection_date').focus();
                    $('.err_inspection_date').html('Please select any Inspection date');
                    is_form_valid = false;
                    return false;
                } else {
                    $('.err_inspection_date').html('');
                }

                if (material_testing == 1) {
                    var lab_img_deviation = $('#upload_labTesting_doc').parents('#thirdPrtDoc').find('.img_deviation').length;
                    console.log(lab_img_deviation,' lab_img_deviation lab_img_deviation lab_img_deviation lab_img_deviation')
                    if (lab_img_deviation == 0) {
                        console.log($('#upload_labTesting_doc').parents('#thirdPrtDoc').find('.err_upload_labTesting_doc'),' check this element is present or not')
                        $('#upload_labTesting_doc').parents('#thirdPrtDoc').find('.err_upload_labTesting_doc').html('Please upload supporting document');
                        is_form_valid = false;
                        return false;
                    } else {
                        $('#upload_labTesting_doc').parents('#thirdPrtDoc').find('.err_upload_labTesting_doc').html('');
                    }
                }
                if(inspection_status_new!=3){
                    if(upload_deviation_doc === undefined){
                            $('.errDeviationDoc').html('Please upload supporting document');
                            is_form_valid = false;
                            return false;
                    }
                }

                if (deviation_identified == 1) {
                    var observationCount = $('#accordion').children('.card').length;
                    if (observationCount == 0) {
                        $('.err_tpi_observation_add').html('Please add atleast one observation');
                        is_form_valid = false;
                        return false;
                    } else {
                        $('.err_tpi_observation_add').html('');
                    }
                }

                if (deviation_identified == 0) {
                   var img_deviation = $('.img_deviation').length;
                    if (img_deviation == 0) {
                       $('.errDeviationDoc').html('Please upload supporting document');
                        is_form_valid = false;
                        return false;
                    } else {
                        $('.errDeviationDoc').html('');
                    }
                }

                var edit_id_complaint_type_arr = [];
                var complaint_type_arr = [];
                if (inspection_status_new == 3) {
                    var complaint_type = $('select[name="complaint_type[]"]');
                    var edit_id_complaint_type = $('input[name="edit_id_complaint_type[]"]');

                    $.each(complaint_type, function(i, v) {
                        if ($(complaint_type).eq(i).val() == '') {
                            $(complaint_type).eq(i).focus();
                            $(complaint_type).eq(i).parent().find('.requiredFields').html('Please Select Any Complaince.');
                            // is_form_valid = false;
                            // return false;
                        } else {
                            $(complaint_type).eq(i).parent().find('.requiredFields').text('');
                        }
                        edit_id_complaint_type_arr.push($(edit_id_complaint_type).eq(i).val());
                        complaint_type_arr.push($(complaint_type).eq(i).val());
                    });
                    
                }

                // return false;
                if (is_form_valid) {
                    var formData = new FormData($('#manageInvoiceForm')[0]);
                    // var save_status = $(this).data('save_status');
                    formData.append('edit_id_complaint_type_arr', edit_id_complaint_type_arr);
                    formData.append('complaint_type_arr', complaint_type_arr);
                    $("#loader_icon").show();
                    $("#saveData").hide();
                    //return false;
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/submit_tpi'); ?>",
                        data: formData,
                        mimeType: "multipart/form-data",
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(response) {
                            response = JSON.parse(response);
                            console.log(response);
                            if (response.status == 1) {
                                swal({
                                    title: response.msg,
                                    html: '',
                                    type: 'success'
                                }).then((result) => {
                                    if (result.value) {
                                        window.location.href = "<?php echo base_url('TPI/listing'); ?>";
                                    }
                                })
                            }
                            $("#loader_icon").hide();
                            $("#saveData").show();
                        }
                    });
                }

            });

            //********* Add deviation identified doc here **////////// upload_master_doc
            $(document).on('change', '#upload_deviation_doc', function() {
                var elements = $(this);
                var upload_master_doc = $(this).val().split('.').pop().toLowerCase();
                //console.log(upload_master_doc);
                if ($.inArray(upload_master_doc, ['PDF', 'pdf', 'DOC', 'doxs', 'docx', 'doc', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG','mp3','mp4','mov','MOV','mov','MOV']) == -1) {
                    swal('', 'Only pdf,DOC,jpg,png,mp3,mp4 supported', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else if ($(this)[0].files[0].size > 104857600) { //5000000
                    swal('', 'Please attach document less then 100MB', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else {
                    var formData = new FormData();
                    var files = $(this)[0].files;
                    if (this.files[0].size > 104857600) { //5000000
                        swal('', 'Please attach document less then 100MB', 'error');
                        $(this).parent().find('.dropify-clear').trigger('click');
                        return false;
                    }

                    for (var i = 0; i < files.length; i++) {
                        formData.append('file[]', files[i]);
                    }
                    formData.append('upload_master_doc', upload_master_doc);
                    formData.append('doc_type', 1);
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/uploadDeviationDoc'); ?>",
                        data: formData,
                        mimeType: "multipart/form-data",
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(response) {
                            $('#scroll_deviation_section_images').prepend(response);
                            //elements.hide();  
                            //$(".dropify-clear").click();
                            elements.parent().find('.dropify-clear').trigger('click');
                        }
                    })
                }
            });

            $(document).on('change', '#upload_labTesting_doc', function() {
                var elements = $(this);
                var upload_master_doc = $(this).val().split('.').pop().toLowerCase();
                
                if ($.inArray(upload_master_doc, ['PDF', 'pdf', 'DOC', 'doxs', 'docx', 'doc', 'png', 'PNG', 'jpg', 'JPG', 'jpeg', 'JPEG','mp3','mp4','mov','MOV','mov','MOV']) == -1) {
                    swal('', 'Only pdf,DOC,jpg,png,mp3,mp4 supported', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else if ($(this)[0].files[0].size > 104857600) { //5000000
                    swal('', 'Please attach document less then 100MB', 'error');
                    $(this).parent().find('.dropify-clear').trigger('click');
                    return false;
                } else {
                    var formData = new FormData();
                    var files = $(this)[0].files;
                    if (this.files[0].size > 104857600) { //5000000
                        swal('', 'Please attach document less then 100MB', 'error');
                        $(this).parent().find('.dropify-clear').trigger('click');
                        return false;
                    }

                    for (var i = 0; i < files.length; i++) {
                        formData.append('file[]', files[i]);
                    }
                    formData.append('upload_master_doc', upload_master_doc);
                    formData.append('doc_type', 2);
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('TPI/uploadDeviationDoc'); ?>",
                        data: formData,
                        mimeType: "multipart/form-data",
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(response) {
                            $('#scroll_deviation_section_images_lab').prepend(response);
                            
                            elements.parent().find('.dropify-clear').trigger('click');
                        }
                    })
                }
            });


            //********* Delete Add deviation identified doc here **//////////	
            $(document).on('click', '#removeDeviationDoc', function() {
                var image_id = $(this).attr('data-uniqueDocId');
                var elements = $(this).parents('.box_styles ');
                // console.log(elements);
                if (image_id > 111110) {
                    swal({
                        title: "Are you sure?",
                        text: "you want to delete!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: "No, keep it",
                        closeOnConfirm: false,
                        closeOnCancel: false
                    }).then((confirmed) => {
                        if (confirmed.value) {
                            elements.remove();
                            /*
                            $.ajax({
                            	type: "POST",
                            	url: '<?php echo base_url(); ?>monitoring/MoniteringSewerage/removeTenderImages',
                            	data: {
                            		image_id: image_id
                            	},
                            	success: function(response) {
                            		console.log(response);
                            		var res = JSON.parse(response);
                            		console.log(res.status);
                            		if (res.status == '1') {
                            			elements.remove();
                            		}
                            	}
                            });
                            */
                        }
                    });
                } else {
                    $(elements[0]).remove();
                    if (image_id) {
                        $('#deleteDeviationDoc').append('<input type="hidden" name="deleteDeviationIdArr[]" value="' + image_id + '">');
                    }
                }
            })


            $(document).ready(function() {
                $(".dropify-message p").text("Click to upload a file");
            });
            $(document).ready(function() {
                $(".doctypeforComment .dropify-message p").text("Document");


                /*accordion code*/
                $('.accordionMainSec .statusAgency .agencyView select').click(function() {
                    if ($(this).val() == 2) {
                        $(this).parents().parents().parents('.card').addClass('gridChange');
                    } else {
                        $(this).parents().parents().parents('.card').removeClass('gridChange');
                    }
                    // $(this).parents().parents().siblings('.card').removeClass('gridChange');
                });
            });
            $('.dropify').dropify();
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                $('.collapse').collapse('hide');
                $('.btn-raised').on('click', function() {
                    $('.slidebox, .overlay, .fa-times').addClass('active');
                    console.log('hit');
                });
                $('.overlay, .fa-times').on('click', function() {
                    $('.slidebox, .overlay, .fa-times').removeClass('active');
                });
            });


            //     jQuery('.accordionMain .accordion').click( function(){
            //     jQuery('.accordion-content').addClass('active');
            //     jQuery(this).parents().siblings().children().addClass('active');
            // });

            $(".js-select2").select2({
                dropdownAutoWidth: true,
                allowClear: true,
                selectOnClose: false,
                placeholder: "Select Project",
                multiple: false,
            });
        </script>


</body>

</html>