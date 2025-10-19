# Sistema Juros Simples

Sistema de gestão financeira com cálculo de juros simples e compostos, desenvolvido em PHP com interface moderna e responsiva.

## Funcionalidades

- **Dashboard Financeiro**: Visualização rápida de saldo, receitas, despesas e juros acumulados
- **Calculadora de Juros**: Cálculo de juros simples e compostos com gráficos de evolução
- **Gestão de Lançamentos**: Controle de receitas e despesas com categorização
- **Multi-empresas**: Suporte para gerenciar múltiplas empresas
- **Responsivo**: Interface adaptada para dispositivos móveis e desktop
- **PWA**: Funciona como aplicativo instalável em dispositivos móveis

## Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Extensões PHP: PDO, PDO_MySQL, mbstring, json

## Instalação

1. Clone ou faça download deste repositório
2. Certifique-se de que o PHP está instalado e configurado corretamente
3. Acesse `http://seu-servidor/juros_simple_php/install/install.php`
4. Siga as instruções do assistente de instalação

## Estrutura do Projeto

```
juros_simple_php/
├── assets/           # Arquivos estáticos (CSS, JS, imagens)
├── config/           # Arquivos de configuração
├── includes/         # Funções e classes auxiliares
├── install/          # Scripts de instalação
├── pages/            # Páginas do sistema
├── templates/        # Templates reutilizáveis
└── index.php         # Ponto de entrada do sistema
```

## Desenvolvimento

O sistema foi desenvolvido utilizando:

- PHP para o backend
- MySQL para o banco de dados
- Bootstrap 4 para o layout responsivo
- Chart.js para gráficos
- FontAwesome para ícones

## Acesso ao Sistema

Após a instalação, acesse o sistema usando:

- URL: `http://seu-servidor/juros_simple_php/`
- Email: (o email configurado durante a instalação)
- Senha: (a senha configurada durante a instalação)

## Funcionalidades Principais

### Dashboard

O dashboard apresenta uma visão geral das finanças, incluindo:
- Saldo atual
- Receitas e despesas mensais
- Juros acumulados
- Gráficos de evolução financeira

### Calculadora de Juros

Permite calcular:
- Juros simples
- Juros compostos
- Visualização da evolução do montante em gráficos
- Tabela detalhada de evolução período a período

### Lançamentos Financeiros

Gerenciamento completo de transações financeiras:
- Cadastro de receitas e despesas
- Categorização
- Filtros por data, tipo e categoria
- Visualização de saldo por período

## Licença

Este projeto está licenciado sob a licença MIT.

## Suporte

Para suporte, entre em contato através do email: suporte@jurossimples.com