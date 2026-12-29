# Answering data privacy requests

Draft, to be checked by the Data Protection Officer (DPO). Requests come in at `/data-privacy-requests` and wait under **Privacy Requests** in the menu of the IT team.

1. **Be sure who is asking.** The email address is confirmed, but for children's data, deletion or anything unusual, also call or meet. For a child, check that the person is the parent or guardian. Never ask for a password.
2. Set the status to "Being worked on".
3. Do what was asked:

| Request | How |
|---|---|
| See or receive a copy | `php artisan privacy:export EMAIL FILE` (outside the public folder). Remove what is about other people, give it safely, then delete the file. |
| Correct | The person can change most of it. A pastor changes the rest under Users. |
| Delete or block | First ask: does a law, an open question or the safety of a child need this record? Look with `php artisan privacy:erase EMAIL`. Erase with `--yes`. Finance records and the activity log stay. Older backups still have the data until they are removed. |
| Object, or withdraw consent | Stop that use, and delete the record when there is no other reason to keep it. |
| Complaint | Give it to the DPO. |

4. Write down what you did and how you checked the person, then close the request.
5. Answer by email. When you decline, say why, and that the person can go to the National Privacy Commission.

Deadline for an answer: to be confirmed by the DPO: ______

## How long records are kept

Set the `RETENTION_...` lines in `.env` after the church decided. Until then nothing is deleted. Look first with `php artisan privacy:retention`.
