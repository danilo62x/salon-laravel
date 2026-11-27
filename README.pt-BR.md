# Salão & Barbearia / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Sistema para salão de beleza/barbearia em Laravel 11 + Tailwind: site público (serviços, profissionais, agendar) e gestão (recepção) com dashboard (agendamentos hoje, faturamento, ticket médio, ocupação), agenda por profissional, comandas (serviços + produtos), serviços, profissionais e clientes (fidelidade). i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Agenda por profissional + agendar
- Comandas: serviços + produtos
- Profissionais, serviços e clientes
- Dashboard: faturamento e ocupação
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Serviços: Vitrine e agendar
- Agenda: Por profissional
- Comandas: Serviços e produtos
- Dashboard: Faturamento e ocupação

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `recepcao@salao.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/salon-react
- Vue 3: https://github.com/danilo62x/salon-vue3
- Angular 19: https://github.com/danilo62x/salon-angular
- HTML estático: https://github.com/danilo62x/salon-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
