---
title: Racks
description: Your clients' racks.
---

What's mounted in a rack comes with it from [List racks](/api/racks/read), and is put in, moved and taken out with [rack items](/api/rack_units).

## GET read.php - List racks

Needs: Read on Support

Lists racks, or gets one with what's in it. Archived racks are listed too.

| Parameter | Type | Notes |
|---|---|---|
| `rack_id` | id | Just this rack, with its `units` |
| `client_id` | id | Just this client's racks |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`units` is what's mounted in the rack, from U1 up: each item's `unit_start_number` to `unit_end_number`, `unit_face` (`front` or `rear`), `unit_full_depth`, and the `asset_id` and `asset_name` it is - or its own `unit_device` name and `unit_type`. A [holder](/documentation/racks#holders) has `unit_slots`, how many it holds side by side, and is followed by what's in it: each with `unit_parent_id`, the holder, and `unit_position`, its slot.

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
  "total": 18,
  "data": [
    {
      "rack_id": "1",
      "rack_name": "RDG-RACK-01",
      "rack_description": "Main comms rack",
      "rack_model": "StarTech 12U Wall Mount Enclosure",
      "rack_depth": "18 in",
      "rack_type": "Wall-Mount Enclosed",
      "rack_units": "12",
      "rack_units_descending": "0",
      "rack_power_capacity": "1000",
      "rack_photo": null,
      "rack_photo_rear": null,
      "rack_physical_location": "Server room",
      "rack_notes": "Keyed alike with the comms cupboard. Spare key is held by the onsite point of contact. Fed from the 1500VA UPS at the bottom of the rack.",
      "rack_favorite": "0",
      "rack_created_at": "2024-12-06 15:00:00",
      "rack_updated_at": null,
      "rack_archived_at": null,
      "rack_location_id": "1",
      "rack_client_id": "1"
    },
    {
      "rack_id": "2",
      "rack_name": "KPM-RACK-01",
      "rack_description": "Main comms rack",
      "rack_model": "StarTech 12U Wall Mount Enclosure",
      "rack_depth": "18 in",
      "rack_type": "Wall-Mount Enclosed",
      "rack_units": "12",
      "rack_units_descending": "0",
      "rack_power_capacity": "1000",
      "rack_photo": null,
      "rack_photo_rear": null,
      "rack_physical_location": "Server room",
      "rack_notes": "Keyed alike with the comms cupboard. Spare key is held by the onsite point of contact. Fed from the 1500VA UPS at the bottom of the rack.",
      "rack_favorite": "0",
      "rack_created_at": "2024-12-06 15:00:00",
      "rack_updated_at": null,
      "rack_archived_at": null,
      "rack_location_id": "3",
      "rack_client_id": "2"
    }
  ]
}
```

### Example: One, with what's in it

```request
{
  "rack_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "rack_id": "1",
      "rack_name": "RDG-RACK-01",
      "rack_description": "Main comms rack",
      "rack_model": "StarTech 12U Wall Mount Enclosure",
      "rack_depth": "18 in",
      "rack_type": "Wall-Mount Enclosed",
      "rack_units": "12",
      "rack_units_descending": "0",
      "rack_power_capacity": "1000",
      "rack_photo": null,
      "rack_photo_rear": null,
      "rack_physical_location": "Server room",
      "rack_notes": "Keyed alike with the comms cupboard. Spare key is held by the onsite point of contact. Fed from the 1500VA UPS at the bottom of the rack.",
      "rack_favorite": "0",
      "rack_created_at": "2024-12-06 15:00:00",
      "rack_updated_at": null,
      "rack_archived_at": null,
      "rack_location_id": "1",
      "rack_client_id": "1",
      "units": [
        {
          "unit_id": 9,
          "unit_start_number": 1,
          "unit_end_number": 2,
          "unit_face": "front",
          "unit_full_depth": 1,
          "unit_device": "APC Smart-UPS 1500VA 2U",
          "unit_type": "UPS",
          "unit_power_watts": null,
          "unit_notes": "Battery replaced at install",
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": null,
          "asset_name": null,
          "asset_type": null
        },
        {
          "unit_id": 164,
          "unit_start_number": 3,
          "unit_end_number": 3,
          "unit_face": "rear",
          "unit_full_depth": 0,
          "unit_device": "Cable tray",
          "unit_type": "Shelf",
          "unit_power_watts": null,
          "unit_notes": "",
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": null,
          "asset_name": null,
          "asset_type": null
        },
        {
          "unit_id": 8,
          "unit_start_number": 4,
          "unit_end_number": 5,
          "unit_face": "front",
          "unit_full_depth": 1,
          "unit_device": "",
          "unit_type": null,
          "unit_power_watts": 220,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": 9,
          "asset_name": "RDG-SRV-02",
          "asset_type": "Server"
        },
        {
          "unit_id": 7,
          "unit_start_number": 6,
          "unit_end_number": 7,
          "unit_face": "front",
          "unit_full_depth": 1,
          "unit_device": "",
          "unit_type": null,
          "unit_power_watts": 220,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": 8,
          "asset_name": "RDG-SRV-01",
          "asset_type": "Server"
        },
        {
          "unit_id": 6,
          "unit_start_number": 8,
          "unit_end_number": 8,
          "unit_face": "front",
          "unit_full_depth": 0,
          "unit_device": "",
          "unit_type": null,
          "unit_power_watts": 35,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": 3,
          "asset_name": "RDG-SW-02",
          "asset_type": "Switch"
        },
        {
          "unit_id": 5,
          "unit_start_number": 9,
          "unit_end_number": 9,
          "unit_face": "front",
          "unit_full_depth": 0,
          "unit_device": "",
          "unit_type": null,
          "unit_power_watts": 150,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": 2,
          "asset_name": "RDG-SW-01",
          "asset_type": "Switch"
        },
        {
          "unit_id": 4,
          "unit_start_number": 10,
          "unit_end_number": 10,
          "unit_face": "front",
          "unit_full_depth": 0,
          "unit_device": "",
          "unit_type": null,
          "unit_power_watts": 35,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": 1,
          "asset_name": "RDG-FW-01",
          "asset_type": "Firewall/Router"
        },
        {
          "unit_id": 2,
          "unit_start_number": 11,
          "unit_end_number": 11,
          "unit_face": "front",
          "unit_full_depth": 0,
          "unit_device": "Horizontal cable manager",
          "unit_type": "Cable Management",
          "unit_power_watts": null,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": null,
          "asset_name": null,
          "asset_type": null
        },
        {
          "unit_id": 3,
          "unit_start_number": 11,
          "unit_end_number": 12,
          "unit_face": "rear",
          "unit_full_depth": 0,
          "unit_device": "Switched PDU - 8 outlet",
          "unit_type": "PDU",
          "unit_power_watts": null,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": null,
          "asset_name": null,
          "asset_type": null
        },
        {
          "unit_id": 1,
          "unit_start_number": 12,
          "unit_end_number": 12,
          "unit_face": "front",
          "unit_full_depth": 0,
          "unit_device": "Patch panel - 24 port Cat6",
          "unit_type": "Patch Panel",
          "unit_power_watts": null,
          "unit_notes": null,
          "unit_slots": 0,
          "unit_parent_id": null,
          "unit_position": null,
          "asset_id": null,
          "asset_name": null,
          "asset_type": null
        }
      ]
    }
  ]
}
```

## POST create.php - Create a rack

Needs: Modify on Support

Adds a rack to a client. Photos are added in ITFlow.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The rack's client |
| `rack_name` | text, required | Its name |
| `rack_type` | text, required | One of your [rack types](/admin/categories-and-tags) |
| `rack_units` | number, required | How tall it is, 1 to 70 |
| `rack_units_descending` | yes or no | `1` when U1 is at the top |
| `rack_model` | text | Its model |
| `rack_depth` | text | How deep it is |
| `rack_power_capacity` | number | Its power, in watts |
| `rack_location_id` | id | One of the client's [locations](/api/locations) |
| `rack_physical_location` | text | Where in the building it is |
| `rack_description` | text | What it's for |
| `rack_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "client_id": 1,
  "rack_name": "RDG-RACK-02",
  "rack_type": "Wall-Mount Enclosed",
  "rack_units": 12,
  "rack_location_id": 2,
  "rack_physical_location": "Comms closet"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 19
    }
  ]
}
```

## POST update.php - Update a rack

Needs: Modify on Support

Changes a rack. Only what you send changes, and a rack can't be made shorter than the highest item in it.

| Field | Type | Notes |
|---|---|---|
| `rack_id` | id, required | The rack |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |
| `rack_name` | text | Its name |
| `rack_type` | text | One of your [rack types](/admin/categories-and-tags) |
| `rack_units` | number | How tall it is, 1 to 70 |
| `rack_units_descending` | yes or no | `1` when U1 is at the top |
| `rack_model` | text | Its model |
| `rack_depth` | text | How deep it is |
| `rack_power_capacity` | number | Its power, in watts |
| `rack_location_id` | id | One of the client's [locations](/api/locations) |
| `rack_physical_location` | text | Where in the building it is |
| `rack_description` | text | What it's for |
| `rack_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "rack_id": 1,
  "client_id": 1,
  "rack_power_capacity": 1800
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a rack

Needs: Modify on Support

Archives a rack.

| Field | Type | Notes |
|---|---|---|
| `rack_id` | id, required | The rack |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "rack_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a rack

Needs: Modify on Support

Brings an archived rack back.

| Field | Type | Notes |
|---|---|---|
| `rack_id` | id, required | The rack |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "rack_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a rack

Needs: Full on Support

Deletes an archived rack for good. What's in it goes with it, and its assets stay. It has to be [archived](/api/racks/archive) first.

| Field | Type | Notes |
|---|---|---|
| `rack_id` | id, required | The rack |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "rack_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
