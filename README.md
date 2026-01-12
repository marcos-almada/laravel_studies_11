# 📝 Projeto Blog - Auth com Breeze e ACL com Gates

O objetivo foi criar uma aplicação funcional de Blog para consolidar o conhecimento sobre a integração entre o *scaffolding* do **Laravel Breeze** e a lógica de autorização manual via **Gates**.

## 🚀 O que foi construído

Diferente dos exercícios isolados anteriores, aqui foi desenvolvido um ciclo completo de aplicação:

- **Setup Robusto:** Configuração inicial usando Laravel Breeze para lidar com o login/registro.
- **Modelagem de Dados:**
  - Relacionamento **One-to-Many** (Um usuário possui muitos posts).
  - Migrations e Seeds para popular o banco com dados de teste realistas.
- **Componentização:** Criação de *Blade Components* específicos para renderizar os posts, mantendo o código limpo.
- **Sistema de Autorização (ACL):**
  - Definição de **Gates** para controlar quem pode deletar um post (apenas o dono ou administrador).
  - Proteção tanto no *Frontend* (escondendo botões) quanto no *Backend* (validando no Controller).
- **Funcionalidades do Blog:**
  - Listagem de posts na página inicial.
  - Criação de novos posts.
  - Exclusão de posts (com verificação de segurança).
  - Destaque de posts (lógica visual).

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Laravel Breeze** (Autenticação base)
- **Laravel Gates** (Autorização)
- **MySQL** (Banco de dados relacional)
