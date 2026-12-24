---
title: Asset interfaces
description: An asset's ports and network cards, and what they're plugged into.
---

## GET read.php - List interfaces

Needs: Read on Support

Lists an asset's interfaces, or gets one. Each has its `network_name`, and `connected_to`: the `interface_id`, `interface_name`, `asset_id` and `asset_name` at the other end of the cable, or `null`.

| Parameter | Type | Notes |
|---|---|---|
| `asset_id` | id | This asset's interfaces. You need this or `interface_id`. |
| `interface_id` | id | Just this interface |
| `client_id` | id | Only if the asset is this client's |

### Example: An asset's

```request
{
  "asset_id": 8
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "interface_id": "8",
      "interface_name": "mgmt0",
      "interface_description": "Management interface",
      "interface_type": "Ethernet",
      "interface_mac": "02:16:F7:C1:E7:28",
      "interface_ip": "192.168.10.18",
      "interface_nat_ip": null,
      "interface_ipv6": null,
      "interface_vlans": null,
      "interface_notes": null,
      "interface_primary": "1",
      "interface_created_at": "2026-01-15 12:05:00",
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": "1",
      "interface_asset_id": "8",
      "asset_name": "RDG-SRV-01",
      "asset_client_id": "1",
      "network_name": "Office LAN",
      "network": "192.168.10.0/24",
      "connected_to": {
        "interface_id": 15,
        "interface_name": "Gi1/0/6",
        "asset_id": 2,
        "asset_name": "RDG-SW-01"
      }
    },
    {
      "interface_id": "665",
      "interface_name": "eth2",
      "interface_description": "",
      "interface_type": "Ethernet",
      "interface_mac": "",
      "interface_ip": "192.168.40.78",
      "interface_nat_ip": "",
      "interface_ipv6": "",
      "interface_vlans": "",
      "interface_notes": "",
      "interface_primary": "0",
      "interface_created_at": "2026-12-23 12:38:07",
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": "2",
      "interface_asset_id": "8",
      "asset_name": "RDG-SRV-01",
      "asset_client_id": "1",
      "network_name": "Guest Wireless",
      "network": "192.168.40.0/24",
      "connected_to": null
    }
  ]
}
```

## POST create.php - Create an interface

Needs: Modify on Support

Adds an interface to an asset.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |
| `interface_name` | text, required | Its name or port number, such as `Gi1/0/24`. The asset can't have two with the same name. |
| `interface_type` | text | An [interface type](/admin/categories-and-tags), such as `SFP+` |
| `interface_ip` | text | An IP address, `DHCP`, or empty for none. It has to be inside its network. |
| `interface_network_id` | id | One of the client's [networks](/api/networks) |
| `interface_mac` | text | Six pairs, such as `00:1A:2B:3C:4D:5E` |
| `interface_nat_ip` | text | Its address on the outside |
| `interface_ipv6` | text | Its IPv6 address |
| `interface_vlans` | text | Its VLANs, such as `20`, `Trunk 10, 20-29 (native 1)` or `Trunk all` |
| `interface_description` | text | What it is, in a few words |
| `interface_notes` | long text | Anything worth knowing |
| `interface_primary` | yes or no | `1` makes it the asset's primary - the one its address shows by. The asset's first interface is its primary anyway. |
| `connected_to` | id | The `interface_id` it's plugged into, on another of the client's assets. `0` unplugs it. One cable per port: whatever either end was plugged into is let go. |

The answer has `warnings` - such as the address being on another device too.

### Example: Example

```request
{
  "asset_id": 8,
  "client_id": 1,
  "interface_name": "eth1",
  "interface_type": "Ethernet",
  "interface_ip": "192.168.40.77",
  "interface_network_id": 2
}
```

```response 200
{
  "warnings": [],
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 666
    }
  ]
}
```

## POST update.php - Update an interface

Needs: Modify on Support

Changes an interface. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `interface_id` | id, required | The interface |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |
| `interface_name` | text | Its name or port number, such as `Gi1/0/24`. The asset can't have two with the same name. |
| `interface_type` | text | An [interface type](/admin/categories-and-tags), such as `SFP+` |
| `interface_ip` | text | An IP address, `DHCP`, or empty for none. It has to be inside its network. |
| `interface_network_id` | id | One of the client's [networks](/api/networks) |
| `interface_mac` | text | Six pairs, such as `00:1A:2B:3C:4D:5E` |
| `interface_nat_ip` | text | Its address on the outside |
| `interface_ipv6` | text | Its IPv6 address |
| `interface_vlans` | text | Its VLANs, such as `20`, `Trunk 10, 20-29 (native 1)` or `Trunk all` |
| `interface_description` | text | What it is, in a few words |
| `interface_notes` | long text | Anything worth knowing |
| `interface_primary` | yes or no | `1` makes it the asset's primary - the one its address shows by. The asset's first interface is its primary anyway. |
| `connected_to` | id | The `interface_id` it's plugged into, on another of the client's assets. `0` unplugs it. One cable per port: whatever either end was plugged into is let go. |

The answer has `warnings` - such as the address being on another device too.

### Example: Plug it in

```request
{
  "interface_id": 665,
  "client_id": 1,
  "connected_to": 33
}
```

```response 200
{
  "warnings": [],
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an interface

Needs: Full on Support

Deletes an interface, and lets go of its cable.

| Field | Type | Notes |
|---|---|---|
| `interface_id` | id, required | The interface |
| `client_id` | id | The asset's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "interface_id": 665,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
