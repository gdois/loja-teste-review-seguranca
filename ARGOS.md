---
# Modelo do Claude: sonnet, opus, haiku ou um ID completo
modelo: "opus"
# Branch de comparação; vazio = detectar sozinho
base: ""
# Achados abaixo disto são descartados: critico, alto, medio, baixo
severidade_minima: baixo
# A partir de qual gravidade o comando falha: nunca, critico, alto, medio, baixo
bloquear_em: alto
# Gasto máximo por execução, em dólares
limite_usd: 2
ignorar:
    - '**/vendor/**'
    - '**/node_modules/**'
    - '**/dist/**'
    - '**/*.min.*'
    - '**/*.lock'
    - '**/package-lock.json'
    - '**/pnpm-lock.yaml'
    - '**/go.sum'
    - '**/composer.lock'
    - '**/public/build/**'
    - '**/storage/framework/**'
    - '**/bootstrap/cache/**'
---

# Regras de revisão: Loja

## Contexto

Loja virtual em Laravel 12 e PHP 8.3 (`composer.json`). O cliente autenticado consulta seus pedidos, e um job de fechamento mensal soma as taxas dos pedidos pagos e grava uma fatura.

- `routes/web.php`: rotas web, agrupadas sob o middleware `auth`.
- `app/Http/Controllers`: validam a entrada e delegam.
- `app/Services`: regra de negócio, como o cálculo de taxa em `TaxaService`.
- `app/Jobs`: processamento em lote, como `FecharMes`.
- `app/Models`: models Eloquent `Pedido` e `Fatura`.

Três convenções vêm do `README.md`: dinheiro é sempre inteiro em centavos, regra de negócio fica em `app/Services` e todo acesso a dados de cliente verifica o dono do registro.

## Regras

### Segurança

1. **Toda consulta a dados de cliente em uma requisição filtra pelo dono.** O padrão é o de `PedidoController::index`: `where('cliente_id', $request->user()->id)`. Aponte `Pedido::find($id)`, `Pedido::all()` ou route model binding sem filtro por dono, policy ou verificação equivalente. O middleware `auth` sozinho não basta: ele identifica o usuário, mas não prova que o registro é dele.
2. **O dono vem da sessão, nunca da entrada.** Aponte `cliente_id` lido de query string, corpo ou parâmetro de rota para decidir a quem o dado pertence.
3. **Rota que expõe dados de cliente fica dentro do grupo `auth` de `routes/web.php`.** Rota fora do grupo só é aceitável se for pública por intenção clara no diff.
4. **Campos sensíveis não chegam ao model direto da requisição.** `cliente_id`, `valor_centavos` e `status` estão no `$fillable` de `Pedido`, portanto `create`, `update` ou `fill` com `$request->all()` permite ao cliente trocar dono, valor ou status. Exija dados validados e que esses três campos sejam definidos pelo servidor.

### Dados e dinheiro

5. **Dinheiro é `int` em centavos do começo ao fim.** Aponte `float`, `decimal`, cast para `float` ou divisão com `/` em valor monetário. A conversão para reais só ocorre na exibição.
6. **O nome mostra a unidade.** Colunas, atributos e parâmetros monetários novos seguem o sufixo já usado: `valor_centavos`, `total_taxas_centavos`, `$valorCentavos`.
7. **Mudança de arredondamento é explícita.** `TaxaService::calcular` multiplica antes de dividir e trunca com `intdiv`, por pedido. Diff que inverta a ordem, troque o arredondamento ou passe a calcular sobre o total muda o valor cobrado e precisa de justificativa e teste.
8. **Atributo novo gravado em massa entra no `$fillable`.** Em `create([...])`, confira se cada chave está no `$fillable` do model; por padrão, o Eloquent descarta as demais sem erro.
9. **Status novo ou renomeado é conferido em todos os usos.** `FecharMes` seleciona pedidos pela string `'pago'`; alterar os valores de `status` sem ajustar os filtros tira pedidos do fechamento sem gerar erro.

### Erros e processamento em lote

10. **Job que grava valor financeiro tolera reexecução.** Mudanças em `app/Jobs` que criem ou alterem faturas devem deixar claro o que impede duplicidade em nova tentativa ou execução concorrente, por exemplo chave única por período ou registro do que já foi processado.
11. **Fechamento tem período explícito.** Consultas de fechamento delimitam o intervalo de datas, e o período não deve depender só do momento em que o job roda, para que atraso ou reprocessamento não mude o resultado.
12. **Gravações que dependem umas das outras ficam em transação.** Se o diff gravar a fatura e também atualizar pedidos, exija `DB::transaction`.
13. **Falha em cálculo ou gravação financeira não é engolida.** Aponte `catch` que só registra log e segue o laço, deixando o total parcial parecer completo.

### Arquitetura e desempenho

14. **Regra de negócio fica em `app/Services`.** Aponte cálculo de taxa, desconto ou total, ou decisão de status, dentro de controller, model, view ou rota. Jobs orquestram e recebem o serviço por injeção, como `FecharMes::handle(TaxaService $taxas)`.
15. **O percentual da taxa tem uma única origem.** Aponte a taxa repetida fora de `TaxaService`.
16. **Listagens são paginadas e lotes não carregam tudo em memória.** Mantenha `paginate`, como em `PedidoController::index`, e `cursor` ou leitura em blocos, como em `FecharMes`. Aponte `get()` ou `all()` sem limite nesses fluxos.
17. **Relacionamento acessado em laço ou view não gera N+1.** Exija `with` nas listagens; em lotes, prefira `lazy` ou `chunkById` com `with`, pois `cursor` não faz eager loading.

### Testes

18. **Mudança em cálculo monetário vem com teste de valores exatos em centavos**, incluindo zero e um valor cujo resultado não seja inteiro.
19. **Endpoint novo com dados de cliente vem com teste de isolamento**: um cliente autenticado não vê nem altera registro de outro.

## Pontos sensíveis

- **`app/Services/TaxaService.php`**: define quanto é cobrado. Confira tipos inteiros, ordem das operações, arredondamento e o efeito sobre quem chama `calcular`.
- **`app/Jobs/FecharMes.php`**: gera registro financeiro. Confira período, filtro de status, proteção contra duplicidade, transação e uso de memória.
- **`app/Http/Controllers/PedidoController.php`**: expõe dados de cliente. Confira o filtro por dono em cada ação, a paginação e a ausência de regra de negócio.
- **`app/Models/Pedido.php`**: guarda dono, valor e status. Confira o que entra no `$fillable` e de onde vêm os dados gravados.
- **`app/Models/Fatura.php`**: guarda o resultado do fechamento. Confira a coerência entre o `$fillable` e o que `FecharMes` grava, e a unidade em centavos.
- **`routes/web.php`**: define o que exige login. Confira se rotas novas ou movidas continuam no grupo `auth`.

## Não apontar

- **Nomes de domínio em português** (`Pedido`, `Fatura`, `FecharMes`, `valor_centavos`): são o padrão do projeto.
- **Uso de inteiros em centavos** em vez de decimal ou biblioteca de dinheiro: escolha registrada no `README.md`.
- **Eloquent direto no controller para leitura simples**, já filtrada por dono e paginada: não exija repository nem serviço só para repassar a consulta.
- **`$fillable` em vez de `$guarded`**: é o padrão dos models.
- **Formatação e estilo pessoal**: não há configuração de lint versionada; comente só quando prejudicar a leitura ou fugir claramente do código vizinho.
- **Falta de testes em código que o diff não toca**: cobre testes apenas do comportamento alterado.
