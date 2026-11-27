<div class="card-body">

    <div class="row">
        <div class="col-md-7 text-center mt-1">
            <div class=" row monthss d-flex">
                <div class="col-md-8">
                    <div class=" row monthss d-flex">
                        <?php
                        $available_month = date('m');
                        $available_year = date('Y');
                        $monthArr = [];
                        foreach ($month as $key => $value) {
                            $monthArr[] = date('m', strtotime($value['rod_date']));
                        }

                        $uni_mo =  array_unique($monthArr);

                        $commonmonth = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November ", "December");
                        foreach ($commonmonth as $key => $value) {
                        ?>
                            <div onclick="rodFunction(<?= ($key + 1) ? $key + 1 : ''; ?>,<?= ($year) ? $year : '' ?>)" class="col-md-6 mx_width month_div_class month_<?= $key + 1 ?> <?php if (($key + 1) == $available_month && ($year == $available_year)) {
                                                                                                                                                                                            echo 'mon_active';
                                                                                                                                                                                        } ?> de_active">
                                <span class=""><?= $value; ?> </span>
                            </div>
                        <?php  } ?>
                    </div>

                </div>
                <div class="col-md-4"></div>

            </div>



        </div>
        <div class="col-md-5 text-center" style="margin-left:-70px;padding-right: 40px;">
            <div class="row">
                <div class="col-md-6 greed_ht">
                    <p class="meeting_txt"> <span class="m_txt">Meeting Date </span> </p>
                </div>
                <div class="col-md-6 greed_ht ml_20">
                    <P class="meeting_txt"><span class="m_txt">MoM Document</span></P>
                </div>
            </div>


            <div class="scrolrr">


                <div class="" id="roddatabyajax<?= ($year) ? $year : '' ?>">
                    <div style="position: relative; border: 1px dotted #cccccc;padding: 0px;margin-top:2rem; width:305px;">
                        <div> <img src="<?php echo base_url('assets/public/images/not_foud_incon.png'); ?>" style="width:77%;object-fit:cover;margin-left:-30px;"></div>
                        <div class="">
                            <ul class="not_font" style="margin-left:-50px;">
                                <li style="list-style: none;">No Data Found </li>

                            </ul>
                        </div>
                    </div>
                </div>



            </div>


        </div>

    </div>



</div>