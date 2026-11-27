<div class="list-add-table-view-- mb-3 ">
    <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar new-table-wrapper" id="donorAgencyList2">
        <table class="table table-striped table-bordered text-wrap-table mb-0">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Funding Agency</th>
                    <th>Sanction Amount</th>
                    <th>Last Update</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody class="donor_agency_rows_2" id="donor_agency_rows_2">
                <?php
                $total_sanction_amount = 0;
                if (!empty($AgencyFundData)) {


                    $i = 0;
                    foreach ($AgencyFundData as $agency) {
                        $i++;

                        // pull data safely
                        $agency_id = isset($agency['agency_id']) ? $agency['agency_id'] : '';
                        $agency_name = isset($agency['agency_name']) ? $agency['agency_name'] : '';
                        $sanction_amount = isset($agency['fund_sanctioned_amount']) ? $agency['fund_sanctioned_amount'] : '';
                        $map_id = isset($agency['donar_agency_mapping_id']) ? $agency['donar_agency_mapping_id'] : '';
                        $total_sanction_amount += floatval($sanction_amount);

                        // if your table column name is 'id', then replace mapping_id with id
                ?>
                        <tr class="tr_donor_agency_2">

                            <!-- SR NO -->
                            <td><span class="donor_sr_2"><?= $i ?></span></td>

                            <!-- AGENCY NAME -->
                            <td><?= $agency_name ?>
                                <input type="hidden" name="donar_agency_id[]" value="<?= $agency_id ?>">
                                <input type="hidden" name="donar_agency_mapping_id[]" value="<?= $map_id ?>">
                            </td>

                            <!-- SANCTION AMOUNT (editable) -->
                            <td>
                                <!-- Input View (hidden by default) -->
                                    <input type="text"
                                        class="form-control sanction_amount_input d-none"
                                        name="sanction_amount[]"
                                        value="<?= $sanction_amount ?>"
                                        onkeypress="onlynumeric(event)">
                                <div class="amount-td-wrapper">
                                    <div class="amount-number sanction_amount_text"> <?= moneyFormatIndia($sanction_amount) ?></div>
                                    <div class="amount-words"> <?= numberToIndianWords($sanction_amount).'' ?></div>
                                </div> 
                            </td>
                            <td>
                             <?= showCreatedOrUpdatedDate($agency['created_on'],$agency['updated_on'] )?>

                            </td>
                            <!-- ACTION BUTTON (EDIT) -->
                            <td>
                                 <div class="tbl-btn-toolbar">
                                    <!-- EDIT -->
                                    <a href="javascript:void(0);"
                                    class="btn-icon text-primary editFundAgencyBtn">
                                    <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- SAVE -->
                                     <a href="javascript:void(0);"  data-agencyid="<?= $agency_id ?>" data-mappingid="<?= $map_id ?>" class="btn-icon text-success saveFundAgencyBtn d-none">
                                        <i class="fa fa-check"></i>
                                    </a>
                                   
                                </div>
                            </td>



                        </tr>
                <?php
                    } // foreach
                } // if 
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-right text-secondary"><b>Total Sanction Amount</b></td>
                    <td colspan="4">
                        <b id="totalSanctionAmount"><?= moneyFormatIndia($total_sanction_amount) ?></b>
                        <span class="amount-text-name"><?= numberToIndianWords($total_sanction_amount) ?></span>
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>
</div>