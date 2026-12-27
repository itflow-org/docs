---
title: Browser add-on
description: Fill in, copy and save your clients' logins from Firefox, Chrome or Edge - installing the ITFlow add-on, connecting it, its PIN, and what it keeps.
where: Your name > Account > Security > Browser add-on
access: Agents whose role has Credentials. Saving logins needs Modify
---

The ITFlow add-on puts your [credentials](/documentation/credentials) in your browser. On a sign-in page, click its button and pick whose login it is: the username and password are filled in, and the 2FA code is copied, ready to paste. Sign in somewhere new, and it offers to save the login to a client.

It shows what ITFlow shows you - your role and the clients you can see decide what's in it - and every password it opens is in the audit log.

![The add-on open on a firewall's sign-in page, listing each client's firewall login](doc-addon-popup.webp "Many clients' firewalls are at the same address, so each login shows its client first")

It needs ITFlow 26.12.15 or later on an `https` address, and Firefox 140, Chrome 153 or Edge 153 or later on a computer. It looks and works the same in each. The pictures here are of Firefox.

## Install it {#install}

In the browser you want it in, open **Account > Security** in ITFlow and find **Browser add-on**. The button there names the browser you're in. If there isn't one, ask whoever runs ITFlow at your company for the add-on.

![The Browser add-on card, with Get It for Firefox beside Connect a Browser](doc-addon-get.webp "The button offers the add-on for the browser you're in")

### In Firefox {#install-firefox}

1. Click **Get It for Firefox**. Firefox asks whether your ITFlow may install an add-on. Click **Continue to Installation**.

   ![Firefox asking whether to allow your ITFlow to install an add-on](doc-addon-allow.webp "It should name your own ITFlow's address")

2. Firefox lists what the add-on can do. Click **Add**. To use it in private windows too, tick **Allow extension to run in private windows** first.

   ![Firefox asking whether to add ITFlow, with what it can do](doc-addon-install.webp "Firefox asks before it adds anything")

### In Chrome or Edge {#install-chrome}

1. Click **Get It for Chrome** or **Get It for Edge**. The add-on's page in the browser's store opens. Add it from there. Edge may ask you to allow extensions from the Chrome Web Store first.
2. To keep the ITFlow button in sight, click the puzzle piece beside the address bar, then the pin next to ITFlow - the eye, in Edge.

### What it asks for {#permissions}

It asks for all websites so it can find the sign-in form on the page you're on, and for the clipboard to copy a password and take it off again. The authentication information it "collects" is your logins, which go between your browser and your own ITFlow and nowhere else.

### Update it {#update-add-on}

Chrome and Edge update it by themselves. In Firefox, new versions come with ITFlow: the add-on says when one is ready, and **Update** opens ITFlow with a button to click. Firefox asks you the same two things as before. You stay connected, with the same PIN. Clicked **Not now**? The button is still at the end of the add-on's [settings](#settings).

## Connect it to your ITFlow {#connect}

A page opens once the add-on is in. If you closed it, click the ITFlow button - the paper plane beside the address bar - and then **Set up**.

1. Type **Your ITFlow's address**, such as `itflow.example.com`, and click **Continue**.

   ![The add-on's first page, asking for your ITFlow's address](doc-addon-address.webp "Any page of your ITFlow will do as the address")

2. ITFlow opens. Sign in as you usually do, and the **Connect a Browser** window comes up. Type your password and click **Connect**. The **Name** is how the browser is listed in your account - change it if you use more than one.

   ![The Connect a Browser window in ITFlow, with a name and your password](doc-addon-connect.webp "Your ITFlow password lets this browser in")

3. Choose a **PIN** of at least 6 numbers or letters, type it again and click **Connect**. It unlocks the add-on in this browser, so make it different from your ITFlow password.

   ![Choosing a PIN for the add-on](doc-addon-pin.webp "The PIN is for this browser alone")

The paper plane turns blue: it's connected and unlocked. You're emailed that a browser was let in to your credentials - if that wasn't you, disconnect it and change your password.

> [!TIP]
> Didn't come back to the add-on by itself? ITFlow shows **Your code** under **Browser add-on**. Copy it, click **I have a code** on the add-on's page and paste it there. A code works once, for 10 minutes.

## Fill in a login {#fill-in}

The number on the button is how many logins are for the page you're on. Click the button, then the login. For a login with a 2FA code, the code is copied as well.

