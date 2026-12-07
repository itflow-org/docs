---
title: When something goes wrong
description: Where ITFlow and the server record what went wrong, the problems people meet most often after installing, and how to ask for help.
access: Server admins
---

## Where to look {#error-logs}

- **Admin > Logs > App Logs** - what ITFlow itself runs into: cron, mail, payment providers and the API. Start here when email isn't going out or a payment is refused. See [App logs](/admin/logs#app-logs).
- **The web server's error log** - PHP's errors, such as a blank page or "500". With the install script it's `/var/log/apache2/error.log`. [Installed by hand](/install/manual#apache), it's the site's own, `/var/log/apache2/itflow.example.com-error.log`. With nginx, it's `/var/log/nginx/error.log`. `tail -f` the log while you reload the page to see the error as it happens.
- **Admin > Update > Debug** - checks the install and the server, and says first what needs putting right: cron, mail, backups, PHP's extensions and limits, HTTPS, disk space, and whether the database matches what the code expects. See [Debug](/admin/maintenance#debug).

## Common problems

### "Login is restricted as ITFlow defaults to HTTPS-only"

You opened ITFlow over plain http://. Get a certificate and use https://, as in [Install by hand](/install/manual#certificate). Behind a reverse proxy, the proxy has to tell ITFlow the visitor came over HTTPS - see [config.php](/install/config-php#proxy).

### A blank page, or "500 Internal Server Error"

PHP stopped on an error, and the web server's error log says which. It's often a PHP extension missing after PHP was upgraded. Install the extension for the new version, such as `apt install php8.4-intl`, and restart the web server.

### "Database Connection Failed"

ITFlow can't reach its database. Check MariaDB is running, with `systemctl status mariadb`, and that the database details in [config.php](/install/config-php) are right.

### "Potential Security Violation"

`config.php` tells ITFlow to read visitors' addresses from a proxy's header, but the request didn't come through the proxy. See [Behind a reverse proxy or Cloudflare](/install/config-php#proxy).

### "Your IP address has been blocked due to repeated failed login attempts"

