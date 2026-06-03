<?php
// =============================================================
// NeoCore — Configurações centrais (EXEMPLO — copie para config.php)
// =============================================================

// ── Banco de dados ─────────────────────────────────────────
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'neocore');

// ── Mercado Livre API ──────────────────────────────────────
// Cadastro grátis: https://developers.mercadolivre.com.br
//   1. Crie uma conta → "Criar aplicação"
//   2. Em "URIs de redirect" coloque: http://localhost
//   3. Copie App ID e Secret Key e cole abaixo
define('ML_APP_ID', 'SEU_APP_ID_AQUI');
define('ML_SECRET',  'SEU_SECRET_AQUI');

// ── reCAPTCHA v2 ───────────────────────────────────────────
// Chaves de TESTE (sempre passam) — substitua pelas suas em:
// https://www.google.com/recaptcha/admin/create
define('RECAPTCHA_SITE_KEY',   '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI');
define('RECAPTCHA_SECRET_KEY', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe');

// ── Sessão ─────────────────────────────────────────────────
define('SESSION_NAME', 'neocore_session');

function conectarDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die(json_encode(['erro' => 'Banco de dados indisponível: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

function iniciarSessao(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
    }
}
