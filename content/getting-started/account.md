---
title: Your account
description: Your name, picture and email signature, your password, multi-factor sign-in, security keys and passkeys, the browsers you've connected, how ITFlow looks for you, your own calendar, and a record of everything you've done.
where: Your name > Account
---

Click your name in the top bar and pick **Account** - or click your picture at the top of that menu. Your account has its own menu: **Profile**, **Security**, **Preferences**, **Calendar**, **Canned Responses** and **Activity**.

## Profile

![Your profile: picture, name, email, role and signature](gs-account-profile.webp "Profile: your picture, name, email and the signature added to your ticket replies")

- **Picture** - click it to change it (see below). Without one, ITFlow shows your initials in a colour of their own, the same everywhere you appear.
- **Name** and **Email** - the email is also what you sign in with.
- **Signature** - added to the end of your ticket replies and the emails they send. Write `{title}`, `{department}`, `{phone}` or `{mobile}` in it and each email has yours, from your contact (below) - so a new number is changed once, on the contact. Without a contact they're left empty.
- **Role** - what you can open in ITFlow. Only an administrator can change it.
- **From your contact** - when you're linked to a contact on your company's own client record: your title, department, phones and devices, kept there. An administrator picks the contact, here for themselves or under [Users](/admin/users#contact) for others.

Click **Save** when you're done.

### Change a picture {#picture}

Pictures - yours, a user's or a contact's, the photos of assets, locations and racks, an expense's receipt, a product's or quote line's picture and your company's logo - show on their form as the picture itself, with a camera on it: the person's initials, or a camera and **Add a photo**, when there isn't one yet. Click it to open the **Picture** window.

1. Drop a picture on the window, paste one, or click **Choose a picture**. It can be a JPG, PNG, GIF or WebP. On a phone or tablet, **Take a Photo** opens the camera straight away.
2. Crop it to fit. It sits in a frame the shape it's shown in - a circle for a person. Drag it into place, and scroll, pinch or use the slider to zoom; on the keyboard the arrow keys move it and **+** and **-** zoom. The arrow button turns it a quarter, and the one beside it fits it again. A photo of an asset, location or rack can also be **Square**, **4:3**, **3:4** or **Whole**. A logo starts fitted whole in its frame - 4:1 for a wide logo, square for a square one - with see-through room round it, and zooms in from there. A receipt or a product's picture has no set shape: drag the corners and edges of the frame in to just what you want, and drag inside it to move it. For a logo or a product's picture, **Trim the Edges** cuts away the empty or plain-coloured space round it.
3. Click **Use This Picture**, then save the form. On an expense's quick look, a receipt is saved straight away.

![The Picture window, cropping a contact's photo to a circle](gs-picture.webp "The Picture window: drag the picture into the frame and zoom - what's in the frame is what's kept")

**Remove** takes the picture off when you save the form. Clicking the picture again opens the one you picked, as you left it, to change.

What's kept is what's in the frame, at up to 512 pixels across for a person, 2048 for a photo, 2400 for a receipt, 1200 for a wide logo, 512 for a square one and 800 for a product's picture - so a big phone photo goes in at a sensible size, the right way up, and without its location or camera details. A logo's or product's see-through background stays see-through. A receipt can also be a PDF, which goes in as it is.

## Security

### Change your password

1. Go to **Account > Security**.
2. Type your **Current password**, then the **New password** twice. It must be at least 8 characters.
3. Click **Change Password**. You're signed out, so you can sign in again with the new one.

Your password also opens your copy of the [credential vault](/documentation/credentials) key. Your current password opens it, and the new one seals it again, so you can change your password with your credentials locked, too. If your copy doesn't open with your current password, your password isn't changed - ask an admin to [set a new one](/admin/users#new-password) for you.

Browsers with the [ITFlow add-on](#browser-add-on) are disconnected when your password changes. Connect them again with the new one.

### Turn on multi-factor authentication (MFA)

With MFA on, signing in takes your password and a 6-digit code from an app on your phone, so a stolen password alone doesn't get anyone in. Your administrator may require it - in that case ITFlow asks you to set it up when you sign in.

1. Go to **Account > Security** and click **Turn On MFA**.
2. Open your authenticator app - Microsoft or Google Authenticator, 1Password, Authy, Bitwarden - and add an account.
3. Scan the QR code. If you can't scan it, type the secret shown under it into the app instead.
4. Type the 6-digit code the app shows into the boxes - or paste it. MFA turns on as soon as the sixth digit is in, so you don't need to click **Turn On**.

![The window for turning on MFA, with a QR code to scan and six boxes for the code](gs-account-mfa.webp "Scan the code with your authenticator app, then type the code it shows")

When you sign in, the code goes in the same six boxes and signs you in as soon as it's complete - type it within five minutes of your password, or you're asked to sign in again. Tick **Remember this browser** before you type it, and ITFlow doesn't ask for a code in that browser again for a while (your admin sets how long). **Remembered browsers**, on the same page, lists them. Click **Forget** beside one, or **Forget All**, and the code is asked for again there - do this if you lose a laptop or sign in on a shared computer.

> [!NOTE]
> Got a new phone? If you can turn MFA off yourself, turn it off and on again with the new phone. If your administrator requires MFA, ask them to reset it - you set it up again at your next sign in.

### Add a security key {#security-key}

With MFA on, you can tap a hardware security key, such as a YubiKey, instead of typing the code. You still type your password first. The key needs no PIN for this.

1. Go to **Account > Security** and click **Add a Security Key**, under **Multi-factor authentication**.
2. Give it a **Name**, and type **Your password**.
3. Click **Add Security Key**, plug the key in and tap it when your browser asks.

![Multi-factor authentication on, with a security key listed under it](gs-account-security-key.webp "Your security keys are under Multi-factor authentication - add a second one as a spare")

When you sign in, type your password, then click **Use a Security Key** under the boxes for the code and tap the key. Tick **Remember this browser** first if you don't want to be asked there again for a while. Your authenticator app keeps working, so use its code when the key isn't with you.

**Rename** and **Remove** are beside each key, and you're emailed when one is added or removed. Turning MFA off removes your security keys too, and so does your administrator resetting it.

> [!TIP]
> Want to sign in with the key alone, with no password? Add it as a [passkey](#passkeys) instead - that needs a PIN on the key. A key added as a passkey can be tapped after your password as well, so it doesn't need adding here.

### Add a passkey {#passkeys}

A passkey signs you in with your fingerprint, face or PIN instead of your password. It's kept on your computer, your phone, a security key or your password manager, and it only works for your ITFlow, so it can't be guessed or given away on a fake sign-in page. It counts as multi-factor authentication: signing in with a passkey doesn't ask for your code, and it meets your administrator's requirement for MFA.

1. Go to **Account > Security** and click **Add a Passkey**.
2. Give it a **Name** so you can tell your passkeys apart - left empty, it's named after the device you're on - and type **Your password**.
3. Click **Add Passkey**. Your browser asks where to keep it, and for your fingerprint, face or PIN. Some passkeys ask a second time, so they can open your credentials too.

> [!NOTE]
> A security key, such as a YubiKey, needs a PIN before you add it. Some browsers offer to set one, others don't - set it with the key's own app, such as Yubico Authenticator, under **Passkeys**. Signing in with the key then takes its PIN and a tap.

![The Add a Passkey window, with a name and your password](gs-account-passkey.webp "Name it and type your password - your browser does the rest")

To sign in with it, click **Sign In with a Passkey** on the sign-in page, or click in the email box and pick it from what your browser offers.

**Passkeys**, on the same page, lists yours: when each was added and last used, whether it's synced between your devices, and whether it **opens your credentials**. A passkey that can opens the credential vault, just as your password does. One that can't still signs you in, but usernames, passwords and 2FA codes show as **Locked** - the first one you open asks you to unlock them, and they stay open until you sign out.

Some browsers don't let a passkey open your credentials when it's added, though they do every time you sign in with it after - Windows Hello in Chrome before version 147, for one, and some password managers. The first time you sign in with such a passkey, the **Unlock** window says it will open them from then on: type your password once, and from your next sign-in it opens them by itself.

A sign-in can also leave them locked although your passkey opens them - signing in by scanning a QR code with your phone, or from some password managers' autofill. Then **Unlock** offers **Unlock with a Passkey** before your password, with any passkey of yours that opens them.

Passkeys kept in some password managers, Bitwarden among them, never open your credentials - they don't give what it takes. Your password manager fills your ITFlow password in the **Unlock** window, though, just as it does when you sign in, so unlocking is a click.

Click **Rename** beside a passkey to change its name here - it signs you in as before, and your device or password manager keeps its own name for it. Click **Remove** beside one you no longer use. You're emailed whenever one is added or removed. If you lose the device a passkey is on, remove it - or ask your administrator, whose MFA reset removes your passkeys too.

> [!NOTE]
> A passkey works only at your ITFlow's own address, over HTTPS. If ITFlow moves to a new address, add your passkeys again.

### Connect a browser {#browser-add-on}

With the ITFlow add-on for Firefox, Chrome or Edge, your clients' logins are filled in on the sites they're for. **Browser add-on** lists the browsers you've connected and when each was last used. Click **Disconnect** beside one you no longer use, or on a computer you've lost. **Get It for Firefox** - or for Chrome or Edge, when you're in one of those - installs the add-on. See [Browser add-on](/documentation/browser-add-on) for each step.

![The Security page: password, multi-factor authentication, passkeys, browsers with the add-on and remembered browsers](gs-account-security.webp "Security: your password, MFA, your passkeys, the browsers with the add-on and the ones that skip the code")

## Preferences {#preferences}

![Preferences: theme, compact rows, where ITFlow opens, your ticket timer, the emails about your tickets, your time zone, reminders and your calendar colour](gs-account-preferences.webp "Preferences")

- **Theme** - **Light** or **Dark**.
- **Compact rows** - tighter rows on every list, so more fit on screen.
- **Open ITFlow on** - the page you land on after signing in, and when you click the logo. Pick one, or type any page of ITFlow as it is after `/agent/` in its address - `tickets.php?status=Open`, say. A page of a part of ITFlow that's switched off opens the dashboard instead.
- **Start a ticket's timer when I open it** - the timer runs from opening a ticket, rather than from pressing start - unless another ticket's timer is counting, as [one counts at a time](/service-desk/working-a-ticket#timers). A reply or note puts the time on the ticket and stops it; press start to time more.
- **Email me tickets assigned to me** - an email when someone else assigns you a ticket, or one listing them when they assign you several at once. Off, you still get the bell notice.
- **Email me client replies on tickets I help on** - a copy of a client's reply on a ticket you're [helping](/service-desk/working-a-ticket#helpers) on. On a ticket that's yours, you always get them.
- **Email me the weekly summary** - for admins: how the last week went, early each Monday. **Send me one now** shows you one. See [Weekly summary](/admin/mail#weekly-summary).
- **Remind me to fill in my timesheet** - with [timesheets](/timesheets/your-timesheet) on and when you keep one: a notification and an email on a pay period's last day, and when the last one is late, as your admin sets them.
- **My time zone** - for when you work somewhere other than the company. A client's [time](/clients/overview#their-time) shows against yours, and the [calendar](/service-desk/calendar), [Dispatch](/service-desk/dispatch), a ticket's booking, the **Schedule** and event windows, and your booking emails are then on your own clock - the emails give the company's time beside yours. Leave it on **The company's** otherwise. Bookings are still kept in the company's time, so nobody else's view changes. Your [timesheet](/timesheets/your-timesheet) follows it too - ticket time goes on the day it was worked where you are.
- **Remind me before work booked for me** - a [reminder](/service-desk/calendar#reminders) this long before each ticket booked with you, or **No reminder**.
- **Email me reminders too** - reminders by email as well as on the bell, for your tickets and for events.

How many rows a list shows is set at the foot of any list, and kept for every list. Weeks start on the day your company's language starts them - Sunday in the US, Monday in the UK - on the calendar, Dispatch and project timelines; an admin sets the language in [Admin > Settings > Company](/admin/settings).
- **Calendar color** - the colour your booked tickets and the events assigned to you are drawn in on the [calendar](/service-desk/calendar#colours). Click one of the twelve, or the box to pick any colour. **Automatic** goes back to the one you started with.
- **My desk phone** - your extension, once an admin has set up a [phone system](/admin/phone-systems). Calls on it [pop up](/service-desk/calls#pops) in ITFlow as they ring, with who's calling.

## Calendar {#calendar}

Connect your own calendar - Microsoft 365, or Nextcloud or another CalDAV calendar - and ITFlow keeps it in step with your work, both ways, once an admin has [set it up](/admin/calendar-sync#setup). Until then, **Calendar** says no calendar can be connected yet.

- The work booked for you on tickets - leading or helping - and the calendar entries you are on go into your calendar within a minute of a change, in the **ITFlow** category. ITFlow wins: move or delete one in your calendar and it's put back, so change it in ITFlow instead.
- Your own appointments come into ITFlow as busy times - on the calendar and Dispatch, and among the clashes when someone books work over one. You see their titles; everyone else sees **Busy**.
- Your booking emails come without the calendar file, as the event is in your calendar already.

![Account > Calendar, connected to Microsoft 365](gs-account-calendar.webp "Calendar: the account it's connected to, when it last synced, and how much it keeps")

**Microsoft 365:**

1. Click **Connect Microsoft 365**.
2. Sign in to Microsoft with your work account, and accept if it asks.
3. You're back on **Calendar**, connected. Your work is in your calendar within a minute.

**Nextcloud or another CalDAV calendar:**

1. Make an app password for ITFlow on your server - in Nextcloud, **Settings > Security > Devices & sessions > Create new app password**; in iCloud or Fastmail, an app-specific password.
2. Click **Connect CalDAV**, and type your username and the app password - and the server's address, when your admin hasn't given it.
3. Click **Connect**. Your work goes into your own calendar - Nextcloud's **Personal** - within a minute. **Change Calendar** puts it in another of yours, taking ITFlow's events out of the one they're in.

![The Connect CalDAV window](gs-account-calendar-caldav.webp "Connect CalDAV: the server, your username and an app password")

Once connected, **Calendar** shows the account, when it last synced, how many events ITFlow keeps in it and how many of your appointments it read in. **Sync Now** syncs it straight away and checks it for changes you made there. **Reconnect** signs you in again - when it says your sign-in or password was refused, say. **Disconnect** takes ITFlow's events out of your calendar and stops syncing it. To change to another kind of calendar, disconnect, then connect the other.

If your calendar subscribes to your [calendar link](/service-desk/calendar#see-your-schedule-on-your-phone), remove that subscription once you connect, or your work shows twice. See [Calendar sync](/admin/calendar-sync) for everything it does.

## Your canned responses

**Canned Responses** in your account lists the canned responses you keep for yourself, alongside the shared ones, with how often you've used each. See [Canned responses](/service-desk/canned-responses).

## Activity

**Activity** is everything you've done in ITFlow: changes, deletions, sign-ins, and data that went out (passwords you looked at, exports and downloads). Search it, pick a date range, or use the tabs to see one kind.

![Your activity, with tabs for changes, deletions, sign-ins and data out](gs-account-activity.webp "Activity: what you did, when, for which client and from where")

Each sign-in shows the IP address and the browser and system it came from. A sign-in from an IP address your account hasn't used before is marked **New IP**.

> [!WARNING]
> If you see a sign-in that wasn't you, change your password straight away, turn on MFA if it isn't on, and tell your administrator.
