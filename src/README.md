# Módulo de Eventos - Payload CMS

Sistema completo de gerenciamento de eventos desenvolvido para Payload CMS com TypeScript.

## Funcionalidades

### Eventos
- Tipos: Evento, Curso, Conferência, Workshop, Seminário, Palestra
- Formatos: Interno (auto check-in) e Externo (check-in por funcionário)
- Modalidades: Presencial, Híbrido, Virtual
- Suporte a múltiplas salas com programações paralelas
- Geração automática de QR Code do evento

### Inscrições
- Múltiplos ingressos por inscrição
- Dados obrigatórios por participante
- Categorias de participante configuráveis (Advogado, Estagiário, etc.)
- Desconto progressivo em grupo
- QR Code individual por ingresso (eventos externos)
- Seleção obrigatória de salas por horário (conferências)

### Check-in
- Check-in manual por funcionário (eventos externos)
- Auto check-in via QR Code fixo (eventos internos)
- Validação de pagamento obrigatória
- Geração de ticket/etiqueta para impressão

### Certificados
- Emissão automática após presença confirmada
- Validação de pagamento e presença obrigatória
- Número único com hash de validação
- QR Code para verificação de autenticidade
- Suporte a segunda via (configurável)

## Estrutura do Módulo

```
src/
├── collections/
│   └── events/
│       ├── index.ts              # Collection de Eventos
│       ├── module.ts             # Exportação do módulo completo
│       ├── types.ts              # Tipos TypeScript
│       ├── registrations/        # Collection de Inscrições
│       ├── checkins/             # Collection de Check-ins
│       ├── certificates/         # Collection de Certificados
│       ├── speakers/             # Collection de Palestrantes
│       ├── participant-categories/ # Categorias de Participante
│       ├── hooks/                # Hooks do módulo
│       └── endpoints/            # Endpoints customizados
├── fields/                       # Campos compartilhados
├── hooks/                        # Hooks compartilhados
├── access/                       # Access controls
└── utils/                        # Utilitários
```

## Collections

| Collection | Slug | Descrição |
|------------|------|-----------|
| Eventos | `events` | Eventos, cursos e conferências |
| Inscrições | `registrations` | Inscrições e ingressos |
| Check-ins | `checkins` | Registro de check-ins |
| Certificados | `certificates` | Certificados emitidos |
| Palestrantes | `speakers` | Palestrantes e apresentadores |
| Categorias | `participant-categories` | Categorias de participante |

## Endpoints

### Check-in
- `POST /api/events/checkin` - Check-in manual
- `POST /api/events/self-checkin` - Auto check-in

### Validação
- `POST /api/events/validate-qrcode` - Validar QR Code
- `GET /api/events/search-registration` - Buscar inscrição

### Certificados
- `POST /api/events/issue-certificate` - Emitir certificado
- `GET /api/events/validate-certificate` - Validar certificado
- `GET /api/events/download-certificate/:id` - Download do certificado

### Pagamento
- `GET /api/events/validate-payment/:id` - Validar pagamento
- `POST /api/events/update-payment` - Atualizar pagamento
- `POST /api/events/request-refund` - Solicitar reembolso

## Instalação

1. Copie a pasta `src/` para seu projeto Payload CMS

2. Instale as dependências necessárias:
```bash
npm install qrcode
npm install -D @types/qrcode
```

3. Configure o módulo no `payload.config.ts`:
```typescript
import { eventsModule } from './collections/events/module'

export default buildConfig({
  collections: [
    ...eventsModule.collections,
    // suas outras collections
  ],
  endpoints: [
    ...eventsModule.endpoints.map((endpoint) => ({
      ...endpoint,
      path: `/events${endpoint.path}`,
    })),
  ],
})
```

4. Configure os path aliases no `tsconfig.json`:
```json
{
  "compilerOptions": {
    "paths": {
      "@/*": ["./src/*"]
    }
  }
}
```

## Fluxos de Negócio

### Evento Externo (Grande Porte)

1. Participante se inscreve e paga
2. Sistema gera QR Code individual por ingresso
3. No dia do evento:
   - Funcionário escaneia QR Code ou busca inscrição
   - Sistema valida pagamento
   - Funcionário confirma check-in
   - Sistema gera ticket para impressão

### Evento Interno (Subseções)

1. Participante se inscreve e paga
2. Sistema gera QR Code fixo do evento
3. No dia do evento:
   - QR Code é exposto no local
   - Participante escaneia com seu celular
   - Sistema valida inscrição e pagamento
   - Check-in é confirmado automaticamente

### Emissão de Certificado

1. Participante tem presença confirmada
2. Pagamento está validado
3. Evento permite emissão de certificado
4. Sistema gera certificado com:
   - Número único
   - Hash de validação
   - QR Code para verificação

## Tipos de Participante

Configure as categorias de participante no admin:

- Advogado (requer OAB)
- Estagiário
- Jovem Advogado
- Público Externo
- Outras categorias personalizadas

## Desconto em Grupo

Configure faixas de desconto progressivo:

| Quantidade | Desconto |
|------------|----------|
| 3-5 ingressos | 10% |
| 6-10 ingressos | 15% |
| 11+ ingressos | 20% |

## Variáveis de Ambiente

```env
DATABASE_URI=mongodb://localhost:27017/events
PAYLOAD_SECRET=your-secret-key
FRONTEND_URL=http://localhost:3000
```

## Dependências

- Payload CMS 3.x
- MongoDB
- qrcode (para geração de QR Codes)

## Licença

MIT
