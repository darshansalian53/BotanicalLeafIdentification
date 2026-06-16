# 🌿 Botanical Leaf Identification - Setup Guide

## Step 1: Create a GitHub Account (if you don't have one)

1. Go to https://github.com/join
2. Fill in your details:
   - Username: Choose a unique username
   - Email: Use your email
   - Password: Create a strong password
3. Click "Create account"
4. Verify your email

## Step 2: Generate a Personal Access Token (PAT)

1. Log in to GitHub
2. Click your profile icon (top right) → **Settings**
3. Go to **Developer settings** (left sidebar)
4. Click **Personal access tokens** → **Tokens (classic)**
5. Click **Generate new token (classic)**
6. Name it: `Botanical-Leaf-Token`
7. Select scopes:
   - ✅ `repo` (full control of private repositories)
   - ✅ `workflow` (update GitHub Action workflows)
8. Click **Generate token**
9. **Copy and save your token** (you'll only see it once!)

## Step 3: Create a New Repository on GitHub

1. Log in to GitHub
2. Click **+** (top right) → **New repository**
3. Fill in:
   - Repository name: `Botanical-Leaf-Identification`
   - Description: `A PHP-based web application for identifying botanical leaves`
   - Choose **Public** (so others can see your project)
   - ✅ Add a README file
   - ✅ Add .gitignore (select Python, Node, or General)
4. Click **Create repository**

## Step 4: Push Your Project Using GitHub CLI

### Option A: Using GitHub CLI (Recommended)

1. Install GitHub CLI from: https://cli.github.com/
2. Run: `gh auth login`
3. Follow the prompts:
   - Choose: GitHub.com
   - Choose: HTTPS
   - Paste your Personal Access Token
4. In your project folder, run:
   ```bash
   git add .
   git commit -m "Initial commit: Botanical Leaf Identification Frontend"
   git push
   ```

### Option B: Using Git with HTTPS

1. Open Command Prompt in your project folder
2. Run these commands:

```bash
# Configure Git
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Initialize repository
cd Botanical-Leaf-Identification/Botanical_Leaf_identification_Frontend
git init
git add .
git commit -m "Initial commit: Botanical Leaf Identification Frontend"

# Add remote (replace USERNAME with your GitHub username)
git remote add origin https://github.com/USERNAME/Botanical-Leaf-Identification.git

# Push to GitHub
git branch -M main
git push -u origin main
```

When prompted for password, paste your Personal Access Token.

## Step 5: Run Your Application with Docker

### Prerequisites:
- Install Docker Desktop: https://www.docker.com/products/docker-desktop

### Run:
```bash
cd Botanical-Leaf-Identification/Botanical_Leaf_identification_Frontend
docker-compose up --build
```

Access at: **http://localhost:8000**

## Step 6: Share Your Project

After pushing to GitHub, your project link will be:
```
https://github.com/YOUR_USERNAME/Botanical-Leaf-Identification
```

## 📋 Quick Reference Commands

```bash
# Check Git status
git status

# View commit history
git log --oneline

# Push changes
git push origin main

# Pull latest changes
git pull origin main

# Create a new branch
git checkout -b feature/your-feature
```

## ✅ Verification Checklist

- [ ] GitHub account created
- [ ] Personal Access Token generated and saved
- [ ] Repository created on GitHub
- [ ] Project pushed to GitHub
- [ ] Docker Desktop installed
- [ ] Application running at http://localhost:8000
- [ ] Database initialized successfully
- [ ] Login page accessible

## 🆘 Troubleshooting

### Port 8000 already in use:
```bash
# Change the port in docker-compose.yml
# Change "8000:80" to "8001:80"
```

### Database connection failed:
- Wait 10-15 seconds for MySQL to initialize
- Check Docker logs: `docker-compose logs db`

### Permission denied on push:
- Verify your Personal Access Token is correct
- Ensure your GitHub username is correct

---

**Ready to get started? Follow the steps above and let me know if you need help!**
