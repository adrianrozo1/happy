<!-- resources/views/welcome.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Pan y Café</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: url('images/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content {
            background-color: #fbc707;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }

        .logo-container {
            margin-top: -80px;
            margin-bottom: 20px;
        }

        .logo-container img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: white;
            padding: 10px;
        }

        .icon-user {
            font-size: 80px;
            color: black;
        }

        h1 {
            margin-top: 10px;
            font-size: 28px;
            color: black;
        }

        p {
            margin-top: 20px;
            font-size: 15px;
            color: #333;
        }

        .btn-container {
            margin-top: 30px;
            display: flex;
            justify-content: space-around;
        }

        .btn {
            background-color: black;
            color: white;
            padding: 10px 20px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            width: 100px;
        }

        .btn:hover {
            background-color: #333;
        }
    </style>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- para icono de usuario -->
    <!-- Ejemplo de imagen adicional -->
</head>
<body>
    <div class="overlay">
        <div class="content">
            <div class="logo-container">
                <img src="{{ asset('images/logo2.png') }}" alt="Happy Logo">
            </div>
            <div class="icon-user">
                <i class="fas fa-user-circle"></i>
            </div>
            <h1>BIENVENIDOS</h1>
            <p>"En cada pan, un poco de amor; en cada taza, una razón para sonreír. ¡Bienvenidos a Happy Pan y Café, donde empezamos tu día con dulce energía!"</p>
            <div class="btn-container">
                <a href="{{ route('register') }}" class="btn">REGISTRO</a>
                <a href="{{ route('login') }}" class="btn">LOGIN</a>
            </div>
        </div>
    </div>
</body>
</html>
