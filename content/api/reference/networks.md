---
title: Networks
description: Your clients' networks.
---

## GET read.php - List networks

Needs: Read on Support

Lists networks, or finds one. Archived networks are left out.

| Parameter | Type | Notes |
|---|---|---|
| `network_id` | id | Just this network |
| `network_name` | text | Networks with exactly this name |
| `client_id` | id | Just this client's networks |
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
  "total": 70,
  "data": [
    {
      "network_id": "1",
      "network_name": "Office LAN",
      "network_description": "Staff workstations, printers and handsets",
      "network_type": "LAN",
      "network_vlan": "10",
      "network": "192.168.10.0/24",
      "network_subnet": null,
      "network_gateway": "192.168.10.1",
      "network_primary_dns": "192.168.10.1",
      "network_secondary_dns": "1.1.1.1",
      "network_dhcp_range": "192.168.10.50 - 192.168.10.220",
      "network_notes": "Static addressing above .240 is reserved and documented in the IP list.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:30:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-19 15:54:59",
      "network_location_id": "1",
      "network_vendor_id": "0",
      "network_client_id": "1",
      "tags": []
    },
    {
      "network_id": "2",
      "network_name": "Guest Wireless",
      "network_description": "Isolated guest access - no route to the office LAN",
      "network_type": "Guest",
      "network_vlan": "40",
      "network": "192.168.40.0/24",
      "network_subnet": null,
      "network_gateway": "192.168.40.1",
      "network_primary_dns": "1.1.1.1",
      "network_secondary_dns": "9.9.9.9",
      "network_dhcp_range": "192.168.40.20 - 192.168.40.200",
      "network_notes": "Client isolation is on. Password is rotated at each quarterly visit.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:30:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-13 09:45:00",
      "network_location_id": "1",
      "network_vendor_id": "0",
      "network_client_id": "1",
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
  "count": 4,
  "total": 4,
  "data": [
    {
      "network_id": "1",
      "network_name": "Office LAN",
      "network_description": "Staff workstations, printers and handsets",
      "network_type": "LAN",
      "network_vlan": "10",
      "network": "192.168.10.0/24",
      "network_subnet": null,
      "network_gateway": "192.168.10.1",
      "network_primary_dns": "192.168.10.1",
      "network_secondary_dns": "1.1.1.1",
      "network_dhcp_range": "192.168.10.50 - 192.168.10.220",
      "network_notes": "Static addressing above .240 is reserved and documented in the IP list.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:30:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-19 15:54:59",
      "network_location_id": "1",
      "network_vendor_id": "0",
      "network_client_id": "1",
      "tags": []
    },
    {
      "network_id": "2",
      "network_name": "Guest Wireless",
      "network_description": "Isolated guest access - no route to the office LAN",
      "network_type": "Guest",
      "network_vlan": "40",
      "network": "192.168.40.0/24",
      "network_subnet": null,
      "network_gateway": "192.168.40.1",
      "network_primary_dns": "1.1.1.1",
      "network_secondary_dns": "9.9.9.9",
      "network_dhcp_range": "192.168.40.20 - 192.168.40.200",
      "network_notes": "Client isolation is on. Password is rotated at each quarterly visit.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:30:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-13 09:45:00",
      "network_location_id": "1",
      "network_vendor_id": "0",
      "network_client_id": "1",
      "tags": []
    },
    {
      "network_id": "3",
      "network_name": "Server VLAN",
      "network_description": "Hypervisors, storage and management interfaces",
      "network_type": "Servers",
      "network_vlan": "20",
      "network": "192.168.20.0/24",
      "network_subnet": null,
      "network_gateway": "192.168.20.1",
      "network_primary_dns": "192.168.20.1",
      "network_secondary_dns": "1.1.1.1",
      "network_dhcp_range": "Static addressing only",
      "network_notes": "No DHCP. Every address here is recorded against the asset.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:30:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-13 09:45:00",
      "network_location_id": "1",
      "network_vendor_id": "0",
      "network_client_id": "1",
      "tags": []
    },
    {
      "network_id": "4",
      "network_name": "Internet - Keystone Business Fiber",
      "network_description": "Primary internet circuit and failover",
      "network_type": "WAN",
      "network_vlan": null,
      "network": "203.0.113.0/29",
      "network_subnet": null,
      "network_gateway": "203.0.113.1",
      "network_primary_dns": "1.1.1.1",
      "network_secondary_dns": "8.8.8.8",
      "network_dhcp_range": "",
      "network_notes": "Five usable static addresses. The first is the provider's router; the firewall WAN has the next one. Call the provider with the account number before touching the router.",
      "network_favorite": "0",
      "network_created_at": "2024-12-06 14:20:00",
      "network_updated_at": null,
      "network_archived_at": null,
      "network_accessed_at": "2026-12-13 10:05:00",
      "network_location_id": "1",
      "network_vendor_id": "13",
      "network_client_id": "1",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a network

Needs: Modify on Support

Adds a network to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `network_name` | text, required | Its name |
| `network` | text, required | The network and its size, such as `192.168.30.0/24` |
| `network_vlan` | number | VLAN number |
| `network_gateway` | text | Its gateway |
| `network_primary_dns` | text | Its first DNS server |
| `network_secondary_dns` | text | Its second DNS server |
| `network_dhcp_range` | text | Such as `192.168.30.100-192.168.30.200` |
| `network_location_id` | id | One of the client's [locations](/api/locations) |
| `network_description` | long text | What it is for |
| `network_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "client_id": 1,
  "network_name": "Imaging",
  "network": "192.168.30.0/24",
  "network_vlan": 30,
  "network_gateway": "192.168.30.1",
  "network_dhcp_range": "192.168.30.100-192.168.30.200",
  "network_location_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 71
    }
  ]
}
```

## POST update.php - Update a network

Needs: Modify on Support

Changes a network. Only active networks can be changed.

| Field | Type | Notes |
|---|---|---|
| `network_id` | id, required | The network |
| `client_id` | id, required | The network's client |
| `network_name` | text | Its name |
| `network` | text | The network and its size, such as `192.168.30.0/24` |
| `network_vlan` | number | VLAN number |
| `network_gateway` | text | Its gateway |
| `network_primary_dns` | text | Its first DNS server |
| `network_secondary_dns` | text | Its second DNS server |
| `network_dhcp_range` | text | Such as `192.168.30.100-192.168.30.200` |
| `network_location_id` | id | One of the client's [locations](/api/locations) |
| `network_description` | long text | What it is for |
| `network_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "network_id": 2,
  "client_id": 1,
  "network_description": "Visitors and phones"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a network

Needs: Modify on Support

Archives a network.

| Field | Type | Notes |
|---|---|---|
| `network_id` | id, required | The network |
| `client_id` | id, required | The network's client |

### Example: Example

```request
{
  "network_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a network

Needs: Modify on Support

Brings an archived network back.

| Field | Type | Notes |
|---|---|---|
| `network_id` | id, required | The network |
| `client_id` | id, required | The network's client |

### Example: Example

```request
{
  "network_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a network

Needs: Full on Support

Deletes an archived network for good. The network interfaces on it stay, on no network. It has to be [archived](/api/networks/archive) first.

| Field | Type | Notes |
|---|---|---|
| `network_id` | id, required | The network |
| `client_id` | id, required | The network's client |

### Example: Example

```request
{
  "network_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
