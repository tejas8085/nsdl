<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $alert->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fefefe;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            font-size: 22px;
            font-weight: bold;
        }
        .content {
            margin-top: 20px;
            line-height: 1.6;
        }
        .cta {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        {{ $alert->title }}
    </div>

    <div class="content">
        {!! nl2br(e($alert->description)) !!}
        <a class="cta" href="https://www.mytpipay.com" target="_blank">Visit TpiPay</a>
    </div>
</body>
</html>
