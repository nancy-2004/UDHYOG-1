# Batch Update Script for Modern UI

## ✅ Files Already Updated

### Root Folder
1. ✓ index.php
2. ✓ login-candidates.php
3. ✓ login-company.php
4. ✓ register-candidates.php

### User Folder (user/)
1. ✓ index.php
2. ✓ jobs.php

### Company Folder (company/)
1. ✓ index.php
2. ✓ create-job-post.php

### Admin Folder (admin/)
1. ✓ dashboard.php
2. ✓ companies.php

## 📋 Remaining Files to Update

### User Folder - High Priority
- [ ] user/recom_jobs.php
- [ ] user/view-job-post.php
- [ ] user/viewprofile.php
- [ ] user/settings.php
- [ ] user/search.php
- [ ] user/personaldetails.php
- [ ] user/experience.php
- [ ] user/education.php

### Company Folder - High Priority
- [ ] company/edit-job-post.php
- [ ] company/view-job-post.php
- [ ] company/job-application.php
- [ ] company/user-application.php
- [ ] company/resumesearch.php
- [ ] company/edit-company.php
- [ ] company/setting.php

### Admin Folder - High Priority
- [ ] admin/active-jobs.php
- [ ] admin/active_candidates.php
- [ ] admin/applications.php
- [ ] admin/approve-company.php
- [ ] admin/pending_company.php
- [ ] admin/pending_candidates.php
- [ ] admin/view-job-post.php

## 🔧 Quick Update Template

### For Each File:

#### Step 1: Find the closing </head> tag
Look for the last CSS link before `</head>`

#### Step 2: Add Modern UI CSS
Add these lines BEFORE `</head>`:
```html
<!-- Modern UI Enhancements -->
<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
<link href="../css/loading-screen.css" rel="stylesheet">
```

#### Step 3: Find the closing </body> tag
Look for the last script tag before `</body>`

#### Step 4: Add Modern UI JavaScript
Add these lines BEFORE `</body>`:
```html
<!-- Modern UI Interactions -->
<script src="../js/modern-ui-interactions.js"></script>
```

## 📝 Search & Replace Patterns

### Pattern 1: For files with standard head closing
**Find:**
```
</head>
```

**Replace with:**
```
<!-- Modern UI Enhancements -->
<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
<link href="../css/loading-screen.css" rel="stylesheet">
</head>
```

### Pattern 2: For files with standard body closing
**Find:**
```
</body>
</html>
```

**Replace with:**
```
<!-- Modern UI Interactions -->
<script src="../js/modern-ui-interactions.js"></script>
</body>
</html>
```

## ⚠️ Important Notes

1. **Path Adjustments**: All subfolder files use `../css/` and `../js/` paths
2. **Backup First**: Always backup files before batch updating
3. **Test After Update**: Test each page after updating
4. **Check Conflicts**: Ensure no duplicate CSS/JS includes

## 🎯 Priority Order

### Phase 1 (Critical - Already Done)
- ✓ Main index pages
- ✓ Login/Register pages
- ✓ Dashboard pages

### Phase 2 (High Priority - Do Next)
- Job listing pages
- Job creation/editing pages
- Application viewing pages

### Phase 3 (Medium Priority)
- Profile pages
- Settings pages
- Search pages

### Phase 4 (Low Priority)
- Utility pages
- Helper pages
- Legacy pages

## 🚀 Automated Update Command

For developers comfortable with command line, you can use this approach:

### Linux/Mac:
```bash
# Update all PHP files in user folder
find user/ -name "*.php" -type f -exec sed -i 's|</head>|<!-- Modern UI -->\n<link href="../css/modern-ui-enhancements.css" rel="stylesheet">\n<link href="../css/loading-screen.css" rel="stylesheet">\n</head>|g' {} \;
```

### Windows PowerShell:
```powershell
# List all PHP files that need updating
Get-ChildItem -Path user\*.php -Recurse | Select-Object FullName
```

## ✨ Verification Checklist

After updating each file, verify:
- [ ] Page loads without errors
- [ ] Modern styles are applied
- [ ] Hover effects work
- [ ] Animations are smooth
- [ ] Mobile responsive
- [ ] No console errors

