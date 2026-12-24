---
title: Asset notes
description: The notes on an asset's page - what was done, parts replaced, changes made.
---

## GET read.php - List notes

Needs: Read on Support

Lists an asset's notes, or gets one. Archived notes are listed too. Each has `asset_note_created_by_name`, the agent who wrote it.

| Parameter | Type | Notes |
|---|---|---|
| `asset_id` | id | Just this asset's notes |
| `asset_note_id` | id | Just this note |
| `client_id` | id | Just notes on this client's assets |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: An asset's

```request
{
  "asset_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "asset_note_id": "108",
      "asset_note_type": "Repair",
      "asset_note": "Replaced the failed fan.",
      "asset_note_created_by": "1",
      "asset_note_created_at": "2026-12-23 12:38:07",
      "asset_note_updated_at": null,
      "asset_note_archived_at": null,
      "asset_note_asset_id": "1",
      "asset_note_created_by_name": "Jordan Lee",
      "asset_client_id": "1"
    },
    {
      "asset_note_id": "1",
      "asset_note_type": "General",
      "asset_note": "Firmware reviewed at the last maintenance visit. Next review is due with the quarterly check.",
      "asset_note_created_by": "1",
      "asset_note_created_at": "2026-02-20 14:00:00",
      "asset_note_updated_at": null,
      "asset_note_archived_at": null,
      "asset_note_asset_id": "1",
      "asset_note_created_by_name": "Jordan Lee",
      "asset_client_id": "1"
    }
  ]
}
```

## POST create.php - Add a note

Needs: Modify on Support

Adds a note to an asset, written by the key's agent.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |
| `asset_note_type` | text, required | One of your [asset note types](/admin/categories-and-tags), such as `Repair` |
| `asset_note` | long text, required | What it says |

### Example: Example

```request
{
  "asset_id": 1,
  "client_id": 1,
  "asset_note_type": "Repair",
  "asset_note": "Replaced the failed fan."
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 109
    }
  ]
}
```

## POST archive.php - Archive a note

Needs: Modify on Support

Archives a note.

| Field | Type | Notes |
|---|---|---|
| `asset_note_id` | id, required | The note |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "asset_note_id": 108,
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

Needs: Modify on Support

Brings an archived note back.

| Field | Type | Notes |
|---|---|---|
| `asset_note_id` | id, required | The note |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "asset_note_id": 108,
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

Needs: Full on Support

Deletes an archived note for good. It has to be [archived](/api/asset_notes/archive) first.

| Field | Type | Notes |
|---|---|---|
| `asset_note_id` | id, required | The note |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "asset_note_id": 108,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
