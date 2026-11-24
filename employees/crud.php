<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

// ====== CONNESSIONE XAMPP LOCALE ======
$host     = "localhost";
$utente   = "root";
$password = "";
$database = "crud_db";

$conn = new mysqli($host, $utente, $password, $database);
if ($conn->connect_error) {
    die("Errore di connessione al database.");
}
$conn->set_charset("utf8mb4");

// Crea tabella utenti se non esiste
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Inizializza variabili per evitare warning
$edit = null;
$msg = '';
$err = '';
$totale = 0;
$risultato = null;

// ====== REGISTRAZIONE ======
if (isset($_POST['registrati'])) {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user !== '' && $pass !== '') {
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $user);
        $check->execute();
        if ($check->get_result()->num_rows == 0) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?,?)");
            $ins->bind_param("ss", $user, $hash);
            if (!$ins->execute()) {
                if ($conn->errno == 1062) {
                    $err = "Username già esistente.";
                } else {
                    $err = "Errore durante la registrazione.";
                }
            } else {
                $msg = "Registrazione effettuata con successo. Ora accedi.";
            }
        } else {
            $err = "Username già esistente.";
        }
    } else {
        $err = "Compila tutti i campi.";
    }
}

// ====== LOGIN ======
if (isset($_POST['login'])) {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && password_verify($pass, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $user;
        header("Location: crud.php");
        exit;
    } else {
        $err = "Username o password errati.";
    }
}

// ====== LOGOUT ======
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: crud.php");
    exit;
}

