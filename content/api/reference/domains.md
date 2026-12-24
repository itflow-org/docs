---
title: Domains
description: Your clients' domains, and when they expire.
---

## GET read.php - List domains

Needs: Read on Support

Lists domains, or finds one by its name. Archived domains are left out.

| Parameter | Type | Notes |
|---|---|---|
| `domain_id` | id | Just this domain |
| `domain_name` | text | The domain with this name, such as `ravenwooddental.example` |
| `client_id` | id | Just this client's domains |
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
  "total": 28,
  "data": [
    {
      "domain_id": "1",
      "domain_name": "ravenwooddental.example",
      "domain_description": "Primary domain - website and email",
      "domain_expire": "2027-02-11",
      "domain_auto_renew": "0",
      "domain_ip": "203.0.113.10",
      "domain_name_servers": "ns1.harbordns.example\nns2.harbordns.example",
      "domain_mail_servers": "0 ravenwooddental.example.mail.protection.example",
      "domain_txt": "v=spf1 include:harbordns.example -all\nMS=msDF3C90C4",
      "domain_dmarc": "v=DMARC1; p=reject; rua=mailto:dmarc@ravenwooddental.example",
      "domain_dkim": "selector1\nselector2",
      "domain_raw_whois": "Registrar: Harbor Registrar Services\nRegistered: 2020-12-14\nExpires: 2027-02-11\nStatus: client transfer prohibited\nNameservers: ns1.harbordns.example, ns2.harbordns.example",
      "domain_notes": "Registrar login is held in the credential vault. Renewal is set to manual so it cannot lapse without a ticket.",
      "domain_favorite": "0",
      "domain_created_at": "2024-12-07 09:45:00",
      "domain_updated_at": null,
      "domain_archived_at": null,
      "domain_accessed_at": "2026-12-13 15:05:00",
      "domain_refreshed_at": "2026-12-12 04:00:00",
      "domain_registrar": "13",
      "domain_webhost": "13",
      "domain_dnshost": "13",
      "domain_mailhost": "7",
      "domain_client_id": "1",
      "tags": []
    },
    {
      "domain_id": "2",
      "domain_name": "getravenwooddental.example",
      "domain_description": "Old campaign domain - forwards to the main site",
      "domain_expire": "2027-01-02",
      "domain_auto_renew": "0",
      "domain_ip": "203.0.113.10",
      "domain_name_servers": "ns1.harbordns.example\nns2.harbordns.example",
      "domain_mail_servers": null,
      "domain_txt": "v=spf1 -all",
      "domain_dmarc": "v=DMARC1; p=reject",
      "domain_dkim": null,
      "domain_raw_whois": "Registrar: Harbor Registrar Services\nRegistered: 2023-12-14\nStatus: client transfer prohibited",
      "domain_notes": "Ask the client whether to keep it before it renews.",
      "domain_favorite": "0",
      "domain_created_at": "2024-12-07 10:05:00",
      "domain_updated_at": null,
      "domain_archived_at": null,
      "domain_accessed_at": null,
      "domain_refreshed_at": "2026-12-11 04:00:00",
      "domain_registrar": "13",
      "domain_webhost": "0",
      "domain_dnshost": "13",
      "domain_mailhost": "0",
      "domain_client_id": "1",
      "tags": []
    }
  ]
}
```

### Example: Find by name

```request
{
  "domain_name": "ravenwooddental.example"
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "total": 1,
  "data": [
    {
      "domain_id": "1",
      "domain_name": "ravenwooddental.example",
      "domain_description": "Primary domain - website and email",
      "domain_expire": "2027-02-11",
      "domain_auto_renew": "0",
      "domain_ip": "203.0.113.10",
      "domain_name_servers": "ns1.harbordns.example\nns2.harbordns.example",
      "domain_mail_servers": "0 ravenwooddental.example.mail.protection.example",
      "domain_txt": "v=spf1 include:harbordns.example -all\nMS=msDF3C90C4",
      "domain_dmarc": "v=DMARC1; p=reject; rua=mailto:dmarc@ravenwooddental.example",
      "domain_dkim": "selector1\nselector2",
      "domain_raw_whois": "Registrar: Harbor Registrar Services\nRegistered: 2020-12-14\nExpires: 2027-02-11\nStatus: client transfer prohibited\nNameservers: ns1.harbordns.example, ns2.harbordns.example",
      "domain_notes": "Registrar login is held in the credential vault. Renewal is set to manual so it cannot lapse without a ticket.",
      "domain_favorite": "0",
      "domain_created_at": "2024-12-07 09:45:00",
      "domain_updated_at": null,
      "domain_archived_at": null,
      "domain_accessed_at": "2026-12-13 15:05:00",
      "domain_refreshed_at": "2026-12-12 04:00:00",
      "domain_registrar": "13",
      "domain_webhost": "13",
      "domain_dnshost": "13",
      "domain_mailhost": "7",
      "domain_client_id": "1",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a domain

Needs: Modify on Support

Adds a domain to a client, and looks it up.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `domain_name` | text, required | It's tidied as ITFlow keeps domains: `https://www.Example.com/` becomes `example.com`. A client can't have the same domain twice. |
| `domain_expire` | date | When the registration expires. Anything that isn't a date is left out. |
| `domain_auto_renew` | yes or no | `1` if it renews by itself |
| `domain_registrar` | id | Who it's registered with - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_dnshost` | id | Who hosts its DNS - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_webhost` | id | Who hosts its website - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_mailhost` | id | Who hosts its mail - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_description` | long text | What it is for |
| `domain_notes` | long text | Anything worth knowing |

When a domain is saved, ITFlow looks it up, as the app does, filling in its IP address, name servers, mail servers, TXT, DMARC and DKIM records and WHOIS. The expiry from WHOIS, when it finds one, replaces `domain_expire`.

### Example: Example

```request
{
  "client_id": 1,
  "domain_name": "cranberrysmiles.example",
  "domain_expire": "2027-08-14",
  "domain_auto_renew": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 29
    }
  ]
}
```

## POST update.php - Update a domain

Needs: Modify on Support

Changes a domain, looks it up again, and records what changed in its history. Only active domains can be changed.

| Field | Type | Notes |
|---|---|---|
| `domain_id` | id, required | The domain |
| `client_id` | id, required | The domain's client |
| `domain_name` | text | It's tidied as ITFlow keeps domains: `https://www.Example.com/` becomes `example.com`. A client can't have the same domain twice. |
| `domain_expire` | date | When the registration expires. Anything that isn't a date is left out. |
| `domain_auto_renew` | yes or no | `1` if it renews by itself |
| `domain_registrar` | id | Who it's registered with - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_dnshost` | id | Who hosts its DNS - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_webhost` | id | Who hosts its website - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_mailhost` | id | Who hosts its mail - the `vendor_id` of a [vendor](/api/vendors), the client's or yours |
| `domain_description` | long text | What it is for |
| `domain_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "domain_id": 1,
  "client_id": 1,
  "domain_auto_renew": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a domain

Needs: Modify on Support

Archives a domain.

| Field | Type | Notes |
|---|---|---|
| `domain_id` | id, required | The domain |
| `client_id` | id, required | The domain's client |

### Example: Example

```request
{
  "domain_id": 28,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a domain

Needs: Modify on Support

Brings an archived domain back.

| Field | Type | Notes |
|---|---|---|
| `domain_id` | id, required | The domain |
| `client_id` | id, required | The domain's client |

### Example: Example

```request
{
  "domain_id": 28,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a domain

Needs: Full on Support

Deletes an archived domain for good. It comes off the services it was on, and its certificates stay, on no domain. It has to be [archived](/api/domains/archive) first.

| Field | Type | Notes |
|---|---|---|
| `domain_id` | id, required | The domain |
| `client_id` | id, required | The domain's client |

### Example: Example

```request
{
  "domain_id": 28,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
