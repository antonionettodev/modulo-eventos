/**
 * Módulo de Eventos - Exportações Principais
 *
 * Este arquivo é o ponto de entrada principal do módulo de eventos.
 * Exporta todas as collections, hooks, endpoints e tipos necessários.
 */

// Módulo completo
export { eventsModule, eventsCollections, eventsEndpoints } from './collections/events/module'

// Collections individuais
export {
  Events,
  Registrations,
  Checkins,
  Certificates,
  Speakers,
  ParticipantCategories,
} from './collections/events/module'

// Tipos
export * from './collections/events/types'

// Utilitários
export * from './utils/qrcode'
export * from './utils/token'
export * from './utils/discount'
export * from './utils/validation'

// Campos compartilhados
export { titleField } from './fields/title'
export { nameField } from './fields/name'
export { textareaField } from './fields/textarea'
export { slugField } from './fields/slug'
export { createdByField } from './fields/created-by'
export { editedByField } from './fields/edited-by'

// Hooks compartilhados
export { trimHook } from './hooks/trim'

// Access controls
export { anyone } from './access/anyone'
export { isAdmin } from './access/is-admin'
export { isAdminOrSelf } from './access/is-admin-or-self'
export { isLoggedIn } from './access/is-logged-in'
