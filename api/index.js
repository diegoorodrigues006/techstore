const express = require("express");
const jwt = require("jsonwebtoken");
const bcrypt = require("bcryptjs");
const { QueryTypes } = require("sequelize");
const sequelize = require("./config/database");
const Produto = require("./models/Produto");

const app = express();
const PORT = 3000;
const SECRET_KEY = "techstore_chave_secreta";

const CODIGO_CONVITE_OPERADOR = "TECHSTORE-2026";
const CODIGO_CONVITE_ADMIN = "TECHSTORE-ADMIN-2026";

app.use(express.json());

app.use((req, res, next) => {
  res.header("Access-Control-Allow-Origin", "*");
  res.header("Access-Control-Allow-Headers", "Origin, X-Requested-With, Content-Type, Accept, Authorization");
  res.header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS");
  if (req.method === "OPTIONS") {
    return res.sendStatus(200);
  }
  next();
});

function verificarToken(req, res, next) {
  const authHeader = req.headers["authorization"];
  const token = authHeader && authHeader.split(" ")[1];

  if (!token) {
    return res.status(401).json({ mensagem: "Acesso negado. Token não fornecido." });
  }

  jwt.verify(token, SECRET_KEY, (err, usuario) => {
    if (err) {
      return res.status(403).json({ mensagem: "Sessão inválida ou expirada. Faça login novamente." });
    }
    req.usuario = usuario;
    next();
  });
}

function validarSenhaForte(senha) {
  const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{8,}$/;
  return regex.test(senha);
}

// Helper de Auditoria Corporativa
async function registrarLog(usuario, acao, detalhes, transaction = null) {
  try {
    await sequelize.query(
      "INSERT INTO logs_atividade (usuario_nome, usuario_email, acao, detalhes) VALUES (:nome, :email, :acao, :detalhes)",
      {
        replacements: {
          nome: usuario?.nome || "Sistema",
          email: usuario?.email || "sistema@techstore.com",
          acao,
          detalhes
        },
        type: QueryTypes.INSERT,
        transaction
      }
    );
  } catch (err) {
    console.error("Aviso: falha ao gravar log de auditoria:", err.message);
  }
}

app.get("/", (req, res) => {
  res.json({ mensagem: "API da TechStore a funcionar!" });
});

// --- AUTENTICAÇÃO CORPORATIVA (ETAPA 1) ---

app.post("/auth/register", async (req, res) => {
  try {
    const { nome, email, senha, codigo_convite } = req.body;

    if (!nome || !email || !senha || !codigo_convite) {
      return res.status(400).json({ mensagem: "Preencha todos os campos obrigatórios." });
    }

    let cargo = null;
    if (codigo_convite === CODIGO_CONVITE_ADMIN) {
      cargo = "admin";
    } else if (codigo_convite === CODIGO_CONVITE_OPERADOR) {
      cargo = "operador";
    } else {
      return res.status(403).json({ mensagem: "Código de convite corporativo inválido." });
    }

    if (!validarSenhaForte(senha)) {
      return res.status(400).json({
        mensagem: "A senha deve ter no mínimo 8 caracteres, 1 letra maiúscula, 1 número e 1 símbolo."
      });
    }

    const existente = await sequelize.query(
      "SELECT id FROM usuarios_sistema WHERE email = :email LIMIT 1",
      { replacements: { email }, type: QueryTypes.SELECT }
    );

    if (existente.length > 0) {
      return res.status(409).json({ mensagem: "Este e-mail corporativo já possui cadastro." });
    }

    const salt = await bcrypt.genSalt(10);
    const senha_hash = await bcrypt.hash(senha, salt);

    await sequelize.query(
      "INSERT INTO usuarios_sistema (nome, email, senha_hash, cargo, status) VALUES (:nome, :email, :senha_hash, :cargo, 'ativo')",
      {
        replacements: { nome: nome.trim(), email: email.trim().toLowerCase(), senha_hash, cargo },
        type: QueryTypes.INSERT
      }
    );

    await registrarLog({ nome: nome.trim(), email: email.trim().toLowerCase() }, "CADASTRO_USUARIO", `Nova credencial criada com perfil ${cargo.toUpperCase()}.`);

    res.status(201).json({
      mensagem: `Credencial corporativa criada com sucesso! Perfil atribuído: ${cargo.toUpperCase()}.`
    });
  } catch (error) {
    res.status(500).json({ mensagem: "Erro ao registrar colaborador.", detalhe: error.message });
  }
});

