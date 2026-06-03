<?php
require_once __DIR__ . '/config.php';

// ── Verifica reCAPTCHA ──────────────────────────────────────
function verificarRecaptcha(string $token): bool {
    if (empty($token)) return false;

    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'secret'   => RECAPTCHA_SECRET_KEY,
            'response' => $token,
        ]),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $resp = curl_exec($ch);
    curl_close($ch);

    if (!$resp) return false;
    $data = json_decode($resp, true);
    return !empty($data['success']);
}

// ── Registrar usuário ───────────────────────────────────────
function registrarUsuario(string $nome, string $email, string $senha): array {
    $pdo = conectarDB();

    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'msg' => 'Este e-mail já está cadastrado.'];
    }

    $hash = password_hash($senha, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
    $stmt->execute([$nome, $email, $hash]);

    return ['ok' => true, 'id' => $pdo->lastInsertId(), 'nome' => $nome];
}

// ── Login ───────────────────────────────────────────────────
function fazerLogin(string $email, string $senha): array {
    $pdo = conectarDB();

    $stmt = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($senha, $user['senha'])) {
        return ['ok' => false, 'msg' => 'E-mail ou senha incorretos.'];
    }

    $pdo->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
        ->execute([$user['id']]);

    return ['ok' => true, 'id' => $user['id'], 'nome' => $user['nome']];
}

// ── Sessão helpers ──────────────────────────────────────────
function criarSessao(int $id, string $nome): void {
    iniciarSessao();
    session_regenerate_id(true);
    $_SESSION['user_id']   = $id;
    $_SESSION['user_nome'] = $nome;
}

function usuarioLogado(): bool {
    iniciarSessao();
    return !empty($_SESSION['user_id']);
}

function nomeSessao(): string {
    return $_SESSION['user_nome'] ?? '';
}

function destruirSessao(): void {
    iniciarSessao();
    $_SESSION = [];
    session_destroy();
}
