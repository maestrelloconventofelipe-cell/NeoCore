<?php
require_once __DIR__ . '/includes/auth.php';

iniciarSessao();
if (usuarioLogado()) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email']  ?? '');
    $senha  = trim($_POST['senha']  ?? '');
    $captcha = $_POST['g-recaptcha-response'] ?? '';

    if (!verificarRecaptcha($captcha)) {
        $erro = 'Confirmação reCAPTCHA inválida. Tente novamente.';
    } elseif (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        $res = fazerLogin($email, $senha);
        if ($res['ok']) {
            criarSessao($res['id'], $res['nome']);
            header('Location: index.php');
            exit;
        } else {
            $erro = $res['msg'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NeoCore — Entrar</title>
  <link rel="stylesheet" href="css/auth.css"/>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

  <div class="auth-deco auth-deco-1"></div>
  <div class="auth-deco auth-deco-2"></div>

  <a href="index.php" class="auth-logo">
    <div class="auth-logo-mark">
      <svg class="auth-logo-svg" viewBox="0 0 32 32" fill="none">
        <path d="M6 26 L16 6 L26 26" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M10 20 L22 20" stroke="white" stroke-width="3" stroke-linecap="round"/>
        <circle cx="16" cy="6" r="2.5" fill="white"/>
      </svg>
    </div>
    <span class="auth-logo-name">NeoCore</span>
    <span class="auth-logo-sub">E-commerce Tributário</span>
  </a>

  <div class="auth-card">
    <h1>Bem-vindo de volta</h1>
    <p class="auth-subtitle">Entre na sua conta para continuar</p>

    <?php if ($erro): ?>
    <div class="auth-alert error"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" id="login-form" novalidate>

      <div class="form-group">
        <label for="email">E-mail</label>
        <input
          type="email"
          id="email"
          name="email"
          placeholder="seu@email.com"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          autocomplete="email"
          required
        />
        <span class="field-error" id="err-email">Informe um e-mail válido.</span>
      </div>

      <div class="form-group">
        <label for="senha">Senha</label>
        <div class="input-wrap">
          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Sua senha"
            autocomplete="current-password"
            required
          />
          <button type="button" class="toggle-pwd" onclick="toggleSenha('senha', this)" title="Mostrar/ocultar senha">👁</button>
        </div>
        <span class="field-error" id="err-senha">Informe a senha.</span>
      </div>

      <div class="recaptcha-wrap">
        <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"></div>
      </div>

      <button type="submit" class="btn-auth">Entrar</button>
    </form>

    <div class="auth-footer">
      Não tem conta?
      <a href="register.php">Criar conta grátis</a>
    </div>

    <div class="auth-footer" style="margin-top:.5rem">
      <a href="index.php">← Voltar à loja</a>
    </div>
  </div>

  <script>
    function toggleSenha(id, btn) {
      const input = document.getElementById(id);
      if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
      } else {
        input.type = 'password';
        btn.textContent = '👁';
      }
    }

    document.getElementById('login-form').addEventListener('submit', function(e) {
      let ok = true;
      const email = document.getElementById('email');
      const senha = document.getElementById('senha');
      const errE  = document.getElementById('err-email');
      const errS  = document.getElementById('err-senha');

      if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
        email.classList.add('error'); errE.classList.add('visible'); ok = false;
      } else {
        email.classList.remove('error'); errE.classList.remove('visible');
      }

      if (senha.value.length < 1) {
        senha.classList.add('error'); errS.classList.add('visible'); ok = false;
      } else {
        senha.classList.remove('error'); errS.classList.remove('visible');
      }

      if (!ok) e.preventDefault();
    });
  </script>
</body>
</html>