app.post("/auth/login", async (req, res) => {
  try {
    const { email, senha } = req.body;

    if (!email || !senha) {
      return res.status(400).json({ mensagem: "Informe e-mail e senha." });
    }

    const usuarios = await sequelize.query(
      "SELECT id, nome, email, senha_hash, cargo, status FROM usuarios_sistema WHERE email = :email LIMIT 1",
      { replacements: { email: email.trim().toLowerCase() }, type: QueryTypes.SELECT }
    );

    if (usuarios.length === 0) {
      return res.status(401).json({ mensagem: "Credenciais inválidas." });
    }

    const usuario = usuarios[0];

    if (usuario.status !== "ativo") {
      return res.status(403).json({ mensagem: "Conta inativa. Procure o administrador do sistema." });
    }

    const senhaValida = await bcrypt.compare(senha, usuario.senha_hash);
    if (!senhaValida) {
      return res.status(401).json({ mensagem: "Credenciais inválidas." });
    }

    const token = jwt.sign(
      { id: usuario.id, nome: usuario.nome, email: usuario.email, cargo: usuario.cargo },
      SECRET_KEY,
      { expiresIn: "8h" }
    );

    await registrarLog(usuario, "LOGIN", "Acesso autenticado ao portal Mini-ERP.");

    res.json({
      mensagem: "Autenticação realizada com sucesso!",
      token,
      usuario: {
        id: usuario.id,
        nome: usuario.nome,
        email: usuario.email,
        cargo: usuario.cargo
      }
    });
  } catch (error) {
    res.status(500).json({ mensagem: "Erro interno ao autenticar.", detalhe: error.message });
  }
});

// --- DASHBOARD EXECUTIVO & DADOS ERP (ETAPAS 2 & 4) ---

app.get("/erp/resumo", verificarToken, async (req, res) => {
  try {
    const produtos = await Produto.findAll({ order: [["id", "ASC"]] });
    const clientes = await sequelize.query(
      "SELECT id, nome, email FROM clientes ORDER BY id DESC",
      { type: QueryTypes.SELECT }
    );

    let pedidos = [];
    try {
      pedidos = await sequelize.query(
        `SELECT p.*, c.nome AS cliente_nome, c.email AS cliente_email, pr.nome AS produto_nome, pr.preco AS produto_preco
         FROM pedidos p
         LEFT JOIN clientes c ON p.cliente_id = c.id
         LEFT JOIN produtos pr ON p.produto_id = pr.id
         ORDER BY p.id DESC`,
        { type: QueryTypes.SELECT }
      );
    } catch (e) {
      pedidos = [];
    }

    let logs = [];
    try {
      logs = await sequelize.query(
        "SELECT id, usuario_nome, usuario_email, acao, detalhes, criado_em FROM logs_atividade ORDER BY id DESC LIMIT 50",
        { type: QueryTypes.SELECT }
      );
    } catch (e) {
      logs = [];
    }

    let faturamentoTotal = 0;
    let pedidosAbertos = 0;

    pedidos.forEach((ped) => {
      const valorPedido = ped.valor_total
        ? Number(ped.valor_total)
        : Number(ped.produto_preco || 0) * Number(ped.quantidade || 1);
      faturamentoTotal += valorPedido;

      if (ped.status !== "Pedido Pronto") {
        pedidosAbertos++;
      }
    });

    const ticketMedio = pedidos.length > 0 ? faturamentoTotal / pedidos.length : 0;
    const estoqueCritico = produtos.filter((p) => Number(p.estoque) < 5);

    res.json({
      usuario: req.usuario,
      kpis: {
        faturamento_total: faturamentoTotal,
        ticket_medio: ticketMedio,
        total_pedidos: pedidos.length,
        pedidos_abertos: pedidosAbertos,
        total_clientes: clientes.length,
        itens_estoque_critico: estoqueCritico.length
      },
      alertas_reposicao: estoqueCritico,
      produtos,
      clientes,
      pedidos,
      logs
    });
  } catch (error) {
    res.status(500).json({ mensagem: "Erro ao carregar resumo do ERP.", detalhe: error.message });
  }
});

// --- GESTÃO DE PEDIDOS & ESTEIRA DE STATUS (ETAPA 3) ---

app.post("/pedidos", verificarToken, async (req, res) => {
  const t = await sequelize.transaction();
  try {
    const { cliente_id, produto_id, quantidade } = req.body;
    const qtd = parseInt(quantidade, 10);

    if (!cliente_id || !produto_id || !qtd || qtd <= 0) {
      await t.rollback();
      return res.status(400).json({ mensagem: "Selecione cliente, produto e uma quantidade válida." });
    }

    const produto = await Produto.findByPk(produto_id, {
      transaction: t,
      lock: t.LOCK.UPDATE
    });

    if (!produto) {
      await t.rollback();
      return res.status(404).json({ mensagem: "Produto não encontrado." });
    }

    if (Number(produto.estoque) < qtd) {
      await t.rollback();
      return res.status(400).json({
        mensagem: `Estoque insuficiente para "${produto.nome}". Disponível: ${produto.estoque} un.`
      });
    }

    const valorTotal = Number(produto.preco) * qtd;
    const novoEstoque = Number(produto.estoque) - qtd;

    await produto.update({ estoque: novoEstoque }, { transaction: t });

    const [pedidoId] = await sequelize.query(
      `INSERT INTO pedidos (cliente_id, produto_id, quantidade, valor_total, status)
       VALUES (:cliente_id, :produto_id, :quantidade, :valor_total, 'Pedido Feito')`,
      {
        replacements: {
          cliente_id,
          produto_id,
          quantidade: qtd,
          valor_total: valorTotal
        },
        type: QueryTypes.INSERT,
        transaction: t
      }
    );

    await registrarLog(
      req.usuario,
      "NOVO_PEDIDO",
      `Pedido #${pedidoId} registrado (${qtd}x ${produto.nome} — R$ ${valorTotal.toFixed(2)}). Estoque restante: ${novoEstoque} un.`,
      t
    );

    await t.commit();

    res.status(201).json({
      mensagem: "Pedido registrado e estoque atualizado com sucesso!",
      pedido_id: pedidoId,
      novo_estoque: novoEstoque
    });
  } catch (error) {
    await t.rollback();
    res.status(500).json({ mensagem: "Erro ao processar pedido.", detalhe: error.message });
  }
});

