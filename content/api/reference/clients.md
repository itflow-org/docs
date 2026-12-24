---
title: Clients
description: The companies you look after, and your own.
---

A client's contacts, locations, assets, tickets and invoices each have endpoints of their own, and name the client in `client_id`.

## GET read.php - List clients

Needs: Read on Clients

Lists clients, or finds one by its id or its name.

| Parameter | Type | Notes |
|---|---|---|
| `client_id` | id | Just this client |
| `client_name` | text | Clients with exactly this name. Every match is returned, without paging. |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The list includes archived clients.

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
  "total": 21,
  "data": [
    {
      "client_id": "1",
      "client_lead": "0",
      "client_name": "Ravenwood Dental Group",
      "client_type": "Healthcare",
      "client_website": "https://www.ravenwooddental.example",
      "client_referral": "Client",
      "client_currency_code": "USD",
      "client_reminders": "1",
      "client_portal_signup": "0",
      "client_tax_id_number": "82-AECA461",
      "client_default_tax_id": "2",
      "client_tax_exempt": "0",
      "client_tax_exempt_number": null,
      "client_tax_exempt_expires": null,
      "client_card_fee_exempt": "0",
      "client_abbreviation": "RDG",
      "client_notes": "Two practices sharing one patient system. Anything touching the imaging server has to be out of clinic hours.",
      "client_favorite": "1",
      "client_created_at": "2024-12-01 09:14:00",
      "client_updated_at": "2026-12-19 15:55:39",
      "client_archived_at": null,
      "client_accessed_at": "2026-12-19 15:55:39",
      "tags": [
        {
          "tag_id": 3,
          "tag_name": "Healthcare",
          "tag_description": null,
          "tag_kind": "client",
          "tag_type": 1,
          "tag_color": "#0891b2",
          "tag_icon": "tag",
          "tag_archived_at": null
        }
      ]
    },
    {
      "client_id": "2",
      "client_lead": "0",
      "client_name": "Kestrel Precision Manufacturing",
      "client_type": "Manufacturing",
      "client_website": "https://www.kestrelprecision.example",
      "client_referral": "Networking Group",
      "client_currency_code": "USD",
      "client_reminders": "1",
      "client_portal_signup": "0",
      "client_tax_id_number": "82-B4B1AD9",
      "client_default_tax_id": "1",
      "client_tax_exempt": "0",
      "client_tax_exempt_number": null,
      "client_tax_exempt_expires": null,
      "client_card_fee_exempt": "0",
      "client_abbreviation": "KPM",
      "client_notes": "Shop floor runs two shifts. Anything touching the ERP waits for the Sunday window.",
      "client_favorite": "1",
      "client_created_at": "2024-12-01 09:14:00",
      "client_updated_at": null,
      "client_archived_at": null,
      "client_accessed_at": "2026-12-12 11:20:00",
      "tags": []
    }
  ]
}
```

### Example: Find by name

```request
{
  "client_name": "Ravenwood Dental Group"
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "client_id": "1",
      "client_lead": "0",
      "client_name": "Ravenwood Dental Group",
      "client_type": "Healthcare",
      "client_website": "https://www.ravenwooddental.example",
      "client_referral": "Client",
      "client_currency_code": "USD",
      "client_reminders": "1",
      "client_portal_signup": "0",
      "client_tax_id_number": "82-AECA461",
      "client_default_tax_id": "2",
      "client_tax_exempt": "0",
      "client_tax_exempt_number": null,
      "client_tax_exempt_expires": null,
      "client_card_fee_exempt": "0",
      "client_abbreviation": "RDG",
      "client_notes": "Two practices sharing one patient system. Anything touching the imaging server has to be out of clinic hours.",
      "client_favorite": "1",
      "client_created_at": "2024-12-01 09:14:00",
      "client_updated_at": "2026-12-19 15:55:39",
      "client_archived_at": null,
      "client_accessed_at": "2026-12-19 15:55:39",
      "tags": [
        {
          "tag_id": 3,
          "tag_name": "Healthcare",
          "tag_description": null,
          "tag_kind": "client",
          "tag_type": 1,
          "tag_color": "#0891b2",
          "tag_icon": "tag",
          "tag_archived_at": null
        }
      ]
    }
  ]
}
```

## POST create.php - Create a client

Needs: Modify on Clients

Adds a client.

Don't send `client_id` - the new client gets one, returned as `insert_id`.

| Field | Type | Notes |
|---|---|---|
| `client_name` | text, required | Its name |
| `client_type` | text | Such as "Healthcare" |
| `client_website` | text | `https://` is taken off |
| `client_referral` | text | How they found you |
| `client_rate` | number | Their hourly rate, such as `145` - see below |
| `client_currency_code` | text | Such as `USD`. Set it. A client made without one has no currency. |
| `client_net_terms` | number | Days they have to pay an invoice - see below |
| `client_tax_id_number` | text | Their tax ID |
| `client_abbreviation` | text | Up to 6 characters |
| `client_lead` | yes or no | `1` for a lead, `0` for a client |
| `client_notes` | long text | Anything worth knowing |
| `client_default_tax_id` | id | The tax rate for their invoices - a [tax](/api/taxes)'s `tax_id`, or `0` for your default |
| `client_tax_exempt` | yes or no | `1` if they're tax exempt |
| `client_tax_exempt_number` | text | Their exemption certificate's number |
| `client_tax_exempt_expires` | date | When their exemption certificate runs out |

