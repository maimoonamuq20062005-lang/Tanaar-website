# Setup Products in Database

## Why No Products Are Showing

If you're not seeing any products, it's likely because:
1. The database tables haven't been created (migrations not run)
2. The database hasn't been seeded with product data

## Quick Fix - Run These Commands

### Step 1: Run Migrations (Create Database Tables)
```bash
php artisan migrate
```

### Step 2: Seed the Database (Add Products)
```bash
php artisan db:seed --class=ProductSeeder
```

Or run all seeders:
```bash
php artisan db:seed
```

### Step 3: Verify Products Were Created
```bash
php artisan tinker
```
Then in tinker, run:
```php
App\Models\Product::count()
```
This should return a number greater than 0 (should be 10 if seeder ran successfully).

## Alternative: Fresh Migration and Seed
If you want to start fresh:
```bash
php artisan migrate:fresh --seed
```
⚠️ **Warning**: This will delete all existing data and recreate the database!

## Check Database Connection

If migrations fail, check your `.env` file:
- Make sure `DB_CONNECTION` is set correctly (usually `sqlite` or `mysql`)
- For SQLite: Make sure `database/database.sqlite` file exists
- For MySQL: Make sure database credentials are correct

## After Running Seeders

Once products are seeded, you should see:
- 10 products in the database
- Products displayed on `/products` page
- Products with images from `public/assets/images/` folder


