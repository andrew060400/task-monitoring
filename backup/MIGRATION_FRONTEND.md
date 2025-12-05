# Panduan Migrasi Frontend ke CodeIgniter 4

## Perubahan yang Perlu Dilakukan

### 1. Update API_URL
**Dari:**
```javascript
const API_URL = 'http://localhost:8000/backend/api';
```

**Ke:**
```javascript
const API_URL = '/api';  // Relative path untuk CI4
```

### 2. Update Semua Endpoint Calls

#### Mapping Endpoint Lama ke Baru:

| Endpoint Lama | Endpoint Baru (CI4) |
|--------------|---------------------|
| `/programmers.php` | `/api/programmers` |
| `/qc-personnel.php` | `/api/qc-personnel` |
| `/tasks.php` | `/api/tasks` |
| `/master-tasks.php` | `/api/master-tasks` |
| `/upload-master-tasks.php` | `/api/upload-master-tasks` |
| `/download-template.php` | `/api/download-template` |
| `/update-task-status.php` | `/api/update-task-status` |
| `/plan-alokasi.php` | `/api/plan-alokasi` |
| `/programmer-qc-assignments.php` | `/api/programmer-qc-assignments` |
| `/master-task-assignments.php` | `/api/master-task-assignments` |
| `/admin-dashboard.php` | `/api/admin-dashboard` |
| `/login.php` | `/api/login` |
| `/logout.php` | `/api/logout` |
| `/check-auth.php` | `/api/check-auth` |

### 3. Update Response Parsing

**Format Response CI4:**
```json
{
  "status": "success",
  "data": { ... }
}
```

**Atau untuk error:**
```json
{
  "status": "error",
  "message": "Error message"
}
```

**Perlu update semua parsing response:**
- Dari: `await response.json()` langsung
- Ke: `const result = await response.json(); const data = result.data || result;`

### 4. Update HTTP Methods

Semua endpoint sekarang menggunakan RESTful:
- GET: `fetch('/api/tasks')`
- POST: `fetch('/api/tasks', { method: 'POST', ... })`
- PUT: `fetch('/api/tasks/123', { method: 'PUT', ... })`
- DELETE: `fetch('/api/tasks/123', { method: 'DELETE', ... })`

### 5. Update File Upload

**Dari:**
```javascript
const formData = new FormData();
formData.append('excelFile', file);
fetch(`${API_URL}/upload-master-tasks.php`, {
    method: 'POST',
    body: formData
})
```

**Ke:**
```javascript
const formData = new FormData();
formData.append('excelFile', file);
fetch(`${API_URL}/upload-master-tasks`, {
    method: 'POST',
    body: formData,
    credentials: 'include'
})
```

### 6. Update WebSocket URL

**Dari:**
```javascript
const WS_URL = 'ws://localhost:8082';
```

**Ke:**
```javascript
const WS_URL = 'ws://localhost:8082';  // Tetap sama, akan diupdate setelah WebSocket migration
```

## Script untuk Update Otomatis

Gunakan script berikut untuk update semua API URLs:

```bash
# Update API_URL
sed -i "s|const API_URL = 'http://localhost:8000/backend/api';|const API_URL = '/api';|g" frontend/index.html

# Update semua endpoint .php
sed -i 's|/programmers\.php|/programmers|g' frontend/index.html
sed -i 's|/qc-personnel\.php|/qc-personnel|g' frontend/index.html
sed -i 's|/tasks\.php|/tasks|g' frontend/index.html
sed -i 's|/master-tasks\.php|/master-tasks|g' frontend/index.html
sed -i 's|/upload-master-tasks\.php|/upload-master-tasks|g' frontend/index.html
sed -i 's|/download-template\.php|/download-template|g' frontend/index.html
sed -i 's|/update-task-status\.php|/update-task-status|g' frontend/index.html
sed -i 's|/plan-alokasi\.php|/plan-alokasi|g' frontend/index.html
sed -i 's|/programmer-qc-assignments\.php|/programmer-qc-assignments|g' frontend/index.html
sed -i 's|/master-task-assignments\.php|/master-task-assignments|g' frontend/index.html
sed -i 's|/admin-dashboard\.php|/admin-dashboard|g' frontend/index.html
sed -i 's|/login\.php|/login|g' frontend/index.html
sed -i 's|/logout\.php|/logout|g' frontend/index.html
sed -i 's|/check-auth\.php|/check-auth|g' frontend/index.html
```

## Langkah Migrasi

1. Copy `frontend/index.html` ke `backend-ci/app/Views/dashboard/index.php`
2. Update API_URL dan semua endpoint calls
3. Update response parsing untuk format CI4
4. Test semua fungsi
5. Update WebSocket setelah WebSocket migration selesai

