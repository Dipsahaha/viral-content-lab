# ⚡ Viral Content Lab

An AI-powered content creation studio and SaaS platform designed for modern creators to generate platform-optimized viral ideas, hooks, scripts, thumbnails, SEO descriptions, and short-form copy in seconds.

🔗 **Live Demo:** [https://vcl.free.nf/](https://vcl.free.nf/)

![Viral Content Lab home page](docs/screenshot.png)

---

## 🚀 Key Features

* **6 Specialized AI Tools:** Fine-tuned prompts powered by the Groq Llama 3.3 model for viral performance.
  * **Viral Idea Generator:** Generates high-impact concepts tailored to specific niches and platforms.
  * **Hook Generator:** Creates scroll-stopping opening lines designed to build curiosity gaps.
  * **Script Generator:** Outputs full-length video scripts complete with stage directions, timing, and B-roll notes.
  * **Thumbnail Ideas:** Provides high-conversion visual concepts, text overlays, and psychological click triggers.
  * **SEO & Description Optimizer:** Generates algorithm-friendly descriptions, backend search tags, and hashtags.
  * **Viral Score Analyzer:** Evaluates content potential with a multi-factor breakdown and actionable improvements.
  * **Short-form Generator:** Instantly produces platform-native tweets, threads, captions, and LinkedIn thought leadership posts.
* **Real-Time Streaming Generation:** Utilizes native Server-Sent Events (SSE) to stream AI responses smoothly onto the screen chunk by chunk.
* **Custom Brand Profiles:** Allows creators to store their niche, target audience, and default tone to automatically pre-fill AI tool inputs.
* **Generation History & Exports:** Tracks past generations with bookmarking (favorites), public sharing links, and PDF/CSV export options.
* **User Plans & Manual Billing System:** Supports Free, Creator, and Agency tiers with a built-in manual payment workflow (bKash, Nagad, Binance Pay) and an administrative approval panel.
* **Admin Dashboard:** Tracks platform-wide user statistics, generation volume, daily unique website visits, and plan management.

---

## 🛠️ Tech Stack

* **Backend:** PHP (Custom MVC-like structure, PDO database abstraction)
* **Database:** MySQL / MariaDB
* **AI Engine:** Groq API (`llama-3.3-70b-versatile`) via cURL
* **Frontend:** HTML5, Modern CSS3 (Custom Design System with Syne and DM Sans typography), Vanilla JavaScript
* **Server/Deployment:** Optimized for Apache (`.htaccess` security headers, clean routing, Gzip compression) running on XAMPP (local) and InfinityFree (production)

---

## ⚙️ Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/your-username/viral-content-lab.git](https://github.com/your-username/viral-content-lab.git)
   cd viral-content-lab

```

2. **Configure Environment Variables:**
Copy the example environment file and fill in your local database credentials and Groq API key:
```bash
cp .env.example .env

```


3. **Set Up the Database:**
* Create a MySQL database (e.g., `vcl_db`).


* Import the schema file located at `database/schema.sql` into your database via phpMyAdmin or the MySQL console.




4. **Get a Groq API Key:**
* Sign up at [Groq Console](https://console.groq.com/) to obtain your free API key and place it inside your `.env` file.




5. **Run the Application:**
* Host the project locally using XAMPP/WAMP or a PHP development server:
```bash
php -S localhost:8000

```


* Open your browser and navigate to `http://localhost:8000`.



---

## 📄 License

This project is built for creators and open for portfolio exhibition.