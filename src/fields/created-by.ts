import type { RelationshipField } from 'payload'

export const createdByField: RelationshipField = {
  name: 'createdBy',
  type: 'relationship',
  relationTo: 'users',
  label: 'Criado por',
  admin: {
    readOnly: true,
    position: 'sidebar',
    condition: (data) => Boolean(data?.createdBy),
  },
  hooks: {
    beforeChange: [
      ({ req, operation, value }) => {
        if (operation === 'create' && req.user) {
          return req.user.id
        }
        return value
      },
    ],
  },
}
