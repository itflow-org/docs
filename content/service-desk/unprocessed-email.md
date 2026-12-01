---
title: Unprocessed email
description: Email the support mailbox couldn't make a ticket from by itself - from strangers, or one that failed - waiting for your team to make a ticket, add to one or dismiss.
where: Support > Tickets > Unprocessed Email
---

Most email to your support mailbox finds its own way: a reply goes on its ticket, and a contact's email - or one from a client's domain - becomes a ticket. Some can't. Email from someone who isn't a contact, at a domain no client has, isn't made a ticket unless you let in [unknown senders](/admin/tickets#email-to-ticket), and an email can fail - one ITFlow couldn't read, say. Those wait in **Unprocessed Email** for someone on your team to decide.

Open it from the menu beside **New Ticket** on [the tickets list](/service-desk/tickets). When some are waiting, the tickets list says how many, with a link to them.

![Unprocessed email, waiting to be sorted](sd-unprocessed.webp "Unprocessed Email: who each is from, its subject and first line, and why it wasn't made a ticket")

Each shows who it's from, its subject, the first line of what it says, when it came, and why it wasn't made a ticket. The tabs are **To sort**, **Sorted** - with the ticket each went on - and **Dismissed**. Search finds them by sender, subject, what they say or why.

The email itself is moved out of the inbox to the mailbox's **ITFlow** folder, as every email ITFlow takes is. ITFlow keeps its own copy.

## What you can do with one

Open its **⋮** menu, or click its subject to read it first.

- **View** shows the email as it came - who it's from and to, the date, its text, the names of its attachments and, under **Headers**, everything its mail servers added. It's shown as text, so nothing in it runs or loads - not a link, a picture or a tracking pixel.
- **Make a Ticket** - pick the **Client**, then the **Contact** it's for, or leave it at nobody and tick **Make them a contact at the client**, so their replies go on the ticket and they hear back. **+** beside the contact adds one, as on New Ticket. A sender who's a contact already starts picked.
- **Add to a Ticket** - pick the ticket: an open one, or one closed in the last 30 days. Tick **Make them a CC on the ticket** and it goes on as their reply, reopening the ticket and letting them hear back. Otherwise it's an internal note from someone who isn't a contact or CC, as a stranger's email to a ticket always is.
- **Try Again** takes it as a new email would be - after you've made the sender a contact, say, or added their domain to a client.
- **Dismiss** - spam, or nothing to do.
- **Ignore Sender** - dismiss it, and set aside the sender's email from now on. See [below](#ignore-sender).
- **Download .eml** saves the email, to open it in your email program.

A ticket or a reply is made from the email within a minute, by the same job that reads the mailbox - its attachments too, as if it had come in just now. Until then it shows what was asked. One that can't be done waits again, saying why - when the ticket it was to go on was deleted meanwhile, say.

To try again or dismiss several at once, tick them and use **Bulk Action**.

You need **Modify** on Support to sort them. With **Read**, you can view and download them.

## Ignore a sender {#ignore-sender}

For someone whose email you'll never want - a newsletter, cold sales email - **Ignore Sender** on its **⋮** menu, or at the bottom of **View**, dismisses it and sets aside their email from now on. No ticket, no answer, and nothing more waiting here.

![Ignoring a sender](sd-unprocessed-ignore.webp "Ignore Sender: just this address or everyone at its domain, why, and whether to dismiss the others waiting from them")

- **This address** - only email from that address.
- **Everyone at** its domain - anyone there, and at its subdomains. Each says how many more are waiting from it.
- **Why** - a note for your team. Left empty, it says **From Unprocessed Email**.
- **Dismiss the others waiting from them too** - on to start. The one you opened is dismissed either way.

The domain can't be picked here for an address anyone can have, such as at `gmail.com` or `outlook.com`, for a domain a client has, or for a domain where you have contacts - it says why. A contact's own address can't be ignored from here either. An admin can still ignore any of those, in [Ignored senders](/admin/tickets#ignored-senders), which lists everyone ignored and has **Stop Ignoring**.

## How long they're kept

Sorted and dismissed email is kept 30 days, so you can see what happened to it. Email nobody sorts goes after 90 days. Its copy goes with it - the email itself stays in the mailbox's **ITFlow** folder.
