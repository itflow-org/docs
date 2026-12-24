---
title: Contact notes
description: The notes on a contact's page - a call, an email, a meeting.
---

## GET read.php - List notes

Needs: Read on Clients

Lists a contact's notes, newest first, or gets one. Archived notes are listed too. Each has `contact_note_created_by_name`, the agent who wrote it.

| Parameter | Type | Notes |
|---|---|---|
| `contact_id` | id | Just this contact's notes |
| `contact_note_id` | id | Just this note |
| `client_id` | id | Just notes on this client's contacts |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A contact's notes

```request
{
  "contact_id": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "contact_note_id": "22",
      "contact_note_type": "Email",
      "contact_note": "Sent the onboarding form.",
      "contact_note_created_by": "1",
      "contact_note_created_at": "2026-12-23 12:38:07",
      "contact_note_updated_at": null,
      "contact_note_archived_at": null,
      "contact_note_contact_id": "2",
      "contact_note_created_by_name": "Jordan Lee",
      "contact_client_id": "1"
    },
    {
      "contact_note_id": "21",
      "contact_note_type": "Call",
      "contact_note": "Asked for a quote on two more workstations.",
      "contact_note_created_by": "1",
      "contact_note_created_at": "2026-12-23 12:38:07",
      "contact_note_updated_at": null,
      "contact_note_archived_at": null,
      "contact_note_contact_id": "2",
      "contact_note_created_by_name": "Jordan Lee",
      "contact_client_id": "1"
    }
  ]
}
```

## POST create.php - Add a note

Needs: Modify on Clients

Adds a note to a contact, written by the key's agent.

| Field | Type | Notes |
|---|---|---|
| `contact_id` | id, required | The contact |
| `client_id` | id | The contact's client. Needed when the key's agent can see only some clients. |
| `contact_note_type` | text, required | One of your [contact note types](/admin/categories-and-tags), such as `Call` |
| `contact_note` | long text, required | What it says |

### Example: Example

```request
{
  "contact_id": 2,
  "client_id": 1,
  "contact_note_type": "Call",
  "contact_note": "Asked for a quote on two more workstations."
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 23
    }
  ]
}
```

## POST archive.php - Archive a note

Needs: Modify on Clients

Archives a note.

| Field | Type | Notes |
|---|---|---|
| `contact_note_id` | id, required | The note |
| `client_id` | id | The contact's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contact_note_id": 21,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a note

Needs: Modify on Clients

Brings an archived note back.

| Field | Type | Notes |
|---|---|---|
| `contact_note_id` | id, required | The note |
| `client_id` | id | The contact's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contact_note_id": 21,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a note

Needs: Full on Clients

Deletes an archived note for good. It has to be [archived](/api/contact_notes/archive) first.

| Field | Type | Notes |
|---|---|---|
| `contact_note_id` | id, required | The note |
| `client_id` | id | The contact's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contact_note_id": 21,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
