 <div class="card shadow-none rounded-4 m-0 simastha-card">
     <div class="card-body p-2">
         <div class="accordion filter-accordian dark-accordian-title" id="tabAccordianView">
             <a class="accordian-btn" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCountTabsView"
                 aria-expanded="true" aria-controls="collapseFilterCountTabsView">
                 <i class="bi bi-table"></i>
                 <span>Department Wise Summary</span>
             </a>
             <div id="collapseFilterCountTabsView" class="collapse show" aria-labelledby="headingFilterCount"
                 data-parent="#tabAccordianView">
                 <div class="filter-accordian-content pt-2 ">
                     <div class="table-view-tab">
                         <table class="table table-responsive inner-tab-table px-2 mb-0">
                             <thead>
                                 <tr>
                                     <th scope="col" style="width: 23%;">
                                         <div class="tbl-card">
                                             <p>Department Name</p>
                                         </div>
                                     </th>
                                     <th scope="col">
                                         <div class="tbl-card">
                                             <p>Total Project Proposed</p>
                                         </div>
                                     </th>
                                     <th scope="col">
                                         <div class="tbl-card">
                                             <p>Total Project Sanctioned</p>
                                         </div>
                                     </th>
                                     <!-- <th scope="col">
                                         <div class="tbl-card">
                                             <p>Technical Sanction Pending</p>
                                         </div>
                                     </th>
                                     <th scope="col">
                                         <div class="tbl-card">
                                             <p>Administrative Approval Pending</p>
                                         </div>
                                     </th> -->
                                     <th scope="col">
                                         <div class="tbl-card">
                                             <p>Tender Pending</p>
                                         </div>
                                     </th>
                                     <th scope="col">
                                         <div class="tbl-card">
                                             <p>Work Order Pending</p>
                                         </div>
                                     </th>
                                 </tr>
                             </thead>
                             <?php if (isset($departmentWiseDataList) && !empty($departmentWiseDataList)) {
                                    foreach ($departmentWiseDataList as $dkey => $department) { ?>
                                     <tbody style="top:<?= $dkey + 1 ?>0px">
                                         <tr>
                                             <td scope="row"><?= $department->agency_name ?></td>
                                             <!-- <td <//?php if ($department->totalProjectCnt > 0) { ?>onclick="departmentWiseData('Total_Project_Proposed','</?= $department->agency_id ?>')" style="cursor:pointer;" </?php } ?>></?= $department->totalProjectCnt ?></td> -->
                                             <td><?= $department->totalProjectCnt ?></td>
                                             <td <?php if ($department->totalSanctionProject > 0) { ?> onclick="departmentWiseData('Total_Project_Sanctioned','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalSanctionProject ?></td>
                                             <!-- <td <?php if ($department->technicalPending > 0) { ?> onclick="departmentWiseData('Technical_Sanction_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->technicalPending ?></td> -->
                                             <!-- <td <?php if ($department->totalAAPending > 0) { ?> onclick="departmentWiseData('Administrative_Approval_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->totalAAPending ?></td> -->
                                             <td <?php if ($department->tenderPending > 0) { ?> onclick="departmentWiseData('Tender_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->tenderPending ?></td>
                                             <td <?php if ($department->workOrderPending > 0) { ?> onclick="departmentWiseData('Work_Order_Pending','<?= $department->agency_id ?>')" style="cursor:pointer;" <?php } ?>><?= $department->workOrderPending ?></td>
                                         </tr>
                                     </tbody>
                                 <?php  }
                                } else { ?>
                                 <tbody>
                                     <tr>
                                         <th scope="row"></th>
                                         <td></td>
                                         <td></td>
                                         <td> <?= $this->lang->line('no'); ?> record found!</td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                 </tbody>
                             <?php } ?>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>