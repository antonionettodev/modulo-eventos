/**
 * Tipos TypeScript do Módulo de Eventos
 *
 * Define interfaces e tipos para todas as entidades do módulo.
 */

// =====================================================
// ENUMS E CONSTANTES
// =====================================================

export const EventType = {
  EVENT: 'event',
  COURSE: 'course',
  CONFERENCE: 'conference',
  WORKSHOP: 'workshop',
  SEMINAR: 'seminar',
  LECTURE: 'lecture',
} as const

export type EventTypeValue = (typeof EventType)[keyof typeof EventType]

export const EventFormat = {
  INTERNAL: 'internal',
  EXTERNAL: 'external',
} as const

export type EventFormatValue = (typeof EventFormat)[keyof typeof EventFormat]

export const EventModality = {
  IN_PERSON: 'in-person',
  HYBRID: 'hybrid',
  VIRTUAL: 'virtual',
} as const

export type EventModalityValue = (typeof EventModality)[keyof typeof EventModality]

export const EventStatus = {
  DRAFT: 'draft',
  PUBLISHED: 'published',
  REGISTRATION_OPEN: 'registration-open',
  REGISTRATION_CLOSED: 'registration-closed',
  ONGOING: 'ongoing',
  CLOSED: 'closed',
  CANCELLED: 'cancelled',
} as const

export type EventStatusValue = (typeof EventStatus)[keyof typeof EventStatus]

export const RegistrationStatus = {
  PENDING: 'pending',
  CONFIRMED: 'confirmed',
  PARTIAL_CHECKIN: 'partial-checkin',
  CHECKED_IN: 'checked-in',
  ATTENDED: 'attended',
  ABSENT: 'absent',
  CANCELLED: 'cancelled',
} as const

export type RegistrationStatusValue =
  (typeof RegistrationStatus)[keyof typeof RegistrationStatus]

export const PaymentStatus = {
  PENDING: 'pending',
  PROCESSING: 'processing',
  PAID: 'paid',
  FAILED: 'failed',
  REFUNDED: 'refunded',
  CANCELLED: 'cancelled',
  COMPLIMENTARY: 'complimentary',
} as const

export type PaymentStatusValue = (typeof PaymentStatus)[keyof typeof PaymentStatus]

export const PaymentMethod = {
  BOLETO: 'boleto',
  CREDIT_CARD: 'credit-card',
  DEBIT_CARD: 'debit-card',
  PIX: 'pix',
  TRANSFER: 'transfer',
  COMPLIMENTARY: 'complimentary',
} as const

export type PaymentMethodValue = (typeof PaymentMethod)[keyof typeof PaymentMethod]

export const TicketStatus = {
  ACTIVE: 'active',
  CHECKED_IN: 'checked-in',
  ATTENDED: 'attended',
  ABSENT: 'absent',
  TRANSFERRED: 'transferred',
  CANCELLED: 'cancelled',
} as const

export type TicketStatusValue = (typeof TicketStatus)[keyof typeof TicketStatus]

export const CheckinType = {
  MANUAL: 'manual',
  AUTOMATIC: 'automatic',
  QR_INDIVIDUAL: 'qr-individual',
} as const

export type CheckinTypeValue = (typeof CheckinType)[keyof typeof CheckinType]

export const CertificateStatus = {
  PENDING: 'pending',
  GENERATED: 'generated',
  SENT: 'sent',
  ERROR: 'error',
  REVOKED: 'revoked',
} as const

export type CertificateStatusValue =
  (typeof CertificateStatus)[keyof typeof CertificateStatus]

// =====================================================
// INTERFACES
// =====================================================

/**
 * Categoria de Participante
 */
export interface ParticipantCategory {
  id: string
  name: string
  code: string
  description?: string
  requiresOAB: boolean
  requiresCPF: boolean
  sortOrder: number
  isActive: boolean
  color?: string
  createdAt: string
  updatedAt: string
}

