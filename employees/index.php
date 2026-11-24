<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees - Progetto CRUD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0b12;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        /* Sfondo sfumato dinamico */
        body::before {
            content: "";
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.18) 0%, transparent 60%);
            top: -10%;
            left: 10%;
            z-index: -1;
            filter: blur(100px);
            animation: float 10s ease-in-out infinite alternate;
        }

        body::after {
            content: "";
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 60%);
            bottom: -10%;
            right: 10%;
            z-index: -1;
            filter: blur(100px);
            animation: float 12s ease-in-out infinite alternate-reverse;
        }

        @keyframes float {
            from { transform: translate(0, 0); }
            to { transform: translate(50px, 40px); }
        }

        .card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 40px;
            padding: 70px 50px;
            max-width: 640px;
            width: 92%;
            text-align: center;
            backdrop-filter: blur(24px);
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.6);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #60a5fa;
            background: rgba(96, 165, 250, 0.1);
            border: 1px solid rgba(96, 165, 250, 0.2);
            padding: 8px 20px;
            border-radius: 100px;
            margin-bottom: 28px;
        }

        h1 {
            font-size: clamp(42px, 10vw, 80px);
            font-weight: 900;
            letter-spacing: -4px;
            line-height: 0.95;
            margin-bottom: 18px;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.desc {
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 44px;
            font-weight: 400;
        }

        /* Due bottoni principali */
        .btn-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 44px;
        }

        .btn {
            display: inline-block;
            padding: 18px 44px;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            color: #fff;
            transition: all 0.35s ease;
            letter-spacing: 0.2px;
            position: relative;
            overflow: hidden;
            min-width: 220px;
            text-align: center;
        }

        .btn::before {
            content: "";
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.6s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 56px rgba(37, 99, 235, 0.5);
            filter: brightness(1.1);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #1e293b, #334155);
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary:hover {
            transform: translateY(-4px);
            border-color: #60a5fa;
            box-shadow: 0 28px 56px rgba(96, 165, 250, 0.25);
            filter: brightness(1.1);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Footer discreto */
        .footer-text {
            color: #64748b;
            font-size: 12px;
            letter-spacing: 0.3px;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .card {
                padding: 50px 28px;
            }
            h1 {
                font-size: 48px;
            }
            .btn-group {
                flex-direction: column;
                align-items: center;
            }
            .btn {
                width: 100%;
                max-width: 260px;
            }
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="badge">✦ Progetto CRUD</div>

        <h1>Gestione<br>Dipendenti</h1>

        <p class="desc">
            Sistema completo per gestire i dipendenti: aggiungi, modifica ed elimina i record.<br>
            Sviluppato con PHP e MySQL su server XAMPP locale.
        </p>

        <div class="btn-group">
            <a href="crud.php" class="btn btn-primary">Apri il progetto</a>
            <a href="https://github.com/ElModou?tab=repositories" target="_blank" class="btn btn-secondary">Il mio GitHub</a>
        </div>

        <div class="footer-text">
            Server XAMPP locale · PHP + MySQL
        </div>
    </div>

</body>
</html>