After 15 failed sign-ins in 10 minutes, ITFlow turns away sign-ins from that address. The block lifts by itself once the failures are more than 10 minutes old. [Security and sign-in](/admin/security#failed-sign-ins) has more.

### "Your MFA session expired" {#mfa-expired}

The two-step code has to go in within five minutes of the password - after that, sign in again, with your authenticator app open first. From 26.12 to 26.12.3, pressing Enter after typing the code - or a password manager sending it too - could also show this straight away and leave you signed out; update to 26.12.4 or later.

### "Your vault session has expired" {#vault-expired}

Saving a credential or making an API key says this when your credentials aren't open. Sign out and back in, with your password, and it should go.

If it doesn't, an admin can check on **Admin > Backup** with **Export the Master Key**. "Your password is correct but the master key could not be unwrapped" means your copy of the vault key is gone, and signing in again can't bring it back. An admin whose credentials open gives you a new copy by [setting your password](/admin/users#new-password). When nobody's open, see [Restoring the master key](/admin/maintenance#master-key-restore). In 26.12.7 and earlier, changing a password while your credentials were locked lost the copy this way - your own on **Account > Security**, or another agent's set from **Users**.

### Email isn't going out, or email isn't becoming tickets

Go to **Admin > Cron**:

- **Cron hasn't run yet**, or **Cron has stopped** - the cron entry is missing or failing. The page shows the line to add, with a button that copies it. To see what goes wrong, run it yourself as the files' owner: `sudo -u www-data php /var/www/itflow.example.com/cron/cron.php`
- **Cron is switched off** - click **Turn Cron On**.
- **Mail Queue** or **Ticket Email Parser** shows **Failed** or **Skipped** - the job says why under its name.

If cron is running, look at [App Logs](/admin/logs#app-logs) and the [mail queue](/admin/mail#the-mail-queue) for what the mail server said.

### The email parser fails with "Server closed the connection (EOF)" {#email-parser-eof}

Some mail servers close a connection now and then, between one step and the next. Before 26.12.7 the Ticket Email Parser stopped there, with **Cron job ticket_email_parser failed: Server closed the connection (EOF)** in App Logs. Its email waited in the inbox for the next run a minute later, so none was lost - but email after it in that run could land in [Unprocessed Email](/service-desk/unprocessed-email) as one that couldn't be taken.

From 26.12.7 it connects again and carries on, and App Logs notes **The mail server closed the connection while ... - ITFlow connected again and carried on**, saying at which step. Now and then is nothing to act on. If the job shows **Failed** because the mail server closed the connection again once ITFlow had connected again, it left the inbox as it was for the next run - if that keeps happening, ask your mail provider whether they limit how often a mailbox signs in, or how many connections it can have.

### A cron job's last run doesn't change, but its work gets done {#cron-old-lines}

Email becomes tickets, say, but **Admin > Cron** shows the Ticket Email Parser last running days ago, and Cron Watch emails that it has fallen behind. Something besides `cron.php` runs the job: an old cron line from before 26.08, when each job had a line of its own. The install script wrote them to `/etc/cron.d/itflow`.

From 26.12.5, **Admin > Cron** lists the lines it finds in `/etc/crontab` and `/etc/cron.d`, with the file and line number - take them out, or put `#` in front of them. Keep only the one line that runs `cron/cron.php`. A line in a user's own crontab can't be read from ITFlow, so the job says it was started by something else instead - look with `sudo crontab -l` and `sudo crontab -l -u www-data`.

Until they're gone, they step aside while `cron.php` is running, so nothing runs twice. Before 26.12.5 they took the job's turn, and turning the job off in ITFlow didn't stop them.

### A cron job fails with "Can't open its lock file" {#cron-lock-file}

A run as another user - usually root, with `php cron/cron.php` typed in a root shell - left the job's lock file in `/tmp`, and the web server's user can't open it. Delete the file the error names - it's only a lock - with `sudo rm`, or restart the server. From 26.12.5, cron started as root runs as the user that owns ITFlow's files, so it doesn't happen again. Before 26.12.5, such a file stopped every job after it without a word.

### Blocked or banned by a web application firewall {#waf}

A web application firewall in front of ITFlow - CrowdSec's with the OWASP Core Rule Set, ModSecurity, Cloudflare's - reads what is posted for attacks, and takes what people write for one: a rich-text editor's picture, coloured text or alignment, a ticket subject that starts with "schedule" (a Linux command, to it), or SQL pasted into a subject, a task or a note. So everything ITFlow's pages post - new tickets and their subjects, replies and drafts, tasks, documents, Knowledge Base articles, the client portal's tickets, and every other form - is sent as a file beside the form, which these firewalls don't read for that. ITFlow puts it back as it arrives, and checks and cleans it as it always has.

A post too big to go as files - larger than PHP's `upload_max_filesize` allows, in more parts than `max_file_uploads` - still goes the old way, and a firewall may block it. Raise those limits as below, or have the firewall leave ITFlow's address out of its XSS rules. If you were banned before updating, lift it - with CrowdSec, `cscli decisions delete --ip <address>`.

Searches are the one thing a firewall still reads: what you search for is in the page's address. With CrowdSec, a search that starts with "schedule" or is a piece of SQL can still be blocked.

Before 26.12.6, CrowdSec also blocked creating a ticket or a recurring ticket, whatever was written in it: its copy of the rules took the names of the fields that book the work, which began with "sched", for a Linux command. They have new names now, so if you switched rule 932260 off for ITFlow because of it, you can switch it back on.

To see what CrowdSec blocked and why, run `sudo cscli alerts list`, then `sudo cscli alerts inspect <id> -d` with the alert's ID. In the event, `matched_zones` names the field and `data` the words it took for an attack - worth including when you report it.

### An upload fails, or a backup is too large to restore

PHP's limits are too low. Set `upload_max_filesize` and `post_max_size` to `500M`, and restart the web server - see [Install by hand](/install/manual#php-limits). With nginx, `client_max_body_size` must be as large. A backup bigger than that can be [restored from the command line](/install/moving#command-line), which has no limit.

### Setup says ITFlow's folder can't be written to

The web server's user has to own ITFlow's folder: `chown -R www-data:www-data /var/www/itflow.example.com`.

## Asking for help {#help}

Ask on the [ITFlow forum](https://forum.itflow.org). Say what you did, what happened, and what you expected, and include:

- The ITFlow version and database version, from **Admin > Update**
- The error from the web server's error log, or the App Logs entry
- How you installed ITFlow, and the report from **Copy for Support** on **Admin > Update > Debug** - versions and what needs a look, without your host names, paths or keys

Never post `config.php`, passwords, keys or your clients' data.
