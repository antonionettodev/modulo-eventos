import type { TextField } from 'payload'
import { trimHook } from '@/hooks/trim'

type NameFieldOptions = {
  label?: string
  placeholder?: string
  width?: string
  required?: boolean
  maxLength?: number
}

export const nameField = (options: NameFieldOptions = {}): TextField => {
  const {
    label = 'Nome',
    placeholder = 'Digite o nome',
    width = '100%',
    required = true,
    maxLength = 150,
  } = options

  return {
    name: 'name',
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
