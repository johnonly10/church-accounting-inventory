# When personal data may have leaked

Draft. A Philippine lawyer or the Data Protection Officer (DPO) must check it before the church relies on it.

A breach can be: someone signed in to an account that is not theirs, a lost laptop or phone, a report sent to the wrong person, a stolen backup, or data that was deleted or changed.

**The clock starts when you know of it, or have good reason to believe it.** NPC Circular 16-03 gives 72 hours to notify the National Privacy Commission (NPC) and the people concerned when notification is required. Do not wait until everything is clear.

Fill in now: DPO ______________ | Pastor ______________ | Website ______________ | Lawyer ______________

## First hour

1. Write down the time, who noticed it and what they saw. Tell the DPO and a pastor.
2. Stop it: reset the password of the account, `php artisan down` if it goes on, or take the server offline in hPanel.
3. Do not delete anything. Save `storage/logs`, the Activity Log, the hosting logs and a copy of the database.

## First day

4. Find out: whose data, which data, how many people, since when, is it still going on? The Activity Log shows sign-ins, changes, opened children's records and downloaded reports. Search for the reference or internet address.
5. Change what may be known: office passwords, database, email and Google keys, `BACKUP_KEY`. For `APP_KEY`, put the old key in `APP_PREVIOUS_KEYS`.
6. The DPO decides with a lawyer whether to notify. In general it is required when sensitive information, or information that can be used for identity fraud, was probably taken by someone without permission **and** it may do serious harm. Church membership, health notes and children's data are sensitive. When in doubt, ask the NPC.

## Within 72 hours

7. Notify the NPC through its Data Breach Notification Management System: <https://dbnms.privacy.gov.ph>. Say what happened, which data, how many people, what you did, and whom to contact. The full report has its own deadline.
8. Tell the people concerned, each one personally: what happened, which of their data, what you do, what they can do, and whom to ask. For children, tell the parent or guardian.

## After

9. Repair the cause, then restore if needed.
10. Write a report, also when no notification was needed. The NPC asks for a yearly report of security incidents.
11. Talk about what to do better.

Sources, read on 28 December 2026: [NPC Circular 16-03](https://privacy.gov.ph/?p=553), [amended rules of RA 10173](https://privacy.gov.ph/wp-content/uploads/2023/06/IRR_RA-10173-as-amended.pdf). The NPC also issued Advisory 2026-02 about the online system; its full text was not read for this guide.
