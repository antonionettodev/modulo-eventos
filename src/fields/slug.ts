import type { TextField } from 'payload'

const formatSlug = (value: string): string => {
  return value
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '')
}

type SlugFieldOptions = {
  sourceField?: string
  overwriteOnChange?: boolean
}

export const slugField = (options: SlugFieldOptions = {}): TextField => {
  const { sourceField = 'title', overwriteOnChange = false } = options

  return {
    name: 'slug',
    type: 'text',
    label: 'Slug',
    unique: true,
    index: true,
    admin: {
      readOnly: true,
      position: 'sidebar',
    },
    hooks: {
      beforeValidate: [
        ({ data, operation, value }) => {
          if (operation === 'create' || overwriteOnChange) {
            const source = data?.[sourceField]
            if (typeof source === 'string' && source.length > 0) {
              return formatSlug(source)
            }
          }
          return value
        },
      ],
    },
  }
}
