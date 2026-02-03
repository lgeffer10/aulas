# 13e30 - Sistema de Gerenciamento de Aulas

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)
![SQLite](https://img.shields.io/badge/SQLite-3-orange.svg)

Sistema moderno de gerenciamento de aulas com interface inspirada no design da Apple, desenvolvido para proporcionar uma experiência premium de organização de conteúdo educacional.

## 📋 Sobre o Projeto

O **13e30** é uma plataforma de gerenciamento de aulas que permite aos usuários criar, organizar e anotar suas aulas de forma intuitiva e eficiente. O sistema conta com recursos de IA para estruturação automática de notas e resumos, proporcionando uma experiência moderna e produtiva.

### ✨ Principais Funcionalidades

- 🎨 **Interface Premium**: Design inspirado no estilo Apple com glassmorphism e animações suaves
- 📚 **Gerenciamento de Aulas**: Criação e organização de aulas com cores personalizáveis
- 📝 **Sistema de Notas**: Editor de texto para anotações em tempo real
- 🤖 **IA Estruturadora**: Recurso de inteligência artificial para organizar e resumir notas
- 💾 **Persistência Local**: Banco de dados SQLite para armazenamento eficiente
- 📱 **Design Responsivo**: Interface adaptável para desktop, tablet e mobile

## 🛠️ Tecnologias Utilizadas

### Frontend
- **HTML5** - Estrutura semântica
- **Tailwind CSS** - Framework CSS utilitário
- **JavaScript (Vanilla)** - Lógica do cliente
- **AJAX** - Comunicação assíncrona com o servidor

### Backend
- **PHP 7.4+** - Linguagem do servidor
- **SQLite 3** - Banco de dados relacional
- **PDO** - Abstração de banco de dados

### Design
- **Google Fonts (Inter)** - Tipografia moderna
- **Glassmorphism** - Efeito de vidro fosco
- **Smooth Animations** - Transições suaves

## 📁 Estrutura do Projeto

```
aulas/
├── api/
│   ├── ai_structure.php    # Endpoint de IA para estruturação de notas
│   ├── classes.php          # CRUD de aulas
│   └── notes.php            # CRUD de notas
├── assets/
│   ├── css/
│   └── js/
│       ├── app.js           # Script principal do dashboard
│       └── class_detail.js  # Script da página de detalhes
├── database/
│   └── database.sqlite      # Banco de dados SQLite
├── class_detail.php         # Página de detalhes da aula
├── db.php                   # Configuração do banco de dados
├── index.php                # Dashboard principal
├── setup_db.php             # Script de inicialização do banco
└── README.md                # Este arquivo
```

## 🚀 Instalação e Configuração

### Pré-requisitos

- PHP 7.4 ou superior
- SQLite3 habilitado no PHP
- Servidor web (Apache, Nginx ou WAMP/XAMPP)
- Navegador moderno (Chrome, Firefox, Safari, Edge)

### Passo a Passo

1. **Clone o repositório ou faça download dos arquivos**
   ```bash
   git clone <seu-repositorio>
   cd aulas
   ```

2. **Configure o servidor web**
   - Coloque os arquivos na pasta do seu servidor web (ex: `C:\wamp64\www\aulas`)
   - Certifique-se de que o PHP está configurado corretamente

3. **Inicialize o banco de dados**
   - Acesse via navegador: `http://localhost/aulas/setup_db.php`
   - Verifique se a mensagem de sucesso aparece
   - O banco de dados será criado automaticamente em `database/database.sqlite`

4. **Acesse o sistema**
   - Abra: `http://localhost/aulas/`
   - Comece criando sua primeira aula!

## 💡 Como Usar

### Criando uma Aula

1. Clique no botão **"+ Nova Aula"** na barra lateral
2. Preencha o título e descrição
3. Escolha uma cor para identificação visual
4. Clique em **"Criar Aula"**

### Adicionando Notas

1. Clique em uma aula no dashboard
2. Digite suas anotações no editor central
3. Clique em **"Salvar Nota"** para persistir o conteúdo
4. Use o botão **"IA Resume"** para gerar um resumo estruturado

### Organizando Conteúdo

- As aulas são exibidas em cards coloridos no dashboard
- Cada aula pode ter múltiplas notas associadas
- O histórico de notas fica disponível na barra lateral direita
- Notas podem ser do tipo: nota, resumo ou definição

## 🎨 Personalização de Cores

O sistema oferece 4 opções de cores para categorizar suas aulas:

- 🔵 **Azul** (azul-500)
- 🟢 **Verde** (verde-500)
- 🟣 **Roxo** (roxo-500)
- 🟠 **Laranja** (laranja-500)

## 🗄️ Estrutura do Banco de Dados

### Tabela: `classes`
| Campo       | Tipo    | Descrição                    |
|-------------|---------|------------------------------|
| id          | INTEGER | Chave primária (auto)        |
| title       | TEXT    | Título da aula               |
| description | TEXT    | Descrição da aula            |
| color       | TEXT    | Cor (blue, green, purple, orange) |
| icon        | TEXT    | Ícone da aula (padrão: academic-cap) |
| created_at  | DATETIME| Data de criação              |

### Tabela: `notes`
| Campo        | Tipo    | Descrição                    |
|--------------|---------|------------------------------|
| id           | INTEGER | Chave primária (auto)        |
| class_id     | INTEGER | Referência à aula (FK)       |
| content      | TEXT    | Conteúdo da nota             |
| raw_content  | TEXT    | Conteúdo original (pré-IA)   |
| type         | TEXT    | Tipo (note, summary, definition) |
| created_at   | DATETIME| Data de criação              |

## 🔌 API Endpoints

### Classes

- **GET** `/api/classes.php` - Lista todas as aulas
- **POST** `/api/classes.php` - Cria nova aula
- **GET** `/api/classes.php?id={id}` - Busca aula específica

### Notas

- **GET** `/api/notes.php?class_id={id}` - Lista notas de uma aula
- **POST** `/api/notes.php` - Cria nova nota
- **DELETE** `/api/notes.php?id={id}` - Remove nota

### IA

- **POST** `/api/ai_structure.php` - Estrutura conteúdo com IA
  - Body: `{ "content": "texto para estruturar" }`
  - Response: `{ "structured": "texto estruturado" }`

## 🤖 Recurso de IA

O sistema inclui um endpoint de IA simulado que estrutura automaticamente suas notas. Em produção, este endpoint pode ser integrado com:

- OpenAI GPT API
- Google Gemini API
- Anthropic Claude API
- Outras APIs de LLM

Para integrar uma IA real, edite o arquivo `api/ai_structure.php` e implemente a chamada à API desejada.

## 🎯 Roadmap

- [ ] Autenticação de usuários
- [ ] Sistema de tags e categorias
- [ ] Exportação de notas (PDF, Markdown)
- [ ] Busca avançada
- [ ] Modo escuro
- [ ] Integração com calendário
- [ ] Notificações e lembretes
- [ ] Compartilhamento de aulas
- [ ] Tema customizável
- [ ] PWA (Progressive Web App)

## 🤝 Contribuindo

Contribuições são bem-vindas! Sinta-se à vontade para:

1. Fazer um fork do projeto
2. Criar uma branch para sua feature (`git checkout -b feature/MinhaFeature`)
3. Commitar suas mudanças (`git commit -m 'Adiciona MinhaFeature'`)
4. Fazer push para a branch (`git push origin feature/MinhaFeature`)
5. Abrir um Pull Request

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 👨‍💻 Autor

Desenvolvido com por Luander Geffer
## 📧 Contato

- Email: luandergeffer9@gmail.com   
- LinkedIn: [Seu LinkedIn]
- GitHub: [Seu GitHub]

## 🙏 Agradecimentos

- Tailwind CSS pela framework fantástica
- Apple pelo design inspirador
- Comunidade open-source

---

⭐ Se este projeto foi útil para você, considere dar uma estrela no repositório!
