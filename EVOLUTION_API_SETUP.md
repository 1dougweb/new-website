# Configuração da Evolution API

## Variáveis de Ambiente

Adicione as seguintes variáveis ao seu arquivo `.env`:

```env
EVOLUTION_API_BASE_URL=https://api.evolution-api.com
EVOLUTION_API_KEY=sua_api_key_aqui
EVOLUTION_API_INSTANCE_NAME=nome_da_sua_instancia
EVOLUTION_API_DESTINATION_PHONE=5511999999999
```

## Configuração

1. **EVOLUTION_API_BASE_URL**: URL base da API da Evolution API
2. **EVOLUTION_API_KEY**: Sua chave de API da Evolution API
3. **EVOLUTION_API_INSTANCE_NAME**: Nome da instância configurada na Evolution API
4. **EVOLUTION_API_DESTINATION_PHONE**: Número de telefone que receberá as notificações (formato: 5511999999999)

## Webhook

O webhook está configurado na rota: `/webhook/evolution-api`

Configure este endpoint na Evolution API para receber notificações de eventos.

## Migração do Banco de Dados

Execute a migração para criar a tabela de leads:

```bash
php artisan migrate
```

## Teste

Para testar a integração:

1. Preencha o chatbot no site
2. Verifique se o lead foi salvo no banco de dados
3. Verifique se a notificação foi enviada via WhatsApp

