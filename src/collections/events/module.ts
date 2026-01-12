/**
 * Módulo de Eventos - Payload CMS
 *
 * Este arquivo exporta a configuração completa do módulo de eventos,
 * incluindo todas as collections, hooks e endpoints.
 *
 * Para usar este módulo, importe e adicione as collections e endpoints
 * à configuração do Payload CMS.
 *
 * @example
 * ```ts
 * import { eventsModule } from '@/collections/events/module'
 *
 * export default buildConfig({
 *   collections: [
 *     ...eventsModule.collections,
 *     // outras collections
 *   ],
 *   endpoints: [
 *     ...eventsModule.endpoints,
 *     // outros endpoints
 *   ],
 * })
 * ```
 */

import type { CollectionConfig, Endpoint } from 'payload'

// Collections
import { Events } from './index'
import { Registrations } from './registrations'
import { Checkins } from './checkins'
import { Certificates } from './certificates'
import { Speakers } from './speakers'
import { ParticipantCategories } from './participant-categories'

// Endpoints
import {
  checkinEndpoint,
  selfCheckinEndpoint,
  validateQRCodeEndpoint,
  searchRegistrationEndpoint,
  issueCertificateEndpoint,
  validateCertificateEndpoint,
  downloadCertificateEndpoint,
  validatePaymentEndpoint,
  updatePaymentEndpoint,
  requestRefundEndpoint,
} from './endpoints'

/**
 * Collections do módulo de eventos
 */
export const eventsCollections: CollectionConfig[] = [
  Events,
  Registrations,
  Checkins,
  Certificates,
  Speakers,
  ParticipantCategories,
]

/**
 * Endpoints customizados do módulo de eventos
 *
 * Estes endpoints devem ser registrados com o prefixo /api/events
 */
export const eventsEndpoints: Endpoint[] = [
  // Check-in
  checkinEndpoint,
  selfCheckinEndpoint,

  // Validação de QR Code
  validateQRCodeEndpoint,
  searchRegistrationEndpoint,

  // Certificados
  issueCertificateEndpoint,
  validateCertificateEndpoint,
  downloadCertificateEndpoint,

  // Pagamento
  validatePaymentEndpoint,
  updatePaymentEndpoint,
  requestRefundEndpoint,
]

/**
 * Módulo completo de eventos
 */
export const eventsModule = {
  collections: eventsCollections,
  endpoints: eventsEndpoints,
}

// Re-exporta componentes individuais para uso granular
export {
  Events,
  Registrations,
  Checkins,
  Certificates,
  Speakers,
  ParticipantCategories,
}

export * from './types'
