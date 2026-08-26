# Task 3  User Management System : Backend Development & Database Integration
This project is created as part of Task 3 (Backend Development & Database Integration) of my Full Stack Web Development Internship at **ApexPlanet Software Pvt Ltd**.
A complete, production-ready User Management System built with PHP and MySQL featuring role-based authentication, full CRUD operations, profile management with image upload, and comprehensive security measures — all integrated with the Task 2 frontend design.

## 🛠️ Tools Used:

- XAMPP (Apache, MySQL) — Local development server
- PHP — Server-side scripting with Prepared Statements
- MySQL — Relational database (Normalized: 1NF, 2NF, 3NF)
- HTML5 — Semantic page structure
- CSS3 — Custom styling with CSS variables, animations, gradients
- JavaScript — Client-side validation, password toggle, confirmations
- Bootstrap — Responsive UI components
- Bootstrap Icons — Consistent iconography
- Google Fonts — Plus Jakarta Sans font family
- VS Code — Code editor
- Git & GitHub — Version control and repository hosting
- phpMyAdmin — Database management



## 📁 Project Structure

### Task3/
- config/ database.php : Database connection configuration
- includes/ header.php : Reusable header with navbar & styling
- includes/ footer.php : Reusable footer
- includes/ session.php : Session management & role checking
- includes/ functions.php : Helper functions (hash, validate, upload)
- auth/ login.php : Login with hashed password verification
- auth/ register.php : Registration with password_hash() & strength meter
- auth/ logout.php : Session destruction & redirect
- admin/ dashboard.php : Admin dashboard with stats & recent users
- admin/ users.php : User management table (CRUD - Read)
- admin/ add-user.php : Add new user form (CRUD - Create)
- admin/ edit-user.php : Edit existing user (CRUD - Update)
- admin/ delete-user.php : Delete user handler (CRUD - Delete)
- admin/ profile.php : Admin profile with picture upload
- user/ dashboard.php : User dashboard with account info
- user/ profile.php : User profile edit with picture upload
- uploads/ profiles/ default.png : Default profile picture
- ERDiagram / ERD.JPG : ER Diagram Screenshot
- sql/ database.sql : Database schema (roles, users, login_logs)
- index.php : Entry point — redirects based on login status
- .htaccess : Security rules & directory protection
- README.md : This file

## 🌟 Features:

### 🗄️ Database Design
- **ER Diagram** — users (M:1) roles relationship with foreign key
- **Normalized Structure** — 1NF (atomic values), 2NF (no partial dependencies), 3NF (no transitive dependencies)
- **Three Tables** — roles, users, login_logs with proper indexing
- **Referential Integrity** — Foreign keys with ON DELETE CASCADE/RESTRICT

### ✍️ CRUD Operations
- **Create** — Admin form to add new users with role & status selection
- **Read** — HTML table displaying all users with profile picture, role badge, status
- **Update** — Pre-filled edit form with optional password change
- **Delete** — JavaScript confirmation popup before permanent deletion
- **Flash Messages** — Success/error notifications on all operations

### 🔐 Authentication System
- **User Registration** — `password_hash()` with bcrypt (cost=12) for secure password storage
- **Login** — `password_verify()` for credential checking against hashed passwords
- **Logout** — Complete session destruction with cookie cleanup
- **Sessions** — PHP sessions with user data, role, and profile picture
- **Role-Based Access** — Admin routes protected with `requireAdmin()`, User routes with `requireLogin()`
- **Login Logging** — Tracks login attempts with IP address and timestamp

### 🛡️ Security
- **Prepared Statements** — All database queries use `mysqli_prepare()` to prevent SQL Injection
- **Server-Side Validation** — All form inputs validated & sanitized before processing
- **Password Encryption** — Bcrypt hashing (cost factor 12), passwords never stored in plain text
- **Input Sanitization** — `htmlspecialchars()`, `trim()`, `stripslashes()` on all user inputs
- **File Upload Security** — Type validation (JPG, PNG, GIF), size limit (5MB), unique filenames
- **Directory Protection** — `.htaccess` blocks direct access to config & includes folders
- **Session Protection** — Session regeneration, cookie security parameters

### 👤 Profile Management
- **Edit Profile Page** — Separate admin and user profile pages
- **Profile Picture Upload** — File upload with type & size validation
- **Dynamic Display** — Profile picture shown in navbar, dashboard, and profile page
- **Additional Fields** — Phone number, bio/description, optional password change
- **Instant Updates** — Session variables updated immediately after profile changes

### 🎨 Frontend Integration
- **Responsive UI** — Mobile-first Bootstrap 5 grid with all breakpoints
- **Password Toggle** — Show/hide eye icon on all password fields
- **Password Strength Meter** — Visual bar with Weak/Medium/Strong indicators
- **Password Match Check** — Real-time comparison with success message
- **CSS Animations** — Slide-up cards, hover effects, smooth transitions
- **Bootstrap Icons** — Consistent iconography across all pages

### 📱 Pages Included

#### 🏠 Index Page (`index.php`)
- Smart redirect based on login status and role
- Logged in → Dashboard (Admin or User)
- Not logged in → Login page

#### 🔐 Login Page (`auth/login.php`)
- Email & Password fields with icons
- Show/Hide password toggle
- Server-side credential verification
- Session creation on success
- Role-based redirect (Admin/User dashboard)
- Error messages for invalid credentials

#### 📝 Registration Page (`auth/register.php`)
- Full Name, Username, Email fields with icons
- Password field with strength meter
- Confirm Password with match indicator
- Show/Hide toggle on both password fields
- Server-side validation for all fields
- Duplicate username/email checking
- Bcrypt password hashing before storage

#### 📊 Admin Dashboard (`admin/dashboard.php`)
- Stats cards — Total Users, Active Users, Today's Logins, Roles
- Recent Users table with profile pictures
- Quick access to Add User button
- Role & Status badges

#### 👥 User Management (`admin/users.php`)
- Full users table with columns: #, User, Username, Email, Role, Status, Joined, Actions
- Profile picture thumbnails
- Color-coded role badges (Admin=purple, User=blue)
- Color-coded status badges (Active=green, Inactive=red)
- Edit button (pencil icon) per user
- Delete button (trash icon) with JavaScript confirmation popup

#### ➕ Add User (`admin/add-user.php`)
- Form with all user fields
- Role dropdown (Admin/User)
- Status dropdown (Active/Inactive)
- Server-side validation
- Prepared statement insert

#### ✏️ Edit User (`admin/edit-user.php`)
- Pre-filled form with existing user data
- All fields editable
- Optional password change (leave blank to keep current)
- Role & Status dropdowns
- Prepared statement update

#### 🗑️ Delete User (`admin/delete-user.php`)
- Protected: Cannot delete yourself
- Protected: Cannot delete default admin (id=1)
- Redirects back to users page with success/error message

#### 👤 Admin Profile (`admin/profile.php`)
- Current profile picture display
- File upload for new picture (with validation)
- Full Name, Phone, Bio fields
- Optional password change
- Instant session update

#### 🏠 User Dashboard (`user/dashboard.php`)
- Profile picture display
- Account information table
- Edit Profile button

#### 👤 User Profile (`user/profile.php`)
- Profile picture upload
- Personal information editing
- Password change option