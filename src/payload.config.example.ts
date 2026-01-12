/**
 * Exemplo de Configuração do Payload CMS com o Módulo de Eventos
 *
 * Este arquivo demonstra como integrar o módulo de eventos à configuração
 * do Payload CMS.
 *
 * Copie este arquivo para payload.config.ts e ajuste conforme necessário.
 */

import { buildConfig } from 'payload'
import { mongooseAdapter } from '@payloadcms/db-mongodb'
import { slateEditor } from '@payloadcms/richtext-slate'
import path from 'path'
import { fileURLToPath } from 'url'

// Importa o módulo de eventos
import { eventsModule } from './collections/events/module'

// Outras collections do seu projeto (exemplo)
// import { Users } from './collections/Users'
// import { Files } from './collections/Files'
// import { Commissions } from './collections/Commissions'
// import { Subsections } from './collections/Subsections'

const filename = fileURLToPath(import.meta.url)
const dirname = path.dirname(filename)

export default buildConfig({
  // Configuração do admin
  admin: {
    user: 'users',
    meta: {
      titleSuffix: '- Sistema de Eventos',
    },
  },

  // Editor de rich text
  editor: slateEditor({}),

  // Collections
  collections: [
    // Collections do módulo de eventos
    ...eventsModule.collections,

    // Suas outras collections
    // Users,
    // Files,
    // Commissions,
    // Subsections,
  ],

  // Endpoints customizados
  endpoints: [
    // Endpoints do módulo de eventos (com prefixo /api/events)
    ...eventsModule.endpoints.map((endpoint) => ({
      ...endpoint,
      path: `/events${endpoint.path}`,
    })),

    // Seus outros endpoints
  ],

  // Configuração do banco de dados
  db: mongooseAdapter({
    url: process.env.DATABASE_URI || 'mongodb://localhost:27017/events-module',
  }),

  // Configuração de uploads
  upload: {
    limits: {
      fileSize: 10000000, // 10MB
    },
  },

  // Configuração de TypeScript
  typescript: {
    outputFile: path.resolve(dirname, 'payload-types.ts'),
  },

  // Configuração de segredo para autenticação
  secret: process.env.PAYLOAD_SECRET || 'your-secret-key-here',

  // Configuração de plugins (opcional)
  plugins: [
    // Adicione seus plugins aqui
  ],

  // Hooks globais (opcional)
  hooks: {
    // afterError: async (args) => {
    //   console.error('Payload Error:', args.error)
    // },
  },

  // Configuração de CORS
  cors: [
    'http://localhost:3000',
    process.env.FRONTEND_URL || '',
  ].filter(Boolean),

  // Configuração de rate limiting
  rateLimit: {
    window: 15 * 60 * 1000, // 15 minutos
    max: 500, // 500 requests por janela
  },

  // Configuração de internacionalização
  i18n: {
    fallbackLanguage: 'pt',
  },

  // Configuração de debug (apenas desenvolvimento)
  debug: process.env.NODE_ENV === 'development',
})