// ====== PROTEZIONE CRUD ======
if (isset($_POST['aggiungi']) || isset($_POST['modifica']) || isset($_GET['elimina'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: crud.php");
        exit;
    }
}

// CREATE
if (isset($_POST['aggiungi'])) {
    $stmt = $conn->prepare("INSERT INTO employees (name, address, salary) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $_POST['name'], $_POST['address'], $_POST['salary']);
    $stmt->execute();
    header("Location: crud.php");
    exit;
}

// UPDATE
if (isset($_POST['modifica'])) {
    $stmt = $conn->prepare("UPDATE employees SET name=?, address=?, salary=? WHERE id=?");
    $stmt->bind_param("ssii", $_POST['name'], $_POST['address'], $_POST['salary'], $_POST['id']);
    $stmt->execute();
    header("Location: crud.php");
    exit;
}

// DELETE
if (isset($_GET['elimina'])) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
    $stmt->bind_param("i", $_GET['elimina']);
    $stmt->execute();
    header("Location: crud.php");
    exit;
}

// Record da modificare
if (isset($_GET['modifica'])) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->bind_param("i", $_GET['modifica']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

// READ
$risultato = $conn->query("SELECT * FROM employees ORDER BY id DESC");
if (!$risultato) {
    die("Errore nella lettura dei dati.");
}
$totale = $risultato->num_rows;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Employees - Modou</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #eef1f6;
            margin: 0;
            color: #222;
        }
        header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 35px 20px;
            text-align: center;
        }
        header h1 { margin: 0 0 6px; font-size: 2rem; }
        header p { margin: 0; opacity: .85; }
        .container { max-width: 900px; margin: 0 auto; padding: 25px 15px 50px; }
        .home { display: inline-block; margin-bottom: 15px; color: #2a5298; text-decoration: none; font-weight: 600; }
        .home:hover { text-decoration: underline; }
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
        }
        .card h2 { margin: 0 0 18px; font-size: 1.2rem; color: #1e3c72; }
        .card h3 { margin-top: 0; font-size: 1rem; color: #1e3c72; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: 5px; color: #555; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cfd6e4;
            border-radius: 8px;
            font-size: 1rem;
        }
        input:focus { outline: none; border-color: #2a5298; box-shadow: 0 0 0 3px rgba(42,82,152,.15); }
        .azioni-form { margin-top: 18px; display: flex; gap: 10px; align-items: center; }
        .btn {
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: #2a5298; color: white; }
        .btn-primary:hover { background: #1e3c72; }
        .btn-secondary { background: #e3e8f2; color: #333; }
        .btn-secondary:hover { background: #d3dae9; }
        .tabella-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3c72; color: white; text-align: left; padding: 12px 14px; font-size: .9rem; }
        th:first-child { border-radius: 8px 0 0 0; }
        th:last-child { border-radius: 0 8px 0 0; }
        td { padding: 12px 14px; border-bottom: 1px solid #e8ecf3; }
        tr:hover td { background: #f5f8ff; }
        .badge { background: #e3f0ff; color: #1e3c72; padding: 3px 10px; border-radius: 20px; font-size: .85rem; }
        .link-mod, .link-del {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: .85rem;
            font-weight: 600;
            margin-right: 4px;
            display: inline-block;
        }
        .link-mod { background: #fff4d6; color: #8a6100; }
        .link-mod:hover { background: #ffe9a8; }
        .link-del { background: #ffe1e1; color: #b00020; }
        .link-del:hover { background: #ffc9c9; }
        .vuoto { text-align: center; color: #888; padding: 25px; }
        .auth-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px; }
        .err-msg { color: #b00020; margin-bottom: 15px; }
        .ok-msg { color: #1e6b1e; margin-bottom: 15px; }
    </style>
</head>
<body>
<header>
    <h1>Gestione Employees</h1>
    <p>Progetto CRUD con PHP e MySQL</p>
    <p><a href="https://github.com/ElModou?tab=repositories" target="_blank" style="color:#fff; text-decoration:underline; font-weight:600;">🔗 Il mio GitHub</a></p>
</header>

<div class="container">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="card">
            <h2>Accesso / Registrazione</h2>

            <?php if ($err): ?>
                <p class="err-msg"><?= htmlspecialchars($err) ?></p>
            <?php endif; ?>
            <?php if ($msg): ?>
                <p class="ok-msg"><?= htmlspecialchars($msg) ?></p>
            <?php endif; ?>

            <h3>Accedi</h3>
            <form method="post" style="max-width:340px;">
                <div class="form-grid">
                    <div>
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Es. mario">
                    </div>
                    <div>
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary" style="margin-top:10px;">Accedi</button>
            </form>

            <h3 style="margin-top:25px;">Registrati</h3>
            <form method="post" style="max-width:340px;">
                <div class="form-grid">
                    <div>
                        <label>Nuovo username</label>
                        <input type="text" name="username" required placeholder="Scegli un nome utente">
                    </div>
                    <div>
                        <label>Nuova password</label>
                        <input type="password" name="password" required>
                    </div>
                </div>
                <button type="submit" name="registrati" class="btn btn-primary" style="margin-top:10px;">Registrati</button>
            </form>
        </div>

    <?php else: ?>
        <div class="auth-bar">
            <a class="home" href="./">&larr; Torna alla Home</a>
            <span style="color:#555;">Benvenuto, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="?logout" class="btn btn-secondary">Logout</a>
        </div>

        <div class="card">
            <h2><?= $edit ? "Modifica dipendente" : "Aggiungi dipendente" ?></h2>
            <form method="post">
                <?php if ($edit): ?>
                    <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
                <?php endif; ?>
                <div class="form-grid">
                    <div>
                        <label>Nome</label>
                        <input type="text" name="name" placeholder="Es. Mario Rossi" required maxlength="100" value="<?= htmlspecialchars($edit['name'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Indirizzo</label>
                        <input type="text" name="address" placeholder="Es. Bergamo" required maxlength="255" value="<?= htmlspecialchars($edit['address'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Stipendio (&euro;)</label>
                        <input type="number" step="1" min="0" name="salary" placeholder="Es. 1500" required value="<?= htmlspecialchars($edit['salary'] ?? '') ?>">
                    </div>
                </div>
                <div class="azioni-form">
                    <?php if ($edit): ?>
                        <button type="submit" name="modifica" class="btn btn-primary">Salva modifica</button>
                        <a href="crud.php" class="btn btn-secondary">Annulla</a>
                    <?php else: ?>
                        <button type="submit" name="aggiungi" class="btn btn-primary">Aggiungi</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Elenco dipendenti <span class="badge"><?= $totale ?></span></h2>
            <div class="tabella-wrap">
                <table>
                    <tr><th>ID</th><th>Nome</th><th>Indirizzo</th><th>Stipendio</th><th>Azioni</th></tr>
                    <?php if ($totale == 0): ?>
                        <tr><td colspan="5" class="vuoto">Nessun dipendente presente.</td></tr>
                    <?php endif; ?>
                    <?php while ($r = $risultato->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$r['id'] ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['address']) ?></td>
                        <td>&euro; <?= number_format((int)$r['salary'], 0, ',', '.') ?></td>
                        <td>
                            <a class="link-mod" href="?modifica=<?= (int)$r['id'] ?>">Modifica</a>
                            <a class="link-del" href="?elimina=<?= (int)$r['id'] ?>" onclick="return confirm('Eliminare questo dipendente?')">Elimina</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>