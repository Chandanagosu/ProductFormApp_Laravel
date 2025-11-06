🛒 ProductFormApp – Laravel Skills Test Project

🧾 Overview
This Laravel application was built as part of a skills test to demonstrate practical understanding of:
Laravel routing, controllers, and Blade templates

AJAX and JSON file handling
Bootstrap 5 UI design
CRUD (Create, Read, Update, Delete) operations

The app allows users to add, edit, delete, and view product details dynamically with automatic total value calculations, search, and sorting functionality.

⚙️ Tech Stack
Framework: Laravel 10+
Language: PHP 8.2+
Frontend: Blade, Bootstrap 5, Vanilla JavaScript (AJAX)
Storage: JSON file (no database required)

🚀 Features
✅ Add, edit, and delete products dynamically
 ✅ Calculate total value (Quantity × Price) automatically
 ✅ Display grand total for all products
 ✅ Store data persistently in storage/app/products.json
 ✅ Search products by name
 ✅ Sort products by Quantity, Price, or Total Value
 ✅ Responsive and clean UI using Bootstrap 5

🧱 Installation Guide

Step 1: Extract or Clone the Project

Extract the ZIP file or clone the repository into your desired folder:
git clone https://github.com/yourusername/ProductFormApp.git

Or extract to:
C:\LaravelProjects\ProductFormApp

Step 2: Navigate into the Folder
cd ProductFormApp

Step 3: Install Dependencies
composer install

Step 4: Generate the Application Key
php artisan key:generate

Step 5: Run the Development Server
php artisan serve

Step 6: Open in Browser
http://127.0.0.1:8000


📁 Folder Structure
app/
 └── Http/
     └── Controllers/
         └── ProductController.php
resources/
 └── views/
     └── product-form.blade.php
routes/
 └── web.php
storage/
 └── app/
     └── products.json


🧩 Notes

If you encounter missing dependencies, run:

composer update

To clear cache or re-generate config:

php artisan config:clear
php artisan cache:clear


👩‍💻 Author
Gosu Venkata Naga Chandana
 Laravel Skills Test Submission – Coalition Technologies
 📧 Email: [chandanagosu@gmail.com]

🪪 License
This project is open-source and available under the MIT License.

