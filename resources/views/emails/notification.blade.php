<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Application Received - ClearPoint Recruitment</title>
  <style>
    body {
      font-family: 'Helvetica Neue', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .container {
      max-width: 600px;
      background-color: #ffffff;
      margin: 40px auto;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .header {
      text-align: center;
      padding-bottom: 20px;
    }
    .logo {
      width: 120px;
    }
    h1 {
      font-size: 22px;
      color: #2c3e50;
    }
    p {
      font-size: 16px;
      line-height: 1.6;
    }
    .footer {
      margin-top: 30px;
      font-size: 14px;
      text-align: center;
      color: #999;
    }
    .highlight {
      font-weight: bold;
      color: #000;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <img class="logo" src="https://carerstech.com/logo.jpg" alt="ClearPoint Recruitment Logo">
    </div>

    <h1>Thank You for Your Application</h1>

    <p>Hello <span class="highlight">{{ $applicant_name }}</span>,</p>

    <p>We’ve received your application for the position of <span class="highlight">{{ $job_role }}</span>.</p>

    <p>Our recruitment team is currently reviewing your information. If your qualifications match what we’re looking for, we will get in touch with you shortly regarding the next steps.</p>

    <p>If you have any questions, feel free to contact us at <a href="mailto:info@clearpointrecruitment.com">info@clearpointrecruitment.com</a>.</p>

    <p>Thank you again for your interest in joining our team!</p>

    <p>Warm regards,  
    <br><strong>ClearPoint Recruitment</strong></p>

    <div class="footer">
      &copy; {{ date('Y') }} ClearPoint Recruitment. All rights reserved.
    </div>
  </div>
</body>
</html>
