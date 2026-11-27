<!doctype html>
<html lang="en">
	
	<head>
		
		<meta charset="utf-8" />
		<title> Edit Activity</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php $this->load->view('common/dashhead');?>
		<link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css')?>">
		<!-- Summernote css -->
		<link href="<?=base_url('assets/public/css/summernote-bs4.min.css')?>" rel="stylesheet" type="text/css" > 
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		
		<style>
		.uploadDocDropify .dropify-wrapper .dropify-message p {
            position: relative;
            left: -40px;
            }
			span.Only {
			margin-top: -35px;
			}
			/*.dropify-wrapper .dropify-preview{
			background-color: #f1f1f1;}
			.dropify-wrapper{
			background: none !important;
			
			}
			.dropify-wrapper .dropify-message p {
			display: none !important;
			}
			.dropify-wrapper input {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            height: 100%;
            width: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 5;
            }*/
            /* .dropify-message {
            position: relative !important;
            left: -40px;
            }
            .dropify-wrapper .dropify-message span.file-icon {
            color: #000d7d !important;
            }
            .dropify-wrapper {
            width: 200px !important;
            border: none;
            padding: 0px 69px !important;
            background: none !important;
            }
            .dropify-message {
            margin-top: -80px !important;
            }
            .dropify-wrapper .dropify-message p {
            margin: 5px 0 0;
            display: none !important;
            }*/
            .rightDataDms.col-lg-9 {
            margin-left: -100px;
            display: flex;
            position: relative;
            left: 50px;
            }
            i.fa.fa-file-word {
            font-size: 30px;
            position: relative;
            top: 10px;
            color: #5c69d8;
            }
i.fa.fa-times {
    font-size: 10px;
    background: red;
    border-radius: 50%;
    padding: 3px 6px;
    
    color: #fff;
    height: auto;
    border: none;
    line-height: 13px;
    width: auto;
}
i.fa-times.active{right:399px !important;}
            .Upload_Table {
            position: relative;
            left: -47px;
            }
            .rightDataDms.col-lg-9 {
            position: relative;
            left: 110px;
            display: flex;
            }
            /*  .dropify-wrapper {
            margin-top: 5px;
            }*/
            li{
            list-style:none;
            }
            span.dropify-filename-inner {
    font-size: 12px;
}
            
            #manageInvoiceForm input,  #manageInvoiceForm select , #manageInvoiceForm textarea {
            font-size: 11px !important;
            box-shadow: 1px 2px 6px 1px #bbbbbb;
            border: 1px solid #50a5f1 !important;
            border-radius: 5px !important;
            height: 30px;
            background: none !important;
            }
            input#invoice_document {
            border: none !important;
            background: none !important;
            box-shadow: none;
            border-radius: 0px !important;
            }
            label.form-label {
            font-size: 12px;
            margin-bottom: 4px !important;
            }
            
          /*  .dropify-wrapper {
            border: none;
            height: 41px;
            width: 213px;
            align-items: center;
            display: flex;
            padding: 0px !important;
            }
            
            .dropify-message {
            margin: 0px !important;
            left: 0px !important;
            top: 18px !important;
            width: 168px;
            }
            
            .dropify-wrapper .dropify-message p {
            display:none !important;
            }
			
            
            .dropify-wrapper .dropify-message p.dropify-error {
            display: none !important;
            }
            
            .dropify-wrapper .dropify-message span.file-icon {
            display: flex;
            }
            .dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {
            content: "\f0ee";
            font-family: fontawesome;
            color: #ff9f00;
            
            }
			
			.dropify-wrapper .dropify-preview .dropify-render i {
			font-size: 67px;
			left: 20px;
			top: 19px;
			}
			
			.dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
			font-size: 10px;
			left: 20px;
			top: 16px;
			}
			
			.dropify-preview {}
			
			.image-upload.text-left {
			width: 59px;
			display: flex;
			}
			
			.dropify-message {
			width: 100% !important;
			}
			
			.dropify-wrapper .dropify-clear {
			font-size: 8px;
			padding: 0px 4px;
			margin: 0px;
			top: 8px;
			left: 5px;
			right: 4px;
			}
			.dropify-message {
			position: relative;
			top: 260% !important;
			}
			*/
			label#File_Name_Upload {
			position: relative;
			top: 13px;
			left: -167px;
			z-index: 9999;
			}
			
			.slidebox.active {
			right: 0;
			box-shadow: -2px 0px 5px #0000006b;
			overflow-x: hidden;
			width: 439px;
			}
			.videoCardBody {
			margin-top: 7px;
			}
			
			.Observation_History {
			margin-top: 4px;
			}
			

			.card{
			background: none !important;
			}
			::-webkit-scrollbar-track {
			box-shadow: inset 0 0 5px grey; 
			border-radius: 10px;
			}
			
			
			::-webkit-scrollbar-thumb {
			background: #ff9f00 !important; 
			border-radius: 10px;
			}
			
			
			::-webkit-scrollbar-thumb:hover {
			background: gray !important; 
			}
			body{
			overflow-x: hidden;
			}
			/* Track */
			::-webkit-scrollbar-track {
			box-shadow: inset 0 0 5px grey; 
			border-radius: 10px;
			}
			
			/* Handle */
			remarks-history::-webkit-scrollbar-thumb {
			background: #ff9f00; 
			border-radius: 10px;
			}
			
			/* Handle on hover */
			remarks-history::-webkit-scrollbar-thumb:hover {
			background: #ff9f00; 
			}
			
			a.newlabel{
			position: absolute;
			right: 20px;	
			}
			
			
			.bx-edit{
			position: absolute;
			right: 27px;
			font-size: 22px;
			top: 5px;   	
			}
			
			.newlabel label {
			display: inline-block;
			width: 30px;
			height: 30px;
			margin-bottom: 0;
			border-radius: 100%;
			/* background: #FFFFFF; */
			border: 1px solid transparent;
			/* box-shadow: 0px 2px 4px 0px rgb(0 0 0 / 12%); */
			cursor: pointer;
			font-weight: normal;
			transition: all 0.2s ease-in-out;
			position: relative;
			}
			
			.newlabel label i {
			/* color: #35bb2a; */
			color:green;
			position: absolute;
			font-size: 15px;
			top: 50%;
			left: 50%;
			transform: translate(-50%,-50%);
			}
			
			
			.disablepicker{pointer-events: none; background-color: #dadada!important;}
			.inputwrapper a{
			position: absolute;
			right: 0;
			top: 3px;
			font-size: 23px;
			}
			.inputwrapper{
			position: relative;
			display: inline-block;
			width: 40%;
			}
			
			.user_img{
			float: left;
			width: 40px;
			position: relative;
			top: 3px;
			}
			.user_img img{
			width: 30px;
			border: 1px solid #ccc;
			border-radius: 20px;
			}
			.posted-by h6{
			margin-bottom: 2px;
			}
			#remark-list li.comment{
			border-bottom: 1px dashed #ccc;
			margin-bottom: 12px;
			margin-right: 15px;
			}
			#remark-list li.comment:last-child{
			border-bottom: 0;
			}
			.slidebox.active .single_project_report h4.card-title {
			background: #6a0d0c;
			padding: 12px 0;
			color: #fff;
			margin-bottom: 15px;
			}
			.avatar-upload {
			position: relative;
			/*max-width: 205px;
			margin: 50px auto;*/
			}
			.avatar-upload .avatar-edit {
			position: absolute;
			right: -12px;
			z-index: 1;
			top: 0px;
			}
			.avatar-upload .avatar-edit input {
			display: none;
			}
			.avatar-upload .avatar-edit input + label {
			display: inline-block;
			width: 30px;
			height: 30px;
			margin-bottom: 0;
			border-radius: 100%;
			background: #FFFFFF;
			border: 1px solid transparent;
			box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
			cursor: pointer;
			font-weight: normal;
			transition: all 0.2s ease-in-out;
			position: relative;
			top: -10px;
			}
			.avatar-upload .avatar-edit input + label i{
			color: #000;
			position: absolute;
			font-size: 15px;
			top: 50%;
			left: 50%;
			transform: translate(-50%,-50%);
			}
			.avatar-upload .avatar-edit input + label:hover {
			background: #f1f1f1;
			border-color: #d6d6d6;
			}
			.avatar-upload .avatar-edit input + label:after {
			font-family: 'Font Awesome 5 Free';
			font-weight: 900;
			content: "\f007";
			color: #757575;
			position: absolute;
			top: 10px;
			left: 0;
			right: 0;
			text-align: center;
			margin: auto;
			}
			
			.avatar-upload .avatar-delete {
			position: absolute;
			right: -12px;
			z-index: 1;
			bottom: 0px;
			}
			.avatar-upload .avatar-delete input {
			display: none;
			}
			.avatar-upload .avatar-delete label {
			display: inline-block;
			width: 30px;
			height: 30px;
			margin-bottom: 0;
			border-radius: 100%;
			background: #FFFFFF;
			border: 1px solid transparent;
			box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
			cursor: pointer;
			font-weight: normal;
			transition: all 0.2s ease-in-out;
			position: relative;
			}
			.avatar-upload .avatar-delete  label i{
			color: red;
			position: absolute;
			font-size: 15px;
			top: 50%;
			left: 50%;
			transform: translate(-50%,-50%);
			}
			.avatar-upload .avatar-delete  label:hover {
			background: #f1f1f1;
			border-color: #d6d6d6;
			}
			.avatar-upload .avatar-delete  label:after {
			font-family: 'Font Awesome 5 Free';
			font-weight: 900;
			content: "\f007";
			color: #757575;
			position: absolute;
			top: 10px;
			left: 0;
			right: 0;
			text-align: center;
			margin: auto;
			}
			.avatar-upload .avatar-preview {
			/*width: 192px;
			height: 192px;*/
			/* width: 110px;
			height: 66px;*/
			border-radius: 0;
			position: relative;
			/*border-radius: 100%;*/
			/*border: 6px solid #F8F8F8;*/
			/*box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.1);*/
			}
			.avatar-upload .avatar-preview > div {
			width: 100%;
			height: 100%;
			/*border-radius: 100%;*/
			background-size: cover;
			background-repeat: no-repeat;
			background-position: center;
			}
			.thumb-Images_show .img-wrap img{
			/*width: 75px;*/
			height: 110px;
			}
			
			textarea.form-control{
			margin-bottom: 12px;
			}
			.doc_upload{
			width: 100%;
			border: 1px solid #ccc;
			padding: 6px 7px;
			border-radius: 5px;
			}
			.remarks-history #remark-list{
			padding-left: 0;
			}
			
			.col-form-label{max-width: 11%;
			padding-right: 0; }
			
			@media (min-width: 992px){
			.form-group .col-lg-4 {
			-webkit-box-flex: 0;
			-ms-flex: 0 0 38.33333%;
			flex: 0 0 38.33333%;
			max-width: 38.33333%;
			padding-left: 0;
			}
			
			.form-group .col-lg-10 {
			-webkit-box-flex: 0;
			-ms-flex: 0 0 83.33333%;
			flex: 0 0 88.33333%;
			max-width: 87.34333%;
			}
			}
			ul#remark-list a {
			color: #0159aa;
			}
			a.activity_image {
			color: black !important;
			}
			
			
			.remarks-history ul#remark-list li:last-child {
				position: absolute;
				bottom: -33px;
				right: 18px;
				left: 117px;
				background: #6a0d0c;
				padding-top: 3px;
				padding-bottom: 3px;
				color: white !important;
				border-radius: 10px;
				cursor: pointer;
				width: 130px;
			}
			
			
			.error.text-danger {
			font-size: 13px;
			max-width: 175px;
			display: block;
			}
			
			input[type=text]:disabled {
			background: #dddddd;
			}
			
			.custom-file-label {
			position: relative;
			top: 0;
			right: 0;
			left: 0;
			z-index: 1;
			height: calc(1.5em + .94rem + 2px);
			padding: .47rem .75rem;
			font-weight: 400;
			line-height: 1.5;
			color: #495057;
			background-color: #fff;
			border: 1px solid #ced4da;
			border-radius: .25rem;
			width: inherit;
			}
			
			.progress-img-gallery .col-md-3{
			height: 150px;
			
			} 
			
			.progress-img-gallery .row{ max-height: 400px;
			overflow-y: auto; }
			
			.progress-img-gallery .col-md-3 a{
			display: block;
			
			height: 100%;
			background:#fff;
			box-shadow: 0 0 5px 0 #555;
			border-radius: 5px; 
			border: solid 5px #fff;
			} 
			
			.progress-img-gallery .col-md-3 a img{
			height: 100%;
			object-fit:contain;
			margin: 0 auto;
			display: block;
			} 
			.progress-img-gallery .col-md-3:hover a:before {
			opacity: 1;
			}
			.progress-img-gallery .col-md-3 a:before {
			content: attr(data-content);
			position: absolute;
			background: #fff;
			opacity: 0;
			transition: 0.5s;
			position: absolute;
			background: #38383866;
			padding: 20px;
			margin: 51px auto;
			bottom: 0;
			top: 0;
			color: #fff;
			text-align: center;
			font-size: 12px;
			overflow: hidden;
			min-width: 184px;
			right: 15px;
			left: 15px;
			}
			
			/*
			*  STYLE 3
			*/
			.addTask_project_drop {
			
			border: none !important;
			border-bottom: none !important;
			width: 100%;
			}
			.progress-img-gallery .row::-webkit-scrollbar-track
			{
			-webkit-box-shadow: inset 0 0 2px rgba(0,0,0,0.3);
			background-color: #f1f1f1;
			border-radius: 3px; 
			}
			
			.progress-img-gallery .row::-webkit-scrollbar
			{
			width: 3px;
			background-color: #fff;
			border-radius: 3px; 
			}
			
			.progress-img-gallery .row::-webkit-scrollbar-thumb
			{
			background-color: #556ee6c4;
			-webkit-box-shadow: inset 0 0 2px rgba(0,0,0,0.3);
			border-radius: 3px; 
			}
			.video-upload-button span {
			width: 120px;
			height: 100px;
			display: flex;
			justify-content: center;
			align-items: center;
			background: url(/assets/public/images/Videoicon.png) no-repeat center;
			background-size: cover;
			background-blend-mode: overlay;
			color: #fff;
			/* margin: 30px; */
			}
			
			.video-delete, .video-edit{
			position: absolute;
			padding: 5px;
			background: #fff;
			box-shadow: 0 0 5px 0 #333;
			border-radius: 12px;
			height: 24px;
			width: 24px;
			right: 24px;
			border:solid 1px #eee; 
			cursor: pointer;
			}
			
			.video-edit {
			color: #000;
			}
			.video-delete {
			
			bottom: 11px;
			color: red;
			
			}
			
			#videomodel .error.text-danger{
			
			font-size: 13px;
			max-width: inherit;
			display: block;
			}
			
			
			
			.video-delete:hover, .video-edit:hover{
			
			background: #f1f1f1;
			border-color: #d6d6d6;
			}
			
			span.video_limit_msg{
			display: block;
			text-align: left;
			font-size: 11px;
			// color: #f00;
			letter-spacing: .77px;
			}
			
			select#project_id {
			width: 280px;
			text-align: center;
			margin: 0 auto;
			}
			input#activity_start_date {
			background: white !important;
			border-radius: 10px;
			}
			input#activity_end_date {
			background: white !important;
			border-radius: 10px;
			}
			select#activity_critical {
			background: white;
			color: black;
			}
			textarea#remark_message {
			background: white;
			color: black;
			border: 1px solid #6a0d0c;
			margin-right: 12px;
			}
			
			.Image-Title {
			margin-top: -30px;
			background: #6a0d0c;
			width: 22%;
			border-radius: 16px;
			padding-left: 13px;
			padding-top: 5px;
			padding-bottom: 5px;
			color: white;
			font-weight: 600;
			position: relative;
			left: -13px;
			}
			.thumb-Images_show .img-wrap img {
			width: 109px;
			height: 70px;
			}
			.Observation_History::before {
			content: "\f15c";
			color: white;
			font-size: 16px;
			font-family: 'Font Awesome 5 Free';
			margin-right: 5px;
			margin-left: 6px;
			}
			input.form-control.readonly {
			background: #dfdfdf !important
			}
			hr.taskhr {
			border: 1px solid #ff9f00;
			z-index: 1;
			margin-top: 9px;
			}
			hr.Projecthr {
			border: 1px solid #ff9f00;
			width: 66%;
			margin-left: 145px;
			margin-top: -34px;
			}
			.addTask_project_drop {
			margin-bottom: -14px;
			margin-top: -10px;
			}
			.Left-1 {
			background: #6a0d0c !important;
			z-index: 999;
			border-radius: 10px 10px 0px 0px;
			color: white;
			font-size: 12px;
			padding: 5px;
			font-weight: 500 !important;
			}
			.scrollable-element {
			scrollbar-color: red yellow;
			}
			.Videos-Title {
			margin-top: -30px;
			background:#6a0d0c;
			width: 19%;
			border-radius: 15px;
			padding-left: 11px;
			padding-top: 5px;
			padding-bottom: 5px;
			color: white;
			font-weight: 600;
			position: relative;
			left: -11px;
			}
			.activity_topEdit {
			font-weight: 500;
			/* border: 1px solid #ccc; */
			padding: 6px 9px;
			border-radius: 5px;
			font-size: 14px;
			color: #6a0d0c;
			}
			/* width */
			::-webkit-scrollbar {
			width: 5px;
			}
			
			/* Track */
			::-webkit-scrollbar-track {
			box-shadow: inset 0 0 5px grey; 
			border-radius: 10px;
			}
			
			/* Handle */
			::-webkit-scrollbar-thumb {
			background: red; 
			border-radius: 10px;
			}
			
			/* Handle on hover */
			::-webkit-scrollbar-thumb:hover {
			background: #b30000; 
			}
			select#activity_critical {
			background: white;
			color: black;
			box-shadow: none !important;
			
			border: 1px solid #60bff7;
			}
			input.form-control {
			box-shadow: none !important;
			}
			input#expenditure_incurred {
			
			}
			.remarks-history {
			padding: 0px;
			padding-bottom: 0px;
			max-height: 141px !important;
			overflow: auto;
			}	
			.prefix1 {
			position: absolute;
			top: 10px;
			color: #aba9a9;
			left: 14px;
			z-index: 9999;
			}
			.prefix2 {
			position: absolute;
			top: 10px;
			color: #aba9a9;
			left: 14px;
			}
			.thumb-Images_show .img-wrap img {
			width: 59px;
			height: 50px;
			}
			label.custom-file-label {
			font-size: 12px;
			background: none;
			border: none;
			margin-left: 80px;
			}
			input#activity_start_date {
			margin-right: 18px !important;
			}
			.custom-file-label::after {
			position: absolute;
			top: 0;
			right: 0;
			bottom: 0;
			z-index: 3;
			display: block;
			height: calc(1.5em + .94rem);
			padding: .47rem .75rem;
			line-height: 1.5;
			color: #495057;
			content: none !important;
			background: none !important;
			border-left: inherit;
			border-radius: 0 .25rem .25rem 0;
			cursor:pointer;
			}
			.bg-primary {
			background-color: #6a0d0c !important;
			padding: 6px;
			}
			.remarksOnsocial {
			margin-top: 21px !important;
			}
			video.Videomdl {
			width: 156px !important;
			height: 95px !important;
			}
			.videoWidth a.btn.video-upload-button {
			padding: 0px;
			}
			.videoWidth {
			margin-top: 11px;
			}
			/*.videoWidth {
			padding: 0px;
			margin: 0px !important;
			}*/
			.video-upload-button span {
			width: 162px;
			height: 93px;
			margin-top: -3px;
			}
			
			.videoCardBody .card-body.bg-gray{
			padding-bottom: 6px;
			padding-left: 4px;
			padding-right: 4px;
			}
			button.swal2-cancel.swal2-styled {
			background: #0159aa!important;
			}	
			
			.obsvText{
			border-radius: 0px 0px 7px 7px;
			height: 204px;
			padding-left: 22px;
			padding-top: 14px;
			padding-bottom: 15px;
			}
			
			@media screen and (min-width: 1025px) and (max-width: 1280px) {
			
			}
			.dropify-wrapper .dropify-message {
			position: relative;
			top: 50% !important;
			-webkit-transform: translateY(-50%);
			transform: translateY(-50%);
			}
			



