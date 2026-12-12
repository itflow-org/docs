---
title: Document templates
description: Documents ready to start a client's from - network overviews, runbooks, build sheets, plans - that fill themselves in from the client, and say which clients should have one.
where: Admin > Templates > Documents
access: Admins
---

A document template is the starting point for a document every client needs: a network overview, a backup and recovery runbook, a disaster recovery plan, a site and access sheet. It fills itself in from what ITFlow knows about the client, asks for the rest, and can be required of every client - so your documentation is consistent and nothing's missing.

![Document templates](adm-document-templates.webp "Document templates: what each is for, how often it's used, and whether its documents are reviewed")

**Starter Document Templates**, in the menu beside **New Document Template**, adds a library of them. Agents use them from a client's Files - see [Files and documents](/documentation/files-and-documents#start-from-a-template).

## A template's page

![A document template](adm-document-template.webp "A template: what it says, what it asks for, and what it fills in from the client")

### What it says

The document, written in the editor. Two kinds of placeholder go in it:

- **Filled in from the client** - `[Client]`, `[Agent]`, `[Date]` and `[Site]`, and whole tables of the client's records as they are when the document is made: `[Locations]`, `[Networks]`, `[Network Equipment]`, `[Domains]`, and their servers, licenses, contacts and more. The side of the page lists them all, with what each holds.
- **Fill-ins** - questions asked when the document is made, such as `[Internet Provider]` or `[Firewall Model]`. Each answer goes wherever its name is. One left blank stays for whoever writes the document.

With AI set up, the template can be drafted for you from what it's for.

### Who should have one

Set it to every client, or the clients with a tag - "every Managed client should have a Network Overview". Each client's Files then lists the documents it should have, a click from making them, and **Required**, beside the search, shows who's missing one.

Set **Reviewed every** so many months to have its documents come up for review. A document due a review says so, and shows on the client's overview and in the Documentation Coverage report.

### Making documents

**New Document for a Client** makes one now. **For Several Clients** makes one for each client you pick - good for rolling a new template out to everyone who should have it.

**Edit**, and **⋮** with **Copy**, **Archive** (documents made from it stay) and **Delete**.

> [!TIP]
> **How They Are Used**, in the menu beside **New Document Template**, shows how often each template is used, which clients that should have a document from it do, and the documents due a review.
