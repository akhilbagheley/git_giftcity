<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Document Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->

    <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.carousel.min.css');?>" />
    <link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/owl.theme.default.min.css');?>" />
    <link rel="stylesheet" href="<?=base_url('assets/public/css/jquery.fancybox.min.css');?>" />
    <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
    <?php $this->load->view('common/dashhead');?>
    <?php $this->load->view('common/dashheader');?>
   
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="<?=base_url('assets/public/css/select2.min.css');?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dfms.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/datamgt.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/lightbox.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/css/dropify.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-lightbox/0.2.12/slick-lightbox.css">


    <style>
        html{
            overflow-x:hidden;
        }
        h3.dmstitle {
            background: #f8f8fb !important;
            width: 32%;
            margin: 0 auto;
            z-index: 111111 !important;
        }

        button.btn.btn-primary {
            background: var(--primary-color) !important;
            border: none;
        }

        h5 {
            color: black !important;
        }

        .SecondRowofRightDms .dropify-wrapper .dropify-clear {
            top: 5px;
            left: 0px;
            right: 0px;
            padding: 0px;
            font-size: 10px;
            width: 77%;
            margin: 0 auto;
            text-transform: none;
        }

        .SecondRowofRightDms .dropify-wrapper .dropify-preview {
            padding: 0px;
        }

        .select2-container {
            width: 100% !important;
        }

        span.select2-dropdown.select2-dropdown--above {
            z-index: 99999 !important;
        }

        span.select2-dropdown.select2-dropdown--below {
            z-index: 999999;
            width: 200px !important;
        }

        .slidebox-filter12p .select2-container--default .select2-selection--multiple {
            margin-bottom: 10px;
            height: 121px !important;
            line-height: 28px;
            padding-left: 7px;
            max-height: 100%;
            overflow-y: auto;
        }

        .slidebox-filter12p .select2-container--default .select2-selection--multiple .select2-selection__rendered li {
            font-size: 10px;
            line-height: 21px;
        }

        .rod-doctype h3 {
            height: auto;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 14px;
            font-size: 10px;
            color: #000;
            position: relative;
            margin-bottom: 0px;
            border-radius: 6px;
            padding: 7px;
            padding-left: 4px;
            padding-right: 14px;
            border: 1px solid #afafaf;
            word-break: break-all;
            margin-bottom: 11px;
        }

        .rod-doctype {
            margin: 0px;
            margin-top: 11px;
        }

        .rod-doctype .col-lg-4 {
            padding-right: 0px;
        }

        .rod-doctype .ImageOfPdf {
            right: -6px;
            top: -3px;
        }

        .rod-doctype .ImageOfPdf img {
            width: 20px;
            height: 20px;
        }

        .carousel-doctype .ImageOfPdf img {
            width: 20px;
            height: 20px;

        }

        .carousel-doctype h3 {
            padding-right: 11px;
            font-size: 9px;
            line-height: 11px;
        }

        .card-header.Mainheading {
            width: auto;
        }

        .rod-doctype .col-12:nth-child(n+7) {
            display: none;
        }

        .sameheightcol .card {
            height: 260px;
        }

        .InnerslideDocType img {
            width: 100%;
        }

        .nodatafound p {
            color: black;
            text-align: center;
            margin-bottom: 0px;
        }

        .nodatafound {
            text-align: center;
            width: 203px;
            padding: 4px;
            border-radius: 6px;
            margin: 0 auto;
        }

        span.select2-selection.select2-selection--multiple {
            box-shadow: none !important;
            border-radius: 5px !important;
            margin-bottom: 0px;
            margin-left: 51px;
            width: 195px !important;
        }

        .nodatafound img {
            width: 136px;
            margin: 0 auto;
            text-align: center;
        }

        /*.sameheightcol .newCardAjax {
            height: auto;
            }*/
        .sameheightcol .newCardAjax {
            height: 202px;
        }

        .newCardAjax .docforalll {
            padding-bottom: 0px;
        }

        .newCardAjax .videosAndMaps {
            padding-bottom: 0px;
        }

        .setItHeight {
            min-height: 176px;
        }

        hr.Projecthr {
            border: 1px solid var(--secondry-color);
            width: 106%;
            margin-left: -5px;
            margin-top: -30px;
            position: relative;
            top: 29px;
            z-index: -1;
        }

        .slidebox-filter12p .select2-container--default .select2-selection--multiple .select2-selection__rendered li {
            color: #fff;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
            color:#fff!important
        }
        .select2-container--default .select2-search--inline .select2-search__field {
            background: transparent !important;
        }

        body .single_project_report input.form-control {
            box-shadow: none !important;
        }

        i.fa.fa-file-text {
            font-size: 16px !important;
            color: #ffffff;
        }

        i.fa.fa-file-image-o {
            font-size: 20px;
            color: black;
        }

        body[data-layout=horizontal] .page-content {
            padding-bottom: 0px;
        }

        .sameheightcol .card {
            margin-bottom: 0px;
        }

        .secondrow {
            margin-top: 11px;
        }

        .box {
            top: 177px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: black;
            padding-right: 7px;
        }

        #saveImage {
            /* background: var(--secondry-color); */
            padding: 0px 9px;
            width: 100%;
            height: 30px;
            float: right !important;
        }

        .select2-results__option {
            padding-right: 20px;
            vertical-align: middle;
            font-size: 11px !important;
            padding: 3px !important;
        }

        .select2-container--default .select2-results>.select2-results__options {
            max-height: 200px;
            overflow-y: auto;
            max-width: 200px !important;
        }

        span.select2-dropdown.select2-dropdown--above {
            width: 200px !important;
            position: relative;
            left: 44px;
        }

        #pure-date {
            padding: 2px !important;
            border-radius: 21px;
            height: 27px;
            font-size: 10px !important;
        }

        #from-date {
            padding: 5px !important;
            border-radius: 21px;
            height: 27px;
            font-size: 10px !important;

        }



        .modal-backdrop {
            position: relative !important;
        }

        #pdf_modal .classDoc {
            content: "";
            background: #323639;
            height: 50px;
            position: absolute;
            top: 2px;
            border: none;
            z-index: 99999 !important;
            width: 98%;
            left: 3px;
        }

        #pdf_modal .classDoc2 {
            content: "";
            background: #393a3d00;
            height: 90%;
            position: absolute;
            top: 33px;
            border: none;
            width: 97%;
            z-index: 9999;
        }

        #pdf_modal .modal.show .modal-dialog {
            z-index: 10 !important;
            position: relative;
        }

        #pdf_modal .modal-open .modal {
            background: none;
        }

        div#pdf_modal {
            z-index: 999;
            background: #00000045;
            padding-top: 0px;
        }

        #pdf_modal .modal-content {
            width: 100%;
            margin: 0;
            max-width: inherit;
        }

        #pdf_modal button.close {
            background: var(--secondry-color) !important;
            font-size: 23px;
            font-weight: 600;
        }
        .slick-prev, .slick-next{
            top: 39% !important;
        }


        @media screen and (min-width: 1920px) {
            h3.dmstitle {
                width: 19%;
            }

            span.select2-selection.select2-selection--multiple {

                margin-left: 62px;
            }
        }

        .page-content {
            overflow-x: hidden;
        }
        .select2-selection__clear{
            display: none !important;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #6a0d0c !important;
            color: #fff !important;
        }
    </style>