.uploadDocDropify .dropify-wrapper {
    height: 51px;
    background: none;
    width: 220px;
    padding-left: 0px;
    padding-right: 0px;
    border: none;
}

.uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
    display: flex;
    color: black;
    align-items: center;
    justify-content: space-between;
}

.uploadDocDropify .dropify-font-upload:before, .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 25px;
    color: #ff9f00;
    margin-right: 8px;
}

.uploadDocDropify .dropify-wrapper .dropify-message p {
    margin-top: 0px;
    font-size: 12px;
    line-height: 17px;
}






 .uploadDocDropify .dropify-wrapper {
    padding: 0px !important;
    height: 51px;
    background: none;
    width: 220px;
    padding-left: 0px;
    padding-right: 0px;
    border: none;
}

.uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
    display: flex;
    color: black;
    align-items: center;
    justify-content: space-between;
}

.uploadDocDropify .dropify-font-upload:before, .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 25px;
    color: #ff9f00;
    margin-right: 8px;
}

.uploadDocDropify .dropify-wrapper .dropify-message p {
    margin-top: 0px;
    font-size: 12px;
    line-height: 17px;
}


.uploadDocDropify .dropify-wrapper .dropify-preview {
    background: #f1f1f1;
    border: 1px solid #d2d2d2;
    width: 100%;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-render i {
    font-size: 54px;
    left: 21px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
    font-size: 7px;
    left: 21px;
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
    -webkit-line-clamp: 3; /* number of lines to show */
    -webkit-box-orient: vertical;
    margin-top: -6px;
    margin-left: -10px;
}

.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p.dropify-infos-message {
    margin-top: 0px;
    display: none;
}

.uploadDocDropify .dropify-wrapper .dropify-clear {left: unset;position: absolute;opacity: 1;border: none;font-size: 0px;padding: 0px;width: 12%;right: 69px;top: 16px;}

.uploadDocDropify .dropify-wrapper .dropify-clear::after {
    content: "\f00d";
    font-family: 'Font Awesome 5 Free';
    color: white;
    width: 10px;
    height: 10px;
    display: block;
    font-size: 14px;
    position: absolute;
    top: -10px;
    left: -94px;
    background: red;
}



.uploadDocDropify .dropify-wrapper .dropify-clear::after {
    content: "\f00d";
    font-family: 'Font Awesome 5 Free';
    width: 14px;
    height: 14px;
    color: white;
    font-size: 9px;
    position: absolute;
    top: -11px;
    background: red;
    z-index: 9999;
    border-radius: 50%;
    line-height: 16px;
}

.uploadDocDropify .dropify-infos span.file-icon {
    display: none !important;
}



.uploadDocDropify {
    margin-left: 10px;
}
.Observation_History {
    margin-top: -4px;
    z-index: 1;
}

.comment-details p {
    font-size: 11px;
}

.obsvText {
    height: 193px;
}

.remarks-history ul#remark-list li:last-child {
    bottom: -25px;
}
.editErrorview {
    background: none;
    border: none;
    margin-bottom: 6px;
    margin-top: 2px;
    color: #087e08;
    font-weight: 600;
    position: relative;
}

