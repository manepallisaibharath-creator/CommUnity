# Student Community Portal

A web-based platform built with PHP and MySQL, enabling students to share ideas, post in categorized forums, and engage via comments. It prioritizes simplicity, security (using password hashing and PDO), and responsive design for cross-device accessibility.

## Features
- Secure user registration, login, and logout with session management.
- Create, view, and comment on posts in categorized forums.
- Filter posts by category with post counts.
- Mobile-friendly, responsive UI.
- Secure database interactions with PDO and XSS protection.

## Prerequisites
- PHP 7.4+ with PDO extension
- MySQL 5.7+ or MariaDB
- Web server (e.g., Apache via XAMPP, WAMP, MAMP)
- Web browser

## Installation

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/your-username/student-community-portal.git
   cd student-community-portal
   ```

2. **Set Up Database**:
   - Create a MySQL database (e.g., `student_portal`).
   - Import the SQL schema from `database.sql`:
     ```sql
     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         username VARCHAR(50) NOT NULL UNIQUE,
         email VARCHAR(100) NOT NULL UNIQUE,
         password VARCHAR(255) NOT NULL
     );
     CREATE TABLE categories (
         id INT AUTO_INCREMENT PRIMARY KEY,
         name VARCHAR(50) NOT NULL,
         description TEXT
     );
     CREATE TABLE posts (
         id INT AUTO_INCREMENT PRIMARY KEY,
         title VARCHAR(255) NOT NULL,
         content TEXT NOT NULL,
         user_id INT NOT NULL,
         category_id INT NOT NULL,
         created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
         FOREIGN KEY (user_id) REFERENCES users(id),
         FOREIGN KEY (category_id) REFERENCES categories(id)
     );
     CREATE TABLE comments (
         id INT AUTO_INCREMENT PRIMARY KEY,
         post_id INT NOT NULL,
         user_id INT NOT NULL,
         content TEXT NOT NULL,
         created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
         FOREIGN KEY (post_id) REFERENCES posts(id),
         FOREIGN KEY (user_id) REFERENCES users(id)
     );
     ```
   - Optional: Add sample categories:
     ```sql
     INSERT INTO categories (name, description) VALUES
     ('AI in Education', 'Ideas on AI in learning'),
     ('Tech Innovations', 'General tech ideas');
     ```

3. **Configure Database**:
   - Update `config.php` with your database credentials:
     ```php
     <?php
     $dsn = 'mysql:host=localhost;dbname=student_portal';
     $username = 'root';
     $password = '';
     try {
         $pdo = new PDO($dsn, $username, $password);
         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     } catch (PDOException $e) {
         die("Database connection failed: " . $e->getMessage());
     }
     ?>
     ```

4. **Run the Project**:
   - Place files in your web server’s root (e.g., `htdocs/student-community-portal`).
   - Start the web server and MySQL.
   - Access: `http://localhost/student-community-portal/login.php`.

## File Structure
```
student-community-portal/
├── config.php          # Database connection setup
├── login.php           # User login and authentication
├── register.php        # User registration form and logic
├── logout.php          # Session termination
├── dashboard.php       # Main hub with posts and filters
├── create_post.php     # Form for creating posts
├── view_post.php       # Post details and comments
└── images/
    └── tech-bg.jpg     # Background image
```

## Usage
1. **Register**: Create an account at `register.php`.
2. **Login**: Sign in at `login.php` to access `dashboard.php`.
3. **Dashboard**: Browse posts, filter by category, or create a post.
4. **Create Post**: Submit ideas via `create_post.php`.
5. **View Post**: Read details and comment at `view_post.php`.
6. **Logout**: End session via `logout.php`.

## Security
- Passwords hashed with `password_hash()`.
- PDO prepared statements prevent SQL injection.
- Outputs escaped with `htmlspecialchars()` to avoid XSS.
- Use HTTPS in production for secure sessions.

## Future Improvements
- Add user profiles and avatars.
- Implement search functionality.
- Include email verification and password reset.
- Add notifications and moderation tools.
- Migrate to Laravel for scalability.

## Contributing
1. Fork the repository.
2. Create a feature branch (`git checkout -b feature-name`).
3. Commit changes (`git commit -m 'Add feature'`).
4. Push to the branch (`git push origin feature-name`).
5. Open a pull request.

## License
MIT License - see [LICENSE](LICENSE) for details.

## Contact
Open a GitHub issue or email [your-email@example.com] for support.