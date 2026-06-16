# 🐳 Docker Installation & Startup Guide

## ⚡ Quick Start: Install Docker and Run Your App

### Step 1: Download Docker Desktop (2 minutes)

1. Visit: **https://www.docker.com/products/docker-desktop**
2. Click the blue "Download for Windows" button (on the right)
3. Wait for the download to complete

### Step 2: Install Docker Desktop (5 minutes)

1. Open the downloaded file: `Docker Desktop Installer.exe`
2. Follow the installation wizard:
   - ✅ Keep all default settings
   - ✅ Check "Install required Windows components for WSL 2"
   - ✅ Click "Finish"
3. **IMPORTANT: Restart your computer** when prompted

### Step 3: Start Docker Desktop (1 minute)

1. Open Windows Start Menu
2. Search for: "Docker Desktop"
3. Click to launch Docker Desktop
4. You should see the Docker icon (whale) in system tray
5. Wait 30 seconds for Docker to fully start

### Step 4: Open Your Project Folder (1 minute)

1. Open File Explorer
2. Navigate to: `C:\Botanical-Leaf-Identification\Botanical_Leaf_identification_Frontend`
3. You should see `start.bat` in this folder

### Step 5: Run Your Application (1 click!)

1. In the folder, double-click: **start.bat**
2. A command window will open
3. Wait 15-30 seconds (first time takes longer)
4. You should see: "Application is running!"

### Step 6: Access Your App (Instant!)

1. Open your web browser
2. Go to: **http://localhost:8000**
3. You should see the **Login Page**! 🎉

---

## ✅ Troubleshooting

### Docker Desktop Won't Start
- Make sure your computer is restarted (required after installation)
- Check Windows Start Menu → Settings → Apps → Apps & Features
- Look for "Docker Desktop" - it should be installed

### Port 8000 Already in Use
1. Edit `docker-compose.yml` in your project folder
2. Find: `"8000:80"`
3. Change to: `"8001:80"`
4. Run start.bat again
5. Visit: `http://localhost:8001`

### WSL 2 Error During Installation
- You need Windows 10 build 2004 or later
- Run Windows Update: Start → Settings → Update & Security → Check for updates
- Restart and try installing Docker again

### MySQL Connection Error
- Wait 20 seconds and refresh the browser
- MySQL takes time to initialize
- Check Docker logs: `docker-compose logs db`

### Can't Find start.bat
Make sure you're in: `C:\Botanical-Leaf-Identification\Botanical_Leaf_identification_Frontend`

---

## 📋 Complete Docker Installation Checklist

Before Installation:
- ☐ Internet connection available
- ☐ Enough disk space (2GB minimum)
- ☐ Admin rights on your computer
- ☐ Windows 10/11 installed

Installation:
- ☐ Downloaded Docker Desktop
- ☐ Ran Docker installer
- ☐ Restarted computer
- ☐ Docker is running (see whale icon in tray)

First Run:
- ☐ Navigated to project folder
- ☐ Double-clicked start.bat
- ☐ Waited for containers to start
- ☐ Visited http://localhost:8000
- ☐ Saw login page ✅

---

## 🎯 Your Application is Running When You See:

✅ Login page appears at http://localhost:8000
✅ CSS styling is visible
✅ Images load correctly
✅ No error messages
✅ Database is connected

---

## 📞 Next Steps After Running

1. **Test the app locally** (5 minutes)
   - Try login/registration
   - Check all pages load
   - Verify no errors

2. **Create GitHub account** (5 minutes)
   - Visit: https://github.com/join
   - Follow GITHUB_SETUP.md

3. **Push your code to GitHub** (15 minutes)
   - Follow GITHUB_SETUP.md step by step
   - Get your shareable link

4. **Share your link** (instant!)
   - Your link: https://github.com/YOUR_USERNAME/Botanical-Leaf-Identification

---

## 💡 Docker Basics

**How to stop the app:**
- Press `Ctrl + C` in the command window

**How to restart the app:**
- Double-click `start.bat` again

**How to see logs:**
- Command window shows all logs automatically

**Persistence:**
- Your code changes are automatically saved
- Database data persists between runs
- Refresh browser to see code changes

---

## 🎉 Success!

Once you see the login page at http://localhost:8000, your application is:
- ✅ Running locally
- ✅ Connected to database
- ✅ Ready for development
- ✅ Ready to push to GitHub

**Continue with:** GITHUB_SETUP.md to push and share your project!

---

**Your app should be live within 10 minutes! 🚀**
