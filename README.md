# MAKOG: Your Health at Home, Our Priority

## Why Choose MAKOG PATH?

MAKOG Path is your all-in-one solution for booking professional in-home services with ease and confidence. Whether you need a nurse to provide medical care, administer medications, and monitor vital signs; a psychologist for therapy and counseling to address mental health challenges like anxiety or stress; a babysitter to ensure your children's safety with reliable childcare and engaging activities; a physiotherapist for rehabilitation, pain management, and improved mobility; or a companion caregiver to offer emotional support, companionship, and assistance with daily activities for seniors, our app connects you with trusted professionals tailored to your needs. 

Simply select your desired service, choose a qualified professional, fill out a quick form for the visit, pick a convenient date and time from our intuitive calendar, and complete your booking with secure payment—all in just a few clicks.

Experience personalized care at home with MAKOG Path, where convenience meets quality.

---

## 🌟 Our Diverse Services

- 🩺 **Nurses**: Professional medical care at home, administering medication, and monitoring health signs.
- 🧠 **Psychologists**: Therapy and counseling designed to help address anxiety, stress, or other mental health challenges.
- 👶 **Babysitters**: Reliable childcare and engaging activities to ensure your children's safety and happiness.
- 🏃 **Physiotherapists**: Physical therapy, rehabilitation, pain management, and mobility improvement.
- 🤝 **Companion Caregivers**: Emotional support, companionship, and dedicated assistance with daily activities specifically designed for seniors.

## 🚀 Installation & Setup Guide

If you are cloning this project, please follow these step-by-step instructions to get the application running locally:

### Prerequisites
Make sure you have the following installed on your machine:
- **PHP** (v8.1 or higher)
- **Composer** (PHP dependency manager)
- **Symfony CLI**
- **DockerDesktop** (optional, recommended for easy database setup)

### Step 1: Clone the Repository
```bash
git clone https://github.com/Abd-Elmouhib-Souri/makog.git
cd makog
```

### Step 2: Install PHP Dependencies
```bash
composer install
```
This will download and install all the symfony vendor packages required for the project.

### Step 3: Setup Environment Variables
Duplicate the `.env` file and rename it to `.env.local`. This is where you configure your local database connection:
```bash
cp .env .env.local
```
*(Open `.env.local` and ensure your `DATABASE_URL` is pointing to your local database).*

### Step 4: Boot up the Database (Using Docker)
If you are using Docker, you can instantly start the database container defined in the project:
```bash
docker compose up -d
```

### Step 5: Execute Database Migrations
Create the database schema and tables based on the entity definitions:
```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
```

### Step 6: Install Frontend Assets
The project uses Symfony AssetMapper. Install the Javascript/CSS resources:
```bash
php bin/console importmap:install
```

### Step 7: Start the Server
Run the local symfony development server:
```bash
symfony serve -d
```
You can now access your application at `http://127.0.0.1:8000` (or whatever port the CLI provides). Enjoy MAKOG Path!
