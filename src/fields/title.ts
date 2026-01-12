import type { TextField } from 'payload'
import { trimHook } from '@/hooks/trim'

type TitleFieldOptions = {
  label?: string
  placeholder?: string
  width?: string
  required?: boolean
  maxLength?: number
}

export const titleField = (options: TitleFieldOptions = {}): TextField => {
  const {
    label = 'Título',
    placeholder = 'Digite o título',
    width = '100%',
    required = true,
    maxLength = 200,
  } = options

  return {
    name: 'title',
    type: 'text',
    label,
    required,
    maxLength,
    admin: {
      placeholder,
      width,
    },
    hooks: {
      beforeChange: [trimHook],
    },
  }
}
