---
title: The client overview
description: One page that tells you where a client stands - what needs attention, their open work, the people to call, what's coming up and what they owe.
where: Clients > a client > Overview
---

Opening a client takes you to its **Overview**. It's built to answer "what do I need to know about this client right now?" before you pick up the phone or start on a ticket.

![The client overview: the header, Needs attention, and the Technical section](cl-overview.webp "The top of the overview: the client's header, what needs attention, and their technical side")

## The header

Along the top: the client's initials, name, industry and tags, their primary contact with phone and email, their primary location, and details such as their website, how long they've been a client and who referred them.

### Their time {#their-time}

When the client is in another time zone than you, their date and time now show under their primary location, with their time zone and how many hours ahead or behind you they are - "Sat, Dec 12, 4:20 AM · Sydney (AEDT) · 16 hours ahead of you". On the client's other pages it's in the bar along the top, beside their open tickets, with the rest when you point at it. It keeps time while the page is open.

ITFlow works their time zone out from the primary location's address - the country, and the state or province in the United States, Canada and Australia. An address with no country is taken to be in yours. Where a country has several time zones and ITFlow can't tell which, it shows nothing. "You" is your own time zone if you've set **My time zone** under [Account > Preferences](/getting-started/account#preferences), and your company's otherwise.

**New Ticket** raises a ticket for this client. The **⋮** menu has **New Project**, **Edit Client**, **Onboard**, **New Banner**, **Export Data**, **Client Review** and **Offboard & Archive** - see [Archive a client](/clients/clients#archive).

[Banners](/clients/banners) for the client, and for every client, show above the header.

While the client is being [onboarded](/clients/onboarding#carry-on), **Finish onboarding** shows under the header, with how far it has got and **Carry On**.

## Needs attention

A row of tiles counting what needs doing for this client. Each one opens a list of exactly those. Only the ones that apply show up, such as:

- tickets **past their SLA**, **unassigned tickets** and **overdue projects**
- what's **to bill** - tickets resolved and not invoiced, and expenses and trips to bill on
- **Reviews due** - the services and the documents due a review, as their templates ask - saying how many of each and opening the one with more
- **passwords due for a change**, **licenses over seats** and **certificate problems**
- devices **overdue** in your [RMM](/admin/rmm#client-overview) - not checking in
- **Missing** - the documents, licenses and vendors every client like this one should have and it doesn't, as your document, license and vendor templates say - opening the page of the kind with the most
- **Expiring** - warranties, licenses, domains and certificates that have expired or expire in the next 45 days, opening **Renewals** further down. It's red while any have expired.
- [contracts](/billing/contracts) **ending or renewing** soon - amber while one is ending, as it won't renew itself

## Technical {#technical}

- **Open tickets** - the client's open tickets, with how many were opened and resolved in the last 30 days.
- **Quick notes** - anything the next person should know: gate codes, quirks, who to ask for. Type in it and it saves when you click away.
- **Key contacts** - the client's contacts with a role (primary, important, billing or technical), primary first, with their phone numbers and email.
- **Favorites** - the documents, assets and logins you've made favorites for this client, with a login's password and 2FA code a click away. A document is made a favorite from its page - see [Favorites](/documentation/files-and-documents#favorite).
- **Coming up** - the next 14 days: scheduled tickets, events and recurring work.
- **Projects** and **Services**, with what needs a look.
- **Renewals** - domains, certificates, licenses and warranties expired or due in the next 45 days.
- **Assets** - how many of each kind, and how many warranties are covered or expired.
- **Tactical RMM**, or whatever you call your [RMM](/admin/rmm#client-overview), when the client has devices in it - how many are online, offline or overdue, and how many need a reboot, have patches waiting or have checks failing. Each line opens those devices on the assets list.
- **Shared links** that are still open, and **Recent activity** - the latest changes, with a link to the client's audit log.

## Financial

If your role covers billing, the overview ends with the client's money - except on [your own company's](/clients/clients#your-company), which isn't billed:

![The Financial section: balance, paid this year, recurring, not yet invoiced and terms](cl-overview-financial.webp "Financial: what they owe, what they've paid, what's waiting to be billed")

- **Balance** - what they owe, and how much of it is overdue.
- **Paid this year**, against last year.
- **Recurring** - what their recurring invoices bring in a month.
- **Not yet invoiced** - billable tickets and expenses waiting to be billed, and what they come to. Click it to open [Unbilled time](/billing/unbilled-time) for this client.
- **Contract** - the [contract](/billing/contracts) in force, and the prepaid hours left across their contracts.
- **Terms** - the hourly rate, after-hours rate and payment terms they're billed on, and whether those are their [contract](/billing/contracts#in-force)'s or your defaults, with their tax ID and tax rate, or that they're tax exempt.
- **Unpaid invoices**, **Recurring invoices** and a chart of what was **invoiced and paid** each month for the last year.

> [!TIP]
> Before a call or a quarterly review, **Briefing** on the overview has AI sum the client up - how things stand, what keeps coming up, renewals and what to raise with them. It's there when your admin has set up AI. See [Using AI](/getting-started/ai).
