---
title: Text messaging
description: Text clients from one support number through Skyetel or Twilio, or only take texts in - set it up, have texts come back into ITFlow, text clients about their tickets, visits and invoices, and see who opted out and every text sent and received.
where: Admin > Integrations > Text Messaging
access: Admins
---

ITFlow texts through Skyetel or Twilio, from one support number. Once it's set up:

- Agents answer a ticket by text with **Text reply** - see [Working a ticket](/service-desk/working-a-ticket#reply).
- A text from one of your contacts opens a ticket, and what they text next goes on it - see [Text to ticket](/admin/tickets#text-to-ticket).
- Texts from anyone else, verification codes and spam wait in **Texts** - see [Texts and verification codes](/service-desk/texts).
- Contacts who agree to texts hear about their tickets, visits and invoices - see [Texts to clients](#texts-to-clients).

If sending is a hassle to set up - registering a US number for texting, say - start with [Receive only](#receive-only): texts still come in, and nothing is texted out.

## Before you start

### Skyetel {#skyetel}

You need, in [Skyetel's portal](https://portal.skyetel.com):

- A number with **SMS** turned on. A number has to be in a good state before Skyetel lets you turn it on.
- For a US number, its **SMS registration** done. Carriers block texts from a US number that isn't registered. Canadian numbers don't need it. Not needed for [Receive only](#receive-only).
- An API key - the gear at the top right, then **API Keys**. It gives you a **SID** and a **Secret**. The secret is shown once, so copy it then. Not needed for Receive only.

### Twilio {#twilio}

You need, in the [Twilio console](https://console.twilio.com):

- A number that can send SMS - under **Phone Numbers > Manage > Active numbers**, SMS shows among its capabilities.
- For a US number, its **A2P 10DLC** registration done - a brand and a campaign, with the number in the campaign's **Messaging Service** - or, for a toll-free number, its toll-free verification. Carriers block texts from a US number that isn't registered. Not needed for [Receive only](#receive-only).
- Your **Account SID** and **Auth Token**, from **Account Info** on the console's home page. With the Auth Token saved, ITFlow checks that each text coming in is really from Twilio, so add it even for Receive only.

A trial account only texts numbers you've verified in Twilio, and starts each text with a line saying it's from a trial account.

## Set it up

1. In **Admin > Integrations > Text Messaging**, click **New Provider**, and pick **Skyetel** or **Twilio**.
2. Under **Texts**, pick **Send and receive**, or **Receive only**. Enter **Your number**, with its dial code (+1 412 555 0100), and - to send - its keys: Skyetel's **SID** and **Secret**, or Twilio's **Account SID** and **Auth Token**.
3. Click **Create**. If anything is wrong, it says so beside the field, and nothing is saved until it's right.
4. Copy the address in **Texts come back to** with the copy button.
5. Send texts to that address, in your provider's portal:
   - **Skyetel** - open the number, then its **SMS** tab. Send texts to a **Callback URL**, paste the address, and pick **POST**.
   - **Twilio**, a number in a Messaging Service, as A2P registration puts it - under **Messaging > Services**, open the service, then **Integration**. Pick **Send a webhook**, paste the address as the **Request URL**, pick **HTTP POST**, and save.
   - **Twilio**, a number in no service - under **Phone Numbers > Manage > Active numbers**, open the number. Under **Messaging Configuration**, set **A message comes in** to **Webhook**, paste the address, pick **HTTP POST**, and save.
6. On the provider's menu, click **Send a Test Text** and send one to your own mobile. For Receive only, skip this one.
7. Text the number back from your mobile. It shows in **Texts > Unmatched** on the agent side, as your mobile isn't a contact.

> [!NOTE]
> The address carries a key, so only your provider can post texts to it. If it gets out, use **New Inbound Address** on the provider's menu, then paste the new one into the provider's portal. The old one stops working at once. Twilio's texts are also signed with your Auth Token, and ITFlow turns away any that aren't - if texts to a Twilio number stop arriving after you change the Auth Token in Twilio, save the new one in the provider's **Edit** window. [App Logs](/admin/logs#app-logs) say when a text was turned away.

## Receive only {#receive-only}

Set to **Receive only**, ITFlow takes texts in and texts nothing out. Texts to your number still become tickets and replies on them, and verification codes, texts from strangers and spam still wait in **Texts**. But:

- Agents don't get **Text reply** on a ticket. On one that came in by text, the reply box says so, with the number to call - replies go by email or the portal.
- No ticket number is texted back for a new ticket, and STOP, START and HELP aren't answered - a STOP is still kept.
- No [texts to clients](#texts-to-clients) go, and the switches to agree to them are hidden on contacts and in the client portal.

It needs no keys - though with Twilio's Auth Token saved, texts coming in are checked as being Twilio's - and the number doesn't have to be registered for sending. Set it in the provider's **Edit** window. Setting a provider that sent to Receive only cancels the texts waiting to go - they'd go late otherwise. To start sending, pick **Send and receive** and add the keys.

## The provider

The list shows the provider, whether it's on, whether it's **Receive only**, its number, the address texts come back to, and when the last text came in. Above it are the texts sent, failed and received in the last 30 days.

From a provider's menu:

- **Edit** - Send and receive or Receive only, its number and keys. Leave the secret or Auth Token empty to keep the saved one.
- **Send a Test Text** - to any number, through the provider, for real. Not for Receive only.
- **New Inbound Address** - a new key for the address texts come back to.
- **Turn Off** - nothing is texted, and texts to the number aren't taken in. Texts waiting to go wait until it's on again.
- **Delete** - nothing more is texted, and texts to the number stop reaching ITFlow. The texts already sent and received stay in the log and on their tickets.

### Skyetel and Twilio together {#both}

You can set up both - while moving from one to the other, say. Texts to either number come in, but ITFlow texts from one number only: the first set up that's on and sends. When more than one is on, the list says which. Once clients text the new number, turn the old provider off, or set it to Receive only.

## Texts to clients {#texts-to-clients}

ITFlow can text your clients about their work, as it emails them. Nobody gets these texts until they agree - see [Who gets them](#who-gets-them).

Choose what's texted under **Texts to clients**, below the list of providers on this page, and **Save**:

![Texts to clients](adm-texts-to-clients.webp "Texts to clients: what ITFlow texts clients by itself")

| Setting | What's texted |
|---|---|
| **Text them about their tickets** | When a ticket is opened for them and when it's resolved - or those and each reply an agent emails them. Not for a ticket they opened by text, which already got its number. |
| **Text them when a visit or call is booked** | When a visit or remote work is booked on their ticket, when it's cancelled, and a reminder the day before. |
| **Text invoices and payment reminders, with a link to pay** | With the email, to the people it's emailed to who agreed to texts - when you send an invoice, when a recurring invoice sends itself, and with the payment reminders. |

Texts about a ticket go to the ticket's contact. Replying to one adds to the ticket, and replying to the resolved text opens the ticket again.

Texts ITFlow sends by itself that would land between 9pm and 8am, your time, wait for the morning. A reminder for an early visit goes when it's due. Texts an agent sends, like **Text reply**, go straight away.

### Who gets them {#who-gets-them}

A contact gets these texts once they've agreed, and has a mobile number. There are three ways:

- **On their contact** - on the **Roles** tab, turn on **Texts**, when they've told you they want them.
- **Ask them by text** - on the contact's page, next to **Texts**. They're texted asking whether texts are all right, and replying **YES** within a week turns them on.
- **In the client portal** - under **Your Account**, they turn on **Text me about my tickets, visits and invoices**.

The contact's page shows when and how they agreed, as a record. If they replied STOP, it says so, and nothing is texted until they text START or turn texts on in the portal.

## STOP, START and HELP {#keywords}

Carriers expect texts like these answered, and ITFlow answers them for you - except on Twilio, which answers them itself, so ITFlow doesn't answer a second time. Either way, ITFlow keeps who opted out and back in:

| They text | What happens |
|---|---|
| **STOP**, **UNSUBSCRIBE**, **CANCEL**, **END** or **QUIT** | They're told they won't get more texts. Nothing more is texted to the number until it texts **START**, and **Text reply** is greyed out on their tickets. |
| **START** or **UNSTOP** | They're told texts are back on. |
| **HELP** or **INFO** | They're told your company's phone number and email, and how to stop texts. |

Each is noted on the ticket they're texting on.

**Opted Out and Blocked** lists the numbers that replied STOP, and the ones an agent marked as spam. **Opt Back In** is for someone who asked for texts again by phone, email or in person. **Unblock** lets a number's texts come in like any other.

## Every text sent and received {#log}

**Text Messages**, a button on **Admin > Integrations > Text Messaging**, lists every text, newest first. Use the tabs for **Waiting**, **Failed**, **Sent** and **Received**, and search by number, words, contact, client or ticket.

Each text shows where it stands:

- Going out: **Waiting**, **Sent**, **Failed** with why, or **Not sent** because they replied STOP.
- Coming in: **On a ticket** (with a link to it), **In Texts**, **Code**, **Spam** or **Keyword**.

A text that failed can be retried, and one waiting can be cancelled. Tick several to do it to all of them.

A text that can't go is tried three times, a couple of minutes apart. Texts go one a second, as Skyetel and Twilio allow. The **Text Messages** job in [Maintenance > Cron](/admin/maintenance#cron) sends the ones waiting.

Twilio takes a text before the carrier does, so one it took can still fail - to a number that isn't registered for texting, a landline, or one the carrier filtered as spam. Twilio says so within a minute or so, and the text turns to **Failed** with why.

> [!NOTE]
> Verification codes are masked here. Only [Texts > Codes](/service-desk/texts#codes) reveals them.

## How long texts are kept

| Text | Kept |
|---|---|
| A verification code's words | A day. That a code came from that sender is kept. |
| Spam and dismissed texts | 30 days |
| Everything else | A year |

A text that went on a ticket stays on the ticket as a reply, however long the log keeps it.
