---
title: Documents
description: Written documentation, for a client or your own.
---

## GET read.php - List documents

Needs: Read on Support

Lists documents, or gets one. Archived documents are left out.

| Parameter | Type | Notes |
|---|---|---|
| `document_id` | id | Just this document |
| `client_id` | id | Just this client's documents |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`document_content` is the document as HTML. `document_markdown` is what a document written in Markdown says, as written, and `null` for one written in the editor.

### Example: One document

```request
{
  "document_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "document_id": "1",
      "document_name": "RDG - Site Runbook",
      "document_description": "How this site is put together and what to do first when something breaks",
      "document_content": "<h2>Site overview</h2><p>Ravenwood Dental Group operates from 2 site(s), with the main office at 1140 Ridge Avenue, Pittsburgh. Windows server estate with a Synology NAS running Active Backup for Business, and Microsoft 365 for mail and identity.</p><h2>Network</h2><p>Office LAN on 192.168.10.0/24 behind the edge firewall. Guest wireless is isolated on VLAN 40 with no route to the office LAN. Static addresses are documented in the IP list against each network.</p><h2>Identity and mail</h2><p>Microsoft 365 tenant administered by us. Break glass credentials are held in the credential vault against this client.</p><h2>First response</h2><ol><li>Confirm whether the problem is site wide or one user.</li><li>Check the firewall WAN status first if more than one person is affected.</li><li>Check the monitoring console for alerts raised in the last hour.</li><li>Escalate to the vendor only after the internal checks are done.</li></ol><h2>Access</h2><p>Site access is arranged through the onsite point of contact. Work outside opening hours must be agreed in advance.</p>",
      "document_content_raw": "Site overviewRavenwood Dental Group operates from 2 site(s), with the main office at 1140 Ridge Avenue, Pittsburgh. Windows server estate with a Synology NAS running Active Backup for Business, and Microsoft 365 for mail and identity.NetworkOffice LAN on 192.168.10.0/24 behind the edge firewall. Guest wireless is isolated on VLAN 40 with no route to the office LAN. Static addresses are documented in the IP list against each network.Identity and mailMicrosoft 365 tenant administered by us. Break glass credentials are held in the credential vault against this client.First responseConfirm whether the problem is site wide or one user.Check the firewall WAN status first if more than one person is affected.Check the monitoring console for alerts raised in the last hour.Escalate to the vendor only after the internal checks are done.AccessSite access is arranged through the onsite point of contact. Work outside opening hours must be agreed in advance.",
      "document_markdown": null,
      "document_client_visible": "0",
      "document_favorite": "1",
      "document_created_at": "2025-01-12 15:20:00",
      "document_updated_at": null,
      "document_archived_at": null,
      "document_accessed_at": "2026-12-13 13:15:00",
      "document_reviewed_at": null,
      "document_review_months": null,
      "document_folder_id": "0",
      "document_created_by": "1",
      "document_updated_by": "1",
      "document_reviewed_by": "0",
      "document_client_id": "1",
      "document_template_id": "0",
      "tags": []
    }
  ]
}
```

### Example: A client's