/**
 * Palestrante
 */
export interface Speaker {
  id: string
  name: string
  professionalTitle: string
  email?: string
  phone?: string
  bio?: string
  shortBio?: string
  photo?: string | File
  linkedin?: string
  lattes?: string
  website?: string
  isActive: boolean
  createdAt: string
  updatedAt: string
}

/**
 * Tipo de Ingresso do Evento
 */
export interface EventTicketType {
  id?: string
  participantCategory: string | ParticipantCategory
  price: number
  maxQuantity?: number
  isActive: boolean
  description?: string
  earlyBirdPrice?: number
  earlyBirdDeadline?: string
}

/**
 * Faixa de Desconto em Grupo
 */
export interface GroupDiscountTier {
  minQuantity: number
  maxQuantity?: number
  discountPercent: number
}

/**
 * Programação de Sala
 */
export interface RoomSchedule {
  id?: string
  date: string
  startTime: string
  endTime: string
  title: string
  speaker?: string | Speaker
  sessionDescription?: string
}

/**
 * Sala do Evento
 */
export interface EventRoom {
  id?: string
  name: string
  capacity: number
  floor?: string
  description?: string
  roomSchedule?: RoomSchedule[]
}

/**
 * Item da Programação
 */
export interface ProgramItem {
  id?: string
  date: string
  time: string
  title: string
  briefDescription?: string
  speaker?: string | Speaker
}

/**
 * Evento
 */
export interface Event {
  id: string
  title: string
  slug: string
  type: EventTypeValue
  eventType: EventFormatValue
  modality: EventModalityValue
  status: EventStatusValue
  startDate: string
  endDate: string
  startTime: string
  endTime: string
  commission?: string
  subsection?: string
  venue?: string
  address?: string
  city?: string
  streamingUrl?: string
  streamingPlatform?: string
  description: string
  shortDescription?: string
  targetAudience?: string
  workload?: number
  included?: Array<{ item: string }>
  requirements?: Array<{ requirement: string }>
  speakers?: string[] | Speaker[]
  featuredImage: string | File
  gallery?: Array<{ image: string | File; caption?: string }>
  hasMultipleRooms: boolean
  rooms?: EventRoom[]
  program?: ProgramItem[]
  registrationType: 'internal' | 'external'
  externalRegistrationUrl?: string
  registrationLimit?: number
  allowMultipleTickets: boolean
  requireTicketHolderData: boolean
  registrationStartDate?: string
  registrationEndDate?: string
  refundDeadlineDays: number
  ticketTypes?: EventTicketType[]
  groupDiscountEnabled: boolean
  groupDiscountDescription?: string
  groupDiscountTiers?: GroupDiscountTier[]
  checkinPassword: string
  eventQRCode?: string
  checkinStartMinutes: number
  hasCertificate: boolean
  certificateTemplate?: string | File
  certificateTitle?: string
  certificateDescription?: string
  minimumAttendancePercent: number
  allowDuplicateCertificate: boolean
  isFeatured: boolean
  registrationCount: number
  createdBy?: string
  editedBy?: string
  createdAt: string
  updatedAt: string
}

/**
 * Ingresso/Participante
 */
export interface Ticket {
  id?: string
  participantName: string
  participantCPF: string
  participantOAB?: string
  participantEmail: string
  participantPhone?: string
  ticketType: string | ParticipantCategory
  unitPrice?: number
  ticketStatus: TicketStatusValue
  token?: string
  qrCode?: string
  checkinAt?: string
  checkinBy?: string
}

/**
 * Seleção de Sala
 */
export interface RoomSelection {
  roomId: string
  roomName: string
  date: string
  startTime: string
  endTime: string
  activityTitle?: string
}

/**
 * Inscrição
 */
