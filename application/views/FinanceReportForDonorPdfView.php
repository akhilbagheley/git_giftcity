<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <title>UWM Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300i,400,400i,500,700,900">
      <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Poppins:400,600,500,700|Roboto:100,300,400,500,700&display=swap">
      <style>
         *, ::after, ::before {
         box-sizing: border-box;
         }
         a, a:hover {
         color: #000;
         text-decoration: none;
         transition: 0.3s all ease-in-out;
         }
         body {
         margin: 0;
         padding: 0;
         overflow-x: hidden;
         font-size: 15px;
         font-weight: 400;
         line-height: 1.5;
         background: #f6f8fc;
         color: #2f3146;
         /*font-family: "Roboto";*/
         font-family: "Poppins";
         -moz-osx-font-smoothing: antialiased;
         -webkit-font-smoothing: antialiased;
         background: #fff url(<?php echo base_url('assets/images/pattern.png');?>);
         background-size: 50%;
         }
         h1, h2, h3, h4, h5, h6 {
         margin: 0;
         font-family: "Poppins";
         }
         img {
         max-width: 100%;
         }
       
        @page {
          margin: 20px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;
         
          }
          hr.reportline1 {
    position: relative;
    top: 40px;
    z-index: -1;
    border: 1px solid black;
}

.bannerForOne h4 {
    padding: 12px;
  
    text-align: center;

}
/*.bannerForOne h4 span{
   background: white;
   padding: 0px 6px !important;
   z-index: 9999999999;
}
*/
.report_heading h4 {
    background: #ff9f00;
    color: white;
    font-size: 17px;
    padding: 7px;
    text-align: center;
    margin-bottom: 0px;
    border-radius: 3px 0px 0px 0px;
}
.row.boderLine {
    margin: 0px;
    border: 1px solid #8a8a8a;
    border-top: 0px;
    padding-left: 12px;
    padding-right: 12px;
}
.highlightsborder {
    padding: 5px 14px;
    margin: 16px 0px;
    border-radius: 4px;
    border: 1.5px solid #0159aa;
}

