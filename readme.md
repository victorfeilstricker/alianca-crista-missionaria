# Aliança Cristã Missionária — Institutional Web Portal

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![YouTube API](https://img.shields.io/badge/YouTube_Data_API-v3-FF0000?style=for-the-badge&logo=youtube&logoColor=white)

An institutional web platform and community portal developed for **Instituto Aliança Cristã (Aliança Cristã Missionária)**. The system connects churches, pastors, and community members across Rio Grande do Sul, featuring church registration with LGPD compliance, automated YouTube live stream integration, a moderated community media feed, and a complete administrative dashboard.

---

## ✨ Key Features

### 🌐 Public Portal
- **Institutional Pages:** Home, About Us, News/Newsletter, and Contact form.
- **LGPD Compliance (Brazil's General Data Protection Law):** Dedicated privacy policy page (`lgpd.html`) and mandatory terms-acceptance checkbox during registration, recorded directly in the database.
- **YouTube Live & Videos (`lives.php`):** Integrated with the **YouTube Data API v3** to automatically detect active live streams, list recent broadcasts/videos from the official channel, and provide a direct call-to-action button to visit the channel.

### 📢 Community Feed & Moderation Workflow
- **Interactive Feed (`feed.php`):** Displays approved photos and videos with pastor and church/congregation credits, plus an interactive comment section.
- **Submission Pop-up Modal:** Users can submit new photos or videos along with the Pastor's Name and Church/Congregation directly from a modal window.
- **Automatic Media Detection:** Automatically classifies uploaded files (`foto` or `video`) based on file extensions to render the proper HTML media player or image preview.
- **Admin Approval Queue (`admin_postagem.php` & `moderacao.php`):** All new submissions enter a `pendente` (pending) queue. Administrators can preview the media and either **Approve** or **Reject** posts before they go live.

### 🛡️ Administrative Dashboard
- **Centralized Management:** Dedicated modules for Maps (`painel.php`), Statistics (`dashboard_estatisticas.php`), Suggestions (`solicitacao.php`), Reports (`relatorio.php`), Newsletter (`admin_newsletter.php`), Contacts (`admin_contato.php`), Registrations (`admin_cadastro.php`), and Post Moderation (`admin_postagem.php`).
- **Real-Time Plan Countdown Banner:** A live JavaScript countdown timer displayed across the admin header, alerting administrators of the remaining months, days, hours, minutes, and seconds of the 12-month system plan.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.x with PDO (PHP Data Objects) for secure database queries
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Custom institutional palette: Dark Blue `#1c4271` & White), Vanilla JavaScript
- **External APIs:** YouTube Data API v3
- **Local Server Environment:** XAMPP (Apache + MySQL)

---

## 📂 Project Structure

```text
aliancaCristaMissioneira/
├── img/                        # Institutional logos and visual assets
├── uploads/                    # User-uploaded photos and videos
├── style.css                   # Global stylesheet
├── conexao.php                 # MySQL PDO database connection
├── home.html                   # Main landing page
├── sobre.html                  # About Us page
├── lgpd.html                   # LGPD Privacy Policy page
├── cadastro.html               # Church/user registration with LGPD consent
├── contato.html                # Contact page
├── lives.php                   # YouTube API v3 live & video feed
├── feed.php                    # Public community feed & submission modal
├── enviar_postagem.php         # Media upload handler & file type detector
├── login.php                   # Member login
├── login-admin.php             # Administrator authentication
├── painel.php                  # Admin main panel (Maps)
├── admin_postagem.php          # Admin post moderation interface
├── moderacao.php               # Approval/rejection processor
└── logout.php                  # Session termination
```

---

## 🚀 Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP 8+ + MySQL stack)
- A Google Cloud API Key with **YouTube Data API v3** enabled

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/alianca-crista-missionaria.git
```
Move the project folder into your local server directory (e.g., `C:\xampp\htdocs\aliancaCristaMissioneira\`).

### 2. Configure the Database
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` and create a database for the project.
3. Import your SQL schema and ensure the `postagens` table includes the moderation and credit columns:

```sql
CREATE TABLE IF NOT EXISTS postagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL,
    arquivo VARCHAR(255) NOT NULL,
    descricao TEXT NULL,
    nome_pastor VARCHAR(255) NULL,
    nome_igreja VARCHAR(255) NULL,
    status ENUM('pendente', 'aprovado', 'rejeitado') DEFAULT 'pendente',
    data_postagem TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
4. Update your database credentials inside `conexao.php`.

### 3. Configure the YouTube API
Open `lives.php` and insert your own API key and Channel ID:
```php
$api_key = 'YOUR_YOUTUBE_API_KEY';
$channel_id = 'YOUR_YOUTUBE_CHANNEL_ID';
```
> **Security Note:** Never commit your real API keys or database passwords to a public GitHub repository. Use environment variables or a `.gitignore` file for sensitive configuration files.

### 4. Run the Application
Access the project in your browser:
```text
http://localhost/aliancaCristaMissioneira/home.html
```

---

## 🔒 Security Best Practices Before Deploying
- Add `conexao.php` and any API key config files to `.gitignore` before pushing to GitHub.
- Restrict your YouTube API Key by HTTP referrer in the Google Cloud Console.
- Ensure the `uploads/` folder has proper permissions and file validation on production servers.

---

## 📄 License

This project was developed for **Instituto Aliança Cristã**. All rights reserved © 2026.