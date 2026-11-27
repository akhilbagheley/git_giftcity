
 
           <?php if($documentType == 'DivisionalCommitteeApproval' || $documentType == 'CSCommitteeApproval' || $documentType == 'MantriParishadApproval' || $documentType == 'sfdData'){?> 

              <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Project Approvals <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
              </div>

              <?php if($documentType == 'DivisionalCommitteeApproval'){?> 

                <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                    <span>
                        <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('simhasth_committee_approval') ?>
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                    </span>
                    </h3> 
                    <div class="card-container">
                     
                    <?php foreach($divisnalData as $divisnalValue){
                            $cardClass = ($divisnalValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                        ?> 
                        <div class="custom-card  <?=  $cardClass?>">
                        <div class="card-top">
                            <a href="<?= !empty($divisnalValue->document_link) ? base_url($divisnalValue->document_link) : '#' ?>" target="_blank"> <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                        </div>
                        <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $divisnalValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $divisnalValue->agency_name; ?></span></div>
                            
                            <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $divisnalValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($divisnalValue->created_on) ? date("d-m-Y h:i:s A", strtotime($divisnalValue->created_on)): '--'; 
                                                ?></span></div>
                        </div>
                        </div>
                    <?php } ?>    
                    </div>
                </div>

              <?php } ?>


              <?php if($documentType == 'CSCommitteeApproval'){ ?> 
                <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                    <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('cs_committee_approval') ?><i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                    </h3>
                    <div class="card-container">
 
                 <?php foreach($csCommitteeData as $csCommitteeDataValue){
                        $cardClass = ($csCommitteeDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';

                    ?>
                    
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($csCommitteeDataValue->document_link) ? base_url($csCommitteeDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $csCommitteeDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $csCommitteeDataValue->agency_name; ?></span></div>
                         <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $csCommitteeDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($csCommitteeDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($csCommitteeDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>  
                    
                   
                    </div>
                </div>
             <?php } ?>

              <?php if($documentType == 'MantriParishadApproval'){ ?> 

              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i> <?= $this->lang->line('mantri_parishad_approval') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($mantriData as $mantriDataValue){
                        $cardClass = ($mantriDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($mantriDataValue->document_link) ? base_url($mantriDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $mantriDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $mantriDataValue->agency_name; ?></span></div>
                        <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $mantriDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($mantriDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($mantriDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>  
                 
                </div>
              </div>
                <?php } ?>
             <!-- #region -->
               <?php if($documentType == 'sfdData'){ ?> 
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i><?= $this->lang->line('sfc_efc_psc_approvals') ?> <i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($sfcData as $sfcDataValue){
                        $cardClass = ($sfcDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($sfcDataValue->document_link) ? base_url($sfcDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $sfcDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $sfcDataValue->agency_name; ?></span></div>
                        <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $sfcDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($sfcDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($sfcDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>  
                </div>
              </div>
               <?php } ?>

            </div>

            <?php } ?>

              <?php if($documentType == 'dprData'){?>

            <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Detailed Project Report <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

              </div>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> DPR Status
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">

                     <?php foreach($dprData as $dprDataValue){
                        $cardClass = ($dprDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($dprDataValue->document_link) ? base_url($dprDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $dprDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $dprDataValue->agency_name; ?></span></div>
                        <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $dprDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($dprDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($dprDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?> 
                 
                  <div class="full-div btn-toolbar justify-content-end">
                    <button type="button" class="btn btn-primary"><i class="fa-solid fa-eye"></i> View All</button>
                  </div>
                </div>
              </div>
              
            </div>
            <?php } ?>

             <?php if($documentType == 'TechnicalSanction' || $documentType == 'AdministrativeSanction'){?>
            <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Technical / Administrative Approval <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
              </div>
               <?php if($documentType == 'TechnicalSanction'){?>
               <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> Technical Sanction
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">

                   <?php foreach($TechnicalSanctionData as $TechnicalSanctionDataValue){
                        $cardClass = ($TechnicalSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($TechnicalSanctionDataValue->document_link) ? base_url($TechnicalSanctionDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TechnicalSanctionDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TechnicalSanctionDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TechnicalSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($TechnicalSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TechnicalSanctionDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div>
               <?php } ?>
            <?php if($documentType == 'AdministrativeSanction'){?>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i> Administrative Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($AdministrativeSanctionData as $AdministrativeSanctionDataValue){
                        $cardClass = ($AdministrativeSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($AdministrativeSanctionDataValue->document_link) ? base_url($AdministrativeSanctionDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AdministrativeSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($AdministrativeSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AdministrativeSanctionDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                  </div>
              </div>
            <?php } ?>
            </div>
            <?php } ?>

             <?php if($documentType == 'TenderPublished' || $documentType == 'FinancialSanction'){?>
            <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Tender Process <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

              </div>
               <?php if($documentType == 'TenderPublished'){?>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> Tender Published
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">

                   <?php foreach($TenderPublishedData as $TenderPublishedDataValue){
                        $cardClass = ($TenderPublishedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($TenderPublishedDataValue->document_link) ? base_url($TenderPublishedDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $TenderPublishedDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $TenderPublishedDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $TenderPublishedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($TenderPublishedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($TenderPublishedDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div>
                <?php } ?>
               <?php if($documentType == 'FinancialSanction'){?>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i> Financial Sanction<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($FinancialSanctionData as $FinancialSanctionDataValue){
                        $cardClass = ($FinancialSanctionDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($FinancialSanctionDataValue->document_link) ? base_url($FinancialSanctionDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $FinancialSanctionDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $FinancialSanctionDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $FinancialSanctionDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($FinancialSanctionDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($FinancialSanctionDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div> 
                <?php } ?>
            </div>
             <?php } ?>

             <!--=========================== Contractor Onboarding ===========================================-->



            <?php if($documentType == 'LOIIssued' || $documentType == 'AgreementSigned' || $documentType == 'WorkOrderIssued'){?>

            <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Contractor Onboarding <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
              </div>

               <?php if($documentType == 'LOIIssued'){?>

                <div class="header-document-card card-hide">
                    <h3 class="subheading-project-title">
                    <span>
                        <i class="fa-solid fa-layer-group"></i>LOI Issued
                        <i class="fa-solid fa-chevron-up toggle-icon"></i>
                    </span>
                    </h3>
                    <div class="card-container">

                    <?php foreach($LOIIssuedData as $LOIIssuedDataValue){
                            $cardClass = ($LOIIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                        ?>
                        <div class="custom-card  <?=  $cardClass?>">
                        <div class="card-top">
                            <a href="<?= !empty($LOIIssuedDataValue->document_link) ? base_url($LOIIssuedDataValue->document_link) : '#' ?>"  target="_blank">
                            <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                        </div>
                        <div class="card-bottom">
                            <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $LOIIssuedDataValue->project_title; ?></span></div>
                            <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $LOIIssuedDataValue->agency_name; ?></span></div>
                        <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $LOIIssuedDataValue->created_by ?? '--'; ?></span></div>
                                <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                        !empty($LOIIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($LOIIssuedDataValue->created_on)): '--'; 
                                                    ?></span></div>
                        </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>
               <?php } ?>
               <?php if($documentType == 'AgreementSigned'){?>

              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i>Agreement Signed<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($AgreementSignedData as $AgreementSignedDataValue){
                        $cardClass = ($AgreementSignedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($AgreementSignedDataValue->document_link) ? base_url($AgreementSignedDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $AgreementSignedDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $AgreementSignedDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $AgreementSignedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($AgreementSignedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($AgreementSignedDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div> 
               <?php } ?>
               <?php if($documentType == 'WorkOrderIssued'){?>

              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span> <i class="fa-solid fa-layer-group"></i>Work Order Issued<i class="fa-solid fa-chevron-up toggle-icon"></i></span>
                </h3>
                <div class="card-container">
                    <?php foreach($WorkOrderIssuedData as $WorkOrderIssuedDataValue){
                        $cardClass = ($WorkOrderIssuedDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($WorkOrderIssuedDataValue->document_link) ? base_url($WorkOrderIssuedDataValue->document_link) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $WorkOrderIssuedDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($WorkOrderIssuedDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($WorkOrderIssuedDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div> 
              <?php } ?>

            </div>

            <?php } ?>



             <!--=========================== Design & Drawing ===========================================-->

               <?php if($documentType == 'DesignDrawing'){?>

             <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Design & Drawing <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

              </div>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> Design & Drawing
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">

                     <?php foreach($ProjectDesignDrawingData as $ProjectDesignDrawingDataValue){
                        $cardClass = ($ProjectDesignDrawingDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($ProjectDesignDrawingDataValue->design_drawing_document) ? base_url('uploads/location_document/' . $ProjectDesignDrawingDataValue->design_drawing_document) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($ProjectDesignDrawingDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectDesignDrawingDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div>
              <?php } ?>



               <!--=========================== Mislenious Project Documents (Other Documents) ===========================================-->

               <?php if($documentType == 'OtherDocument'){?>

             <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>Mislenious Project Documents (Other Documents) <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>

              </div>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> Other Documents
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">
                    <?php 
                     foreach($ProjectOtherDocumentsData as $ProjectOtherDocumentsDataValue){
                        $cardClass = ($ProjectOtherDocumentsDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($ProjectOtherDocumentsDataValue->document_name) ? base_url('uploads/location_document/' . $ProjectOtherDocumentsDataValue->document_name) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectOtherDocumentsDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($ProjectOtherDocumentsDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectOtherDocumentsDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?> 
                </div>
              </div>
              <?php } ?>
              <!--=========================== KML ===========================================-->
               <?php if($documentType == 'KML'){?>
             <div class="document-file-card bg-light-sky mb-2">
              <div class="header-title-tab">
                <h2><i class="fa-solid fa-file-import"></i>KML <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
              </div>
              <div class="header-document-card card-hide">
                <h3 class="subheading-project-title">
                  <span>
                    <i class="fa-solid fa-layer-group"></i> KML
                    <i class="fa-solid fa-chevron-up toggle-icon"></i>
                  </span>
                </h3>
                <div class="card-container">
                     <?php foreach($ProjectDesignDrawingData as $ProjectDesignDrawingDataValue){
                        $cardClass = ($ProjectDesignDrawingDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                    ?>
                    <div class="custom-card  <?=  $cardClass?>">
                      <div class="card-top">
                        <a href="<?= !empty($ProjectKMLDataValue->location_data) ? base_url('uploads/location_document/' . $ProjectKMLDataValue->location_data) : '#' ?>"  target="_blank">
                        <span class="file-icon"><i class="fa-solid fa-file-pdf"></i></span>
                        </a>
                      </div>
                      <div class="card-bottom">
                        <div class="field"><span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->project_title; ?></span></div>
                        <div class="field"><span class="label-icon" title="Agency"><i class="fas fa-building"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->agency_name; ?></span></div>
                       <div class="field"><span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span><span class="value"><?= $ProjectDesignDrawingDataValue->created_by ?? '--'; ?></span></div>
                            <div class="field"><span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span><span class="value"><?= 
                                                    !empty($ProjectDesignDrawingDataValue->created_on) ? date("d-m-Y h:i:s A", strtotime($ProjectDesignDrawingDataValue->created_on)): '--'; 
                                                ?></span></div>
                      </div>
                    </div>
                   <?php } ?>
                </div>
              </div>
              <?php } ?>
         <?php if($documentType == 'photoAndVideo'){?>
            <div class="document-file-card photos-card-container bg-light-sky mb-2">
                <div class="header-title-tab">
                    <h2><i class="fa-solid fa-file-import"></i>Project Photo & Video <span class="toggle-accordian-btn stretched-link" id="documentsAccordianBtn"><i class="fa-solid fa-caret-down"></i><i class="fa-solid fa-caret-up"></i></span></h2>
                    <div class="search-box ">
                      <input type="text" id="projectSearch" class="m-3 p-3 form-control form-control-sm width-stretch" placeholder="Search by Project Title..." >
                  </div>
                </div>
               
                <div class="card-container">
                   <?php 
                        foreach ($ProjectPhotoAndVideoData as $ProjectPhotoAndVideoDataValue) {
                            $cardClass = ($ProjectPhotoAndVideoDataValue->status == 'Uploaded') ? 'custom-card-border-green' : 'custom-card-border-red';
                             if (!empty($ProjectPhotoAndVideoDataValue->photo_name)) {
                                $fileName = $ProjectPhotoAndVideoDataValue->photo_name;
                                $fileUrl = base_url('/uploads/location_document/' . $fileName);
                                // Check file extension
                              }else{
                                    $fileName = '';
                                    $fileUrl = base_url('new_assets/images/thumbnail-image.png');
                              }
                                // Check file extension
                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
                                $isVideo = in_array($ext, $videoExtensions);
                                if(!$isVideo && !empty($ProjectPhotoAndVideoDataValue->photo_name)){
                                  $webImageName = pathinfo($fileName, PATHINFO_FILENAME);
                                  $fileUrl = base_url('/uploads/location_document/' .$webImageName.'.webp');
                                }
                        ?>
                            <div class="custom-card <?= $cardClass ?>"> 
                                <div class="card-top">
                                    <div class="media <?= $isVideo ? 'videos' : '' ?>">
                                        <?php if ($isVideo): ?>
                                                <video class="video-thumb" preload="metadata" muted playsinline>
                                                    <source src="<?= $fileUrl ?>#t=0.1" type="video/mp4">
                                                    Your browser does not support HTML video.
                                                </video>
                                                <span class="play-icon"><i class="fa-solid fa-circle-play"></i></span>
                                        <?php else: ?>
                                                <img src="<?= $fileUrl ?>" alt="Document Preview">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-bottom">
                                    <div class="field">
                                        <span class="label-icon" title="Department"><i class="fas fa-sitemap"></i></span>
                                        <span class="value"><?= $ProjectPhotoAndVideoDataValue->project_title; ?></span>
                                    </div>
                                    <div class="field">
                                        <span class="label-icon" title="Agency"><i class="fas fa-building"></i></span>
                                        <span class="value"><?= $ProjectPhotoAndVideoDataValue->agency_name ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="field">
                                      <span class="label-icon" title="Project"><i class="fas fa-tasks"></i></span>
                                      <span class="value"><?= $ProjectPhotoAndVideoDataValue->created_by ?? 'N/A'; ?></span></div>

                                    <div class="field">
                                        <span class="label-icon" title="Last Updated Date"><i class="fas fa-calendar-alt"></i></span>
                                        <span class="value"><?= 
                                                !empty($ProjectPhotoAndVideoDataValue->photo_created_on) 
                                                    ? date("d-m-Y h:i:s A", strtotime($ProjectPhotoAndVideoDataValue->photo_created_on)) 
                                                    : 'N/A'; 
                                            ?></span>
                                    </div>
                                     <div class="view-all-icon">
                                       <button type="button" 
                                                class="btn btn-sm btn-info viewPhotosBtn" 
                                                data-projectid="<?= $ProjectPhotoAndVideoDataValue->project_id; ?>"   data-title_label='Project Photo & Video'  >
                                          <i class="fa-solid fa-eye"></i> View All
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>          
                </div>
            </div>
            <?php } ?>



<script>

  $(document).ready(function() {
    $("#projectSearch").on("keyup", function() {
        var value = $(this).val().toLowerCase(); 
        $(".card-container .custom-card").filter(function() {
            var projectTitle = $(this).find(".card-bottom .field:first-child .value").text().toLowerCase();
            
            $(this).toggle(projectTitle.indexOf(value) > -1);
        });
    });
});
</script>


          
     