```request
{
  "client_id": 1,
  "limit": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "total": 5,
  "data": [
    {
      "document_id": "1",
      "document_name": "RDG - Site Runbook",
      "document_description": "How this site is put together and what to do first when something breaks",
      "document_content": "<h2>Site overview</h2><p>Ravenwood Dental Group operates from 2 site(s), with the main office at 1140 Ridge Avenue, Pittsburgh. Windows server estate with a Synology NAS running Active Backup for Business, and Microsoft 365 for mail and identity.</p><h2>Network</h2><p>Office LAN on 192.168.10.0/24 behind the edge firewall. Guest wireless is isolated on VLAN 40 with no route to the office LAN. Static addresses are documented in the IP list against each network.</p><h2>Identity and mail</h2><p>Microsoft 365 tenant administered by us. Break glass credentials are held in the credential vault against this client.</p><h2>First response</h2><ol><li>Confirm whether the problem is site wide or one user.</li><li>Check the firewall WAN status first if more than one person is affected.</li><li>Check the monitoring console for alerts raised in the last hour.</li><li>Escalate to the vendor only after the internal checks are done.</li></ol><h2>Access</h2><p>Site access is arranged through the onsite point of contact. Work outside opening hours must be agreed in advance.</p>",
      "document_content_raw": "Site overviewRavenwood Dental Group operates from 2 site(s), with the main office at 1140 Ridge Avenue, Pittsburgh. Windows server estate with a Synology NAS running Active Backup for Business, and Microsoft 365 for mail and identity.NetworkOffice LAN on 192.168.10.0/24 behind the edge firewall. Guest wireless is isolated on VLAN 40 with no route to the office LAN. Static addresses are documented in the IP list against each network.Identity and mailMicrosoft 365 tenant administered by us. Break glass credentials are held in the credential vault against this client.First responseConfirm whether the problem is site wide or one user.Check the firewall WAN status first if more than one person is affected.Check the monitoring console for alerts raised in the last hour.Escalate to the vendor only after the internal checks are done.AccessSite access is arranged through the onsite point of contact. Work outside opening hours must be agreed in advance.",
      "document_markdown": null,
      "document_client_visible": "0",
      "document_favorite": "1",
      "document_created_at": "2025-01-12 15:20:00",
      "document_updated_at": null,
      "document_archived_at": null,
      "document_accessed_at": "2026-12-13 13:15:00",
      "document_reviewed_at": null,
      "document_review_months": null,
      "document_folder_id": "0",
      "document_created_by": "1",
      "document_updated_by": "1",
      "document_reviewed_by": "0",
      "document_client_id": "1",
      "document_template_id": "0",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a document

Needs: Modify on Support

Writes a document.

| Field | Type | Notes |
|---|---|---|
| `document_name` | text, required | Its name |
| `document_content` | long text | Needed unless `document_markdown` is given - the document, as HTML. Images in it as `data:` URLs are saved as files. |
| `document_markdown` | long text | The document in Markdown, instead of `document_content` - it's written in Markdown, and `document_content` is made from it. Images in it as `data:` URLs are saved as files. |
| `client_id` | id | The client it's for. Needed when the key's agent can see only some clients. |
| `document_description` | long text | What it is about |
| `document_folder_id` | id | The client's [folder](/api/folders) to put it in |

### Example: In HTML

```request
{
  "document_name": "RDG - Imaging Server Notes",
  "document_content": "<h2>Imaging server</h2><p>RDG-SRV-02 runs the imaging database. Restart only after 6 PM.</p>",
  "client_id": 1,
  "document_description": "How the imaging server is set up"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 82
    }
  ]
}
```

### Example: In Markdown

```request
{
  "document_name": "RDG - Closing Checklist",
  "document_markdown": "## Before you leave\n\n- Lock the server closet\n- Check the backup light",
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 82
    }
  ]
}
```

## POST update.php - Update a document

Needs: Modify on Support

Changes a document. The document as it was is kept in its versions, as when it is edited in ITFlow.

| Field | Type | Notes |
|---|---|---|
| `document_id` | id, required | The document |
| `client_id` | id, required | The document's client. `0` for one with none. |
| `document_name` | text | Its name |
| `document_content` | long text | Needed unless `document_markdown` is given - the document, as HTML. Images in it as `data:` URLs are saved as files. |
| `document_markdown` | long text | The document in Markdown, instead of `document_content` - it's written in Markdown, and `document_content` is made from it. Images in it as `data:` URLs are saved as files. |
| `document_description` | long text | What it is about |
| `document_folder_id` | id | The client's [folder](/api/folders) to put it in |

Sending `document_content` makes it a document written in the editor, and `document_markdown` one written in Markdown; sending neither leaves what it says as it is.

### Example: Example

```request
{
  "document_id": 1,
  "client_id": 1,
  "document_description": "Start here"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a document

Needs: Modify on Support

Archives a document.

| Field | Type | Notes |
|---|---|---|
| `document_id` | id, required | The document |
| `client_id` | id, required | The document's client. `0` for one with none. |

### Example: Example

```request
{
  "document_id": 81,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a document

Needs: Modify on Support

Brings an archived document back.

| Field | Type | Notes |
|---|---|---|
| `document_id` | id, required | The document |
| `client_id` | id, required | The document's client. `0` for one with none. |

### Example: Example

```request
{
  "document_id": 81,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a document

Needs: Full on Support

Deletes an archived document for good. Its versions and its images go with it. It has to be [archived](/api/documents/archive) first.

| Field | Type | Notes |
|---|---|---|
| `document_id` | id, required | The document |
| `client_id` | id, required | The document's client. `0` for one with none. |

### Example: Example

```request
{
  "document_id": 81,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
