<?php
include("header.php");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Certificate of Participation</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400&display=swap');

    body {
      margin: 0;
      background: #f3f7fb;
      font-family: 'Inter', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .certificate {
      width: 900px;
      max-width: 95%;
      background: #fff;
      border: 8px solid #2b6cb0;
      border-radius: 12px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      text-align: center;
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 36px;
      color: #234e75;
      margin-bottom: 10px;
    }

    p {
      font-size: 16px;
      color: #555;
      margin: 10px 0;
    }

    .name {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: bold;
      color: #000;
      margin: 20px 0;
    }

    .event {
      font-size: 18px;
      color: #234e75;
      margin-bottom: 30px;
    }

    .signatures {
      display: flex;
      justify-content: space-between;
      margin-top: 50px;
      padding: 0 40px;
    }

    .sig {
      text-align: center;
    }

    .sig .line {
      border-bottom: 1px solid #333;
      width: 200px;
      margin: 0 auto 8px;
    }

    .sig .who {
      font-size: 14px;
      font-weight: 600;
    }

    @media print {
      body { background: white; }
      .certificate { box-shadow: none; border-radius: 0; }
    }
  </style>
</head>
<body>
  <div class="certificate">
    <h1>Certificate of Participation</h1>
    <p>This certificate is proudly awarded to</p>

    <div class="name">{Participant Name}</div>

    <p>for participating in</p>
    <div class="event">{Event Title}</div>

    <div class="signatures">
      <div class="sig">
        <div class="line"></div>
        <div class="who">Organizer</div>
      </div>
      <div class="sig">
        <div class="line"></div>
        <div class="who">Chief Guest</div>
      </div>
    </div>
  </div>
</body>
</html>