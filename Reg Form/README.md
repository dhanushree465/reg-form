# Online Registration Form — Dhanushree

A modern **Red & Black** themed online application/registration web app built with **HTML5, CSS3, JavaScript, jQuery, and PHP**.

## Project Files
- `index.html` — Registration form UI with jQuery CDN and responsive Red & Black layout
- `style.css` — Shared design system for both the form and submitted confirmation page (includes print styles)
- `script.js` — Real-time validation, live completion bar, character counters, demo auto-fill, and preview modal using JavaScript & jQuery
- `submit.php` — Secure server-side PHP validation, sanitization, and formatted confirmation receipt with Reference ID and Print/PDF support
- `Dockerfile` — Ready-to-deploy container config for cloud hosting (Render / Railway / Fly.io)

## Run Locally on MacBook M1 (Apple Silicon)

### 1. Install Homebrew (if not installed)
```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

### 2. Add Homebrew to your zsh PATH (important on M1)
```bash
echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zprofile
eval "$(/opt/homebrew/bin/brew shellenv)"
```

### 3. Install PHP
```bash
brew install php
php -v
```

### 4. Navigate to this project folder and start the PHP server
```bash
cd ~/Desktop/"Reg Form"
php -S localhost:8000
```

### 5. Open in your browser
Visit **http://localhost:8000**

Click **Auto-Fill Demo** to quickly fill sample details for **Dhanushree**, preview the summary, and click **Submit Application**.

To stop the server, press `Ctrl + C` in the Terminal.

## Host on a Cloud Platform (Free Options)

### Option A: InfinityFree (Easiest for PHP — No Credit Card)
1. Create a free account at https://www.infinityfree.com
2. Create a free hosting account and open **File Manager**.
3. Open the `htdocs/` folder and upload:
   - `index.html`
   - `style.css`
   - `script.js`
   - `submit.php`
4. Open your assigned free domain URL in the browser.

### Option B: Render (Using GitHub + Included `Dockerfile`)
1. Push this folder to a GitHub repository.
2. Go to https://render.com → **New +** → **Web Service**.
3. Connect your GitHub repo and choose **Docker** as the Runtime.
4. Click **Deploy Web Service**. Render will build the `Dockerfile` and give you a live HTTPS URL.
