---
title: Calendar sync with Microsoft 365
description: Keep each technician's own Outlook calendar in step with the work booked for them in ITFlow, and show their appointments in ITFlow as busy times.
where: Admin > Integrations > Calendar Sync
access: Admins set it up; each agent connects their own calendar
---

Calendar sync keeps each technician's own calendar in step with their work in ITFlow, both ways. Into their calendar go the work booked for them on tickets - leading or helping - and the calendar entries they are on. Out of it come their own appointments, shown in ITFlow as busy times, so nobody books them over the dentist.

An admin sets up the Microsoft 365 app once, in **Admin > Integrations > Calendar Sync**. Then each technician connects their own calendar under [Account > Calendar](/getting-started/account#calendar), signing in themselves - ITFlow reaches their calendar and no one else's.

![Admin > Integrations > Calendar Sync](adm-calendar-sync.webp "Calendar Sync: the Microsoft 365 app, and who has connected their calendar")

## What goes where {#what}

**Into their calendar**, within a minute of a change in ITFlow:

- Each ticket booked for them, as the lead or helping - at the lead's time or their own. Its title is the ticket's reference, onsite or remote, the client and the subject; it has the address for an onsite visit, and a link to the ticket with the client and contact in its notes.
- Each calendar entry they are on, or made with nobody on it. A repeating entry goes in as an event for each time it comes round, for the next eight weeks.

ITFlow wins. An event moved, changed or deleted in Outlook is put back as ITFlow has it within 15 minutes - change it in ITFlow instead, and it moves in Outlook. Booked work that is cancelled, given to someone else or archived is taken out of their calendar. Once something is more than a week gone by, ITFlow stops following it and leaves it in their calendar as a record.

ITFlow's events are in the **ITFlow** category in Outlook, so they're easy to tell apart.

**Out of their calendar**, every 5 minutes, from a week back to eight weeks ahead: their own appointments that show as busy, tentative or out of office, and all-day ones whatever they show as.

- On the [calendar](/service-desk/calendar), under **From ITFlow**, **Busy times** shows them in each technician's colour, striped.
- On [Dispatch](/service-desk/dispatch), they're on each technician's row beside their bookings, and in the **Schedule** window's day.
- Booking work over one lists it among the clashes.

Each technician sees their own appointments' titles. Everyone else sees **Busy**, **Tentative** or **Out of office** - and an appointment marked private is **Busy** to its owner too, as its title isn't kept.

With their calendar connected, a technician's booking emails come without the calendar file - the event is in their calendar already. Cancellations still carry it. An invitation ITFlow emailed before they connected, for a booking it now keeps in their calendar, is taken out, so it isn't there twice.

> [!NOTE]
> A technician whose calendar has subscribed to their [calendar link](/service-desk/calendar#see-your-schedule-on-your-phone) sees their work twice once they connect - they remove the subscription.

## Set it up {#setup}

The app is an app registration in your company's Microsoft Entra ID. You can make one just for this, or add calendars to the one [mail](/admin/mail) or [sign-in](/admin/identity-providers) uses.

1. In ITFlow, open **Admin > Integrations > Calendar Sync** and copy the **Redirect address**.
2. In the [Microsoft Entra admin center](https://entra.microsoft.com), go to **App registrations** and click **New registration**. Name it - *ITFlow calendars*, say - pick **Accounts in this organizational directory only**, and under **Redirect URI** pick **Web** and paste the redirect address. Click **Register**. (Using an app you already have? Add the redirect address under its **Authentication** instead.)
3. Under **API permissions**, click **Add a permission > Microsoft Graph > Delegated permissions**, tick **User.Read** and **Calendars.ReadWrite**, and add them. Then click **Grant admin consent**, so your technicians aren't asked to.
4. Under **Certificates & secrets**, click **New client secret** and copy its **Value** - not its Secret ID. It's only shown once.
5. Back in ITFlow, enter the **Directory (tenant) ID** and the **Application (client) ID** from the app's **Overview**, and the **Client secret**, then click **Save**. The page shows **On** beside Microsoft 365.

Left empty, **Directory (tenant) ID** lets an account of any organization sign in - only for an app made for accounts in any organizational directory.

> [!WARNING]
> A client secret expires - after six months by default, two years at most. When it does, every technician's calendar stops syncing until a new one is saved here. Make a new secret in Entra before then, and paste it in **Client secret**.

The secret is kept encrypted. To switch calendar sync off, empty **Application (client) ID** and save - the secret is forgotten too, and the calendars already connected stop syncing.

## Connected calendars {#connected}

Below the app, **Connected calendars** lists each technician who has connected theirs, the account, and when it last synced - or what went wrong.

- **Sync now** brings it in line straight away, checks it for changes made in Outlook and reads their appointments again.
- **Disconnect** takes ITFlow's events out of their calendar and stops syncing it - for someone who has left, say. Their appointments are no longer shown.

An archived technician's calendar isn't synced.

## When it stops syncing {#problems}

A calendar that fails says why on the technician's **Account > Calendar** and on this page, and is tried again every 15 minutes. While it is failing, their booking emails carry the calendar file again.

- **Microsoft wants you to sign in again** - their sign-in has expired or was revoked, or their password changed. They click **Reconnect** under **Account > Calendar**.
- **Invalid client secret** - the secret expired or was replaced. Save a new one here.
- **No longer set up in ITFlow** - the app was taken off this page.

Calendar sync runs on [cron](/admin/maintenance#cron) - the **Calendar Sync** job, every minute. It's **Not in use** until someone connects their calendar.

## Coming from Mountaineer IT's build {#mountaineer}

The update takes over the Outlook calendars connected in Mountaineer IT's build, with the events it keeps in them, so nothing is made twice. Their sign-ins can't come across: once the app is set up here, each technician clicks **Reconnect** under **Account > Calendar**, and ITFlow carries on with the same events.
