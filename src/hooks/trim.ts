import type { FieldHook } from 'payload'

export const trimHook: FieldHook = ({ value }) => {
  if (typeof value === 'string') {
    return value.trim()
  }
  return value
}
