<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
        }
        .email-container {
            max-width: 620px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            border-top: 4px solid #1e88e5;
        }
        .header {
            font-size: 20px;
            font-weight: bold;
            color: #1e88e5;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .header img {
            width: 28px;
            height: 28px;
            margin-right: 10px;
        }
        .content {
            font-size: 15px;
            color: #333;
            line-height: 1.6;
        }
        .panel {
            background: #f8faff;
            padding: 15px;
            border-left: 4px solid #1e88e5;
            margin-top: 20px;
            border-radius: 5px;
        }
        .panel-row {
            display: flex;
            margin-bottom: 8px;
        }
        .panel-row img {
            width: 16px;
            height: 16px;
            margin-right: 8px;
            margin-top: 2px;
        }
        .panel-row strong {
            min-width: 90px;
            display: inline-block;
        }
        .footer {
            margin-top: 25px;
            font-size: 13px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 12px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <img src="https://cdn-icons-png.flaticon.com/512/61/61457.png" alt="Lock Icon">
            New Password Entry Added
        </div>

        <div class="content">
            Hello,<br><br>
            A new password entry titled <strong>"{{ $title }}"</strong> has been added by <strong>{{ $user->email }}</strong>.
            
            <div class="panel">
                <div class="panel-row">
                    <img src="https://cdn-icons-png.flaticon.com/512/565/565547.png" alt="Title">
                    <strong>Title:</strong> {{ $title ?? '-' }}
                </div>
                <div class="panel-row">
                    <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="User">
                    <strong>Username:</strong> {{ $username ?? '-' }}
                </div>
                <div class="panel-row">
                    <img src="https://cdn-icons-png.flaticon.com/512/84/84380.png" alt="URL">
                    <strong>URL:</strong> {{ $url ?? 'N/A' }}
                </div>
                <div class="panel-row">
                    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828970.png" alt="Notes">
                    <strong>Notes:</strong> {{ $notes ?? 'N/A' }}
                </div>
            </div>

            <div class="footer">
                If you did not perform this action, please contact our support team immediately.<br>
                — {{ config('app.name') }}
            </div>
        </div>
    </div>
</body>
</html>
