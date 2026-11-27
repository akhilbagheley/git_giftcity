<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
  <title>Under Maintenance</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
  <style>
  body { text-align: center; }
  h1 { font-size: 50px; text-align: center;-webkit-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);-moz-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);-ms-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);-o-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);text-transform: uppercase;margin-bottom: 0}
  p{-webkit-text-shadow: 4px 4px 7px rgba(150, 150, 150, 1);-moz-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);-ms-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);-o-text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);text-shadow: 4px 4px 7px rgba(255, 255, 255, 1);line-height: 1.5}
  body { font: 20px Helvetica, sans-serif; color: #333; }
  article {
    display: block;
    text-align: left;
    text-align: center;
    background: #fafafa;
    padding: 40px 75px;
    -webkit-box-shadow: 0 0 5px #222222;
    box-shadow: 0 0 5px #222222;
    border-radius: 0;
    margin: 50px;
  }
  img{margin: 0 auto;}
  span {display: block;font-size: 20px;color: #d45305;}
  div.time{display: inline-block;line-height: 1;padding: 20px;font-size: 40px;}
  #days, #hours, #minutes, #seconds {font-size: 50px;color:#d45305;}
  @media(max-width:768px){
    h1{font-size: 30px;}
    #days, #hours, #minutes, #seconds{font-size: 25px;}
    span {font-size: 15px;}
    div.time{padding: 17px;font-size: 0px;}
    p{font-size: 14px;}
  } 
  @media (max-width:767px){
    h1{font-size: 30px;}
    #days, #hours, #minutes, #seconds{font-size: 25px;}
    span {font-size: 15px;}
    div.time{padding: 17px;font-size: 0px;}
    p{font-size: 14px;}
  }
  @media (max-width:667px){
    h1{font-size: 22px;}
    div.time{padding: 10px;font-size: 0px;}
    #days, #hours, #minutes, #seconds{font-size: 20px;}
    span {font-size: 10px;}
    p{font-size: 12px;}
  }
  @media (max-width: 480px){
    article{margin:35px;padding: 40px 50px}
  }
  @media (max-width: 440px){
    h1{font-size: 18px;}
    p{font-size: 11px;}
  }
  @media (max-width: 360px){
    h1{font-size: 15px;}
    p{font-size: 10px;padding: 0 15px;}
    article{padding: 40px 0px;margin:15px;}
  }
  #logo {
    background: #203864;
    color: #fff;
    padding: 15px 0;
    border-bottom: 3px solid #c19302;
  }
  .back-btn{
    position: absolute;
    right: 40px;
    top: 65px;
    color: #fff;
    border: 2px solid #fff;
    padding: 5px 17px;
    border-radius: 8px;
  }
</style>
</head>
<body>
 <div class="container-fluid">
  <div class="row">    
<!--     <div class="col-md-12" style="padding: 0;">
      <div class="text-center" id="logo">
        <h3 style="font-weight: bold">Ministry of Urban Development</h3>
        <h4 style="font-weight: bold">Government of India</h4>
        <a href="http://moud.in/" class="pull-right back-btn"><i class="fa fa-arrow-circle-o-left" aria-hidden="true"></i>
        Back</a>
      </div>
    </div> -->
  </div>
  <div class="row">
    <div class="col-md-12">
      <article>
        <h1>Central Vista PMIS</h1>        
        <h3>Under Maintenance</h3>
        <div id="timer" class="time">
          <div id="days" class="time"></div>
          <div id="hours" class="time"></div>
          <div id="minutes" class="time"></div>
          <div id="seconds" class="time"></div>
        </div>       
        <div>
          <p>Sorry for the inconvenience but we&rsquo;re performing some maintenance at the moment.</p>
          <p>We&rsquo;ll be back online shortly!</p>
        </div>
      </article>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script>
  function makeTimer() {
    var endTime = new Date("24 Feb 2021 23:00:00 GMT+05:30");      /*+5:30 */ 
    endTime = (Date.parse(endTime) / 1000);

    var now = new Date();
    now = (Date.parse(now) / 1000);

    var timeLeft = endTime - now;

    var days = Math.floor(timeLeft / 86400); 
    var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
    var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
    var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));

    if (hours < "10") { hours = "0" + hours; }
    if (minutes < "10") { minutes = "0" + minutes; }
    if (seconds < "10") { seconds = "0" + seconds; }

    $("#days").html(days + "<span>Days</span>");
    $("#hours").html(hours + "<span>Hours</span>");
    $("#minutes").html(minutes + "<span>Minutes</span>");
    $("#seconds").html(seconds + "<span>Seconds</span>");   

  }

  setInterval(function() { makeTimer(); }, 1000);
</script>

</body>
</html> 