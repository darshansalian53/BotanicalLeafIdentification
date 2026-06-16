# Botanical Leaf Identification - Frontend

A PHP-based web application for identifying botanical leaves with an interactive user interface.

## 🚀 Quick Start with Docker

### Prerequisites
- Docker Desktop installed ([Download here](https://www.docker.com/products/docker-desktop))

### Run the Application

```bash
# Clone the repository
git clone https://github.com/YOUR_USERNAME/Botanical-Leaf-Identification.git
cd Botanical-Leaf-Identification/Botanical_Leaf_identification_Frontend

# Start the application
docker-compose up --build
```

The application will be available at: **http://localhost:8000**

## 📊 Default Login Credentials

After the database initializes, use these credentials:
- **Username:** (Check your botanical.sql for seeded users)
- **Password:** (Check your botanical.sql for seeded passwords)

## 🛠️ Features

- User Authentication (Login/Registration)
- Botanical Leaf Identification
- User Profile Management
- Password Change Functionality

## 📁 Project Structure

```
├── css/                 # Stylesheets
├── js/                  # JavaScript files
├── img/                 # Images and assets
├── Database/            # MySQL database schema (botanical.sql)
├── include/             # PHP includes (connection.php, logout.php)
├── home.php            # Main dashboard
├── login.php           # Login page
├── registration.php    # User registration
├── about.php           # About page
└── change_password.php # Password management
```

## 🗄️ Database

The application uses MySQL database. The schema is automatically initialized from `Database/botanical.sql` when using Docker.

## 🔧 Configuration

Database connection details are in `include/connection.php`:
- **Host:** localhost (or db if using Docker)
- **User:** root (or botanical_user if using Docker)
- **Database:** botanical

## 📝 License

This project is open source and available under the MIT License.

## 👤 Author

Botanical Leaf Identification Project

---

**Need help?** Check the documentation or open an issue on GitHub.