.highlightsborder h3 {
    color: black;
    text-align: center;
    font-size: 17px;
    margin-bottom: 0px;
    font-weight: 300;
}
.highlightsborder p {
    color: #ff9f00;
    font-size: 30px;
    text-align: center;
    font-weight: 600;
    font-family: serif;
     margin: 0px;
}
.financialReportTb {
    background: #f99c02;
    border-radius: 7px 7px 0px 0px;
}
.financialReportTb h4 {
    color: white;
    text-align: center;
    padding: 4px;
    margin-bottom: 0px;
    font-size: 17px;
}
.finanCe {
    border: 1px solid #bdbdbd;
    padding: 14px;
    border-top: 0px;
}
.summaryProgress{
  margin-top: 12px;
}
.summaryProgress table {
    border: 1px solid #8a8a8a;
    width: 100%;
    border-top: 0px;
}
.progTbl th:nth-child(odd) {
    background: #0159a9;
    color: white;
}
.progTbl th:nth-child(even) {
    background: #2dc1fe;
    color: white;
}
.progTbl th {
    padding: 8px 6px;
    text-align: center;
   
    font-size: 12px;
}
.suvidhaBody td {
    text-align: center;
    padding: 6px;
    border: 1px solid #cccccc;
    border-top: 0px;
    font-size: 12px;
}
table {
    border-collapse: collapse;
}
.amountAsper.boderLine {
    border: 1px solid #bdbdbd;
    padding: 0px 14px;
}
.donSumm {
    border: 1px solid #c3bebe;
    padding: 0px 15px;
    padding-bottom: 16px;
}
.summaryDonh {
    position: relative;
    text-align: center;
}
.summaryDonh h4 {
    font-size: 17px;
}
.summaryDonh span {
    background: #f8f8fb;
    z-index: 1;
    position: relative;
    padding: 0px 6px;
}
.summaryDonh::after {
    display: block;
    content: "";
    background: #ff9f00;
    height: 1px;
    width: 100%;
    position: absolute;
    top: 50%;
}
.breakLine p{
  margin-bottom: 0px;
  margin-top: -21px; 
  text-align: center;
}
.breakLine p span{
  background:white;
}
.lineBrake{
  width: 50%;
  margin-top: 20px;
}

      </style>
   <body>

 <div class="wrapper" style="padding: 0 15px;object-fit: contain; width: 100%;overflow: hidden;">
    <?php if($financial_dropdown=='donor_wise'){ ?>
		<?php if($donor_dropdown !=0){  ?> 
		 <section style="page-break-after: auto;">
			 <div>
				<div class="bannerForOne" style="background: url('<?=base_url('assets/public/images//United%20Way%20Mumbai%20Design-29.png') ?>');background-position: center;background-size: cover;margin-bottom: 12px;">
				   <!--  <hr class="reportline1"> -->
					<h4 class="fin-bg small-head"><span>Financial Report For Donor <?php if(isset($donor_name)) echo $donor_name;?></span></h4>
				</div>
				 <div class="report_heading">
					<h4>Donor Highlights</h4>
					<div class="row boderLine">
					  <div class="col-lg-4" style="width: 33%;float: left;">
						<div class="highlightsborder" style="margin-right: 18px;">
						  <h3>Amount Donated ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount)){ echo moneyFormatIndia($total_donor_amount); }else{ echo 0;}?></p>
						</div>
					  </div>
					  <div class="col-lg-4" style="width: 33%;float: left;">
						<div class="highlightsborder" style="margin-right: 18px;">
						  <h3>Amount Allocated ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount_donated)){ echo moneyFormatIndia($total_donor_amount_donated); }else{ echo 0;}?></p>
						</div>
					  </div>
					  <div class="col-lg-4" style="width: 33%;">
						<div class="highlightsborder">
						  <h3>Amount Utilized ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount_utilized)){ echo moneyFormatIndia($total_donor_amount_utilized); }else{ echo 0;}?></p>
						</div>
					  </div>
					</div>
				</div>
				<div class="summaryProgress">
					<div class="financialReportTb"> 
					  <h4>Financial Progress Summary</h4>
					</div>
					<div class="finanCe">
						<table class="progTbl">
						  <thead>
							<tr>
							  <th>S.No.</th>
							  <th>Suvidha Centre Name</th>
							  <th>Budget</th>
							  <th>Amount Allocated</th>
							  <th>Amount Utilized</th>
							  <th>Physical Progress</th>
							  <th>Financial Progress</th>
							</tr>
						  </thead>
						  <tbody class="suvidhaBody">
					<?php if(!empty($all_project_data)){ $i=0;
						foreach($all_project_data as $val){ $i++; ?>
							<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $val['project_title']; ?></td>
								<td><?php if($val['project_budget_cost']!=''){ echo moneyFormatIndia($val['project_budget_cost']); }else{ echo '-'; } ?></td>
								<td><?php if($val['donar_amount_allocated']!=''){ echo moneyFormatIndia($val['donar_amount_allocated']); }else{ echo '-'; }  ?></td>
								<td><?php if($val['donar_amount_utilized']!=''){ echo moneyFormatIndia($val['donar_amount_utilized']); }else{ echo '-'; }  ?></td>
								<td><?php if($val['physical_progress']!=''){ echo $val['physical_progress']; }else{ echo '-'; }  ?></td>
								<td><?php if($val['financial_progress']!=''){ echo $val['financial_progress']; }else{ echo '-'; }  ?></td>
							</tr>
						<?php } } ?>
							
						  </tbody>
						</table>
					</div>
				</div>
			 </div>
			  <div class="breakLine">
				<hr class="lineBrake">
				<p><span>********</span></p>
			</div>
		  </section>
		 
		<?php }else{ ?>
		 <section>
		   <!--   <div style="margin-top: 20px;">
				<div class="bannerForOne">
					<hr class="reportline1">
					<h4 class="fin-bg small-head"><span>Financial Report For All Donor</span></h4>
				</div> -->
				  <div class="bannerForOne" style="background: url('<?=base_url('assets/public/images//United%20Way%20Mumbai%20Design-29.png') ?>');background-position: center;background-size: cover;margin-bottom: 12px;">
				   <!--  <hr class="reportline1"> -->
					<h4 class="fin-bg small-head"><span>Financial Report For All Donors</span></h4>
				  </div>
				 <div class="report_heading">
					<h4>Donor Highlights</h4>
					<div class="row boderLine">
					  <div class="col-lg-4" style="width: 33%;float: left;">
						<div class="highlightsborder" style="margin-right: 18px;">
						  <h3>Amount Donated ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount)){ echo moneyFormatIndia($total_donor_amount); }else{ echo 0; }?></p>
						</div>
					  </div>
					  <div class="col-lg-4" style="width: 33%;float: left;">
						<div class="highlightsborder" style="margin-right: 18px;">
						  <h3>Amount Allocated ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount_donated)){ echo moneyFormatIndia($total_donor_amount_donated); }else{ echo 0; }?></p>
						</div>
					  </div>
					  <div class="col-lg-4" style="width: 33%;">
						<div class="highlightsborder">
						  <h3>Amount Utilized ₹</h3>
						  <p style="font-size: 18px;"><?php if(isset($total_donor_amount_utilized)){ echo moneyFormatIndia($total_donor_amount_utilized); }else{ echo 0; }?></p>
						</div>
					  </div>
					</div>
				</div>
				<div class="summaryProgress">
					<div class="financialReportTb"> 
					  <h4>Financial Progress Summary</h4>
					</div>
					<div class="finanCe">
						<table class="progTbl">
							<thead>
							  <tr>
								<th>S.No.</th>
								<th>Donor Name</th>
								<th>Donor Amount</th>
								<th>Amount Allocated</th>
								<th>Amount Utilized</th>
								
								
							  </tr>
							</thead>
							<tbody class="suvidhaBody">
						<?php
							if(!empty($all_donor_data)){ $i=0;
								foreach($all_donor_data as $val){ $i++; ?>
								<tr>
									<td><?php echo $i; ?></td>
									<td><?php echo $val['agency_name']; ?></td>
									<td><?php if($val['donor_amount']!=''){ echo moneyFormatIndia($val['donor_amount']); }else{ echo '-'; }  ?></td>
									<td><?php if($val['donor_amount_donated']!=''){ echo moneyFormatIndia($val['donor_amount_donated']); }else{ echo '-'; }  ?></td>
									<td><?php if($val['donor_amount_utilized']!=''){ echo moneyFormatIndia($val['donor_amount_utilized']); }else{ echo '-'; }  ?></td>
									
								</tr>
							<?php } } ?>
							 
							</tbody>
						</table>
					</div>
				</div>
			 </div>
			   <div class="breakLine">
				<hr class="lineBrake">
				<p><span>********</span></p>
			</div>
		  </section>
	<?php } } ?>
 </div>


   </body>
</html>