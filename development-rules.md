# Guia de Arquitetura e Padrões de Projeto (Clean Architecture & DDD)

Este documento descreve os padrões de design, camadas e regras arquiteturais extraídas do sistema base. Ele serve como um guia definitivo para desenvolvedores e **Agentes de IA**, garantindo que novos projetos e funcionalidades sigam estritamente o mesmo padrão de qualidade.

## 1. Visão Geral da Arquitetura
O sistema utiliza uma abordagem rigorosa baseada em **Clean Architecture**, **Domain-Driven Design (DDD)** e uma separação de responsabilidades inspirada em **CQRS** (separação entre escrita e leitura de dados). 

O código fonte está dividido em 4 camadas principais dentro da pasta `app/`:
1. **Domain (Domínio)**: `app/Domain/`
2. **Application (Aplicação)**: `app/Application/`
3. **Infrastructure (Infraestrutura)**: `app/Infrastructure/`
4. **Http (Apresentação / Entrega)**: `app/Http/`

A regra de ouro (Regra de Dependência) é: **Camadas externas dependem de camadas internas**. O `Domain` não conhece nada do mundo externo (banco de dados, frameworks, requisições web).

---

## 2. Descrição das Camadas e Padrões

### 2.1. Domain (`app/Domain/`)
É o coração do software. Não possui conhecimento sobre o Laravel (como `Illuminate\...`), banco de dados ou requests HTTP. Usa apenas PHP puro.

- **Entities**: Objetos com identidade única e ciclo de vida. Devem ser classes ricas (não apenas getters e setters anêmicos). O estado interno é protegido (`private/protected`) e modificado via métodos com significado de negócio (ex: `canBeCommentedBy()`). **Importante:** Entidades NÃO herdam de `Model` do Eloquent.
- **Enums**: Enumerações puras do PHP.
- **Exceptions**: Exceções exclusivas do domínio de negócio (ex: `NotFoundException`).
- **Repositories (Interfaces)**: Declaram os contratos de salvamento e recuperação de Entidades (foco em *escrita* e resgate de domínio). Nunca devem retornar arrays puros, sempre retornam **Entities**.
- **ValueObjects** e **Events**: Padrões auxiliares do domínio para objetos sem identidade e propagação de eventos.

### 2.2. Application (`app/Application/`)
Orquestra as regras de negócio e define os fluxos (Use Cases). Conhece o `Domain`, mas ainda não sabe sobre HTTP ou Banco de Dados (Laravel).

- **UseCases**: Classes que representam uma única ação do sistema (ex: `CreateTicket`, `LoginUser`). Possuem apenas um método principal (geralmente `execute()`). Recebem DTOs de Input e retornam DTOs de Output.
- **DTOs (Data Transfer Objects)**: Divididos em `Input/` e `Output/`. São classes focadas na estrutura de dados (propriedades `public readonly`). Não têm comportamento lógico.
- **Ports & DAOs (Interfaces)**: Contratos que a infraestrutura deverá implementar. Os **DAOs (Data Access Objects)** são interfaces específicas para *leitura de dados* otimizada, retornando arrays ou DTOs simples, pulando a hidratação de Entidades complexas.

### 2.3. Infrastructure (`app/Infrastructure/`)
Aqui os detalhes técnicos e frameworks são permitidos. É a camada mais "suja" onde o código interage com o framework e banco de dados.

- **Persistence (Repositories)**: Implementam as interfaces do `Domain`. Aqui usamos os `Models` do Eloquent para persistir os dados no banco de dados, mapeando a `Entity` do Domain para o `Model` do banco e vice-versa.
- **DAOs**: Implementam as interfaces de DAOs da camada `Application`. Usam o `DB Facade` ou `Query Builder` para fazer consultas diretas, realizar `Joins` de forma eficiente e retornar dados prontos para a tela (arrays estruturados).
- **Adapters**: Implementações de bibliotecas externas e contratos de interface (ex: envio de e-mail, filas, event dispatchers).

