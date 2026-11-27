<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html charset=UTF-8" />
  <title>E-Mailer</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css"
    integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    /* CSS styles for your mailer */
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }

    .container {
      width: 700px;
      margin: 0 auto;
      padding: 20px;
      border: 1px solid #dddddd;
    }

    h1 {
      color: #212529;
    }

    h2 {
      background: #fb9c12;
      text-align: center;
      border-radius: 4px;
      font-size: 14px;
      padding: 8px 0;
      color: #ffffff;
      font-weight: 500;
    }

    p {
      color: #212529;
    }

    .info {
      font-size: 13px;
      background: #0159aa;
      color: #ffffff;
      padding: 10px;
      display: flex;
      gap: 10px;
      border-radius: 4px;
    }

    .dblock {
      display: block;
    }

    .button {
      display: inline-block;
      color: #ffffff;
      text-decoration: none;
      border: #F04F23 !important;
      padding: 8px 25px !important;
      font-size: 14px;
      font-weight: 500;
      background: #F04F23 !important;
      box-shadow: 0px 16px 7px rgba(239, 78, 35, 0.01), 0px 9px 6px rgba(239, 78, 35, 0.05), 0px 4px 4px rgba(239, 78, 35, 0.09), 0px 1px 2px rgba(239, 78, 35, 0.1), 0px 0px 0px rgba(239, 78, 35, 0.1) !important;
      border-radius: 4px !important;
    }

    .fas {
      color: #fb9c12;
      font-size: 24px;
      margin-top: 10px;
    }

    .bg-blue {
      background: #0159aa;
    }

    .bg-white {
      background: #ffffff;
    }

    .bg-img {
      background: url("img/Banner-15.png");
      background-position: center;
      background-size: cover;
      text-align: center;
      padding: 15px 0;
      margin-bottom: 0;
    }

    .mb-1 {
      margin-bottom: 5px;
    }


    /* Responsive styles */
    @media screen and (max-width: 600px) {
      .container {
        width: 100% !important;
        padding: 10px !important;
      }
    }
  </style>
</head>

<body>
  <table class="container" cellspacing="0" cellpadding="0" border="0">
    <tr>
      <td>
        <p>Dear User Name*</p>
        <p>This is to notify that invoice with reference ID* has been sent back with additional comments</p>
      </td>
    </tr>
    <tr>
      <td class="bg-blue" style="border:1px solid #000;">  
        <h1 style="text-align: center; margin-bottom:0;"><img src="<?php echo imageToBase64('assets/public/images/suvidha_logo.png'); ?>" width="150"></h1>
        <table style="width: 100%;padding: 5px;">
          <tr>
            <td class="bg-white" style="border:1px solid #000; padding: 20px;">
              <h2>Details</h2>
              <table style="margin: 0 auto;">
                <tr>
                  <td colspan="2" width="50%">
                    <p class="info">
                      <i class="fas fa-file-invoice"></i>
                      <span class="dblock">
                        <span class="dblock mb-1">Service Center Name</span>
                        <span class="dblock">Tata Nagar*</span>
                      </span>
                    </p>
                  </td>
                  <td colspan="2" width="50%">
                    <p class="info">
                      <i class="fas fa-user"></i>
                      <span class="dblock">
                        <span class="dblock mb-1">Contractor: XYZ Constructors</span>
                        <span class="dblock">Name: Rahul Sharma*</span>
                      </span>
                    </p>
                  </td>
                </tr>
                <tr>
                  <td colspan="1" width="25%">
                    <p class="info">
                        <i class="fas fa-rupee-sign"></i>
                      <span class="dblock">
                        <span class="dblock mb-1">Invoice Amount</span>
                        <span class="dblock">₹ 25lakh</span>
                      </span>
                    </p>
                  </td>
                  <td colspan="1" width="25%">
                    <p class="info">
                      <i class="fas fa-calendar"></i>
                      <span class="dblock">
                        <span class="dblock mb-1">Date of Submit</span>
                        <span class="dblock">12-04-2023*</span>
                      </span>
                    </p>
                  </td>
                  <td colspan="2" width="50%">
                    <p class="info">
                      <i class="fas fa-calendar"></i>
                      <span class="dblock">
                        <span class="dblock mb-1">Milestone</span>
                        <span class="dblock">Milestone1</span>
                      </span>
                    </p>
                  </td>
                </tr>
                <tr>
                  <td colspan="4" style="text-align: center;">
                    <p><a href="#">Click Here</a> to view Details.</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
        <p class="bg-img" style="margin-top: 0;"><i style="color: #0159aa;">Social Impact Done Right</i>
          <span class="dblock" style="text-align: center; margin-top: 0;color: #000000;">Suvidha Project Monitoring System</span>
      </p>
      </td>
    </tr>
  </table>
</body>

</html>