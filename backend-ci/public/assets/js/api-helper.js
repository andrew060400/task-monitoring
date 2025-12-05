/**
 * API Helper untuk CodeIgniter 4
 * Helper functions untuk handle API calls dan response parsing
 */

// API Configuration
const API_URL = '/api';

/**
 * Parse CI4 API response
 * CI4 format: { status: 'success', data: {...} } atau { status: 'error', message: '...' }
 */
function parseApiResponse(response) {
    if (response.status === 'success') {
        return response.data || response;
    } else if (response.status === 'error') {
        throw new Error(response.message || 'API Error');
    }
    return response;
}

/**
 * Fetch API dengan auto parsing
 */
async function apiFetch(endpoint, options = {}) {
    const url = endpoint.startsWith('http') ? endpoint : `${API_URL}/${endpoint}`;
    
    const defaultOptions = {
        credentials: 'include',
        headers: {
            'Content-Type': 'application/json',
            ...options.headers
        }
    };

    const response = await fetch(url, { ...defaultOptions, ...options });
    const data = await response.json();
    
    if (!response.ok) {
        const error = parseApiResponse(data);
        throw new Error(error.message || `HTTP ${response.status}`);
    }
    
    return parseApiResponse(data);
}

/**
 * API Methods
 */
const api = {
    // Auth
    login: (email, password) => apiFetch('login', {
        method: 'POST',
        body: JSON.stringify({ email, password })
    }),
    
    logout: () => apiFetch('logout', { method: 'POST' }),
    
    checkAuth: () => apiFetch('check-auth'),
    
    // Programmers
    getProgrammers: () => apiFetch('programmers'),
    createProgrammer: (data) => apiFetch('programmers', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    // QC Personnel
    getQCPersonnel: () => apiFetch('qc-personnel'),
    createQCPersonnel: (data) => apiFetch('qc-personnel', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    // Tasks
    getTasks: (params = {}) => {
        const query = new URLSearchParams(params).toString();
        return apiFetch(`tasks${query ? '?' + query : ''}`);
    },
    
    createTask: (data) => apiFetch('tasks', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    updateTask: (id, data) => apiFetch(`tasks/${id}`, {
        method: 'PUT',
        body: JSON.stringify(data)
    }),
    
    deleteTask: (id) => apiFetch(`tasks/${id}`, {
        method: 'DELETE'
    }),
    
    updateTaskStatus: (data) => apiFetch('update-task-status', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    // Master Tasks
    getMasterTasks: (params = {}) => {
        const query = new URLSearchParams(params).toString();
        return apiFetch(`master-tasks${query ? '?' + query : ''}`);
    },
    
    createMasterTask: (data) => apiFetch('master-tasks', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    updateMasterTask: (id, data) => apiFetch(`master-tasks/${id}`, {
        method: 'PUT',
        body: JSON.stringify(data)
    }),
    
    deleteMasterTask: (id) => apiFetch(`master-tasks/${id}`, {
        method: 'DELETE'
    }),
    
    uploadMasterTasks: (file) => {
        const formData = new FormData();
        formData.append('excelFile', file);
        return apiFetch('upload-master-tasks', {
            method: 'POST',
            headers: {}, // Let browser set Content-Type for FormData
            body: formData
        });
    },
    
    downloadTemplate: () => {
        window.open(`${API_URL}/download-template`, '_blank');
    },
    
    // Plan Alokasi
    getPlanAlokasi: (params = {}) => {
        const query = new URLSearchParams(params).toString();
        return apiFetch(`plan-alokasi${query ? '?' + query : ''}`);
    },
    
    createPlanAlokasi: (data) => apiFetch('plan-alokasi', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    deletePlanAlokasi: (data) => apiFetch('plan-alokasi', {
        method: 'DELETE',
        body: JSON.stringify(data)
    }),
    
    // Assignments
    getProgrammerQCAssignments: (programmerId = null) => {
        const query = programmerId ? `?programmer_id=${programmerId}` : '';
        return apiFetch(`programmer-qc-assignments${query}`);
    },
    
    createProgrammerQCAssignment: (data) => apiFetch('programmer-qc-assignments', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    deleteProgrammerQCAssignment: (id) => apiFetch('programmer-qc-assignments', {
        method: 'DELETE',
        body: JSON.stringify({ id })
    }),
    
    getMasterTaskAssignments: (masterTaskId) => {
        return apiFetch(`master-task-assignments?master_task_id=${masterTaskId}`);
    },
    
    createMasterTaskAssignment: (data) => apiFetch('master-task-assignments', {
        method: 'POST',
        body: JSON.stringify(data)
    }),
    
    deleteMasterTaskAssignment: (id) => apiFetch('master-task-assignments', {
        method: 'DELETE',
        body: JSON.stringify({ id })
    }),
    
    // Dashboard
    getAdminDashboard: (period = 'month') => {
        return apiFetch(`admin-dashboard?period=${period}`);
    }
};

