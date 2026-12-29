# What personal data the website keeps

A start for the church's record of processing. The columns with "confirm" need the church, its Data Protection Officer or its lawyer.

| Data | Table | Sensitive | Who sees it | Protection | Purpose | Legal basis | Kept for |
|---|---|---|---|---|---|---|---|
| Name, email, photo, role | `users` | Shows religion | Pastor, leader, IT (read only); ministry teams see names | Password hash, roles | Account | confirm | confirm |
| Department, leader, ministry, position | `users` | Shows religion | Pastor, leader, ministry | Roles | Church life | confirm | confirm |
| Applications | `ministry_applications` | Shows religion | Team of that ministry | Phone number encrypted | Choose volunteers | confirm | setting |
| Children, health notes, emergency contacts | `posterity_participants` | **Health, children** | Posterity team, own guardian | Encrypted; opening is logged | Safety of children | confirm | confirm |
| Permissions and attendance of children | `posterity_consents`, `posterity_attendances` | Children | Posterity team, own guardian | Roles, log | Safety, proof | confirm | confirm |
| Assignments, practices, seats | ministry tables | Shows religion | Team of that ministry | Roles | Planning | confirm | confirm |
| Lessons, quizzes, certificates | `pepsol_user_*`, `pepsol_certificates` | Shows religion | Leader, the member | Roles | Discipleship | confirm | confirm |
| Messages and replies | `contacts`, `contact_replies` | Maybe | Leader | Roles | Answer | confirm | setting |
| Givers and amounts | `revenues` | Shows religion | Finance staff | Roles, log | Accounting | confirm | confirm, tax law |
| Sign-ins, internet address, actions | `sessions`, `audit_logs` | No | Pastor, IT (read only) | Signed lines | Security | confirm | setting |
| Notifications: title, short text, page, read or not | `notifications` | Maybe, for example a ministry name | Only the person who got it | Own account only, no amounts or health notes, live signal without text | Tell people the news | confirm | setting |
| Support tickets, replies, files | `support_tickets`, `support_ticket_*` | Maybe, in screenshots | IT, the person who reported it | Roles, private files, log | Fix problems of the website | confirm | confirm |
| Privacy requests | `privacy_requests` | Maybe | Pastor | Encrypted, log | The law | confirm | setting |

Others who receive data: the hosting company, the email service, Google (sign-in). Confirm the agreements, and the countries where the data is stored.

Registration with the National Privacy Commission: NPC Circular 2022-04 asks for it when an organization has 250 employees or more, or keeps sensitive information of 1,000 people or more, or its processing is likely to be a risk for people. Church membership counts as sensitive, so count the members and ask the Data Protection Officer. Source: [Circular 2022-04](https://privacy.gov.ph/wp-content/uploads/2023/05/Circular-2022-04.pdf).
