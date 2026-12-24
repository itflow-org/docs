---
title: Network IP addresses
description: The addresses documented on a network - its address plan.
---

## GET read.php - List addresses

Needs: Read on Support

Lists a network's documented addresses, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `network_id` | id | This network's addresses |
| `ip_id` | id | Just this address |
| `client_id` | id | Only if the network is this client's |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A network's

```request
{
  "network_id": 1,
  "limit": 3
}
```

```response 200
{
  "success": "True",
  "count": 3,
  "total": 14,
  "data": [
    {
      "ip_id": "1",
      "ip_address": "192.168.10.1",
      "ip_type": "Static",
      "ip_hostname": "RDG-FW-01",
      "ip_mac": null,
      "ip_description": "Default gateway",
      "ip_created_at": "2026-12-13 14:59:10",
      "ip_updated_at": null,
      "ip_network_id": "1",
      "network_name": "Office LAN",
      "network": "192.168.10.0/24",
      "network_client_id": "1"
    },
    {
      "ip_id": "2",
      "ip_address": "192.168.10.11",
      "ip_type": "Static",
      "ip_hostname": "RDG-FW-01",
      "ip_mac": "02:56:C0:D6:2E:2C",
      "ip_description": "Netgate 6100 MAX",
      "ip_created_at": "2026-12-13 14:59:10",
      "ip_updated_at": null,
      "ip_network_id": "1",
      "network_name": "Office LAN",
      "network": "192.168.10.0/24",
      "network_client_id": "1"
    },
    {
      "ip_id": "3",
      "ip_address": "192.168.10.12",
      "ip_type": "Static",
      "ip_hostname": "RDG-SW-01",
      "ip_mac": "02:78:BE:98:7A:04",
      "ip_description": "Ubiquiti USW-Pro-24-PoE",
      "ip_created_at": "2026-12-13 14:59:10",
      "ip_updated_at": null,
      "ip_network_id": "1",
      "network_name": "Office LAN",
      "network": "192.168.10.0/24",
      "network_client_id": "1"
    }
  ]
}
```

## POST create.php - Document addresses

Needs: Modify on Support

Documents an address, or a run of them. An address has to be inside the network's subnet and documented on it only once.

| Field | Type | Notes |
|---|---|---|
| `network_id` | id, required | The network |
| `client_id` | id | The network's client. Needed when the key's agent can see only some clients. |
| `ip_address` | text, required | The host part alone, such as `20` on a /24, is filled out from the subnet. |
| `ip_range_end` | text | The last address of a run - up to 256 at a time. Those outside the subnet or documented already are skipped. |
| `ip_type` | choice: Static, Reservation, Reserved, Virtual | `Static` (fixed, the default), `Reservation` (a DHCP reservation), `Reserved` (held back) or `Virtual` (floating) |
| `ip_mac` | text | The device's MAC. A reservation needs one. |
| `ip_hostname` | text | Its host name |
| `ip_description` | text | What it's for |

The answer has `added` and `skipped`.

### Example: Example

```request
{
  "network_id": 2,
  "client_id": 1,
  "ip_address": "238",
  "ip_range_end": "245",
  "ip_type": "Reserved",
  "ip_description": "Printer pool"
}
```

```response 200
{
  "added": 8,
  "skipped": 0,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 338
    }
  ]
}
```

## POST update.php - Update an address

Needs: Modify on Support

Changes a documented address. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `ip_id` | id, required | The address |
| `client_id` | id | The network's client. Needed when the key's agent can see only some clients. |
| `ip_address` | text | The host part alone, such as `20` on a /24, is filled out from the subnet. |
| `ip_type` | choice: Static, Reservation, Reserved, Virtual | `Static` (fixed, the default), `Reservation` (a DHCP reservation), `Reserved` (held back) or `Virtual` (floating) |
| `ip_mac` | text | The device's MAC. A reservation needs one. |
| `ip_hostname` | text | Its host name |
| `ip_description` | text | What it's for |

### Example: Example

```request
{
  "ip_id": 337,
  "client_id": 1,
  "ip_description": "Front desk printer"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an address

Needs: Full on Support

Takes an address off the plan.

| Field | Type | Notes |
|---|---|---|
| `ip_id` | id, required | The address |
| `client_id` | id | The network's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "ip_id": 337,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