### 2.4. Http (`app/Http/`)
Ponto de entrada (Delivery) da aplicação web.

- **Controllers**: Devem ser extremamente enxutos.
  - O Controller apenas: (1) Recebe a `Request`, (2) Valida regras básicas (campos obrigatórios, tipos via FormRequest/validate), (3) Monta o **Input DTO**, (4) Chama o **UseCase**, (5) Recebe o **Output** e (6) Retorna um JSON (`response()->json()`).
  - **Zero regras de negócio ou de persistência nos Controllers.**

---

## 3. Diretrizes para Agentes de IA (System Prompt / .cursorrules)

Copie o bloco abaixo e insira no arquivo `.cursorrules` (se estiver usando Cursor) ou nas regras de instrução do seu agente de IA no novo projeto.

```text
Você é um Engenheiro de Software Sênior especialista em Arquitetura de Software utilizando PHP, Laravel, Clean Architecture e Domain-Driven Design (DDD).
Aja SEMPRE seguindo as diretrizes arquiteturais abaixo ao criar, modificar ou refatorar qualquer código neste projeto:

1. REGRA DE DEPENDÊNCIA:
- `Domain` não importa nada de `Application`, `Infrastructure` ou pacotes externos como Laravel (`Illuminate\`). É PHP puro.
- `Application` pode importar `Domain`, mas não de `Infrastructure` ou pacotes web.
- `Controllers` comunicam-se com a aplicação exclusivamente instanciando `UseCases` (via injeção de dependência) e passando `DTOs`.

2. CONTROLLERS (`app/Http/Controllers/`):
- NUNCA injete ou chame um `Repository`, `Model` ou `DAO` diretamente em um Controller.
- Controllers servem apenas para: Receber a Request -> Validar dados simples -> Criar um `InputDTO` -> Chamar um `UseCase` -> Retornar Resposta JSON. Não inclua regras de negócio.

3. USE CASES (`app/Application/UseCases/`):
- Crie uma classe por fluxo de ação do usuário ou sistema (ex: `CreateTicket`, `ListTickets`).
- O UseCase deve ter uma única responsabilidade pública através do método `execute()`.
- Utilize injeção de dependência via construtor para receber interfaces (Repositories, DAOs, Ports).
- O fluxo comum é: Instanciar Entidade (ou buscar via Repository) -> Executar regra de negócio na Entidade -> Persistir via Repository -> Retornar Output DTO.

4. MODELS VS ENTITIES:
- Os Models do framework (ex: Eloquent do Laravel na pasta `app/Models/`) são detalhes da camada de infraestrutura.
- NUNCA utilize Models Eloquent em `Controllers`, `UseCases` ou no `Domain`.
- Entidades de Domínio (`app/Domain/Entities/`) são classes PHP puras com propriedades privadas e getters/setters lógicos. Não herdam de base models.
- O mapeamento (Entity -> Model Eloquent e vice-versa) é responsabilidade EXCLUSIVA das implementações de `Infrastructure/Persistence/`.

5. SEPARAÇÃO DE LEITURA E ESCRITA (Abordagem CQRS):
- Para comandos de ESCRITA (Insert, Update, Delete) ou recuperação de dados que sofrerão mutação e validação: Utilize as interfaces de `Domain/Repositories` que manipulam `Entities` hidratadas.
- Para consultas de LEITURA puras (Listagens da tela, Consultas de dados detalhados para exibição): Utilize interfaces `Application/DAOs` e implementações `Infrastructure/DAOs`. Os DAOs NÃO retornam Entidades; eles fazem consultas SQL diretas otimizadas (joins) e retornam arrays raw ou DTOs prontos para o Frontend. O UseCase deve repassar esses dados para a saída.

6. DTOs (Data Transfer Objects):
- Organize-os estritamente em `app/Application/DTOs/Input` e `app/Application/DTOs/Output`.
- Crie propriedades utilizando `public readonly` (imutabilidade). DTOs não devem conter métodos de negócio, apenas dados.
```
