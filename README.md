# 🚀 PHP Queue Performance Testing

> Um laboratório prático para comparar o impacto de usar **filas assíncronas** em um fluxo de checkout — testando dois backends de fila (**MySQL** e **RabbitMQ**) sob carga com **Grafana K6**.

---

## 📋 Sobre o Projeto

Este projeto simula um fluxo de **checkout de e-commerce** com duas abordagens distintas:

| Abordagem | Rota | Comportamento |
|---|---|---|
| **Síncrona** | `POST /api/checkout` | Processa pagamento e envia e-mail **durante** a requisição HTTP |
| **Event-Driven** | `POST /api/checkout-event` | Salva o pedido e retorna `202 Accepted` imediatamente; pagamento e e-mail são processados em **background** via fila |

O objetivo é observar, com métricas reais, **o quanto filas assíncronas melhoram o throughput e a latência** de uma API sob carga — e comparar o comportamento usando **MySQL** (via tabela `jobs`) vs **RabbitMQ** como backend de filas.

### Fluxo Event-Driven

```
POST /api/checkout-event
        │
        ▼
[ ProcessEventDrivenCheckoutUseCase ]
  1. Valida estoque e cria Order (DB)
  2. Dispara evento CheckoutInitiated
  3. Retorna 202 imediatamente
        │
        ▼ (background, via fila)
[ Listener: ProcessCheckoutPayment ]
  → UseCase: ProcessOrderPaymentUseCase
    - Processa pagamento (200ms simulado)
    - Atualiza status da Order
    - Dispara CheckoutPaymentProcessed
        │
        ▼ (background, via fila)
[ Listener: SendCheckoutConfirmationEmail ]
  → UseCase: SendOrderConfirmationEmailUseCase
    - Envia e-mail de confirmação
```

---

## 🏗️ Arquitetura

O projeto segue **Clean Architecture** com **Domain-Driven Design (DDD)**:

```
app/
├── Domain/                    # Regras de negócio puras (sem frameworks)
│   ├── Entities/              # Order, OrderItem, Product
│   ├── Events/                # CheckoutInitiated, CheckoutPaymentProcessed
│   └── Repositories/          # Interfaces de repositório
│
├── Application/               # Orquestração dos casos de uso
│   ├── UseCases/              # ProcessCheckoutUseCase, ProcessOrderPaymentUseCase...
│   ├── DTOs/                  # Input e Output DTOs
│   └── Ports/                 # Interfaces: PaymentGateway, EmailSender, EventDispatcher
│
├── Infrastructure/            # Detalhes de implementação (Laravel, Eloquent, etc.)
│   ├── Adapters/              # FakePaymentGateway, LaravelEmailSender, LaravelEventDispatcher
│   └── Persistence/           # Repositórios Eloquent
│
├── Http/                      # Controllers (camada de entrega HTTP)
│   └── Controllers/
│
└── Listeners/                 # Adaptadores finos entre eventos e UseCases
```

**Regra de dependência:** `Domain` → `Application` → `Infrastructure/Http`. O Domain não conhece Laravel.

---

## 🛠️ Tecnologias

| Tecnologia | Papel |
|---|---|
| **PHP 8.2 + Laravel 12** | Backend da API |
| **MySQL 8** | Banco de dados principal + backend de fila (opção 1) |
| **RabbitMQ 3** | Message broker para filas (opção 2) |
| **Grafana K6** | Ferramenta de load testing |
| **InfluxDB 1.8** | Armazenamento das métricas do K6 |
| **Grafana** | Dashboard de visualização das métricas em tempo real |
| **MailHog** | Servidor SMTP fake para capturar e-mails em desenvolvimento |
| **Docker + Docker Compose** | Ambiente isolado e reproduzível |

---

## ⚙️ Setup

### Pré-requisitos

- Docker e Docker Compose instalados
- Git

### 1. Clone o repositório

```bash
git clone <url-do-repositorio>
cd php-testing
```

### 2. Configure o ambiente

```bash
cp .env.example .env
```

Edite o `.env` e ajuste as variáveis conforme necessário. Os valores padrão já funcionam com o Docker Compose.

**Para usar RabbitMQ como backend de fila:**
```env
QUEUE_CONNECTION=rabbitmq
```

