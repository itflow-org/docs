---
title: Knowledge Base
description: Articles written once for every client.
---

The [Knowledge Base](/service-desk/knowledge-base)'s articles - written once for every client. Articles are no client's, so these endpoints take no `client_id`, and an agent limited to some clients can write them too, as on their pages. They need the Knowledge Base switched on in **Admin > Settings > Modules**.

## GET read.php - List articles

Needs: Read on Support

Lists articles, or gets one with its versions.

| Parameter | Type | Notes |
|---|---|---|
| `kb_article_id` | id | Just this article, archived or not, with its earlier versions |
| `q` | text | Articles with these words in the title, the summary or the text |
| `category_id` | id | Articles in this Knowledge Base category - `0` for none |
| `visibility` | choice: agents, clients, public | `agents`, `clients` or `public` - who can read them |
| `published` | yes or no | `1` for published articles only, `0` for drafts only |
| `client_id` | id | The articles this client's portal shows - published, and shared with them |
| `archived` | yes or no | `1` to include archived articles |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Newest change first. `kb_article_content` is the article as HTML. `kb_article_markdown` is what an article written in Markdown says, as written, and `null` for one written in the editor - `kb_article_format` says which (`markdown` or `html`).

`kb_article_client_ids` lists the clients it's shared with by name that the key's agent can see. `kb_article_public_url` is its address on the [public help center](/service-desk/knowledge-base#help-center), when it's on it - shared with anyone, published, and the help center switched on - and `null` otherwise. `kb_article_views` counts reads in the client portal and on the help center.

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
  "data": [
    {
      "kb_article_id": 22,
      "kb_article_title": "Using the new guest Wi-Fi sign-in page",
      "kb_article_summary": "How visitors get online now the guest Wi-Fi has a sign-in page.",
      "kb_article_content": "<p>Visitors join the guest network as before, and their phone or laptop opens a sign-in page. They enter their name and email address and accept the terms, and they are online for the day.</p><p>If the page doesn't appear, open any website and it will.</p>",
      "kb_article_markdown": null,
      "kb_article_format": "html",
      "kb_article_category_id": 106,
      "kb_article_category_name": "Network and Wi-Fi",
      "kb_article_published_at": null,
      "kb_article_visibility": "agents",
      "kb_article_all_clients": false,
      "kb_article_client_tag_ids": [],
      "kb_article_client_ids": [],
      "kb_article_review_months": 12,
      "kb_article_reviewed_at": null,
      "kb_article_next_review": null,
      "kb_article_review_due": false,
      "kb_article_views": 0,
      "kb_article_created_at": "2026-12-08 10:27:00",
      "kb_article_created_by": 1,
      "kb_article_created_by_name": "Jordan Lee",
      "kb_article_updated_at": null,
      "kb_article_updated_by": 0,
      "kb_article_updated_by_name": null,
      "kb_article_archived_at": null,
      "kb_article_public_url": null,
      "tags": []
    },
    {
      "kb_article_id": 21,
      "kb_article_title": "Imaging server share drops after Windows updates",
      "kb_article_summary": "Written up from a solved ticket - the imaging share went missing after the monthly updates. Check it before publishing.",
      "kb_article_content": "<p>After the monthly Windows updates, the imaging server sometimes comes back without its share, and the operatory workstations can't open X-rays.</p><ol><li>Check the imaging service has started on the server.</li><li>Check the share is there and its permissions are unchanged.</li><li>Restart the imaging service, then check from one operatory.</li></ol><p>We now hold the updates on this server for a week and restart it by hand, out of clinic hours.</p>",
      "kb_article_markdown": null,
      "kb_article_format": "html",
      "kb_article_category_id": 103,
      "kb_article_category_name": "Devices",
      "kb_article_published_at": null,
      "kb_article_visibility": "agents",
      "kb_article_all_clients": false,
      "kb_article_client_tag_ids": [],
      "kb_article_client_ids": [],
      "kb_article_review_months": 0,
      "kb_article_reviewed_at": null,
      "kb_article_next_review": null,
      "kb_article_review_due": false,
      "kb_article_views": 0,
      "kb_article_created_at": "2026-11-09 10:20:00",
      "kb_article_created_by": 1,
      "kb_article_created_by_name": "Jordan Lee",
      "kb_article_updated_at": null,
      "kb_article_updated_by": 0,
      "kb_article_updated_by_name": null,
      "kb_article_archived_at": null,
      "kb_article_public_url": null,
      "tags": []
    }
  ]
}
```

### Example: One, with its versions

```request
{
  "kb_article_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "kb_article_id": 1,
      "kb_article_title": "How we handle your support requests",
      "kb_article_summary": "Our support hours, how quickly we respond to each priority, and how to reach us.",
      "kb_article_content": "<p>Our help desk is staffed 8:00 AM to 6:00 PM, Monday to Friday, apart from public holidays.</p><h5>How fast we respond</h5><ul><li><strong>Critical</strong> - the business can't work, or a security incident: within 1 hour, around the clock for managed clients</li><li><strong>High</strong> - one person can't work: within 2 business hours</li><li><strong>Normal</strong> - something is wrong but there is a way around it: within 4 business hours</li><li><strong>Low</strong> - requests and questions: within 1 business day</li></ul><h5>Reaching us</h5><p>Open a ticket in the client portal or email us, and for anything critical call as well. Every request gets a ticket number by email straight away - reply to that email to add to it.</p>",
      "kb_article_markdown": null,
      "kb_article_format": "html",
      "kb_article_category_id": 99,
      "kb_article_category_name": "Getting Help",
      "kb_article_published_at": "2025-02-19 12:00:00",
      "kb_article_visibility": "clients",
      "kb_article_all_clients": true,
      "kb_article_client_tag_ids": [],
      "kb_article_client_ids": [],
      "kb_article_review_months": 12,
      "kb_article_reviewed_at": "2026-09-11 11:00:00",
      "kb_article_next_review": "2027-09-11 11:00:00",
      "kb_article_review_due": false,
      "kb_article_views": 486,
      "kb_article_created_at": "2025-02-19 10:00:00",
      "kb_article_created_by": 1,
      "kb_article_created_by_name": "Jordan Lee",
      "kb_article_updated_at": "2025-11-08 14:30:00",
      "kb_article_updated_by": 1,
      "kb_article_updated_by_name": "Jordan Lee",
      "kb_article_archived_at": null,
      "kb_article_public_url": null,
      "kb_article_versions": [
        {
          "kb_article_version_id": 1,
          "kb_article_version_title": "How we handle your support requests",
          "kb_article_version_created_at": "2025-02-19 10:00:00",
          "kb_article_version_created_by": 1,
          "kb_article_version_created_by_name": "Jordan Lee",
          "kb_article_version_format": "html"
        }
      ],
      "tags": []
    }
  ]
}
```

## POST create.php - Create an article

Needs: Modify on Support

Writes an article.

| Field | Type | Notes |
|---|---|---|
| `kb_article_title` | text, required | Up to 200 characters |
| `kb_article_content` | long text | The article, as HTML. Images in it as `data:` URLs are saved as files. |
| `kb_article_markdown` | long text | The article in Markdown, instead of `kb_article_content` - it's written in Markdown, and `kb_article_content` is made from it. Images in it as `data:` URLs are saved as files. |
| `kb_article_summary` | text | One line on what it helps with - up to 255 characters |
| `kb_article_category_id` | id | A Knowledge Base category - `categories/read.php?kind=kb` lists them ([categories](/api/categories/read)) |
| `kb_article_review_months` | choice: 0, 3, 6, 12, 24 | How often it's reviewed: `0` (never), `3`, `6`, `12` or `24`. `12` if you leave it out. |
| `kb_article_published` | yes or no | `1` to publish it. A draft if you leave it out. |
| `kb_article_visibility` | choice: agents, clients, public | `agents`, `clients` or `public`. `agents` if you leave it out. |
| `kb_article_all_clients` | yes or no | `1` for every client, with `clients` |
| `kb_article_client_tag_ids` | ids | With `clients`: the clients with these [client tags](/api/tags) |
| `kb_article_client_ids` | ids | With `clients`: these clients |
| `tags` | list | Its tags - ids or names, as an array or comma-separated. A name that isn't a tag yet is made when the key's agent is an admin. |

Shared with `clients`, it needs `kb_article_all_clients`, `kb_article_client_tag_ids` or `kb_article_client_ids`. Anything that isn't right is turned away with a 400 that says what - an unknown category, a review that isn't on the list, a client the agent can't see.

### Example: Example

```request
{
  "kb_article_title": "Reconnect to the office Wi-Fi",
  "kb_article_markdown": "1. Open **Wi-Fi settings**.\n2. Forget the network.\n3. Join it again with the new password.",
  "kb_article_summary": "When a laptop drops off the network after a password change",
  "kb_article_published": 1,
  "kb_article_visibility": "clients",
  "kb_article_all_clients": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 24
    }
  ]
}
```

## POST update.php - Update an article

Needs: Modify on Support

Changes an article. Only what you send changes, and the version before is kept.

| Field | Type | Notes |
|---|---|---|
| `kb_article_id` | id, required | The article |
| `kb_article_title` | text | Up to 200 characters |
| `kb_article_content` | long text | The article, as HTML. Images in it as `data:` URLs are saved as files. |
| `kb_article_markdown` | long text | The article in Markdown, instead of `kb_article_content` - it's written in Markdown, and `kb_article_content` is made from it. Images in it as `data:` URLs are saved as files. |
| `kb_article_summary` | text | One line on what it helps with - up to 255 characters |
| `kb_article_category_id` | id | A Knowledge Base category - `categories/read.php?kind=kb` lists them ([categories](/api/categories/read)) |
| `kb_article_review_months` | choice: 0, 3, 6, 12, 24 | How often it's reviewed: `0` (never), `3`, `6`, `12` or `24`. `12` if you leave it out. |
| `kb_article_published` | yes or no | `1` to publish it. A draft if you leave it out. |
| `kb_article_visibility` | choice: agents, clients, public | `agents`, `clients` or `public`. `agents` if you leave it out. |
| `kb_article_all_clients` | yes or no | `1` for every client, with `clients` |
| `kb_article_client_tag_ids` | ids | With `clients`: the clients with these [client tags](/api/tags) |
| `kb_article_client_ids` | ids | With `clients`: these clients |
| `tags` | list | Its tags - ids or names, as an array or comma-separated. A name that isn't a tag yet is made when the key's agent is an admin. |

Sending `kb_article_content` makes it an article written in the editor, and `kb_article_markdown` one written in Markdown; sending neither leaves what it says as it is. Sending `tags` sets its tags to those, and `kb_article_client_ids` sets the clients it's shared with - apart from any the agent can't see, which stay. An archived article has to be brought back before it's changed.

### Example: Example

```request
{
  "kb_article_id": 1,
  "kb_article_review_months": 6
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive an article

Needs: Modify on Support

Archives an article.

| Field | Type | Notes |
|---|---|---|
| `kb_article_id` | id, required | The article |

### Example: Example

```request
{
  "kb_article_id": 2
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive an article

Needs: Modify on Support

Brings an archived article back.

| Field | Type | Notes |
|---|---|---|
| `kb_article_id` | id, required | The article |

### Example: Example

```request
{
  "kb_article_id": 2
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an article

Needs: Full on Support

Deletes an article for good. It goes with its versions, tags, files, pictures and readers' feedback.

| Field | Type | Notes |
|---|---|---|
| `kb_article_id` | id, required | The article |

### Example: Example

```request
{
  "kb_article_id": 2
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
