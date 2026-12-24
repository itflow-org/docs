---
title: Rack items
description: What's mounted in a rack.
---

They come with their rack from [List racks](/api/racks/read), with `rack_id`.

## POST create.php - Mount an item

Needs: Modify on Support

Puts an item in a rack. It has to fit, with nothing else on that face - or go in a free slot of a holder in the same rack.

| Field | Type | Notes |
|---|---|---|
| `rack_id` | id, required | The rack |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |
| `asset_id` | id | One of the client's assets - in one rack at a time |
| `unit_device` | text | A name, for an item that isn't an asset |
| `unit_type` | choice: Device, Patch Panel, Cable Management, Shelf, PDU, UPS, KVM / Console, Blanking Panel | Without an asset: `Device` (the default), `Patch Panel`, `Cable Management`, `Shelf`, `PDU`, `UPS`, `KVM / Console` or `Blanking Panel` |
| `unit_start_number` | number | The lowest unit it takes. Needed unless it goes in a holder. |
| `unit_height` | number | How many units. 1 if you leave it out. |
| `unit_face` | choice: front, rear | `front` (the default) or `rear` |
| `unit_full_depth` | yes or no | `1` when it takes the front and the rear |
| `unit_slots` | number | It's a holder - a bracket, shelf or chassis - with this many devices side by side (1 to 24). `0`, the default, for anything else. |
| `unit_parent_id` | id | The holder it goes in, instead of a place of its own. It takes the holder's units, side and depth. |
| `unit_position` | number | Its slot in the holder - 1 is the first, counting across and then a row on. The first free one if you leave it out. |
| `unit_power_watts` | number | The power it draws, in watts |
| `unit_notes` | text | Anything worth knowing |

### Example: Example

```request
{
  "rack_id": 1,
  "client_id": 1,
  "unit_device": "Cable tray",
  "unit_type": "Shelf",
  "unit_start_number": 3
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 165
    }
  ]
}
```

## POST update.php - Move or change an item

Needs: Modify on Support

Changes an item in a rack. Only what you send changes. Moving a holder moves what's in it.

| Field | Type | Notes |
|---|---|---|
| `unit_id` | id, required | The item |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |
| `asset_id` | id | One of the client's assets - in one rack at a time |
| `unit_device` | text | A name, for an item that isn't an asset |
| `unit_type` | choice: Device, Patch Panel, Cable Management, Shelf, PDU, UPS, KVM / Console, Blanking Panel | Without an asset: `Device` (the default), `Patch Panel`, `Cable Management`, `Shelf`, `PDU`, `UPS`, `KVM / Console` or `Blanking Panel` |
| `unit_start_number` | number | The lowest unit it takes. Needed unless it goes in a holder. |
| `unit_height` | number | How many units. 1 if you leave it out. |
| `unit_face` | choice: front, rear | `front` (the default) or `rear` |
| `unit_full_depth` | yes or no | `1` when it takes the front and the rear |
| `unit_slots` | number | It's a holder - a bracket, shelf or chassis - with this many devices side by side (1 to 24). `0`, the default, for anything else. |
| `unit_parent_id` | id | The holder it goes in, instead of a place of its own. It takes the holder's units, side and depth. |
| `unit_position` | number | Its slot in the holder - 1 is the first, counting across and then a row on. The first free one if you leave it out. |
| `unit_power_watts` | number | The power it draws, in watts |
| `unit_notes` | text | Anything worth knowing |

A holder can't go in a holder, and one with devices in it can't be set back to `unit_slots` `0`.

### Example: Example

```request
{
  "unit_id": 164,
  "client_id": 1,
  "unit_start_number": 8
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Take an item out

Needs: Full on Support

Takes an item out of its rack. A holder takes what's in it out too. The asset itself stays.

| Field | Type | Notes |
|---|---|---|
| `unit_id` | id, required | The item |
| `client_id` | id | The rack's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "unit_id": 164,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
