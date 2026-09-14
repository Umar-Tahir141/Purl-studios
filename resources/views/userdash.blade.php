<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Under Construction</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(
                135deg,
                #2B0138,
                #550273,
                #8A2BE2
            );
        }

        .container{
            width:90%;
            max-width:600px;
            background:white;
            border-radius:20px;
            padding:40px;
            text-align:center;
            box-shadow:0 20px 50px rgba(0,0,0,.2);
        }

        .construction-img{
            width:150px;
            margin-bottom:25px;
        }

        h1{
            color:#550273;
            font-size:30px;
            margin-bottom:15px;
        }

        h2{
            color:#333;
            font-size:22px;
            margin-bottom:15px;
        }

        p{
            color:#666;
            font-size:16px;
            line-height:1.6;
            margin-bottom:30px;
        }

        .badge{
            display:inline-block;
            background:#fff3cd;
            color:#856404;
            padding:10px 20px;
            border-radius:30px;
            font-weight:600;
            margin-bottom:25px;
        }

        button{
            background:#550273;
            color:white;
            border:none;
            padding:12px 35px;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            background:#6D0394;
            transform:translateY(-2px);
        }

    </style>
</head>

<body>

<div class="container">

    <img 
        class="construction-img"
        src="https://cdn-icons-png.flaticon.com/512/564/564619.png"
        alt="Under Construction"
    >

    <div class="badge">
        🚧 Dashboard Under Construction
    </div>


    <h1>
        Welcome, {{ auth()->user()->profile->first_name ?? auth()->user()->email }}
    </h1>


    <h2>
        User Dashboard
    </h2>


    <p>
        Hello {{ auth()->user()->profile->first_name ?? 'User' }},
        your dashboard is currently being developed.
        We are working on bringing you amazing features soon.
    </p>


    <form action="{{ route('logout') }}" method="POST"  data-turbo="false">
        @csrf

        <button type="submit">
            Logout
        </button>

    </form>

</div>

</body>
</html>