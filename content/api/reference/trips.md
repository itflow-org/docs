---
title: Trips
description: Mileage - who drove where, for which client.
---

Anyone logs and changes their own [trips](/billing/trips). Seeing everyone's needs **Read** on Financial, logging or changing someone else's **Modify**, and deleting someone else's **Full**.

## GET read.php - List trips

Needs: Nothing for your own trips, or Read on Financial for everyone's

Lists trips, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `trip_id` | id | Just this trip |
| `client_id` | id | Just this client's. `0` for trips for no client. |
| `user_id` | id | Just this driver's |
| `from` | date | Driven on or after this day |
| `to` | date | Driven on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Each trip has its `driver_name` and `client_name`. `trip_miles` is the whole trip - there and back for a `round_trip`.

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
  "total": 169,
  "data": [
    {
      "trip_id": "169",
      "trip_date": "2026-12-17",
      "trip_purpose": "Onsite - printer",
      "trip_source": "412 Butler Street, Pittsburgh",
      "trip_destination": "Ravenwood Dental - Main Office",
      "trip_start_odometer": null,
      "trip_end_odometer": null,
      "trip_miles": "12.0",
      "round_trip": "0",
      "trip_own_vehicle": "1",
      "trip_expense_id": "0",
      "trip_billable": "0",
      "trip_invoice_id": "0",
      "trip_invoice_item_id": "0",
      "trip_created_at": "2026-12-23 12:38:07",
      "trip_updated_at": null,
      "trip_archived_at": null,
      "trip_user_id": "1",
      "trip_client_id": "1",
      "trip_location_id": "0",
      "trip_ticket_id": "0",
      "trip_created_by": "1",
      "driver_name": "Jordan Lee",
      "client_name": "Ravenwood Dental Group"
    },
    {
      "trip_id": "113",
      "trip_date": "2026-12-10",
      "trip_purpose": "Onsite - Machine will not power on at all",
      "trip_source": "Office",
      "trip_destination": "900 Industrial Boulevard New Castle, PA 16101",
      "trip_start_odometer": null,
      "trip_end_odometer": null,
      "trip_miles": "51.0",
      "round_trip": "1",
      "trip_own_vehicle": "1",
      "trip_expense_id": "0",
      "trip_billable": "0",
      "trip_invoice_id": "0",
      "trip_invoice_item_id": "0",
      "trip_created_at": "2026-12-10 15:10:00",
      "trip_updated_at": null,
      "trip_archived_at": null,
      "trip_user_id": "1",
      "trip_client_id": "18",
      "trip_location_id": "25",
      "trip_ticket_id": "1752",
      "trip_created_by": "1",
      "driver_name": "Jordan Lee",
      "client_name": "Corbin Machine Works"
    }
  ]
}
```

### Example: A month

```request
{
  "from": "2026-11-01",
  "to": "2026-11-30",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 27,
  "data": [
    {
      "trip_id": "46",
      "trip_date": "2026-11-27",
      "trip_purpose": "Onsite - Site internet dropping intermittently",
      "trip_source": "Office",
      "trip_destination": "2200 Route 30 East Greensburg, PA 15601",
      "trip_start_odometer": null,
      "trip_end_odometer": null,
      "trip_miles": "23.5",
      "round_trip": "1",
      "trip_own_vehicle": "1",
      "trip_expense_id": "0",
      "trip_billable": "0",
      "trip_invoice_id": "0",
      "trip_invoice_item_id": "0",
      "trip_created_at": "2026-11-27 14:30:00",
      "trip_updated_at": null,
      "trip_archived_at": null,
      "trip_user_id": "1",
      "trip_client_id": "7",
      "trip_location_id": "10",
      "trip_ticket_id": "757",
      "trip_created_by": "1",
      "driver_name": "Jordan Lee",
      "client_name": "Delaney Construction"
    },
    {
      "trip_id": "80",
      "trip_date": "2026-11-26",
      "trip_purpose": "Onsite - Drive failed in the NAS overnight",
      "trip_source": "Office",
      "trip_destination": "1900 East Carson Street Pittsburgh, PA 15203",
      "trip_start_odometer": null,
      "trip_end_odometer": null,
      "trip_miles": "38.5",
      "round_trip": "1",
      "trip_own_vehicle": "1",
      "trip_expense_id": "0",
      "trip_billable": "0",
      "trip_invoice_id": "0",
      "trip_invoice_item_id": "0",
      "trip_created_at": "2026-11-26 14:30:00",
      "trip_updated_at": null,
      "trip_archived_at": null,
      "trip_user_id": "1",
      "trip_client_id": "13",
      "trip_location_id": "19",
      "trip_ticket_id": "1281",
      "trip_created_by": "1",
      "driver_name": "Jordan Lee",
      "client_name": "Ironbridge Architects"
    }
  ]
}
```

## POST create.php - Log a trip

Needs: Nothing for your own trips, or Modify on Financial for someone else's

Logs a trip.

| Field | Type | Notes |
|---|---|---|
| `trip_destination` | text, required | Where it went |
| `trip_purpose` | text, required | What it was for |
| `trip_miles` | number | The distance one way - required without both odometer readings |
| `trip_date` | date | Today if you leave it out |
| `trip_source` | text | Where it started. Your company's address if you leave it out. |
| `round_trip` | yes or no | `1` for there and back - the distance is doubled |
| `trip_start_odometer` | number | A whole number. With both readings, the distance is the difference. |
| `trip_end_odometer` | number | A whole number. With both readings, the distance is the difference. |
| `client_id` | id | The client it was for. Needed when the key's agent can see only some clients. |
| `trip_location_id` | id | One of the client's sites |
| `trip_ticket_id` | id | One of the client's tickets |
| `trip_user_id` | id | Who drove. The key's agent if you leave it out. |
| `trip_own_vehicle` | yes or no | `1` for their own car, paid back for the distance |
| `trip_billable` | yes or no | `1` to bill it to the client |

Update takes `trip_id` and changes only what you send. A trip paid back for keeps its driver, vehicle and distance, and one billed its client and distance. Delete takes `trip_id`, and a trip paid back for or billed can't be deleted. A field that won't do is refused with `400` and why in `message`.

### Example: Example

```request
{
  "trip_destination": "Ravenwood Dental - Wexford Practice",
  "trip_purpose": "Onsite - swap the failed switch",
  "trip_miles": 14.5,
  "trip_date": "2026-12-18",
  "trip_source": "Office",
  "round_trip": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 170
    }
  ]
}
```

## POST update.php - Update a trip

Needs: Nothing for your own trips, or Modify on Financial for someone else's

Changes a trip. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `trip_id` | id, required | The trip |
| `client_id` | id | The trip's client. Needed when the key's agent can see only some clients. |
| `trip_destination` | text | Where it went |
| `trip_purpose` | text | What it was for |
| `trip_miles` | number | The distance one way - required without both odometer readings |
| `trip_date` | date | Today if you leave it out |
| `trip_source` | text | Where it started. Your company's address if you leave it out. |
| `round_trip` | yes or no | `1` for there and back - the distance is doubled |
| `trip_start_odometer` | number | A whole number. With both readings, the distance is the difference. |
| `trip_end_odometer` | number | A whole number. With both readings, the distance is the difference. |
| `trip_location_id` | id | One of the client's sites |
| `trip_ticket_id` | id | One of the client's tickets |
| `trip_user_id` | id | Who drove. The key's agent if you leave it out. |
| `trip_own_vehicle` | yes or no | `1` for their own car, paid back for the distance |
| `trip_billable` | yes or no | `1` to bill it to the client |

A trip paid back for keeps its driver, vehicle and distance, and one billed its client and distance.

### Example: Example

```request
{
  "trip_id": 169,
  "client_id": 1,
  "trip_miles": 15
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a trip

Needs: Nothing for your own trips, or Full on Financial for someone else's

Deletes a trip. One paid back for or billed can't be deleted.

| Field | Type | Notes |
|---|---|---|
| `trip_id` | id, required | The trip |
| `client_id` | id | The trip's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "trip_id": 169,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
