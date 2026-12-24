---
title: Assets
description: Your clients' devices, from laptops to firewalls.
---

## GET read.php - List assets

Needs: Read on Support

Lists assets, or finds one by its name, serial number, MAC address or link.

| Parameter | Type | Notes |
|---|---|---|
| `asset_id` | id | Just this asset |
| `asset_type` | text | Assets of this type, such as `Server` or `Firewall/Router` |
| `asset_name` | text | Assets with exactly this name |
| `asset_serial` | text | Assets with this serial number |
| `asset_mac` | text | The asset whose primary network interface has this MAC address, as ITFlow has it, such as `B0:4F:13:2A:9C:11` |
| `asset_uri` | text | Assets with this link |
| `asset_uri_2` | text | Assets with this link |
| `client_id` | id | Just this client's assets |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The list and `asset_mac` include each asset's primary network interface - its IP and MAC address and network. The other lookups return the asset alone. The list includes archived assets.

`asset_specs` is its [details](/api/assets/create#details).

### Devices in an RMM {#rmm}

`asset_rmm` lists its devices in your [RMM](/admin/rmm) providers - one for each provider that has it, the one most likely to matter first, and `[]` for an asset in none. Each has `provider_id` and `provider` (its name in ITFlow), `device_id` (its id in the RMM), `hostname`, `site`, `status` (`online`, `offline`, `overdue`, `removed` once the RMM no longer has it, or empty when it doesn't say), `last_seen_at`, `boot_at`, `logged_user`, `public_ip`, `local_ips`, `needs_reboot`, `patches_pending`, `checks_total`, `checks_failing`, `maintenance`, `agent_version`, `synced_at` (when the sync last brought it in) and `removed_at`. It is what the RMM said at the last sync, read only - the API doesn't change it.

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
  "total": 799,
  "data": [
    {
      "asset_id": "1",
      "asset_type": "Firewall/Router",
      "asset_name": "RDG-FW-01",
      "asset_description": "Edge firewall - site to site VPN, DNS filtering and inter VLAN rules",
      "asset_make": "Netgate",
      "asset_model": "6100 MAX",
      "asset_serial": "F687F5FEB2",
      "asset_os": "pfSense Plus 24.11",
      "asset_uri": "https://192.168.10.11",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-F5B0DF",
      "asset_purchase_date": "2026-01-08",
      "asset_warranty_expire": "2029-01-08",
      "asset_install_date": "2026-01-15",
      "asset_photo": null,
      "asset_physical_location": "Server room rack",
      "asset_notes": "Config backup is pulled nightly and kept with the client documentation. Do not push firmware without a scheduled window.",
      "asset_favorite": "1",
      "asset_created_at": "2026-01-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-12-12 09:30:00",
      "asset_vendor_id": "13",
      "asset_location_id": "1",
      "asset_client_id": "1",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "interface_id": "1",
      "interface_name": "LAN",
      "interface_description": "Management interface",
      "interface_type": "Ethernet",
      "interface_mac": "02:56:C0:D6:2E:2C",
      "interface_ip": "192.168.10.11",
      "interface_nat_ip": null,
      "interface_ipv6": null,
      "interface_vlans": null,
      "interface_notes": null,
      "interface_primary": "1",
      "interface_created_at": "2026-01-15 12:05:00",
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": "1",
      "interface_asset_id": "1",
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [],
      "asset_rmm": []
    },
    {
      "asset_id": "2",
      "asset_type": "Switch",
      "asset_name": "RDG-SW-01",
      "asset_description": "Access layer switch - PoE for handsets and access points",
      "asset_make": "Ubiquiti",
      "asset_model": "USW-Pro-24-PoE",
      "asset_serial": "34C88C5429",
      "asset_os": "UniFi Switch firmware 7.0",
      "asset_uri": "https://192.168.10.12",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-910209",
      "asset_purchase_date": "2025-12-08",
      "asset_warranty_expire": "2028-12-08",
      "asset_install_date": "2025-12-15",
      "asset_photo": null,
      "asset_physical_location": "Server room rack",
      "asset_notes": "Uplink is on the last port. Port map is in the site runbook.",
      "asset_favorite": "0",
      "asset_created_at": "2025-12-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-12-11 09:30:00",
      "asset_vendor_id": "13",
      "asset_location_id": "1",
      "asset_client_id": "1",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "interface_id": "2",
      "interface_name": "mgmt0",
      "interface_description": "Management interface",
      "interface_type": "Ethernet",
      "interface_mac": "02:78:BE:98:7A:04",
      "interface_ip": "192.168.10.12",
      "interface_nat_ip": null,
      "interface_ipv6": null,
      "interface_vlans": null,
      "interface_notes": null,
      "interface_primary": "1",
      "interface_created_at": "2025-12-15 12:05:00",
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": "1",
      "interface_asset_id": "2",
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [],
      "asset_rmm": []
    }
  ]
}
```

### Example: One asset

```request
{
  "asset_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "asset_id": "1",
      "asset_type": "Firewall/Router",
      "asset_name": "RDG-FW-01",
      "asset_description": "Edge firewall - site to site VPN, DNS filtering and inter VLAN rules",
      "asset_make": "Netgate",
      "asset_model": "6100 MAX",
      "asset_serial": "F687F5FEB2",
      "asset_os": "pfSense Plus 24.11",
      "asset_uri": "https://192.168.10.11",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-F5B0DF",
      "asset_purchase_date": "2026-01-08",
      "asset_warranty_expire": "2029-01-08",
      "asset_install_date": "2026-01-15",
      "asset_photo": null,
      "asset_physical_location": "Server room rack",
      "asset_notes": "Config backup is pulled nightly and kept with the client documentation. Do not push firmware without a scheduled window.",
      "asset_favorite": "1",
      "asset_created_at": "2026-01-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-12-12 09:30:00",
      "asset_vendor_id": "13",
      "asset_location_id": "1",
      "asset_client_id": "1",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [],
      "asset_rmm": []
    }
  ]
}
```

### Example: Find by serial

```request
{
  "asset_serial": "F687F5FEB2"
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "total": 1,
  "data": [
    {
      "asset_id": "1",
      "asset_type": "Firewall/Router",
      "asset_name": "RDG-FW-01",
      "asset_description": "Edge firewall - site to site VPN, DNS filtering and inter VLAN rules",
      "asset_make": "Netgate",
      "asset_model": "6100 MAX",
      "asset_serial": "F687F5FEB2",
      "asset_os": "pfSense Plus 24.11",
      "asset_uri": "https://192.168.10.11",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-F5B0DF",
      "asset_purchase_date": "2026-01-08",
      "asset_warranty_expire": "2029-01-08",
      "asset_install_date": "2026-01-15",
      "asset_photo": null,
      "asset_physical_location": "Server room rack",
      "asset_notes": "Config backup is pulled nightly and kept with the client documentation. Do not push firmware without a scheduled window.",
      "asset_favorite": "1",
      "asset_created_at": "2026-01-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-12-12 09:30:00",
      "asset_vendor_id": "13",
      "asset_location_id": "1",
      "asset_client_id": "1",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [],
      "asset_rmm": []
    }
  ]
}
```

### Example: Changed since

```request
{
  "changed_since": "2026-08-01",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 3,
  "data": [
    {
      "asset_id": "435",
      "asset_type": "Access Point",
      "asset_name": "CCR-AP-01",
      "asset_description": "Ceiling mounted wireless access point",
      "asset_make": "Ubiquiti",
      "asset_model": "U6-Pro",
      "asset_serial": "BACB134305",
      "asset_os": "UniFi AP firmware 6.6",
      "asset_uri": "https://192.168.10.15",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-916ECC",
      "asset_purchase_date": "2026-08-08",
      "asset_warranty_expire": "2029-08-08",
      "asset_install_date": "2026-08-15",
      "asset_photo": null,
      "asset_physical_location": "Ceiling - open office",
      "asset_notes": "",
      "asset_favorite": "0",
      "asset_created_at": "2026-08-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-11-29 09:30:00",
      "asset_vendor_id": "26",
      "asset_location_id": "15",
      "asset_client_id": "10",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "interface_id": "340",
      "interface_name": "mgmt0",
      "interface_description": "Management interface",
      "interface_type": "Ethernet",
      "interface_mac": "02:C6:C2:23:D1:01",
      "interface_ip": "192.168.10.15",
      "interface_nat_ip": null,
      "interface_ipv6": null,
      "interface_vlans": null,
      "interface_notes": null,
      "interface_primary": "1",
      "interface_created_at": "2026-08-15 12:05:00",
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": "34",
      "interface_asset_id": "435",
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [],
      "asset_rmm": []
    },
    {
      "asset_id": "442",
      "asset_type": "Laptop",
      "asset_name": "CCR-LT-01",
      "asset_description": "Mobile staff laptop",
      "asset_make": "Framework",
      "asset_model": "Laptop 13",
      "asset_serial": "0F2A8C5016",
      "asset_os": "Pop!_OS 22.04 LTS",
      "asset_uri": "",
      "asset_uri_2": null,
      "asset_uri_client": null,
      "asset_status": "Deployed",
      "asset_purchase_reference": "PO-2E0E00",
      "asset_purchase_date": "2026-08-08",
      "asset_warranty_expire": "2029-08-08",
      "asset_install_date": "2026-08-15",
      "asset_photo": null,
      "asset_physical_location": "Staff desk",
      "asset_notes": "",
      "asset_favorite": "0",
      "asset_created_at": "2026-08-15 12:00:00",
      "asset_updated_at": null,
      "asset_archived_at": null,
      "asset_accessed_at": "2026-12-12 09:30:00",
      "asset_vendor_id": "26",
      "asset_location_id": "15",
      "asset_client_id": "10",
      "asset_product_id": "0",
      "asset_invoice_id": "0",
      "asset_invoice_item_id": "0",
      "interface_id": null,
      "interface_name": null,
      "interface_description": null,
      "interface_type": null,
      "interface_mac": null,
      "interface_ip": null,
      "interface_nat_ip": null,
      "interface_ipv6": null,
      "interface_vlans": null,
      "interface_notes": null,
      "interface_primary": null,
      "interface_created_at": null,
      "interface_updated_at": null,
      "interface_archived_at": null,
      "interface_network_id": null,
      "interface_asset_id": null,
      "tags": [],
      "asset_specs": {},
      "asset_contact_ids": [
        37
      ],
      "asset_rmm": []
    }
  ]
}
```

## POST create.php - Create an asset

Needs: Modify on Support

Adds an asset to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `asset_name` | text, required | Its name |
| `asset_type` | text | `Laptop`, `Desktop`, `Server`, `NAS`, `Virtual Machine`, `Firewall/Router`, `Switch`, `Access Point`, `Modem/ONT`, `UPS`, `PDU`, `Printer`, `Phone`, `Mobile Phone`, `Tablet`, `Display`, `Camera`, `NVR/DVR` or `Other` - in any capitals, saved as written here |
| `asset_make` | text | Who makes it |
| `asset_model` | text | Its model |
| `asset_serial` | text | Its serial number |
| `asset_os` | text | Its operating system |
| `asset_description` | text | What it is, in a few words |
| `asset_status` | text | One of your asset statuses, such as `Deployed` - see [categories](/api/categories/read) |
| `asset_purchase_date` | date | When it was bought |
| `asset_warranty_expire` | date | When its warranty runs out |
| `asset_install_date` | date | When it was put in |
| `asset_uri` | text | A link to it, such as its management page |
| `asset_location_id` | id | One of the client's [locations](/api/locations) |
| `asset_contact_ids` | ids | The [contacts](/api/contacts) it is assigned to - everyone who uses it - as an array or ids separated by commas, such as `"4,7"`. Another client's are left out. |
| `asset_vendor_id` | id | A [vendor](/api/vendors) |
| `asset_ip` | text | Its primary network interface's IP address, or `DHCP` |
| `asset_mac` | text | Its primary network interface's MAC address |
| `asset_network_id` | id | The [network](/api/networks) its primary network interface is on |
| `asset_notes` | long text | Anything worth knowing |
| `asset_specs` | JSON | What only that kind of device has, as `{"key": "value"}` - see [Details](/api/assets/create#details) |
| `asset_uri_2` | text | A second link |

### Details {#details}

`asset_specs` holds what only that kind of device has, by key. Each type takes its own, and a key it doesn't have is left out. A value a detail can't take isn't kept either, and the answer says why in `asset_specs_not_kept`, such as `["PoE budget: a number from 0 to 100000 W"]`.

| Type | Keys |
|---|---|
| `Laptop`, `Desktop`, `Server` | `cpu`, `ram_gb`, `storage` |
| `Virtual Machine` | `vm_host` (the id or name of one of the client's servers or NAS units), `vcpus`, `ram_gb`, `storage` |
| `NAS` | `drive_bays`, `drives`, `raw_tb`, `usable_tb`, `raid`, `ports` |
| `Firewall/Router` | `ports`, `sfp_ports` |
| `Switch` | `ports`, `sfp_ports`, `poe_watts`, `managed` (`Managed`, `Smart` or `Unmanaged`) |
| `Access Point` | `wifi` (`Wi-Fi 4 (802.11n)`, `Wi-Fi 5 (802.11ac)`, `Wi-Fi 6 (802.11ax)`, `Wi-Fi 6E` or `Wi-Fi 7 (802.11be)`) |
| `Modem/ONT` | `circuit_id`, `isp_account`, `ports` |
| `UPS` | `va`, `watts`, `runtime_min`, `outlets`, `battery_installed`, `battery_replace` (dates, `YYYY-MM-DD`) |
| `PDU` | `pdu_type` (`Basic`, `Metered`, `Monitored` or `Switched`), `outlets`, `power_input` |
| `Printer` | `color` (`Color` or `Black and white`), `supplies` |
| `Phone` | `extension` |
| `Mobile Phone`, `Tablet` | `phone_number`, `carrier`, `imei` |
| `Display` | `size_in`, `resolution` |
| `Camera` | `resolution` |
| `NVR/DVR` | `channels`, `storage`, `ports` |

A type of your own from [Admin > Lists > Asset Types](/admin/asset-types) takes the keys picked for it, and its own details as `custom_` and a number, such as `custom_12` - read an asset of that type to see them.

`ports` and `sfp_ports` add the network interfaces the asset doesn't have yet when they are new or changed, as the asset form does - see [Details by type](/documentation/assets#details-by-type).

### Example: Example

```request
{
  "client_id": 1,
  "asset_name": "RDG-WS-14",
  "asset_type": "Desktop",
  "asset_make": "Dell",
  "asset_model": "OptiPlex 7020",
  "asset_serial": "H7Q2LM3",
  "asset_os": "Windows 11 Pro",
  "asset_status": "Deployed",
  "asset_location_id": 1,
  "asset_contact_ids": [
    4
  ],
  "asset_ip": "192.168.10.64",
  "asset_mac": "B0:4F:13:2A:9C:14",
  "asset_network_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 800
    }
  ]
}
```

## POST update.php - Update an asset

Needs: Modify on Support

Changes an asset. Only what you send changes - its primary IP address, MAC address and network included.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id, required | The asset's client |
| `asset_name` | text | Its name |
| `asset_type` | text | `Laptop`, `Desktop`, `Server`, `NAS`, `Virtual Machine`, `Firewall/Router`, `Switch`, `Access Point`, `Modem/ONT`, `UPS`, `PDU`, `Printer`, `Phone`, `Mobile Phone`, `Tablet`, `Display`, `Camera`, `NVR/DVR` or `Other` - in any capitals, saved as written here |
| `asset_make` | text | Who makes it |
| `asset_model` | text | Its model |
| `asset_serial` | text | Its serial number |
| `asset_os` | text | Its operating system |
| `asset_description` | text | What it is, in a few words |
| `asset_status` | text | One of your asset statuses, such as `Deployed` - see [categories](/api/categories/read) |
| `asset_purchase_date` | date | When it was bought |
| `asset_warranty_expire` | date | When its warranty runs out |
| `asset_install_date` | date | When it was put in |
| `asset_uri` | text | A link to it, such as its management page |
| `asset_location_id` | id | One of the client's [locations](/api/locations) |
| `asset_contact_ids` | ids | The [contacts](/api/contacts) it is assigned to - everyone who uses it - as an array or ids separated by commas, such as `"4,7"`. Another client's are left out. |
| `asset_vendor_id` | id | A [vendor](/api/vendors) |
| `asset_ip` | text | Its primary network interface's IP address, or `DHCP` |
| `asset_mac` | text | Its primary network interface's MAC address |
| `asset_network_id` | id | The [network](/api/networks) its primary network interface is on |
| `asset_notes` | long text | Anything worth knowing |
| `asset_specs` | JSON | What only that kind of device has, as `{"key": "value"}` - see [Details](/api/assets/create#details) |
| `asset_uri_2` | text | A second link |

`asset_contact_ids` is the whole list: those sent are assigned and the rest unassigned, an empty one unassigns everyone, and left out, who it's assigned to stays as it is.

`asset_specs` is laid over the [details](/api/assets/create#details) the asset has: send just the ones to change, and `""` to clear one. When `asset_type` changes, the asset keeps only the details its new type has.

### Example: Its status

```request
{
  "asset_id": 3,
  "client_id": 1,
  "asset_status": "In Stock"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

### Example: Its details

```request
{
  "asset_id": 2,
  "client_id": 1,
  "asset_specs": {
    "ports": 24,
    "sfp_ports": 2,
    "poe_watts": 400,
    "managed": "Managed"
  }
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive an asset

Needs: Modify on Support

Archives an asset. It goes in the asset's history.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id, required | The asset's client |

### Example: Example

```request
{
  "asset_id": 9,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive an asset

Needs: Modify on Support

Brings an archived asset back. It goes in the asset's history.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id, required | The asset's client |

### Example: Example

```request
{
  "asset_id": 9,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an asset

Needs: Full on Support

Deletes an asset for good. Its network interfaces go with it, and it comes out of its rack. Credentials linked to it stay with the client.

| Field | Type | Notes |
|---|---|---|
| `asset_id` | id, required | The asset |
| `client_id` | id, required | The asset's client |

### Example: Example

```request
{
  "asset_id": 9,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
