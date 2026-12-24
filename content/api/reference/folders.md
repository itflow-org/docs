---
title: Folders
description: The folders a client's files and documents are kept in.
---

## GET read.php - List folders

Needs: Read on Support

Lists folders, or gets one. Each has its `parent_folder`, `0` at the top level.

| Parameter | Type | Notes |
|---|---|---|
| `folder_id` | id | Just this folder |
| `client_id` | id | Just this client's folders |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A client's

```request
{
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "folder_id": "1",
      "folder_name": "Firewall backups",
      "parent_folder": "0",
      "folder_client_id": "1"
    }
  ]
}
```

## POST create.php - Create a folder

Needs: Modify on Support

Makes a folder.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `folder_name` | text, required | Its name |
| `parent_folder` | id | The client's folder to put it in. The top level if you leave it out. |

### Example: Example

```request
{
  "client_id": 1,
  "folder_name": "Firewall backups"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 2
    }
  ]
}
```

## POST update.php - Rename or move a folder

Needs: Modify on Support

Changes a folder. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `folder_id` | id, required | The folder |
| `client_id` | id | The folder's client. Needed when the key's agent can see only some clients. |
| `folder_name` | text | Its name |
| `parent_folder` | id | The folder to move it into - never itself, or one inside it |

### Example: Example

```request
{
  "folder_id": 1,
  "client_id": 1,
  "folder_name": "Config backups"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a folder

Needs: Full on Support

Deletes a folder. What's in it - files, documents and folders - moves up to the folder it was in.

| Field | Type | Notes |
|---|---|---|
| `folder_id` | id, required | The folder |
| `client_id` | id | The folder's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "folder_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
