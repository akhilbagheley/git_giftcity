<!DOCTYPE html>
<html>
    <head>
        <title>Documents</title>
        <?php $this->load->view('common/head');?>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>

    <style type="text/css">
        body:before {
            content: 'none';
            background: none;
            width: 0px;
        }
        .navbar-header {
            position: relative;
        }

        .project-title {
            position: absolute;
            top: 9px;
            right: 475px;
            text-align: center;
        }

        h5.suvidha_t1 {
            color: #0159aa;
            font-weight: 600;
            font-family: emoji;
            margin-bottom: 6px;
        }
        table#dataTable_no {
            margin-bottom: 0px;
        }

        h4.suvidha_t2 {
        color: #495057 !important;
        font-weight: 600;
        line-height: 1.2;
        }
        .divListing {
        width: 1126px;
        margin: 0 auto;
       
        margin-top: 27px;
        }

        .table tr {
        background: #2DC1FE;
        }

        .table tr th {
        background: #2dc1fe;
        color: white;
        font-size: 15px;
        font-weight: 600;
        
        }

        tbody tr {
        background: white !important;
        }

        body {
        background: #f4f4f4;
        }

        i.Document_State {
        font-weight: 500;
        color: #005caf;
        }
        .headebg {
    background: #0059ab;
    padding: 9px;
    text-align: center;
}

.headebg h4 {
    color: white;
    font-weight: 700;
    font-family: inherit;
}
    </style>
    <body>
<header>
   <div class="navbar-header">
      <div class="d-flex">
         <!-- LOGO -->
         <div class="navbar-brand-box">
            <a href="<?=base_url();?>" class="logo logo-dark">
            <span class="logo-lg row"><img class="" src="<?=base_url();?>assets/public/images/United Way Mumbai Design-29.png" alt="" height="" style="height: 67px;width: 1265px;margin-left: 10px;"></span>
            </a>
         </div>
      </div>
      <div class="project-title">
         <div class="d-inline-block center">
            <h5 class="suvidha_t1"><i>Social Impact Done Right</i></h5>
            <h4 class="suvidha_t2">Suvidha Project Monitoring System</h4>
         </div>
      </div>
   </div>
   <div class="headebg">
       <h4>Documents</h4>
   </div>
</header>
      
   <div class="container-fluid">
        <div class="row divListing" id="">
           <table id="dataTable_no" class="table table-striped table-bordered nowrap list_head_brd" cellspacing="0" width="100%" style="margin-top:0px !important;">
              <thead>
                 <tr>
                    <th scope="col" style="width:5%;vertical-align: middle;">S No.</th>
                    <th scope="col" style="width:40%;vertical-align: middle;">Name of Document</th>
                    <th scope="col" style="width:40%;vertical-align: middle;">Download</th>
                 </tr>
              </thead>
              <tbody>
                 <tr>
                    <td scope="row">1</td>
                    <td style="text-align: left;">KRA1_Needs Assessment and SIte feasibility checklist</td>
                    <td scope="col">
                       <div class="d-flex " style="color: #0f5298;">
                          <div class="iconToDel">
                             <a href="<?= base_url('assets/public/pdf/KRA1_Needs Assessment and SIte feasibility checklist.docx')?>" >

                             <i class="fa fa-file-pdf-o Document_State"></i>
                            KRA1_Needs Assessment and SIte feasibility checklist
                             </a>
                          </div>
                       </div>
                    </td>
                 </tr>
                 <tr>
                    <td scope="row">2</td>
                    <td style="text-align: left;">Documents for registration of vendors</td>
                    <td scope="col">
                       <div class="d-flex " style="color: #0f5298;">
                          <div class="iconToDel">
                             <a href="<?= base_url('assets/public/pdf/Documents for registration of vendors.docx')?>" download="">
                             <i class="fa fa-file-pdf-o Document_State"></i>
                             Documents for registration of vendors.docx
                             </a>
                          </div>
                       </div>
                    </td>
                 </tr>
                 <tr>
                    <td scope="row">3</td>
                    <td style="text-align: left;">KRA1_Format for request letter</td>
                    <td scope="col">
                       <div class="d-flex " style="color: #0f5298;">
                          <div class="iconToDel">
                             <a href="<?= base_url('assets/public/pdf/KRA1_Format for request letter.docx')?>" download="">
                             <i class="fa fa-file-pdf-o Document_State"></i>
                             KRA1_Format for request letter.docx
                             </a>
                          </div>
                       </div>
                    </td>
                 </tr>
              </tbody>
           </table>
           <div class="clear">                                                                
           </div>
    </div>
   </div>
      
    <?php $this->load->view('common/foot');?>
   

    </body>
    </html>                                                                                            