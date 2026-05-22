<!DOCTYPE html>
<html>
<head>

    <title>Stock System</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial,sans-serif;
            background:#f1f5f9;
            color:#0f172a;
        }

        nav{
            position:sticky;
            top:0;
            z-index:1000;
            background:#1B4E8D;
            padding:16px 30px;
            display:flex;
            align-items:center;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .logo{
            font-size:22px;
            font-weight:bold;
            color:white;
            margin-right:35px;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin-right:20px;
            padding:8px 14px;
            border-radius:8px;
            transition:0.2s;
            font-weight:bold;
        }

        nav a:hover{
            background:rgba(255,255,255,0.15);
        }

        #logout{
            margin-left:auto;
            background:#dc2626;
        }

        #logout:hover{
            background:#b91c1c;
        }

        .container{
            padding:30px;
        }

        h2{
            margin-bottom:20px;
            font-size:30px;
            color:#1B4E8D;
        }

        h3{
            margin-bottom:15px;
        }

        .card{
            background:white;
            border:1px solid #dbeafe;
            padding:20px;
            margin-bottom:20px;
            border-radius:14px;
            box-shadow:0 0 10px rgba(0,0,0,0.05);
            transition:0.2s;
        }

        .card:hover{
            transform:translateY(-2px);
        }

        input,
        select{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:15px;
            border-radius:10px;
            border:1px solid #cbd5e1;
            background:white;
            color:#0f172a;
            outline:none;
            transition:0.2s;
        }

        input:focus,
        select:focus{
            border-color:#1B4E8D;
        }

        button{
            background:#1B4E8D;
            color:white;
            border:none;
            cursor:pointer;
            display:block;
            margin:15px auto;
            padding:12px 24px;
            border-radius:10px;
            font-weight:bold;
            transition:0.2s;
        }

        button:hover{
            background:#163E70;
            transform:scale(1.03);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            overflow:hidden;
            border-radius:12px;
            background:white;
            box-shadow:0 0 10px rgba(0,0,0,0.05);
        }

        th{
            background:#1B4E8D;
            color:white;
            padding:15px;
            text-align:left;
        }

        td{
            padding:15px;
            border-bottom:1px solid #e2e8f0;
        }

        tr{
            transition:0.2s;
        }

        tr:hover{
            background:#eff6ff;
        }

        .alert-success{
            background:#dcfce7;
            color:#166534;
            padding:12px;
            border-radius:10px;
            margin-bottom:15px;
            border:1px solid #bbf7d0;
        }

        .alert-error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px;
            border-radius:10px;
            margin-bottom:15px;
            border:1px solid #fecaca;
        }

        #search{
            margin-top:20px;
        }

    </style>

</head>

<body>