app.put("/pedidos/:id/status", verificarToken, async (req, res) => {
  try {
    const { status } = req.body;
    const statusPermitidos = ["Pedido Feito", "Em Andamento", "Preparando", "Pedido Pronto"];

    if (!statusPermitidos.includes(status)) {
      return res.status(400).json({ mensagem: "Status inválido na esteira." });
    }

    await sequelize.query(
      "UPDATE pedidos SET status = :status WHERE id = :id",
      {
        replacements: { status, id: req.params.id },
        type: QueryTypes.UPDATE
      }
    );

    await registrarLog(
      req.usuario,
      "STATUS_PEDIDO",
      `Pedido #${req.params.id} movido na esteira para "${status}".`
    );

    res.json({ mensagem: `Status do pedido #${req.params.id} atualizado para "${status}".` });
  } catch (error) {
    res.status(500).json({ mensagem: "Erro ao atualizar status do pedido.", detalhe: error.message });
  }
});

// --- CRUD DE PRODUTOS (Sequelize) ---

app.get("/produtos", async (req, res) => {
  try {
    const produtos = await Produto.findAll();
    res.json(produtos);
  } catch (error) {
    res.status(500).json({ erro: "Erro ao buscar produtos", detalhe: error.message });
  }
});

app.post("/produtos", verificarToken, async (req, res) => {
  try {
    const { nome, preco, estoque } = req.body;
    const novoProduto = await Produto.create({ nome, preco, estoque });
    await registrarLog(req.usuario, "NOVO_PRODUTO", `Produto "${nome}" cadastrado (R$ ${preco} | ${estoque} un.).`);
    res.status(201).json(novoProduto);
  } catch (error) {
    res.status(400).json({ erro: "Erro ao cadastrar produto", detalhe: error.message });
  }
});

app.put("/produtos/:id", verificarToken, async (req, res) => {
  try {
    const produto = await Produto.findByPk(req.params.id);
    if (!produto) {
      return res.status(404).json({ mensagem: "Produto não encontrado." });
    }
    const { nome, preco, estoque } = req.body;
    await produto.update({ nome, preco, estoque });
    await registrarLog(req.usuario, "ATUALIZACAO_ESTOQUE", `Produto #${req.params.id} (${nome}) atualizado para ${estoque} un. em estoque.`);
    res.json(produto);
  } catch (error) {
    res.status(400).json({ erro: "Erro ao atualizar produto", detalhe: error.message });
  }
});

app.delete("/produtos/:id", verificarToken, async (req, res) => {
  try {
    const produto = await Produto.findByPk(req.params.id);
    if (!produto) {
      return res.status(404).json({ mensagem: "Produto não encontrado." });
    }
    const nomeRemovido = produto.nome;
    await produto.destroy();
    await registrarLog(req.usuario, "EXCLUSAO_PRODUTO", `Produto #${req.params.id} ("${nomeRemovido}") removido do catálogo.`);
    res.json({ mensagem: "Produto removido com sucesso." });
  } catch (error) {
    res.status(500).json({ erro: "Erro ao remover produto", detalhe: error.message });
  }
});

// --- CLIENTES ---

app.post("/clientes", verificarToken, async (req, res) => {
  try {
    const { nome, email } = req.body;
    if (!nome || !email) {
      return res.status(400).json({ mensagem: "Nome e e-mail são obrigatórios." });
    }
    await sequelize.query(
      "INSERT INTO clientes (nome, email) VALUES (:nome, :email)",
      { replacements: { nome: nome.trim(), email: email.trim().toLowerCase() }, type: QueryTypes.INSERT }
    );
    await registrarLog(req.usuario, "NOVO_CLIENTE", `Cliente "${nome.trim()}" (${email.trim().toLowerCase()}) adicionado à base.`);
    res.status(201).json({ mensagem: "Cliente cadastrado com sucesso!" });
  } catch (error) {
    res.status(500).json({ mensagem: "Erro ao cadastrar cliente.", detalhe: error.message });
  }
});

app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ erro: "Erro interno no servidor." });
});

async function iniciarServidor() {
  try {
    await sequelize.authenticate();
    console.log("✅ Conexão ao MySQL (techstore) estabelecida com sucesso!");
    app.listen(PORT, () => {
      console.log(`🚀 Servidor Express rodando em http://localhost:${PORT}`);
    });
  } catch (error) {
    console.error("❌ Erro ao conectar ao banco de dados:", error);
  }
}

iniciarServidor();