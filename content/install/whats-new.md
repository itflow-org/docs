---
title: What's new in ITFlow
description: The highlights of every ITFlow release, newest first, and the releases that need a step of their own when you update past them.
---

Every release of ITFlow, newest first, with the changes your team will notice. The full notes for each one - every fix, and the detail for developers - are in the [changelog on GitHub](https://github.com/itflow-org/itflow/blob/master/CHANGELOG.md), and **Admin > Update** shows the notes for each release between yours and the newest. To update, see [Updating ITFlow](/install/updating).

Releases are numbered by year and month, such as 26.12. The releases in between add a third number, so 26.12.2 is the second release after 26.12.

## Releases that need a step of their own {#steps}

Most releases need nothing but the update itself. The ones below need something more. If your update takes you past one of them - from an older version, say - do its step too, in order.

| Release | What to do |
|---|---|
| [26.12.14](#v26-12-14) | If you keep a client record for your own company, the update stops billing it: its tickets that aren't invoiced yet, and its recurring tickets, become not billable - invoice any you mean to bill before you update - and its vendors move to your own. A vendor there with the same name as one of yours is in **Ours** twice afterwards - vendors can't be merged, so tidy those by hand. If you have offices, they become that record's locations; with none picked as your own, the update picks the client named after your company, or makes one. See [Your own company](/clients/clients#your-company) and [Offices](/admin/settings#offices). |
| [26.12.13](#v26-12-13) | Tickets waiting in **Unbilled Time** can bill differently: an after-hours rate now goes by when the time was worked, not when the ticket was opened. Bill any whose after-hours time you've already agreed with the client before you update, or check their hours in Unbilled Time after. See [Time after hours](/billing/unbilled-time#after-hours). |
| [26.12.12](#v26-12-12) | If you uploaded your own browser tab icon, the update deletes it - add a **Square logo** in **Admin > Settings > Company Details > Branding**, which is the tab's icon now. See [Logo and branding](/admin/settings#branding). API scripts that raise tickets without `ticket_contact_id` and want the client's primary contact on them send `ticket_primary_contact` as `1` - see [Create](/api/tickets#tickets-create). API scripts that invoice a quote raised from a ticket send `ticket_covered` as `1` when the quote's price covers the ticket's time - left out, its time stays to bill - see [Accept, decline and invoice](/api/billing#quotes-accept). |
| [26.12.10](#v26-12-10) | Before you update: recurring invoices set to leave their invoices as drafts start emailing them to the client, as every recurring invoice now does - including ones made or changed through the API, which no longer reads `auto_send`. A contract with **Unlimited support hours** and an **After hours** rate starts billing tickets opened outside business hours at that rate - clear the rate on any that should cover after-hours work. See [Unlimited support hours](/billing/prepaid-hours#unlimited). |
| [26.12.9](#v26-12-9) | API scripts that send or read a credential's `credential_asset_id` or `credential_contact_id`, an asset's `asset_contact_id`, a contact's `contact_location_id` or a certificate's `certificate_domain_id`, use `credential_asset_ids`, `credential_contact_ids`, `asset_contact_ids`, `contact_location_ids` and `certificate_domain_ids` instead - see [Credentials](/api/documentation#credentials-create), [Assets](/api/documentation#assets-create), [Contacts](/api/clients#contacts-create) and [Certificates](/api/documentation#certificates-create). Scripts that send or read a vendor's `vendor_contact_name`, `vendor_contact_phone` or `vendor_contact_email` use [vendor contacts](/api/clients#vendor-contacts) instead. Coming from Mountaineer IT's build with Outlook calendars connected: [set up the app](/admin/calendar-sync#setup) in **Admin > Integrations > Calendar Sync**, then each technician clicks **Reconnect** under **Account > Calendar**. |
| [26.12.8](#v26-12-8) | Bookmarks to the Unbilled Work, Geography and Credential Rotation reports, and to Import Statement and Import Deposits from before, stop opening - use [Unbilled Time](/billing/unbilled-time) and the new [Import Statement](/finance/importing-statements). |
| [26.12.7](#v26-12-7) | Some settings are gone or have moved - if you had changed one, see [Fewer settings](#v26-12-7-settings) for what it does now and where it is. The login key is gone: agents sign in at `/login.php`. API keys go only in the `X-API-Key` header - move any script still sending one in the address first. |
| [26.12.6](#v26-12-6) | Before you update, check **Admin > Settings > Modules**: a module switched off now leaves ITFlow completely, its nightly work included. With **Invoicing and accounting** off, no recurring invoices are made, no autopay is charged and no payment reminders go out; with **Ticketing** off, no recurring tickets are raised. Switch on any you still use. See [Modules](/admin/settings#modules). |
| [26.12.3](#v26-12-3) | On nginx, add `location ^~ /uploads/mail_unprocessed/ { deny all; }` beside the other private folders - it holds copies of email kept for Unprocessed Email. Apache reads ITFlow's own `.htaccess` and needs nothing. See [Install by hand](/install/manual). |
| [26.12](#v26-12) | Send API keys in the `X-API-Key` header instead of in the address. A key in the address still works, but ends up in your web server's logs - once a script sends it in the header, give it a new key. |
| [26.09](#v26-09) | Coming from 26.08 or earlier: update the files as usual, then run the database update [from the command line](/install/updating#command-line) one last time. From then on, **Admin > Update** does both. |
| [26.08](#v26-08) | Take your old ITFlow lines out of the crontab, update the files, run the database update from the command line, then add the one new cron line. Every API key is deleted, as keys now act as a user - make new ones. |
| [25.12](#v25-12) | Install PHP's XML extension (`sudo apt install php-xml`), which documents need. |
| [25.11](#v25-11) | The old cron scripts in `scripts` are gone - use the ones in `cron`. (26.08 later replaces them all with one line.) |
| [25.10](#v25-10) | The agent pages moved from `/user/` to `/agent/`. Update bookmarks and any custom code. |
| [25.09](#v25-09) | Update from the command line. AI settings are reset, so set your AI provider up again, and the `xcustom` folder is now `custom`. |
| [25.06](#v25-06) | Earlier versions of documents are deleted, as versions are now kept a new way. |
| [25.03](#v25-03) | Update from the command line, files and then the database. |
| [25.02](#v25-02) | The cron scripts moved to the `scripts` folder - point your cron lines at them. |
| [25.01](#v25-01) | The client portal moved from `/portal` to `/client`, and guest links to `/guest`, so links in older emails stop working. Sign-in with Microsoft Entra ID needs its redirect address changed to `/client`. |

## 26.12.14 {#v26-12-14}

- **Your own company isn't billed.** The client record set as your own in **Admin > Settings > Company details** is marked **Your company**. It has no **Billing** in its menu, it isn't offered when you pick a client for an invoice, quote, contract, expense or trip, and its tickets are your own work, as internal ones are - never billable. Its contacts in the client portal, your own staff, have no Billing, and it can't be archived or deleted. See [Your own company](/clients/clients#your-company).
- **Every install can have one.** Setup makes your own client record, named after your company. An install without one says so in Company details - pick yours, or click **Create One**. Picking a record makes its tickets that aren't invoiced yet not billable and moves its vendors to yours, so **Save** asks first, saying how many. See [Company details](/admin/settings#company-details).
- **Your company's work in one place.** Your own client record's **Tickets**, **Recurring Tickets** and **Projects** list your internal ones beside its own, its **Calendar** has your company's events, and its menu has **Expenses** - the company's expenses, recurring expenses and trips. See [Your own company](/clients/clients#your-company).
- **One list of your vendors.** Your own client record has no vendors of its own: its **Vendors** is the same list as **Ours**, and its assets, licenses, tickets and documentation pick from it. One of your vendors shows what that record has from it. See [Vendors](/clients/vendors).
- **Offices are locations.** Your other offices are your own client record's locations - added, changed and archived like any client's - and the **Offices** tab is gone from Company details. The offices you had are there already, with the agents, invites and purchase orders in them. See [Offices](/admin/settings#offices).
- **Agents and their contact.** Link an agent to their contact on your own client record with **Contact** on Edit User. Their title, department, phones and devices are kept on the contact and show on their quick look and profile, and New Ticket on your own record picks their contact. See [Their contact](/admin/users#contact).
- **An agent's own email is their ticket.** An agent's email to the support mailbox - not a forward - is a ticket on your own client record, as their contact, whichever address they wrote from. See [Email to ticket](/admin/tickets#email-to-ticket).
- **Signatures with your title and phone.** `{title}`, `{department}`, `{phone}` and `{mobile}` in a signature are filled in from the agent's contact when a reply is emailed. See [Profile](/getting-started/account#profile).
- **Merging says what it changes.** **Merge into Another Client** says first what merging does when either client is your own record - the tickets that stop being billable and the vendors that become yours. See [Merge duplicate clients](/clients/clients#merge).
- **Vendors stay picked.** Saving an asset, license or ticket keeps its vendor when the vendor isn't the client's any more, rather than clearing it.
- **Fixes:** A client's email forwarded from Apple Mail that is itself a forward is read as the client's, rather than as from whoever sent it to them, when the mail server makes the email's plain text itself. An email address with an apostrophe in it, such as o'brien@, signs in - it was turned away as an incorrect username or password, for agents and client contacts. A client's name with an apostrophe or an & reaches Stripe as it's written - in a payment's description and as the customer's name - rather than with a backslash or HTML codes, and so do the name and email of whoever set up card payments. App Logs entries about email, and the message after assigning an income category or deleting a note, no longer show a backslash before an apostrophe. A client's abbreviation is the same whether ITFlow makes it in Add Client, onboarding or an import. In dark mode, the columns picked on Import Statement's Columns step can be read, and red, amber, blue and grey rows keep the dark table's shades when striped or pointed at. The question before deleting or changing something shows its name as plain text.

## 26.12.13 {#v26-12-13}

- **After hours goes by when you worked.** Time worked outside business hours bills at the after-hours rate going by when each note's time was worked, rather than when the ticket was opened - a ticket opened at 2 PM and worked on at 10 PM bills the evening after hours, and a note that runs past closing is split there. Unbilled Time, Add Unbilled and a ticket's **Invoice** show it with a moon and a second hours box, and it's billed on a line of its own beside the usual hours. See [Time after hours](/billing/unbilled-time#after-hours).
- **Asset labels.** **Print Label** on an asset, or **Bulk Action > Print Labels** on the assets list, prints labels to stick on devices - the asset's name and serial number with a QR code that opens it, or a barcode that search finds - on Letter or A4 label sheets, or a Dymo or Brother label printer. Scan a label's barcode into search and the asset opens. **Admin > Settings > Company Details > Branding** sets what else goes on them: your logo, name, phone and support email. See [Print labels](/documentation/assets#labels).
- **Texting through Twilio.** Twilio is a texting provider beside Skyetel - texts to your Twilio number open tickets and reply on them, and agents and ITFlow text back through it. A text Twilio couldn't deliver shows as failed, with why. See [Text messaging](/admin/text-messaging#twilio).
- **Your subject on a forwarded email.** Forwarding a client's email to support with a subject of your own - when theirs says only "hey" - gives the ticket yours. See [Forwarding a client's email](/admin/tickets#forwarded-email).
- **Why a forward wasn't the client's.** When a forwarded email becomes the technician's own ticket, **Try an Email** and the app logs say why - most often, it came from an address they don't sign in to ITFlow with. See [Forwarding a client's email](/admin/tickets#forwarded-email).
- **Pictures from web pages stay.** A GIF or picture copied from a web page into a reply, a note or a ticket's details is kept with the ticket, so it shows on the ticket and in the email, still moving, rather than as an empty box. See [Pictures in a ticket](/service-desk/working-a-ticket#pictures).
- **Ports share their VLANs.** Picking the port an interface is plugged into fills in its network and VLANs from the other end, and saving fills in the other end's from it, where they're empty - so you set them on one side only. A cable whose two ends don't agree is amber on the port map. See [Network interfaces](/documentation/assets#network-interfaces).
- **Trunk ports.** An interface's VLANs are **Access** and its one VLAN, or **Trunk**, the VLANs it carries and its native one, picked from the client's networks by their VLAN or typed. The asset's Interfaces list names a trunk's VLANs by their networks, and a network's **Devices** tab lists the trunks carrying its VLAN. See [Network interfaces](/documentation/assets#network-interfaces).
- **One bar under the reply box.** The time worked, when it was worked and **Send** share one bar, half the height it was. See [Reply to the client or your team](/service-desk/working-a-ticket#reply).
- **Fixes:** In Firefox, the time worked takes only the room its boxes show, rather than pushing when it was worked and **Send** aside. A ticket with no replies says *No replies yet* once on its **Public** and **Internal** tabs. A client's email forwarded from Outlook in Italian is read as the client's, as in the other languages. A client's email forwarded from Apple Mail is read as the client's when ITFlow gets only its formatted version, as from some mail servers. On a network's **Devices** tab, both ends of a cable on the network show what they're connected to, rather than one of them showing **-**.

## 26.12.12 {#v26-12-12}

- **The ticket's details back on the right.** Status, priority and who it's assigned to are the first rows of Details, with **Assign to Me** under the assignee and the technicians helping as faces beside the name. Details is shorter: the due date sits under the SLA, and the time logged, billing and prepaid hours are one **Time** row. The site is in the Contact card, and related tickets and the others open for the same contact or asset are a **Tickets** tab on Linked. See [Details](/service-desk/working-a-ticket#details).
- **Tasks on the right.** A ticket's tasks are a **Tasks** card under Details - how many are done over a bar, what's still to do, a line to add the next one, and the done ones folded away. <kbd>T</kbd> goes straight to it. See [Tasks](/service-desk/working-a-ticket#tasks).
- **One timer at a time.** Starting a ticket's timer pauses the one that was counting and says which, so the same minutes don't go on two tickets. A timer that has counted for 8 hours turns red in case it was left running, a ticket's browser tab starts with its time while it counts, and the tickets list and board show which tickets have a timer. Time worked can be typed in one box - *1:15* or *1.5* hours, or *90* minutes. See [Timers in the top bar](/service-desk/working-a-ticket#timers).
- **Replies go when you send them.** An email or text reply goes as soon as you click **Send Email** or **Send Text** - the 10-second wait under the reply box, with **Undo** and **Send Now**, is gone.
- **Breached means late now.** A ticket whose first response went out late no longer stays **Breached** until it's closed: once you've replied, its **Due** counts down to the resolution target, so the tickets list, its Due order and the dashboard's **SLA breached** show what's late now. The late response is still recorded - on the ticket, in the SLA reports, and under **Response missed** in the tickets list's **SLA** filter. See [Tickets](/service-desk/tickets).
- **Parts on tickets.** **Add a Part** in a ticket's **⋮** menu records the hardware and materials used on it - from your products or typed in, with how many and the asset it went into - and the ticket's **Invoice** bills them with its time, a line each, taking products that track stock off the shelf. Technicians add parts; their prices are for those with Sales access. Parts on done tickets also wait in Unbilled Time and on an invoice's **Add Unbilled Work**. See [Parts used on a ticket](/service-desk/working-a-ticket#parts).
- **People on a ticket.** Link the people at the client a ticket is about - the new starter, everyone an outage hit, the person whose laptop it is - on a **People** tab of its Linked card, or when you raise it. They aren't emailed, unlike the contact and CCs, and the ticket shows on each person's **Tickets** tab, marked **Linked**. The API reads and sets them as `ticket_people`. See [People on a ticket](/service-desk/working-a-ticket#people).
- **Forwarded emails keep everyone on them.** Forwarding a client's email to support now copies in the people they sent it to or copied in, as CCs on the new ticket, so your replies reach them too. See [Forwarding a client's email](/admin/tickets#forwarded-email).
- **CCs at the vendor.** Copy in someone at a vendor you're working a problem with as a CC at the vendor, and they're kept apart from the client: they get only the email replies you put them in **To** for - your words in an email of their own, without the link to the ticket or its conversation - and what they write back is an internal note from the vendor, never passed on to the client. Someone at the ticket's vendor's domain is made one when they're copied in. See [CCs at the vendor](/service-desk/working-a-ticket#vendor-cc).
- **The vendor's emails find their ticket.** An email from the vendor's domain with the ticket's **Their ticket** number in its subject goes on that ticket as a note from the vendor, and **Their ticket** fills itself in from their first email. Anyone at the vendor's domain who emails a ticket is copied in as a CC at the vendor. See [CCs at the vendor](/service-desk/working-a-ticket#vendor-cc).
- **Waiting on the vendor.** An email to someone at the vendor leaves the ticket waiting on them until they answer. If they haven't in the time their SLA gives - or 2 business days - the technician on the ticket is told, once. The vendor card, the tickets list and the board say how long it has waited, and **Add CC** offers the vendor's people from their page and your earlier tickets. See [Waiting on the vendor](/service-desk/working-a-ticket#vendor-wait).
- **Know who it is?** An email from someone who isn't on a ticket is still a stranger's note without its attachments, but **Add as CC** or **Add as CC at the Vendor** under it copies them in and makes it their reply, or the vendor's note, with the attachments. See [Someone who isn't on the ticket](/service-desk/working-a-ticket#stranger).
- **Back to where you were.** A record opened from a list of every client's - a ticket from **Tickets**, say - has that list first in its breadcrumbs, and the arrow at the top of the client menu goes back to it too, with the view, filters and page you left. **All Clients** is at the foot of the client switcher. See [Record pages](/getting-started/lists#record-pages).
- **Every page in the client menu.** Calendar, Services and Trips no longer hide behind **More** while a client has none of them. See [Working inside a client](/getting-started/tour#working-inside-a-client).
- **Logos for light and dark.** Company Details has a wide logo and a square one, each with a version for dark backgrounds. The wide one is on invoices, emails, the sign-in page and the client portal, and on its own at the top of the sidebar; the square one is the browser tab's icon. Until you add yours, ITFlow's show in the sidebar and on the sign-in page, while what your clients get has none, and **Back to ITFlow's Logo** puts them back. See [Logo and branding](/admin/settings#branding).
- **Company Details in tabs.** **Company**, **Offices**, **Branding** and **Localization**, with one **Save** that comes back to the tab you were on. See [Company details](/admin/settings#company-details).
- **Quotes are signed to be accepted.** A client accepting a quote from its link or the portal signs it, as they would a contract - their name and job title, and a signature drawn or typed. The signature goes on the quote and its PDF, with how it was accepted, and the quote's Details show who signed it and when. If the quote changed while they had it open, they're asked to read it again first. See [What the client sees](/billing/quotes#what-the-client-sees).
- **API tickets for no one at the client.** A ticket raised through the API without a contact no longer takes the client's primary contact, so an alert from your RMM or monitoring doesn't reach them. Send `ticket_primary_contact` as `1` to have the primary contact on it. See [Create](/api/tickets#tickets-create).
- **Smaller things.** The picture at the top of the menu under your name opens your account. An asset's location and a contact's sites are links to the location. On the clients list the primary contact's email is under their phone, and the tag picker sits beside the search.
- **Fixes:** In dark mode, a dark theme colour such as navy, black or indigo no longer all but disappears where it's text, an outline or a highlight - **Download PDF** on an invoice, the active tab, links and the steps on a portal ticket - in ITFlow, the client portal and the pages you send clients: those take a lighter shade of it. The six boxes for an MFA code show as the page opens, rather than a plain field first. A note with a day or more on its timer says to type the time you worked, rather than the browser refusing to send it. A client's email in an old email chain, naming another of their tickets that's still open in its subject, goes on that open ticket rather than the closed one. A quote raised from a ticket no longer takes the ticket's time off Unbilled Time without billing it when it's invoiced - **Make Invoice** asks whether the quote covers it. Moving a ticket to another client takes the old client's documents, files and credentials off it. A ticket answered in time after a first-response warning no longer stays **at risk**.

## 26.12.11 {#v26-12-11}

- **A reworked ticket page.** The conversation is a thread - the request first, then each reply under who wrote it, in its kind's colour - with what changed, such as the status or who it's assigned to, as small lines between them. The subject, status, priority, who it's assigned to, category, contact, site and due date change right where they show, and everything done on the ticket happens without the page loading again. A bar at the bottom says when someone else replies or changes it. See [Working a ticket](/service-desk/working-a-ticket).
- **Reply and set the status in one click.** The arrow on the reply's button - **Add Note**, **Send Email** and the others - lists the statuses, so the reply and On Hold or Resolved go together. The button on its own leaves the status as it is, apart from a New ticket becoming Open. See [Reply to the client or your team](/service-desk/working-a-ticket#reply).
- **Files, canned responses and articles on the reply's toolbar.** Attach files with the paperclip, and pick a canned response or a Knowledge Base article from their icons - or type <kbd>/</kbd> for the canned responses where you're typing. See [Use a canned response](/service-desk/canned-responses#use-a-canned-response).
- **Tabs for the work.** Under the reply box are **All**, **Public** and **Internal** for the conversation, then **Tasks**, **Trips** once one is logged, and **History** with the milestones and SLA targets. What ITFlow did on its own - a task done, the ticket re-assigned or closed - is a line there rather than a yellow note - and so are the ones already on your tickets, apart from any with time on them. See [The conversation](/service-desk/working-a-ticket#the-conversation).
- **Documentation linked to a ticket.** **Linked** has tabs for the ticket's assets, documents, files, Knowledge Base articles and credentials, so the runbook, the config and the admin login are a click away while you work it. See [Linked records](/service-desk/working-a-ticket#linked-records).
- **Long tickets stay quick.** A line marks what's new since you last looked, a ticket with more than 40 replies shows the newest 30 with the rest a click away, and a ticket with more than five replies can be searched, or read oldest first. **Pin to the Top** keeps a handover note or how the client wants to be reached at the top for everyone. See [The conversation](/service-desk/working-a-ticket#the-conversation).
- **Keyboard shortcuts.** <kbd>R</kbd> to reply, <kbd>N</kbd> for an internal note, <kbd>M</kbd> to take the ticket, <kbd>S</kbd> for its status, <kbd>Ctrl</kbd> <kbd>Enter</kbd> to send, and <kbd>?</kbd> for the rest. See [Keyboard shortcuts](/service-desk/working-a-ticket#shortcuts).
- **Pages that look and read alike.** Every list has its views and **Archived** beside the search, names in the same dark text, and its row menu in one order. Every record page lines its tile, name and buttons up the same way, a record that's gone says so the same way, buttons are in title case, dates read Dec 6, 2026 and times 2:00 PM, and a question before deleting says what it's about. See [Lists](/getting-started/lists).
- **Favorites in one click.** Assets, licenses, services, networks, documents and vendors have a star beside the name: click it to make the page a favorite, or to take it off.
- **Quieter cron alerts.** A job that runs every few minutes is emailed about once every run has failed for 15 minutes, not for one failure the next run puts right - Microsoft 365 busy for a moment, say. A nightly job is still emailed about the first time it fails. See [Alerts](/admin/maintenance#cron-alerts).
- **Fixes:** **Move to Another Client** no longer leaves what the old client's people wrote readable by the new client. **Update & Reply** leaves each ticket's status as it is and books no time unless you give some. A client replying in the portal or by email rings the assigned agent's bell, merging a ticket with its replies takes the files attached to its request, and the calendar's line for now follows your company's time rather than your computer's clock. A UniFi console that goes offline no longer makes RMM Sync fail - its gateway shows as offline instead. Your logo sits on a white tile in dark mode, so a dark one shows in the client portal, the help center and on invoices. Import Statement keeps a merchant whose name starts with a digit, such as 20i or 3M, and sending email works with a mail server that offers CRAM-MD5 but turns it away. An API key acting as an agent limited to some clients can no longer change the sites of another client's contact.

## 26.12.10 {#v26-12-10}

- **The public help center in search results.** Switch on **Let search engines list it**, under **Public help center**, and Google and the others can find its articles. See [In search results](/service-desk/knowledge-base#help-center-search).
- **Every recurring invoice emails its invoices.** Each invoice a recurring invoice makes goes to the client's primary and billing contacts while outgoing mail is set up - the choice to leave them as drafts is gone, and recurring invoices that were set to make drafts email them from this update on. Its page's **Sending** line says who they go to. See [When the invoices are made](/billing/recurring-invoices#when-the-invoices-are-made).
- **A shorter New Recurring Invoice window.** It asks only for the client, what it's for, how often it bills and the first invoice. A discount and making invoices ahead are set with **Edit** once it has its lines. See [Set one up](/billing/recurring-invoices#set-one-up).
- **Unlimited support hours for business hours only.** Put an **After hours** rate on an unlimited contract and tickets opened outside business hours bill at it, while the rest stay covered. Leave the rate empty and everything is covered, as before - an unlimited contract that already has an after-hours rate starts billing after-hours tickets with this update. A contract with an hourly rate of 0, whose tickets wait in Unbilled Time at $0, now points to it. See [Unlimited support hours](/billing/prepaid-hours#unlimited).
- **A client's time.** When a client is in another time zone than you, their date and time show on their pages, with how far ahead or behind you they are - worked out from their primary location's address. See [Their time](/clients/overview#their-time).
- **Income is now Payments.** The list of money in is **Finance > Payments**, and on a client's pages a **Payments** tab of Invoices. Money in that isn't for an invoice is **New Payment** there, and an **Other payment** in the list. The reports keep the word income. Old links still open it. See [Payments](/finance/payments).
- **Autopay pays what's past due too.** Autopay only charges invoices on their due date, so when a client turns it on, the invoices from that recurring invoice already past due are listed with a box ticked to pay them now, on the same card. See [What's past due](/billing/recurring-invoices#past-due).
- **Passwords in the client's own vault.** For a client that keeps its passwords in its own password manager - Bitwarden, 1Password, Keeper, Passbolt - set a credential's **Password stored** to **External vault** with the link to it there. ITFlow keeps the login, its username and what it's for, but no password or 2FA secret, and shows **External** with the link. See [Passwords in the client's own vault](/documentation/credentials#external).
- **Lists that match.** Every list's search box is the same size, with its filters beside it and its tabs under it - Assets, Contacts, Licenses and Files included. Filters used less fold under **More filters**, which shows how many of them are on. See [Find what you're after](/getting-started/lists#find).
- **Fixes:** **Archive** in a file's menu, and **Restore** on an archived file, work again - since 26.12.8 they opened a blank page. Picking a template with **Unlimited support hours** in a new contract's window hides **Hours included each month**, and the dashboard's **Open and assigned to you** is no longer dark.

## 26.12.9 {#v26-12-9}

- **Re-key the vault.** On an ITFlow set up before this release, the credential vault's key is 96 bits, with credentials encrypted with AES-128. **Re-key the Vault** on [Backups](/admin/maintenance#vault-rekey) makes a new 256-bit key and encrypts every saved credential again with AES-256-GCM, in one go, after a backup. Everyone's copy of the key moves to it by itself; export the master key again after. A new install starts with a 256-bit key.
- **Timesheets.** A module of its own, off until an admin switches it on: everyone has a timesheet for each pay period, with ticket time filled in by itself and other hours on charge codes, submitted and approved - or not, as you choose. **Team** shows everyone's period, who's waiting and who's behind, with reminders. See [Your timesheet](/timesheets/your-timesheet), [Approving timesheets](/timesheets/approving) and [Timesheets and payroll settings](/admin/timesheets).
- **The Payroll report** adds up everyone's hours for a pay period - by charge code, regular and overtime, paid and unpaid, leave left - with a summary and a detail export for your payroll. See [The payroll report](/timesheets/payroll).
- **Leave balances.** PTO, sick leave and any other leave bank, earned each pay period, per hour worked or once a year, with a limit, the year end and a waiting period, and each person's own rate. Closure days fill themselves in on timesheets as holidays, and a timesheet lists the trips and purchases the person paid for themselves. See [Leave](/timesheets/leave).
- **California rules** for the people you switch them on for: start, meal and end times each day, missed or short meal periods and rest breaks with premium pay, California overtime and double time, and a signed timesheet. See [California rules](/timesheets/california).
- **Unlimited support hours.** A contract can cover every billable ticket - after hours too - in place of hours included each month, so none of its time goes to bill. See [Unlimited support hours](/billing/prepaid-hours#unlimited).
- **Percentage discounts** on invoices, quotes and recurring invoices, worked out again as the lines change and leaving out products marked **Never discounted**. See [A percentage discount](/billing/invoices#percent).
- **Minimum commits.** A line can top an invoice, quote or recurring invoice up to a minimum - $300 a month whatever the lines come to. See [A minimum commit](/billing/invoices#minimum).
- **Reply** at the top of a ticket in the client portal takes the contact straight down to the reply box under the conversation. See [Follow a ticket](/portal/tickets#follow-a-ticket).
- **A device assigned to several people.** The front-desk PC reception shares goes on everyone who uses it, and assigning it from a second contact's page no longer takes it off the first. Each of them sees it as theirs in the client portal. See [Add an asset](/documentation/assets#add-an-asset).
- **A contact who works at several sites.** The office manager who covers both offices works at each of them, and adding someone on a location's **People** tab no longer takes them off the other. See [Add a contact](/clients/contacts#add-a-contact).
- **A vendor's contacts.** A vendor can have any number of people - the account manager, a support engineer, billing - under **Contacts** on its page, one of them its main contact. See [Contacts at a vendor](/clients/vendors#contacts-at-a-vendor).
- **A certificate for several domains.** A SAN certificate for `example.com` and `example.net` covers both domains, and one left without domains takes every one its host and names are under. See [Add a certificate](/documentation/certificates#add-a-certificate).
- **One credential on several devices and people.** A password the switches share goes on each switch, and a shared login on everyone who uses it - linking it from a second asset no longer takes it off the first. See [Add a credential](/documentation/credentials#add-a-credential).
- **Your own calendar, synced both ways.** Technicians connect their Microsoft 365 calendar, or one on Nextcloud or any other CalDAV server, under **Account > Calendar**: their bookings and calendar entries go into it, ITFlow wins when one is changed there, and their appointments come back as busy times on the calendar and Dispatch. See [Calendar sync](/admin/calendar-sync).
- **Book a time from Dispatch's Week view.** Rest on a technician's day while dragging and it opens larger beside it - drop on the time. See [Week](/service-desk/dispatch#week).
- **Pages open faster after the first** on Apache: browsers keep ITFlow's scripts, styles, fonts and pictures, and pick up an update straight away.
- **Security updates** to the text editor and the email sender, from their makers. When ITFlow can't reach or sign in to the mail server, [the mail queue](/admin/mail#the-mail-queue) says why - a certificate that couldn't be checked, or the server's reason for turning down the password.
- **Fixes:** a contract that renews on a day other than the 1st no longer stops covering tickets part way through the month, a billable ticket with no time is covered by prepaid hours instead of waiting in Unbilled Time at 0.00, deleting a client deletes everything that was only theirs, **Select all** with hundreds of rows ticked opens its Bulk Action window again, Microsoft 365 mail says so when Microsoft refuses the app's client secret and keeps **The app has** when you save before connecting, **Old cron lines** no longer lists cron lines for your own scripts, every asset type with an IP address has **NAT address**, merging a booked ticket cancels its booking, internal tickets' time isn't billable on timesheets, a project's ticket kept apart can't be given an SLA on Edit Ticket, and in dark mode an email's own black text is readable on the ticket.

## 26.12.8 {#v26-12-8}

- **Shorter menus.** **Recurring** is a tab of **Tickets** and of **Invoices**, **Unbilled Time** a tab of **Invoices** - and inside a client, so is **Income** - **Transactions** a tab of **Accounts**, **Certificates** a tab of **Domains**, **Racks** a tab of **Assets**, **Texts** a tab of **Calls**, and **Recurring** and **Trips** tabs of **Expenses** - in the main menu, a client's menu and Across clients. A client's audit log and shared links open from their **Overview**. See [Finding your way around](/getting-started/tour).
- **A shorter dashboard.** **To bill** is one tile for the tickets, expenses and trips waiting for an invoice, and **Expiring soon** one for the domains, certificates, licenses and warranties running out in the next 30 days - opening Renewals & Expirations. The latest income and expenses, the trips chart and expenses by vendor are gone - their pages and reports have them. See [The dashboard](/getting-started/tour#the-dashboard).
- **21 reports in place of 35.** Profit & Loss, Income, Expenses, Tax Collected, Ticket Overview and SLA Performance have tabs for what were reports of their own - the budget, by client, by vendor, the tax package, and open tickets by age - and the five template reports are one, **Template Usage**. **Unbilled Work** is gone - [Unbilled Time](/billing/unbilled-time) has the same - and so are **Geography** and **Credential Rotation**, which is the **Not changed in 90 days** tab of [Credentials](/documentation/credentials). See [Reports](/finance/reports).
- **One Import Statement** brings in a statement's money out as expenses and its money in as income, with a tab for each, in place of Import Statement and Import Deposits. See [Importing statements](/finance/importing-statements).
- **Preferences** lose **Calendars start on** - weeks start on the day your company's language starts them, Sunday in the US - and **Rows on a list**, which the foot of every list sets as before. See [Preferences](/getting-started/account#preferences).
- **One Edit window for a bulk change.** Ticking rows and picking **Edit** in Bulk Action sets several things at once, each left as it is unless you pick something for it - in place of Assign, Set Priority, Set Category and the rest, one window each. Tickets (and a project's tickets), recurring tickets, assets, an asset's interfaces, contacts, clients, projects, expenses, income, trips and recurring invoices have it, and the windows Services, Networks and Domains already had are named **Edit** too. A text or date field has **Clear**, to empty it on all of them. See [Edit several at once](/getting-started/lists#bulk-edit).
- **New Document starts from a template** - pick one under **Start from a template** and it brings what it says and asks for what it needs, in place of the separate Document from Template window. See [Start from a template](/documentation/files-and-documents#start-from-a-template).
- **Credentials lose the With 2FA tab** - **No 2FA** is the one to act on, and the rest of **All** have it. The licenses' **New from Template** menu item is gone too: New License opens on its template picker as before.
- **Invoice emails say when autopay pays** - which card and on what day, with the card fee when the client pays one and nothing for them to do, so they don't pay it twice. See [What the client sees](/billing/invoices#what-the-client-sees).
- **Fewer windows.** **Edit Ticket** changes a ticket's contact, vendor and project - the Contact card's pencil opens it, and **Change vendor** and **Change project** open it on its **Related** tab. One **Merge** window merges one ticket or several, one **Move** window moves files and documents, one or many, and **Add Unbilled Work** puts an invoice's tickets, expenses and travel on it, a tab each. A document's **Show in client portal** happens straight away, with **Undo**. See [Linked records](/service-desk/working-a-ticket#linked-records), [Move things between folders](/documentation/files-and-documents#move) and [Add unbilled work](/billing/invoices#add-unbilled-work).
- **Quick Send is gone** from invoices and quotes - **Send** opens its window with the client's contacts ticked, so it's one more click. **Send by Email** in Bulk Action still sends several at once.
- **Dispatch is a tab of the Calendar**, out of the Support menu - with the calendar switched off, it's in the main menu in its place. Its **This week** section is gone: the **Ticket Overview** and **SLA Performance** reports have the team's numbers, over any period. See [Dispatch](/service-desk/dispatch).
- **Shorter tiles.** The dashboard's **To pay back** is one tile for the expenses your team paid for themselves and the driving they did in their own vehicles. A client's overview has one **Expiring** tile, one **Missing** - the documents, licenses and vendors it should have - one **Reviews due** and one for contracts **ending or renewing**. The invoices' **Drafts left a week** tab is gone - the **Draft** tab's count turns amber when there's one. See [Needs attention](/clients/overview#needs-attention).
- **Edit windows do more.** **Edit Ticket** sets a ticket's assets too - **Change assets** opens it on **Related** - and the tickets' bulk **Edit** sets the project, in place of Add to a Project. **Edit Credential** changes a password, with its generator, in place of Change Password, and a license's **Seats** open **Edit License** on its Seats tab. Import Statement's remembered merchants and payers are one window, a tab each. See [Change a password](/documentation/credentials#change-a-password) and [Importing statements](/finance/importing-statements).
- **Offboard & Archive** is how one client is archived, from its menu or its row on the clients list. Archiving leaves recurring tickets raising tickets and shared links working, so the window stops those in the same go - untick them and it only archives, with Undo. Edit Client no longer starts a contract: **New Contract** on the client's Contracts does. See [Archive a client](/clients/clients#archive).
- **Fewer menu items.** An invoice's and a quote's **PDF** opens in a new tab, to print or save, in place of Download PDF and Print. Vendors lose **New from Template** - New Vendor's picker is at its top - and the Expenses menu **Recurring Expenses**, a tab already. A resolved ticket's menu leaves **Create Invoice** to its **Invoice** button, and the tickets list, the board, Projects, Services and Networks lose **Open in a New Tab**: Ctrl-click or middle-click the name. Archiving a note on an asset or contact has **Undo**.
- **Favorite, not Star.** Credentials, domains, certificates, services, networks and vendors are made a **Favorite**, with a **Favorites** tab, as assets, licenses and documents already were. A ticket's SLA plan is picked on **Edit Ticket**'s **Planning** tab - the SLA row's pencil opens it there. Networks and Services switch to their archived ones with the **Archived** button by the filters, as every other list does, a client's Invoices menu shows **Statement PDF** only where **Send Statement** can't be used, and an invoice's Payments card leaves adding one to **Add Payment** at the top. See [SLAs](/service-desk/working-a-ticket#slas) and [Statements](/billing/reminders-and-statements#statements).
- **One way to each thing.** A row's menu no longer has **Open** where clicking its name or date opens the same - invoices, quotes, contracts, recurring invoices, products, expenses, income, trips, recurring expenses and documents - nor **Quick Look** on credentials, domains and certificates, whose name opens it. Projects and Accounts switch to their archived ones with the **Archived** button, as every other list does. The client's **⋮** menu leaves **New Ticket** and **New Project** to the button on the Overview, the client's Tickets and Projects, and a contract has one **Send to Sign** - at the top while it's a draft, on its **Signing** card once it's active. Edit Client and Edit Product leave the notes to the Overview's **Quick notes** and the product's **Notes** card, which save as you click away. Bulk **Delete** on Expenses, Income and Trips, and an archived file's **Delete**, ask in the same prompt as every other Delete. See [Projects](/service-desk/projects) and [Sending a contract to sign](/billing/contract-signing#send).
- **The public help center in dark mode, with its categories down the left.** It's light or dark as the reader's device is set, with a button to switch, and the choice is shared with the client portal. Every category is listed down the left, however many there are - nine no longer leave some cut off - and on a phone they're one list under the search box. The portal's **Help** lists them the same way. See [The public help center](/service-desk/knowledge-base#help-center).
- **Project phases.** A project's work in stages - survey and design, build, cutover - each with its dates, budget of hours and tickets, marked complete on its own and billed in one go: **Bill** in a phase's menu puts its done billable tickets on an invoice, one line for the phase or one a ticket. Tickets are grouped by phase on the project's page and Timeline, a ticket's **Phase** is on New Ticket and Edit Ticket, and project templates bring their phases, laid out in days from the project's start. See [Phases](/service-desk/projects#phases).
- **A ticket's pictures, and Save to Files.** A picture attached to a ticket shows as a thumbnail and opens full size over the ticket, the arrows going through its pictures. **Save to Files** beside any file it has puts a copy in the client's Files - in a folder, linked to the ticket's contact or assets - and the file says **In Files** after. See [A ticket's files](/service-desk/working-a-ticket#attachments).
- **Internal tickets.** Like a project, a ticket can be your own work: pick **Internal**, first in New Ticket's client list. It has no contact, assets or site and is never billable, and recurring tickets can be internal too. **Move to Another Client** makes a ticket internal, and the tickets list filters by **Internal** - and by **No client**, for an email or text from someone who isn't a client yet, which now says so with **Pick a Client**. See [Internal tickets](/service-desk/new-ticket#internal).
- **Restore the master key from the command line.** When no agent's copy of the vault key opens any more, `scripts/master_key_restore_cli.php` gives one back from the key **Export the Master Key** showed, checked on your saved credentials before anything is written. See [Restoring the master key](/admin/maintenance#master-key-restore).
- **And a few more.** A contract renewing or ending soon, and a project ready to close, leave **Renew** and **Mark Complete** to the button at the top of the page, and a vendor that differs from its template has **Update from Template** on its banner alone. **Redact** is on a client's replies and on a closed ticket - your team's own replies on an open one have **Edit or Change Type**. **New Folder** is in the menu beside **Upload**. Edit Asset and Edit Contact leave the notes to the **Quick notes** on the page, and every list's button for ticked rows is **Bulk Action**. See [A reply after it's posted](/service-desk/working-a-ticket#edit-reply).
- **Fixes:** setting a password while your credentials aren't open no longer loses an agent's copy of the vault key (see ["Your vault session has expired"](/install/troubleshooting#vault-expired)), a ticket's SLA plan changed by hand is no longer put back the next time the ticket is edited, an invoice's page and the client portal no longer say autopay will charge an invoice it won't, and a ticket of another client's put on a client's project before 26.11 stays on it when the ticket is edited.

## 26.12.7 {#v26-12-7}

- **Fewer settings, on fewer pages.** 43 settings nearly everyone left alone are gone, each now working the way most had it, and four switches are gone into the setting they switched on - a late fee of 0% is none, say. Eight settings pages are in others, Admin > Settings has 6 entries in place of 16 - **Tickets** holds its statuses, SLAs and email rules as tabs, and **Billing** invoices, quotes, purchase orders, taxes and payment methods - and the admin menu is shorter: **Users**, **Lists**, **Integrations** and **Update** each hold pages that were entries of their own, as tabs, and **Email Rules** and **Announcements** stand in for four more. Find a setting finds the settings on admin pages too. See [Fewer settings](#v26-12-7-settings) below.
- **Your own start page, ticket timer, ticket emails and board order.** Each agent picks the page ITFlow opens on, whether a ticket's timer runs from opening it, whether they're emailed tickets assigned to them and clients' replies on tickets they help on, and whether the board is sorted by priority or by hand - and each admin whether they get the weekly summary. See [Preferences](/getting-started/account#preferences) and [Sort the board](/service-desk/tickets#sort-the-board).
- **Integrations** - one page for everything ITFlow connects to, each saying whether it's set up and with what. See [Integrations](/admin/integrations).
- **Round time** is one list - to the nearest 15 minutes, up to the next 6 minutes and so on - in place of **Round to** and **Rounding**. See [Time and expenses](/admin/billing#billing-time).
- **Fewer headings and tabs.** Tickets' **Working a ticket** has who gets a ticket, whether it bills and when it closes; Invoices and Billing has **Payments and answers**, **Reminders, late fees and statements** and **Time and expenses**; Company details has **Logo and branding**, and Security one **Links** section. Mail has four tabs - who email comes from is on **Sending**, as **Sent from**, and each test is under what it tests. The Settings overview is one set of tiles. See [Mail](/admin/mail) and [Settings](/admin/settings).
- **The admin menu**: **Settings** is a heading like Setup, its entries always showing, and **Maintenance** comes last.
- **Find a setting finds them all** - business hours, tax rules, cron alerts, the backup schedule, the default labor cost and the rest kept on their own admin pages - and so does the search in the top bar. See [Settings](/admin/settings).
- **Delete archived records for good** - contacts, logins, locations, domains, networks and the rest - with **Full** access to them, as for assets and tickets. See [Deleting for good](/getting-started/lists#delete).
- **Announcements to agents, the portal or both**, from one list in **Admin > Announcements**. See [Announcements](/admin/client-portal#announcements).
- **Fixes:** UniFi devices come in with their model as Ubiquiti sells it, such as UCG-Fiber (see [What comes in](/admin/network-platforms#what-comes-in)), the Ticket Email Parser connects again when the mail server closes the connection (see [Server closed the connection](/install/troubleshooting#email-parser-eof)), CrowdSec and other web application firewalls no longer block a post for what's typed in it - a subject that starts with "schedule", or SQL in a subject or a task (see [Blocked by a web application firewall](/install/troubleshooting#waf)) - and the tickets board's columns can only be moved by someone who can change tickets.

### Fewer settings {#v26-12-7-settings}

If you had changed one of these, here is what it does now:

- **Defaults** - a new event goes on your first calendar, and a new transfer starts with the accounts of the last one.
- **Tickets** - an email or text reply waits 10 seconds with **Undo**. Ticket emails ask for replies at the mailbox ITFlow reads whenever email to ticket is on. A new ticket by text is answered with its number, unless texting is Receive only. A quick ticket starts as New Ticket does, with its timer running from **Create** - only the button's switch is left. The tickets page opens as each agent last left it, and anyone who can change tickets can move the board's columns.
- **Projects** - project tickets kept apart are purple on the calendar.
- **Quotes** - a line's Edit window has buttons for 15, 20, 25 and 35%, and a line's picture always shows.
- **Invoices and billing** - a lead that pays becomes a client, autopay clients are emailed before their card runs out, reminders carry on every 30 days after the last day set, statements go on the 1st, and billing emails carry their PDF - untick **Attach the PDF** in the Send window to leave it off one. Mileage goes under the category it went under before.
- **Notifications** - domain expiry alerts, the bell notice when someone assigns you a ticket, the weekly summary on Mondays, and a reminder text the day before a visit.
- **Security** - passkeys always sign in, and admins are told after 10 failed sign-ins.
- **Warranty Lookup** - Lenovo is always asked, when someone clicks the lookup button.
- **Logs** - the app logs are kept 90 days, and forwarding sends every audit log entry and the app logs' warnings and errors.
- **SLAs** - an agent is warned when 75% of a target is gone. **Cron** alerts are always emailed.

And the switches folded into what they switched - the update clears what an off switch left behind, so nothing comes on that wasn't:

- **Late fees** - **Each late fee** of 0% is none.
- **Payment reminders** - no days set is no reminders.
- **Purchase order approval** - **Approve purchase orders over** empty is no approval, and 0 is every purchase order.
- **Sending logs on** - a server set is sent to; empty is none.
- **Quotes' From address** is now the **Billing** one under [Sent from](/admin/mail#from-addresses), for invoices and quotes alike. Where invoices had none, the quotes' is kept.

The **login key** is gone too: agents sign in at `/login.php` like everyone else, and an address with `?key=` still opens the sign-in page. If you used it to keep the agents' way in out of sight, make sure every agent has two-step sign-in - you can [require it](/admin/users#two-step-sign-in).

These settings pages are now in others - bookmarks to them stop opening:

- **Theme** and **Localization** - in [Company details](/admin/settings#branding), as **Branding** and **Language, currency and timezone**.
- **Projects** - in [Tickets](/admin/tickets#ticket-settings), as **Projects**.
- **Knowledge Base** - in [Modules](/admin/settings#modules), as **Public help center**.
- **Client Portal** - two-step sign-in for contacts in [Security](/admin/security#two-step-sign-in), signing up in [Modules](/admin/settings#modules), and announcements in [Announcements](/admin/client-portal#announcements).
- **Telemetry** - on [Maintenance > Update](/admin/maintenance#telemetry), as **Nightly report**.
- **Defaults** - in [Invoices and billing](/admin/billing#rates), as **Rates and terms** and **Accounts**. The payment methods payments and expenses start with are set in [Payment methods](/admin/billing#payment-methods) alone.
- **Notifications** - **Email clients about their tickets** in [Tickets](/admin/tickets#emails-about-a-ticket), under **Emails about a ticket**; **Texts to clients** on [Text Messaging](/admin/text-messaging#texts-to-clients); the weekly summary in each admin's own [preferences](/getting-started/account#preferences).
- **Labor Costs** - in [Users](/admin/users#labor-costs). **Email Routing** and **Ignored Senders** - in [Email Rules](/admin/tickets#email-rules). **Agent Banners** - in [Announcements](/clients/banners#admin).

The admin menu's pages that became tabs keep their addresses, so bookmarks to them still open: **Roles** and **API Keys** are under **Users**; **Tags**, **Categories**, **Asset Types** and **Custom Links** under **Lists**; **Payment Providers**, **AI Providers**, **Text Messaging**, **RMM Providers**, **Network Platforms**, **Phone Systems**, **Warranty Lookup** and **Identity Providers** under **Integrations**; and **Debug** under **Update**. In Settings, **Ticket Statuses**, **SLAs** and **Email Rules** are tabs of **Tickets**, and **Quotes**, **Purchase Orders**, **Taxes** and **Payment Methods** tabs of **Billing**, beside Invoices and Billing.

These settings moved, and the update puts what you had there:

- **Start page** and **Start the timer on opening a ticket** - each agent's own, in [Preferences](/getting-started/account#preferences). Everyone gets what the company had.
- The **"Ticket assigned"** and **"Resolve - no response"** messages - in [Mail > Previews](/admin/mail#wording), with **Edit Wording**.
- **Email quote answers to** and **Email invoices paid online to** - one [Email billing notices to](/admin/billing#billing-notices). The invoices' address is kept, or the quotes' where invoices had none.
- **Ticket assigned - by email** and **Client replies to agents helping** - each agent's own, in [Preferences](/getting-started/account#preferences). Everyone gets what the company had.
- **Order tickets by hand on the board** - each agent's own, from the board's [sort menu](/service-desk/tickets#sort-the-board). Everyone gets what the company had, and the order already dragged is kept.
- **Email a summary of the week** and **Send it to** - each admin's own **Email me the weekly summary**, in [Preferences](/getting-started/account#preferences). The admins it went to keep getting it. An address that isn't an admin's is named in the [app logs](/admin/logs#app-logs) - forward the summary to it from an admin's mailbox.
- **White-label key** - in [Company details](/admin/settings#branding), under **Branding**, rather than Modules.

And five more are gone:

- **Show the Quick ticket button** - it's there for everyone who can make tickets.
- **Email the invoices recurring invoices make** - each recurring invoice's **When it is made** decides. Where this was off, every recurring invoice is set to **Leave a draft to check**.
- **Show your tax ID** - a tax ID in Company details is on invoices whenever there's one. Where this was off, the update takes the tax ID off, so nothing new appears, and notes it in the [app logs](/admin/logs#app-logs).
- **Take API keys in the address** - a key goes in the `X-API-Key` header, and one in the address is turned away. [API Keys](/admin/api-keys#address) flags the keys sent that way.
- **Keep backups for (days)** - backups are kept by **Keep at most** alone, the newest of each type.

## 26.12.6 {#v26-12-6}

- **Switching a module off takes it out completely.** A module switched off in **Admin > Settings > Modules** leaves every page, window and menu, the client portal, the nightly run and the API, and a bookmark or an old link to it says it's off. See [Modules](/admin/settings#modules).
- **Warranty lookup.** Look up an asset's warranty by its serial number with Dell, HP or Lenovo - one asset from its form, or many at once from the assets list. Only empty dates are filled in. See [Warranty lookup](/admin/warranty-lookup).
- **Markdown files become documents.** Upload a `.md` file with its pictures, or a zip from Notion, Obsidian or Confluence, and each page becomes a document you can edit. See [Markdown files](/documentation/files-and-documents#import-markdown).
- **Linked assets.** Link an asset to the parts that go with it - a label printer and its cutter, a server and its disk shelf - each shown on the other, with swaps in both histories. See [Linked assets](/documentation/assets#linked).
- **One Assets field on tickets.** Pick one asset or several in New Ticket, Edit and recurring tickets, in place of **Asset** and **Other assets**. See [Raise a ticket](/service-desk/new-ticket#raise-a-ticket).
- **A Vendors permission** keeps a role's agents out of your own suppliers' accounts and numbers. See [Who sees them](/clients/vendors#who-sees-them).
- **Copy a Knowledge Base article's link** - public, portal or for agents - from its **⋮** menu. See [Copy a link](/service-desk/knowledge-base#copy-link).
- **Microsoft 365 mail with only Microsoft Graph's permissions**, and where your users can't approve apps. See [Microsoft Graph](/admin/mail#microsoft-graph).
- **Fixes:** CSV imports keep accented letters, UniFi gateways come in as **Firewall/Router** (see [Which UniFi devices](/admin/network-platforms#which-unifi)), a card is saved once per client however often it's entered (see [Saved cards](/admin/payment-providers#saved-cards)), email and phone links work in Knowledge Base articles and documents, and CrowdSec no longer blocks new tickets and recurring tickets (see [Blocked by a web application firewall](/install/troubleshooting#waf)).

## 26.12.5 {#v26-12-5}

- **Knowledge Base articles in Markdown.** Write an article in Markdown, as a document can be, with the same toolbar and Preview, and switch either way. **Import Markdown Files** makes .md files into draft articles, and **Export** downloads one as Markdown or a PDF. See [Write it in Markdown](/service-desk/knowledge-base#markdown).
- **The Knowledge Base in the API.** Find, write, change, archive and delete articles from a script or another system, in rich text or Markdown. See [Knowledge Base](/api/tickets#knowledge-base) in the API reference.
- **Passkeys open your credentials after one unlock.** A passkey that couldn't open your credentials when it was added - Windows Hello in Chrome before version 147, for one - opens them after you type your password once. And when a sign-in leaves them locked although your passkey opens them, **Unlock** offers **Unlock with a Passkey**. See [Add a passkey](/getting-started/account#passkeys).
- **Password managers fill the Unlock window** - Bitwarden and the like offer your ITFlow password there, as on the sign-in page.
- **API accounts take no seat.** An [API / service account](/admin/users#service-accounts) no longer counts against your agent seats.
- **Cron leaves alone the jobs with nothing to do** - AI Triage with no AI model, texting with no provider and the like show **Not in use** instead of running every minute. Old lines in `/etc/cron.d/itflow` from before 26.08 are listed on [Maintenance > Cron](/admin/maintenance#cron), and a job's lock file made by a run as root no longer stops cron. See [A cron job's last run doesn't change](/install/troubleshooting#cron-old-lines).

## 26.12.4 {#v26-12-4}

- **Email routing rules.** Send the new tickets from an address or a domain - a vendor's monitoring alerts, say - to the client, contact, category, priority, agent and template you pick. See [Email routing](/admin/tickets#email-routing).
- **Forwarding a client's email to support** makes a ticket for that client, from the person who wrote it, with your words above it as an internal note. See [Forwarding a client's email](/admin/tickets#forwarded-email).
- **Your name on your emails.** Agents' emails to clients come from them by name - "Tess Tech | Support" - at the support address. See [From addresses](/admin/mail#from-addresses).
- **An alternate email for contacts.** Email from a contact's other address - a personal one, say - is theirs: new tickets and replies. What ITFlow sends still goes to their email. See [Alternate email](/clients/contacts#alternate-email).
- **Change who sees a reply after it's posted.** An internal note can become a public note, or be emailed to the client from whoever wrote it. Coming back to a ticket with an unsent reply, or a timer still running, opens the reply box. See [A reply after it's posted](/service-desk/working-a-ticket#edit-reply).
- **Autopay cards running out.** A client is emailed a link to add their new card a month before their card on autopay runs out, and again in that month, and your team is told - and told when autopay fails. The first night after updating emails every client it applies to, so switch it off in **Admin > Settings > Invoices** straight away if you'd like to look first. See [When the card on autopay runs out](/billing/recurring-invoices#card-expiring).
- **Texts in bulk:** dismiss, mark as spam, clear codes or delete many texts at once. See [Many texts at once](/service-desk/texts#bulk).
- **Try an email** asks the very questions the mailbox asks, so what it shows is what happens. See [Try an email](/admin/tickets#try-an-email).
- **Fixes:** two-step sign-in no longer says "Your MFA session expired" when the code is sent twice, and the code can come up to five minutes after the password. See ["Your MFA session expired"](/install/troubleshooting#mfa-expired).

## 26.12.3 {#v26-12-3}

- **Passkeys.** Agents and client contacts can sign in with their fingerprint, face or PIN instead of a password, and it counts as two-step sign-in. See [Add a passkey](/getting-started/account#passkeys) and [Passkeys](/admin/security#passkeys).
- **Identity providers.** Sign in with Microsoft 365, Google Workspace, Nextcloud or a mail password, for agents, client contacts or both - and require it for your domains. The client portal's Microsoft 365 sign-in moves here by itself. See [Identity providers](/admin/identity-providers).
- **Documents in Markdown.** Write a document in Markdown with its own toolbar and Preview, switch to rich text and back, import .md files and download any document as one. Documents read better on their page, in the client portal, on shared links and as PDFs. See [Write it in Markdown](/documentation/files-and-documents#markdown).
- **Pictures in tickets are files.** Screenshots pasted into tickets and pictures in clients' emails are kept as the ticket's files, so tickets full of them open quickly. Pictures already in tickets move over in the background after the update. See [Pictures in a ticket](/service-desk/working-a-ticket#pictures).
- **Ticket email.** A ticket's emails stay together as one conversation in the client's inbox, watchers are called CCs and are copied in on one email, a client's reply goes on to the CCs, and replies come back to the mailbox ITFlow reads. Emailed replies wait a few seconds with Undo. You can change the wording of each email about a ticket. See [Reply to the client or your team](/service-desk/working-a-ticket#reply) and [Your own wording](/admin/mail#wording).
- **A safer support mailbox.** Email-to-ticket checks who an email is really from, answers the visitor behind a website form, reads bounces and out-of-office replies on the ticket they're about, and can share a mailbox with other email. Email it couldn't take waits in [Unprocessed Email](/service-desk/unprocessed-email), and [Ignored senders](/admin/tickets#ignored-senders) keeps newsletters and noisy systems out. See [A mailbox with other email in it](/admin/mail#shared-mailbox).
- **Mail queue.** Email goes out at a pace your mail host takes, is tried again for hours rather than lost, and bulk email has an Unsubscribe link. See [The mail queue](/admin/mail#the-mail-queue) and [Bulk email and unsubscribing](/clients/contacts#bulk-email).
- **Links in emails expire.** A ticket's, invoice's or quote's link stops working 90 days after it's done with - the client portal still shows it. See [Links in emails](/admin/security#links-in-emails).
- **Printing:** a ticket prints as a [work order](/service-desk/working-a-ticket#work-order) and an asset as a [spec sheet](/documentation/assets#spec-sheet).
- **Phones and long windows:** tickets, credentials, assets and contacts show as cards on a phone, and long windows are split into tabs.
- **Text messaging can be receive only**, for a number that can't send yet. See [Receive only](/admin/text-messaging#receive-only).
- **Autopay offered to clients.** An invoice from a recurring invoice without autopay offers a Set up autopay button, in its email and on its page, that needs no sign-in. See [Offering autopay to the client](/billing/recurring-invoices#offer-autopay).
- **Fixes:** UniFi Site Manager with hundreds of sites brings in the linked sites' devices, the ticket timer stops when you reply, and pasting a picture no longer gets you banned by a web application firewall such as CrowdSec. See [Blocked or banned by a web application firewall](/install/troubleshooting#waf).

## 26.12.2 {#v26-12-2}

- **Stronger vault encryption.** Each agent's and API key's copy of the credential vault's key is now sealed with AES-256, under a key worked out from their password with 600,000 rounds. Each copy moves over by itself, at the agent's next sign-in or the key's next API call, and [Backups](/admin/maintenance) lists any still sealed the old way, with a button to retire them.
- **2FA keys are encrypted.** A login's 2FA secret is now encrypted with the vault, like its username and password. See [Credentials](/documentation/credentials).
- **One payment reminder per client.** A client with more than one late invoice gets one reminder listing everything they owe, on the days of their oldest late invoice, instead of an email for each invoice. See [Reminders and statements](/billing/reminders-and-statements).
- **Log settings** are now a Settings tab under **Admin > Logs**. See [Audit logs, sign-ins and app logs](/admin/logs).
- **Fixes:** a mistyped two-step code no longer signs you in with the vault closed, the pen to edit or remove a racked asset is always shown, and adding several ports at once keeps the space in their names.

## 26.12.1 {#v26-12-1}

- **Phone systems.** FusionPBX calls come into ITFlow: a Calls page on the menu and on each client, the caller's contact and client on your desk phones as they ring, Yealink and Polycom phones added as Phone assets, and screen pops on your own desk phone. See [Phone systems with FusionPBX](/admin/phone-systems) and [Calls](/service-desk/calls).
- **Network platforms.** Your clients' UniFi gateways, switches and access points come in as assets, and their sites' networks and VLANs as the client's networks. Each asset shows the switch port or access point it is on, and a device that goes offline can open a ticket. See [Network platforms with UniFi](/admin/network-platforms).
- **RMM providers:** link a device to the asset it really is, assign an asset to the contact signed in to it, choose the asset types devices come in as, and see a client's devices at a glance on their overview. See [RMM providers](/admin/rmm).
- **Racks:** devices side by side on one row - two small PCs in a 1U bracket, say - in a holder with slots. See [Racks](/documentation/racks).

## 26.12 {#v26-12}

- **RMM providers.** Devices from Tactical RMM come in as assets and stay up to date, with whether each is online on the asset. Alerts can open tickets and resolve them when they clear, and a recurring invoice line can bill per managed device. See [RMM providers](/admin/rmm).
- **Dispatch.** A page that puts each agent's booked work beside the tickets still to give out, to drag onto their day. See [Dispatch](/service-desk/dispatch).
- **Knowledge Base.** How-tos and fixes written once for every client, for your team, your clients or anyone, offered on tickets, in the client portal and on a public help centre. See [Knowledge Base](/service-desk/knowledge-base).
- **Purchasing.** To Order, Purchase Orders - with approval and tracking numbers - and Receiving, under Billing. See [Purchase orders](/billing/purchase-orders).
- **Tickets:** Quick ticket and a timer in the top bar on every page, more than one agent on a ticket, related tickets linked, bookings with a length and an agent, when the work was done on each note, a reply kept as you type it, and Resolve - no response. See [Working a ticket](/service-desk/working-a-ticket).
- **Calendar:** a colour for each agent, events assigned to agents, a 7 days view, Left behind for bookings that were missed, holidays and reminders. Agents who work away from the company can use their own time zone. See [Calendar](/service-desk/calendar).
- **Imports:** one Import window for clients, contacts, locations, credentials, networks, assets, products and more, which can update records already there, so a list can be exported, changed and imported back. See [Importing from a spreadsheet](/getting-started/importing).
- **Microsoft 365 through Graph:** send email and read the support mailbox without SMTP or IMAP. See [Mail](/admin/mail).
- **Backups and cron:** restore a backup from the page, development mode for a test copy, and Cron Watch to email your admins when a job fails or falls behind. See [Backups, cron, updates and starter content](/admin/maintenance).
- **Money:** a cost and a picture on quote lines, [labor costs](/admin/users#labor-costs) behind Client Profitability, the [Tax package](/finance/tax-package) report, a Geography map, and every report as a PDF.
- **Your own asset types**, [banners](/clients/banners) for your team on a client's pages, and Merge and Offboard for clients. See [Asset types](/admin/asset-types) and [Clients](/clients/clients).
- **Everywhere:** a shorter menu, Undo instead of "Are you sure?" when archiving, shift-click to tick a run of rows, windows that ask before closing on something unsaved, and switches to take out the parts of ITFlow your business doesn't use.
- **API:** invoices, quotes, payments, projects, contracts, files, calendar events and much more. See [Getting started with the API](/api/overview).

Dispatch, Purchasing, much of the calendar and ticket work, quote costs, Cron Watch, development mode and Microsoft 365 through Graph came from Mountaineer IT's build of ITFlow, and they found several of this release's security fixes.

## 26.11.8 {#v26-11-8}

- **Invoice, quote and recurring invoice lines** are added and changed on the page itself - click a line's name, quantity or price to change it - without reloading.
- **Backup and Cron** are rebuilt to answer the question you open them with: is ITFlow backed up, and is cron running? Both keep themselves up to date. See [Backups, cron, updates and starter content](/admin/maintenance).
- **SLAs** are a list like every other, with targets in hours and minutes, and holidays and closure days in one place. See [Tickets, statuses and SLAs](/admin/tickets).
- **Speed:** the dashboard, projects and invoices open much faster on an install with years of history.

## 26.11.7 {#v26-11-7}

- **A fix for a blank dashboard** on some upgraded installs, caused by tables with different text rules (collation). ITFlow now keeps them the same by itself, and **Admin > Debug** can repair them.
- **Speed:** the dashboard and the menu on every page are much quicker on an install with years of history.

## 26.11.5 and 26.11.6 {#v26-11-5}

- **Users:** a Client portal view of everyone who can sign in to the portal, at all your clients. See [Users](/admin/users).
- **Contacts:** the export can include each contact's client.
- **Security fixes,** and pages no longer act up after an update until each person clears their browser's cache.

## 26.11.4 {#v26-11-4}

- **Text messaging** through Skyetel. A text from a contact opens a ticket, and contacts who agree hear about their tickets and visits by text. See [Text messaging with Skyetel](/admin/text-messaging) and [Texts and verification codes](/service-desk/texts).
- **Clients can pay the card fee** on Stripe, and a lead that pays an invoice in full becomes a client by itself. See [Card payments with Stripe](/admin/payment-providers).
- **Demo mode** for a public demo, and a new install starts with cron switched on. See [Running a public demo](/install/demo).
- **Tickets:** a ticket waiting on an invoice is told when it is paid, and the IT documentation PDF can go out as a secure link.

## 26.11.3 {#v26-11-3}

- **Security fixes.** Changing a password now signs that account out everywhere else, and agents are emailed when MFA is turned on for their account.
- **API keys:** agents are told a week before a key expires.
- **Stripe fees** are recorded as an expense within about 15 minutes of a card payment instead of the next morning.

## 26.11.1 and 26.11.2 {#v26-11-1}

- **Transactions** load faster on books with years of history, and a fix for long decimals on trips.

## 26.11 {#v26-11}

A big release, with almost every page rebuilt. Take a backup before you update.

- **Search:** press <kbd>Ctrl</kbd> <kbd>K</kbd> for results as you type, across every kind of record. See [Searching](/getting-started/search).
- **Quick looks and record pages:** most records open in a quick look without leaving the page, and licenses, locations, vendors, racks and services have pages of their own. See [Lists, quick looks and bulk actions](/getting-started/lists).
- **Dashboard and reports** are rebuilt: what needs attention, your day and the money, with reports grouped and searchable. See [Reports](/finance/reports).
- **Contracts:** every agreement with a client, with its term, renewal, SLAs and prepaid hours, sent to the client to sign. See [Contracts](/billing/contracts), [Prepaid hours](/billing/prepaid-hours) and [Sending a contract to sign](/billing/contract-signing).
- **Billing:** new lists and pages for invoices, quotes and recurring invoices, a new look for the PDFs with a QR code to pay, products with their cost and margin, and taxes made of parts. See [Invoices](/billing/invoices).
- **Tickets:** views such as Mine, Needs reply and Overdue, a redesigned board, @mentions in internal notes, a clear choice between an internal note, a public note and an email reply, and templates that set up the whole ticket. See [The tickets list](/service-desk/tickets).
- **Invites:** invite agents, and people to a client's portal, by email - they set their own password. See [Users](/admin/users) and [Invites and signing up](/portal/invites).
- **Client onboarding:** take a new client on a step at a time, and a Get started guide for a new install. See [Onboarding a client](/clients/onboarding).
- **The client portal** has a new look, with what needs the contact first on its home page. See [What clients see](/portal/overview).
- **AI:** draft a ticket reply, summarise a ticket, reword or translate, and write invoice and quote lines. See [Using AI](/getting-started/ai).
- **Admin:** rebuilt Settings with Find a setting, roles, API keys, audit logs, the mail queue, previews of every email ITFlow sends, and the setup wizard. See [Settings](/admin/settings).

## 26.10 {#v26-10}

- **Recurring invoices** can make a draft for you to check instead of sending it automatically. See [Recurring invoices](/billing/recurring-invoices).
- **Invoices:** a ticket can be taken back off an invoice and returned to Unbilled Time.
- **Fixes:** about one card payment in fifteen was charged a cent short, and copy buttons in pop-up windows work again.

## 26.09.1 to 26.09.3 {#v26-09-1}

- **Invoices:** a partly paid invoice shows what is still owed, and the Unpaid total, Tax Summary and the dashboard count partly paid invoices correctly.
- **Fixes** for IP address fields and the product picker on quotes.

## 26.09 {#v26-09}

- **A new look** throughout, with dark mode carried properly everywhere, and your theme colour on the client portal, guest pages and sign-in.
- **Canned responses** for ticket replies. See [Canned responses](/service-desk/canned-responses).
- **SLA holidays:** the SLA clock pauses on the days you are closed.
- **IP addresses:** document every address in a subnet. See [Networks and IP addresses](/documentation/networks).
- **Invoices and quotes:** Quick Send, Send Email to the contacts you pick, Mark Sent with how it was sent, and refunds through Stripe. See [Taking payments](/billing/payments).
- **Client statements**, sent from the invoice list. See [Reminders and statements](/billing/reminders-and-statements).
- **Your own company** as a client record, and demo data to try ITFlow out on.
- **Updates run through cron** from **Admin > Update**, instead of in your browser.

## 26.08.1 and 26.08.2 {#v26-08-1}

- **Fixes** for the setup wizard, the agent calendar, **Maintenance > Cron** and exports, and pages are faster, as they read only what they use.

## 26.08 {#v26-08}

- **Backups** are encrypted, scheduled by cron, listed on the page and restorable from the command line. See [Backups, cron, updates and starter content](/admin/maintenance).
- **One cron line** runs everything, with a page to see and manage each job.
- **Tickets:** a new tickets list, board and ticket page, SLAs, an Urgent priority, and attachments from inside ITFlow. See [Tickets, statuses and SLAs](/admin/tickets).
- **Calendar:** subscribe from Google Calendar or Nextcloud, all-day and repeating events, and click to add an event.
- **Money:** one Income page, a Transactions page for each account, and exports with filters and columns to pick.
- **API keys** act as a user, with that user's permissions. See [Keys and permissions](/api/permissions).
- **Assets:** several notes per asset, and the dashboard warns about warranties and licenses running out.
- **Security fixes** throughout.

## 26.07 and 26.07.1 {#v26-07}

- **Mail settings** rewritten for Microsoft 365 and Google sign-in (OAuth2). See [Mail](/admin/mail).
- **Security fixes.**

## 26.05 and 26.05.1 {#v26-05}

- **Fixes** for saved cards in the client portal and slow project pages, with password reset links now cleared nightly.
- **Security fixes.**

## 26.04 {#v26-04}

- **Categories** for asset statuses, interface types, note types, software types and rack types, so you can make your own. See [Categories and tags](/admin/categories-and-tags).
- **Licenses** have more license types, such as Perpetual and Site.
- **Networks** can be imported.

## 26.02 and 26.02.1 {#v26-02}

- **Task approvals:** a task can need approval from your team or the client before it is done.
- **Favourites:** star assets and credentials to put them on the client's overview.
- **Faster everywhere,** with queries up to 50% faster and less memory used on the server.
- **Microsoft 365 and Google** mail sign-in (OAuth2) is stable.
- **Packing slips** for invoices, collapsible folders in Files, and time worked shown as 2h 41m.
- **Fixes** for agents who can only see some clients, and a Client Detail Audit report.

## 25.12 and 25.12.1 {#v25-12}

- **Files and documents** are one section, Files.
- **Replies by subject:** an email whose subject matches a recent ticket from the same contact or domain goes on that ticket.
- **One sign-in page** for agents and clients.

## 25.11 and 25.11.1 {#v25-11}

- **Asset tags,** and quick add links in the side menu.
- **Bulk tickets** for a client, a warning about duplicate clients, and 30-day warnings for domains and certificates.
- **Credentials** import and export their 2FA keys, and invoices can be paid from a saved card on the list.
- **The old cron scripts are removed,** and PHP's IMAP extension is no longer needed.

## 25.10 and 25.10.1 {#v25-10}

- **Archiving a user** can hand their open and recurring tickets to someone else.
- **HTML signatures,** and a project can be changed from its ticket.
- **Custom folders** for your own code, which updates leave alone.

## 25.09 to 25.09.2 {#v25-09}

- **Stock:** products and services, with stock levels kept as invoices use them.
- **Card payments** rebuilt, with more than one saved card per client.
- **Dark mode.**
- **First response time** on tickets, with a report.
- **Client portal:** clients can pick an asset when raising a ticket.
- **AI** rebuilt, with a ticket summary in three parts, and Microsoft 365 and Google mail sign-in in beta.

## 25.06 and 25.06.1 {#v25-06}

- **Due dates** on tickets.
- **Invoices and quotes** redesigned, with new PDFs.
- **Recurring payments** charge on the invoice's due date.
- **Document versions** kept a new way - see [the step](#steps).

## 25.05 and 25.05.1 {#v25-05}

- **Full backups,** with your files, and restore from setup.
- **Clients set up autopay** from the portal, and see their balance and expiring domains there.
- **Countries** on clients and locations, with a filter.

## 25.03 to 25.03.6 {#v25-03}

- **Several assets on a ticket,** and replies can be redacted.
- **International phone numbers** and signatures on replies.
- **Documents as PDFs,** and pictures are saved as WebP.

## 25.02 to 25.02.4 {#v25-02}

- **The client overview,** and quick looks at assets, contacts and documents.
- **Board and simple views** for tickets, and drag-and-drop ordering for invoice lines and tasks.
- **Certificate history,** and categories and tags made on the spot.

## 25.01 to 25.01.3 {#v25-01}

- **Saved cards** with Stripe for automatic invoice payments.
- **Asset interfaces** show what they are connected to.
- **Domain history,** and recurring tickets without a contact.
- **A clearer MFA setup.**

## 24.12 {#v24-12}

- **The first numbered release** of ITFlow.
