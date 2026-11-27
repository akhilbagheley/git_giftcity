<div class="card-body">
    <div class="newTableTocalculate" id="donorAgencyList">
        <table
            class="datatable table table-striped table-bordered task_table_list">
            <thead class=" text-left col-md-12">
                <tr>
                    <th scope="col" class="sno" width="3%">S.No.</th>
                    <th scope="col" width="30%">Funding Agency</th>
                    <th width="20%" scope="col">Fund Sanctioned (₹)</th>
                    <th width="20%" scope="col">Fund Released (₹)</th>
                    <th width="20%" scope="col">Fund Utilized (₹)</th>
                    <th scope="col" width="5%">Action</th>
                </tr>
            </thead>
            <tbody class="donor_agency_rows" id="donor_agency_rows">
                <?php if (!empty($selected_donor_agency)) {
                    $i = 0;
                    $selected_donar_agency_id = 0;
                    foreach ($selected_donor_agency as $donarVal) {
                        $i++; ?>
                        <tr class="tr_donor_agency">
                            <td><span class="donor_sr"><?php echo $i; ?> </span></td>
                            <td>
                                <select
                                    class="inner form-control nameofAgecy donar_agency_id"
                                    id="donar_agency_id" name="donar_agency_id[]">
                                    <option value=""> Select Funding Agency</option>
                                    <?php if (!empty($selectedAgenciesList)) {
                                        foreach ($selectedAgenciesList as $agencyVal) {
                                            if ($agencyVal->agency_id == $donarVal->agency_id) {
                                                $selected_donar_agency_id = $agencyVal->agency_id;
                                            } ?>
                                            <option value="<?php echo $agencyVal->agency_id;?>"
                                                <?php if ($agencyVal->agency_id == $donarVal->agency_id) {
                                                    echo 'selected';
                                                } ?>>
                                                <?php echo $agencyVal->agency_name;?>
                                            </option>
                                    <?php }
                                    } ?>
                                </select>
                                <span class="err_cls" id="err_donar_agency_id"></span>
                            </td>

                            <td>
                                <input type="text"
                                    class="fund_sanctioned_amount red-tooltip w-100 form-control"
                                    data-placement="bottom" type="button"
                                    title="Enter Fund Sanctioned"
                                    id="fund_sanctioned_amount"
                                    name="fund_sanctioned_amount[]"
                                    value="<?php echo $donarVal->fund_sanctioned_amount;?>"
                                    onkeypress="onlynumeric(event)">
                                <span class="err_cls"
                                    id="err_fund_sanctioned_amount"></span>
                            </td>

                            <td>
                                <input type="text"
                                    class="donar_amount_donated red-tooltip w-100 form-control"
                                    data-placement="bottom" type="button"
                                    title="Enter Fund Released"
                                    id="donar_amount_donated"
                                    name="donar_amount_donated[]"
                                    value="<?php echo $donarVal->donar_amount_donated;?>"
                                    onkeypress="onlynumeric(event)">
                                <span class="err_cls"
                                    id="err_donar_amount_donated"></span>
                            </td>

                            <td>
                                <?php
                                // get donar agency utilized amount
                                $amountUtilized = 0;
                                if (isset($project) && !empty($project)) {
                                    $amountUtilized = $this->CommonMdl->getDonarAgencyAmountUtlized($project->project_id, $selected_donar_agency_id);
                                }
                                ?>
                                <input type="text"
                                    class="disableCls donar_amount_utilised form-control"
                                    id="donar_amount_utilised"
                                    name="donar_amount_utilised[]"
                                    value="<?php echo ($amountUtilized); ?>"
                                    onkeypress="onlynumeric(event)" readonly />
                                <span class="err_cls"
                                    id="err_donar_amount_utilised"></span>
                            </td>
                            <td>
                                <div class="flexRow">
                                    <div class="input-field add_sec_txt_tool mile_based_add"
                                        style="display:<?php if (count($selected_donor_agency) == $i) {
                                                            echo 'block';
                                                        } else {
                                                            echo 'none';
                                                        } ?>">
                                        <span class="tooltips_hover relative" id="">
                                            <i class="viewOnly fa fas fa-plus red-tooltip"
                                                data-placement="bottom" type="button"
                                                id="" name="" title="Add funding Agency"
                                                style="color: #28a319!important;"
                                                aria-hidden="true"></i>
                                        </span>
                                    </div>
                                    <div class="input-field add_sec_txt_tool mile_based_remove"
                                        style="display:<?php if (count($selected_donor_agency) != $i) {
                                                            echo 'block';
                                                        } else {
                                                            echo 'none';
                                                        } ?>">
                                        <span class=" tooltips_hover relative">
                                            <i class="viewOnly fas fa-trash-alt red-tooltip"
                                                data-placement="bottom" type="button"
                                                id="" name=""
                                                title="Delete funding Agency"
                                                style="color:red !important;"></i>
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr class="tr_donor_agency">
                        <td><span class="donor_sr">1 </span></td>
                        <td>
                            <select
                                class="inner form-control nameofAgecy donar_agency_id"
                                id="donar_agency_id" name="donar_agency_id[]">
                                <option value=""> Select Funding Agency</option>
                                <?php if (!empty($selectedAgenciesList)) {
                                    foreach ($selectedAgenciesList as $agencyVal) {
                                        if ($agencyVal->agency_role_id == 4) {
                                ?>
                                            <option value="<?php echo $agencyVal->agency_id; ?>">
                                                <?php echo $agencyVal->agency_name; ?>
                                            </option>
                                <?php }
                                    }
                                } ?>
                            </select>
                            <span class="err_cls" id="err_donar_agency_id"></span>
                        </td>
                        <td>
                            <input type="text"
                                class="fund_sanctioned_amount red-tooltip w-100 form-control"
                                data-placement="bottom" type="button"
                                title="Enter Fund Sanctioned"
                                id="fund_sanctioned_amount"
                                name="fund_sanctioned_amount[]" value=""
                                onkeypress="onlynumeric(event)">
                            <span class="err_cls"
                                id="err_fund_sanctioned_amount"></span>
                        </td>
                        <td>
                            <input type="text"
                                class="donar_amount_donated red-tooltip w-100 form-control"
                                data-placement="bottom" type="button"
                                title="Enter Fund Released"
                                id="donar_amount_donated"
                                name="donar_amount_donated[]" value=""
                                onkeypress="onlynumeric(event)">
                            <span class="err_cls"
                                id="err_donar_amount_donated"></span>
                        </td>
                        <td>
                            <input type="text"
                                class="disableCls donar_amount_utilised form-control"
                                id="donar_amount_utilised"
                                name="donar_amount_utilised[]" value=""
                                onkeypress="onlynumeric(event)" readonly />
                            <span class="err_cls"
                                id="err_donar_amount_utilised"></span>
                        </td>
                        <td>
                            <div class="flexRow">
                                <div
                                    class="input-field add_sec_txt_tool mile_based_add">
                                    <span class="tooltips_hover relative" id="">
                                        <i class="viewOnly fa fas fa-plus red-tooltip"
                                            data-placement="bottom" type="button"
                                            id="" name="" title="Add funding Agency"
                                            style="color: #28a319 !important;"
                                            aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div
                                    class="input-field add_sec_txt_tool mile_based_remove">
                                    <span class=" tooltips_hover relative">
                                        <i class="viewOnly fas fa-trash-alt red-tooltip"
                                            data-placement="bottom" type="button"
                                            id="" name=""
                                            title="Delete funding Agency"
                                            style="color:red!important;"></i>
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>