# ⚔️ Adventurers Guild

**A rank-based quest marketplace where skills, experience, and reputation build your adventurer's journey.**

Adventurers Guild is a fantasy-themed task marketplace built around a structured ranking and progression system. Requesters publish quests, adventurers undertake them, and the Guild oversees quest approval, difficulty classification, rewards, and fair participation.

Unlike conventional freelance platforms, the Guild does not assign work to solvers. Adventurers choose which quests they want to undertake based on their current rank and abilities.

> 🚧 **Project Status: In Development**

## ✨ Key Features

- **Rank-based progression** – Six adventurer ranks: E, D, C, B, A, and S.
- **Quest marketplace** – Browse and discover quests based on rank, category, skills, and rewards.
- **Guild approval system** – Administrators review quests, determine difficulty, and approve or adjust proposed rewards.
- **Competition quests** – Rank E quests use mandatory competition mode to provide opportunities for new adventurers to gain experience.
- **Standard quests** – Rank D and above use a direct claiming system, allowing one eligible solver to undertake a quest.
- **XP and reputation** – Earn experience points and receive reviews based on completed work.
- **Solver portfolio** – Successfully completed quests become part of an adventurer's portfolio.
- **Reward management** – Track quest rewards and simulated transactions.
- **Quest reviews** – Requesters provide feedback and star ratings for solvers.

💻 Supported Quest Categories

Adventurers Guild focuses exclusively on digital tasks that can be completed using a computer and delivered electronically.

Examples of supported quests include:

Software Development: Websites, applications, scripts, and software tools.

Game Development: Game modifications, plugins, custom assets, and level design.

3D Modelling: 3D models, textures, animations, and digital assets.

Graphic Design: Illustrations, logos, UI/UX designs, and visual content.

Digital Media: Video editing, audio production, and animation.

Technical Services: Automation, data processing, testing, and technical documentation.

Physical tasks, in-person services, and jobs requiring physical delivery are outside the scope of the Guild.

All quest submissions must be deliverable digitally.

## 🏅 Adventurer Ranking System

The Guild recognizes six ranks. Solvers can undertake quests at their current rank or below.

| Rank | Required XP |
|---|---:|
| E | 0 |
| D | 500 |
| C | 1,500 |
| B | 3,500 |
| A | 7,000 |
| S | 12,000 |

### Rank E: Training Ground

Rank E quests are designed for tasks that can typically be completed within one to three days.

All Rank E quests must use competition mode.

- Multiple eligible adventurers can participate.
- Participation is limited to a maximum of three solvers.
- The requester selects one winner.
- Only the winner receives the monetary reward.
- Every participant receives a mandatory project review.
- All participants earn XP according to their review rating.
- The winner receives additional bonus XP.
- Non-winning participants can still build their portfolios through completed participation records.

### Rank D and Above: Standard Quests

Higher-ranked quests involve greater complexity, difficulty, or development time.

- One eligible adventurer claims the quest.
- The quest is exclusively assigned to that solver.
- The requester reviews the submitted work.
- Successful completion earns the solver XP and the approved reward.

## ⭐ XP and Reviews

Rank E participants earn XP according to their review rating.

| Review Rating | Participation XP |
|---|---:|
| 1 star | 10 |
| 2 stars | 20 |
| 3 stars | 30 |
| 4 stars | 40 |
| 5 stars | 50 |

Competition winners receive an additional XP bonus.

For Standard quests, XP is awarded upon successful completion.

Reviews and XP are separate progression measures. Reviews represent feedback and reputation, while XP represents accumulated experience.

## 📜 Quest Governance

The Guild oversees quest publication and completion.

- Requesters propose quest rewards.
- Administrators review quest difficulty and proposed rewards.
- Requesters must accept any adjusted reward before publication.
- Published quest terms cannot be changed directly.
- Competition participants may withdraw without penalty.
- Participants who fail to submit without withdrawing are subject to penalties.
- Requesters must review every competition participant.
- If a requester ignores the review process for 24 hours, a Guild executive takes over completion of the process and the requester receives a penalty.

## 👤 User Roles

| Role | Responsibilities |
|---|---|
| Requester | Create quests, review submissions, select competition winners |
| Solver | Browse quests, participate, submit work, build a portfolio |
| Administrator | Approve quests, assign difficulty, review rewards, manage the Guild |

A user may act as both a Requester and a Solver.

## 🛠️ Technology Stack

The planned technology stack:

- **Backend:** PHP / Laravel
- **Frontend:** Laravel Blade
- **Styling:** Tailwind CSS
- **Database:** PostgreSQL
- **Version Control:** Git / GitHub

## 🧩 Technical Highlights

The project aims to demonstrate practical software engineering concepts, including:

- Role-based access control and authorization.
- Relational database design and data integrity.
- Transaction-safe quest claiming and competition registration.
- Business workflow and state management.
- XP calculation and rank progression.
- Audit logging and accountability.
- Automated testing of business rules.
- File upload and submission management.

## 🚀 Development Roadmap

- [ ] Project setup and authentication
- [ ] User roles and profiles
- [ ] Rank and XP system
- [ ] Quest creation and Guild approval
- [ ] Quest marketplace
- [ ] Standard quest claiming
- [ ] Rank E competition registration
- [ ] Submission and revision management
- [ ] Reviews and winner selection
- [ ] Reward and transaction simulation
- [ ] Solver portfolios
- [ ] Notifications and dashboards
- [ ] Automated testing
- [ ] Deployment and documentation

## 🎯 Project Objective

Adventurers Guild is a portfolio project intended to demonstrate the design and development of a business-oriented web application with meaningful workflows, relational data structures, authorization, and transaction management.

The project is inspired by RPG progression systems, where adventurers develop their abilities, gain experience, build reputation, and advance through increasingly challenging quests.

---

**Project:** Adventurers Guild  
**Status:** In Development  
**License:** To be determined