**Para usar MySQL como backend de fila:**
```env
QUEUE_CONNECTION=database
```

### 3. Suba os containers

```bash
docker-compose up -d
```

### 4. Instale dependências e rode as migrations

```bash
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

### 5. Inicie o servidor e o queue worker

```bash
docker-compose exec app composer run dev
```

Este comando sobe simultaneamente:
- Servidor PHP (`php artisan serve`)
- Queue Worker (`php artisan queue:listen`)
- Log watcher (`php artisan pail`)
- Vite dev server

---

## 🧪 Rodando os Testes de Carga

### Zerar os dados antes de cada rodada

```bash
# Limpar métricas do Grafana/InfluxDB
docker-compose exec influxdb influx -execute 'DROP DATABASE k6; CREATE DATABASE k6;'

# Resetar banco de dados (orders e produtos)
docker-compose exec app php artisan migrate:fresh --seed

# Limpar fila do RabbitMQ (se estiver usando)
docker-compose exec rabbitmq rabbitmqadmin purge queue name=default
```

### Executar o teste

```bash
# Fluxo SÍNCRONO — processa tudo durante a requisição HTTP
docker-compose run --rm k6 run --out influxdb=http://influxdb:8086/k6 /scripts/checkout.js

# Fluxo EVENT-DRIVEN — processa em background via fila
docker-compose run --rm k6 run --out influxdb=http://influxdb:8086/k6 -e MODE=event /scripts/checkout.js
```

### Visualizar os resultados

Acesse o Grafana em **http://localhost:3000** — o dashboard **k6 Load Testing Results** é carregado automaticamente.

---

## 🌐 Serviços e Portas

| Serviço | URL | Credenciais |
|---|---|---|
| **API Laravel** | http://localhost:8000 | — |
| **Grafana** | http://localhost:3000 | Acesso anônimo habilitado |
| **RabbitMQ Management** | http://localhost:15672 | guest / guest |
| **MailHog** | http://localhost:8025 | — |
| **InfluxDB** | http://localhost:8086 | — |
| **MySQL** | localhost:3306 | root / root |

---

## 📊 Cenário de Teste K6

O script simula até **100 usuários virtuais** ao longo de **55 segundos**:

| Stage | Duração | VUs |
|---|---|---|
| Warm-up | 5s | 0 → 10 |
| Ramp-up | 15s | 10 → 100 |
| Pico | 30s | 100 |
| Wind-down | 5s | 100 → 0 |

**Thresholds definidos:**
- `p(95) < 500ms` — 95% das requisições devem responder em menos de 500ms
- `rate < 1%` — menos de 1% de erros

---

## 📝 Endpoints da API

### `POST /api/checkout` — Síncrono

```bash
curl -X POST http://localhost:8000/api/checkout \
  -H "Content-Type: application/json" \
  -d '{"email":"cliente@example.com","items":[{"product_id":1,"quantity":2}]}'
```

Resposta: `201 Created`

### `POST /api/checkout-event` — Event-Driven

```bash
curl -X POST http://localhost:8000/api/checkout-event \
  -H "Content-Type: application/json" \
  -d '{"email":"cliente@example.com","items":[{"product_id":1,"quantity":2}]}'
```

Resposta: `202 Accepted`

---

## 🔑 Comandos Úteis

```bash
# Limpar cache de configuração (necessário após alterar .env)
docker-compose exec app php artisan config:clear

# Monitorar fila em tempo real
docker-compose exec app php artisan queue:monitor rabbitmq:default

# Ver logs da aplicação em tempo real
docker-compose exec app php artisan pail

# Verificar jobs pendentes no MySQL
docker-compose exec app php artisan tinker --execute="echo DB::table('jobs')->count() . ' jobs pendentes';"
```

---

## 💡 Conclusões

A abordagem event-driven demonstrou ganhos expressivos de throughput e latência de API sob alta concorrência. O pagamento simulado com 200ms de latência — o principal gargalo da versão síncrona — é completamente movido para fora do ciclo de vida da requisição HTTP.

Em produção, o **RabbitMQ** oferece vantagens adicionais além da performance: roteamento de mensagens (fanout, topic), Dead Letter Queues nativas, consumidores em múltiplas linguagens e melhor isolamento de responsabilidades entre banco de dados e message broker.
