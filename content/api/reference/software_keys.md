---
title: License keys
description: A license's keys, and who they're handed to.
---

## GET read.php - List keys

Needs: Read on Support

Lists a license's keys, or gets one. Each has the `assets` and `contacts` it's handed to.

| Parameter | Type | Notes |
|---|---|---|
| `software_id` | id | This license's keys. You need this or `software_key_id`. |
| `software_key_id` | id | Just this key |
| `client_id` | id | Only if the license is this client's |

### Example: A license's

```request
{
  "software_id": 99
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "software_key_id": 81,
      "software_key": "7KQ2M-9XTRB-4HWPN",
      "software_id": 99,
      "assets": [],
      "contacts": []
    }
  ]
}
```

## POST create.php - Add keys

Needs: Modify on Support

Adds keys to a license. Blank ones and keys it has already are skipped.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id | The license's client. Needed when the key's agent can see only some clients. |
| `keys` | list, required | The keys - a list, or one per line |

The answer has `added`.

### Example: Example

```request
{
  "software_id": 99,
  "client_id": 1,
  "keys": [
    "7KQ2M-9XTRB-4HWPN",
    "3LD8V-6CGYF-1ZSJE"
  ]
}
```

```response 200
{
  "added": 1,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 82
    }
  ]
}
```

## POST update.php - Update a key

Needs: Modify on Support

Changes a key, or who it's handed to. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `software_key_id` | id, required | The key |
| `client_id` | id | The license's client. Needed when the key's agent can see only some clients. |
| `software_key` | text | The key itself |
| `asset_ids` | ids | The [assets](/api/assets) it's handed to, in place of those it had |
| `contact_ids` | ids | The [contacts](/api/contacts) it's handed to, in place of those it had |

Each device or user it's handed to gets a seat if it had none. The answer has `warning` when the license is over its seats.

### Example: Example

```request
{
  "software_key_id": 81,
  "client_id": 1,
  "contact_ids": [
    2
  ]
}
```

```response 200
{
  "warning": "",
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a key

Needs: Full on Support

Deletes a key. The seats of those it was handed to stay.

| Field | Type | Notes |
|---|---|---|
| `software_key_id` | id, required | The key |
| `client_id` | id | The license's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "software_key_id": 81,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