- **From the keyboard**, <kbd>Alt</kbd> <kbd>Shift</kbd> <kbd>L</kbd> fills it in straight away when only one login fits, and opens the list when there are more. <kbd>Alt</kbd> <kbd>Shift</kbd> <kbd>K</kbd> opens the list - type to search, and <kbd>Enter</kbd> picks the first. On a Mac, <kbd>Alt</kbd> is <kbd>Option</kbd>.
- **From the page**, right-click in the username or password box and pick **ITFlow > Fill in the login from ITFlow**.
- **When a site asks in steps** - the username first, then the password, then a code - do the same again on each page. The add-on remembers which login you picked.

A login is listed for a page when its **Opens at** or **Also at** address in ITFlow is for that site. `portal.example.com` is listed on `login.example.com` too, and a Microsoft 365, Google, Apple, Intuit or Atlassian login on the page those services sign in on. If one you expect isn't there, check its address in ITFlow.

### Work on one client {#one-client}

Pick a client at the top, and the add-on lists only theirs until you go back to **All clients**. The keyboard shortcut keeps to them too, so on a firewall at 192.168.10.1 it fills in that client's login without asking.

![The add-on with one client picked, listing only their logins](doc-addon-client.webp "One client picked: their firewall first, as that's the page, then the rest")

### Find any other login {#search}

Search takes any part of the client, name, username, website or description - `harbor fire` finds Harbor Point's firewall. Beside each login, the person copies its username, the key its password and the clock its 2FA code. The arrow opens the rest.

![One login open in the add-on, with its username, 2FA code and website](doc-addon-details.webp "The eye shows a password or a 2FA code. The arrow beside the website opens it in a new tab")

