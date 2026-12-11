<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore ERP — Acesso Corporativo</title>
    <style>
        :root {
            --bg-main: #0b0f19;
            --bg-card: #111827;
            --bg-input: #1f2937;
            --border: #374151;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --text-main: #f9fafb;
            --text-muted: #9ca3af;
            --success: #10b981;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }

        body {
            background: radial-gradient(circle at top right, #1e293b, var(--bg-main) 60%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 440px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 20px;
            color: #fff;
            letter-spacing: -1px;
        }

        .brand-info h1 { font-size: 20px; font-weight: 700; }
        .brand-info span { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--bg-main);
            padding: 4px;
            border-radius: 8px;
            margin-bottom: 24px;
            border: 1px solid var(--border);
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 10px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn.active {
            background: var(--bg-card);
            color: var(--text-main);
            box-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }

        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: var(--text-muted); margin-bottom: 6px; font-weight: 500; }

        .input-wrapper { position: relative; }

        input {
            width: 100%;
            padding: 11px 14px;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus { border-color: var(--primary); }

        .toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 12px;
            cursor: pointer;
        }

        .password-rules {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 8px;
            font-size: 12px;
        }

        .rule { color: var(--text-muted); margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
        .rule:last-child { margin-bottom: 0; }
        .rule.valid { color: var(--success); }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        .btn-submit:hover { background: var(--primary-hover); }

        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            display: none;
        }

        .alert.error { background: rgba(239, 68, 68, 0.15); border: 1px solid var(--danger); color: #fca5a5; display: block; }
        .alert.success { background: rgba(16, 185, 129, 0.15); border: 1px solid var(--success); color: #6ee7b7; display: block; }

        .security-footer {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-muted);
            text-align: center;
        }

        .hidden { display: none; }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="brand">
        <div class="brand-logo">TS</div>
        <div class="brand-info">
            <h1>TechStore ERP</h1>
            <span>Portal Corporativo Seguro</span>
        </div>
    </div>

    <div class="tabs">
        <button type="button" class="tab-btn active" id="tab-login" onclick="switchTab('login')">Entrar</button>
        <button type="button" class="tab-btn" id="tab-register" onclick="switchTab('register')">Criar Credencial</button>
    </div>

    <div id="alert-box" class="alert"></div>

    <!-- FORMULÁRIO DE LOGIN -->
    <form id="form-login" onsubmit="handleLogin(event)">
        <div class="form-group">
            <label for="login-email">E-mail Corporativo</label>
            <input type="email" id="login-email" placeholder="colaborador@techstore.com" required>
        </div>

        <div class="form-group">
            <label for="login-senha">Senha</label>
            <div class="input-wrapper">
                <input type="password" id="login-senha" placeholder="••••••••" required>
                <button type="button" class="toggle-pass" onclick="togglePassword('login-senha', this)">Mostrar</button>
            </div>
        </div>

        <button type="submit" class="btn-submit">Acessar Sistema</button>
    </form>

    <!-- FORMULÁRIO DE CADASTRO CORPORATIVO -->
    <form id="form-register" class="hidden" onsubmit="handleRegister(event)">
        <div class="form-group">
            <label for="reg-nome">Nome Completo</label>
            <input type="text" id="reg-nome" placeholder="Ex: Diego Rodrigues" required>
        </div>

        <div class="form-group">
            <label for="reg-email">E-mail Corporativo</label>
            <input type="email" id="reg-email" placeholder="diego@techstore.com" required>
        </div>

        <div class="form-group">
            <label for="reg-codigo">Código de Convite da Empresa</label>
            <input type="text" id="reg-codigo" placeholder="Ex: TECHSTORE-ADMIN-2026" required>
        </div>

        <div class="form-group">
            <label for="reg-senha">Criar Senha Forte</label>
            <div class="input-wrapper">
                <input type="password" id="reg-senha" oninput="checkPasswordStrength(this.value)" placeholder="Mínimo 8 caracteres" required>
                <button type="button" class="toggle-pass" onclick="togglePassword('reg-senha', this)">Mostrar</button>
            </div>
            <div class="password-rules">
                <div class="rule" id="rule-len">○ Mínimo de 8 caracteres</div>
                <div class="rule" id="rule-upper">○ Pelo menos 1 letra maiúscula</div>
                <div class="rule" id="rule-num">○ Pelo menos 1 número</div>
                <div class="rule" id="rule-sym">○ Pelo menos 1 símbolo (!@#$%...)</div>
            </div>
        </div>

        <button type="submit" class="btn-submit">Gerar Credencial Corporativa</button>
    </form>

    <div class="security-footer">
        🔒 Conexão protegida por JWT &amp; Criptografia Bcrypt
    </div>
</div>

<script>
    const API_URL = "http://localhost:3000";

    function switchTab(tab) {
        const alertBox = document.getElementById("alert-box");
        alertBox.className = "alert";
        alertBox.textContent = "";

        if (tab === "login") {
            document.getElementById("tab-login").classList.add("active");
            document.getElementById("tab-register").classList.remove("active");
            document.getElementById("form-login").classList.remove("hidden");
            document.getElementById("form-register").classList.add("hidden");
        } else {
            document.getElementById("tab-register").classList.add("active");
            document.getElementById("tab-login").classList.remove("active");
            document.getElementById("form-register").classList.remove("hidden");
            document.getElementById("form-login").classList.add("hidden");
        }
    }

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            btn.textContent = "Ocultar";
        } else {
            input.type = "password";
            btn.textContent = "Mostrar";
        }
    }

    function checkPasswordStrength(senha) {
        updateRule("rule-len", senha.length >= 8);
        updateRule("rule-upper", /[A-Z]/.test(senha));
        updateRule("rule-num", /\d/.test(senha));
        updateRule("rule-sym", /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(senha));
    }

    function updateRule(id, isValid) {
        const el = document.getElementById(id);
        const text = el.textContent.slice(2);
        if (isValid) {
            el.classList.add("valid");
            el.textContent = "● " + text;
        } else {
            el.classList.remove("valid");
            el.textContent = "○ " + text;
        }
    }

    function showAlert(message, type) {
        const alertBox = document.getElementById("alert-box");
        alertBox.textContent = message;
        alertBox.className = "alert " + type;
    }

    async function handleRegister(e) {
        e.preventDefault();
        const nome = document.getElementById("reg-nome").value;
        const email = document.getElementById("reg-email").value;
        const codigo_convite = document.getElementById("reg-codigo").value;
        const senha = document.getElementById("reg-senha").value;

        try {
            const response = await fetch(`${API_URL}/auth/register`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ nome, email, senha, codigo_convite })
            });
            const data = await response.json();

            if (!response.ok) {
                showAlert(data.mensagem || "Erro ao criar credencial.", "error");
                return;
            }

            switchTab("login");
            document.getElementById("login-email").value = email;
            showAlert(data.mensagem + " Agora faça seu login.", "success");
        } catch (err) {
            showAlert("Falha de conexão com a API Node.js (porta 3000).", "error");
        }
    }

    async function handleLogin(e) {
        e.preventDefault();
        const email = document.getElementById("login-email").value;
        const senha = document.getElementById("login-senha").value;

        try {
            const response = await fetch(`${API_URL}/auth/login`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ email, senha })
            });
            const data = await response.json();

            if (!response.ok) {
                showAlert(data.mensagem || "Falha na autenticação.", "error");
                return;
            }

            localStorage.setItem("techstore_token", data.token);
            localStorage.setItem("techstore_user", JSON.stringify(data.usuario));

            showAlert("Login aprovado! Redirecionando para o ERP...", "success");
            setTimeout(() => {
                window.location.href = "index.php";
            }, 800);
        } catch (err) {
            showAlert("Falha de conexão com a API Node.js (porta 3000).", "error");
        }
    }
</script>

</body>
</html>