---
title: Calendar sync
description: Keep each technician's own calendar - Microsoft 365, Nextcloud or any other CalDAV calendar - in step with the work booked for them in ITFlow, and show their appointments in ITFlow as busy times.
where: Admin > Integrations > Calendar Sync
access: Admins set it up; each agent connects their own calendar
---

Calendar sync keeps each technician's own calendar in step with their work in ITFlow, both ways. Into their calendar go the work booked for them on tickets - leading or helping - and the calendar entries they are on. Out of it come their own appointments, shown in ITFlow as busy times, so nobody books them over the dentist.

It works with Microsoft 365 (Outlook) and with CalDAV - Nextcloud, Stalwart, Fastmail, iCloud, SOGo, Baikal, Radicale and the rest. An admin sets up the ones your team uses once, in **Admin > Integrations > Calendar Sync**. Then each technician connects their own calendar under [Account > Calendar](/getting-started/account#calendar), signing in themselves - ITFlow reaches their calendar and no one else's.

![Admin > Integrations > Calendar Sync](adm-calendar-sync.webp "Calendar Sync: the Microsoft 365 app, CalDAV and its server, and who has connected their calendar")

## What goes where {#what}

**Into their calendar**, within a minute of a change in ITFlow:

- Each ticket booked for them, as the lead or helping - at the lead's time or their own. Its title is the ticket's reference, onsite or remote, the client and the subject; it has the address for an onsite visit, and a link to the ticket with the client and contact in its notes.
- Each calendar entry they are on, or made with nobody on it. A repeating entry goes in as an event for each time it comes round, for the next eight weeks.

ITFlow wins. An event moved, changed or deleted in their calendar is put back as ITFlow has it within 15 minutes - change it in ITFlow instead, and it moves there. Booked work that is cancelled, given to someone else or archived is taken out of their calendar. Once something is more than a week gone by, ITFlow stops following it and leaves it in their calendar as a record.

ITFlow's events are in the **ITFlow** category, so they're easy to tell apart. With Microsoft 365 they go in the technician's main calendar; with CalDAV, in the calendar they pick - Nextcloud's **Personal** to start with.

**Out of their calendar**, every 5 minutes, from a week back to eight weeks ahead: their own appointments that show as busy, tentative or out of office, and all-day ones whatever they show as. With Microsoft 365 they're read from the main calendar; with CalDAV, from every calendar of their own on the account - not ones shared with them, nor read-only ones such as Nextcloud's birthdays.

- On the [calendar](/service-desk/calendar), under **From ITFlow**, **Busy times** shows them in each technician's colour, striped.
- On [Dispatch](/service-desk/dispatch), they're on each technician's row beside their bookings, and in the **Schedule** window's day.
- Booking work over one lists it among the clashes.

Each technician sees their own appointments' titles. Everyone else sees **Busy**, **Tentative** or **Out of office** - and an appointment marked private is **Busy** to its owner too, as its title isn't kept.

With their calendar connected, a technician's booking emails come without the calendar file - the event is in their calendar already. Cancellations still carry it. An invitation ITFlow emailed before they connected, for a booking it now keeps in their calendar, is taken out, so it isn't there twice.

> [!NOTE]
> A technician whose calendar has subscribed to their [calendar link](/service-desk/calendar#see-your-schedule-on-your-phone) sees their work twice once they connect - they remove the subscription.

## Set it up {#setup}

Set up Microsoft 365, CalDAV or both - each technician then picks theirs.

### Microsoft 365 {#microsoft}

The app is an app registration in your company's Microsoft Entra ID. You can make one just for this, or add calendars to the one [mail](/admin/mail) or [sign-in](/admin/identity-providers) uses.

1. In ITFlow, open **Admin > Integrations > Calendar Sync** and copy the **Redirect address**.
2. In the [Microsoft Entra admin center](https://entra.microsoft.com), go to **App registrations** and click **New registration**. Name it - *ITFlow calendars*, say - pick **Accounts in this organizational directory only**, and under **Redirect URI** pick **Web** and paste the redirect address. Click **Register**. (Using an app you already have? Add the redirect address under its **Authentication** instead.)
3. Under **API permissions**, click **Add a permission > Microsoft Graph > Delegated permissions**, tick **User.Read** and **Calendars.ReadWrite**, and add them. Then click **Grant admin consent**, so your technicians aren't asked to.
4. Under **Certificates & secrets**, click **New client secret** and copy its **Value** - not its Secret ID. It's only shown once.
5. Back in ITFlow, enter the **Directory (tenant) ID** and the **Application (client) ID** from the app's **Overview**, and the **Client secret**, then click **Save**. The page shows **On** beside Microsoft 365.

Left empty, **Directory (tenant) ID** lets an account of any organization sign in - only for an app made for accounts in any organizational directory.

> [!WARNING]
> A client secret expires - after six months by default, two years at most. When it does, every technician's calendar stops syncing until a new one is saved here. Make a new secret in Entra before then, and paste it in **Client secret**.

The secret is kept encrypted. To switch Microsoft 365 off, empty **Application (client) ID** and save - the secret is forgotten too, and the calendars already connected to it stop syncing.

### CalDAV {#caldav}

CalDAV needs no app: each technician signs in with their username and an app password.

1. Under **CalDAV**, switch on **Agents can connect a CalDAV calendar**.
2. In **Server**, give your company's server - your Nextcloud's own address, such as `https://cloud.example.com`. Technicians then type only their username and password.
3. Click **Save**.

Leave **Server** empty to let each technician give their own - one on Fastmail, another on iCloud. A server a technician gives has to be reached by https, on the public internet: ITFlow won't go to an address on your own network for anyone but an admin. A server on your own network - `http://192.168.1.20:5232`, say - works when you give it here.

The address can be the server's own - ITFlow finds the calendars through `/.well-known/caldav` - or its CalDAV address, such as `https://cloud.example.com/remote.php/dav` for Nextcloud or `https://dav.example.com/dav.php` for Baikal. Some to give:

| Server | Address | Password |
|---|---|---|
| Nextcloud | `https://cloud.example.com` - its own address | An app password: **Settings > Security > Devices & sessions > Create new app password** |
| Stalwart | `https://mail.example.com` - the server's own address | The account's password, or an app password if you use them |
| Fastmail | `https://caldav.fastmail.com` | An app password made for CalDAV in Fastmail's settings |
| iCloud | `https://caldav.icloud.com` - with the Apple Account's email as the username | An app-specific password from [account.apple.com](https://account.apple.com) |

Switching CalDAV off stops the calendars connected through it syncing, as does changing **Server** to another one.

## Connected calendars {#connected}

Below the app, **Connected calendars** lists each technician who has connected theirs, the account, and when it last synced - or what went wrong.

- **Sync now** brings it in line straight away, checks it for changes made in Outlook and reads their appointments again.
- **Disconnect** takes ITFlow's events out of their calendar and stops syncing it - for someone who has left, say. Their appointments are no longer shown.

An archived technician's calendar isn't synced.

## When it stops syncing {#problems}

A calendar that fails says why on the technician's **Account > Calendar** and on this page, and is tried again every 15 minutes. While it is failing, their booking emails carry the calendar file again.

- **Microsoft wants you to sign in again** - their sign-in has expired or was revoked, or their password changed. They click **Reconnect** under **Account > Calendar**.
- **Invalid client secret** - the secret expired or was replaced. Save a new one here.
- **The server refused the username or password** - with CalDAV, their app password was revoked or their password changed. They click **Reconnect** and type a new one.
- **The server couldn't be reached** - their CalDAV server is down, or its address has changed.
- **On a private network** - the CalDAV server a technician gave isn't on the public internet. Give it as the **Server** here.
- **No longer set up in ITFlow** - the app was taken off this page, or CalDAV switched off.

Calendar sync runs on [cron](/admin/maintenance#cron) - the **Calendar Sync** job, every minute. It's **Not in use** until someone connects their calendar.

## Coming from Mountaineer IT's build {#mountaineer}

The update takes over the Outlook calendars connected in Mountaineer IT's build, with the events it keeps in them, so nothing is made twice. Their sign-ins can't come across: once the app is set up here, each technician clicks **Reconnect** under **Account > Calendar**, and ITFlow carries on with the same events.