A client has no rate or payment terms of its own - they come from its [contract](/billing/contracts#in-force), else your defaults. When `client_rate` or `client_net_terms` differs from your defaults, the new client is given a contract called **Standard terms** that sets it, and its id comes back as `contract_id`. Change the client's terms on its contracts after that - with neither sent, or both your defaults, no contract is made.

A client made through the API has no locations or contacts yet. Add them with [locations](/api/locations/create) and [contacts](/api/contacts/create).

### Example: Example

```request
{
  "client_name": "Allegheny Pet Hospital",
  "client_type": "Veterinary",
  "client_rate": 140,
  "client_currency_code": "USD",
  "client_net_terms": 30
}
```

```response 200
{
  "contract_id": 23,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 22
    }
  ]
}
```

## POST update.php - Update a client

Needs: Modify on Clients

Changes a client. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client to change |
| `client_name` | text | Its name |
| `client_type` | text | Such as "Healthcare" |
| `client_website` | text | `https://` is taken off |
| `client_referral` | text | How they found you |
| `client_currency_code` | text | Such as `USD`. Set it. A client made without one has no currency. |
| `client_tax_id_number` | text | Their tax ID |
| `client_abbreviation` | text | Up to 6 characters |
| `client_lead` | yes or no | `1` for a lead, `0` for a client |
| `client_notes` | long text | Anything worth knowing |
| `client_default_tax_id` | id | The tax rate for their invoices - a [tax](/api/taxes)'s `tax_id`, or `0` for your default |
| `client_tax_exempt` | yes or no | `1` if they're tax exempt |
| `client_tax_exempt_number` | text | Their exemption certificate's number |
| `client_tax_exempt_expires` | date | When their exemption certificate runs out |

A client's rate and payment terms are its [contract](/billing/contracts#in-force)'s, so `client_rate` and `client_net_terms` are left alone if you send them, and the answer says so in `not_kept`.

### Example: Example

```request
{
  "client_id": 20,
  "client_type": "Veterinary",
  "client_notes": "Two clinics, one front desk."
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a client

Needs: Modify on Clients

Archives a client. Its recurring invoices stop too. Your [own company's client record](/clients/clients#your-company) can't be archived, deleted or made a lead.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |

### Example: Example

```request
{
  "client_id": 21
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a client

Needs: Modify on Clients

Brings an archived client back.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |

### Example: Example

```request
{
  "client_id": 21
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a client

Needs: Full on Clients

Deletes an archived client and everything of theirs. It has to be [archived](/api/clients/archive) first.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |

> [!WARNING]
> Deleting a client deletes everything that was only theirs: contacts and their portal sign-ins, locations, assets, tickets and their replies, invoices, quotes and payments and their history, documents and their earlier versions, files, credentials, DNS records and the rest. Their expenses, purchasing lines, import rules, RMM devices, phone system domains and managed instances stay, with no client. It can't be undone. A client whose money has cleared on a reconciled bank statement can't be deleted, and nor can one whose tickets' time is on a [timesheet](/timesheets/approving) waiting for approval.

### Example: Example

```request
{
  "client_id": 21
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
