# MCA Department Website
## Vidya Bharati Mahavidyalaya, Amravati

A complete college department website built with PHP, MySQL, HTML, CSS, and JavaScript — designed to run on XAMPP (localhost).

---

## 📁 Project Structure

```
mca_dept/
├── index.php               ← Home Page
├── faculty.php             ← Faculty Page
├── gallery.php             ← Gallery Page
├── notices.php             ← Notices Page
├── contact.php             ← Contact / Enquiry Page
├── database.sql            ← SQL file — import this first!
│
├── admin/
│   ├── login.php           ← Admin Login
│   ├── dashboard.php       ← Admin Dashboard
│   ├── notices.php         ← Manage Notices
│   ├── events.php          ← Manage Events
│   ├── gallery.php         ← Manage Gallery
│   ├── enquiries.php       ← View Enquiries
│   ├── faculty.php         ← Manage Faculty
│   └── logout.php
│
├── includes/
│   ├── config.php          ← DB connection & site config
│   ├── header.php          ← Site header/navbar
│   └── footer.php          ← Site footer
│
├── css/
│   └── style.css           ← Main stylesheet
│
├── images/
│   └── faculty/            ← Faculty photos go here
│
└── uploads/
    └── gallery/            ← Gallery uploads (auto-managed)
```

---

## ⚙️ Installation Steps (XAMPP)

### Step 1 — Copy Project Files
Place the entire `mca_dept` folder inside:
```
C:\xampp\htdocs\mca_dept\
```

### Step 2 — Start XAMPP Services
Open XAMPP Control Panel and start:
- ✅ **Apache**
- ✅ **MySQL**

### Step 3 — Import the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left panel
3. Create a database named: `mca_dept`
4. Click on `mca_dept` → go to the **Import** tab
5. Choose the file: `mca_dept/database.sql`
6. Click **Go** to import

### Step 4 — Open the Website
Visit in your browser:
- 🌐 **Website:** `http://localhost/mca_dept/`
- 🔐 **Admin Panel:** `http://localhost/mca_dept/admin/login.php`

---

## 🔐 Admin Login Credentials

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

> ⚠️ Change this password after your first login via phpMyAdmin (update the `admin` table — password is stored as MD5 hash).

---

## 🌐 Website Pages

| Page     | URL                                      |
|----------|------------------------------------------|
| Home     | `http://localhost/mca_dept/`             |
| Faculty  | `http://localhost/mca_dept/faculty.php`  |
| Gallery  | `http://localhost/mca_dept/gallery.php`  |
| Notices  | `http://localhost/mca_dept/notices.php`  |
| Contact  | `http://localhost/mca_dept/contact.php`  |

---

## 🔐 Admin Panel Features

| Feature          | URL                                            |
|------------------|------------------------------------------------|
| Dashboard        | `http://localhost/mca_dept/admin/dashboard.php`|
| Manage Notices   | `http://localhost/mca_dept/admin/notices.php`  |
| Manage Events    | `http://localhost/mca_dept/admin/events.php`   |
| Manage Gallery   | `http://localhost/mca_dept/admin/gallery.php`  |
| View Enquiries   | `http://localhost/mca_dept/admin/enquiries.php`|
| Manage Faculty   | `http://localhost/mca_dept/admin/faculty.php`  |

---

## 🗄️ Database Tables

| Table      | Purpose                          |
|------------|----------------------------------|
| admin      | Admin login credentials          |
| faculty    | Faculty member profiles          |
| notices    | Department notices               |
| events     | Department events                |
| gallery    | Uploaded gallery images          |
| enquiries  | Contact form submissions         |

---

## 📷 Adding Faculty Photos

1. Go to Admin Panel → Faculty → Edit a member
2. Upload a photo (JPG/PNG, max 2MB)

OR manually place photos in:
```
mca_dept/images/faculty/
```
Then update the `photo` field in the `faculty` table via phpMyAdmin.

---

## 🎨 Customization

- **Colors:** Edit CSS variables in `css/style.css` (`:root` section)
- **College name/address:** Edit `includes/config.php` and `includes/header.php`
- **Contact details:** Edit `includes/header.php`, `includes/footer.php`, `contact.php`

---

## ✅ Features Summary

- ✔ Clean, modern UI with blue/white/grey theme
- ✔ Responsive design (works on mobile)
- ✔ Home page with notices, events, and enquiry modal
- ✔ Faculty page with HOD highlighted
- ✔ Gallery with image grid
- ✔ Notices listing page
- ✔ Contact/Enquiry form with DB storage
- ✔ Admin login with session authentication
- ✔ Full CRUD for Notices, Events, Gallery, Faculty
- ✔ Enquiry management with read/unread status
- ✔ Dashboard with statistics

---

*Project Type: Mini Project (College Level)*
*Tech Stack: PHP, MySQL, HTML, CSS, JavaScript*
*Server: XAMPP (localhost)*
