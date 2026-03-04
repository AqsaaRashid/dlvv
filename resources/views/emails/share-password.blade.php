<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Shared with You</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            padding: 0;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            padding: 30px;
            border: 1px solid #e1e4e8;
        }
        h2 {
            color: #2c3e50;
            font-weight: 600;
        }
        p {
            line-height: 1.6;
            font-size: 15px;
        }
        .btn {
            display: inline-block;
            background-color: #28a745;
            color: white !important;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 15px;
            margin-top: 15px;
        }
        .btn:hover {
            background-color: #218838;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Shared With You</h2>
        <p>Dear User,</p>
        <p>A password has been securely shared with you. Click the button below to view it on the portal:</p>

        <p>
            <a href="{{ $details['link'] }}" class="btn">View Password</a>
        </p>

        <p>If the button above does not work, copy and paste this link into your browser:</p>
        <p style="word-break: break-all; color: #28a745;">
            {{ $details['link'] }}
        </p>

        <div class="footer">
            <p>This link will expire in 24 hours for security reasons.</p>
            <p>© {{ date('Y') }} Your Company. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
