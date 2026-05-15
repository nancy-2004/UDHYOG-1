# Subfolder UI Update Guide

## Overview
This guide provides instructions for applying modern UI enhancements to all pages in the `user/`, `company/`, and `admin/` subfolders.

## ✅ Already Updated Files

### Main Index Pages (CSS & JS Added)
1. **user/index.php** ✓
2. **company/index.php** ✓
3. **admin/dashboard.php** ✓

## 📋 Files That Need UI Updates

### User Folder (`user/`)
The following files need modern UI CSS and JS links added:

#### High Priority Pages
1. **jobs.php** - Job listings page
2. **recom_jobs.php** - Recommended jobs
3. **view-job-post.php** - Job details
4. **viewprofile.php** - User profile view
5. **settings.php** - User settings
6. **jobpagination.php** - Paginated job listings
7. **search.php** - Job search results

#### Profile & Resume Pages
8. **personaldetails.php**
9. **education.php**
10. **experience.php**
11. **projects.php**
12. **resumetitle.php**
13. **download_resume.php**

### Company Folder (`company/`)
The following files need modern UI CSS and JS links added:

#### High Priority Pages
1. **create-job-post.php** - Create new job posting
2. **edit-job-post.php** - Edit job posting
3. **view-job-post.php** - View job details
4. **job-application.php** - View applications
5. **user-application.php** - User application details
6. **resumesearch.php** - Search resumes
7. **search.php** - Search functionality
8. **jobpagination.php** - Paginated listings

#### Company Profile Pages
9. **edit-company.php** - Edit company profile
10. **setting.php** - Company settings
11. **intern.php** - Internship postings

### Admin Folder (`admin/`)
The following files need modern UI CSS and JS links added:

#### High Priority Pages
1. **companies.php** - Company management
2. **active-jobs.php** - Active job listings
3. **active_candidates.php** - Active candidates
4. **applications.php** - Job applications
5. **approve-company.php** - Company approval
6. **pending_company.php** - Pending companies
7. **pending_candidates.php** - Pending candidates
8. **view-job-post.php** - View job details

## 🔧 How to Apply Updates

### Step 1: Add CSS Links
Add these lines in the `<head>` section of each PHP file, **after** existing CSS links:

```html
<!-- Modern UI Enhancements -->
<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
<link href="../css/loading-screen.css" rel="stylesheet">
```

### Step 2: Add JavaScript
Add this line **before** the closing `</body>` tag:

```html
<!-- Modern UI Interactions -->
<script src="../js/modern-ui-interactions.js"></script>
```

### Step 3: Update Card Views
Replace old card structures with modern card design:

**Old Structure:**
```html
<div class="company-list">
    <div class="row">
        <div class="col-md-12">
            <!-- Content -->
        </div>
    </div>
</div>
```

**New Structure:**
```html
<div class="card hover-lift" style="margin-bottom: 20px;">
    <div class="card-body">
        <!-- Content -->
    </div>
</div>
```

## 📝 Quick Reference

### For User Folder Files
- CSS path: `../css/modern-ui-enhancements.css`
- JS path: `../js/modern-ui-interactions.js`

### For Company Folder Files
- CSS path: `../css/modern-ui-enhancements.css`
- JS path: `../js/modern-ui-interactions.js`

### For Admin Folder Files
- CSS path: `../css/modern-ui-enhancements.css`
- JS path: `../js/modern-ui-interactions.js`

## 🎨 Modern UI Components Available

All files will have access to:
- Modern card system with hover effects
- Gradient buttons
- Smooth animations
- Responsive design
- Loading screens
- Enhanced forms
- Modern badges and tags
- Icon-enhanced metadata

## ✨ Benefits

After applying these updates, all pages will have:
- Consistent modern design
- Smooth hover effects
- Better mobile responsiveness
- Professional appearance
- Enhanced user experience

