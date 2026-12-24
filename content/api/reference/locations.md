---
title: Locations
description: Your clients' offices and sites.
---

## GET read.php - List locations

Needs: Read on Clients

Lists locations, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `location_id` | id | Just this location |
| `client_id` | id | Just this client's locations |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Archived locations are left out.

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
  "total": 28,
  "data": [
    {
      "location_id": "1",
      "location_name": "Main Office",
      "location_description": "Primary site - server room, main office space and reception",
      "location_country": "United States",
      "location_address": "1140 Ridge Avenue",
      "location_city": "Pittsburgh",
      "location_state": "PA",
      "location_zip": "15212",
      "location_phone_country_code": "1",
      "location_phone": "412-555-0100",
      "location_phone_extension": "100",
      "location_fax_country_code": null,
      "location_fax": null,
      "location_hours": "Mon-Fri 8:00 - 17:00",
      "location_photo": null,
      "location_primary": "1",
      "location_notes": "Comms cupboard is off the back corridor. Key is held by the onsite point of contact.",
      "location_favorite": "0",
      "location_created_at": "2024-12-03 09:20:00",
      "location_updated_at": "2026-12-13 14:59:10",
      "location_archived_at": null,
      "location_accessed_at": "2026-12-13 10:05:00",
      "location_contact_id": "3",
      "location_client_id": "1",
      "tags": []
    },
    {
      "location_id": "2",
      "location_name": "Wexford Practice",
      "location_description": "Secondary site connected back to the main office",
      "location_country": "United States",
      "location_address": "3025 Church Road",
      "location_city": "Wexford",
      "location_state": "PA",
      "location_zip": "15090",
      "location_phone_country_code": "1",
      "location_phone": "412-555-0101",
      "location_phone_extension": "101",
      "location_fax_country_code": null,
      "location_fax": null,
      "location_hours": "Mon-Fri 8:00 - 17:00",
      "location_photo": null,
      "location_primary": "0",
      "location_notes": "Linked to the main office over a site to site VPN on the edge firewalls.",
      "location_favorite": "0",
      "location_created_at": "2024-12-03 09:20:00",
      "location_updated_at": null,
      "location_archived_at": null,
      "location_accessed_at": "2026-12-13 10:05:00",
      "location_contact_id": "0",
      "location_client_id": "1",
      "tags": []
    }
  ]
}
```

### Example: A client's

```request
{
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 2,
  "data": [
    {
      "location_id": "1",
      "location_name": "Main Office",
      "location_description": "Primary site - server room, main office space and reception",
      "location_country": "United States",
      "location_address": "1140 Ridge Avenue",
      "location_city": "Pittsburgh",
      "location_state": "PA",
      "location_zip": "15212",
      "location_phone_country_code": "1",
      "location_phone": "412-555-0100",
      "location_phone_extension": "100",
      "location_fax_country_code": null,
      "location_fax": null,
      "location_hours": "Mon-Fri 8:00 - 17:00",
      "location_photo": null,
      "location_primary": "1",
      "location_notes": "Comms cupboard is off the back corridor. Key is held by the onsite point of contact.",
      "location_favorite": "0",
      "location_created_at": "2024-12-03 09:20:00",
      "location_updated_at": "2026-12-13 14:59:10",
      "location_archived_at": null,
      "location_accessed_at": "2026-12-13 10:05:00",
      "location_contact_id": "3",
      "location_client_id": "1",
      "tags": []
    },
    {
      "location_id": "2",
      "location_name": "Wexford Practice",
      "location_description": "Secondary site connected back to the main office",
      "location_country": "United States",
      "location_address": "3025 Church Road",
      "location_city": "Wexford",
      "location_state": "PA",
      "location_zip": "15090",
      "location_phone_country_code": "1",
      "location_phone": "412-555-0101",
      "location_phone_extension": "101",
      "location_fax_country_code": null,
      "location_fax": null,
      "location_hours": "Mon-Fri 8:00 - 17:00",
      "location_photo": null,
      "location_primary": "0",
      "location_notes": "Linked to the main office over a site to site VPN on the edge firewalls.",
      "location_favorite": "0",
      "location_created_at": "2024-12-03 09:20:00",
      "location_updated_at": null,
      "location_archived_at": null,
      "location_accessed_at": "2026-12-13 10:05:00",
      "location_contact_id": "0",
      "location_client_id": "1",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a location

Needs: Modify on Clients

Adds a location to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `location_name` | text, required | Its name |
| `location_description` | long text | What it is, in a few words |
| `location_address` | text | Street address |
| `location_city` | text | City |
| `location_state` | text | State or province |
| `location_zip` | text | Postal code |
| `location_country` | text | Country |
| `location_hours` | text | Opening hours, such as "Mon-Fri 8-5" |
| `location_primary` | yes or no | Makes it the client's primary location, instead of whichever was |
| `location_notes` | long text | Anything worth knowing, such as how to get in |

### Example: Example

```request
{
  "client_id": 1,
  "location_name": "Cranberry Practice",
  "location_address": "20420 Route 19",
  "location_city": "Cranberry Township",
  "location_state": "PA",
  "location_zip": "16066",
  "location_hours": "Mon-Fri 8-5"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 29
    }
  ]
}
```

## POST update.php - Update a location

Needs: Modify on Clients

Changes a location. Only what you send changes, and an archived one has to be brought back first.

| Field | Type | Notes |
|---|---|---|
| `location_id` | id, required | The location |
| `client_id` | id, required | The location's client |
| `location_name` | text | Its name |
| `location_description` | long text | What it is, in a few words |
| `location_address` | text | Street address |
| `location_city` | text | City |
| `location_state` | text | State or province |
| `location_zip` | text | Postal code |
| `location_country` | text | Country |
| `location_hours` | text | Opening hours, such as "Mon-Fri 8-5" |
| `location_primary` | yes or no | Makes it the client's primary location, instead of whichever was |
| `location_notes` | long text | Anything worth knowing, such as how to get in |

### Example: Example

```request
{
  "location_id": 2,
  "client_id": 1,
  "location_hours": "Mon-Thu 8-6"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a location

Needs: Modify on Clients

Archives a location.

| Field | Type | Notes |
|---|---|---|
| `location_id` | id, required | The location |
| `client_id` | id, required | The location's client |

### Example: Example

```request
{
  "location_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a location

Needs: Modify on Clients

Brings an archived location back.

| Field | Type | Notes |
|---|---|---|
| `location_id` | id, required | The location |
| `client_id` | id, required | The location's client |

### Example: Example

```request
{
  "location_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a location

Needs: Full on Clients

Deletes an archived location for good. It comes off everything that was there, such as contacts, assets and tickets. It has to be [archived](/api/locations/archive) first.

| Field | Type | Notes |
|---|---|---|
| `location_id` | id, required | The location |
| `client_id` | id, required | The location's client |

### Example: Example

```request
{
  "location_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
