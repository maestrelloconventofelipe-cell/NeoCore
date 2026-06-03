<?php
require_once __DIR__ . '/includes/auth.php';

iniciarSessao();
if (usuarioLogado()) {
    header('Location: index.php');
    exit;
}

$erro    = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome    = trim($_POST['nome']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $senha   = trim($_POST['senha']   ?? '');
    $confirma = trim($_POST['confirma'] ?? '');
    $captcha  = $_POST['g-recaptcha-response'] ?? '';

    if (!verificarRecaptcha($captcha)) {
        $erro = 'Confirmação reCAPTCHA inválida. Tente novamente.';
    } elseif (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } else {
        $res = registrarUsuario($nome, $email, $senha);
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
  <title>NeoCore — Criar Conta</title>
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
    <h1>Criar sua conta</h1>
    <p class="auth-subtitle">Cadastre-se e explore os tributos de milhares de produtos</p>

    <?php if ($erro): ?>
    <div class="auth-alert error"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php" id="reg-form" novalidate>

      <div class="form-group">
        <label for="nome">Nome completo</label>
        <input
          type="text"
          id="nome"
          name="nome"
          placeholder="Seu nome"
          value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
          autocomplete="name"
          required
        />
        <span class="field-error" id="err-nome">Informe seu nome.</span>
      </div>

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
        <label for="senha">Senha <small style="font-weight:400;color:var(--neo-text-lt)">(mínimo 6 caracteres)</small></label>
        <div class="input-wrap">
          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Criar senha"
            autocomplete="new-password"
            required
            oninput="avaliarSenha(this.value)"
          />
          <button type="button" class="toggle-pwd" onclick="toggleSenha('senha', this)" title="Mostrar/ocultar">👁</button>
        </div>
        <div class="pwd-strength"><div class="pwd-strength-bar" id="pwd-bar"></div></div>
        <div class="pwd-strength-label" id="pwd-label"></div>
        <span class="field-error" id="err-senha">Mínimo 6 caracteres.</span>
      </div>

      <div class="form-group">
        <label for="confirma">Confirmar senha</label>
        <div class="input-wrap">
          <input
            type="password"
            id="confirma"
            name="confirma"
            placeholder="Repetir senha"
            autocomplete="new-password"
            required
          />
          <button type="button" class="toggle-pwd" onclick="toggleSenha('confirma', this)" title="Mostrar/ocultar">👁</button>
        </div>
        <span class="field-error" id="err-confirma">As senhas não coincidem.</span>
      </div>

      <div class="recaptcha-wrap">
        <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"></div>
      </div>

      <button type="submit" class="btn-auth">Criar conta</button>
    </form>

    <div class="auth-footer">
      Já tem conta? <a href="login.php">Entrar</a>
    </div>
  </div>

  <script>
    function toggleSenha(id, btn) {
      const input = document.getElementById(id);
      input.type  = input.type === 'password' ? 'text' : 'password';
      btn.textContent = input.type === 'password' ? '👁' : '🙈';
    }

    function avaliarSenha(val) {
      const bar   = document.getElementById('pwd-bar');
      const label = document.getElementById('pwd-label');
      let score = 0;
      if (val.length >= 6)  score++;
      if (val.length >= 10) score++;
      if (/[A-Z]/.test(val))  score++;
      if (/[0-9]/.test(val))  score++;
      if (/[^a-zA-Z0-9]/.test(val)) score++;

      const levels = [
        { w: '20%',  bg: '#EF4444', txt: 'Muito fraca' },
        { w: '40%',  bg: '#F97316', txt: 'Fraca'       },
        { w: '60%',  bg: '#EAB308', txt: 'Razoável'    },
        { w: '80%',  bg: '#22C55E', txt: 'Forte'       },
        { w: '100%', bg: '#059669', txt: 'Muito forte'  },
      ];
      const lv = levels[Math.max(0, score - 1)] || levels[0];
      bar.style.width      = val.length ? lv.w  : '0';
      bar.style.background = lv.bg;
      label.textContent    = val.length ? lv.txt : '';
      label.style.color    = lv.bg;
    }

    document.getElementById('reg-form').addEventListener('submit', function(e) {
      let ok = true;

      function check(id, errId, test) {
        const el  = document.getElementById(id);
        const err = document.getElementById(errId);
        if (!test(el.value)) {
          el.classList.add('error'); err.classList.add('visible'); ok = false;
        } else {
          el.classList.remove('error'); err.classList.remove('visible');
        }
      }

      check('nome',    'err-nome',    v => v.trim().length > 1);
      check('email',   'err-email',   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      check('senha',   'err-senha',   v => v.length >= 6);
      check('confirma','err-confirma',v => v === document.getElementById('senha').value);

      if (!ok) e.preventDefault();
    });
  </script>
</body>
</html>