- **Open in ITFlow** opens the credential itself, to change anything else about it.
- A password you copy is cleared from the clipboard after 30 seconds, unless you've copied something else since.
- A login whose password is in the [client's own vault](/documentation/credentials#external) has a link to it there, as in ITFlow.

### On another site {#other-site}

The add-on fills in a login only on the site it's for. Ask for it anywhere else and it tells you which site the login is for and which one you're on. It does the same when a login is kept for `https` and the page isn't encrypted.

![The add-on warning that a login is for another site than the page](doc-addon-other-site.webp "Stop here if you didn't expect this")

> [!WARNING]
> A page that looks like Microsoft 365's sign-in, without the logins the add-on usually lists there, may well be a fake. Check its address before you click **Fill in anyway**.

### When the browser itself asks {#browser-prompt}

Many switches, printers and other devices don't have a sign-in page. The browser asks for the username and password in a box of its own. The add-on opens a window first, with the logins for that address: click the one to use.

![The add-on's window for a device that asks through the browser, listing each client's login for it](doc-addon-prompt.webp "The page waits while you pick")

- **It isn't in the list?** Search for it. The add-on asks before it uses a login kept for another address.
- **Type it myself**, or closing the window, goes to the browser's own box.
- **Never on this site** leaves that address to the browser from then on. [Settings](#settings) has the list.

Nothing is sent until you click a login, even when only one fits. If the device turns it down, the window comes back and says which one it was.

## Save a new login {#save}

Sign in to a site with a login ITFlow doesn't have, and the add-on offers to save it.

![A bar on a website offering to save the login to ITFlow](doc-addon-offer.webp "Save, not now, or never on this site")

1. Click **Save**.
2. Start typing the **Client** and pick them. It's filled in already when you've picked a client in the add-on, or when only one client has logins for the site.
3. Change the **Name** to what your team will look for, and add the **2FA key** if you have it.
4. Click **Save to ITFlow**.

![The Save a login window, with the client, name, username, password and website](doc-addon-save.webp "It goes under the client's Credentials straight away")

Add what it belongs to, its tags and notes in ITFlow afterwards - see [Credentials](/documentation/credentials).

If the site turned the login down, or you moved on without answering, it isn't lost: the button shows **+** for a few minutes, and the login is at the top of the add-on's list to save.

To add one you haven't signed in with, click **New** at the bottom of the add-on.

### Update a password {#update}

Sign in with a new password for a login ITFlow has, or change it on the site, and the add-on offers to update it. Click **Update**, check it's the right login, and click **Update password**. The old password is kept under [Earlier passwords](/documentation/credentials#earlier).

![The New password window, with the login whose password changed](doc-addon-update.webp "Pick the login it was, when more than one has that username")

### Make a password {#make}

Click **Password** at the bottom of the add-on for a random one of the length you choose, and **Copy** it. On a site's own form, right-click the new password box and pick **ITFlow > Fill in a new random password** - it fills in the box that asks for it again, too.

## Locking and the PIN {#locking}

The add-on locks when you've been away from the computer for 30 minutes, when the browser closes, and 12 hours after you unlocked it. The padlock locks it straight away. The paper plane is grey while it's locked - click it and type your PIN.

Five wrong PINs in a row disconnect the browser, and you're emailed.

**Forgotten your PIN?** Click **Disconnect** beside the browser in ITFlow, under **Account > Security**. Then type anything as the PIN - the add-on finds it's no longer connected, and **Set up** starts again.

## Settings {#settings}

Click the sliders beside the padlock.

![The add-on's settings: locking, the clipboard, saving, the PIN and Disconnect](doc-addon-settings.webp "Changes are kept as you make them")

- **Lock when you are away for** - 5 minutes to 4 hours, or not until the browser closes.
- **Clear what was copied after** - 15 seconds to 5 minutes, or never.
- **After filling in a login that has a 2FA code, copy the code** - on, to start with.
- **When a site asks with Firefox's own prompt, let me pick a login** - on, to start with. Under it are the sites you picked **Never on this site** for.
- **Offer to save logins I type in** - on, to start with. Under it are the sites you picked **Never here** on, to take off the list again.
- **PIN** - change it here, with the one you have.
- **Disconnect this browser** - your credentials stay in ITFlow.
- The add-on's version is at the end, with **Update** when ITFlow has a newer one for Firefox.

Change the keyboard shortcuts in the browser. In Firefox, open **Add-ons and themes**, click the gear, and pick **Manage Extension Shortcuts**. In Chrome go to `chrome://extensions/shortcuts`, in Edge to `edge://extensions/shortcuts`.

## Your connected browsers {#browsers}

**Account > Security > Browser add-on** lists every browser you've connected, and when and from where each was last used. **Disconnect** one you no longer use, or on a computer you've lost - its add-on can't open anything from then on.

These also disconnect them:

- your ITFlow password changing, by you or an administrator
- an administrator resetting your MFA, or archiving you
- an administrator disconnecting them in [Admin > Users > Browser Add-on](/admin/users#browsers), one by one or all at once - you're emailed
- an administrator running **Incident Response**

While your account is disabled, the add-on opens nothing. [Remembered browsers](/getting-started/account#security), on the same page, are something else: the ones that skip your MFA code when you sign in to ITFlow.

## What it keeps, and what your admin sees {#what-it-keeps}

- Passwords stay in ITFlow. The add-on asks for one when you use it, and ITFlow checks your role and clients each time.
- On the computer it keeps what identifies this browser to ITFlow. That opens nothing without the PIN, which ITFlow checks - so a copied browser profile gets five tries and no more.
- While it's unlocked, the names, usernames and websites of your credentials are in the browser's memory. They're gone when it locks.
- ITFlow isn't told which sites you visit. When you sign in to a site it has logins for, the add-on has ITFlow compare what you typed with them. A login for any other site is sent only if you save it.
- Each password and 2FA code you fill in, copy or show is in the [audit log](/admin/logs), marked as opened in the browser add-on and with the browser's name. So are logins saved and passwords changed with it.

## When something isn't right {#problems}

| What you see | What to do |
|---|---|
| Your ITFlow "didn't answer" | Open ITFlow in a tab. If it opens there, try again. If you get a certificate warning there, the certificate needs fixing first. |
| Your ITFlow "answered with something else" | A firewall, or a sign-in page in front of ITFlow such as Cloudflare Access, is stopping the add-on. Ask your administrator to let `/api/browser/addon.php` through. |
| "It may need updating" | Your ITFlow is older than 26.12.15. See [Updating ITFlow](/install/updating). |
| "ITFlow's database update has to run first" | An administrator runs it in **Admin > Maintenance > Update**. |
| "There is no sign-in form on this page to fill in" | Open the page the site signs in on. If the browser's own username and password box is up, close it and load the page again: the add-on's window [opens first](#browser-prompt). |
| The browser's own box comes up by itself | You may have picked **Never on this site** for the address, or switched the window off - see [Settings](#settings). |
| "This browser is no longer connected" | It was disconnected - see [Your connected browsers](#browsers). Connect it again. |
| The vault "has a new key since this browser was last unlocked" | An administrator gave the credential vault a new key. Connect the browser again. |
| No offer to save | Your role may only read credentials, the add-on may be locked, or you picked **Never here** for the site - see [Settings](#settings). |
