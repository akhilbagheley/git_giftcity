 <table id="tableFirst" class=" table table-striped table-bordered">
   <thead class="header-light">
     <tr>
       <th><?= $this->lang->line('s_no') ?></th>
       <th>User Agency</th>
       <th>Officer Name , Designation </th>
       <th>Email </th>
       <th>Mobile </th>
       <th>District</th>
       <th>Status</th>
       <th> <?= $this->lang->line('action') ?> </th>
     </tr>
   </thead>
   <tbody>
     <?php
      $s_no = 1;
      if (!empty($listData)) {
        foreach ($listData as $row) {
          $agencyName = getAgencyNameById($row->officer_agency);
      ?>
         <tr>
           <td><?= $s_no++; ?></td>
           <td><?= htmlspecialchars($agencyName); ?></td>
           <td><?= htmlspecialchars($row->officer_name); ?>, <?= htmlspecialchars($row->officer_designation); ?>
           </td>
           <td><?= htmlspecialchars($row->user_email); ?></td>
           <td><?= htmlspecialchars($row->user_mobile); ?></td>
           <td><?= htmlspecialchars($row->district_name); ?></td>
           <td>
             <div class="status status-wrapper">
               <span class="<?= ($row->status == 1) ? 'text-success' : 'text-danger' ?>">
                 <?= ($row->status == 1) ? $this->lang->line('active') : $this->lang->line('inactive'); ?>
               </span>
             </div>

           </td>
           <td>
             <div class="tbl-btn-toolbar tooltip-toolbar"> 
               <!-- Toggle Status -->
               <?php if ($row->status == 1): ?>
                 <a href="javascript:void(0);"
                   class="text-warning toggle-status btn-icon tooltip-text"
                   data-id="<?= $row->id ?>"
                   data-status="1"
                   data-title="Set Inactive">
                   <i class="fa fa-ban"></i>
                 </a>
               <?php else: ?>
                 <a href="javascript:void(0);"
                   class="text-success toggle-status btn-icon tooltip-text"
                   data-id="<?= $row->id ?>"
                   data-status="0"
                   data-title="Set Active">
                   <i class="fa fa-check"></i>
                 </a>
               <?php endif; ?> 
               <!-- Delete -->
               <a href="javascript:void(0);"
                 class="text-danger delete-row btn-icon tooltip-text"
                 data-id="<?= $row->id ?>"
                 data-title="Delete">
                 <i class="fa fa-trash"></i>
               </a> 
             </div>
           </td>
         </tr>
     <?php
        }
      }
      ?>
   </tbody>

 </table>