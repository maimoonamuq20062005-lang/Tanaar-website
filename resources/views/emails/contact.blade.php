<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #000000 0%, #800020 100%);
            color: #000000;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #800020;
        }
        .info-box strong {
            color: #800020;
            display: block;
            margin-bottom: 5px;
        }
        .message-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #e2e8f0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #800020;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Form Submission</h1>
    </div>
    
    <div class="content">
        <p>You have received a new message from the Tanaar website contact form.</p>
        
        <div class="info-box">
            <strong>Name:</strong>
            {{ $data['name'] }}
        </div>
        
        <div class="info-box">
            <strong>Email:</strong>
            {{ $data['email'] }}
        </div>
        
        <div class="info-box">
            <strong>Subject:</strong>
            {{ $data['subject'] }}
        </div>
        
        <div class="message-box">
            <strong style="color: #800020; margin-bottom: 10px; display: block;">Message:</strong>
            <p style="white-space: pre-wrap; margin: 0;">{{ $data['message'] }}</p>
        </div>
        
        <div class="footer">
            <p><strong>This email was sent from the Tanaar website contact form.</strong></p>
            <p>Please reply directly to: <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></p>
        </div>
    </div>
</body>
</html>


