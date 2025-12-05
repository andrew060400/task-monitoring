# Panduan Lengkap Migrasi Frontend ke CodeIgniter 4

## Ringkasan Perubahan

File `frontend/index.html` perlu dimigrasikan ke `backend-ci/app/Views/dashboard/index.php` dengan perubahan berikut:

### 1. Update API_URL (Line 2462)

**Dari:**
```javascript
const API_URL = 'http://localhost:8000/backend/api';
```

**Ke:**
```javascript
const API_URL = '/api';
```

### 2. Update Semua Endpoint Calls

Ganti semua endpoint yang menggunakan `.php` dengan format CI4 routes:

| Pattern Lama | Pattern Baru |
|--------------|--------------|
| `${API_URL}/programmers.php` | `${API_URL}/programmers` |
| `${API_URL}/qc-personnel.php` | `${API_URL}/qc-personnel` |
| `${API_URL}/tasks.php` | `${API_URL}/tasks` |
| `${API_URL}/master-tasks.php` | `${API_URL}/master-tasks` |
| `${API_URL}/upload-master-tasks.php` | `${API_URL}/upload-master-tasks` |
| `${API_URL}/download-template.php` | `${API_URL}/download-template` |
| `${API_URL}/update-task-status.php` | `${API_URL}/update-task-status` |
| `${API_URL}/plan-alokasi.php` | `${API_URL}/plan-alokasi` |
| `${API_URL}/programmer-qc-assignments.php` | `${API_URL}/programmer-qc-assignments` |
| `${API_URL}/master-task-assignments.php` | `${API_URL}/master-task-assignments` |
| `${API_URL}/admin-dashboard.php` | `${API_URL}/admin-dashboard` |
| `${API_URL}/login.php` | `${API_URL}/login` |
| `${API_URL}/logout.php` | `${API_URL}/logout` |
| `${API_URL}/check-auth.php` | `${API_URL}/check-auth` |

### 3. Update Response Parsing

**Format Response CI4:**
```json
{
  "status": "success",
  "data": { ... }
}
```

**Update semua parsing response:**

**Dari:**
```javascript
const data = await response.json();
programmers = data;
```

**Ke:**
```javascript
const result = await response.json();
const data = result.status === 'success' ? (result.data || result) : result;
programmers = Array.isArray(data) ? data : (data.programmers || data);
```

**Atau gunakan helper function:**
```javascript
// Tambahkan di awal script
function parseApiResponse(response) {
    if (response.status === 'success') {
        return response.data || response;
    }
    return response;
}

// Gunakan di semua tempat
const result = await response.json();
const data = parseApiResponse(result);
```

### 4. Update Task Endpoints

**GET Tasks:**
- **Dari:** `fetch(\`${API_URL}/tasks.php\`)`
- **Ke:** `fetch(\`${API_URL}/tasks\`)`
- **Response:** `{ status: 'success', data: { tasks: [...], statistics: {...} } }`

**POST Task:**
- **Dari:** `fetch(\`${API_URL}/tasks.php\`, { method: 'POST', ... })`
- **Ke:** `fetch(\`${API_URL}/tasks\`, { method: 'POST', ... })`

**PUT Task:**
- **Dari:** `fetch(\`${API_URL}/tasks.php\`, { method: 'PUT', ... })`
- **Ke:** `fetch(\`${API_URL}/tasks/${id}\`, { method: 'PUT', ... })`

**DELETE Task:**
- **Dari:** `fetch(\`${API_URL}/tasks.php\`, { method: 'DELETE', body: JSON.stringify({id}) })`
- **Ke:** `fetch(\`${API_URL}/tasks/${id}\`, { method: 'DELETE' })`

### 5. Update Master Tasks Endpoints

**GET Master Tasks:**
- Response format tetap sama, tapi perlu parse `result.data` jika ada

**Upload Excel:**
- **Dari:** `fetch(\`${API_URL}/upload-master-tasks.php\`, ...)`
- **Ke:** `fetch(\`${API_URL}/upload-master-tasks\`, ...)`
- Response: `{ status: 'success', data: { successful: 10, skipped: 2, errors: [...] } }`

**Download Template:**
- **Dari:** `window.open(\`${API_URL}/download-template.php\`)`
- **Ke:** `window.open(\`${API_URL}/download-template\`)`

### 6. Update Plan Alokasi

**GET:**
- Response format: `{ start_date, end_date, dates: [], programmers: [...] }`

**POST/PUT:**
- Response: `{ status: 'success', data: { message: '...' } }`

**DELETE:**
- Body: `{ programmer_id, plan_date }`

### 7. Update Assignments

**Programmer-QC Assignments:**
- GET: `/api/programmer-qc-assignments?programmer_id=1`
- POST: `/api/programmer-qc-assignments`
- DELETE: `/api/programmer-qc-assignments` (body: `{ id }`)

**Master Task Assignments:**
- GET: `/api/master-task-assignments?master_task_id=1`
- POST: `/api/master-task-assignments`
- DELETE: `/api/master-task-assignments` (body: `{ id }`)

### 8. Update Admin Dashboard

**GET:**
- `/api/admin-dashboard?period=month`
- Response: `{ status: 'success', data: { statistics: {...}, programmers: [...], tasks: [...], performanceData: {...} } }`

### 9. Update Logout Redirect

**Dari:**
```javascript
window.location.href = 'login.html';
```

**Ke:**
```javascript
window.location.href = '/login';
```

### 10. Update Error Handling

**Dari:**
```javascript
const error = await response.json();
alert(error.message);
```

**Ke:**
```javascript
const result = await response.json();
const error = result.status === 'error' ? result : { message: result.message || 'Error' };
alert(error.message);
```

## Script untuk Update Otomatis

Gunakan script `update_frontend_api.php` yang sudah dibuat:

```bash
php update_frontend_api.php
```

Script ini akan:
1. Update API_URL
2. Update semua endpoint .php ke format CI4
3. Update logout redirect
4. Copy file ke `backend-ci/app/Views/dashboard/index.php`

**Setelah script dijalankan, masih perlu:**
1. Update response parsing untuk format CI4
2. Test semua fungsi
3. Update WebSocket URL (setelah WebSocket migration)

## Testing Checklist

- [ ] Login/Logout
- [ ] Load Programmers
- [ ] Load QC Personnel
- [ ] Load Tasks
- [ ] Create Task
- [ ] Update Task
- [ ] Delete Task
- [ ] Update Task Status
- [ ] Load Master Tasks
- [ ] Create Master Task
- [ ] Update Master Task
- [ ] Delete Master Task
- [ ] Upload Master Tasks Excel
- [ ] Download Template
- [ ] Plan Alokasi (GET/POST/DELETE)
- [ ] Programmer-QC Assignments
- [ ] Master Task Assignments
- [ ] Admin Dashboard

