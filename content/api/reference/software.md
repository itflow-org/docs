---
title: Licenses
description: Software licenses and subscriptions, called software in the API.
---

## GET read.php - List licenses

Needs: Read on Support

Lists licenses, or finds one by its key. Archived licenses are left out of the list.

| Parameter | Type | Notes |
|---|---|---|
| `software_id` | id | Just this license |
| `software_key` | text | The license with this key - its own, or one of its keys |
| `client_id` | id | Just this client's licenses |
| `software_name` | text | Licenses with exactly this name |
| `software_type` | text | Licenses of this type, such as `Operating Systems` |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: List

```request
{
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 99,
  "data": [
    {
      "software_id": "1",
      "software_name": "Microsoft 365 Business Premium",
      "software_description": "Per user licensing resold and managed",
      "software_version": "Current",
      "software_type": "Software as a Service (SaaS)",
      "software_license_type": "Subscription",
      "software_key": null,
      "software_seats": "26",
      "software_purchase_reference": "PO-1DC04A",
      "software_purchase": "2024-12-15",
      "software_expire": "2027-02-16",
      "software_notes": "License count is reviewed monthly against staff numbers.",
      "software_favorite": "0",
      "software_created_at": "2024-12-10 11:45:00",
      "software_updated_at": null,
      "software_archived_at": null,
      "software_accessed_at": "2026-12-09 10:50:00",
      "software_vendor_id": "13",
      "software_client_id": "1",
      "software_template_id": "0",
      "tags": []
    },
    {
      "software_id": "2",
      "software_name": "Endpoint Protection",
      "software_description": "Managed endpoint protection agent",
      "software_version": "Current",
      "software_type": "Security Software",
      "software_license_type": "Subscription",
      "software_key": null,
      "software_seats": "28",
      "software_purchase_reference": "PO-C03ED8",
      "software_purchase": "2024-12-15",
      "software_expire": "2027-02-16",
      "software_notes": "Covers workstations, laptops and servers.",
      "software_favorite": "0",
      "software_created_at": "2024-12-10 11:45:00",
      "software_updated_at": null,
      "software_archived_at": null,
      "software_accessed_at": "2026-12-09 10:50:00",
      "software_vendor_id": "13",
      "software_client_id": "1",
      "software_template_id": "0",
      "tags": []
    }
  ]
}
```

### Example: One license

```request
{
  "software_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "software_id": "1",
      "software_name": "Microsoft 365 Business Premium",
      "software_description": "Per user licensing resold and managed",
      "software_version": "Current",
      "software_type": "Software as a Service (SaaS)",
      "software_license_type": "Subscription",
      "software_key": null,
      "software_seats": "26",
      "software_purchase_reference": "PO-1DC04A",
      "software_purchase": "2024-12-15",
      "software_expire": "2027-02-16",
      "software_notes": "License count is reviewed monthly against staff numbers.",
      "software_favorite": "0",
      "software_created_at": "2024-12-10 11:45:00",
      "software_updated_at": null,
      "software_archived_at": null,
      "software_accessed_at": "2026-12-09 10:50:00",
      "software_vendor_id": "13",
      "software_client_id": "1",
      "software_template_id": "0",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a license

Needs: Modify on Support

Adds a license to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `software_name` | text, required | Its name |
| `software_version` | text | Its version |
| `software_type` | text | One of your [license types](/admin/categories-and-tags), such as `Operating Systems` |
| `software_license_type` | text | How it's licensed, such as `Subscription`, `User` or `Device` |
| `software_seats` | number | How many it covers. Leave it out for no limit. |
| `software_purchase` | date | When it was bought |
| `software_expire` | date | When it runs out |
| `software_purchase_reference` | text | What it was bought on |
| `software_vendor_id` | id | One of the client's [vendors](/api/vendors) |
| `software_key` | text | Its license key |
| `software_keys` | long text | License keys to add, one per line |
| `software_description` | long text | What it is |
| `software_notes` | long text | Anything worth knowing |
| `software_favorite` | yes or no | `1` to make it a favourite |

### Example: Example

```request
{
  "client_id": 1,
  "software_name": "Dentrix Ascend",
  "software_license_type": "Subscription",
  "software_seats": 12,
  "software_expire": "2027-06-30"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 100
    }
  ]
}
```

## POST update.php - Update a license

Needs: Modify on Support

Changes a license. Only what you send changes, and only active licenses can be changed.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id, required | The license's client |
| `software_name` | text | Its name |
| `software_version` | text | Its version |
| `software_type` | text | One of your [license types](/admin/categories-and-tags), such as `Operating Systems` |
| `software_license_type` | text | How it's licensed, such as `Subscription`, `User` or `Device` |
| `software_seats` | number | How many it covers. Leave it out for no limit. |
| `software_purchase` | date | When it was bought |
| `software_expire` | date | When it runs out |
| `software_purchase_reference` | text | What it was bought on |
| `software_vendor_id` | id | One of the client's [vendors](/api/vendors) |
| `software_key` | text | Its license key |
| `software_description` | long text | What it is |
| `software_notes` | long text | Anything worth knowing |
| `software_favorite` | yes or no | `1` to make it a favourite |

### Example: Example

```request
{
  "software_id": 1,
  "client_id": 1,
  "software_seats": 28
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST seats.php - Set who holds a seat

Needs: Modify on Support

Sets the devices and users that hold a seat - each list in place of the one it had. One you leave out stays as it is.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id | The license's client. Needed when the key's agent can see only some clients. |
| `asset_ids` | ids | The client's [assets](/api/assets) that hold a seat |
| `contact_ids` | ids | The client's [contacts](/api/contacts) who hold a seat |

A device or user that loses its seat gives back the keys it was handed. The answer has `added` and `removed`, by name, and `warning` when it's over its seats.

### Example: Example

```request
{
  "software_id": 99,
  "client_id": 1,
  "contact_ids": [
    2,
    3
  ]
}
```

```response 200
{
  "added": [
    "Dana Prescott",
    "Owen Castellano"
  ],
  "removed": [],
  "warning": "",
  "success": "True",
  "count": 1
}
```

## POST renew.php - Renew a license

Needs: Modify on Support

Moves a license's renewal date on.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id | The license's client. Needed when the key's agent can see only some clients. |
| `renew_term` | choice: 1m, 3m, 6m, 1y, 2y, 3y | How long for, from its renewal date - or from today once that has passed |
| `renew_date` | date | Or the new date |
| `purchase_reference` | text | What it was renewed on |

The answer has `software_expire`, its new date.

### Example: Example

```request
{
  "software_id": 1,
  "client_id": 1,
  "renew_term": "1y",
  "purchase_reference": "PO-3117"
}
```

```response 200
{
  "software_expire": "2028-02-16",
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a license

Needs: Modify on Support

Archives a license.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id, required | The license's client |

### Example: Example

```request
{
  "software_id": 99,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a license

Needs: Modify on Support

Brings an archived license back.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id, required | The license's client |

### Example: Example

```request
{
  "software_id": 99,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a license

Needs: Full on Support

Deletes an archived license for good. Its seats and keys go with it. It has to be [archived](/api/software/archive) first.

| Field | Type | Notes |
|---|---|---|
| `software_id` | id, required | The license |
| `client_id` | id, required | The license's client |

### Example: Example

```request
{
  "software_id": 99,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
