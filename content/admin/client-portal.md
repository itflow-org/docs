---
title: Client portal settings
description: Two-step sign-in for portal contacts, letting people sign up, signing in with an identity provider, and announcements on every client's portal home page.
where: Admin > Settings > Security, Admin > Settings > Modules, Admin > Announcements
access: Admins
---

The client portal mostly looks after itself: who sees what comes from each contact's roles (see [Giving contacts access](/portal/access)), and your request forms come from [ticket templates](/admin/ticket-templates#client-portal). The admin side has four things, each where its kind of setting is.

## Two-step sign-in

Switch on **Client contacts must use it**, under **Two-step sign-in** in **Admin > Settings > Security**, and contacts who sign in with a password are asked for a code from an authenticator app too. Anyone who hasn't set it up is taken to set it up before anything else. A contact who signs in with a [passkey](/portal/access#signing-in-safely) has met it already. Contacts who sign in with Microsoft 365, Google Workspace or Nextcloud are left to it, and those who sign in with their mail password are asked for the code too - see [Identity providers](/admin/identity-providers#two-step).

If a contact loses their phone, turn it off for them from their contact page - see [Giving contacts access](/portal/access#signing-in-safely). To see who has it on, and who signs in with a password alone, show **No two-step** on [Admin > Users > Client portal](/admin/users#client-portal).

## Signing up {#signing-up}

Switch on **Let people sign up**, under the client portal in **Admin > Settings > Modules**, to let the people at a client make their own portal account from the sign-in page, with an address at one of the client's domains. It's off for every client until you turn it on for one, with **Let them sign up** on the client's **Contacts > Invites**. Under the switch are the clients that let people sign up, and their domains.

They prove their address with an emailed link, and join as a plain contact who sees the tickets they raise. You and the client's primary contact are told. See [Invites and signing up](/portal/invites#sign-up).

## Signing in with an identity provider {#identity-providers}

Contacts can sign in to the portal with their Microsoft 365, Google Workspace or Nextcloud account, or with their mail password, instead of a password of their own. Set it up in **Admin > Integrations > Identity Providers**, with **Client contacts** switched on - see [Identity providers](/admin/identity-providers).

To have a contact sign in only that way, with no password here, set their **Login** to **Only with** the provider.

## Announcements {#announcements}

An announcement shows at the top of the portal's home page - planned maintenance, a holiday closure, a security warning - to every client, or one. They're in **Admin > Announcements**, with the [banners](/clients/banners) your team sees - an announcement can be shown to both.

1. Click **New Announcement**.
2. Pick where it's **Shown**: **In the client portal**, or **Both** to show it along the top of your agents' pages too.
3. Give it a **Title** and a **Message** - what's happening, when, and what they need to do. Web addresses become links.
4. Pick how it's **Shown as**: **Notice**, **Heads up** or **Urgent**.
5. Pick who it's **For**: every client, or one.
6. Set when to **Show from** and **Until**. Empty, it shows straight away and until you archive it.
7. Click **Post Announcement**.

![A new announcement](adm-announcement-new.webp "New Announcement: where it shows, what to tell clients, how loudly, and for how long")

The list shows what's showing or still to come, and **Archived**, the box button beside the filters, the ones that are over. **Shown anywhere** narrows the list to those in the client portal, or those agents see.
