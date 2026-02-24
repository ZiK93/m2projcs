<?php
// Puedes agregar aquí lógica opcional, como iniciar sesión o redirigir si ya está autenticado.
// session_start();
// if (isset($_SESSION['usuario'])) {
//     header("Location: dashboard.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Iniciar sesión | MusicFlow</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e1b4b, #4c1d95);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #f9fafb;
        }

        .container {
            background-color: #020617;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            width: 320px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo h1 {
            margin: 0;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .logo span {
            font-size: 12px;
            color: #9ca3af;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #4b5563;
            background-color: #020617;
            color: #f9fafb;
            font-size: 14px;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 1px #6366f1;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .actions a {
            color: #a5b4fc;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: none;
            background-color: #6366f1;
            color: #f9fafb;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #4f46e5;
        }

        .register {
            margin-top: 15px;
            text-align: center;
            font-size: 13px;
            color: #9ca3af;
        }

        .register a {
            color: #a5b4fc;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>MusicFlow</h1>
            <span>Tu plataforma ficticia de música en streaming</span>
        </div>

        <form action="login.php" method="post">
            <label for="email">Correo electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="tucorreo@ejemplo.com"
                required
            />

            <label for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Ingresa tu contraseña"
                required
            />

            <div class="actions">
                <div>
                    <input type="checkbox" id="remember" name="remember" />
                    <label for="remember">Recordarme</label>
                </div>
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit">Iniciar sesión</button>

            <div class="register">
                ¿No tienes cuenta?
                <a href="#">Crear una cuenta</a>
            </div>
        </form>
    </div>
</body>
</html>
