# CampusConnect — Student Registration System

A simple multi-page PHP registration application for the programming assignment.

## Included features
- Student registration form.
- PHP validation of submitted fields.
- Successful registration page displaying the submitted student's information.
- Saves registrations in `data/registrations.json`.
- Registered Students page showing all saved registrations.
- Individual student details page and print option.
- Responsive CSS and jQuery interactions.

## Run with XAMPP on Windows
1. Install XAMPP and start **Apache**.
2. Extract this ZIP.
3. Copy the `Student_Registration_System` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/Student_Registration_System/`.
5. Fill the form and submit it.
6. Click **Registered Students** to view saved registrations.

## Alternative: PHP built-in server
Open a terminal in this folder and run `php -S localhost:8000`, then visit `http://localhost:8000`.

## Data storage
This beginner version uses a JSON file instead of MySQL. The PHP server must be allowed to write to the `data` folder. Use sample data for public demonstrations; do not publish real sensitive personal information.

## Hosting warning
GitHub Pages cannot execute PHP. You can keep the source code in GitHub, but the running application must be uploaded to a PHP-capable hosting provider. GitHub Pages is suitable for the first (static HTML) assignment, not this PHP assignment.
