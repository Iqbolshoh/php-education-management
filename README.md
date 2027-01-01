# 🎓 Letter edu: PHP Education Management

Letter edu is a small English-learning site written in plain PHP and MySQL. Visitors read lessons (text and YouTube videos) and then take a worksheet with six kinds of exercises. An AdminLTE panel lets the teacher manage lessons, lesson items, exercises and results.

![Home page](images/home-desktop.webp)

## ✨ Features

**Public site**
- 🏠 Home, About and Lessons pages
- 📖 Lesson page that shows the lesson's items in order. Each item is either a text block or an embedded YouTube video.
- 📝 Worksheet for each lesson. The visitor enters a name, answers the questions, and gets a score. The order of questions, test options and dropdown choices is shuffled on every load.
  - Multiple-choice tests
  - True / False statements
  - Dropdown questions
  - Fill in the blank (not case-sensitive)
  - Matching (left side → right side)
  - Text question with ordered answers
- 📊 Every submitted worksheet is saved with the participant's name and score

**Admin panel** (`/admin`, login at `/login`)
- 📈 Dashboard with the number of topics, questions and submitted results
- 📚 Topics (lessons): add, edit, delete
- 🎬 Lesson items: add, edit, reorder and delete text/video blocks. A pasted YouTube link is reduced to its video ID.
- 🧩 One page for each exercise type
- 🏆 Results for each lesson: participant, total questions, correct answers, percentage
- 👤 User settings: name, email, username, password

## 📸 Screenshots

| Lessons | Lesson page |
| --- | --- |
| ![Lessons](images/lessons-desktop.webp) | ![Lesson page](images/lesson-detail-desktop.webp) |

| Worksheet | Admin login |
| --- | --- |
| ![Worksheet](images/worksheet-desktop.webp) | ![Login](images/login-desktop.webp) |

| Admin dashboard | Lesson items |
| --- | --- |
| ![Dashboard](images/admin-dashboard-desktop.webp) | ![Lesson items](images/admin-lesson-items-desktop.webp) |

| Tests | Results |
| --- | --- |
| ![Tests](images/admin-tests-desktop.webp) | ![Results](images/admin-results-desktop.webp) |

**Mobile**

| Home | Lessons | Lesson | Worksheet | Admin |
| --- | --- | --- | --- | --- |
| ![Home mobile](images/home-mobile.webp) | ![Lessons mobile](images/lessons-mobile.webp) | ![Lesson mobile](images/lesson-detail-mobile.webp) | ![Worksheet mobile](images/worksheet-mobile.webp) | ![Admin mobile](images/admin-dashboard-mobile.webp) |

## 🛠 Tech stack

- PHP with `mysqli` prepared statements (no framework, no Composer packages)
- MySQL / MariaDB
- AdminLTE 3, Bootstrap 4, jQuery, SweetAlert2 and Toastr for the admin panel (bundled in `admin/src`)
- Plain CSS for the public pages; Font Awesome and Google Fonts from CDNs

## 🚀 Getting started

1. **Clone**
   ```bash
   git clone https://github.com/Iqbolshoh/php-education-management.git
   cd php-education-management
   ```
2. **Create the database.** `database.sql` creates the `letter_edu` database, its tables, three sample lessons with exercises, and the admin user.
   ```bash
   mysql -u root -p < database.sql
   ```
3. **Configure the connection.** `config.php` reads these environment variables and falls back to a local XAMPP-style default:

   | Variable | Default |
   | --- | --- |
   | `DB_HOST` | `localhost` |
   | `DB_USER` | `root` |
   | `DB_PASS` | *(empty)* |
   | `DB_NAME` | `letter_edu` |

4. **Run it**
   ```bash
   DB_USER=myuser DB_PASS=secret php -S localhost:8000
   ```
   Open `http://localhost:8000`. The admin panel is at `http://localhost:8000/login/`.

### 🔐 Demo login

| Username | Password |
| --- | --- |
| `iqbolshoh` | `IQBOLSHOH` |

This is a demo default from `database.sql`. Change it under **User settings** after the first login.

### ⬆️ Upgrading an older database

Older copies of `database.sql` created `answers.question_id` without `ON DELETE CASCADE`, so a lesson with a text question could not be deleted. To fix an existing database:

```sql
SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'letter_edu' AND TABLE_NAME = 'answers' AND REFERENCED_TABLE_NAME = 'questions';
-- then, using that name:
ALTER TABLE answers DROP FOREIGN KEY <name>,
  ADD FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE;
```

Old password hashes keep working. They are replaced with `password_hash()` hashes the next time that user logs in.

## 🔒 Security notes

- All queries run through `mysqli` prepared statements, and ids taken from the request are cast to integers.
- User-visible text is escaped with the `e()` helper in `config.php`.
- Passwords use `password_hash()` / `password_verify()`.
- The admin session cookie is `HttpOnly` and `SameSite=Strict`, and the session id changes on login.

## 📁 Project structure

```
├── index.php, about.php, lessons.php   # public pages
├── lesson_detail.php                   # lesson items (text / video)
├── worksheet.php                       # exercises, scoring, result saving
├── 404.php
├── config.php                          # DB class, e(), start_secure_session()
├── database.sql                        # schema + sample data
├── includes/                           # public header and footer
├── login/, logout/                     # admin authentication
├── admin/                              # AdminLTE panel (topics, lesson items, exercises, results, user)
│   ├── includes/                       # navbar/sidebar, CSS/JS includes, footer
│   └── src/                            # bundled AdminLTE, Bootstrap, jQuery, SweetAlert2, Toastr
└── images/                             # README screenshots
```

## 📄 License

[MIT](LICENSE) © 2026 Iqbolshoh Ilhomjonov

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
