---
title: Files
description: A client's uploads.
---

They're on the client's [Files](/documentation/files-and-documents) page in ITFlow, kept in [folders](/api/folders).

## GET read.php - List files

Needs: Read on Support

Lists files, newest first, archived ones too. Each has its `file_name`, `file_ext`, `file_size` in bytes, `file_mime_type`, and the folder it's in - `file_folder_id`, `0` for the top level.

| Parameter | Type | Notes |
|---|---|---|
| `file_id` | id | Just this file |
| `client_id` | id | Just this client's files |
| `folder_id` | id | Just those in this folder |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A client's

```request
{
  "client_id": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "total": 1,
  "data": [
    {
      "file_id": "1",
      "file_name": "rdg-fw-01-backup.cfg",
      "file_description": "",
      "file_ext": "cfg",
      "file_size": "30",
      "file_mime_type": "text/plain",
      "file_favorite": "0",
      "file_created_at": "2026-12-23 12:38:08",
      "file_updated_at": null,
      "file_archived_at": null,
      "file_accessed_at": null,
      "file_created_by": "1",
      "file_folder_id": "1",
      "folder_name": "Firewall backups",
      "file_client_id": "1"
    }
  ]
}
```

## GET download.php - Download a file

Needs: Read on Support

Answers with the file itself, to save - not JSON.

| Parameter | Type | Notes |
|---|---|---|
| `file_id` | id, required | The file |

### Example: Example

```request
{
  "file_id": 1
}
```

```response 200
The file itself
```

## POST create.php - Upload a file

Needs: Modify on Support

Puts a file in a client's Files.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `file_name` | text, required | Its name with its extension, such as `rdg-fw-01-backup.cfg`. It has to be a kind Files takes - documents, images, archives, configs and the like. |
| `file_data` | long text, required | The file, base64 |
| `file_description` | text | What it is |
| `folder_id` | id | One of the client's folders. The top level if you leave it out. |
| `contact_id` | id | One of the client's contacts, to link it to |
| `asset_id` | id | One of the client's assets, to link it to |
| `software_id` | id | One of the client's licenses, to link it to |
| `location_id` | id | One of the client's locations, to link it to |
| `vendor_id` | id | One of the client's vendors, to link it to |

The file comes in the JSON body, so how big it can be is up to your server's upload limit (`post_max_size` in PHP), and a base64 file is a third bigger than the file. Up to 500 MB.

### Example: Example

```request
{
  "client_id": 1,
  "file_name": "rdg-fw-01-backup.cfg",
  "file_data": "c2V0IHN5c3RlbSBob3N0LW5hbWUgcmRnLWZ3LTAx",
  "asset_id": 1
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

## POST update.php - Rename or move a file

Needs: Modify on Support

Changes a file. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `file_id` | id, required | The file |
| `client_id` | id | The file's client. Needed when the key's agent can see only some clients. |
| `file_name` | text | Its name |
| `file_description` | text | What it is |
| `folder_id` | id | The folder to move it to, or `0` for the top level |

### Example: Example

```request
{
  "file_id": 1,
  "client_id": 1,
  "file_description": "Config backup before the upgrade"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a file

Needs: Modify on Support

Archives a file.

| Field | Type | Notes |
|---|---|---|
| `file_id` | id, required | The file |
| `client_id` | id | The file's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "file_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a file

Needs: Modify on Support

Brings an archived file back.

| Field | Type | Notes |
|---|---|---|
| `file_id` | id, required | The file |
| `client_id` | id | The file's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "file_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a file

Needs: Full on Support

Deletes an archived file for good. It goes from the server too. It has to be [archived](/api/files/archive) first.

| Field | Type | Notes |
|---|---|---|
| `file_id` | id, required | The file |
| `client_id` | id | The file's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "file_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
