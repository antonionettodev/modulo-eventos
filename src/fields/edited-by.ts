import type { RelationshipField } from 'payload'

export const editedByField: RelationshipField = {
  name: 'editedBy',
  type: 'relationship',
  relationTo: 'users',
  label: 'Editado por',
  admin: {
    readOnly: true,
    position: 'sidebar',
    condition: (data) => Boolean(data?.editedBy),
  },
  hooks: {
    beforeChange: [
      ({ req, value }) => {
        if (req.user) {
          return req.user.id
        }
        return value
      },
    ],
  },
}
