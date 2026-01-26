# Quick Start Guide

## Prerequisites

- XAMPP with Apache and MySQL running
- Database with `posts` and `users` tables configured

## Database Schema Required

### Posts Table

```sql
CREATE TABLE posts (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Users Table

```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## Getting Started

1. **Start XAMPP**
   - Start Apache server
   - Start MySQL server

2. **Access the Application**
   - Navigate to: `http://localhost/PHP-Training-Jan-2026/`
   - Login with your credentials

3. **Start Using**
   - Create your first post
   - View all community posts
   - Edit or delete your posts
   - Check your profile

## Page Navigation

### Main Pages

- **Home** (`/home.php`) - View all posts
- **Create Post** (`/create-post.php`) - Create new post
- **Profile** (`/profile.php`) - View your profile and posts
- **View Post** (`/view-post.php?id={id}`) - View single post
- **Edit Post** (`/edit-post.php?id={id}`) - Edit your post (owner only)

### Controllers

- **Create** (`/controllers/create-post.php`) - Handles post creation
- **Edit** (`/controllers/edit-post.php`) - Handles post updates
- **Delete** (`/controllers/delete-post.php`) - Handles post deletion
- **Logout** (`/controllers/logout.php`) - Handles logout

## Features

### ✅ View Posts

1. Go to Home page
2. Browse all posts from the community
3. Click any post card to view full details

### ✅ Create Post

1. Click "Create Post" button from header or home page
2. Fill in title and content
3. Click "Publish Post"
4. Redirects to home page with success message

### ✅ Edit Post

1. Navigate to your post (home page or profile)
2. Click "Edit" button (only visible on your posts)
3. Update title and/or content
4. Click "Update Post"
5. Returns to post view with success message

### ✅ Delete Post

1. Navigate to your post
2. Click "Delete" button (only visible on your posts)
3. Confirm deletion in popup
4. Redirects to home page with success message

### ✅ View Profile

1. Click "Profile" in navigation
2. View your information and post statistics
3. See all your posts with quick edit/delete actions

## File Structure

```
PHP-Training-Jan-2026/
├── index.php                   # Landing/login page
├── login.php                   # Login page
├── register.php                # Registration page
├── home.php                    # Main feed
├── view-post.php               # Single post view
├── create-post.php             # Create post form
├── edit-post.php               # Edit post form
├── profile.php                 # User profile
├── components/
│   ├── head.php               # HTML head with styles
│   ├── header.php             # Navigation header
│   └── input-field.php        # Reusable input component
├── controllers/
│   ├── login.php              # Login controller
│   ├── register.php           # Registration controller
│   ├── logout.php             # Logout controller
│   ├── create-post.php        # Create post controller
│   ├── edit-post.php          # Edit post controller
│   ├── delete-post.php        # Delete post controller
│   └── oop/
│       ├── Database.php       # Database connection class
│       ├── Post.php           # Post management class
│       ├── User.php           # User management class
│       └── ...
├── PROJECT_SUMMARY.md         # Complete project overview
├── DESIGN_GUIDE.md            # Design system reference
└── QUICK_START.md             # This file
```

## Common Issues & Solutions

### Issue: "Cannot connect to database"

**Solution**: Check Database.php has correct credentials

### Issue: "Page not found"

**Solution**: Ensure XAMPP htdocs path is correct

### Issue: "Session errors"

**Solution**: Clear browser cookies and restart session

### Issue: "Posts not displaying"

**Solution**: Verify posts table exists and has data

### Issue: "Can't edit/delete post"

**Solution**: Ensure you're logged in as the post owner

## Development Notes

### Adding New Features

1. Create new method in `Post.php` class
2. Create new controller in `controllers/` folder
3. Create new page in root directory
4. Update navigation in `components/header.php`

### Modifying Design

- Edit `components/head.php` for global styles
- Use existing `.card`, `.btn-*` classes
- Follow Inter font and minimalist principles

### Database Queries

- Use `Post` class methods (getAllPosts, getPostById, etc.)
- Don't write raw SQL in pages
- Use `real_escape_string()` for security

## Support

For issues or questions:

1. Check error logs in XAMPP control panel
2. Review PROJECT_SUMMARY.md for architecture
3. Check DESIGN_GUIDE.md for styling
4. Inspect browser console for JavaScript errors

## Next Steps

1. ✅ Test all CRUD operations
2. ✅ Verify permissions (only owners can edit/delete)
3. ✅ Check responsive design on mobile
4. ✅ Customize design colors if needed
5. ✅ Add more features as needed

---

**Version**: 1.0  
**Last Updated**: January 26, 2026  
**Status**: Production Ready ✅
