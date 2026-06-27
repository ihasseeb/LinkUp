<p align="center">
  <img src="docs/demo.gif" alt="LinkUp Demo" width="700">
</p>

<h1 align="center">🔗 LinkUp</h1>

<p align="center">
  <strong>Real-time Chat & Video Calling Application</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/CodeIgniter-4-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white" alt="CodeIgniter 4">
  <img src="https://img.shields.io/badge/WebSocket-Ratchet-4E8EE9?style=for-the-badge" alt="WebSocket">
  <img src="https://img.shields.io/badge/WebRTC-P2P-333333?style=for-the-badge&logo=webrtc&logoColor=white" alt="WebRTC">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📋 Overview

**LinkUp** is a full-stack real-time communication application built with CodeIgniter 4 that enables users to chat via text messages and make peer-to-peer video/audio calls. It uses **WebSocket** for instant messaging and **WebRTC** for direct media streaming between users.

---

## ✨ Features

| Feature | Description |
|---------|-------------|
| 💬 **Real-time Text Chat** | Instant messaging powered by WebSocket (Ratchet) |
| 📹 **Video & Audio Calls** | Peer-to-peer calls using WebRTC — no media server needed |
| 🔐 **Authentication** | Secure login & registration with hashed passwords |
| 🟢 **Online Status** | Live tracking of who's online |
| 🌐 **RESTful API** | API endpoints for mobile/external integrations |
| 🎨 **Material Design UI** | Clean, responsive interface with MDB Bootstrap |
| 🔄 **Auto-Reconnect** | Connection management with real-time user updates |

---

## 🛠️ Tech Stack

### Backend
- **PHP 7.4+** (PHP 8.0+ recommended)
- **CodeIgniter 4** — MVC Web Framework
- **Ratchet** — WebSocket Server Library
- **MySQL / MariaDB** — Database

### Frontend
- **JavaScript (Vanilla)** + **jQuery**
- **WebRTC API** — Peer-to-peer audio/video
- **Material Design for Bootstrap (MDB)** — UI Framework

---

## 📸 Screenshots

<table>
  <tr>
    <td><img src="docs/screenshots/login.png" alt="Login" width="400"></td>
    <td><img src="docs/screenshots/register.png" alt="Register" width="400"></td>
  </tr>
  <tr>
    <td align="center"><em>Login Page</em></td>
    <td align="center"><em>Registration Page</em></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/chat.png" alt="Chat" width="400"></td>
    <td><img src="docs/screenshots/video-call.png" alt="Video Call" width="400"></td>
  </tr>
  <tr>
    <td align="center"><em>Chat Interface</em></td>
    <td align="center"><em>Video Call</em></td>
  </tr>
</table>

---

## 📁 Project Structure

```
LinkUp/
├── app/
│   ├── Config/          # App configuration & routes
│   ├── Controllers/     # Request handlers (Login, Chat, API, Server)
│   ├── Database/        # Migrations & Seeds
│   ├── Filters/         # Auth & NoAuth middleware
│   ├── Libraries/       # WebSocket server implementation
│   ├── Models/          # UsersModel, ConnectionModel
│   └── Views/           # loginView, chatView templates
├── docs/
│   ├── database/        # SQL schema (linkup.sql)
│   └── screenshots/     # App screenshots
├── public/
│   ├── css/             # MDB stylesheets & custom theme
│   ├── js/              # Client-side JS (websocket, webrtc, login)
│   └── img/             # Static assets
├── system/              # CodeIgniter 4 framework core
├── tests/               # Unit & integration tests
├── writable/            # Cache, logs, sessions, uploads
├── .env.example         # Environment config template
├── composer.json        # PHP dependencies
├── spark                # CI4 command-line tool
└── websocket-server.php # WebSocket server entry point
```

---

## 🚀 Installation & Setup

### Prerequisites

- **XAMPP / WAMP / LAMP** (Apache + MySQL + PHP 7.4+)
- **Composer** — PHP dependency manager
- Modern browser with WebRTC support (Chrome, Firefox, Edge)

### Step 1 — Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/LinkUp.git
cd LinkUp
```

### Step 2 — Install Dependencies

```bash
composer install
```

### Step 3 — Configure Environment

```bash
# Copy the example environment file
cp .env.example .env
```

Edit `.env` and update:
- `app.baseURL` — Your local URL (e.g., `http://localhost/LinkUp/`)
- `database.default.database` — Your database name
- `database.default.username` — Your DB username
- `database.default.password` — Your DB password

### Step 4 — Setup Database

1. Open **phpMyAdmin** → Create a new database named `linkup`
2. Import the SQL schema:
   ```
   Import file: docs/database/linkup.sql
   ```

### Step 5 — Run Database Migrations

```bash
php spark migrate
```

### Step 6 — Start the Application

**Start Apache & MySQL** via XAMPP/WAMP, then visit:
```
http://localhost/LinkUp/
```

### Step 7 — Start WebSocket Server

Open a **separate terminal** and run:

```bash
php spark websocket:start
```

> ⚠️ Keep this terminal open — the WebSocket server must be running for real-time chat & video calls.

---

## 🌐 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/userLogin` | Authenticate user |
| `POST` | `/api/userRegister` | Create new account |

> For complete API implementation, see [`app/Controllers/Api.php`](app/Controllers/Api.php)

---

## 🧪 How It Works

```
┌─────────┐     WebSocket      ┌──────────────┐     MySQL     ┌──────────┐
│  Client  │ ◄──────────────► │  Ratchet WS   │ ◄──────────► │ Database │
│ (Browser)│                   │    Server     │               └──────────┘
└────┬─────┘                   └──────────────┘
     │
     │  WebRTC (Peer-to-Peer)
     │
┌────▼─────┐
│  Client  │
│ (Browser)│
└──────────┘
```

1. **Authentication** → User logs in via CodeIgniter session system
2. **WebSocket** → Client connects to Ratchet server for real-time messaging
3. **Online Users** → Server tracks connections in DB, broadcasts status updates
4. **Video Calls** → WebRTC signaling exchanged via WebSocket, then direct P2P media stream

---

## 🔧 Troubleshooting

| Problem | Solution |
|---------|----------|
| Database connection error | Verify `.env` credentials, ensure MySQL is running |
| WebSocket not connecting | Check if WebSocket server is running (`php spark websocket:start`) |
| Video/audio not working | Allow camera/microphone access in browser, ensure WebRTC support |
| 404 errors | Clear cache, check `app/Config/Routes.php` |
| Login not working | Verify user exists in DB, check password hash |

---

## 📄 License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.

---

## 🤝 Contributing

1. Fork this repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

<p align="center">
  Made with ❤️ using CodeIgniter 4, WebSocket & WebRTC
</p>