.editErrorview::before {
    content: "\f058";
    font-family: 'Font Awesome 5 Free';
}
input#activity_start_date, input#activity_end_date {
    text-align: left;
    padding-left: 34px;
}
	body[data-layout=horizontal] .page-content{
		padding: calc(13px + 24px) calc(24px / 2) 60px calc(24px / 2) !important;
	}		
			
		</style>
		
	</head>
	
	
	<body>
		<div class="dark-overlay"></div>
		<div class="box">
		</div>
		<!-- Begin page -->
		<div id="layout-wrapper">
			
			<?php $this->load->view('common/dashheader');?> 
			
			<!-- ============================================================== -->
			<!-- Start right Content here -->
			<!-- ============================================================== -->
			<div class="main-content">
				
				<div class="page-content">
					<div class="container-fluid p-0">
						
						<!-- start page title -->
						<!--<div class="row">
							<div class="col-12">
							<div class="page-title-box d-flex align-items-center justify-content-between">
							<h4 class="mb-0 font-size-18">Edit Activity</h4>
							
							<div class="page-title-right">
							<ol class="breadcrumb m-0">
							<li class="breadcrumb-item"><a href="<?=base_url('');?>">Home</a></li>
							<li class="breadcrumb-item"><a href="<?=base_url('taskactivity/projectprogress');?>">Update Progress</a></li>
							<li class="breadcrumb-item active">Edit Activity</li>
							</ol>
							</div>
							
							</div>
							</div>
							</div>
						<!-- end page title -->
						
						<!--<div class="row" style="margin-top: -20px;">
							<div class="col-lg-2 Left_Panel">
							<div class="card-2">
							<div class="row text-center">
							<ul class="list-inline addTask_project_drop mt-5 ml-2">
							<li class="list-inline-item"><h4 class="card-title text-light mb-2">Project Name:</h4></li>
							<li class="">
							<div class="form-group bmd-form-group">
							<h4 class="card-title activity_topEdit mb-4 text-light readonly_bg"><?=$activityDetails->project_name?></h4>
							<input type="hidden" name="project_task_id" id="project_task_id" value="697">
							</div>
							</li>
							
							<li class="" id="stage_dropdown"></li><li class=""><h4 class="card-title mb-2 text-light">Stage Name:</h4></li>
							<li class="">
							<div class="form-group bmd-form-group">
							<h4 class="card-title activity_topEdit mb-4 text-light readonly_bg">Raft & Foundation ( All Block )</h4>
							</div>
							</li>
							
							<li class="" id="track_dropdown"></li><li class=""><h4 class="card-title mb-2 text-light">Track Name:</h4></li>
							<li class="">
							<div class="form-group bmd-form-group">
							<h4 class="card-title activity_topEdit mb-4 text-light readonly_bg">Building Work</h4>
							</div>
							</li>
							<li class="">
							<div class="">
							<div class="card ml-2 p-3" style="background: none !important;border-radius: 10px;">
							</div>
							</div>
							</li>
							
							</ul>
							</div> 
							</div>
						</div>-->
						<div class="col-lg-12">
							<!-- start page title -->
							<div class="projectline topspace-20">
								
								<div class="page-title-box d-flex align-items-center justify-content-between">
									<h4 class="mb-0 font-size-18">Edit Activity</h4>
									
									<div class="page-title-right">
										<ol class="breadcrumb m-0">
											<li class="breadcrumb-item"><a href="<?=base_url('');?>">Home</a></li>
											<li class="breadcrumb-item"><a href="<?=base_url('taskactivity/projectprogress');?>">Update Progress</a></li>
											<li class="breadcrumb-item active">Edit Activity</li>
										</ol>
									</div>
									
								</div>
								<hr class="Projecthr">
								
							</div>
							
							
							<!-- end page title -->
							<div class="row">
								<div class="col-lg-12">
									<div class="">
										<div class="">
											<ul class="list-inline addTask_project_drop">
												<li class="list-inline-item"><h4 class="card-title mb-2">Project:</h4></li>
												<li class="list-inline-item">
													<h4 class="card-title activity_topEdit "><?=$activityDetails->project_name?></h4>
													
												</li>
												<?php if($activityDetails->track_name!='No'){ ?> 
													<li class="list-inline-item"><h4 class="card-title mb-2">Track Name:</h4></li>
													
													<li class="list-inline-item">
														<h4 class="card-title activity_topEdit "><?=$activityDetails->track_name?></h4>
													</li>
												<?php } ?>
												
												<li class="list-inline-item"><h4 class="card-title mb-2"><?=$activityDetails->taskt?>:</h4></li>
												<li class="list-inline-item">
													<h4 class="card-title activity_topEdit "><?=$activityDetails->task_name?></h4>
												</li>
											</ul>
											<?php if(!empty($this->session->flashdata('message'))){ ?>
												<p class="alert alert-primary alert-dismissable editErrorview" role="alert">
												<?php echo $this->session->flashdata('message'); unset($_SESSION['message']); }?> 
											</p> 
											<form id="activity_form" class="outer-repeater float-none" action="<?=base_url('Taskactivity/updateactivity')?>" method="POST" onsubmit="return validateForm()" enctype='multipart/form-data'>
												<input type="hidden" name="project_task_activity_id" value="<?=$activityDetails->project_task_activity_id?>">
												<div class="outer">
													<div class="row">
														<div class="col-lg-8">
															<div class="row">
																<div class="col-md-6">
																	<div class="card Social">
																		<div class="card-body bg-gray">
																			<div class="form-row d-flex">
																				<div class="col-md-6">
																					<div class="text-left">
																						<label for="Reference Id" class="form-label">Reference Id</label>					
																					</div>
																					<div class="activity_status">
																						
																					</div>
																					<div class="text-left">
																						<div class="">
																							<div class="">
																								<input id="activity_ref_id" name="activity_ref_id" type="text" class="form-control" value="<?=$activityDetails->activity_ref_id?>" onkeyup="leftTrim(this)" placeholder ="Reference Id">
																								<span id="error_activity_ref_id" class="text-danger"></span>
																							</div>																						
																						</div>
																					</div>
																				</div>
																				<div class="col-md-6">
																					<div class="text-left">
																						<label for="Reference Id" class="form-label">Critical</label>					
																					</div>
																					
																					<div class="text-left">
																						<div class="">
																							<select class="activity_critical form-control" name="activity_critical" id="activity_critical">
																								<option value="no" <?php if($activityDetails->activity_critical == 'no'){echo ' selected ';} ?>> No</option>
																								<option value="yes" <?php if($activityDetails->activity_critical == 'yes'){echo ' selected ';} ?>> Yes</option>
																							</select>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="mt-3">
																				<div class="text-left">
																					<label for="Reference Id" class="form-label">Activity Name</label>					
																				</div>
																				
																				<div class="text-left">
																					<div class="">
																						<input id="activity_title" name="activity_title" type="text" class="form-control" value="<?=$activityDetails->activity_title?>" onkeyup="leftTrim(this)" >
																						<span id="error_activity_title" class="text-danger"></span>
																					</div>
																				</div>
																				
																			</div>
																			<div class="mt-3">
																				
																				<div class="text-left">
																					<div class="">
																						<div class="form-row  d-flex">
																							<div class="col-md-6">
																								<div class="text-left">
																									<label for="Reference Id" class="form-label">Planned Start Date</label>					
																								</div>
																								<div class="text-left">
																									<div class="input-daterange input-group " data-provide="datepicker">
																										<span class="inputwrapper ml-3" style="width: 100%;">
																											<input type="text" class="form-control disablepicker" value="<?=($activityDetails->activity_start_date!='' && $activityDetails->activity_start_date!='1970-01-01')?date('d-m-Y', strtotime($activityDetails->activity_start_date)):'';?>" id="activity_start_date" name="activity_start_date" />
																											<i class="far fa-calendar-alt prefix1"></i>
																										</span>
																									</div>
																								</div>
																							</div>

																							
																							<div class="col-md-6">
																								<div class="text-left">
																									<label for="Reference Id" class="form-label">Planned End Date</label>					
																								</div>
																								<div class="text-left">
																									<div class="input-daterange input-group" data-provide="datepicker">
																										<span class="inputwrapper ml-3" style="width: 100%;">
																											<input type="text" class="form-control disablepicker" value="<?=date('d-m-Y', strtotime($activityDetails->activity_end_date));?>" id="activity_end_date" name="activity_end_date" />
																											<i class="far fa-calendar-alt prefix2"></i>
																										</span>
																									</div>
																								</div>
																							</div>

																							<span id="error_activity_start_date" class="text-danger"></span>
																							<a href="<?php echo base_url('taskactivity/editactivetimeLine/'.encrypt($activityDetails->project_task_activity_id))?>" class="newlabel"  title="Update Timeline" >
																								<label class="action_btn">
																									<i class="fas fa-edit"></i>
																								</label>
																							</a>
																						</div>
																					</div>
																				</div>


																			<div class="mt-3">
																				<div class="text-left">
																					<div class="">
																						<div class="form-row  d-flex">

																						<div class="mt-3 col-md-6">
																							<div class="text-left">
																								<label for="Reference Id" class="form-label">Unit of Measurement</label>					
																							</div>
																							<div class="text-left">
																								<div class="">
																									<input id="unit_of_measurement" name="unit_of_measurement" type="text" class="form-control" value="<?=$activityDetails->unit_of_measurement?>" onkeyup="leftTrim(this)" >
																									<span id="error_unit_of_measurement" class="text-danger"></span>
																								</div>
																							</div>
																						</div>
																						<div class="mt-3 col-md-6">
																							<div class="text-left">
																								<label for="Reference Id" class="form-label">Target (Numbers)</label>					
																							</div>
																							<div class="text-left">
																								<div class="">
																									<input id="target_value" name="target_value" type="text" class="form-control decimal" value="<?=$activityDetails->target_value?>" >
																								</div>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-md-6">
															<div class="card Social">
																<div class="card-body bg-gray">
																	<div class="">
																		<div class="form-row d-flex">
																			<div class="col-md-6">
																				<div class="text-left">
																					<label for="Reference Id" class="form-label">Progress (in %)</label>					
																				</div>
																				
																				<div class="text-left">
																					<div class="">
																						<div class="">
																							<input id="activity_progress" data-lastProgress="<?=$activityDetails->activity_progress?>" name="activity_progress" type="text" class="form-control decimal" value="<?=$activityDetails->activity_progress?>" min="<?=$activityDetails->activity_progress?>">
																							<span id="error_activity_progress" class="text-danger"></span>
																						</div>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-6">
																				<div class="text-left">
																					<label for="Reference Id" class="form-label">Status</label>					
																				</div>
																				
																				<div class="text-left">
																					<div class="">
																						<?php if($activityDetails->activity_progress==100){
																							$status = 'Completed';
																							} else if($activityDetails->activity_progress>0 && $activityDetails->activity_progress<99){
																							$status = 'WIP';
																						}
																						else{
																							$status = 'Not Started';
																						}
																						?>
																						<input id="" name="" type="text" class="form-control readonly notstarted" value="<?=$status?>" readonly>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-6 mt-3">
																				<div class="text-left">
																					<label for="Reference Id" class="form-label">Actual Start Date</label>					
																				</div>
																				<div class="text-left">
																					<div class="input-daterange input-group" data-provide="datepicker">
																						<span class="inputwrapper" style="width: 100%;">
																							<input type="text" class="form-control " value="<?=($activityDetails->actual_start_date!='' && $activityDetails->actual_start_date!='1970-01-01')?date('d-m-Y', strtotime($activityDetails->actual_start_date)):'';?>" id="actual_start_date" name="actual_start_date" readonly>
																							<i class="far fa-calendar-alt prefix2"></i>
																							<span id="error_actual_start_date" class="text-danger"></span>
																						</span>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-6 mt-3" id="finalCompletionDate" style="display:none;">
																				<div class="text-left">
																					<label for="Reference Id" class="form-label">Actual Completion Date</label>					
																				</div>
																				<div class="text-left">
																					<div class="input-daterange input-group " data-provide="datepicker">
																						<span class="inputwrapper" style="width: 100%;">
																							<input type="text" class="form-control " value="<?=($activityDetails->activity_completed_on!='' && $activityDetails->activity_completed_on!='1970-01-01' && $activityDetails->activity_completed_on!='0000-00-00')?date('d-m-Y', strtotime($activityDetails->activity_completed_on)):'';?>" id="activity_completed_on" name="activity_completed_on" readonly>
																							<i class="far fa-calendar-alt prefix2"></i>
																							<span id="error_activity_completed_on" class="text-danger"></span>
																						</span>
																					</div>
																				</div>
																			</div>
																			<span id="error_activity_start_date" class="text-danger"></span>
																		</div>				
																		<div class="d-none">
																			<div class="mt-3">
																				<div class="text-left">
																					<label for="" class="form-label"> Approved Fund(₹)</label>					
																				</div>
																				<div class="activity_status">
																					<?php if($activityDetails->activity_progress==100){
																						$status = '1000000';
																						} else if($activityDetails->activity_progress>0 && $activityDetails->activity_progress<99){
																						$status = '100000';
																					}
																					else{
																						$status = '100000';
																					}
																					?>
																					
																				</div>
																				<div class="text-left">
																					<div class="">
																						<input type="hidden" name="allowCostAllocated" id="allowCostAllocated" value="<?php echo @$activityDetails->allowCostAllocated; ?>">
																						<input id="cost_allocated" name="cost_allocated" type="text" class="form-control decimal cost_allocated" value="<?php echo $activityDetails->cost_allocated; ?>">
																						<span id="error_cost_allocated" class="text-danger"></span>
																					</div>
																				</div>
																			</div>
																		</div>
																		<div class="mt-3 d-none">
																			<div class="text-left">
																				<label for="" class="form-label">Expenditure Incurred(₹)</label>					
																			</div>
																			<div class="text-left">
																				<div class="">
																					<input id="expenditure_incurred" name="expenditure_incurred" type="text" class="form-control decimal expenditure_incurred" value="<?=$activityDetails->expenditure_incurred?>">
																					<span id="error_activity_progress" class="text-danger"></span>
																					<span id="warning_expenditure_incurred" style="color:orange;"></span>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>		
														</div>
													</div>
													<div class="" >
														<div class="card Social remarksOnsocial" >
															<div class="card-body bg-gray">
																<div class="col-lg-12 d-flex p-0">
																	<div class="w-100">
																		<div class="text-left">
																			<label for="Reference Id" class="form-label">Description</label>					
																		</div>
																		
																		<div class="row">
																			<textarea class="form-control ml-2" id="remark_message" name="remark_message" rows="6" placeholder="Please enter remarks"></textarea>
																			<span id="error_remark_message" class="text-danger"></span>
																			<br>
																			<div class="uploadDocDropify">
																			<input type="file" id="remark_document" name="remark_document" class="doc_upload custom-file-input dropify "  >
																			<!-- <label id="File_Name_Upload"></label>
																			<label style="width: 84%" class="custom-file-label" for="remark_document" style="top:initial;"></label>
																			<span class="Only" > Only .jpg, .png, .pdf, .docx and .xlsx <br></span> -->
																			<span id="error_remark_document" class="text-danger"></span>
																			</div>
																		
																		</div>
																		
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
														<div class="col-lg-4">
															<div class="">
																<div class="card Social">
																	<div class="card-body bg-gray">
																		<div class="col-lg-12 row d-flex">
																			<div class="Images-Class">
																			<div class="text-left Image-Title">
																			<label for="Reference Id" class="form-label">Images</label>					
																			</div>
																			<div class="row">
																			<ul class="thumb-Images_show list-inline text-center">
																			<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																			<div class="avatar-edit">
																			<input class="img-input" type="file" data="" id="imageUpload1" name="activity_image1" accept=".png, .jpg, .jpeg" data-currentelm="1">
																			
																			<label for="imageUpload1" class="action_btn">
																			<i class="fas fa-upload" title="Click to upload image"></i>
																			</label>
																			
																			</div>
																			<div class="avatar-preview">
																			<a <?php if($activityDetails->activity_image1!='') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if(!empty($activityDetails->activity_image1)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image1"); } else { echo "javascript:void(0)"; }  ?>">  
																			<div class="gallery_img_container">
																			<img class="imgprw imgprw-1" src="<?php if(!empty($activityDetails->activity_image1)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image1"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview" alt="">
																			<input type="hidden" id="old_activity_image1" value="<?php if(!empty($activityDetails->activity_image1)) { echo @$activityDetails->activity_image1;} ?> ?>">
																			</div>
																			</a>
																			<span id="error_activity_image1" class="error text-danger"></span>
																			</div>
																			</div>
																			</li>
																			<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																			<div class="avatar-edit">
																			<input class="img-input" type="file" data="" id="imageUpload2" name="activity_image2" accept=".png, .jpg, .jpeg" data-currentelm="2">
																			
																			<label for="imageUpload2" class="action_btn">
																			<i class="fas fa-upload"  title="Click to upload image"></i>
																			</label>
																			</div>
																			<div class="avatar-preview">
																			<a <?php if($activityDetails->activity_image2!='') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if(!empty($activityDetails->activity_image2)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image2"); } else { echo "javascript:void(0)"; }  ?>">
																			<div class="gallery_img_container">
																			<img class="imgprw imgprw-2" src="<?php  if(!empty($activityDetails->activity_image2)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image2"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview2" alt="">
																			</div>
																			</a>
																			<span id="error_activity_image2" class="error text-danger"></span>
																			
																			</div>
																			</div>
																			</li>
																			<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																			<div class="avatar-edit">
																			<input class="img-input" type="file" data="" id="imageUpload3" name="activity_image3" accept=".png, .jpg, .jpeg" data-currentelm="3">
																			
																			<label for="imageUpload3" class="action_btn">
																			<i class="fas fa-upload"  title="Click to upload image"></i>
																			</label>
																			</div>
																			<div class="avatar-preview">
																			<a <?php if($activityDetails->activity_image3!='') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if(!empty($activityDetails->activity_image3)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image3"); } else { echo "javascript:void(0)"; }  ?>">	
																			<div class="gallery_img_container">
																			<img class="imgprw imgprw-3" src="<?php  if(!empty($activityDetails->activity_image3)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image3"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview3" alt="">
																			</div>
																			</a>
																			<span id="error_activity_image3" class="error text-danger"></span>
																			</div>
																			</div>
																			</li>
																			<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																			<div class="avatar-edit">
																			<input class="img-input" type="file" data="images/1.jpeg" id="imageUpload4" name="activity_image4" accept=".png, .jpg, .jpeg" data-currentelm="4">
																			
																			<label for="imageUpload4" class="action_btn">
																			<i class="fas fa-upload" title="Click to upload image"></i>
																			</label>
																			</div>
																			<div class="avatar-preview">
																			<a <?php if($activityDetails->activity_image4!='') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if(!empty($activityDetails->activity_image4)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image4"); } else { echo "javascript:void(0)"; }  ?>">	
																			<div class="gallery_img_container">
																			<img class="imgprw imgprw-4" src="<?php  if(!empty($activityDetails->activity_image4)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image4"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview4" alt="">
																			</div>
																			</a>
																			<span id="error_activity_image4" class="error text-danger"></span>
																			</div>
																			</div>
																			</li>
																			<li class="list-inline-item">
																			<div class="avatar-upload img-wrap">
																			<div class="avatar-edit">
																			<input class="img-input" type="file" data="images/1.jpeg" id="imageUpload5" name="activity_image5" accept=".png, .jpg, .jpeg" data-currentelm="5">
																			
																			<label for="imageUpload5" class="action_btn">
																			<i class="fas fa-upload" title="Click to upload image"></i>
																			</label>
																			</div>
																			<div class="avatar-preview">
																			<a <?php if($activityDetails->activity_image5!='') { ?>data-fancybox="photo-gallery" <?php } ?> class="image1" href="<?php if(!empty($activityDetails->activity_image5)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image5"); } else { echo "javascript:void(0)"; }  ?>">	
																			<div class="gallery_img_container">
																			<img class="imgprw imgprw-5" src="<?php  if(!empty($activityDetails->activity_image5)) { echo base_url(ACTIVITY_IMAGE."/$activityDetails->activity_image5"); } else {  echo base_url('assets/public/images/landscape.png'); } ?>" id="imagePreview5" alt="">
																			</div>
																			</a>
																			<span id="error_activity_image5" class="error text-danger"></span>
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
																			<div class="mt-4">
																			<div class="card Social">
																			<div class="card-body bg-gray videoCardBody">
																			<div class="">
																			<div class="">
																			<div class="Videos-Title">
																			<label for="Reference Id" class="form-label">Videos</label>					
																			</div>
																			<div class="row videoWidth text-center">
																			<div class="col-md-6">
																			
																			<?php if($activityDetails->activity_video1!=''){?>
																			<a href="<?=base_url(ACTIVITY_VIDEO.'/'.$activityDetails->activity_video1)?>" class="btn video-upload-button" data-fancybox="video" data-sr="1">		
																			<video class="Videomdl" style="width: 300px; height: 169px; background-color: #282828;"   >
																			<source src="<?=base_url(ACTIVITY_VIDEO.'/'.$activityDetails->activity_video1)?>">
																			</video>
																			
																			</a>
																			<i class="fa fa-edit video-edit video-upload-button" data-sr="1"></i>
																			
																			
																			<i class="fa fa-trash video-delete" video_name="activity_video1" video_no="1" video_orig_name="<?=$activityDetails->activity_video1 ?>"></i>
																			<!-- </div> -->
																			
																			<?php }else{?>
																			<a href="javascript:void(0)" title="Click to upload video" class="btn video-upload-button" data-sr="1">
																			<span></span>
																			</a>
																			<?php }?>
																			
																			</div>
																			<div class="col-md-6" title="Click to upload video">
																			<?php if($activityDetails->activity_video2!=''){?>
																			<a  title="Click to upload video" href="<?=base_url(ACTIVITY_VIDEO.'/'.$activityDetails->activity_video2)?>" class="btn video-upload-button" data-fancybox="video" data-sr="2">	
																			<video class="Videomdl" style="width: 300px; height: 169px; background-color: #282828;"   >
																			<source src="<?=base_url(ACTIVITY_VIDEO.'/'.$activityDetails->activity_video2)?>">
																			</video>
																			</a>
																			<i  title="Click to upload video" class="fa fa-edit video-edit  video-upload-button" data-sr="2"></i>
																			
																			<i class="fa fa-trash video-delete" video_name="activity_video2" video_no="2" video_orig_name="<?=$activityDetails->activity_video2 ?>"></i>
																			
																			<?php }else{?>
																			<a href="javascript:void(0)" title="Click to upload video" class="btn video-upload-button" data-sr="2">
																			<span></span>
																			</a>
																			<?php }?>
																			</div>
																			
																			</div>
																			
																			</div>
																			</div>
																			</div>
																			</div>
																			</div>
																			<?php $j=0; if(isset($activityProgressHistory) && !empty($activityProgressHistory)){ ?>
																			<div class="mt-4"  >
																			
																			<div class="card Social">
																			<div class="card-title Left-1 text-left Observation_History" style="margin-bottom: 0px;">
																			Observation History
																			</div>	
																			
																			<div class="card-body bg-gray obsvText" >
																			
																			<div class="col-lg-12 d-flex p-0">
																			<div class="remarks-history">
																			<ul id="remark-list">
																			<?php  foreach ($activityProgressHistory as $progress) {  $j++; 
																			if($j<3){ 
																			?>
																			<li class="comment clearfix" id="comment-1">
																			<div class="comment-container clearfix">
																			<div class="comment-details">
																			<div class="posted-by clearfix">
																			<h6><?=$progress->user_full_name?><span class="" title=""> (<?=$progress->user_designation?>) </span></h6>
																			<div class="user_info">
																			<span class="usermail" ><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>
																			<span class="usermail" ><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
																			
																			<span class="timeago" ><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>
																			</div>
																			</div>
																			<p> 
																			<?php if($progress->message != '' && $progress->message != null){
																			$seprater = '';
																			echo "User has ".$progress->message;
																			
																			} 
																			if($progress->remark_message != '' && $progress->remark_message != null){
																			$seprater = "User has added comment ";
																			if($progress->message != '' && $progress->message != null){
																			$seprater = " and added comment";
																			}
																			echo $seprater." - ".$progress->remark_message; 
																			} ?>
																			<br>
																			<?php if($progress->remark_document!=''){ ?>
																			<br><a href="<?=base_url(OBSERVATION_DOCUMENT."/$progress->remark_document")?>" target="_blank"><i class="fas fa-paperclip"></i> <?=$progress->remark_document?></a>
																			<?php } ?>
																			</p>
																			</div>
																			</div>
																			</li>
																			<?php } } ?>
																			<li>
																			<a style="    color: white !important;" class="btn-raised" style="cursor: pointer;">View All</a>
																			</li>
																			</ul>
																			</div>
																			</div>
																			
																			</div>												
																			</div>
																			<?php } ?>
																			
																			</div>
																			</div>
																			</div>
																			<div class="text-center">
																			<ul class="list-inline" style="margin-top: 12px;">
																			<li class="list-inline-item">
																			<input class="btn btn-primary updateActivity red-tooltip" title="Click to Update Activity" name="activity_update_submit" id="activity_update_submit" type="submit" value="Update Activity" style="margin-bottom: -20px;" />
																			</li>
																			</ul>
																			</div>
																			</div>
																			</div>
																			</div>
																			<!-- end row -->
																			
																			</div> <!-- container-fluid -->
																			</div>
																			<!-- End Page-content -->
																			
																			
																			<?php $this->load->view('common/dashfooter');?>
																			</div>
																			<!-- end main content-->
																			
																			</div>
																			
																			
																			<!-- END layout-wrapper -->
																			
																		
																			</div>
																			
																			<div class="slidebox">
																			
																			<div class="">
																			<div class="single_project_report">
																			<i class="fa fa-times"></i>
																			<div class="row">
																			<div class="col-md-12">
																			<h4 class="card-title">Observation History</h4>
																			</div>
																			<ul id="remark-list">
																			<?php  if(isset($activityProgressHistory)){ foreach ($activityProgressHistory as $progress) { ?>
																			<li class="comment clearfix" id="">
																			<div class="comment-container clearfix">
																			<div class="comment-details">
																			<div class="posted-by clearfix">
																			<div class="user_img">
																			<img src="<?=base_url('assets/public/images/dummy-user.png')?>" alt="">
																			</div>
																			<h6><?=$progress->user_full_name?> <span>(<?=$progress->user_designation?>)</span></h6>
																			<div class="user_info">
																			<span class="usermail" title=""><i class="fas fa-landmark"></i> <?=$progress->agency_name?></span>
																			
																			<span class="usermail" title=""><i class="fas fa-envelope"></i> <?=$progress->user_email?></span>
																			
																			<span class="timeago" title="<?=date('d-m-Y', strtotime($progress->created_on));?>"><i class="fas fa-calendar-alt"></i> <?=date('d-m-Y', strtotime($progress->created_on));?></span>
																			</div>
																			</div>
																			<p> 
																			
																			<!-- <php if($progress->remark_message != '' && $progress->remark_message != null){ echo "User has added comment - ".$progress->remark_message; } ?>
																			<php if($progress->message != '' && $progress->message != null){
																			
																			$seprater = '';
																			if($progress->remark_message != '' && $progress->remark_message != null){
																			$seprater = "and ";
																			echo $seprater.$progress->message;
																			}else{
																			echo "User has ".$progress->message;
																			}
																			
																			} ?> -->
																			
																			<?php if($progress->message != '' && $progress->message != null){
																			$seprater = '';
																			
																			echo "User has ".$progress->message;
																			// if($progress->remark_message != '' && $progress->remark_message != null){
																			// 	$seprater = "and ";
																			// 	echo $seprater.$progress->message;
																			// }else{
																			// 	echo "User has ".$progress->message;
																			// }
																			} 
																			if($progress->remark_message != '' && $progress->remark_message != null){
																			$seprater = "User has added comment ";
																			if($progress->message != '' && $progress->message != null){
																			$seprater = " and added comment";
																			}
																			echo $seprater." - ".$progress->remark_message; 
																			
																			} ?>
																			<br>
																			<?php if($progress->remark_document!=''){ ?>
																			<br><a href="<?=base_url(OBSERVATION_DOCUMENT."/$progress->remark_document")?>" target="_blank"><i class="fas fa-paperclip"></i> <?=$progress->remark_document?></a>
																			<?php } ?>
																			</p>
																			</div>
																			</div>
																			</li>
																			<?php } } else{ echo 'No Observation History'; } ?>
																			</ul>
																			</div>
																			</div>
																			</div>
																			
																			</div>
																			<div class="overlay" ></div>
																			
																			<!-- Activity Image Model Start-->
																			
																			<!-- Modal -->
																			<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 999999">
																			<div class="modal-dialog modal-lg">
																			<div class="modal-content">
																			
																			<div class="modal-header"  style="padding: 9px; background: #556ee5;"><div style="width: 100%; font-size: 16px; color: #fff;"><span id="activity_image_title"></span><button type="button" class="close" data-dismiss="modal" style="padding: 8px; top: 10px; left: -10px; background: #e86969; position: relative; color: #fff; opacity: 1; border-radius: 5px;">×</button></div> </div>
																			
																			<div class="modal-body overflow-auto text-center" style="width: 800px;height: 500px">
																			
																			<img id="activity_image" src="#" alt="Activity Image">
																			
																			</div>
																			<div class="modal-footer">
																			</div>
																			</div>
																			</div>
																			</div>
																			
																			
																			<div class="modal fade" id="videomodel" tabindex="-1" aria-labelledby="videomodelLabel" aria-hidden="true" style="z-index: 999999">
																			
																			<!-- <form action="<=base_url('Taskactivity/updateactivityvideo')?>" method="POST" onsubmit="return validateFormvideo()" enctype='multipart/form-data'> -->
																			<div class="modal-dialog modal-lg">
																			<div class="modal-content" style="border:none;">
																			<div class="modal-header bg-primary text-light p-2"><h5 class="text-light">Upload Video</h5>
																			<button type="button" class="close text-light" data-dismiss="modal" style="color: white !important;">×</button>
																			</div>
																			<div class="modal-body">
																			<p id="error_activity_video" class=" cal-md-12 error text-danger"></p>
																			<input type="hidden" name="project_task_activity_id" value="<?=$activityDetails->project_task_activity_id?>">
																			
																			<div id="file-input-video1-div" style="display: none;margin-top: -37px;">
																			<label class="File_Name_Upload"></label>
																			<input id="file-input-video1" name="file-input-video1" class="custom-file-input dropify" type="file" accept="video/*">
																			<span class="video_limit_msg">* Maximum video upload size is 20 MB.</span>
																			<span class="video_limit_msg"> &nbsp; Support video in mp4, mpeg, avi, mov, flv format only.</span>
																			</div>
																			
																			<div id="file-input-video2-div" style="display: none;margin-top: -37px;">
																			<label class="File_Name_Upload"></label>
																			<input id="file-input-video2" name="file-input-video2" class="custom-file-input dropify" type="file" accept="video/*">
																			<span class="video_limit_msg">* Maximum video upload size is 20 MB.</span>
																			<span class="video_limit_msg"> &nbsp; Support video in mp4, mpeg, avi, mov, flv format only.</span>
																			</div>
																			</div>
																			
																			<div class="modal-footer overflow-auto justify-content-center">
																			<img id="load_icon_video" src="<?=base_url('assets/public/loading_icon.gif');?>" class="menu-icon">
																			<button  type="button" class="btn btn-primary" name="activity_update_video" value="Save" id="update_video" style="height: 30px;"> Upload </button>
																			<button class="btn btn-light" value="Close" data-dismiss="modal" style="padding: 5px;background: white;color: #ff9f00 !important;border: 1px solid #ff9f00 !important;"> Cancel </button>
																			</div>
																			</div>
																			</div>
																			</div>
																			<!-- </form> -->
																			</div>
																			
																			
																			<!-- <div class="modal fade" id="videomodel" tabindex="-1" aria-labelledby="videomodelLabel" aria-hidden="true" style="z-index: 999999">
																			
																			
																			<form action="<=base_url('Taskactivity/updateactivityvideo')?>" method="POST" onsubmit="return validateFormvideo()" enctype='multipart/form-data'>
																			<div class="modal-dialog modal-lg">
																			<div class="modal-content">
																			<div class="modal-body overflow-auto text-center" style="">
																			
																			<button type="button" class=" btn btn-light mb-3 float-right" data-dismiss="modal">×</button>
																			<p id="error_activity_video1" class=" cal-md-12 error text-danger" style="font-size: 20px;max-width: 500px;"></p>
																			<label for="file-input-video" class="custom-file-label" style="width:100%">Upload Video file. supported .MP4, .3GP</label>
																			<input type="hidden" name="project_task_activity_id" value="<?=$activityDetails->project_task_activity_id?>">
																			
																			<input id="file-input-video" name="file-input-video" class="custom-file-input" type="file" accept="video/*" style="display: none;">
																			<p class="" id="video-info" style="display:flex; height: 400px; justify-content: center; align-items: center; color: #ddd;">
																			<i class="fa fa-info-circle fa-4x"> </i>
																			<br>
																			<span style="font-size: 18px;">&nbsp;No video Has been is Uploaded.</span>
																			</p>
																			<video id="video"  controls="" style="display: none; width: 100%" ></video>
																			
																			</div>
																			<div class="modal-footer overflow-auto text-center" style="">
																			<button class="btn btn-primary save-video" value="Cencel" data-dismiss="modal"> Cencel </button>
																			<button class="btn btn-primary save-video" type="submit" name="activity_update_video" value="Save" id="update_video"> Save </button>
																			</div>
																			
																			</div>
																			</div>
																			</form>
																			</div> -->
																			
																			<!-- Activity Image Model End-->
																				<!-- JAVASCRIPT -->
																			<?php $this->load->view('common/dashfoot');?>
																			<script async src="<?=base_url('assets/public/js/jquery.fancybox.min.js');?>"></script>
																			<!-- Summernote js -->
																			<script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
																			
																			<!-- bhavika 28-12-20 -->
																			
																			<script>

																				$(document).ready(function(){ $('.dropify').dropify(); });
																			
																			
																			/*function checkValue(e){
																			
																			var message = '';
																			var activity_progress = $('#activity_progress').val();
																			
																			if ( activity_progress == 0) {
																			message = 'Not Started';
																			
																			} else if (activity_progress >= 1 &&  activity_progress <= 99) {
																			
																			message = 'Work in Progress';
																			
																			} else {
																			message = 'Completed';
																			}
																			
																			$(".activity_status").html(message);									
																			
																			}*/
																			
																			$(document).on("change", ".cost_allocated, .expenditure_incurred", function(){
																				var cost_allocated = parseFloat($('#cost_allocated').val());
																				var expenditure_incurred = parseFloat($('#expenditure_incurred').val());
																				if((cost_allocated < expenditure_incurred) || ($('#cost_allocated').val() == '' && $('#expenditure_incurred').val()!='')){
																					$('#warning_expenditure_incurred').html('Fund Spent is more than the Approved Fund');
																				}
																				else{
																					$('#warning_expenditure_incurred').html('');
																				}
																			});
																			
																			$("#update_video").show();
																			$("#load_icon_video").hide();
																			$("#update_video").click(function(){
																				if($("#file-input-video1")[0].files.length==0 && $("#file-input-video2")[0].files.length==0){
																					$('#error_activity_video').html('Please attach a video');
																					// $("#file-input-video1").val('');
																					return false;
																				}else{
																					$('#error_activity_video').html('');
																				}
																				if($("#file-input-video1")[0].files.length!=0){ 
																					var extcat_activity_video1 = $("#file-input-video1")[0].files[0].type; 
																					if($.inArray(extcat_activity_video1,['video/ogg','video/ogv','video/avi','video/mpeg','video/mov','video/wmv','video/flv','video/mp4','video/mp3']) == -1){
																						$('#error_activity_video').html('Video format not supported. Please upload video in mp4, mpeg, avi, mov, flv format only.');  
																						// $("#file-input-video1").val('');/
																						return false; 
																					}else{
																						$('#error_activity_video').html('');
																					}
																					var video_size1=parseFloat($("#file-input-video1")[0].files[0].size / 1024).toFixed(2);
																					if(video_size1 > 20480){
																						$('#error_activity_video').html('Please upload video having size less than 20 MB');
																						// $("#file-input-video1").val('') ;
																						return false;
																					}else{
																						$('#error_activity_video').html('');
																					}
																				}
																				if($("#file-input-video2")[0].files.length!=0){ 
																					var extcat_activity_video2 = $("#file-input-video2")[0].files[0].type; 
																					if($.inArray(extcat_activity_video2,['video/ogg','video/ogv','video/avi','video/mpeg','video/mov','video/wmv','video/flv','video/mp4','video/mp3']) == -1){
																						$('#error_activity_video').html('Please attach video in ogg, ogv, avi, mpeg, mov, wmv,flv, mp4, mp3 format only');  
																						// $("#file-input-video2").val('');
																						return false; 
																					}else{
																						$('#error_activity_video').html('');
																					}
																					var video_size2=parseFloat($("#file-input-video2")[0].files[0].size / 1024).toFixed(2);
																					if(video_size2 > 20480){
																						$('#error_activity_video').html('Please attach video below 20 MB');
																						// $("#file-input-video2").val('') ;
																						return false;
																					}else{
																						$('#error_activity_video').html('');
																					}
																				}
																				var form_data = new FormData();
																				if($("#file-input-video1")[0].files.length!=0){
																					form_data.append('file-input-video1',$('#file-input-video1')[0].files[0]);
																				}
																				if($("#file-input-video2")[0].files.length!=0){
																					form_data.append('file-input-video2',$('#file-input-video2')[0].files[0]);
																				}
																				form_data.append('project_task_activity_id','<?=$activityDetails->project_task_activity_id?>');
																				form_data.append('activity_update_video',$("#update_video").val());
																				console.log(form_data);
																				
																				$("#update_video").hide();
																				$("#load_icon_video").show();
																				$.ajax({
																					url         : '<?=base_url("taskactivity/updateactivityvideo");?>',   
																					dataType    : 'text', 
																					mimeType: "multipart/form-data",																					
																					cache       : false,
																					contentType : false,
																					processData : false,
																					data        : form_data,                         
																					type        : 'POST',
																					success     : function(output){
																						// console.log('succccccccc');
																						// return false;
																						var res=JSON.parse(output);
																						// loader(0);
																						if(res.status==1){
																							swal({title : res.message, html : '',type: 'success'}).then((result) => {
																								if (result.value) {
																									window.location.href="";
																								}
																							})
																						}else{
																							swal({title : res.message, html : '', type: 'warning' }).then((result) => {
																								if (result.value) {
																									$("#load_icon_video").hide();
																									$("#update_video").show();
																								}
																							})
																						}
																						$('#videomodel').modal('toggle');
																					
																					},
																					error:function(output){
																						// console.log(output);
																						// $("#load_icon_video").hide();
																						// $("#update_video").show();
																					}	
																				
																				});
																				// $(".Videomdl").click(function(){
																					// $('#videomodel').modal('hide');
																				// });
																			});
																			
																			
																			
																			
																			
																			
																			
																			
																			
																			function validateForm(){
																			
																			var task_start_date = '<?=date('d-m-Y', strtotime($task->task_start_date))?>';
																			var task_start_date1 = task_start_date.split('-');
																			var task_start_date_timestamp = new Date(task_start_date1[2], parseInt(task_start_date1[1], 10) - 1,  task_start_date1[0]).getTime();
																			
																			var task_end_date = '<?=date('d-m-Y', strtotime($task->task_end_date))?>';
																			var task_end_date1 = task_end_date.split('-');
																			var task_end_date_timestamp = new Date(task_end_date1[2], parseInt(task_end_date1[1], 10) - 1,  task_end_date1[0]).getTime();
																			
																			var activity_start_date = $('#activity_start_date').val();
																			var activity_start_date1 = activity_start_date.split('-');
																			var activity_start_date_timestamp = new Date(activity_start_date1[2], parseInt(activity_start_date1[1], 10) - 1,  activity_start_date1[0]).getTime();
																			
																			var activity_end_date = $('#activity_end_date').val();
																			var activity_end_date1 = activity_end_date.split('-');
																			var activity_end_date_timestamp = new Date(activity_end_date1[2], parseInt(activity_end_date1[1], 10) - 1,  activity_end_date1[0]).getTime();
																			
																			
																			var activity_title = $('#activity_title').val();
																			var activity_progress = $('#activity_progress').val();
																			var remark_document = $('#remark_document').val();
																			var remark_message = $('#remark_message').val();
																			var remark_document =  $('input[name=remark_document]').val();
																			var extcat_remark_document = remark_document.split('.').pop();
																			
																			//var old_activity_image1 = $('#old_activity_image1').val();
																			var activity_image1 =  $('input[name=activity_image1]').val();
																			var extcat_activity_image1 = activity_image1.split('.').pop();
																			
																			var activity_image2 =  $('input[name=activity_image2]').val();
																			var extcat_activity_image2 = activity_image2.split('.').pop(); 
																			
																			var activity_image3 =  $('input[name=activity_image3]').val();
																			var extcat_activity_image3 = activity_image3.split('.').pop();
																			
																			var activity_image4 =  $('input[name=activity_image4]').val();
																			var extcat_activity_image4 = activity_image4.split('.').pop();
																			
																			var activity_image5 =  $('input[name=activity_image5]').val();
																			var extcat_activity_image5 = activity_image5.split('.').pop();  
																			
																			
																			if(activity_title == ''){
																			$('#error_activity_title').html('Please enter activity name');
																			$('html,body').animate({scrollTop: $("#activity_title").offset().top - 190},'slow');
																			return false;
																			}
																			else{
																			$('#error_activity_title').html('');
																			}
																			
																			if(activity_progress!='' && activity_progress>100){
																			$('#error_activity_progress').html('You can not enter progress greater than 100%');
																			$('html,body').animate({scrollTop: $("#activity_progress").offset().top - 190},'slow');
																			
																			return false;
																			}
																			else{
																			$('#error_activity_progress').html('');
																			}

																			var lastUpdatedProgress = $('#activity_progress').attr('data-lastprogress');

									var actual_start_date = $('#actual_start_date').val();
									if(lastUpdatedProgress==0 && activity_progress > 0){
										if(actual_start_date==''){
											$("#error_actual_start_date").text('Please select Actual Activity Start Date from Calendar');
											return false;
										}else{
											$("#error_actual_start_date").text('');
										}
									}

									var activity_completed_on = $('#activity_completed_on').val();
									if(activity_progress==100){
										if(activity_completed_on==''){
											$("#error_activity_completed_on").text('Please select Actual Activity Completion Date from Calendar');
											return false;
										}else{
											$("#error_activity_completed_on").text('');
										}
									}
																			
																			var cost_allocated = parseFloat($('#cost_allocated').val());
																			var allowCostAllocated = parseFloat($('#allowCostAllocated').val());
																			if(cost_allocated>0 && cost_allocated>allowCostAllocated){
																			$('#error_cost_allocated').html('Approved Fund should be less than equal to Suvidha Centre budgeted Cost ');
																			$('html,body').animate({scrollTop: $("#activity_title").offset().top - 190},'slow');
																			return false;
																			}
																			else{
																			$('#error_cost_allocated').html('');
																			}
																			
																			if(activity_start_date!='' && activity_end_date!=''){ 
																			//alert('test1');
																			if((activity_start_date_timestamp< task_start_date_timestamp) || (activity_end_date_timestamp> task_end_date_timestamp)){
																			//alert('test');
																			$('#error_activity_start_date').show();
																			$('#error_activity_start_date').html('Please enter date between '+task_start_date+' and '+task_end_date);
																			$('html,body').animate({scrollTop: $("#error_activity_start_date").offset().top - 190},'slow');
																			return false;
																			}
																			else{
																			$('#error_activity_start_date').html('');
																			}
																			
																			}
																			
																			if(activity_image1!=''){
																			var image_size=parseFloat($("#imageUpload1")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_activity_image1').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_activity_image1').html('');
																			}
																			
																			if($.inArray(extcat_activity_image1,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
																			$('#error_activity_image1').html('Please attach document in png, jpg, jpeg format only');     
																			return false; 
																			}
																			else{
																			$('#error_activity_image1').html('');
																			}
																			
																			}
																			
																			if(activity_image2!=''){
																			var image_size=parseFloat($("#imageUpload2")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_activity_image2').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_activity_image2').html('');
																			}
																			
																			if($.inArray(extcat_activity_image2,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
																			$('#error_activity_image2').html('Please attach document in png, jpg, jpeg format only');     
																			return false; 
																			}
																			else{
																			$('#error_activity_image2').html('');
																			}
																			
																			}
																			
																			if(activity_image3!=''){
																			var image_size=parseFloat($("#imageUpload3")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_activity_image3').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_activity_image3').html('');
																			}
																			
																			if($.inArray(extcat_activity_image3,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
																			$('#error_activity_image3').html('Please attach document in png, jpg, jpeg format only');     
																			return false; 
																			}
																			else{
																			$('#error_activity_image3').html('');
																			}
																			
																			}
																			
																			if(activity_image4!=''){
																			var image_size=parseFloat($("#imageUpload4")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_activity_image4').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_activity_image4').html('');
																			}
																			
																			if($.inArray(extcat_activity_image4,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
																			$('#error_activity_image4').html('Please attach document in png, jpg, jpeg format only');     
																			return false; 
																			}
																			else{
																			$('#error_activity_image4').html('');
																			}
																			
																			}
																			
																			if(activity_image5!=''){
																			var image_size=parseFloat($("#imageUpload5")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_activity_image5').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_activity_image5').html('');
																			}
																			
																			if($.inArray(extcat_activity_image5,['png','PNG','jpg','JPG','jpeg','JPEG']) == -1){
																			$('#error_activity_image5').html('Please attach document in png, jpg, jpeg format only');     
																			return false; 
																			}
																			else{
																			$('#error_activity_image5').html('');
																			}
																			
																			}
																			
																			if(remark_document!='' && remark_message==''){
																			
																			$('#error_remark_message').html('Please enter remarks');
																			$('html,body').animate({scrollTop: $("#remark_message").offset().top - 190},'slow');
																			// alert('hi');
																			return false;
																			}
																			else{
																			$('#error_remark_message').html('');
																			}
																			
																			if(remark_document!=''){
																			var image_size=parseFloat($("#remark_document")[0].files[0].size / 1024).toFixed(2);
																			if(image_size > 20480){
																			$('#error_remark_document').html('Please attach document below 20 MB');
																			return false;
																			}
																			else{
																			$('#error_remark_document').html('');
																			}
																			
																			if($.inArray(extcat_remark_document,['pdf','png','PNG','jpg','JPG','jpeg','JPEG','doc','DOC','docx','DOCX', 'xlsx', 'XLSX', 'xls', 'XLS']) == -1){
																			$('#error_remark_document').html('Please attach document in  jpeg, png, pdf, docx and xlsx format only');     
																			return false; 
																			}
																			else{
																			$('#error_remark_document').html('');
																			}
																			
																			}
																			
																			
																			}
																			
																			
																			
																			
																			</script>
																			
																			
																			
																			
																			<script>
																			function readURL(input,a) {
																			console.log(a);
																			if (input.files && input.files[0]) {
																			var reader = new FileReader();
																			reader.onload = function(e) {
																			console.log(a);
																			$('.imgprw-'+a).attr('src', e.target.result);
																			}
																			reader.readAsDataURL(input.files[0]);
																			}
																			}
																			$(".img-input").change(function() {
																			var a=$(this).attr('data-currentelm');
																			readURL(this,a);
																			});
																			</script>
																			
																			<script>
																			//I added event handler for the file upload control to access the files properties.
																			document.addEventListener("DOMContentLoaded", init, false);
																			
																			//To save an array of attachments
																			var AttachmentArray = [];
																			
																			//counter for attachment array
																			var arrCounter = 0;
																			
																			//to make sure the error message for number of files will be shown only one time.
																			var filesCounterAlertStatus = false;
																			
																			//un ordered list to keep attachments thumbnails
																			var ul = document.createElement("ul");
																			ul.className = "thumb-Images";
																			ul.id = "imgList";
																			
																			function init() {
																			//add javascript handlers for the file upload event
																			document
																			.querySelector("#files")
																			.addEventListener("change", handleFileSelect, false);
																			}
																			
																			//the handler for file upload event
																			function handleFileSelect(e) {
																			//to make sure the user select file/files
																			if (!e.target.files) return;
																			
																			//To obtaine a File reference
																			var files = e.target.files;
																			
																			// Loop through the FileList and then to render image files as thumbnails.
																			for (var i = 0, f; (f = files[i]); i++) {
																			//instantiate a FileReader object to read its contents into memory
																			var fileReader = new FileReader();
																			
																			// Closure to capture the file information and apply validation.
																			fileReader.onload = (function(readerEvt) {
																			return function(e) {
																			//Apply the validation rules for attachments upload
																			ApplyFileValidationRules(readerEvt);
																			
																			//Render attachments thumbnails.
																			RenderThumbnail(e, readerEvt);
																			
																			//Fill the array of attachment
																			FillAttachmentArray(e, readerEvt);
																			};
																			})(f);
																			
																			// Read in the image file as a data URL.
																			// readAsDataURL: The result property will contain the file/blob's data encoded as a data URL.
																			// More info about Data URI scheme https://en.wikipedia.org/wiki/Data_URI_scheme
																			fileReader.readAsDataURL(f);
																			}
																			document
																			.getElementById("files")
																			.addEventListener("change", handleFileSelect, false);
																			}
																			
																			//To remove attachment once user click on x button
																			jQuery(function($) {
																			$("div").on("click", ".img-wrap .close", function() {
																			var id = $(this)
																			.closest(".img-wrap")
																			.find("img")
																			.data("id");
																			
																			//to remove the deleted item from array
																			var elementPos = AttachmentArray.map(function(x) {
																			return x.FileName;
																			}).indexOf(id);
																			if (elementPos !== -1) {
																			AttachmentArray.splice(elementPos, 1);
																			}
																			
																			//to remove image tag
																			$(this)
																			.parent()
																			.find("img")
																			.not()
																			.remove();
																			
																			//to remove div tag that contain the image
																			$(this)
																			.parent()
																			.find("div")
																			.not()
																			.remove();
																			
																			//to remove div tag that contain caption name
																			$(this)
																			.parent()
																			.parent()
																			.find("div")
																			.not()
																			.remove();
																			
																			//to remove li tag
																			var lis = document.querySelectorAll("#imgList li");
																			for (var i = 0; (li = lis[i]); i++) {
																			if (li.innerHTML == "") {
																			li.parentNode.removeChild(li);
																			}
																			}
																			});
																			});
																			
																			//Apply the validation rules for attachments upload
																			function ApplyFileValidationRules(readerEvt) {
																			//To check file type according to upload conditions
																			if (CheckFileType(readerEvt.type) == false) {
																			alert(
																			"The file (" +
																			readerEvt.name +
																			") does not match the upload conditions, You can only upload jpg/png/gif files"
																			);
																			e.preventDefault();
																			return;
																			}
																			
																			//To check file Size according to upload conditions
																			if (CheckFileSize(readerEvt.size) == false) {
																			alert(
																			"The file (" +
																			readerEvt.name +
																			") does not match the upload conditions, The maximum file size for uploads should not exceed 300 KB"
																			);
																			e.preventDefault();
																			return;
																			}
																			
																			//To check files count according to upload conditions
																			if (CheckFilesCount(AttachmentArray) == false) {
																			if (!filesCounterAlertStatus) {
																			filesCounterAlertStatus = true;
																			alert(
																			"You have added more than 5 files. According to upload conditions you can upload 5 files maximum"
																			);
																			}
																			e.preventDefault();
																			return;
																			}
																			}
																			
																			//To check file type according to upload conditions
																			function CheckFileType(fileType) {
																			if (fileType == "image/jpeg") {
																			return true;
																			} else if (fileType == "image/png") {
																			return true;
																			} else if (fileType == "image/gif") {
																			return true;
																			} else {
																			return false;
																			}
																			return true;
																			}
																			
																			//To check file Size according to upload conditions
																			function CheckFileSize(fileSize) {
																			if (fileSize < 300000) {
																			return true;
																			} else {
																			return false;
																			}
																			return true;
																			}
																			
																			//To check files count according to upload conditions
																			function CheckFilesCount(AttachmentArray) {
																			//Since AttachmentArray.length return the next available index in the array,
																			//I have used the loop to get the real length
																			var len = 0;
																			for (var i = 0; i < AttachmentArray.length; i++) {
																			if (AttachmentArray[i] !== undefined) {
																			len++;
																			}
																			}
																			//To check the length does not exceed 5 files maximum
																			if (len > 4) {
																			return false;
																			} else {
																			return true;
																			}
																			}
																			
																			//Render attachments thumbnails.
																			function RenderThumbnail(e, readerEvt) {
																			var li = document.createElement("li");
																			ul.appendChild(li);
																			li.innerHTML = [
																			'<div class="img-wrap"> <span class="close">&times;</span>' +
																			'<img class="thumb" src="',
																			e.target.result,
																			'" title="',
																			escape(readerEvt.name),
																			'" data-id="',
																			readerEvt.name,
																			'"/>' + "</div>"
																			].join("");
																			
																			var div = document.createElement("div");
																			div.className = "FileNameCaptionStyle";
																			li.appendChild(div);
																			div.innerHTML = [readerEvt.name].join("");
																			document.getElementById("Filelist").insertBefore(ul, null);
																			}
																			
																			//Fill the array of attachment
																			function FillAttachmentArray(e, readerEvt) {
																			AttachmentArray[arrCounter] = {
																			AttachmentType: 1,
																			ObjectType: 1,
																			FileName: readerEvt.name,
																			FileDescription: "Attachment",
																			NoteText: "",
																			MimeType: readerEvt.type,
																			Content: e.target.result.split("base64,")[1],
																			FileSizeInBytes: readerEvt.size
																			};
																			arrCounter = arrCounter + 1;
																			}
																			
																			</script>
																			
																			<script>
																			$('.activity_doc').dropify({
																			messages: {
																			'default': 'Click here to upload Document',
																			'replace': 'Click here to replace',
																			}
																			});
																			$('[data-fancybox="photo-gallery"]').fancybox({})
																			</script>
																			<script>
																			
																			$(document).on('click', '#button', function(){        
																			$('.box').toggleClass('boxopen');
																			$('.dark-overlay').toggle();
																			});
																			
																			
																			$(document).on('click', '.dark-overlay', function(){        
																			$('.dark-overlay').hide();
																			$('.box').removeClass('boxopen');
																			});
																			</script>
																			
																			<script type="text/javascript">
																			$( document ).ready(function() {
																			
																			$('.btn-raised').on('click', function() {
																			$('.slidebox, .overlay, .fa-times').addClass('active');
																			console.log('hit');
																			});
																			$('.overlay, .fa-times').on('click', function() {
																			$('.slidebox, .overlay, .fa-times').removeClass('active');
																			});
																			});
																			
																			$('#activity_ref_id').keyup(function(){
																			var activity_ref_id = $('#activity_ref_id').val();
																			var project_task_activity_id = '<?=$activityDetails->project_task_activity_id?>';
																			if (activity_ref_id != '') {
																			$.ajax({
																			type:'post',
																			url:'<?=base_url('taskactivity/check_unique_activity_ref_id');?>',
																			data:{activity_ref_id:activity_ref_id,project_task_activity_id:project_task_activity_id},
																			success: function(data){
																			if (data == 1) {
																			$('#error_activity_ref_id').html("Reference id is alredy exist");
																			$(':input[type="submit"]').prop('disabled', true);
																			}
																			else{
																			$('#error_activity_ref_id').html("");
																			$(':input[type="submit"]').prop('disabled', false);
																			}
																			}
																			})
																			
																			}
																			
																			});
																			$(document).on("blur", "#activity_progress", function(){
																			var min = parseFloat($(this).attr('min'));
																			var current = parseFloat($('#activity_progress').val());
																			var permission = '<?=userPermission('decrease_progress')?>';
																			//console.log(permission, current, min);
																			if(!permission && current<min){
																			//console.log(permission, current, min);
																			$('#activity_progress').val(min);
																			$('#error_activity_progress').html('You can not decrease the progress');
																			//swal("","You can not decrease the progress.");
																			}
																			else{
																			$('#error_activity_progress').html('');
																			}
																			})
																			
																			
																			
																			$(document).on("click", ".activity_image", function(e){
																			var img_src = $(this).attr('href');
																			var image_title = $(this).text();
																			$("#activity_image_title").text(image_title);
																			$("#activity_image").attr('src',img_src);
																			
																			});
																			
																			$(document).on("click", ".video-delete", function(e){
																			// alert($(this).attr('video_name'));
																			// 	alert($(this).attr('video_no'));
																			// 	alert($(this).attr('video_orig_name'));
																			// 	alert('id is== <?=$activityDetails->project_task_activity_id?>');
																			// 	return false;
																			var video_name = $(this).attr('video_name');	
																			var video_no = $(this).attr('video_no');
																			var video_orig_name = $(this).attr('video_orig_name');
																			var project_task_activity_id = '<?=$activityDetails->project_task_activity_id?>';
																			swal({
																			title: 'Are you sure you want to delete?',
																			text: "",
																			type: 'warning',
																			showCancelButton: true,
																			confirmButtonColor: '#d33',
																			cancelButtonColor: '#3085d6',
																			confirmButtonText: 'Delete'
																			}).then((result) => {
																			if (result.value) {
																			$.ajax({
																			url: '<?=base_url('taskactivity/delete_video');?>',
																			type: 'POST',
																			data: {project_task_activity_id:project_task_activity_id,video_name:video_name,video_no:video_no,video_orig_name:video_orig_name},
																			success: function (response) {
																			var res = JSON.parse(response);
																			if(res.status==1){
																			/*swal('', res.message, 'success')
																			location.reload();*/
																			swal({
																			title : res.message,
																			html : '',
																			type: 'success'
																			}).then((result) => {
																			if (result.value) {
																			location.reload()
																			}
																			})
																			}else{
																			swal("",res.message);
																			}
																			}
																			});
																			}
																			})
																			});
																			
																			
																			$(document).on("click", ".avatar-delete", function(e){
																			var image_name = $(this).attr('image_name');	
																			var image_no = $(this).attr('image_no');
																			var image_orig_name = $(this).attr('image_orig_name');
																			var project_task_activity_id = '<?=$activityDetails->project_task_activity_id?>';
																			swal({
																			title: 'Are you sure you want to delete?',
																			text: "",
																			type: 'warning',
																			showCancelButton: true,
																			confirmButtonColor: '#d33',
																			cancelButtonColor: '#3085d6',
																			confirmButtonText: 'Delete'
																			}).then((result) => {
																			if (result.value) {
																			$.ajax({
																			url: '<?=base_url('taskactivity/delete_image');?>',
																			type: 'POST',
																			data: {project_task_activity_id:project_task_activity_id,image_name:image_name,image_no:image_no,image_orig_name:image_orig_name},
																			success: function (response) {
																			var res = JSON.parse(response);
																			if(res.status==1){
																			/*swal('', res.message, 'success')
																			location.reload();*/
																			swal({
																			title : res.message,
																			html : '',
																			type: 'success'
																			}).then((result) => {
																			if (result.value) {
																			location.reload()
																			}
																			})
																			}else{
																			swal("",res.message);
																			}
																			}
																			});
																			}
																			})
																			})
																			
																			
																			$(".fancybox").fancybox({
																			aspectRatio : true,
																			'type' : 'image',
																			buttons: [
																			"slideShow",
																			"thumbs",
																			"zoom",
																			"fullScreen",
																			"close"
																			]
																			});
																			
																			// video element Js
																			
																			
																			</script> 
																			
																			<script>
																			var currentActiveVideoBtn = '';
																			var sourceData = '';
																			var sr = '';
																			$(document).on('click', '.video-upload-button', function(){
																			sourceData = '';
																			
																			$('#videomodel').modal('show');
																			$('#file-input-video1').val('');
																			$('#file-input-video2').val('');
																			$('#error_activity_video').html('');
																			if($('#video').html() && $(this).attr('data-sr')==sr){
																			$('#video-info').css('display', 'none');
																			$('#video').css('display', 'block');
																			}else{
																			$('#video-info').css('display', 'block');
																			$('#video').html('');
																			$('#video').css('display', 'none');
																			}
																			sr = $(this).attr('data-sr');
																			if(sr==1){
																			$('#file-input-video1-div').css('display','block');
																			$('#file-input-video2-div').css('display','none');
																			}else{
																			$('#file-input-video2-div').css('display','block');
																			$('#file-input-video1-div').css('display','none');
																			}
																			
																			currentActiveVideoBtn = $(this);
																			
																			console.log(sr);
																			});
																			
																			$(document).on('change', '#file-input-video', function(){
																			var files = this.files;
																			var value = $(this).val();
																			console.log(1);
																			playvideo(files, value);
																			});
																			function playvideo(files, val){
																			console.log(2);
																			var reader = new FileReader();
																			var result = reader.readAsDataURL(files[0]);
																			var getSourceData = new Promise(function(resolve, reject){
																			return reader.onload = function (e) {
																			sourceData = e.target.result;
																			console.log(3);
																			resolve(sourceData);
																			};
																			})
																			getSourceData.then(function(value) { 
																			// console.log(value);
																			// console.log(4);
																			// $('#video-info').css('display', 'none');
																			// $('#video').html('');
																			// $('#video').html('<source data-val="'+val+'" src="'+value+'">');
																			// $('#video').css('display', 'block');
																			
																			});
																			}
																			$(document).on('click', '.save-video', function () {
																			
																			currentActiveVideoBtn.html('<video style="width: 300px" controls id="sr'+sr+'" autoplay><source src="'+sourceData+'"></video>');
																			currentActiveVideoBtn.attr('href', '#sr'+sr );
																			currentActiveVideoBtn.attr('data-fancybox','video-gallery' );
																			});
																			
																			
																			
																			
																			// 	const input = document.getElementById('file-input-video');
																			// 	const video = document.getElementById('video');
																			// 	const videoSource = document.createElement('source');
																			// 	const videoInfo = document.getElementById('video-info');
																			
																			// 	input.addEventListener('change', function() {
																			// 	  const files = this.files || [];
																			// 	  if (!files.length) return;
																			// 	  const reader = new FileReader();
																			// 	  reader.onload = function (e) {
																			// 	  	videoInfo.style.display="none";
																			// 	  	video.style.display="block";
																			// 	    videoSource.setAttribute('src', e.target.result);
																			// 	    video.appendChild(videoSource);
																			// 	    video.load();
																			// 	    //video.play();
																			// 	  };
																			// 	  reader.onprogress = function (e) {
																			// 	    console.log('progress: ', Math.round((e.loaded * 100) / e.total));
																			// 	  };
																			// 	  reader.readAsDataURL(files[0]);
																			// 	});
																			
																			var fileName = "Upload Video file. supported .MP4, .3GP ";
																			$(".custom-file-input").on("change", function() {
																			fileName = $(this).val().split("\\").pop();
																			$(this).siblings(".custom-file-label").addClass("selected").html(fileName);
																			
																			
																			});
																			
																			// $(document).on('click','.save-video', function(){
																			// // alert(fileName);
																			// $('[data-target = "#videomodel"] span').html('<i class="fa fa-eye"></i> &nbsp '+ fileName );
																			// $('[data-target = "#videomodel"] span').attr('title', 'View uploaded video');
																			
																			// })
																			
																			$(document).on("keypress",".decimal", function(event){
																			var $this = $(this);
																			if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
																			((event.which < 48 || event.which > 57) &&
																			(event.which != 0 && event.which != 8))) {
																			event.preventDefault();
																			}
																			
																			var text = $(this).val();
																			if ((event.which == 46) && (text.indexOf('.') == -1)) {
																			setTimeout(function() {
																			if ($this.val().substring($this.val().indexOf('.')).length > 6) {
																			$this.val($this.val().substring(0, $this.val().indexOf('.') + 20));
																			}
																			}, 1);
																			}
																			
																			if ((text.indexOf('.') != -1) &&
																			(text.substring(text.indexOf('.')).length > 2) &&
																			(event.which != 0 && event.which != 8) &&
																			($(this)[0].selectionStart >= text.length - 2)) {
																			event.preventDefault();
																			}
																			});
																			
																			</script>
																			<script>
																			$('#remark_document').change(function() {
																			var file = $('#remark_document')[0].files[0].name;
																			$('#File_Name_Upload').text(file);
																			});
																			$('#file-input-video1').change(function() {
																			var file = $('#file-input-video1')[0].files[0].name;
																			$('#File_Name_Upload').text(file);
																			});
																			
																			</script>
																			<script>
																			$(document).ready( function() {
																			$(".dropify-message p").text("Click or drag and drop a file here");
																			});
																			$('.dropify').dropify();
																			
																			</script>
																			<script>
    $(document).ready(function(){
        
    $(".dropify-message .file-icon p").text("Click here to upload file");
        
    });
	$(document).on('blur','#activity_progress',function(){
		var progrssValue = $(this).val();
		if(progrssValue==100){
			$('#finalCompletionDate').show();
		}else{
			$('#finalCompletionDate').hide();
		}
	})
	

</script>
</body>
</html>
																																						