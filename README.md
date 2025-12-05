# TechTonicML AI/ML Platform

## InfinityFree Deployment Instructions

### Step 1: Database Setup
1. Go to InfinityFree Control Panel → MySQL Databases
2. Create a new database
3. Note down: Database Name, Username, Password, Host (usually `sqlXXX.infinityfree.com`)

### Step 2: Import Database
1. Go to phpMyAdmin from Control Panel
2. Select your database
3. Import `database/database.sql`

### Step 3: Configure Environment
1. Edit `.env` file with your InfinityFree database credentials:
```
DB_HOST=sqlXXX.infinityfree.com
DB_DATABASE=epiz_XXXXXX_dbname
DB_USERNAME=epiz_XXXXXX
DB_PASSWORD=your_password
```

### Step 4: Upload Files
Upload these folders/files to your InfinityFree `htdocs` folder:
```
htdocs/
├── index.php          (Main entry point)
├── .env               (Database config - update credentials!)
├── .htaccess          (URL rewriting)
├── composer.json
├── vendor/            (Dependencies)
├── app/               (Controllers, Models, Helpers)
├── config/            (Database config)
├── resources/         (Views)
├── assets/            (Images, CSS, JS)
└── database/          (SQL files - optional)
```

### Step 5: Test
Visit your domain and test:
- Landing page: `yourdomain.infinityfree.com`
- Login: `yourdomain.infinityfree.com/login`
- Register: `yourdomain.infinityfree.com/register`

### Default Login Credentials
- **Admin:** admin@example.com / password
- **Student:** student@example.com / password

---

## File Structure
```
tech-tonicml/
├── index.php           ← Main router (InfinityFree compatible)
├── .htaccess           ← URL rewriting
├── .env                ← Database credentials
├── composer.json
├── vendor/
├── app/
│   ├── Controllers/
│   ├── Models/
│   └── Helpers/
├── config/
│   └── db.php
├── resources/views/
│   ├── layouts/
│   ├── auth/
│   ├── courses/
│   ├── admin/
│   ├── quiz/
│   ├── errors/
│   ├── landing.php
│   └── dashboard.php
├── assets/
│   └── images/
│       └── logo.png    ← TechTonicML logo
└── database/
    └── database.sql
```
