<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>

        body{
            font-family:Segoe UI;
            background:#4f46e5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            background:white;
            padding:40px;
            border-radius:20px;
            width:350px;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
        }

        button{
            width:100%;
            padding:12px;
            background:#4f46e5;
            color:white;
            border:none;
        }

    </style>

</head>

<body>

<div class="box">

    <h2>Login Inventaris</h2>

    <form method="POST" action="/login">

        @csrf

        <input
            type="text"
            name="username"
            placeholder="Username">

        <input
            type="password"
            name="password"
            placeholder="Password">

        <button type="submit">

            Login

        </button>

    </form>

</div>

</body>
</html>