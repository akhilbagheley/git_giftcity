 <table id="tableFirst" class="table table-striped table-bordered" style="width: 100% !important;">
     <thead>
         <tr>
             <th class="text-center"><?= $this->lang->line('s_no') ?></th>
             <th class="text-left"><?= $this->lang->line('project') ?></th>
             <th class="text-left">Agency</th>

             <th class="text-left">Total Document</th>
             <th class="text-left bg-light-success">Total Uploaded</th>
             <th class="text-left bg-light-red">Pending</th>

             <th class="text-left"><?= $this->lang->line('simhasth_committee_approval'); ?> status</th>
             <th class="text-left"><?= $this->lang->line('simhasth_committee_approval'); ?> document status</th>

             <th class="text-left"><?= $this->lang->line('cs_committee_approval'); ?> status</th>
             <th class="text-left"><?= $this->lang->line('cs_committee_approval'); ?> document status</th>

             <th class="text-left"><?= $this->lang->line('mantri_parishad_approval'); ?> status</th>
             <th class="text-left"><?= $this->lang->line('mantri_parishad_approval'); ?> document status</th>

             <th class="text-left"><?= $this->lang->line('sfc_efc_psc_approvals'); ?> status</th>
             <th class="text-left"><?= $this->lang->line('sfc_efc_psc_approvals'); ?> document status</th>

             <th class="text-left">DPR status</th>
             <th class="text-left">DPR document status</th>

             <th class="text-left">Tender status</th>
             <th class="text-left">Tender document status</th>

             <th class="text-left">Design & Drawing status</th>
             <th class="text-left">Design & Drawing document status</th>

             <th class="text-left">financial status</th>
             <th class="text-left">financial document status</th>

             <th class="text-left">LOI Issued status</th>
             <th class="text-left">LOI Issued document status</th>

             <th class="text-left">Agreement status</th>
             <th class="text-left">Agreement document status</th>

             <th class="text-left">Work Order status</th>
             <th class="text-left">Work Order document status</th>

         </tr>
     </thead>

     <tbody>
         <?php
            $s_no = 1;
            if (!empty($projectDocumentData)) {
                // print_data($projectDocumentData);
                foreach ($projectDocumentData as $row) {
                 
                                // --- Counters Initialize Karein ---
                      

                       $totalCompletedStages = 0;
                        $uploadedCount = 0;

                        // 1. Divisional Committee
                        if ($row->divisional_committee_status === 'Completed') {
                            $totalCompletedStages++;
                            if ($row->divisional_committee_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 2. CS Committee
                        if ($row->cs_committee_status === 'Completed') {
                            $totalCompletedStages++;
                            if ($row->cs_committee_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 3. Mantri Parishad
                        if ($row->mantri_status === 'Completed') {
                            $totalCompletedStages++;
                            if ($row->mantri_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 4. SFC/EFC/PSC
                        if ($row->sfc_status === 'Completed') {
                            $totalCompletedStages++;
                            if ($row->sfc_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // design and drawing

                         if ($row->design_drawing_status === 'Yes') {
                            $totalCompletedStages++;
                            if ($row->design_drawing_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 5. DPR (Note: Yahan status 'Prepared' hota hai)
                        if ($row->dpr_status === 'Prepared') {
                            $totalCompletedStages++;
                            if ($row->dpr_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 8. Tender (Note: Yahan status 'Yes' hota hai)
                        if ($row->tender_status === 'Yes') {
                            $totalCompletedStages++;
                            if ($row->tender_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 9. Financial Sanction
                        if ($row->financial_status === 'Completed') {
                            $totalCompletedStages++;
                            if ($row->financial_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 10. LOI Issued (Note: Status 'Yes')
                        if ($row->loi_status === 'Yes') {
                            $totalCompletedStages++;
                            if ($row->loi_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 11. Agreement (Note: Status 'Yes')
                        if ($row->agreement_status === 'Yes') {
                            $totalCompletedStages++;
                            if ($row->agreement_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // 12. Work Order (Note: Status 'Yes')
                        if ($row->work_order_status === 'Yes') {
                            $totalCompletedStages++;
                            if ($row->work_order_doc_status === 'Uploaded') { $uploadedCount++; }
                        }

                        // Final Pending Calculation
                        $pendingCount = $totalCompletedStages - $uploadedCount;



            ?>
                 <tr>
                     <td class="text-center" data-title="<?= $this->lang->line('s_no') ?>"><?= $s_no++; ?></td>
                     <td data-title="Project"><?= !empty($row->project_title) ? $row->project_title : ''; ?></td>
                     <td data-title="agency_name"><?= !empty($row->agency_name) ? $row->agency_name : ''; ?></td>

                     <td class="text-center"><b><?= $totalCompletedStages; ?></b></td>
                    <td class="text-center">
                        <span class="badge bg-green" style="font-size: 14px;"><?= $uploadedCount; ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-red" style="font-size: 14px;"><?= $pendingCount; ?></span>
                    </td>


                     <!-- /* ================= Divisional Committee ================= */ -->


                     <?php
                        $DivisinaldocText  = '';
                        $DivisinaldocClass = '';

                        if ($row->divisional_committee_status === 'Completed') {

                            if ($row->divisional_committee_doc_status === 'Uploaded') {
                                $DivisinaldocText  = 'Uploaded';
                                $DivisinaldocClass = 'bg-green text-white';
                            } else {
                                $DivisinaldocText  = 'Not Uploaded';
                                $DivisinaldocClass = 'bg-red text-white';
                            }
                        } elseif ($row->divisional_committee_status === 'Not Required') {
                            $DivisinaldocText  = '';
                            $DivisinaldocClass = '';
                        } else {

                            $DivisinaldocText  = $row->divisional_committee_status;
                            $DivisinaldocClass = '';
                        }
                         $divisional_committee_doc_path = $pagesdivisional_committee_doc_path = '';
                        if(!empty($row->divisional_committee_doc_path)){
                            $divisional_committee_doc_path = base_url($row->divisional_committee_doc_path);
                           $pagesdivisional_committee_doc_path = count_pdf_pages($row->divisional_committee_doc_path);
                        }
                       
                        ?>
                     <td data-title="Divisional Committee Status">
                         <?= $row->divisional_committee_status; ?>
                        
                     </td>

                     <td data-title="Divisional Committee Document Status" class="<?= $DivisinaldocClass; ?>">
                         <?= $DivisinaldocText; ?> <br>
                          <?php if ($pagesdivisional_committee_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $divisional_committee_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesdivisional_committee_doc_path; ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!-- /* ================= CS Committee ================= */ -->

                     <?php
                        $CSdocText  = '';
                        $CSdocClass = '';

                        if ($row->cs_committee_status === 'Completed') {

                            if ($row->cs_committee_doc_status === 'Uploaded') {
                                $CSdocText  = 'Uploaded';
                                $CSdocClass = 'bg-green text-white';
                            } else {
                                $CSdocText  = 'Not Uploaded';
                                $CSdocClass = 'bg-red text-white';
                            }
                        } elseif ($row->cs_committee_status === 'Not Required') {
                            $CSdocText  = '';
                            $CSdocClass = '';
                        } else {
                            // Pending / Not Updated
                            $CSdocText  = $row->cs_committee_status;
                            $CSdocClass = '';
                        }

                          $cs_committee_doc_path = $pagescs_committee_doc_path = '';
                        if(!empty($row->cs_committee_doc_path)){
                            $cs_committee_doc_path = base_url($row->cs_committee_doc_path);
                           $pagescs_committee_doc_path = count_pdf_pages($row->cs_committee_doc_path);
                        }
                        ?>

                     <td data-title="CS Committee Status">
                         <?= $row->cs_committee_status; ?>
                     </td>

                     <td data-title="CS Committee Document Status" class="<?= $CSdocClass; ?>">
                         <?= $CSdocText; ?>
                          <?php if ($pagescs_committee_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $cs_committee_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagescs_committee_doc_path; ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!--==================== Mantri Parishad=================== -->
                     <?php
                        $MantridocText  = '';
                        $MantridocClass = '';

                        if ($row->mantri_status === 'Completed') {

                            if ($row->mantri_doc_status === 'Uploaded') {
                                $MantridocText  = 'Uploaded';
                                $MantridocClass = 'bg-green text-white';
                            } else {
                                $MantridocText  = 'Not Uploaded';
                                $MantridocClass = 'bg-red text-white';
                            }
                        } elseif ($row->mantri_status === 'Not Required') {
                            $MantridocText  = '';
                            $MantridocClass = '';
                        } else {
                            // Pending / Not Updated
                            $MantridocText  = $row->mantri_status;
                            $MantridocClass = '';
                        }

                          $mantri_doc_path = $pagesmantri_doc_path = '';
                        if(!empty($row->mantri_doc_path)){
                            $mantri_doc_path = base_url($row->mantri_doc_path) ;
                           $pagesmantri_doc_path = count_pdf_pages($row->mantri_doc_path) ;
                        }
                        ?>

                     <td data-title="Mantri Parishad Status">
                         <?= $row->mantri_status; ?>
                     </td>

                     <td data-title="Mantri Parishad Document Status" class="<?= $MantridocClass; ?>">
                         <?= $MantridocText; ?>
                           <?php if ($pagesmantri_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $mantri_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesmantri_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!--==================== SFC/EFC/PSC PHP Logic =====================-->

                     <?php
                        $SFCdocText  = '';
                        $SFCdocClass = '';

                        if ($row->sfc_status === 'Completed') {

                            if ($row->sfc_doc_status === 'Uploaded') {
                                $SFCdocText  = 'Uploaded';
                                $SFCdocClass = 'bg-green text-white';
                            } else {
                                $SFCdocText  = 'Not Uploaded';
                                $SFCdocClass = 'bg-red text-white';
                            }
                        } elseif ($row->sfc_status === 'Not Required') {
                            // Not Required → blank cell
                            $SFCdocText  = '';
                            $SFCdocClass = '';
                        } else {
                            // Pending / Not Updated
                            $SFCdocText  = $row->sfc_status;
                            $SFCdocClass = '';
                        }
                        
                         $sfc_doc_path = $pagessfc_doc_path = '';
                        if(!empty($row->sfc_doc_path)){
                            $sfc_doc_path = base_url($row->sfc_doc_path) ;
                           $pagessfc_doc_path = count_pdf_pages($row->sfc_doc_path) ;
                        }
                        ?>

                     <td data-title="SFC / EFC / PSC Status">
                         <?= $row->sfc_status; ?>
                     </td>

                     <td data-title="SFC / EFC / PSC Document Status" class="<?= $SFCdocClass; ?>">
                         <?= $SFCdocText; ?>
                          <?php if ($pagessfc_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $sfc_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagessfc_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!--==================== DPR  Logic =====================-->

                     <?php
                        $DPRdocText  = '';
                        $DPRdocClass = '';

                        if ($row->dpr_status === 'Prepared') {

                            if ($row->dpr_doc_status === 'Uploaded') {
                                $DPRdocText  = 'Uploaded';
                                $DPRdocClass = 'bg-green text-white';
                            } else {
                                $DPRdocText  = 'Not Uploaded';
                                $DPRdocClass = 'bg-red text-white';
                            }
                        } else {
                            // Any other DPR status (Pending / Not Started etc.)
                            $DPRdocText  = $row->dpr_status;
                            $DPRdocClass = '';
                        }

                        $dpr_doc_path = $pagesdpr_doc_path = '';
                        if(!empty($row->dpr_doc_path)){
                            $dpr_doc_path = base_url($row->dpr_doc_path) ;
                           $pagesdpr_doc_path = count_pdf_pages($row->dpr_doc_path) ;
                        }
                        ?>

                     <td data-title="DPR Status">
                         <?= $row->dpr_status; ?>
                     </td>

                     <td data-title="DPR Document Status" class="<?= $DPRdocClass; ?>">
                         <?= $DPRdocText; ?>
                          <?php if ($pagesdpr_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $dpr_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesdpr_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!--======================= Tender Published Status ===================================-->

                     <?php
                        $TenderDocText  = '';
                        $TenderDocClass = '';

                        if ($row->tender_status === 'Yes') {

                            if ($row->tender_doc_status === 'Uploaded') {
                                $TenderDocText  = 'Uploaded';
                                $TenderDocClass = 'bg-green text-white';
                            } else {
                                $TenderDocText  = 'Not Uploaded';
                                $TenderDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->tender_status === 'No') {
                            $TenderDocText  = '';
                            $TenderDocClass = '';
                        } else {
                            // Not Updated / Pending etc.
                            $TenderDocText  = $row->tender_status;
                            $TenderDocClass = '';
                        }
                          $tender_doc_path = $pagestender_doc_path = '';
                        if(!empty($row->tender_doc_path)){
                            $tender_doc_path = base_url($row->tender_doc_path) ;
                           $pagestender_doc_path = count_pdf_pages($row->tender_doc_path) ;
                        }
                        ?>

                     <td data-title="Tender Published Status">
                         <?= $row->tender_status; ?>
                     </td>

                     <td data-title="Tender Published Document Status" class="<?= $TenderDocClass; ?>">
                         <?= $TenderDocText; ?>
                          <?php if ($pagestender_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $tender_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagestender_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                                          <!-- ================Work Order =============================-->

                     <?php
                        $designDocText  = '';
                        $designDocClass = '';

                        if ($row->design_drawing_status === 'Yes') {

                            if ($row->design_drawing_doc_status === 'Uploaded') {
                                $designDocText  = 'Uploaded';
                                $designDocClass = 'bg-green text-white';
                            } else {
                                $designDocText  = 'Not Uploaded';
                                $designDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->design_drawing_status === 'No') {
                            $designDocText  = '';
                            $designDocClass = '';
                        } else {
                            $designDocText  = $row->design_drawing_status;
                            $designDocClass = '';
                        }
                          $design_doc_path = $pages_design_doc_path = '';
                        if(!empty($row->design_drawing_doc_path)){
                            $design_doc_path = base_url($row->design_drawing_doc_path) ;
                           $pages_design_doc_path = count_pdf_pages($row->design_drawing_doc_path) ;
                        }
                        ?>

                     <td data-title="Design & Drawing Status">
                         <?= $row->design_drawing_status; ?>
                     </td>

                     <td data-title="Design & Drawing Issued Document Status" class="<?= $designDocClass; ?>">
                         <?= $designDocText; ?>
                          <?php if ($pages_design_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $design_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pages_design_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!--============== Financial Sanction================== -->

                     <?php
                        $FinancialDocText  = '';
                        $FinancialDocClass = '';

                        if ($row->financial_status === 'Completed') {

                            if ($row->financial_doc_status === 'Uploaded') {
                                $FinancialDocText  = 'Uploaded';
                                $FinancialDocClass = 'bg-green text-white';
                            } else {
                                $FinancialDocText  = 'Not Uploaded';
                                $FinancialDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->financial_status === 'Not Required') {
                            $FinancialDocText  = '';
                            $FinancialDocClass = '';
                        } else {
                            // Pending / Not Updated
                            $FinancialDocText  = $row->financial_status;
                            $FinancialDocClass = '';
                        }
                          $financial_doc_path = $pagesfinancial_doc_path = '';
                        if(!empty($row->financial_doc_path)){
                            $financial_doc_path = base_url($row->financial_doc_path) ;
                           $pagesfinancial_doc_path = count_pdf_pages($row->financial_doc_path) ;
                        }
                        ?>
                     <td data-title="Financial Sanction Status">
                         <?= $row->financial_status; ?>
                     </td>

                     <td data-title="Financial Sanction Document Status" class="<?= $FinancialDocClass; ?>">
                         <?= $FinancialDocText; ?>
                           <?php if ($pagesfinancial_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $financial_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesfinancial_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!-- =========================LOI Issued ========================-->

                     <?php
                        $LOIDocText  = '';
                        $LOIDocClass = '';

                        if ($row->loi_status === 'Yes') {

                            if ($row->loi_doc_status === 'Uploaded') {
                                $LOIDocText  = 'Uploaded';
                                $LOIDocClass = 'bg-green text-white';
                            } else {
                                $LOIDocText  = 'Not Uploaded';
                                $LOIDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->loi_status === 'No') {
                            $LOIDocText  = '';
                            $LOIDocClass = '';
                        } else {
                            // Not Updated / Pending etc.
                            $LOIDocText  = $row->loi_status;
                            $LOIDocClass = '';
                        }
                        

                          $loi_doc_path = $pagesloi_doc_path = '';
                        if(!empty($row->loi_doc_path)){
                            $loi_doc_path = base_url($row->loi_doc_path) ;
                           $pagesloi_doc_path = count_pdf_pages($row->loi_doc_path) ;
                        }
                        ?>

                     <td data-title="LOI Issued Status">
                         <?= $row->loi_status; ?>
                     </td>

                     <td data-title="LOI Issued Document Status" class="<?= $LOIDocClass; ?>">
                         <?= $LOIDocText; ?>
                          <?php if ($pagesloi_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $loi_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesloi_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>

                     <!-- ================Agreement Signed =============================-->
                     <?php
                        $AgreementDocText  = '';
                        $AgreementDocClass = '';

                        if ($row->agreement_status === 'Yes') {

                            if ($row->agreement_doc_status === 'Uploaded') {
                                $AgreementDocText  = 'Uploaded';
                                $AgreementDocClass = 'bg-green text-white';
                            } else {
                                $AgreementDocText  = 'Not Uploaded';
                                $AgreementDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->agreement_status === 'No') {
                            $AgreementDocText  = '';
                            $AgreementDocClass = '';
                        } else {
                            $AgreementDocText  = $row->agreement_status;
                            $AgreementDocClass = '';
                        }
                          $agreement_doc_path = $pagesagreement_doc_path = '';
                        if(!empty($row->agreement_doc_path)){
                            $agreement_doc_path = base_url($row->agreement_doc_path) ;
                           $pagesagreement_doc_path = count_pdf_pages($row->agreement_doc_path) ;
                        }
                        ?>

                     <td data-title="Agreement Signed Status">
                         <?= $row->agreement_status; ?>
                     </td>

                     <td data-title="Agreement Signed Document Status" class="<?= $AgreementDocClass; ?>">
                         <?= $AgreementDocText; ?>
                          <?php if ($pagesagreement_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $agreement_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pagesagreement_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>




                     <!-- ================Work Order =============================-->

                     <?php
                        $WorkOrderDocText  = '';
                        $WorkOrderDocClass = '';

                        if ($row->work_order_status === 'Yes') {

                            if ($row->work_order_doc_status === 'Uploaded') {
                                $WorkOrderDocText  = 'Uploaded';
                                $WorkOrderDocClass = 'bg-green text-white';
                            } else {
                                $WorkOrderDocText  = 'Not Uploaded';
                                $WorkOrderDocClass = 'bg-red text-white';
                            }
                        } elseif ($row->work_order_status === 'No') {
                            $WorkOrderDocText  = '';
                            $WorkOrderDocClass = '';
                        } else {
                            $WorkOrderDocText  = $row->work_order_status;
                            $WorkOrderDocClass = '';
                        }
                          $work_order_doc_path = $pageswork_order_doc_path = '';
                        if(!empty($row->work_order_doc_path)){
                            $work_order_doc_path = base_url($row->work_order_doc_path) ;
                           $pageswork_order_doc_path = count_pdf_pages($row->work_order_doc_path) ;
                        }
                        ?>

                     <td data-title="Work Order Issued Status">
                         <?= $row->work_order_status; ?>
                     </td>

                     <td data-title="Work Order Issued Document Status" class="<?= $WorkOrderDocClass; ?>">
                         <?= $WorkOrderDocText; ?>
                          <?php if ($pageswork_order_doc_path > 0){ ?>
                                <span class="badge bg-success">
                                     <a href="<?=  $work_order_doc_path ?>" target="_blank" >
                                    <i class="fa fa-copy"></i> <?= $pageswork_order_doc_path  ?> Pages
                                    </a>
                                </span>
                            <?php } ?>
                     </td>






                 </tr>
         <?php
                }
            }  ?>
     </tbody>

 </table>