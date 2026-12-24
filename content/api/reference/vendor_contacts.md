---
title: Vendor contacts
description: The people at a vendor, such as the account manager and support engineers.
---

A client's vendor's contacts need **Clients** on the key's role, and your own vendors' need **Vendors**.

## GET read.php - List vendor contacts

Needs: Read on Clients, or on Vendors for one of your own vendors

Lists a vendor's contacts, or gets one. The main contact comes first, then the rest by name.

| Parameter | Type | Notes |
|---|---|---|
| `vendor_id` | id | This vendor's contacts |
| `vendor_contact_id` | id | Just this contact |
| `client_id` | id | The vendor's client, or `0` for one of your own |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A vendor's

```request
{
  "vendor_id": 2
}
```

```response 200
{
  "success": "True",
  "count": 3,
  "data": [
    {
      "vendor_contact_id": "2",
      "vendor_contact_name": "Dana Whitlock",
      "vendor_contact_title": "Account manager",
      "vendor_contact_phone_country_code": "1",
      "vendor_contact_phone": "5125550119",
      "vendor_contact_extension": "",
      "vendor_contact_mobile_country_code": null,
      "vendor_contact_mobile": null,
      "vendor_contact_email": "dana.whitlock@netgate.example",
      "vendor_contact_primary": "1",
      "vendor_contact_created_at": "2026-12-13 14:59:10",
      "vendor_contact_updated_at": null,
      "vendor_contact_vendor_id": "2"
    },
    {
      "vendor_contact_id": "58",
      "vendor_contact_name": "Dana Whitlock",
      "vendor_contact_title": "Account manager",
      "vendor_contact_phone_country_code": "",
      "vendor_contact_phone": "5125550119",
      "vendor_contact_extension": "",
      "vendor_contact_mobile_country_code": "",
      "vendor_contact_mobile": "",
      "vendor_contact_email": "dana.whitlock@netgate.example",
      "vendor_contact_primary": "0",
      "vendor_contact_created_at": "2026-12-23 12:38:07",
      "vendor_contact_updated_at": null,
      "vendor_contact_vendor_id": "2"
    },
    {
      "vendor_contact_id": "57",
      "vendor_contact_name": "Support desk",
      "vendor_contact_title": "Support",
      "vendor_contact_phone_country_code": "",
      "vendor_contact_phone": "",
      "vendor_contact_extension": "",
      "vendor_contact_mobile_country_code": "",
      "vendor_contact_mobile": "",
      "vendor_contact_email": "support@netgate.example",
      "vendor_contact_primary": "0",
      "vendor_contact_created_at": "2026-12-23 12:38:07",
      "vendor_contact_updated_at": null,
      "vendor_contact_vendor_id": "2"
    }
  ]
}
```

## POST create.php - Create a vendor contact

Needs: Modify on Clients, or on Vendors for one of your own vendors

Adds a contact to a vendor.

| Field | Type | Notes |
|---|---|---|
| `vendor_id` | id, required | The vendor |
| `client_id` | id | The vendor's client, or `0` for one of your own. Needed when the key's agent can see only some clients. |
| `vendor_contact_name` | text, required | Their name |
| `vendor_contact_title` | text | Such as Account manager, Support engineer or Billing |
| `vendor_contact_phone_country_code` | text | The phone's dial code, as digits |
| `vendor_contact_phone` | text | Their direct line. Only the digits are kept. |
| `vendor_contact_extension` | text | Their extension |
| `vendor_contact_mobile_country_code` | text | The mobile's dial code, as digits |
| `vendor_contact_mobile` | text | Their mobile. Only the digits are kept. |
| `vendor_contact_email` | text | Their email |
| `vendor_contact_primary` | yes or no | `1` makes them the vendor's main contact. A vendor's first contact is its main contact anyway. |

### Example: Example

```request
{
  "vendor_id": 2,
  "client_id": 0,
  "vendor_contact_name": "Dana Whitlock",
  "vendor_contact_title": "Account manager",
  "vendor_contact_phone": "512-555-0119",
  "vendor_contact_email": "dana.whitlock@netgate.example"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 59
    }
  ]
}
```

## POST update.php - Update a vendor contact

Needs: Modify on Clients, or on Vendors for one of your own vendors

Changes a contact at a vendor. Only what you send changes. To change the main contact, make someone else it.

| Field | Type | Notes |
|---|---|---|
| `vendor_contact_id` | id, required | The contact |
| `client_id` | id | The vendor's client, or `0` for one of your own. Needed when the key's agent can see only some clients. |
| `vendor_contact_name` | text | Their name |
| `vendor_contact_title` | text | Such as Account manager, Support engineer or Billing |
| `vendor_contact_phone_country_code` | text | The phone's dial code, as digits |
| `vendor_contact_phone` | text | Their direct line. Only the digits are kept. |
| `vendor_contact_extension` | text | Their extension |
| `vendor_contact_mobile_country_code` | text | The mobile's dial code, as digits |
| `vendor_contact_mobile` | text | Their mobile. Only the digits are kept. |
| `vendor_contact_email` | text | Their email |
| `vendor_contact_primary` | yes or no | `1` makes them the vendor's main contact. A vendor's first contact is its main contact anyway. |

### Example: Example

```request
{
  "vendor_contact_id": 58,
  "client_id": 0,
  "vendor_contact_title": "Partner manager"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a vendor contact

Needs: Modify on Clients, or on Vendors for one of your own vendors

Takes a contact off a vendor. When the main contact is deleted, the earliest added of the rest becomes it.

| Field | Type | Notes |
|---|---|---|
| `vendor_contact_id` | id, required | The contact |
| `client_id` | id | The vendor's client, or `0` for one of your own. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "vendor_contact_id": 58,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