</head>

<body>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">
        <div class="page-content" style="padding-left:0px;">
            <div class="container-fluid" style="max-width: 100% !important">
                <section class="dataMgtSys mt-3">
                    <div class="container-fluid">
                        <hr class="Projecthr">
                        <div class="dataHeadingMain text-center">
                            <h3 class="dmstitle">Document Management System</h3>
                        </div>

                        <div class="row" style="justify-content: space-between;">
                            <div class="rightDms mt-3">
                                <section class="firstrow">
                                    <div class="SecondRowofRightDms">
                                        <div class="row">
                                            <?php if(userPermission('add_dms')){ ?>
                                            <div class="col-lg-5 " style="position: relative;">
                                                <div class="typeFlex card">
                                                    <div class="card-header uploadDocHeading">
                                                        <h2 class="UploadHeading">Upload File</h2>
                                                    </div>
                                                    <form method="POST" action="" id="image_form"
                                                        enctype="multipart/form-data" name="image_form">
                                                        <?php 
                                                            if($this->session->flashdata('myMsj'))
                                                            {
                                                            $message = $this->session->flashdata('myMsj');
                                                        ?>
                                                        <div class="<?php echo $message['class']?>">
                                                            <?php echo $message['message']; ?> </div>
                                                        <?php } ?>
                                                        <div class="card-body rowspace w-100 p-0">
                                                            <div class="form-group row mt-2">
                                                                <label for="colFormLabel"
                                                                    class="col-sm-3 col-form-label"
                                                                    style="font-size: 12px;">File Title</label>
                                                                <div class="col-sm-9">
                                                                    <input type="text" name="document_title"
                                                                        class="form-control" id="doc_title"
                                                                        style="box-shadow: none !important;border-radius: 5px !important;font-size: 12px;">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label for="colFormLabel"
                                                                    class="col-sm-3 col-form-label"
                                                                    style="font-size: 12px;">File Description</label>
                                                                <div class="col-sm-9">
                                                                    <div class=" input-group">
                                                                        <textarea class="form-control"
                                                                            name="document_description" id="doc_desc"
                                                                            style="box-shadow: none !important;border-radius: 5px !important;font-size: 12px; border-bottom:1px solid #ced4da !important;"></textarea>
                                                                        <span id="error_project_id"
                                                                            class="text-danger"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <div class="col-lg-8" style="padding-left: 0px;">
                                                                    <div class=" row" style="margin-bottom: 0px;">
                                                                        <label for="colFormLabel"
                                                                            class="col-sm-3 col-form-label"
                                                                            style="white-space: nowrap;font-size: 12px;">File
                                                                            Tags</label>
                                                                        <div class="col-sm-9">
                                                                            <div class=" input-group">
                                                                                <select
                                                                                    class="js-select2 form-control project_on_meeting"
                                                                                    placeholder="PDF Document (.pdf)"
                                                                                    name="document_tag[]"
                                                                                    id="js-select2" multiple="multiple">
                                                                                    <?php
				                           if(!empty($tagArr))
				                           {
				                           $i=0;
				                           foreach($tagArr as $tagVal)
				                           {
				                           $tagData[$i] = $tagVal;
				                           $doc_tag=$tagData[$i]->tag = $tagVal->agency_name;
				                           ?>
                                                                                    <option
                                                                                        value="<?php echo $doc_tag; ?>">
                                                                                        <?php echo $doc_tag; ?></option>
                                                                                    <?php
				                           $i++;
				                           }
				                           }
				                           ?>
                                                                                </select>
                                                                                <span id="document_tag"
                                                                                    class="text-danger"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                    <div class="row"
                                                                        style="padding-right: 0px;justify-content: space-between;    align-items: center">
                                                                        <div class="col-lg-6"
                                                                            style="padding-left: 0px;padding-right: 0px;">
                                                                            <input type="file" id="doc_upl"
                                                                                name="img_name" class="dropify"
                                                                                title="Click to Upload"
                                                                                data-allowed-file-extensions='["pdf", "ppt", "doc", "docx", "xls", "xlsx", "jpeg", "jpg", "png", "mp4"]'>
                                                                        </div>
                                                                        <div class="col-lg-6" style="padding:0px;">
                                                                            <div><button type="button"
                                                                                    class="uploadbtn1" id="saveImage"
                                                                                    name="saveImage">Add</button></div>
                                                                        </div>
                                                                        <div id="err_doc_upl" style="color:red;"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>
                                            <?php } ?>
                                            <div class="<?= userPermission('add_dms') ? 'col-lg-7' : 'col-lg-12'; ?>" id="roddatabyajax">
                                                <div class="card">
                                                    <div class="card-header Mainheading blubgcolor imgType">
                                                        <h2 style="font-size: 14px;">Images</h2>
                                                    </div>
                                                    <div class="row" id="old roddatabyajax" style="margin: 0px;">
                                                        <div class="col-lg-3">
                                                            <div class="rollBackCircle">
                                                                <div class="bgOrageCircle"></div>
                                                                <div class="bgOverlayContext">
                                                                    <a
                                                                        href="<?=base_url('DMS/view_all_images?search=0');?>">
                                                                        <div class="onb-lebel doc1"
                                                                            style="left: 48%;text-align: center;">
                                                                            <div class="ImageOfPdf Doc"
                                                                                style="left: 0px;right: unset; text-align: center;">
                                                                                <i class="fa fa-file-image-o"
                                                                                    aria-hidden="true"></i>
                                                                            </div>
                                                                            <div class="labelfor2">
                                                                                <div class="orb_value"></div>
                                                                                <div class="orb_value count"
                                                                                    style="position: relative;">
                                                                                    <?php //if(!empty($imgArr)){ 
			                              //print_data($imgArr);
			                              //$sql="SELECT * from tbl_task_activity_image_log WHERE project_id !='' order by task_activity_image_log_id";  
			                            //   $sql="SELECT tbl_task_activity_image_log.task_activity_image_log_id,tbl_task_activity_image_log.image,tbl_task_activity_image_log.created_on,tbl_task_activity_image_log.created_by,tbl_project_agency.project_id,tbl_agency.agency_name, `tbl_project_stage_mapping`.`project_stage_id`,`tbl_project_stage`.`stage_name` ,tbl_project.project_title, NULL
			                            //   FROM `tbl_task_activity_image_log` 
			                            //   LEFT JOIN tbl_project ON tbl_project.project_id=tbl_task_activity_image_log.project_id 
			                            //   LEFT JOIN tbl_project_agency ON tbl_project_agency.project_id=tbl_task_activity_image_log.project_id 
			                            //   LEFT JOIN  tbl_user ON `tbl_task_activity_image_log`.`created_by`= tbl_user.user_id 
			                            //   LEFT JOIN tbl_agency    ON tbl_user.agency_id  = tbl_agency.agency_id
			                            //   LEFT JOIN tbl_project_stage_mapping ON `tbl_project_stage_mapping`.`project_id`= tbl_task_activity_image_log.project_id 
			                            //   LEFT JOIN  tbl_project_stage ON `tbl_project_stage`.`project_stage_id`= tbl_project_stage_mapping.project_stage_id 
			                            //   WHERE tbl_task_activity_image_log.task_activity_image_log_id !=''GROUP BY tbl_task_activity_image_log.task_activity_image_log_id  
			                            //   UNION ALL SELECT `tbl_images`.`id`,
			                            //   tbl_images.document_name, 
			                            //   tbl_images.uploaded_on, 
			                            //   NULL,
			                            //   NULL,
			                            //   NULL,
			                            //   NULL,
			                            //   NULL,
			                            //   NULL,
			                            //   tbl_images.document_tag
			                            //   FROM `tbl_images` 
			                            //   LEFT JOIN tbl_doc_tag ON tbl_doc_tag.tbl_image_id=tbl_images.id 
			                            //   where document_name!='' and (document_extension='image/jpeg' OR  document_extension='image/png')
			                            //   GROUP BY `tbl_images`.`id`
			                            //   ORDER BY `created_on` DESC";  
			                            //   $query = $this->db->query($sql);
			                            //   $total_images=count($query->result());
			                            //   }
			                              echo $total_images; 
			                              ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="orb_label">Images</div>
                                                                            <div class="orb_label">Uploaded</div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-9" id="divImageSlider">
                                                            <div class="gallery js-gallery pr-4" style="min-height: 115px;">
                                                                <?php
			               if(!empty($imgArr))
			               {
			               $i=0;
			               foreach($imgArr as $imgVal)
			               {
			               $imgData[$i] = $imgVal;
			               //$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
			               $id = $imgData[$i]->task_activity_image_log_id = $imgVal->task_activity_image_log_id;
			               $project_id = $imgData[$i]->project_id = $imgVal->project_id;
			               $img_upl=$imgData[$i]->uploaded = $imgVal->created_on;
			               $upload_date=date("d/m/Y",strtotime($imgData[$i]->uploaded));
			               $agency_name= $imgData[$i]->agency_name = $imgVal->agency_name;
			               $stage_name= $imgData[$i]->stage_name = $imgVal->stage_name;
			               $project_title= $imgData[$i]->project_title = $imgVal->project_title;
			               if($project_id!='')
			               {
			               $img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
			               $sql_agency="SELECT *,tbl_agency.agency_name FROM `tbl_project_agency` INNER JOIN tbl_agency ON tbl_project_agency.agency_id = tbl_agency.agency_id WHERE project_id='" .$project_id. "'";
			               $query_agency = $this->db->query($sql_agency);
			               $agencyarr=$query_agency->result();
			               
			               }
			               else if($project_id==NULL)
			               {
			               @$tagg1=$imgData[$i]->document_tag=$imgVal->document_tag;
			               @$img_src=$imgData[$i]->img_path  = base_url('uploads/dms/'.$imgVal->image);
			               }	
			               ?>

                                                                <div class="gallery-item">
                                                                    <div class="gallery-img-holder js-gallery-popup">
                                                                        <img src="<?=$img_src;?>" alt=""
                                                                            class="gallery-img">
                                                                        <div class="overlay-ImageInfo">
                                                                            <div class="overlay-ImageInfotext">
                                                                                <?php 
			                           if($project_id!='')
			                           {
			                           ?>
                                                                                <p>Project Title:
                                                                                    <span><?=$project_title; ?></span>
                                                                                </p>
                                                                                <p>Agency Name:
                                                                                    <span><?=$agency_name;?></span>
                                                                                </p>
                                                                                <p>Stage Name:
                                                                                    <span><?=$stage_name; ?></span>
                                                                                </p>
                                                                                <p>Uploaded On:
                                                                                    <span><?php echo date("d/m/Y",strtotime($imgData[$i]->uploaded));  ?></span>
                                                                                </p>
                                                                                <?php 
			                           }
			                           else
			                           {
			                           ?>
                                                                                <p>Tags:
                                                                                    <span><?php echo @$tagg1=$imgData[$i]->document_tag=$imgVal->document_tag; ?></span>
                                                                                </p>
                                                                                <p>Uploaded On:
                                                                                    <span><?php echo date("d/m/Y",strtotime($imgData[$i]->uploaded)); ?></span>
                                                                                </p>
                                                                                <?php
			                           }
			                           ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php
			               $i++;
			               }
			               }
			               ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if(!empty($imgArr) && count($imgArr)>4){ ?>
                                                    <div class="viewAllFordoctype" style="margin-right: 0px;"><a
                                                            href="<?=base_url('DMS/view_all_images?search=0');?>">View
                                                            All</a>
                                                    </div>
                                                    <?php } ?>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <section class="secondrow">
                                    <div class="row sameheightcol">
                                        <div class="col-lg-4" id="ajaxdocs">
                                            <div class="card text-right">
                                                <div class="imagesDms text-right">
                                                    <div class="card-header Mainheading blubgcolor text-left docType">
                                                        <h2 style="font-size: 14px;">Document</h2>
                                                    </div>
                                                    <div class="docforalll">
                                                        <div class="row setItHeight" style="margin: 0px;">
                                                            <div class="col-lg-4">
                                                                <!-- <a href="<?php //echo base_url('DMS/view_all_documents?search=0');?>">
		<article class="orb" style="left: -21px;">
		<div class="orb_graphic" style="    text-align: left;width: 100px;">
		<svg style="width: 110px;height: 110px;">
		<circle class="fill"></circle>
		<circle class="progress prog2"></circle>
		</svg>
		<div class="onb-lebel doc1" style="left: 55%;text-align: center;">
		<div class="ImageOfPdf Doc" style="    left: 0px;right: unset; text-align: center;">
		<i class="fa fa-file-text" aria-hidden="true"></i>
		</div>
		<div class="labelfor2">
		<div class="orb_value"></div>
		<div class="orb_value count" style="position: relative;">
		<?php //if(!empty($docArr)){ echo sizeof($docArr); } else { echo "0"; }?>
		</div>
		</div>
		<div class="orb_label">Documents</div>
		<div class="orb_label">Uploaded</div>
		</div>
		</div>
		</article>
		</a> -->
                                                                <div class="rollBackCircle">
                                                                    <div class="bgOrageCircle"></div>
                                                                    <div class="bgOverlayContext">
                                                                        <a
                                                                            href="<?=base_url('DMS/view_all_documents?search=0');?>">
                                                                            <article class="orb">

                                                                                <div class="onb-lebel doc1"
                                                                                    style="left: 55%;text-align: center;">
                                                                                    <div class="ImageOfPdf Doc"
                                                                                        style="    left: 0px;right: unset; text-align: center;">
                                                                                        <img
                                                                                            src="<?=base_url('assets/public/images/pdfImg.png');?>">
                                                                                    </div>
                                                                                    <div class="labelfor2">
                                                                                        <div class="orb_value"></div>
                                                                                        <div class="orb_value count"
                                                                                            style="position: relative;">
                                                                                            <?php if(!empty($docArr)){ echo sizeof($docArr); } else { echo "0"; }?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="orb_label">Documents
                                                                                    </div>
                                                                                    <div class="orb_label">Uploaded
                                                                                    </div>
                                                                                </div>

                                                                            </article>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-8">
                                                                <div class="carousel-doctype row">

                                                                    <?php
		if(!empty($docArr))
		{
		
		$i=0;
		foreach($docArr as $docVal)
		{ 
		$docData[$i] = $docVal;
		//$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
		$doc_name=$docData[$i]->project_document = $docVal->project_document;
		$doc_upl=$docData[$i]->created_on = $docVal->created_on;
		$project_doc=$docData[$i]->tbl_project = $docVal->tbl_project;
		$observation_history_doc=$docData[$i]->tbl_observation_history = $docVal->tbl_observation_history;
		$meeting_doc=$docData[$i]->tbl_meeting_documents = $docVal->tbl_meeting_documents;
		$upload_doc=$docData[$i]->tbl_images = $docVal->tbl_images;
		// $file_extension = explode('.', $doc_name);
		// $file_extension = end($file_extension);
		// $doc_extension=$docData[$i]->extension = $file_extension;
		// echo doc_extension;
		$hide_class = '';
		if($i > 6)
		{
		$hide_class = ' hide_class ';
		}
		?>
                                                                    <div
                                                                        class="col-12 col-sm-6 col-lg-6  <?=$hide_class?>">
                                                                        <div class="coverBoth">
                                                                            <div class="headingOfPdf text-left">
                                                                                <h3>
                                                                                    <?php if(($project_doc!='') AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL)){
		$path= base_url('uploads/project_document/'); 
		}
		elseif(($project_doc == NULL) AND ($observation_history_doc !='') AND ($meeting_doc == NULL)){
		$path= base_url('uploads/observation_document/');
		}
		elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc!='')){
		$path= base_url('uploads/meeting_file/'); 
		}
		elseif(($project_doc == NULL) AND ($observation_history_doc == NULL) AND ($meeting_doc == NULL) AND ($upload_doc!='')){
		$path= base_url('uploads/dms/'); 
		}
		?>
                                                                                    <a onclick="pdfModalClick('<?= $path.$doc_name; ?>')"
                                                                                        target="_blank"><?php echo $doc_name;  ?></a>

                                                                                </h3>
                                                                            </div>
                                                                            <?php
		$file_extension = explode('.', $doc_name);
		$file_extension = end($file_extension);
		if ($file_extension == 'pdf') {
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/pdfImg.png');?>">
                                                                            </div>
                                                                            <?php }
		elseif ($file_extension == 'docx') { 
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/dms/word_icon.jfif'); ?>">
                                                                            </div>
                                                                            <?php }
		elseif ($file_extension == 'ppt' || $file_extension == 'pptm' || $file_extension == 'pptx') {
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/dms/ppt_icon.png');?>">
                                                                            </div>
                                                                            <?php }
		elseif ($file_extension == 'jpeg' || $file_extension == 'jpg' || $file_extension == 'JPEG' || $file_extension == 'JPG' || $file_extension == 'jfif') {
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/dms/jpeg_icon.jfif');?>">
                                                                            </div>
                                                                            <?php }
		elseif ( $file_extension == 'png') {
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/dms/png_icon.png');?>">
                                                                            </div>
                                                                            <?php }
		elseif ( $file_extension == 'xlsx' || $file_extension == 'xls') {
		?>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/dms/excel_icon.jfif');?>">
                                                                            </div>
                                                                            <?php 
		}
		?>

                                                                        </div>
                                                                    </div>
                                                                    <?php
		$i++;
		}
		}
		?>
                                                                    <!-- <div class="col-12 col-sm-6 col-lg-4">
		<div class="coverBoth">
		<div class="headingOfPdf text-left">
		<h3>
		<a href="">G-20_Proposal_USA.pdf.pdf</a>
		</h3>
		</div>
		<div class="ImageOfPdf">
		<img src="http://demopmis.in/g20/assets/public/images/pdficon.png">
		</div>
		</div>
		</div> -->


                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="    margin-top: 7px;">

                                                            <!-- <div class="col-lg-6">
		<div onclick="showMoreDocs(this)" class="more-website show-more-dfms">Show more</div>
		<div onclick="showLessDocs(this)"  class="less-website show-less-dfms" style="display: none;">Show less</div>
		</div> -->
                                                            <?php if(!empty($docArr) && count($docArr)>6){ ?>
                                                            <div class="col-lg-12">
                                                                <div class="view-all show-view-more-dfms"><a
                                                                        href="<?=base_url('DMS/view_all_documents?search=0');?>">View
                                                                        All</a></div>
                                                            </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4" id="ajaxvideos">
                                            <div class="card">
                                                <div class="card-header Mainheading blubgcolor videosHead">
                                                    <h2 style="font-size: 14px;">Videos</h2>
                                                </div>
                                                <div class="videosAndMaps">
                                                    <div class="setItHeight row" style="margin: 0px;">
                                                        <div class="col-lg-4">
                                                            <div class="rollBackCircle">
                                                                <div class="bgOrageCircle"></div>
                                                                <div class="bgOverlayContext">
                                                                    <a
                                                                        href="<?=base_url('DMS/view_all_videos?search=0');?>">

                                                                        <div class="onb-lebel doc1"
                                                                            style="left: 50%;text-align: center;">
                                                                            <div class="ImageOfPdf Doc"
                                                                                style="    left: 0px;right: unset; text-align: center;">
                                                                                <i class="fa fa-video-camera"
                                                                                    aria-hidden="true"></i>
                                                                            </div>
                                                                            <div class="labelfor2">
                                                                                <div class="orb_value"></div>
                                                                                <div class="orb_value count"
                                                                                    style="position: relative;">
                                                                                    <?php 
		if(!empty($videoArr)){
		
		// $sql="SELECT * from tbl_task_activity_video_log WHERE project_id !='' order by task_activity_video_log_id";    
		// $query = $this->db->query($sql);
		// $total_videos=count($query->result());
		//echo $total_videos;
		echo sizeof($videoArr);
		}
		else { echo "0";}
		?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="orb_label">Videos</div>
                                                                            <div class="orb_label">Uploaded</div>
                                                                        </div>

                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8">
                                                            <div class="comic-content w-100 overflow-auto row" style="max-height: 175px;">
                                                                <?php
		if(!empty($videoArr))
		{
		
		$i=0;
		foreach($videoArr as $videoVal)
		{
		$videoData[$i] = $videoVal;
		//$video_src=$videoData[$i]->video_path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
		$id = $videoData[$i]->id = $videoVal->task_activity_video_log_id;
		$project_id = $videoData[$i]->project_id = $videoVal->project_id;
		//$video_upl=$videoData[$i]->uploaded = $videoVal->created_on;
		if($project_id!='')
		{
		$video_src=$videoData[$i]->video_path = base_url(ACTIVITY_VIDEO."/".$videoVal->video_name);
		}
		else if($project_id==NULL)
		{
		$video_src=$videoData[$i]->video_path = base_url('uploads/dms/'.$videoVal->video_name);
		}
		$hide_video = '';
		if($i >= 9)
		{
		$hide_video = ' hide_video ';
		}
		?>

                                                                <div
                                                                    class="col-12 col-sm-6 slider_video col-lg-6  <?=$hide_video?>">
                                                                    <a href="" class="social-content">
                                                                        <video class="social-photo">
                                                                            <source src="<?php echo $video_src;?>"
                                                                                type="video/mp4"
                                                                                id="vdisk<?php echo $id ?>">
                                                                        </video>
                                                                        <i class="fa fa-play popup-btn"
                                                                            aria-hidden="true"
                                                                            id="<?php echo $id ?>"></i>
                                                                    </a>
                                                                </div>
                                                                <?php
		//echo $video_src;
		
		$i++;
		//die();
		}
		}
		
		?>

                                                            </div>
                                                        </div>



                                                    </div>
                                                    <div class="row" style="    margin-top: 7px;">
                                                        <!-- <div class="col-lg-6" style="display:flex;">
		<div onclick="showMoreVideos(this)" class="more show-more-dfms">Show more</div>
		<div onclick="showLessVideos(this)" class="less show-less-dfms" style="display:none;" >Show less</div>
		</div> -->
                                                        <div class="col-lg-12">
                                                            <?php if(!empty($videoArr) && count($videoArr)>6){ ?>
                                                            <div class="view-all show-view-more-dfms">
                                                                <a
                                                                    href="<?=base_url('DMS/view_all_videos?search=0');?>">View
                                                                    All </a>
                                                            </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4" id="ajaxrods">
                                            <div class="card text-right">
                                                <div class="imagesDms text-right">
                                                    <div class="card-header Mainheading blubgcolor text-left docType">
                                                        <h2 style="font-size: 14px;">MoM</h2>
                                                    </div>
                                                    <div class="docforalll setItHeight">
                                                        <div class="row" style="margin: 0px;">
                                                            <div class="col-lg-4">
                                                                <div class="rollBackCircle">
                                                                    <div class="bgOrageCircle"></div>
                                                                    <div class="bgOverlayContext">
                                                                        <a
                                                                            href="<?=base_url('DMS/view_all_rods?search=0');?>">
                                                                            <article class="orb">
                                                                                <div class="onb-lebel doc1"
                                                                                    style="left: 55%;text-align: center;">
                                                                                    <div class="ImageOfPdf Doc"
                                                                                        style="    left: 0px;right: unset; text-align: center;">
                                                                                        <img
                                                                                            src="<?=base_url('assets/public/images/pdfImg.png');?>">
                                                                                    </div>
                                                                                    <div class="labelfor2">
                                                                                        <div class="orb_value"></div>
                                                                                        <div class="orb_value count"
                                                                                            style="position: relative;">
                                                                                            <?php if(!empty($roddata)){ echo sizeof($roddata); } else { echo "0"; }?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="orb_label">MoMs</div>
                                                                                    <div class="orb_label">Uploaded
                                                                                    </div>
                                                                                </div>

                                                                            </article>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-8">
                                                                <div class="rod-doctype row">
                                                                    <?php
		if (!empty($roddata)) { 
		//print_r($roddata);  die();
		foreach ($roddata as $key => $value) {
		$timestamp = date_create($value['rod_date']);
		//$timestamp = $($rod_date);
		$doc=$value['document'];
		$meeting_id=$value['meeting_id'];
		//echo $value['meeting_date'];	
		$doc_name_date=date_create($value['meeting_date']?? '');
		$doc_name_start_time = $value['meeting_start_time'];
		$doc_name_end_time = $value['meeting_end_time'];			
		if(($meeting_id==0) OR ($meeting_id==NULL)){
		$display_name= date_format($doc_name_date,"d-m-Y");
		}
		else{
		$dt=date_format($doc_name_date,"d-m-Y");
		$display_name=$dt.'_'.$doc_name_start_time.'_'.$doc_name_end_time;
		//$display_name='1';
		}
		$hide_class = '';
		
		// $docs = ($value!='') ? explode(',', $value ) : [];
		// 	foreach($docs as $docKey =>$doc){
		// 					if($doc==""){
		// 					continue;
		// 					}
		?>
                                                                    <?php
		// $reqPresentationfileWithExtencion = explode('.', $doc);
		// $reqPresentationfileWithExtencion = end($reqPresentationfileWithExtencion);
		// if ($reqPresentationfileWithExtencion == 'pdf') {
		?>
                                                                    <div
                                                                        class="col-12 col-sm-6 col-lg-6 <?=$hide_class?>">
                                                                        <div class="coverBoth">
                                                                            <div class="headingOfPdf text-left">
                                                                                <h3>
                                                                                    <a title="<?php echo $doc; ?>"
                                                                                        onclick="pdfModalClick('<?= base_url('uploads/rod/') . trim($doc); ?>')"
                                                                                        target="_blank"><?php   echo $display_name; //$meeting_id;// $time = date_format($doc_name_date,"d-m-Y");  ?></a>
                                                                                </h3>
                                                                            </div>
                                                                            <div class="ImageOfPdf">
                                                                                <img
                                                                                    src="<?=base_url('assets/public/images/pdfImg.png');?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php 		//}
		//} 
		}
		}
		
		?>





                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="row" style="    margin-top: 7px;">
                                                        <!-- <div class="col-lg-6">
		<div onclick="showMoreRods(this)" class="more-website1 show-more-dfms">Show more</div>
		<div onclick="showLessRods(this)"  class="less-website show-less-dfms" style="display: none;">Show less</div>
		</div> -->
                                                        <?php if(!empty($roddata) && count($videoArr)>6){ ?>
                                                        <div class="col-lg-12">
                                                            <div class="view-all show-view-more-dfms"><a
                                                                    href="<?=base_url('DMS/view_all_rods?search=0');?>">View
                                                                    All</a></div>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                            </div>
                        </div>
                        <!-------  Right Section -------->
                    </div>
                    <div class="video-popup">
                        <div class="popup-bg"></div>
                        <div class="popup-content">
                            <video class="video1" controls id="video_pop">

                            </video>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>


    <section class="filterrows">
        <div class="row Btn-Filter" style="background:#3c0447;">
            <button type="button" class="btn btn-primary btn-lg btn-raised w-25 slide-toggle" id="btn-raised"
                style="cursor: pointer;width: 370px !important;" title="Click here to expand">Filter</button>

        </div>
        <div class="box" style="display:none">
            <div class="box-inner overflow-auto">
                <div class="slidebox-filter12p">
                    <div class="">
                        <div class="single_project_report">
                            <div class="row">
                                <ul id="remark-list text-dark bg-light"
                                    style="width: 100%;padding-right: 12px;padding-left: 12px;">
                                    <div class="input-group new-search-tyoe mt-2 mb-3">
                                        <button id="search-button" type="button"
                                            class="btn btn-primary button-search-input">
                                            <i class="fa fa-search" aria-hidden="true"></i>
                                        </button>
                                        <div class="form-outline form-search-input">
                                            <input id="search-input" type="search" class="form-control"
                                                placeholder="Search" style="font-size: 12px;" name="search-input">
                                        </div>
                                    </div>
                      
		<div>
                                        <select name="dpt_id" id="dpt_id" class="form-control mb-3" onchange="filter_prolist()">
                                            <option value="0">Select Department</option>
                                            <?php 
                                                if(!empty($departmentArr)){
                                                    foreach($departmentArr as $deptData){?>
                                                        <option value="<?php echo $deptData->agency_id;?>"><?php echo $deptData->agency_name;?></option>
                                                    <?php }
                                                }
                                            ?>
                                        </select>

                                        <select name="project_id"  class="form-control" id="project_id">
                                            <option value="">Select Project</option>
                                            <?php if(!empty($user_pro_list)){ 
                                                    foreach($user_pro_list as $dataVal){ ?>
                                            <option value="<?php echo $dataVal->project_id; ?>">
                                                <?php echo $dataVal->project_title; ?></option>
                                            <?php } } ?>
                                        </select>
                                    </div>
                                    <div class="documentType mt-2 dateYearDoc">
                                        <div class="mt-2">
                                            <div class="documentTypeHead iconClassBefore2" style="z-index:9;">
                                                <h3>Uploaded On</h3>
                                            </div>
                                            <hr class="uploadLine">
                                        </div>

                                        <div class="date-section">
                                            <form>
                                                <div class="row justify-content-md-center">
                                                    <div class="col" style="padding-right: 0px;">
                                                        <div class="form-group text-light">
                                                            <div class="input-group ">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" style="
		font-size: 12px;
		">From</span>
                                                                </div>
                                                                <input type="date" class="form-control" name="from_date"
                                                                    id="pure-date"
                                                                    aria-describedby="date-design-prepend" style="
		font-size: 11px;
		">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col" style="padding-left: 0px;">
                                                        <div class="form-group text-light">
                                                            <div class="input-group constrained">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" style="
		font-size: 12px;
		">To</span>
                                                                </div>
                                                                <input type="date" class="form-control ppDate"
                                                                    name="to_date" id="from-date"
                                                                    aria-describedby="date-design-prepend" style="
		font-size: 11px;
		">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="documentType mt-0" style="    margin-top: 9px !important;">
                                        <div>

                                            <div class="documentTypeHead iconClassBefore3" style="z-index:9;">
                                                <h3>Tags</h3>
                                            </div>
                                            <hr class="uploadLine">
                                        </div>

                                        <div class="documentTypeSelect">
                                            <select class="js-select3 form-control project_on_meeting"
                                                placeholder="PDF Document (.pdf)" name="document_tag[]" id="js-select3"
                                                multiple="multiple">

                                                <?php
		if(!empty($tagArr))
		{
		$i=0;
		foreach($tagArr as $tagVal)
		{
		$tagData[$i] = $tagVal;
		$doc_tag=$tagData[$i]->tag = $tagVal->agency_name;
		?>
                                                <option value="<?php echo $doc_tag; ?>"><?php echo $doc_tag; ?></option>
                                                <?php
		$i++;
		}
		}
		?>
                                            </select>
                                            <span id="document_tag1" class="text-danger"></span>

                                            <!-- <input  type="search"  class="form-control" placeholder="Start Typing..." name="tags" id="searchTag"> -->
                                        </div>
                                        <!-- <div class="selectTagsAll">
		<ul class="tags" id="v2">
		<li>
		<a href="#" class="tag">Proposal Documents</a>
		<i class="fa fa-times" aria-hidden="true"></i>
		</li>
		<li>
		<a href="#" class="tag">G-20</a>
		<i class="fa fa-times" aria-hidden="true"></i>
		</li>
		<li>
		<a href="#" class="tag">Recommendation</a>
		<i class="fa fa-times" aria-hidden="true"></i>
		</li>
		</ul>
		</div> -->
                                    </div>
                                    <div>
                                    </div>
                                    <div><input class="more-website show-more-dfms pull-right" type="button"
                                            value="Clear" id="clear" onclick="clearFunction();"></div>
                                    <div><input class="more-website show-more-dfms pull-right" type="submit"
                                            value="search" id="search_result" onclick="searchFunction();"></div>
                            </div>
                        </div>
                    </div>
                    <i class="fa fa-caret-left active slide-toggle" id="closeFilter">
                        <!-- <p style="font-size: 10px;transform: rotate(270deg);top: -29px;position: relative;right: -22px;text-decoration: underline;font-family: sans-serif;font-weight: 400;">Collapse</p> -->
                    </i>
                </div>
            </div>
        </div>
    </section>



    <div class="modal" id="pdf_modal" role="dialog">
        <div class="modal-dialog" style="max-width:965px!important;">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="">
                    <button type="button" class="close" data-dismiss="modal" style=" 
                     color: black;
                     opacity: 1;
                     position: absolute;
                     right: -12px;
                     z-index: 99999 !important;
                     top: -9px;
                     background: white;
                     width: 28px;
                     height: 28px;
                     border-radius: 50%;">&times;</button>
                </div>
                <?php
                if(userPermission('download_roddoc') != 1)
                {?>
                <div class="classDoc"></div>
                <div class="classDoc classDoc2"></div>
                <?php
                }
                ?>
                <iframe id="iframeidpdf" height="570px" width="965px" title="description"></iframe>
            </div>
        </div>
    </div>
    <!-- 	<div class="main-popup-slider" id="slide">
		<div class="slider-popup">
		<div class="butn-close-all">
		<i class="fa fa-times close-item" aria-hidden="true"></i>
		</div>
		
		<div class="slider-section" >
		<?php
		if(!empty($imgArr))
		{
		$i=0;
		foreach($imgArr as $imgVal)
		{
		$imgData[$i] = $imgVal;
		$img_src=$imgData[$i]->img_path = base_url(ACTIVITY_IMAGE."/".$imgVal->image);
		$img_upl=$imgData[$i]->uploaded = $imgVal->created_on;
		?>
		<div class="InnerslideDocTypes" OnClick="SelectImage('<?php echo $img_src; ?>','<?php echo $img_upl; ?>');">
		
		<img src="<?=$imgData[$i]->img_path;?>">
		
		<div class="overlay-ImageInfo">
		<div class="overlay-ImageInfotext">
		<p>Uploaded On: <span><?php echo $imgData[$i]->uploaded; ?></span></p>
		
		</div>
		</div>
		</div>
		<?php
		$i++;
		}
		}
		?>
		
		</div>
		</div>
		</div> -->




    <?php $this->load->view('common/dashfooter');?>
    <?php $this->load->view('common/dashfoot');?> 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>     
    <script src="<?=base_url('assets/public/js/select2.min.js');?>"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
    <!-- <script src="<?=base_url('application/views/dms/filter_select.js');?>"></script> -->
    <script src="<?=base_url('assets/public/js/lightbox.js');?>"></script>
    <script src="<?=base_url('assets/public/js/dropify.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/dfms.js');?>"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            $('.dropify').dropify();

        });

        function pdfModalClick(srcfile) {
            $("#iframeidpdf").attr("src", srcfile + "#page=1&zoom=60");
            $('#pdf_modal').modal({
                backdrop: "static"
            });
        }

        $('.slider-section').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: false,
            centerMode: false,
            autoplaySpeed: 2000,

        });
    </script>
    <script type="text/javascript">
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
				// load_home_data();
			}
		})
	}
    $(document).on("click", "#play", function() {
        //    var videoURL = $("#vdisk").attr("src");
        //    alert(videoURL);
        //    var source = $("<source>");
        //    source.attr("src", videoURL);
        //    source.attr("type", "video/mp4");
        //    //video.append(source);
        //    //video.get(0).play()
        //    //$(this).attr("src")
        //    $('#video1').append(source);
        //    //$("video").append(source);
        //    $('#video1').get(0).play()
    });
    </script>

    <script type="text/javascript">
    $(document).on("click", "#saveImage", function() {

        var is_form_valid = true;
        var formData = new FormData($('#image_form')[0]);

        var doc_title = $('#doc_title').val();
        var doc_desc = $('#doc_desc').val();
        var doc_upl = $('#doc_upl').val();
        //var document_tag = document.getElementsByName('document_tag[]');
        if (doc_title == "") {
            $('#doc_title').addClass('is-invalid').focus();
            document.getElementById("doc_title").placeholder = "Please Enter Title";
            is_form_valid = false;
            return false;
        } else {
            $('#doc_title').removeClass('is-invalid');

        }
        if (doc_desc == "") {
            $('#doc_desc').addClass('is-invalid').focus();
            document.getElementById("doc_desc").placeholder = "Please Enter Description";
            is_form_valid = false;
            return false;
        } else {
            $('#doc_desc').removeClass('is-invalid');

        }
        if (formData.getAll("document_tag[]").length < 1) {
            $('#document_tag').text('Please select atleast 1 Tag');
            is_form_valid = false;
            return false;
        } else {
            $('#document_tag').text('');
        }
        if (doc_upl == "") {
            $('#err_doc_upl').addClass('is-invalid');
            $('#err_doc_upl').text('Please select a File');
            is_form_valid = false;
            return false;
        } else {
            $('#err_doc_upl').text('');
        }

        //var formData = $('#image_form').serialize();

        //formData.append('invoice_status','1');
        if (is_form_valid) {
            //$("#loader_icon").show();
            //$("#saveFund").hide();
            //return false;
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('DMS/upload'); ?>",
                data: formData,
                mimeType: "multipart/form-data",
                contentType: false,
                cache: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status == 1) {
                        swal({
                            title: "" + response.msg + "",
                            html: '',
                            type: 'success'
                        });
                        window.location.reload(true); //true sets request type to GET
                    }

                }
            });
            //return false;
        }

    });
    </script>

    <script type="text/javascript">
    $(".box").hide();
    $(".slide-toggle").click(function() {
        $(".box").animate({
            width: "toggle"
        });
    });
    </script>



    <script>
    function allowDrop(ev) {
        ev.preventDefault();
    }

    function drag(ev) {
        ev.dataTransfer.setData("text", ev.target.id);
    }

    function drop(ev) {
        ev.preventDefault();
        var data = ev.dataTransfer.getData("text");
        var el = document.getElementById(data);
        el.parentNode.removeChild(el);
    }

    function SelectImage(name, uploaded_on) {
        jQuery('.main-popup-slider').addClass('inactive');
        let storeImg = name;
        let storeDate = uploaded_on;
        jQuery('.slider-section .InnerslideDocTypes.slick-active img').attr('src', storeImg);
    }
    jQuery('.main-popup-slider .butn-close-all i.fa').click(function() {
        jQuery('.main-popup-slider').removeClass('inactive');
    });
    </script>




    <script>
    // Get the modal
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }
    </script>


    <script type="text/javascript">
    // $('.rod-doctype .col-12:lt(9)').show();
    // $('.less-website1').hide();
    // var items =  9;
    // var shown =  9;
    // $('.more-website1').click(function () {
    //     $('.less-website1').show();
    //     shown = $('.rod-doctype .col-12:visible').length+4;
    //     if(shown< items) {
    //       $('.rod-doctype .col-12:lt('+shown+')').show(300);
    //     } else {
    //       $('.rod-doctype .col-12:lt('+items+')').show(300);
    //       $('.more-website1').hide();
    //     }
    // });
    // $('.less-website1').click(function () {
    //     $('.rod-doctype .col-12').not(':lt(6)').hide(300);
    //     $('.more-website1').show();
    //     $('.less-website1').hide();
    // });
    </script>



    <script type="text/javascript">
    $('.surveyformweb .col-12:lt(9)').show();
    $('.less-survey').hide();
    var items2 = 12;
    var shown2 = 9;
    $('.more-survey').click(function() {
        $('.less-survey').show();
        shown2 = $('.surveyformweb .col-12:visible').length + 6;
        if (shown2 < items2) {
            $('.surveyformweb .col-12:lt(' + shown2 + ')').show(300);
        } else {
            $('.surveyformweb .col-12:lt(' + items2 + ')').show(300);
            $('.more-survey').hide();
        }
    });
    $('.less-survey').click(function() {
        $('.surveyformweb .col-12').not(':lt(9)').hide(300);
        $('.more-survey').show();
        $('.less-survey').hide();
    });
    </script>


    <script type="text/javascript">
    $(document).ready(function() {
        var changeCounter = function() {
            document.getElementById('documentCount').innerHTML = Math.floor(Math.random() * 20);
            document.getElementById('videoCount').innerHTML = Math.floor(Math.random() * 20);
        }
        setInterval(() => changeCounter, 5000);
        $('.btn-raised').on('click', function() {
            $('.slidebox-filter, .overlay, .fa-angle-left').addClass('active');

        });
        $('#closeFilter').on('click', function() {
            $('.slidebox-filter, .overlay, .fa-angle-left').removeClass('active');
        });


        $('.count').each(function() {
            $(this).prop('Counter', 0).animate({
                Counter: $(this).text()
            }, {
                duration: 3000,
                easing: 'linear',
                step: function(now) {
                    $(this).text(Math.ceil(now));
                }
            });
        });

    });
    </script>
    <script>
       $(document).ready(function() {

            $("#js-select2").select2({
                closeOnSelect: false,
                placeholder: "Select",
                allowHtml: true,
                allowClear: false,
                tags: true
            });
            $("#js-select3").select2({
                closeOnSelect: false,
                placeholder: "Select ",
                allowHtml: true,
                allowClear: true,
                tags: true // создает новые опции на лету
            });
        });
    </script>
    
    <script>
    $(document).ready(function() {

        var counters = $(".count-doc");
        var countersQuantity = counters.length;
        var counter = [];

        for (i = 0; i < countersQuantity; i++) {
            counter[i] = parseInt(counters[i].innerHTML);
        }

        var count = function(start, value, id) {
            var localStart = start;
            setInterval(function() {
                if (localStart < value) {
                    localStart++;
                    counters[id].innerHTML = localStart;
                }
            }, 40);
        }

        for (j = 0; j < countersQuantity; j++) {
            count(0, counter[j], j);
        }
    });
    </script>


    <script>
    $(document).ready(function() {
        myFunctiononload();
        $('.item.activecalendardate1').trigger('click');

    });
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
                url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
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

                } else {

                }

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
                url: '<?=base_url('dashboard/checkMeetingSchedules');?>',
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

                } else {

                }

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




    //  Calender script end



    $(window).on('load', function() {
        $(".rightDataDms .file-icon p").text("Upload File");
    });


    function searchFunction() {

        var from_date = $('#pure-date').val();
        var to_date = $('#from-date').val();
        var search_input = $('#search-input').val();
        var document_tag = $('#js-select3').val();
        var dpt_id = $('#dpt_id').val();
        var project_id = $('#project_id').val();

        if (document_tag == '') {
            var tag = 0;
        } else {
            var tag = 1;
        }
        //alert(tag);
        $.ajax({
            type: "POST",
            async: false,
            url: '<?=base_url('DMS/searchResult');?>',
            data: {
                from_date: from_date,
                to_date: to_date,
                search_input: search_input,
                document_tag: document_tag,
                tag: tag,
                dpt_id:dpt_id,
                project_id:project_id
            },
        }).done(function(response) {
            $('#closeFilter').trigger('click');
            $('#roddatabyajax').html(response['_html']);
            $('#ajaxdocs').html(response['_html_doc']);
            $('#ajaxvideos').html(response['_html_video']);
            $('#ajaxrods').html(response['_html_rod']);

            //const timeout = setTimeout(()=>{startImagesSlider()},200);
        });

    }

    function clearFunction() {
        //alert("hi");
        //console.log();
        $('#js-select3').prop('selectedIndex', -1).trigger("change");
        var search_input = document.getElementById("search-input").value = "";
        var from_date = document.getElementById("pure-date").value = "";
        var to_date = document.getElementById("from-date").value = "";
        var document_tag = $('#js-select3').val();
        if (document_tag == '') {
            var tag = 0;
        } else {
            var tag = 1;
        }
        //window.location.href= "<?=base_url('DMS/dms');?>";

        $.ajax({
            type: "POST",
            async: false,
            //url: '<?=base_url('DMS/clearSearch');?>',
            url: '<?=base_url('DMS/searchResult');?>',
            data: {
                from_date: from_date,
                to_date: to_date,
                search_input: search_input,
                document_tag: document_tag,
                tag: tag
            },
        }).done(function(response) {
            $('#closeFilter').trigger('click');
            $('#roddatabyajax').html(response['_html']);
            $('#ajaxdocs').html(response['_html_doc']);
            $('#ajaxvideos').html(response['_html_video']);
            $('#ajaxrods').html(response['_html_rod']);
            const timeout = setTimeout(() => {
                startImagesSlider()
            }, 200);
        });


    }
    $('.carousel-doctype .col-12:lt(6)').show();
    $('.less-website').hide();
    var items = 6;
    var shown = 6;

    function showMoreDocs(ob) {
        shown = $('.carousel-doctype .col-12:visible').length + 4;
        if (shown < items) {
            $('.carousel-doctype .col-12:lt(' + shown + ')').show(300);
        } else {
            $('.carousel-doctype .col-12:lt(' + items + ')').show(300);
            $(ob).hide();
            $(ob).siblings('div').show();
            $(".slider_item").removeClass('hide_class');
        }

    }

    function showLessDocs(ob) {
        $('.carousel-doctype .col-12').not(':lt(6)').hide(300);
        $(ob).hide();
        $(ob).siblings('div').show();
        let list_item = $(".slider_item");
        for (let i = 0; i < list_item.length; i++) {
            if (i > 9) {
                $(list_item[i]).addClass('hide_class');
            }
        }
    }




    function showMoreVideos(ob) {
        $(ob).hide();
        $(ob).siblings('div').show();
        $(".slider_video").removeClass('hide_video');
    }

    function showLessVideos(ob) {
        $(ob).hide();
        $(ob).siblings('div').show();
        let list_videos = $(".slider_video");
        for (let i = 0; i < list_videos.length; i++) {
            if ((i > 6)) {
                $(list_videos[i]).addClass('hide_video');
            }
        }
    }

    // $('#searchTag').select2().select2('val', ['One', 'three'])
    // $("#v2 li").html($("#searchTag").val());
    // $("#searchTag").change(function() {
    //     $("#v2 li").html($(this).val());
    // });
    // $('.comic-content .col-12:lt(4)').show();
    // $('.less').hide();
    // var items =  8;
    // var shown =  4;
    // $('.more').click(function () {
    // 	debugger;
    //     $('.less').show();
    //     $(".slider_video").removeClass('hide_video');
    // });
    // $('.less').click(function () {
    // 	debugger;
    //     let list_videos = $(".slider_video");
    // 	for(let i=0; i < list_videos.length;i++)
    // 	{
    // 		if(i >=4)
    // 		{
    // 			$(list_videos[i]).addClass('hide_video');
    // 		}
    // 	}
    //     $('.more').show();
    //     $('.less').hide();
    // });



    $('.js-gallery').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        centerMode: true,
        variableWidth: true,
        infinite: true,
        focusOnSelect: true,
        cssEase: 'ease-in',
        draggable: false,
        prevArrow: '<button class="slick-prev"> <i class="fa fa-caret-left" aria-hidden="true"></i> </button>',
        nextArrow: '<button class="slick-next"> <i class="fa fa-caret-right" aria-hidden="true"></i> </button>'
    });

    $('.js-gallery').slickLightbox({
        src: 'src',
        itemSelector: '.js-gallery-popup img',
        background: 'rgba(0, 0, 0, .7)',
        caption: function(element, info) {
            var span = $(element).parent().find(".overlay-ImageInfo");

            console.log(element);
            return span.html();
        }
    });
    </script>



</body>

</html>