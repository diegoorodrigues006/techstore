const express = require("express");
const jwt = require("jsonwebtoken");
const { QueryTypes } = require("sequelize");
const sequelize = require("./config/database");
const Produto = require("./models/Produto");

const app = express();
const PORT = 3000;
const SECRET_KEY = "techstore_chave_secreta";

app.use(express.json());

// Libera requisições vindas do frontend PHP (Apache)
app.use((req, res, next) => {
  res.header("Access-Control-Allow-Origin", "*");
  res.header("Access-Control-Allow-Headers", "Origin, X-Requested-With, Content-Type, Accept, Authorization");
  res.header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS");
  next();
});

// Middleware de verificação de Token JWT
function verificarToken(req, res, next) {
  const authHeader = req.headers["authorization"];
  const token = authHeader && authHeader.split(" ")[1];

  if (!token) {
    return res.status(401).json({ mensagem: "Token não fornecido." });
  }

  jwt.verify(token, SECRET_KEY, (err, usuario) => {
    if (err) {
      return res.status(403).json({ mensagem: "Token inválido ou expirado." });
    }
    req.usuario = usuario;
    next();
  });
}

// Rota inicial
app.get("/", (req, res) => {
  res.json({ mensagem: "API da TechStore a funcionar!" });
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

app.post("/produtos", async (req, res) => {
  try {
    const { nome, preco, estoque } = req.body;
    const novoProduto = await Produto.create({ nome, preco, estoque });
    res.status(201).json(novoProduto);
  } catch (error) {
    res.status(400).json({ erro: "Erro ao cadastrar produto", detalhe: error.message });
  }
});

app.put("/produtos/:id", async (req, res) => {
  try {
    const produto = await Produto.findByPk(req.params.id);
    if (!produto) {
      return res.status(404).json({ mensagem: "Produto não encontrado." });
    }
    const { nome, preco, estoque } = req.body;
    await produto.update({ nome, preco, estoque });
    res.json(produto);
  } catch (error) {
    res.status(400).json({ erro: "Erro ao atualizar produto", detalhe: error.message });
  }
});

app.delete("/produtos/:id", async (req, res) => {
  try {
    const produto = await Produto.findByPk(req.params.id);
    if (!produto) {
      return res.status(404).json({ mensagem: "Produto não encontrado." });
    }
    await produto.destroy();
    res.json({ mensagem: "Produto removido com sucesso." });
  } catch (error) {
    res.status(500).json({ erro: "Erro ao remover produto", detalhe: error.message });
  }
});

// --- AUTENTICAÇÃO JWT E ROTA PROTEGIDA ---

app.post("/login", async (req, res) => {
  try {
    const { email } = req.body;
    const clientes = await sequelize.query(
      "SELECT id, nome, email FROM clientes WHERE email = :email LIMIT 1",
      { replacements: { email }, type: QueryTypes.SELECT }
    );

    if (clientes.length === 0) {
      return res.status(401).json({ mensagem: "Cliente não encontrado." });
    }

    const cliente = clientes[0];
    const token = jwt.sign(
      { id: cliente.id, nome: cliente.nome, email: cliente.email },
      SECRET_KEY,
      { expiresIn: "1h" }
    );

    res.json({ mensagem: "Login realizado com sucesso!", token });
  } catch (error) {
    res.status(500).json({ erro: "Erro no servidor", detalhe: error.message });
  }
});

app.get("/dashboard", verificarToken, (req, res) => {
  res.json({
    mensagem: `Bem-vindo à área restrita da TechStore, ${req.usuario.nome}!`,
    usuario: req.usuario,
  });
});

// Middleware global de tratamento de erros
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