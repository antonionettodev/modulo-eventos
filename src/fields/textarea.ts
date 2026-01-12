import type { TextareaField } from 'payload'
import { trimHook } from '@/hooks/trim'

type TextareaFieldOptions = {
  name: string
  label?: string
  placeholder?: string
  description?: string
  maxLength?: number
  required?: boolean
  rows?: number
}

export const textareaField = (options: TextareaFieldOptions): TextareaField => {
  const {
    name,
    label,
    placeholder,
    description,
    maxLength = 1000,
    required = false,
    rows = 4,
  } = options

  return {
    name,
    type: 'textarea',
    label,
    required,
    maxLength,
    admin: {
      placeholder,
      description,
      rows,
    },
    hooks: {
      beforeChange: [trimHook],
    },
  }
}
