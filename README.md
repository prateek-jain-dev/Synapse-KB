
# DevPulse Knowledge Base 🚀

**DevPulse** is a modern, full-stack Laravel application designed for developers to store, manage, and automatically summarize code snippets using Local AI (Ollama) or Cloud LLMs.

This project was built to demonstrate advanced Laravel architecture, including service-oriented design, background processing, and real-time UI updates.

## 🛠 Tech Stack

* **Framework:** Laravel 11
* **Frontend:** Livewire 4, Alpine.js, Tailwind CSS
* **Database:** MySQL / SQLite
* **Real-time:** Livewire Polling
* **AI Integration:** Ollama (Local LLMs) with Strategy Pattern support for OpenAI/Gemini
* **Background Tasks:** Laravel Queues (Database driver)

## ✨ Key Features

* **Snippet Management:** Full CRUD for code snippets with user-specific ownership.
* **AI-Powered Summarization:** Automatically generates a 10-word summary for every code snippet using **CodeLlama** or **Qwen**.
* **Asynchronous Processing:** AI calls are handled in the background via Laravel Jobs to ensure zero latency for the user.
* **Reactive UI:** Summaries appear in real-time without page refreshes using Livewire.
* **Syntax Highlighting:** Integrated Prism.js for beautiful code rendering.
* **One-Click Copy:** Built-in clipboard integration for quick snippet reuse.

## 🏗 Architectural Highlights

* **Strategy Design Pattern:** Implemented an AI Service Manager that allows swapping between Ollama, OpenAI, and Gemini via `.env` configuration.
* **Service Layer:** All AI logic is decoupled from Controllers into dedicated Service classes.
* **Dependency Injection:** Utilizing Laravel's Service Container to inject AI providers into Background Jobs.

## 🚀 Installation & Setup

1. **Clone the repository:**

```bash
git clone https://github.com/your-username/devpulse-kb.git
cd devpulse-kb

```

1. **Install dependencies:**

```bash
composer install
npm install && npm run dev

```

1. **Configure Environment:**

```bash
cp .env.example .env
php artisan key:generate

```

1. **Setup Database:**
Update your `.env` with your MySQL credentials and run:

```bash
php artisan migrate

```

1. **Configure AI (Ollama):**
Ensure Ollama is running on your Linux Mint system and you have the model pulled:

```bash
ollama pull codellama:7b

```

1. **Start the application:**

```bash
# Terminal 1: Web Server
php artisan serve

# Terminal 2: Queue Worker (Crucial for AI summaries)
php artisan queue:work

```

## 📝 License

Open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---
