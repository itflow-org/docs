---
title: Services
description: The things a client relies on - email, the firewall and VPN, backups, their practice software - with what each runs on, who to call, how to recover it, and regular reviews.
where: Clients > a client > Services
---

A service is something the client relies on, described the way they'd describe it: "email", "the VPN", "backups", "the dental imaging system". It ties together everything behind it - the devices it runs on, the logins, domains and certificates it uses, the vendors and people to call, and how to get it back if it breaks.

ITFlow watches what a service depends on and tells you when something needs attention, before the client notices.

## The services list

![A client's services with importance, what each depends on and when it's next reviewed](doc-services.webp "Services: how important each is, what it depends on, and when it's next reviewed")

The tabs are **Active**, **Needs attention**, **Review due**, **High importance**, **No review set**, **Favorites** and **All**. **Archived**, the box button by the filters, switches to the archived services - see [Lists](/getting-started/lists). Each row shows the service's importance, what it depends on, anything needing attention, and its next review.

Tick services and use **Bulk Action** to **Edit** their importance, category and review schedule, mark them reviewed, tag, favorite or archive them.

## Add a service

1. Open the client, go to **Services** and click **New Service**.
2. Give it a **Name** - what the client calls it; the star at the end of the box makes it a favorite - a **Category** (pick a suggestion such as Email, Network or Backup, or type your own) and a **Description**.
3. Set its **Importance**: **High**, **Medium** or **Low**.
4. Under **Review it**, pick how often it should be reviewed - every month, 3 months, 6 months, year or 2 years - and the **Next review** date.
5. On **Recovery & notes**, write how it's backed up and how to get it back under **Backup and recovery**, and add notes.
6. On **Depends on**, pick what it runs on, its logins, domains, people, vendors and documents, if they're already in ITFlow.
7. Click **Create**.

Later, link more of what it depends on from the service's page.

To add many at once - with what they run on, their vendors, people and domains, by name - use **Import**, under the arrow beside **New Service**, with a CSV spreadsheet. See [Importing from a spreadsheet](/getting-started/importing).

## The service's page

![The Microsoft 365 service with its importance, review date, who to call and the logins it uses](doc-service.webp "A service's page: what it is, how to recover it, who to call, and everything it depends on")

- **Report a Problem** opens a ticket linked to the service.
- **Link** adds what the service depends on: an **Asset It Runs On**, a **Credential**, a **Domain**, a **Certificate**, a **Person** at the client, a **Vendor**, a **Document** or a **Ticket**.
- **Mark Reviewed**, **Edit**, and **⋮** for **New Runbook Document** and **Archive**.

The star beside its name makes it a favorite - favorite services come first in the list. Click it again to take it off.

Down the side: the **Service** card (importance, review schedule, where it opens), **Backup and recovery**, **Who to call** (its vendors with their support line, account number and PIN, and the people at the client who own it) and **Notes**.

The tabs list what it **Runs on**, its **Credentials**, its **Domains & SSL**, **Documents**, **Tickets** and **History**.

## When a service needs attention

A service is marked **Needs attention** when something it depends on is in trouble:

- a domain or certificate it uses is expiring, or a certificate check has failed
- a device it runs on is out of warranty, or out of action (in repair, lost, stolen or retired)
- something linked to it has been archived

Services needing attention show on the dashboard and the client's overview. A ticket on an asset shows the services that asset supports, so you know what's affected.

## Review a service

Regular reviews keep a service's documentation true. When one is due, it shows on the dashboard, the client's overview, the calendar (**Service reviews**) and in the nightly notifications.

Click **Mark Reviewed** to open the review. It lists anything needing attention now, and a checklist:

- the assets it runs on are still the ones in service
- the vendors and their support numbers are current
- the people at the client who own it are still there
- the backup is running and the recovery steps still work

Set when to review it next, add a note for its history, and click **Mark Reviewed**.
