# Hostel Admission Automation 🏫

An automated hostel admission and seat allocation web application designed for **R.C.T.I Hostel**. This project handles student registration, validates input, and dynamically allocates hostel seats based on reservation categories (SC, ST, OBC, and Open) and merit ranks.

---

## 🚀 Features

- **Merit-Based Seat Allocation:** Dynamically distributes hostel seats based on percentage/rank across categories:
  - **SC:** 35%
  - **OBC:** 20%
  - **ST:** 20%
  - **Open:** 25%
- **Admin Dashboard:** Review registered student data and generate allocation lists instantly.
- **Robust Validation:** Form inputs are validated on both frontend and backend (PHP validations) to prevent bad data.
- **Stunning UI:** Modern landing page with a sidebar navigation, dynamic background gradient animation, and interactive carousels.
- **Auto Database Setup:** Includes a setup script to instantly configure the MySQL database and tables.

---

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 4.5.2, jQuery
- **Backend:** PHP 8.x (object-oriented/procedural connection handling)
- **Database:** MySQL / MariaDB

---

## 💻 Local Installation & Setup

To run this project on your local machine using **XAMPP**:

### Prerequisites
* [XAMPP](https://www.apachefriends.org/index.html) (with PHP and MySQL server)
* Git installed on your system

### Steps

1. **Clone the repository** into your XAMPP `htdocs` directory:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Lalitkumar-7/Hostel-Admission-Automation.git
   ```

2. **Start XAMPP Control Panel:**
   - Run the **Apache** server.
   - Run the **MySQL** server.

3. **Initialize the Database:**
   - Open your browser and navigate to the database setup script:
     ```
     http://localhost/Hostel-Admission-Automation/setup_db.php
     ```
   - This script will automatically create the database `project` and all necessary tables (`student_data`, `admin_data`), and insert a default administrator account.

4. **Run the Project:**
   - Go to the homepage:
     ```
     http://localhost/Hostel-Admission-Automation/index.html
     ```

---

## 🔑 Default Credentials

- **Admin Login:**
  - **Username:** `admin`
  - **Password:** `admin123`

---

## 📂 Project Structure

```text
Hostel-Admission-Automation/
│
├── index.html            # Main landing page
├── style.css             # Main stylesheet
├── setup_db.php          # Database auto-installer script
│
├── front_end/            # Frontend pages
│   ├── login.html        # Login page
│   ├── news.html         # Hostel news and notices
│   ├── seatmatric.html   # Seat matrix display
│   ├── spec.html         # Hostel specifications/facilities
│   └── About College.html# Information about RCTI
│
├── back_end/             # Backend operations
│   ├── connection.php    # DB connection configuration
│   ├── formprocess.php   # Registration form processor
│   ├── validations.php   # User input validations script
│   └── admin/            # Admin functionalities
│       ├── adminhome.html# Admin panel main page
│       ├── login.php     # Admin login handler
│       ├── result.php    # Dynamic seat allocation processor
│       └── viewdata.php  # Student records viewer
│
└── images/               # Image assets used in UI
```

---

## 📝 License

This project is open-source. Feel free to use and modify it.
