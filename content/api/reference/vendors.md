---
title: Vendors
description: Your suppliers, and your clients'.
---

A vendor belongs to a client - a supplier of theirs - or to no client, as one of your own suppliers. Your [own company's client record](/clients/clients#your-company) has no vendors of its own: its `client_id` means your own vendors here, as `0` does.

## GET read.php - List vendors

Needs: Read on Clients

Lists vendors, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `vendor_id` | id | Just this vendor |
| `client_id` | id | Just this client's vendors. `0` for your own. |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Archived vendors are left out.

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
  "total": 42,
  "data": [
    {
      "vendor_id": "1",
      "vendor_name": "Ridgeline Technology Distribution",
      "vendor_description": "Hardware distribution - workstations, servers and networking",
      "vendor_phone_country_code": "1",
      "vendor_phone": "888-555-0110",
      "vendor_extension": "274",
      "vendor_email": "accounts@ridgelinedist.example",
      "vendor_website": "https://www.ridgelinedist.example",
      "vendor_status_page": null,
      "vendor_portal": null,
      "vendor_hours": "Mon-Fri 8:00 - 18:00",
      "vendor_sla": "Next business day shipping",
      "vendor_code": "RTD-4471",
      "vendor_account_number": "RTD-4471",
      "vendor_notes": "Organization supplier. Purchase orders are raised against this account and reconciled at month end.",
      "vendor_favorite": "0",
      "vendor_created_at": "2024-12-02 09:00:00",
      "vendor_updated_at": null,
      "vendor_archived_at": null,
      "vendor_accessed_at": null,
      "vendor_client_id": "0",
      "vendor_template_id": "0",
      "tags": []
    },
    {
      "vendor_id": "2",
      "vendor_name": "Netgate",
      "vendor_description": "pfSense Plus appliances and support subscriptions",
      "vendor_phone_country_code": "1",
      "vendor_phone": "512-555-0182",
      "vendor_extension": "250",
      "vendor_email": "accounts@netgate.example",
      "vendor_website": "https://www.netgate.example",
      "vendor_status_page": null,
      "vendor_portal": null,
      "vendor_hours": "Mon-Fri 8:00 - 18:00",
      "vendor_sla": "Business hours support",
      "vendor_code": "NG-90233",
      "vendor_account_number": "NG-90233",
      "vendor_notes": "Organization supplier. Purchase orders are raised against this account and reconciled at month end.",
      "vendor_favorite": "0",
      "vendor_created_at": "2024-12-02 09:00:00",
      "vendor_updated_at": null,
      "vendor_archived_at": null,
      "vendor_accessed_at": null,
      "vendor_client_id": "0",
      "vendor_template_id": "0",
      "tags": []
    }
  ]
}
```

### Example: Your own

```request
{
  "client_id": 0,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 13,
  "data": [
    {
      "vendor_id": "1",
      "vendor_name": "Ridgeline Technology Distribution",
      "vendor_description": "Hardware distribution - workstations, servers and networking",
      "vendor_phone_country_code": "1",
      "vendor_phone": "888-555-0110",
      "vendor_extension": "274",
      "vendor_email": "accounts@ridgelinedist.example",
      "vendor_website": "https://www.ridgelinedist.example",
      "vendor_status_page": null,
      "vendor_portal": null,
      "vendor_hours": "Mon-Fri 8:00 - 18:00",
      "vendor_sla": "Next business day shipping",
      "vendor_code": "RTD-4471",
      "vendor_account_number": "RTD-4471",
      "vendor_notes": "Organization supplier. Purchase orders are raised against this account and reconciled at month end.",
      "vendor_favorite": "0",
      "vendor_created_at": "2024-12-02 09:00:00",
      "vendor_updated_at": null,
      "vendor_archived_at": null,
      "vendor_accessed_at": null,
      "vendor_client_id": "0",
      "vendor_template_id": "0",
      "tags": []
    },
    {
      "vendor_id": "2",
      "vendor_name": "Netgate",
      "vendor_description": "pfSense Plus appliances and support subscriptions",
      "vendor_phone_country_code": "1",
      "vendor_phone": "512-555-0182",
      "vendor_extension": "250",
      "vendor_email": "accounts@netgate.example",
      "vendor_website": "https://www.netgate.example",
      "vendor_status_page": null,
      "vendor_portal": null,
      "vendor_hours": "Mon-Fri 8:00 - 18:00",
      "vendor_sla": "Business hours support",
      "vendor_code": "NG-90233",
      "vendor_account_number": "NG-90233",
      "vendor_notes": "Organization supplier. Purchase orders are raised against this account and reconciled at month end.",
      "vendor_favorite": "0",
      "vendor_created_at": "2024-12-02 09:00:00",
      "vendor_updated_at": null,
      "vendor_archived_at": null,
      "vendor_accessed_at": null,
      "vendor_client_id": "0",
      "vendor_template_id": "0",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a vendor

Needs: Modify on Clients

Adds a vendor.

| Field | Type | Notes |
|---|---|---|
| `vendor_name` | text, required | Its name |
| `client_id` | id | The client it's a vendor of. Leave it out for one of your own. |
| `vendor_description` | text | What you get from them |
| `vendor_phone_country_code` | text | The phone's dial code, as digits - `1` for North America |
| `vendor_phone` | text | Their main phone number. Only the digits are kept. |
| `vendor_extension` | text | Their extension |
| `vendor_email` | text | Their main email |
| `vendor_website` | text | Their website. `https://` is taken off. |
| `vendor_status_page` | text | Where they post outages. `https://` is taken off. |
| `vendor_portal` | text | Where you sign in to raise a case. `https://` is taken off. |
| `vendor_account_number` | text | Your account number with them |
| `vendor_code` | text | Any PIN or code they ask for |
| `vendor_hours` | text | Their support hours |
| `vendor_sla` | text | How fast they answer |
| `vendor_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "vendor_name": "Allegheny Copier Services",
  "client_id": 1,
  "vendor_description": "Copier lease and service",
  "vendor_phone": "412-555-0170",
  "vendor_account_number": "ACS-20418"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 43
    }
  ]
}
```

## POST update.php - Update a vendor

Needs: Modify on Clients

Changes a vendor. Only what you send changes, and an archived one has to be brought back first.

| Field | Type | Notes |
|---|---|---|
| `vendor_id` | id, required | The vendor |
| `client_id` | id | The vendor's client. Leave it out for one of your own. |
| `vendor_name` | text | Its name |
| `vendor_description` | text | What you get from them |
| `vendor_phone_country_code` | text | The phone's dial code, as digits - `1` for North America |
| `vendor_phone` | text | Their main phone number. Only the digits are kept. |
| `vendor_extension` | text | Their extension |
| `vendor_email` | text | Their main email |
| `vendor_website` | text | Their website. `https://` is taken off. |
| `vendor_status_page` | text | Where they post outages. `https://` is taken off. |
| `vendor_portal` | text | Where you sign in to raise a case. `https://` is taken off. |
| `vendor_account_number` | text | Your account number with them |
| `vendor_code` | text | Any PIN or code they ask for |
| `vendor_hours` | text | Their support hours |
| `vendor_sla` | text | How fast they answer |
| `vendor_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "vendor_id": 2,
  "client_id": 0,
  "vendor_hours": "24/7"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a vendor

Needs: Modify on Clients

Archives a vendor.

| Field | Type | Notes |
|---|---|---|
| `vendor_id` | id, required | The vendor |
| `client_id` | id | The vendor's client. Leave it out for one of your own. |

### Example: Example

```request
{
  "vendor_id": 42,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a vendor

Needs: Modify on Clients

Brings an archived vendor back.

| Field | Type | Notes |
|---|---|---|
| `vendor_id` | id, required | The vendor |
| `client_id` | id | The vendor's client. Leave it out for one of your own. |

### Example: Example

```request
{
  "vendor_id": 42,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a vendor

Needs: Full on Clients

Deletes an archived vendor for good. One with expenses or recurring expenses booked to it, or a payment provider's fees, can't be deleted - it stays archived. Its tickets, licenses, assets and domains stay, with no vendor, and its contacts go with it. It has to be [archived](/api/vendors/archive) first.

| Field | Type | Notes |
|---|---|---|
| `vendor_id` | id, required | The vendor |
| `client_id` | id | The vendor's client. Leave it out for one of your own. |

### Example: Example

```request
{
  "vendor_id": 42,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
