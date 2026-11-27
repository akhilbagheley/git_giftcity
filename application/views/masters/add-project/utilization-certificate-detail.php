   <div class="simhasth-dialouge-box">
       <div class="simhasth-dialouge-body">
           <div class="simhasth-dialouge-header">
               <h2 class="dialouge-title">UC Details</h2>
               <span class="dialouge-close-btn dialougeCloseBtn">
                   <i class="mdi mdi-close"></i>
               </span>
           </div>
           <div class="dialouge-content-box">
               <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper mb-3">
                   <table class="table table-striped table-bordered text-wrap-table mb-0">
                       <thead>
                           <tr>
                               <th>Sr.No</th>
                               <th>UC Amount</th>
                               <th>UC Date</th>
                               <th>Document</th>
                               <th>Remark</th>
                               <th>Last Updated Date</th>
                               <th>Action</th>
                           </tr>
                       </thead>
                       <tbody>
                           <?php
                            $i = 1;
                            if (!empty($ucList)) {
                                foreach ($ucList as $row) { ?>

                                   <tr>
                                       <td data-title="Sr.No"><?= $i++; ?></td>
                                       <td data-title="UC Amount"><?= moneyFormatIndia($row->uc_amount); ?></td>
                                       <td data-title="UC Date"><?= $row->uc_date; ?></td>
                                       <td data-title="Document">
                                           <?php if (!empty($row->uc_document)) { ?>
                                               <div class="tbl-btn-toolbar tooltip-toolbar">
                                                   <a href="<?= base_url('uploads/project_document/' . $row->uc_document); ?>" data-title="View Documents" target="_blank" class="btn-icon scroll__up_bt text-primary tooltip-text">
                                                       <i class="fa fa-file-pdf text-danger"></i>
                                                   </a>
                                               </div>
                                           <?php } ?>
                                       </td>
                                       <td data-title="Remark"><?= $row->remark; ?></td>

                                        <td data-title="Last Updated Date"> <?= showCreatedOrUpdatedDate($row->created_on,$row->updated_on )?></td>

                                       <td data-title="Action">
                                           <div class="tbl-btn-toolbar tooltip-toolbar">

                                               <a href="javascript:void(0);" data-title="Edit Details"
                                                   class="btn-icon scroll__up_bt text-primary tooltip-text editUCBtn"
                                                   data-uc-id="<?= $row->id; ?>"
                                                   data-agency="<?= $row->agency_id; ?>"
                                                   data-amount="<?= moneyFormatIndia($row->uc_amount); ?>"
                                                   data-date="<?= $row->uc_date; ?>"
                                                   data-remark="<?= htmlspecialchars($row->remark); ?>"><i class="fas fa-edit"></i></a>
                                                   <a href="javascript:void(0);" data-title="Delete"
                                                   class="btn-icon text-danger tooltip-text DeleteUCBtn"   data-uc-id="<?= $row->id; ?>"><i class="fa fa-trash"></i></a>
                                           </div>
                                       </td>
                                   </tr>

                               <?php
                                }
                            } else { ?>
                               <tr>
                                   <td colspan="6" class="text-center">No UC Records Found</td>
                               </tr>
                           <?php } ?>
                       </tbody>
                   </table>
               </div>
               <div class="btn-toolbar justify-content-end">
                <button type="button" class="dialougeCloseBtn btn btn-secondary">Close</button>
               </div>
           </div>
       </div>
   </div>