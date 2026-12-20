---
title: Clients and contacts
description: API reference for clients, contacts, locations and vendors - reading, creating, changing, archiving and deleting them.
---

These endpoints need the **Clients** area of the key's role. See [Keys and permissions](/api/permissions).

## Clients {#clients}

| Endpoint | Does |
|---|---|
| GET `clients/read.php` | Lists clients, or finds one by name |
| POST `clients/create.php` | Adds a client |
| POST `clients/update.php` | Changes a client |
| POST `clients/archive.php` | Archives a client |
| POST `clients/unarchive.php` | Brings an archived client back |
| POST `clients/delete.php` | Deletes an archived client and everything of theirs |

### Read {#clients-read}

| Parameter | Does |
|---|---|
| `client_id` | Just this client |
| `client_name` | Clients with exactly this name. Every match is returned, without paging. |
| `limit`, `offset` | [Paging](/api/requests#paging) |

The list includes archived clients.

```
curl -G https://itflow.example.com/api/v1/clients/read.php \
  -H "X-API-Key: YOUR_API_KEY" \
  --data-urlencode "client_name=Ravenwood Dental Group"
```

```json
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "client_id": "1",
      "client_name": "Ravenwood Dental Group",
      "client_type": "Healthcare",
      "client_website": "https://www.ravenwooddental.example",
      "client_currency_code": "USD",
      "client_abbreviation": "RDG",
      "client_archived_at": null,
      "tags": [ { "tag_id": 8, "tag_name": "Key Account", "tag_kind": "client", "tag_color": "#ffc107", "tag_icon": "star" } ]
    }
  ]
}
```

**Fields:** `client_id`, `client_name`, `client_type`, `client_website`, `client_referral`, `client_currency_code`, `client_reminders`, `client_tax_id_number`, `client_default_tax_id`, `client_tax_exempt`, `client_tax_exempt_number`, `client_tax_exempt_expires`, `client_abbreviation`, `client_lead`, `client_notes`, `client_favorite`, `client_created_at`, `client_updated_at`, `client_archived_at`, `client_accessed_at`, `tags`.

### Create {#clients-create}

Don't send `client_id` - the new client gets one, returned as `insert_id`.

| Field | Notes |
|---|---|
| `client_name` | Required |
| `client_type` | Such as "Healthcare" |
| `client_website` | `https://` is taken off |
| `client_referral` | How they found you |
| `client_rate` | Their hourly rate, such as `145` - see below |
| `client_currency_code` | Such as `USD`. Set it. A client made without one has no currency. |
| `client_net_terms` | Days they have to pay an invoice - see below |
| `client_tax_id_number` | Their tax ID |
| `client_abbreviation` | Up to 6 characters |
| `client_lead` | `1` for a lead, `0` for a client |
| `client_notes` | |
| `client_default_tax_id` | The tax rate for their invoices - a [tax](/api/billing#taxes)'s `tax_id`, or `0` for your default |
| `client_tax_exempt` | `1` if they're tax exempt |
| `client_tax_exempt_number`, `client_tax_exempt_expires` | Their exemption certificate's number and expiry date |

```
curl -X POST https://itflow.example.com/api/v1/clients/create.php \
  -H "X-API-Key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"client_name": "Allegheny Pet Hospital", "client_type": "Veterinary", "client_rate": 140, "client_net_terms": 30, "client_currency_code": "USD"}'
```

```json
{ "contract_id": 41, "success": "True", "count": "1", "data": [ { "insert_id": 27 } ] }
```

A client has no rate or payment terms of its own - they come from its [contract](/billing/contracts#in-force), else your defaults. When `client_rate` or `client_net_terms` differs from your defaults, the new client is given a contract called **Standard terms** that sets it, and its id comes back as `contract_id`. Change the client's terms on its contracts after that - with neither sent, or both your defaults, no contract is made.

A client made through the API has no locations or contacts yet. Add them with [locations](#locations-create) and [contacts](#contacts-create).

### Update, archive and unarchive {#clients-update}

Send `client_id` and any of the fields under [Create](#clients-create). Only what you send changes - but not `client_rate` or `client_net_terms`: a client's terms are its contract's, so they're left alone, and the answer says so in `not_kept`.

```json
{ "client_id": 27, "client_type": "Veterinary", "client_notes": "Two clinics, one front desk." }
```

`archive.php` and `unarchive.php` take just `client_id`. Archiving a client also stops their recurring invoices. Your [own company's client record](/clients/clients#your-company) can't be archived, deleted or made a lead.

### Delete {#clients-delete}

`delete.php` takes `client_id`, and needs **Full** on Clients. The client has to be archived first.

> [!WARNING]
> Deleting a client deletes everything that was only theirs: contacts and their portal sign-ins, locations, assets, tickets and their replies, invoices, quotes and payments and their history, documents and their earlier versions, files, credentials, DNS records and the rest. Their expenses, purchasing lines, import rules, RMM devices, phone system domains and managed instances stay, with no client. It can't be undone. A client whose money has cleared on a reconciled bank statement can't be deleted, and nor can one whose tickets' time is on a [timesheet](/timesheets/approving) waiting for approval.

## Contacts {#contacts}

| Endpoint | Does |
|---|---|
| GET `contacts/read.php` | Lists contacts, or finds one |
| POST `contacts/create.php` | Adds a contact to a client |
| POST `contacts/update.php` | Changes a contact |
| POST `contacts/archive.php` | Archives a contact, and their client portal sign-in |
| POST `contacts/unarchive.php` | Brings an archived contact back |
| POST `contacts/delete.php` | Deletes an archived contact |

### Read {#contacts-read}

| Parameter | Does |
|---|---|
| `contact_id` | Just this contact |
| `contact_email` | Contacts with exactly this email address, as their email or their alternate email |
| `contact_phone_or_mobile` | The first contact with this phone or mobile number. ITFlow keeps numbers as digits only, so send digits only, such as `4125550101`. |
| `client_id` | Just this client's contacts |
| `limit`, `offset` | [Paging](/api/requests#paging) |

The list includes archived contacts.

```
curl -G https://itflow.example.com/api/v1/contacts/read.php \
  -H "X-API-Key: YOUR_API_KEY" \
  --data-urlencode "contact_email=dprescott@ravenwooddental.example"
```

```json
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "contact_id": "2",
      "contact_name": "Dana Prescott",
      "contact_title": "Office Manager",
      "contact_email": "dprescott@ravenwooddental.example",
      "contact_phone": "4125550100",
      "contact_mobile": "4125550101",
      "contact_primary": "0",
      "contact_billing": "1",
      "contact_client_id": "1",
      "contact_location_ids": [1, 2],
      "tags": [ { "tag_id": 30, "tag_name": "Billing", "tag_kind": "contact", "tag_color": "#28a745", "tag_icon": "file-invoice-dollar" } ]
    }
  ]
}
```

**Fields:** `contact_id`, `contact_name`, `contact_title`, `contact_department`, `contact_email`, `contact_email_alt`, `contact_phone_country_code`, `contact_phone`, `contact_extension`, `contact_mobile_country_code`, `contact_mobile`, `contact_photo`, `contact_pin`, `contact_notes`, `contact_primary`, `contact_important`, `contact_billing`, `contact_technical`, `contact_ticket_emails`, `contact_company_ticket_emails`, `contact_user_id`, `contact_client_id`, `contact_created_at`, `contact_updated_at`, `contact_archived_at`, `contact_accessed_at`, `contact_location_ids`, `tags`.

### Create {#contacts-create}

| Field | Notes |
|---|---|
| `client_id` | Required |
| `contact_name` | Required |
| `contact_email` | Required, and unique within the client - nobody there has it as their email or alternate email |
| `contact_email_alt` | Their [alternate email](/clients/contacts#alternate-email): email from it is theirs, and nothing is sent to it. Left out when it isn't an email address or is the same as `contact_email`; send it empty to take it away |
| `contact_title`, `contact_department` | |
| `contact_phone`, `contact_extension`, `contact_mobile` | Digits are kept, anything else is taken out. A phone or mobile sent with its dial code in front - `+353 87 679 9972` or `00353 87 679 9972` - is kept as the number with that dial code as its country code |
| `contact_phone_country_code`, `contact_mobile_country_code` | The number's dial code, as digits - `1` for North America, `353` for Ireland - so it is shown and dialled in that country's format. Left out, it is the one the number was sent with, or on an update the one it had |
| `contact_location_ids` | The client's [locations](#locations) they work at - one, or each site they cover - as an array or ids separated by commas, such as `"1,2"`. Another client's are left out. |
| `contact_primary` | `1` makes them the client's primary contact, instead of whoever was |
| `contact_important`, `contact_billing`, `contact_technical` | `1` or `0` |
| `contact_notes` | |

```
curl -X POST https://itflow.example.com/api/v1/contacts/create.php \
  -H "X-API-Key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"client_id": 1, "contact_name": "Janelle Ortiz", "contact_email": "jortiz@ravenwooddental.example", "contact_title": "Office Manager", "contact_mobile": "412-555-0144", "contact_location_ids": [2], "contact_billing": 1}'
```

### Update, archive, unarchive and delete {#contacts-update}

Each takes `contact_id` and `client_id`, the contact's own client. `update.php` also takes any of the fields under [Create](#contacts-create), and changes only what you send. `contact_location_ids` is the whole list: those sent are where they work and the rest are taken off, an empty one takes them off every site, and left out, where they work stays as it is. Archiving a contact also archives their client portal sign-in. `delete.php` needs **Full** on Clients, and the contact has to be archived first.

### Notes {#contact-notes}

The notes on a contact's page - a call, an email, a meeting.

| Endpoint | Does |
|---|---|
| GET `contact_notes/read.php` | A contact's notes, newest first, or one |
| POST `contact_notes/create.php` | Adds a note |
| POST `contact_notes/archive.php` | Archives a note |
| POST `contact_notes/unarchive.php` | Brings an archived note back |
| POST `contact_notes/delete.php` | Deletes an archived note |

They work as [asset notes](/api/documentation#asset-notes) do, with `contact_id`, `contact_note_id`, `contact_note_type` - one of your contact note types, such as `Call` - and `contact_note`. They need the **Clients** area.

## Client portal invites {#portal-invites}

| Endpoint | Does |
|---|---|
| POST `portal_invites/create.php` | Invites someone to a client's portal |
| GET `portal_invites/read.php` | A client's invites that are waiting to be accepted |
| POST `portal_invites/cancel.php` | Cancels a waiting invite |

### Invite {#portal-invites-create}

| Field | Notes |
|---|---|
| `client_id` | Required |
| `email` | Required: who to invite |
| `name` | Their name, filled in for them |
| `billing`, `technical` | `1` and they join as a billing or technical contact |

They get the same invite an agent sends from the client's Contacts, from your company: they choose their own password from its link, and become a contact with portal access - or the client's contact with that address is given access. Asked again, a waiting invite goes again with a new link. It needs mail set up, to send it.

```json
{ "client_id": 1, "email": "jortiz@ravenwooddental.example", "name": "Janelle Ortiz", "billing": 1 }
```

The answer's `invite` is `invited`, `resent` or `skipped` - with why in `message`, such as someone who signs in already.

### Waiting invites and cancelling {#portal-invites-read}

`read.php` takes `client_id`, and lists the client's invites nobody has accepted yet, newest first: `invite_id`, `invite_email`, `invite_name`, `invite_billing`, `invite_technical`, `invite_state` - `pending`, or `expired` once its link has run out - `invite_by`, who sent it, and `invite_created_at`, `invite_sent_at`, `invite_sent_count` and `invite_expires_at`. To send one again with a new link, invite the same email again.

`cancel.php` takes `invite_id` and `client_id`. The invite's link stops working.

## Locations {#locations}

| Endpoint | Does |
|---|---|
| GET `locations/read.php` | Lists locations |
| POST `locations/create.php` | Adds a location to a client |
| POST `locations/update.php` | Changes a location |
| POST `locations/archive.php` | Archives a location |
| POST `locations/unarchive.php` | Brings an archived location back |
| POST `locations/delete.php` | Deletes an archived location |

### Read {#locations-read}

| Parameter | Does |
|---|---|
| `location_id` | Just this location |
| `client_id` | Just this client's locations |
| `limit`, `offset` | [Paging](/api/requests#paging) |

Archived locations are left out.

```json
{
  "success": "True",
  "count": 2,
  "data": [
    { "location_id": "1", "location_name": "Main Office", "location_address": "1140 Ridge Avenue", "location_city": "Pittsburgh", "location_state": "PA", "location_zip": "15212", "location_primary": "1", "location_client_id": "1" },
    { "location_id": "2", "location_name": "Wexford Practice", "location_city": "Wexford", "location_primary": "0", "location_client_id": "1" }
  ]
}
```

**Fields:** `location_id`, `location_name`, `location_description`, `location_country`, `location_address`, `location_city`, `location_state`, `location_zip`, `location_phone_country_code`, `location_phone`, `location_phone_extension`, `location_fax_country_code`, `location_fax`, `location_hours`, `location_photo`, `location_primary`, `location_notes`, `location_favorite`, `location_contact_id`, `location_client_id`, `location_created_at`, `location_updated_at`, `location_archived_at`, `location_accessed_at`, `tags`.

### Create {#locations-create}

| Field | Notes |
|---|---|
| `client_id` | Required |
| `location_name` | Required |
| `location_description` | |
| `location_address`, `location_city`, `location_state`, `location_zip`, `location_country` | |
| `location_hours` | Opening hours, such as "Mon-Fri 8-5" |
| `location_primary` | `1` makes it the client's primary location, instead of whichever was |
| `location_notes` | |

### Update, archive, unarchive and delete {#locations-update}

Each takes `location_id` and `client_id`, the location's own client. `update.php` also takes any of the fields under [Create](#locations-create). Only active locations can be changed. `delete.php` needs **Full** on Clients, and the location has to be archived first. Deleting a location takes it off everything that was there, such as contacts, assets and tickets.

## Vendors {#vendors}

A vendor belongs to a client - a supplier of theirs - or to no client, as one of your own suppliers. Your [own company's client record](/clients/clients#your-company) has no vendors of its own: its `client_id` means your own vendors here, as `0` does.

| Endpoint | Does |
|---|---|
| GET `vendors/read.php` | Lists vendors |
| POST `vendors/create.php` | Adds a vendor |
| POST `vendors/update.php` | Changes a vendor |
| POST `vendors/archive.php` | Archives a vendor |
| POST `vendors/unarchive.php` | Brings an archived vendor back |
| POST `vendors/delete.php` | Deletes an archived vendor |

### Read {#vendors-read}

| Parameter | Does |
|---|---|
| `vendor_id` | Just this vendor |
| `client_id` | Just this client's vendors. `0` for your own. |
| `limit`, `offset` | [Paging](/api/requests#paging) |

Archived vendors are left out.

```json
{
  "success": "True",
  "count": 1,
  "data": [
    { "vendor_id": "2", "vendor_name": "Netgate", "vendor_phone": "512-555-0182", "vendor_website": "https://www.netgate.example", "vendor_account_number": "NG-90233", "vendor_client_id": "0" }
  ]
}
```

**Fields:** `vendor_id`, `vendor_name`, `vendor_description`, `vendor_phone_country_code`, `vendor_phone`, `vendor_extension`, `vendor_email`, `vendor_website`, `vendor_status_page`, `vendor_portal`, `vendor_hours`, `vendor_sla`, `vendor_code`, `vendor_account_number`, `vendor_notes`, `vendor_favorite`, `vendor_client_id`, `vendor_template_id`, `vendor_created_at`, `vendor_updated_at`, `vendor_archived_at`, `vendor_accessed_at`, `tags`.

### Create {#vendors-create}

| Field | Notes |
|---|---|
| `vendor_name` | Required |
| `client_id` | The client it's a vendor of. Leave it out for one of your own. |
| `vendor_description` | |
| `vendor_phone_country_code`, `vendor_phone`, `vendor_extension`, `vendor_email` | Their main phone and email. Phone numbers keep their digits only. |
| `vendor_website`, `vendor_status_page`, `vendor_portal` | `https://` is taken off |
| `vendor_account_number`, `vendor_code` | Your account number, and any PIN or code they ask for |
| `vendor_hours`, `vendor_sla` | Support hours and response times |
| `vendor_notes` | |

### Update, archive, unarchive and delete {#vendors-update}

Each takes `vendor_id` and `client_id` - the vendor's client, or `0` for one of your own. `update.php` also takes any of the fields under [Create](#vendors-create). Only active vendors can be changed. `delete.php` needs **Full** on Clients, and the vendor has to be archived first. A vendor with expenses or recurring expenses booked to it, or a payment provider's fees, can't be deleted - it stays archived. Its tickets, licenses, assets and domains stay, with no vendor, and its contacts go with it.

### Contacts at a vendor {#vendor-contacts}

`/api/v1/vendor_contacts/` - the people at a vendor, such as the account manager and support engineers. A client's vendor's need **Clients**, and your own vendors' need **Vendors**, at the level each operation takes - deleting one is an edit of the vendor, so it needs **Modify**. `client_id` is optional; when it's sent, it has to be the vendor's client (`0` for one of your own).

**Read** takes `vendor_id` for a vendor's contacts, or `vendor_contact_id` for one, and [paging](/api/requests#paging). The main contact comes first, then the rest by name.

```json
{
  "success": "True",
  "count": 2,
  "data": [
    { "vendor_contact_id": "12", "vendor_contact_name": "Dana Whitlock", "vendor_contact_title": "Account manager", "vendor_contact_phone_country_code": "1", "vendor_contact_phone": "5125550119", "vendor_contact_email": "dana.whitlock@netgate.example", "vendor_contact_primary": "1", "vendor_contact_vendor_id": "2" },
    { "vendor_contact_id": "31", "vendor_contact_name": "Sam Ortega", "vendor_contact_title": "Support engineer", "vendor_contact_phone_country_code": "1", "vendor_contact_phone": "5125550182", "vendor_contact_extension": "221", "vendor_contact_primary": "0", "vendor_contact_vendor_id": "2" }
  ]
}
```

**Fields:** `vendor_contact_id`, `vendor_contact_name`, `vendor_contact_title`, `vendor_contact_phone_country_code`, `vendor_contact_phone`, `vendor_contact_extension`, `vendor_contact_mobile_country_code`, `vendor_contact_mobile`, `vendor_contact_email`, `vendor_contact_primary`, `vendor_contact_created_at`, `vendor_contact_updated_at`, `vendor_contact_vendor_id`.

**Create** takes `vendor_id` and:

| Field | Notes |
|---|---|
| `vendor_contact_name` | Required |
| `vendor_contact_title` | Such as Account manager, Support engineer or Billing |
| `vendor_contact_phone_country_code`, `vendor_contact_phone`, `vendor_contact_extension` | Their direct line. Phone numbers keep their digits only. |
| `vendor_contact_mobile_country_code`, `vendor_contact_mobile` | |
| `vendor_contact_email` | |
| `vendor_contact_primary` | `1` makes them the vendor's main contact. A vendor's first contact is its main contact anyway. |

**Update** takes `vendor_contact_id` and any of the fields under Create, and changes only what you send. To change the main contact, make someone else it. **Delete** takes `vendor_contact_id`; when the main contact is deleted, the earliest added of the rest becomes it.
