# 📨 Blast Email - Gerenciador de Envio de E-mails

O **Blast Email** é um sistema de gerenciamento de campanhas e disparos massivos de e-mails. O projeto foca no processamento eficiente de grandes volumes de dados (via upload de CSV) e na garantia de integridade das operações utilizando recursos avançados do ecossistema Laravel.

---

## 🏛️ Arquitetura MVC (Model-View-Controller)

A aplicação foi estruturada seguindo os padrões de projeto recomendados para garantir escalabilidade e separação de responsabilidades.

* **Models:** Utilização de **Eloquent ORM** para representar as campanhas e listas de contatos, com suporte a **Database Transactions** para garantir que o processamento do CSV seja atômico.
* **Views:** Interfaces dinâmicas construídas com  **Blade Components** , aproveitando o poder do **Tailwind CSS** e a biblioteca de componentes **DaisyUI** para um visual moderno e limpo.
* **Controllers:** Lógica de negócio organizada com o auxílio de  **Route Model Binding** , injetando as instâncias dos modelos diretamente nas rotas para um código mais conciso.

---

## 🛠️ Tecnologias e Conceitos Aplicados

### **Core & Infraestrutura**

* **Laravel 12 & PHP 8.2.25:** Exploração das últimas funcionalidades do framework e da linguagem.
* **Migrations & Schema:** Modelagem de dados estruturada para gerenciar usuários e logs de envio.
* **Artisan Commands:** Automação de processos via CLI para agilizar o desenvolvimento.

### **Segurança e Validação**

* **Laravel Breeze:** Sistema de autenticação robusto como fundação para o acesso administrativo.
* **Form Requests:** Validação customizada para garantir a integridade dos arquivos CSV e dados de campanha.
* **Policies (Políticas de Segurança):** Implementação de regras de autorização para restringir o acesso a dados sensíveis.

### **Ferramentas de Monitoramento e Teste**

* **Laravel DebugBar:** Inspeção profunda de queries, tempo de carregamento e uso de memória.
* **MailPit:** Integração com servidor SMTP local para validação visual dos e-mails disparados.

---

## 🔧 Instalação e Configuração

### Pré-requisitos

* PHP 8.2.25+
* Composer
* Node.js & NPM
* SQLite (ou banco de preferência)

### Passo a Passo

1. **Clone o projeto:**
   **Bash**

   ```
   git clone https://github.com/VictorIshizuka/blast-email-laravel.git
   cd blast-email-laravel
   ```
2. **Instale as dependências:**
   **Bash**

   ```
   composer install
   npm install
   ```
3. **Ambiente e Banco de Dados:**
   **Bash**

   ```
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate --seed
   ```
4. **Servidor de E-mail (MailPit):**

   * Certifique-se de que o MailPit esteja rodando e as credenciais no `.env` apontem para a porta SMTP correta (geralmente `1025`).
5. **Rodar a aplicação:**
   **Bash**

   ```
   php artisan serve
   # Em outro terminal:
   npm run dev
   ```

---

**Desenvolvido por [Victor Ishizuka](https://github.com/VictorIshizuka)**
