---
title: Tags
description: The labels on your records.
---

Tags come in thirteen kinds, one for each kind of record that can be tagged: `client`, `location`, `contact`, `credential`, `asset`, `vendor`, `domain`, `license`, `service`, `network`, `document`, `ticket` and `kb_article`. A tag of one kind can't go on another kind of record.

Reading or using a tag needs the role area of its kind of record - Support for asset tags, Clients for contact tags, and so on. See [Keys and permissions](/api/permissions#modules).

Records that can be tagged also come with their tags when you read them, as a `tags` list.

## GET read.php - List tags

Needs: Read on the area its kind of record belongs to

Lists tags, a record's tags, or the records with a tag.

| Parameter | Type | Notes |
|---|---|---|
| `kind` | choice: client, location, contact, credential, asset, vendor, domain, license, service, network, document, ticket, kb_article | Just tags of this kind |
| `record_id` | id | With `kind`, that record's tags, such as `kind=asset&record_id=9` |
| `tag_id` | id | Just this tag, archived or not, with `tag_record_ids` - the records that have it, of those the key can see |
| `tag_name` | text | Tags with this name, in any case |
| `archived` | yes or no | `1` to include archived tags |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

With no `kind`, the list has every kind the key's agent can read.

`tag_icon` is a [Font Awesome](https://fontawesome.com/icons) icon's name, and `tag_type` is the kind's number, from 1 for `client` to 13 for `kb_article`.

### Example: One kind

```request
{
  "kind": "client"
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "tag_id": 3,
      "tag_name": "Healthcare",
      "tag_description": null,
      "tag_kind": "client",
      "tag_type": 1,
      "tag_color": "#0891b2",
      "tag_icon": "tag",
      "tag_archived_at": null
    },
    {
      "tag_id": 4,
      "tag_name": "Manufacturing",
      "tag_description": null,
      "tag_kind": "client",
      "tag_type": 1,
      "tag_color": "#b45309",
      "tag_icon": "tag",
      "tag_archived_at": null
    }
  ]
}
```

### Example: A record's

```request
{
  "kind": "asset",
  "record_id": 9
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "tag_id": 2,
      "tag_name": "Imaging",
      "tag_description": null,
      "tag_kind": "asset",
      "tag_type": 5,
      "tag_color": "#7c3aed",
      "tag_icon": "tag",
      "tag_archived_at": null
    },
    {
      "tag_id": 1,
      "tag_name": "Spare",
      "tag_description": null,
      "tag_kind": "asset",
      "tag_type": 5,
      "tag_color": "#64748b",
      "tag_icon": "tag",
      "tag_archived_at": null
    }
  ]
}
```

## POST create.php - Create a tag

Needs: An admin

Makes a tag.

Only a key whose agent is an admin can make tags, as in [Admin > Lists > Tags](/admin/categories-and-tags).

| Field | Type | Notes |
|---|---|---|
| `kind` | choice: client, location, contact, credential, asset, vendor, domain, license, service, network, document, ticket, kb_article, required | The kind of record it goes on |
| `name` | text, required | It has to be unique within its kind, in any case. |
| `description` | text | What it's for |
| `color` | text | `#rrggbb`. The next colour along if you leave it out. |
| `icon` | text | A Font Awesome icon's name, such as `x-ray`. `tag` if you leave it out. |

### Example: Example

```request
{
  "kind": "asset",
  "name": "Loaner",
  "color": "#0f766e",
  "icon": "laptop"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 5
    }
  ]
}
```

## POST update.php - Set a record's tags

Needs: Modify on the area its kind of record belongs to

Sets the tags on a record.

| Field | Type | Notes |
|---|---|---|
| `kind` | choice: client, location, contact, credential, asset, vendor, domain, license, service, network, document, ticket, kb_article, required | The kind of record |
| `record_id` | id, required | The record's id, such as an `asset_id` |
| `tags` | list, required | Tags by id or name, as a list or separated by commas, such as `["Imaging", "Monitored"]` or `"Imaging,Monitored"`. |
| `mode` | choice: set, add, remove | `set` - the default - gives the record these tags and no others. `add` adds them, and `remove` takes them off. |
| `client_id` | id | The record's client. Needed when the key's agent can see only some clients. |

The agent needs to be able to change that kind of record (Modify). A name that isn't a tag of that kind yet becomes a new tag when the agent is an admin, and is skipped otherwise. An archived tag stays on a record that already has it, but can't be newly added.

The response lists the record's tags afterwards, with what changed in `message`.

### Example: Example

```request
{
  "kind": "asset",
  "record_id": 9,
  "tags": [
    "Imaging"
  ],
  "mode": "add",
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "message": "No change",
  "data": [
    {
      "tag_id": 2,
      "tag_name": "Imaging",
      "tag_description": null,
      "tag_kind": "asset",
      "tag_type": 5,
      "tag_color": "#7c3aed",
      "tag_icon": "tag",
      "tag_archived_at": null
    },
    {
      "tag_id": 1,
      "tag_name": "Spare",
      "tag_description": null,
      "tag_kind": "asset",
      "tag_type": 5,
      "tag_color": "#64748b",
      "tag_icon": "tag",
      "tag_archived_at": null
    }
  ]
}
```

## POST delete.php - Delete a tag

Needs: An admin

Deletes a tag. It comes off every record that has it.

| Field | Type | Notes |
|---|---|---|
| `tag_id` | id, required | The tag |

Only a key whose agent is an admin can delete tags. A tag that [recurring invoice lines](/api/recurring_invoice_items/create) count users or devices by can't be deleted - archive it, or merge it into another, in [Admin > Lists > Tags](/admin/categories-and-tags).

### Example: Example

```request
{
  "tag_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
