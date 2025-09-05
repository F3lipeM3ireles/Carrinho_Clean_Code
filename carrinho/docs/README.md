# Simulador de Carrinho de Compras

**Disciplina:** Design Patterns & Clean Code  
**Projeto:** Simulador de Carrinho de Compras  

**Integrantes da Dupla:**  
- Nome 1 — RA XXXXX  
- Nome 2 — RA XXXXX  

---

## 🚀 Instruções de Execução

1. Instale e configure o XAMPP
2. Copie este projeto para a pasta `htdocs` do XAMPP.  
3. Inicie o Apache pelo painel do XAMPP.
4. No navegador, acesse:
http://localhost/carrinho

---

## 📂 Estrutura do Projeto

carrinho/
├── src/
│ └── cart.php
├── docs/
│ └── README.md (este arquivo)
└── index.php

---

## ⚙️ Funcionalidades Implementadas

- Listagem de produtos disponíveis.
- Adicionar itens ao carrinho (com validação de estoque).
- Remover itens do carrinho.
- Calcular subtotal e total dos itens.
- Aplicar cupom de desconto (`DESCONTO10` → 10%).
- Exibir resumo do carrinho com desconto aplicado.

---

## 📌 Regras de Negócio

1. Cada produto tem: `id`, `nome`, `preco`, `estoque`.  
2. Não é permitido adicionar quantidade maior do que o estoque.  
3. Remover um item devolve o estoque correspondente.  
4. O cupom `DESCONTO10` aplica 10% de desconto sobre o total.  

---

## 📉 Limitações

- Não há persistência em banco de dados (uso apenas de arrays em memória).  
- Não há interface gráfica — apenas execução em PHP puro.  
- Não há sistema de login/usuário.  

---

## 🧪 Casos de Teste (Exemplos)

- **Caso 1 — Adicionar produto válido**  
  Entrada: produto id=1, quantidade=2  
  Saída esperada: produto adicionado, estoque atualizado.  

- **Caso 2 — Adicionar além do estoque**  
  Entrada: produto id=3, quantidade=10  
  Saída esperada: mensagem "Estoque insuficiente".  

- **Caso 3 — Remover produto do carrinho**  
  Entrada: remover produto id=1  
  Saída esperada: produto removido, estoque restaurado.  

- **Caso 4 — Aplicar cupom de desconto**  
  Entrada: cupom `DESCONTO10`  
  Saída esperada: total reduzido em 10%.  