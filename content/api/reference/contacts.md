---
title: Contacts
description: The people at your clients.
---

## GET read.php - List contacts

Needs: Read on Clients

Lists contacts, or finds one by their id, email or phone number - for a phone system looking up who is calling, say.

| Parameter | Type | Notes |
|---|---|---|
| `contact_id` | id | Just this contact |
| `contact_email` | text | Contacts with exactly this email address, as their email or their alternate email |
| `contact_phone_or_mobile` | text | The first contact with this phone or mobile number. ITFlow keeps numbers as digits only, so send digits only, such as `4125550101`. |
| `client_id` | id | Just this client's contacts |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The list includes archived contacts.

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
  "total": 80,
  "data": [
    {
      "contact_id": "1",
      "contact_name": "Marla Whitfield",
      "contact_title": "Practice Owner",
      "contact_email": "mwhitfield@ravenwooddental.example",
      "contact_email_alt": null,
      "contact_email_bounced_at": null,
      "contact_email_bounce": null,
      "contact_unsubscribed_at": null,
      "contact_phone_country_code": "1",
      "contact_phone": "4125550100",
      "contact_extension": "100",
      "contact_mobile_country_code": "1",
      "contact_mobile": "4125550100",
      "contact_photo": null,
      "contact_pin": "5762",
      "contact_notes": "Signs off spend. Prefers a phone call over email.",
      "contact_primary": "1",
      "contact_important": "1",
      "contact_billing": "1",
      "contact_technical": "0",
      "contact_ticket_emails": "all",
      "contact_company_ticket_emails": "none",
      "contact_sms_opt_in": "0",
      "contact_sms_opt_in_at": null,
      "contact_sms_opt_in_by": null,
      "contact_created_at": "2024-12-03 10:05:00",
      "contact_updated_at": "2026-12-23 17:38:07",
      "contact_archived_at": null,
      "contact_accessed_at": "2026-12-13 14:30:00",
      "contact_user_id": "0",
      "contact_department": "Management",
      "contact_client_id": "1",
      "tags": [],
      "contact_location_ids": [
        1
      ]
    },
    {
      "contact_id": "2",
      "contact_name": "Dana Prescott",
      "contact_title": "Office Manager",
      "contact_email": "dprescott@ravenwooddental.example",
      "contact_email_alt": null,
      "contact_email_bounced_at": null,
      "contact_email_bounce": null,
      "contact_unsubscribed_at": null,
      "contact_phone_country_code": "1",
      "contact_phone": "4125550100",
      "contact_extension": "107",
      "contact_mobile_country_code": "1",
      "contact_mobile": "4125550101",
      "contact_photo": null,
      "contact_pin": "9766",
      "contact_notes": "Day to day contact for scheduling and invoices.",
      "contact_primary": "0",
      "contact_important": "1",
      "contact_billing": "1",
      "contact_technical": "0",
      "contact_ticket_emails": "all",
      "contact_company_ticket_emails": "none",
      "contact_sms_opt_in": "0",
      "contact_sms_opt_in_at": null,
      "contact_sms_opt_in_by": null,
      "contact_created_at": "2024-12-04 10:05:00",
      "contact_updated_at": "2026-12-23 17:38:07",
      "contact_archived_at": null,
      "contact_accessed_at": "2026-12-12 14:30:00",
      "contact_user_id": "0",
      "contact_department": "Administration",
      "contact_client_id": "1",
      "tags": [],
      "contact_location_ids": [
        1
      ]
    }
  ]
}
```

### Example: Find by email

```request
{
  "contact_email": "dprescott@ravenwooddental.example"
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "contact_id": "2",
      "contact_name": "Dana Prescott",
      "contact_title": "Office Manager",
      "contact_email": "dprescott@ravenwooddental.example",
      "contact_email_alt": null,
      "contact_email_bounced_at": null,
      "contact_email_bounce": null,
      "contact_unsubscribed_at": null,
      "contact_phone_country_code": "1",
      "contact_phone": "4125550100",
      "contact_extension": "107",
      "contact_mobile_country_code": "1",
      "contact_mobile": "4125550101",
      "contact_photo": null,
      "contact_pin": "9766",
      "contact_notes": "Day to day contact for scheduling and invoices.",
      "contact_primary": "0",
      "contact_important": "1",
      "contact_billing": "1",
      "contact_technical": "0",
      "contact_ticket_emails": "all",
      "contact_company_ticket_emails": "none",
      "contact_sms_opt_in": "0",
      "contact_sms_opt_in_at": null,
      "contact_sms_opt_in_by": null,
      "contact_created_at": "2024-12-04 10:05:00",
      "contact_updated_at": "2026-12-23 17:38:07",
      "contact_archived_at": null,
      "contact_accessed_at": "2026-12-12 14:30:00",
      "contact_user_id": "0",
      "contact_department": "Administration",
      "contact_client_id": "1",
      "tags": [],
      "contact_location_ids": [
        1
      ]
    }
  ]
}
```

### Example: Find by phone

```request
{
  "contact_phone_or_mobile": "4125550100"
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "contact_id": "1",
      "contact_name": "Marla Whitfield",
      "contact_title": "Practice Owner",
      "contact_email": "mwhitfield@ravenwooddental.example",
      "contact_email_alt": null,
      "contact_email_bounced_at": null,
      "contact_email_bounce": null,
      "contact_unsubscribed_at": null,
      "contact_phone_country_code": "1",
      "contact_phone": "4125550100",
      "contact_extension": "100",
      "contact_mobile_country_code": "1",
      "contact_mobile": "4125550100",
      "contact_photo": null,
      "contact_pin": "5762",
      "contact_notes": "Signs off spend. Prefers a phone call over email.",
      "contact_primary": "1",
      "contact_important": "1",
      "contact_billing": "1",
      "contact_technical": "0",
      "contact_ticket_emails": "all",
      "contact_company_ticket_emails": "none",
      "contact_sms_opt_in": "0",
      "contact_sms_opt_in_at": null,
      "contact_sms_opt_in_by": null,
      "contact_created_at": "2024-12-03 10:05:00",
      "contact_updated_at": "2026-12-23 17:38:07",
      "contact_archived_at": null,
      "contact_accessed_at": "2026-12-13 14:30:00",
      "contact_user_id": "0",
      "contact_department": "Management",
      "contact_client_id": "1",
      "tags": [],
      "contact_location_ids": [
        1
      ]
    }
  ]
}
```

## POST create.php - Create a contact

Needs: Modify on Clients

Adds a contact to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `contact_name` | text, required | Their name |
| `contact_email` | text, required | Unique within the client - nobody there has it as their email or alternate email |
| `contact_email_alt` | text | Their [alternate email](/clients/contacts#alternate-email): email from it is theirs, and nothing is sent to it. Left out when it isn't an email address or is the same as `contact_email`; send it empty to take it away |
| `contact_title` | text | Their job title |
| `contact_department` | text | Their department |
| `contact_phone` | text | Their phone number. Digits are kept, anything else is taken out. Sent with its dial code in front - `+353 87 679 9972` or `00353 87 679 9972` - it's kept as the number, with that dial code as its country code. |
| `contact_extension` | text | Their extension |
| `contact_mobile` | text | Their mobile number, as `contact_phone` |
| `contact_phone_country_code` | text | The phone's dial code, as digits - `1` for North America, `353` for Ireland - so it's shown and dialled in that country's format. Left out, it's the one the number was sent with, or on an update the one it had. |
| `contact_mobile_country_code` | text | The mobile's dial code, as `contact_phone_country_code` |
| `contact_location_ids` | ids | The client's [locations](/api/locations) they work at - one, or each site they cover - as an array or ids separated by commas, such as `"1,2"`. Another client's are left out. |
| `contact_primary` | yes or no | Makes them the client's primary contact, instead of whoever was |
| `contact_important` | yes or no | An important contact |
| `contact_billing` | yes or no | A billing contact |
| `contact_technical` | yes or no | A technical contact |
| `contact_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "client_id": 1,
  "contact_name": "Janelle Ortiz",
  "contact_email": "jortiz@ravenwooddental.example",
  "contact_title": "Office Manager",
  "contact_mobile": "412-555-0144",
  "contact_location_ids": [
    2
  ],
  "contact_billing": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 81
    }
  ]
}
```

## POST update.php - Update a contact

Needs: Modify on Clients

Changes a contact. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `contact_id` | id, required | The contact |
| `client_id` | id, required | The contact's client |
| `contact_name` | text | Their name |
| `contact_email` | text | Unique within the client - nobody there has it as their email or alternate email |
| `contact_email_alt` | text | Their [alternate email](/clients/contacts#alternate-email): email from it is theirs, and nothing is sent to it. Left out when it isn't an email address or is the same as `contact_email`; send it empty to take it away |
| `contact_title` | text | Their job title |
| `contact_department` | text | Their department |
| `contact_phone` | text | Their phone number. Digits are kept, anything else is taken out. Sent with its dial code in front - `+353 87 679 9972` or `00353 87 679 9972` - it's kept as the number, with that dial code as its country code. |
| `contact_extension` | text | Their extension |
| `contact_mobile` | text | Their mobile number, as `contact_phone` |
| `contact_phone_country_code` | text | The phone's dial code, as digits - `1` for North America, `353` for Ireland - so it's shown and dialled in that country's format. Left out, it's the one the number was sent with, or on an update the one it had. |
| `contact_mobile_country_code` | text | The mobile's dial code, as `contact_phone_country_code` |
| `contact_location_ids` | ids | The client's [locations](/api/locations) they work at - one, or each site they cover - as an array or ids separated by commas, such as `"1,2"`. Another client's are left out. |
| `contact_primary` | yes or no | Makes them the client's primary contact, instead of whoever was |
| `contact_important` | yes or no | An important contact |
| `contact_billing` | yes or no | A billing contact |
| `contact_technical` | yes or no | A technical contact |
| `contact_notes` | long text | Anything worth knowing |

`contact_location_ids` is the whole list: those sent are where they work and the rest are taken off, an empty one takes them off every site, and left out, where they work stays as it is.

### Example: Example

```request
{
  "contact_id": 2,
  "client_id": 1,
  "contact_title": "Practice Manager"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a contact

Needs: Modify on Clients

Archives a contact. Their client portal sign-in is archived with them, and they lose their billing, technical and important roles.

| Field | Type | Notes |
|---|---|---|
| `contact_id` | id, required | The contact |
| `client_id` | id, required | The contact's client |

### Example: Example

```request
{
  "contact_id": 3,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a contact

Needs: Modify on Clients

Brings an archived contact back.

| Field | Type | Notes |
|---|---|---|
| `contact_id` | id, required | The contact |
| `client_id` | id, required | The contact's client |

### Example: Example

```request
{
  "contact_id": 3,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a contact

Needs: Full on Clients

Deletes an archived contact for good. It has to be [archived](/api/contacts/archive) first.

| Field | Type | Notes |
|---|---|---|
| `contact_id` | id, required | The contact |
| `client_id` | id, required | The contact's client |

### Example: Example

```request
{
  "contact_id": 3,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
