<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html charset=UTF-8" />
  <title>E-Mailer</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css"
    integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
</head>

<body style=" font-family: Arial, sans-serif;
background-color: #f4f4f4;">
  <table class="container" cellspacing="0" cellpadding="0" border="0" style="width: 100%;
  margin: 0 auto;
  padding: 20px;
  border: 1px solid #dddddd;">
    <tr>
      <td>
        <p style="color: #212529;">Dear <?php if(isset($user_name)){ echo @$user_name . ','; } ?></p>
        <p style="color: #212529;"><?php if(isset($email_msg)){ echo @$email_msg; } ?></p>
      </td>
    </tr>
    <tr>
      <td class="bg-blue" style="border-top:1px solid #000;border-left:1px solid #000;border-right:1px solid #000;border-bottom:0;background: #0159aa;">
        <h1 style="text-align: center; margin-bottom:0; color: #212529;"><img src="<?=base_url('assets/public/images/')?>suvidha_emailerlogo.png" width="150"></h1>
        <p style="text-align: center; margin-top: 0;color: #ffffff;">Suvidha Project Monitoring System</p>
        <table style="width: 100%;padding: 5px;">
          <tr>
            <td class="bg-white" style="border:1px solid #000;padding: 20px;background: #ffffff;">
              <p style="background: #fb9c12;
              text-align: center;
              border-radius: 4px;
              font-size: 18px;
              margin: 15px 0;
              color: #ffffff;
              font-weight: 600;">Details</p>
              <table style="margin: 0 auto;" width="100%">
                <tr>

                  <td colspan="2" width="50%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="10%">
                          <img src="<?=base_url('assets/public/images/')?>center.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="90%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Suvidha Center Name</p>
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;"><?php if(isset($project_title)){ echo @$project_title; } ?></p>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>

                  <td colspan="2" width="50%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="10%">
                            <img src="<?=base_url('assets/public/images/')?>user.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="90%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Updated By: <?php if(isset($updated_by)){ echo @$updated_by; } ?></p>
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Designation: <?php if(isset($updated_by_designation)){ echo @$updated_by_designation; } ?></p>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>

                </tr>

                <tr>

                  <td colspan="1" width="25%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="10%">
                          <img src="<?=base_url('assets/public/images/')?>ticket.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="90%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;line-height:24px;">Ticket Priority:</p>
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;line-height:24px;"><?php if(isset($task_priority)){ echo @$task_priority; } ?></p>
                              </td>
                            </tr>
							<!--
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Name/Activity name*</p>
                              </td>
                            </tr>
							-->
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>

                  <td colspan="1" width="25%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="10%">
                            <img src="<?=base_url('assets/public/images/')?>calender.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="90%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Date of Submission</p>
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;"><?php if(isset($submited_date)){ echo @$submited_date; } ?></p>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>

                  <td colspan="2" width="50%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="10%">
                            <img src="<?=base_url('assets/public/images/')?>calender.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="90%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Description: Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam doloribus impedit voluptatem error quia iusto ipsam, rem est eligendi earum! Eum aliquam quisquam facere illo eveniet voluptate similique delectus voluptas. </p>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>

                </tr>
                <tr>
                <td colspan="4" width="100%" style="font-size: 13px;
                  background: #0159aa;
                  color: #ffffff;
                  border-radius: 4px;">
                    <table width="100%">
                      <tr>
                        <td width="7%">
                            <img src="<?=base_url('assets/public/images/')?>calender.png" style="width: 40px; height: 40px; object-fit: contain;" />
                        </td>
                        <td width="93%">
                          <table width="100%">
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;">Update Remarks: <?php if(isset($task_remarks)){ echo @$task_remarks; } ?></p>
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <p style="margin-bottom:0px; color:#ffffff;"><?php if(isset($task_remarks)){ echo @$task_remarks; } ?></p>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>  
              </tr>

                <tr>
                  <td colspan="4" style="text-align: center;">
                    <p><a href="#"  style="color:0000ee;text-decoration: underline;">Click Here</a> to view Details.</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
        <!-- <p class="bg-img" style=" background: url('<?=base_url('assets/public/images/')?>Banner_emailer1.jpg');
        background-position: center;
        background-size: cover;
        text-align: center;
        padding: 15px 0;
        margin-bottom: 0;
        font-family: 'Poppins', sans-serif;
        font-style: italic;
        font-size: 13px;"><i>Social Impact Done Right</i></p> -->
      </td>
    </tr>
    <tr>
      <td style="border-bottom:1px solid #000;border-left:1px solid #000;border-right:1px solid #000;background: #0159aa; border-top:0;padding-right:8px;padding-left:8px;">
      <img src="<?=base_url('assets/public/images/')?>Banner_emailer2.jpg" style="width:100%;margin:0 auto;" />
      </td>
    </tr>
  </table>
</body>

</html>