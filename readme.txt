# Konferencijų registracijos sistema (SD1 ir SD2)

1) Download the project
Clone the repository or download it as ZIP and extract it.
2) Install backend dependencies
```
composer install
```
3) Create `.env` file
```
copy .env.example .env
```

4) Generate application key
```
php artisan key:generate
```
5) Run migrations and seeders
```
php artisan migrate
php artisan db:seed
```
6) Install frontend dependencies
```
npm install
```

7) Run the project
```
npm run dev
php artisan serve
```

## Test users

| Email | Password | Role |
|-------|----------|------|
| admin@example.com | password | Admin |
| employee@example.com | password | Employee |
| client@example.com | password | Client |


