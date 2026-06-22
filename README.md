# Oasys Migrator

Sistema para migrar planilhas brutas para modelos pré-definidos (Produto, Saldo, Preços).

![System Image](system.png)

## Arquitetura

![Architecture Image](architecture.svg)

```
Planilha bruta → Upload → Seleção do modelo → Mapeamento de colunas → Exportação formatada
```

- **Frontend:** React + TypeScript + Vite
- **Backend:** PHP 8.3+ (compatível com 8.4)
- **Modelos:** definidos em `backend/config/models.php` (sem PostgreSQL)

Os modelos são estáticos em arquivo de configuração porque são pré-definidos e não exigem persistência. O upload fica temporariamente em `backend/storage/uploads/` apenas para a sessão de exportação.

## Modelos disponíveis

| Modelo   | Campos |
|----------|--------|
| Produto  | SKU, Descrição, Tipo Item, NCM, EAN, Unidade, CST Origem, Perfil Saída, Perfil Entrada, CEST, Altura, Largura, Comprimento, Peso Líquido, Peso Bruto |
| Saldo    | SKU, Depósito, Valor Unitário, Quantidade |
| Preços   | SKU, Tabela, Preço |

## Desenvolvimento local

### Backend

```bash
cd backend
composer install
php -S 127.0.0.1:8080 -t public
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

O Vite faz proxy de `/api` para `http://127.0.0.1:8080`.

## API

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/api/health` | Health check |
| GET | `/api/models` | Lista modelos e campos |
| GET | `/api/models/{id}` | Detalhe de um modelo |
| POST | `/api/upload` | Upload da planilha (`multipart/form-data`, campo `file`) |
| POST | `/api/export` | Exporta planilha mapeada (JSON: `sessionId`, `modelId`, `mapping`) |

## Fluxo de uso

1. Envie a planilha bruta (.xlsx, .xls ou .csv)
2. Escolha o modelo (Produto, Saldo ou Preços)
3. Mapeie cada campo do modelo para uma coluna da planilha (auto-match por nome quando possível)
4. Clique em **Exportar** para baixar a planilha no formato do modelo