export interface Registration {
  id: string
  registrationCode: string
  event: string | Event
  registrantName: string
  registrantCPF: string
  registrantOAB?: string
  registrantEmail: string
  registrantPhone: string
  user?: string
  tickets: Ticket[]
  roomSelections?: RoomSelection[]
  subtotal?: number
  discountPercent?: number
  discountAmount?: number
  totalPrice?: number
  groupDiscountApplied: boolean
  paymentStatus: PaymentStatusValue
  paymentMethod?: PaymentMethodValue
  paymentDate?: string
  paymentReference?: string
  notes?: string
  adminNotes?: string
  status: RegistrationStatusValue
  registrationDate: string
  createdBy?: string
  editedBy?: string
  createdAt: string
  updatedAt: string
}

/**
 * Check-in
 */
export interface Checkin {
  id: string
  registration: string | Registration
  event?: string | Event
  participantName?: string
  eventTitle?: string
  ticketIndex: number
  checkinType: CheckinTypeValue
  checkinMethod?: 'qr-code' | 'token' | 'manual-search' | 'list'
  checkinAt: string
  isValid: boolean
  voucherValidated: boolean
  paymentValidated: boolean
  presenceConfirmed: boolean
  qrCodeData?: string
  tokenValidated?: boolean
  ticketGenerated: boolean
  ticketQRCode?: string
  ticketPrintedAt?: string
  roomId?: string
  roomName?: string
  sessionTime?: string
  notes?: string
  latitude?: number
  longitude?: number
  deviceInfo?: string
  checkinBy?: string
  createdBy?: string
  createdAt: string
  updatedAt: string
}

/**
 * Certificado
 */
export interface Certificate {
  id: string
  certificateNumber: string
  validationHash: string
  registration: string | Registration
  event?: string | Event
  ticketIndex: number
  participantName?: string
  participantCPF?: string
  participantEmail?: string
  eventTitle?: string
  eventStartDate?: string
  eventEndDate?: string
  workload?: number
  issuedAt: string
  isDuplicate: boolean
  downloadCount: number
  originalCertificateId?: string | Certificate
  validationQRCode?: string
  certificateData?: string
  pdfFile?: string | File
  lastDownloadAt?: string
  status: CertificateStatusValue
  errorMessage?: string
  sentAt?: string
  revokedAt?: string
  revokedReason?: string
  createdBy?: string
  createdAt: string
  updatedAt: string
}

// =====================================================
// TIPOS DE RESPOSTA DE API
// =====================================================

export interface APIResponse<T = unknown> {
  success: boolean
  message?: string
  error?: string
  data?: T
}

export interface CheckinResponse {
  checkinId: string
  participantName: string
  eventTitle: string
  checkinAt: string
  ticketNumber?: string
}

export interface ValidateQRCodeResponse {
  valid: boolean
  type?: 'ticket' | 'event'
  data?: {
    registrationId?: string
    registrationCode?: string
    ticketIndex?: number
    participant?: {
      name: string
      cpf: string
      email: string
      oab?: string
    }
    event?: {
      id: string
      title: string
      date: string
    }
    status?: {
      registration: string
      payment: string
      ticket: string
      isPaid: boolean
      alreadyCheckedIn: boolean
      canCheckin: boolean
    }
  }
}

export interface CertificateResponse {
  certificateId: string
  certificateNumber: string
  validationHash?: string
  participantName?: string
  eventTitle?: string
  issuedAt: string
  pdfUrl?: string
}

export interface PaymentValidationResponse {
  registrationId: string
  registrationCode: string
  paymentStatus: PaymentStatusValue
  isPaid: boolean
  totalPrice: number
  paymentMethod?: PaymentMethodValue
  paymentDate?: string
  canCheckin: boolean
}

// =====================================================
// TIPOS AUXILIARES
// =====================================================

export interface File {
  id: string
  url: string
  filename: string
  mimeType: string
  filesize: number
}

export interface User {
  id: string
  email: string
  name?: string
  role?: string
}
