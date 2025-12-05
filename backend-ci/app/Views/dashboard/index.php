<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Monitoring System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            min-height: 100vh;
        }

        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }

        .logo svg {
            width: 32px;
            height: 32px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            font-weight: 600;
            color: #333;
        }

        .user-role {
            font-size: 12px;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4px 12px;
            border-radius: 12px;
            font-weight: 500;
        }

        /* --- UNIFIED BUTTON SYSTEM --- */
        :root {
            --btn-radius: 10px;
            --btn-font: 'Segoe UI', system-ui, sans-serif;
            --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --danger-grad: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --success-grad: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --info-grad: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        /* Base Button Styles */
        button, .btn, .btn-primary, .btn-secondary, .btn-danger, .btn-upload, .btn-download-template, .create-btn, .btn-logout, .pagination-btn, .btn-edit, .btn-delete, .btn-add-assignment, .remove-assignment-btn {
            font-family: var(--btn-font);
            border: none;
            border-radius: var(--btn-radius);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
        }

        /* Hover Effect (Lift) */
        button:hover:not(:disabled), .btn:hover:not(:disabled) {
            transform: translateY(-2px);
        }
        button:active:not(:disabled), .btn:active:not(:disabled) {
            transform: translateY(0);
        }

        /* Sizes */
        .btn-sm, .btn-edit, .btn-delete, .pagination-btn, .remove-assignment-btn, .btn-add-assignment, .btn-secondary-sm, .btn-primary-sm {
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .btn-md, .btn, .btn-primary, .btn-danger, .btn-cancel, .btn-upload, .btn-download-template, .create-btn, .btn-logout {
            padding: 12px 24px;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        /* VARIANTS */

        /* Primary (Gradient) */
        .btn-primary, .create-btn, .btn-primary-sm {
            background: var(--primary-grad) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-primary:hover, .create-btn:hover, .btn-primary-sm:hover {
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }

        /* Danger (Red) */
        .btn-danger, .btn-logout, .btn-delete, .remove-assignment-btn {
            background: var(--danger-grad) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }
        .btn-danger:hover, .btn-logout:hover, .btn-delete:hover, .remove-assignment-btn:hover {
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.5);
        }

        /* Success (Green) */
        .btn-upload, .btn-success {
            background: var(--success-grad) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }
        .btn-upload:hover, .btn-success:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
        }

        /* Info (Blue) */
        .btn-edit {
            background: var(--info-grad) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }
        .btn-edit:hover {
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        /* Secondary / Outline / Ghost */
        .btn-secondary, .btn-cancel, .pagination-btn, .btn-download-template, .btn-add-assignment, .btn-secondary-sm {
            background: white !important;
            border: 1px solid #e2e8f0 !important;
            color: #64748b !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .btn-secondary:hover, .btn-cancel:hover, .pagination-btn:hover:not(:disabled), .btn-download-template:hover, .btn-add-assignment:hover, .btn-secondary-sm:hover {
            border-color: #667eea !important;
            color: #667eea !important;
            background: #f8fafc !important;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        /* Disabled State */
        button:disabled, .btn:disabled, .pagination-btn:disabled {
            background: #f1f5f9 !important;
            color: #cbd5e1 !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Specific Overrides */
        .create-btn {
            width: 100%; /* Preserve layout */
        }
        
        .header .btn-logout {
            padding: 8px 20px; /* Keep header button slightly smaller if needed */
        }

        .main-container {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        .sidebar {
            width: 280px;
            background: white;
            padding: 24px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }



        .admin-section {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px solid #f0f0f0;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .admin-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 16px;
            background: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-align: left;
            margin-bottom: 8px;
            transition: all 0.2s;
            color: #555;
        }

        .admin-btn:hover {
            background: #f8f9ff;
            color: #667eea;
        }

        .content-area {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        .content-header {
            background: white;
            border-radius: 12px;
            padding: 24px 32px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 1081px;
            box-sizing: border-box;
        }

        .content-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .content-subtitle {
            font-size: 14px;
            color: #888;
        }

        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 20px 32px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 16px;
            align-items: center;
            width: 1081px;
            box-sizing: border-box;
        }

        .task-table-container {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 1081px;
            box-sizing: border-box;
        }

        .search-box {
            width: 300px;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .filter-select {
            padding: 12px 20px;
            padding-right: 40px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            background: white;
            transition: all 0.3s;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        .filter-select:focus {
            outline: none;
            border-color: #667eea;
        }

        .filter-date {
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            background: white;
            transition: all 0.3s;
            font-family: inherit;
            color: #555;
        }

        .filter-date:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .table-responsive {
            overflow-x: auto;
            width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .programmer-group {
            margin-bottom: 32px;
        }

        .programmer-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #667eea;
        }

        .programmer-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }

        .task-count {
            font-size: 14px;
            color: #888;
            background: white;
            padding: 4px 12px;
            border-radius: 12px;
        }

        .task-table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        .task-table thead {
            background: #f8f9fa;
        }

        .task-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e0e0e0;
        }

        .task-table td {
            padding: 16px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .task-table tbody tr {
            transition: all 0.2s;
        }

        .task-table tbody tr:hover {
            background: #f8f9ff;
        }

        .task-title-cell {
            font-weight: 600;
            color: #333;
        }

        .task-description-cell {
            color: #666;
            font-size: 14px;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sortable-header {
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .sortable-header:hover {
            background-color: #e0e0e0;
        }

        .sort-icon {
            font-size: 10px;
            color: #999;
            display: flex;
            flex-direction: column;
            line-height: 8px;
        }

        .sort-icon.asc .up {
            color: #333;
        }

        .sort-icon.desc .down {
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-BELUM_DIKERJAKAN {
            background: #9e9e9e;
            color: white;
        }

        .status-TIDAK_DIKERJAKAN {
            background: #616161;
            color: white;
        }

        .status-DONE_PROGRAMMER {
            background: #039be5;
            color: white;
        }

        .status-MUST_REVISED {
            background: #d50000;
            color: white;
        }

        .status-PENDING {
            background: #f4b400;
            color: #1f1f1f;
        }

        .status-DONE_QC {
            background: #33b679;
            color: white;
        }

        .status-ON_PROG_UI { background: #2196f3; color: white; }
        .status-DONE_GENERATE_UI_AI { background: #03a9f4; color: white; }
        .status-DONE_UI { background: #00bcd4; color: white; }
        .status-DONE_UX_AI { background: #9c27b0; color: white; }
        .status-DONE_UX { background: #673ab7; color: white; }
        .status-DONE_API_AI_FAIL { background: #ff9800; color: white; }
        .status-DONE_API { background: #4caf50; color: white; }
        .status-DONE_INTEGRATION { background: #3f51b5; color: white; }
        .status-ALL_DONE { background: #2e7d32; color: white; }

        .manhour-cell {
            font-weight: 600;
            color: #667eea;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }



        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 32px;
            border-bottom: 2px solid #f0f0f0;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
        }

        .modal-close {
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .modal-close:hover {
            background: #f0f0f0;
        }

        .modal-body {
            padding: 32px;
            overflow-y: auto;
            max-height: calc(90vh - 200px);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #555;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 32px;
            border-top: 2px solid #f0f0f0;
        }



        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #888;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .content-area {
                padding: 16px;
            }
            .task-table {
                font-size: 12px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* Master Tasks Styling */
        .upload-section {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .upload-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .upload-title {
            font-size: 16px;
            font-weight: 500;
            color: #333;
        }

        .upload-help {
            font-size: 12px;
            color: #666;
            margin-bottom: 12px;
        }

        .upload-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }



        .file-input-wrapper {
            position: relative;
            display: inline-block;
        }

        .file-input-hidden {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Upload Modal */
        .upload-modal-body {
            padding: 24px;
            text-align: center;
        }

        .upload-drop-zone {
            border: 2px dashed #d0d7de;
            border-radius: 8px;
            padding: 40px 20px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-drop-zone:hover,
        .upload-drop-zone.drag-over {
            border-color: #1a73e8;
            background: #f8f9fa;
        }

        .upload-drop-zone.drag-over {
            border-color: #34a853;
            background: #e8f5e8;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            opacity: 0.6;
        }

        .upload-text {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
        }

        .upload-subtext {
            font-size: 14px;
            color: #666;
            margin-bottom: 16px;
        }

        .upload-progress {
            display: none;
            margin-top: 20px;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #1a73e8;
            border-radius: 4px;
            transition: width 0.3s ease;
            width: 0%;
        }

        .progress-text {
            text-align: center;
            margin-top: 8px;
            font-size: 14px;
            color: #666;
        }

        .upload-result {
            display: none;
            margin-top: 20px;
            padding: 16px;
            border-radius: 8px;
            text-align: left;
        }

        .upload-result.success {
            background: #e8f5e8;
            border: 1px solid #34a853;
            color: #2d8e47;
        }

        .upload-result.error {
            background: #fee2e2;
            border: 1px solid #dc2626;
            color: #b91c1c;
        }

        /* Master Tasks Table */
        .master-tasks-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        .master-tasks-table th,
        .master-tasks-table td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .master-tasks-table th {
            background: #f8f9fa;
            font-weight: 500;
            font-size: 12px;
            color: #5f6368;
        }

        .master-tasks-table tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }

        .status-badge.active {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .status-badge.inactive {
            background: #ffebee;
            color: #c62828;
        }

        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            margin: 0 2px;
        }

        .action-btn:hover {
            background: #f0f0f0;
        }

        /* HW Form Styles */
        .hw-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .hw-field label {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 500;
        }

        .hw-summary {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #1a73e8;
        }

        .hw-summary .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
        }

        .hw-summary .breakdown {
            margin-top: 8px;
            font-size: 12px;
            color: #666;
        }

        /* Assignment Grid */
        .assignment-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .assignment-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 12px;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .assignment-row:hover {
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .assignment-select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 14px;
            background: white;
        }

        .assignment-select:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 2px rgba(26,115,232,0.1);
        }





        .task-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .task-table th {
            background: #f8f9ff;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #667eea;
            border-bottom: 2px solid #e5e7eb;
        }

        .task-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .task-table tr:hover {
            background: #f8f9ff;
        }


        /* Icon Utilities */
        .icon {
            width: 24px;
            height: 24px;
        }

        .icon-sm {
            width: 20px;
            height: 20px;
        }

        .icon-xs {
            width: 16px;
            height: 16px;
        }

        /* Improved Master Tasks Modal Styling */
        .modal-content.modal-xl {
            max-width: 1000px;
            width: 95%;
        }

        .modal-subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 4px;
            font-weight: 400;
        }

        .actions-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 32px;
        }

        .action-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .action-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .upload-card::before { background: #34a853; }
        .add-card::before { background: #667eea; }

        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .upload-card .action-icon {
            background: #e8f5e8;
            color: #34a853;
        }

        .add-card .action-icon {
            background: #f0f2ff;
            color: #667eea;
        }

        .action-icon svg {
            width: 24px;
            height: 24px;
        }

        .action-content {
            flex: 1;
        }

        .action-content h3 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .action-content p {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }

        .action-buttons-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }





        .icon-xs {
            width: 16px;
            height: 16px;
        }

        .table-section {
            background: #f8f9fa;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            padding: 20px;
        }

        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-header-row h3 {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-sm input {
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 13px;
            width: 250px;
            transition: all 0.2s;
        }

        .search-sm input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .master-tasks-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .master-tasks-table th {
            background: #fff;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            border-bottom: 2px solid #e0e0e0;
            text-align: left;
        }

        .master-tasks-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #eee;
            background: white;
            font-size: 14px;
            vertical-align: middle;
        }

        .master-tasks-table tr:last-child td {
            border-bottom: none;
        }

        .master-tasks-table tr:hover td {
            background: #f8f9ff;
        }
        /* Improved Upload Modal Styling */
        #uploadModal .modal-content {
            max-width: 520px;
            width: 90%;
        }

        .upload-modal-body {
            padding: 32px;
            text-align: center;
        }

        .upload-drop-zone {
            border: 2px dashed #d0d7de;
            border-radius: 12px;
            padding: 40px 24px;
            margin-bottom: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 320px;
        }

        .upload-drop-zone:hover {
            border-color: #667eea;
            background: #f0f2ff;
            transform: translateY(-2px);
        }

        .upload-drop-zone.drag-over {
            border-color: #34a853;
            background: #e8f5e8;
            transform: scale(1.02);
        }

        .upload-icon-wrapper {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .upload-drop-zone:hover .upload-icon-wrapper {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.15);
        }

        /* Admin Dashboard Styling */
        .dashboard-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 32px;
            height: 32px;
        }

        .stat-info {
            flex: 1;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 4px;
        }

        .dashboard-section {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .upload-icon {
            width: 40px;
            height: 40px;
            color: #667eea;
            opacity: 1;
        }

        .upload-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .upload-subtext {
            font-size: 14px;
            color: #666;
            margin-bottom: 24px;
        }

        .selected-file {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .file-icon-wrapper {
            width: 48px;
            height: 48px;
            background: #e8f5e8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #34a853;
        }

        .file-info {
            flex: 1;
            text-align: left;
        }

        .file-name {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .file-size {
            font-size: 12px;
            color: #888;
        }

        .file-remove {
            background: none;
            border: none;
            color: #dc2626;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-remove:hover {
            background: #fee2e2;
        }

        .upload-progress {
            margin-top: 24px;
            text-align: left;
        }

        .progress-bar {
            height: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 4px;
            width: 0%;
            transition: width 0.3s ease;
        }

        .progress-text {
            font-size: 13px;
            color: #666;
            display: flex;
            justify-content: space-between;
        }

        /* Pagination Styling */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: 24px;
            padding: 16px;
            /* background: white; */
            border-radius: 12px;
            /* box-shadow: 0 2px 10px rgba(0,0,0,0.1); */
            width: 100%;
            box-sizing: border-box;
        }



        .pagination-info {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
                Task Monitoring
            </div>
        </div>
        <div class="header-right">
            <div class="user-info">
                <span class="user-name" id="userName">Loading...</span>
                <span class="user-role" id="userRole">-</span>
            </div>
            <button class="btn-logout" onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="main-container">
        <div class="sidebar">
            <button class="create-btn" onclick="openCreateModal()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                </svg>
                Create New Task
            </button>
            
            <button class="btn-success" onclick="openBulkCreateModal()" id="bulkCreateBtn" style="
                margin-top: 12px; 
                width: 100%; 
                display: none; /* Toggled by JS */
            ">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="18" x2="12" y2="12"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
                Bulk Create Task
            </button>

            <div class="admin-section" style="display: none;">
                <div class="section-title">Admin Menu</div>
                <button class="admin-btn" onclick="openMasterTasksModal()">📋 Master Tasks</button>
                <button class="admin-btn" onclick="openAdminDashboard()">📈 Admin Dashboard</button>
                <button class="admin-btn" onclick="openUsersModal()">👥 Manage Users</button>
            </div>
        </div>

        <div class="content-area">
            <div class="content-header">
                <h1 class="content-title">Task Monitoring Dashboard</h1>
                <p class="content-subtitle">Manage dan monitor semua tasks per programmer</p>
            </div>

            <div class="filter-section">
                <input type="text" class="search-box" id="searchBox" placeholder="🔍 Search tasks..." onkeyup="filterTasks()">
                <select class="filter-select" id="statusFilter" onchange="filterTasks()">
                    <option value="">Semua Status</option>
                    <option value="BELUM_DIKERJAKAN">Belum Dikerjakan</option>
                    <option value="TIDAK_DIKERJAKAN">B. Tidak Dikerjakan</option>
                    <option value="ON_PROG_UI">01. ON PROG UI</option>
                    <option value="DONE_GENERATE_UI_AI">01. A - Done Generate UI dari OP AI</option>
                    <option value="DONE_UI">02. DONE UI</option>
                    <option value="DONE_UX_AI">03. A. DONE UX - Op AI</option>
                    <option value="DONE_UX">03. DONE UX</option>
                    <option value="DONE_API_AI_FAIL">04. A. DONE API - Op AI - Gagal Implement</option>
                    <option value="DONE_API">04. DONE API</option>
                    <option value="DONE_INTEGRATION">05. DONE + INTEGRASI MODUL LAIN</option>
                    <option value="ALL_DONE">06. All Done (Termasuk Multibahasa)</option>
                    <option value="PENDING">A. Pending</option>
                </select>
                <input type="date" class="filter-date" id="startDateFilter" onclick="this.showPicker()" placeholder="Start Date" style="width: auto;">
                <input type="date" class="filter-date" id="endDateFilter" onclick="this.showPicker()" placeholder="End Date" style="width: auto;">
            </div>

            <div class="task-table-container" id="taskTableContainer">
                <div class="empty-state"><p>Loading tasks...</p></div>
            </div>
            
            <!-- Global Pagination Removed (Per-Programmer Pagination Used) -->
            <div id="paginationContainer" class="pagination-container" style="display: none;"></div>
        </div>
    </div>

    <div class="modal" id="taskModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Create New Task</h2>
                <button class="modal-close" onclick="closeTaskModal()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form id="taskForm">
                    <input type="hidden" id="taskId">
                    <div class="form-group">
                        <label class="form-label">Master Task</label>
                        <select class="form-select" id="taskMasterTask" onchange="onMasterTaskChange()">
                            <option value="">Select Master Task (Optional for Admin)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-input" id="taskTitle" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-textarea" id="taskDescription"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Programmer *</label>
                            <select class="form-select" id="taskProgrammer" required>
                                <option value="">Pilih Programmer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">QC *</label>
                            <select class="form-select" id="taskQC" required>
                                <option value="">Pilih QC</option>
                            </select>
                        </div>
                    </div>
                    <!-- HW Breakdown Section -->
                    <div class="form-section" style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                        <h4 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 600; color: #333;">Manhour Breakdown</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">HW UI (Op AI)</label>
                                <input type="number" class="form-input" id="taskHwUIOpAI" step="1" min="0" value="0" onchange="calculateTaskTotalManhour()">
                            </div>
                            <div class="form-group">
                                <label class="form-label">HW UI (Programmer)</label>
                                <input type="number" class="form-input" id="taskHwUI" step="1" min="0" value="0" onchange="calculateTaskTotalManhour()">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">HW UX</label>
                                <input type="number" class="form-input" id="taskHwUX" step="1" min="0" value="0" onchange="calculateTaskTotalManhour()">
                            </div>
                            <div class="form-group">
                                <label class="form-label">HW API</label>
                                <input type="number" class="form-input" id="taskHwAPI" step="1" min="0" value="0" onchange="calculateTaskTotalManhour()">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">HW Integrasi Modul</label>
                                <input type="number" class="form-input" id="taskHwIntegrasiModul" step="1" min="0" value="0" onchange="calculateTaskTotalManhour()">
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">Total Manhour *</label>
                                <input type="number" class="form-input" id="taskManhour" step="1" readonly style="background: #e9ecef; font-weight: 600; color: #667eea;" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Status *</label>
                            <select class="form-select" id="taskStatus" required>
                                <option value="BELUM_DIKERJAKAN">Belum Dikerjakan</option>
                                <option value="TIDAK_DIKERJAKAN">B. Tidak Dikerjakan</option>
                                <option value="ON_PROG_UI">01. ON PROG UI</option>
                                <option value="DONE_GENERATE_UI_AI">01. A - Done Generate UI dari OP AI</option>
                                <option value="DONE_UI">02. DONE UI</option>
                                <option value="DONE_UX_AI">03. A. DONE UX - Op AI</option>
                                <option value="DONE_UX">03. DONE UX</option>
                                <option value="DONE_API_AI_FAIL">04. A. DONE API - Op AI - Gagal Implement</option>
                                <option value="DONE_API">04. DONE API</option>
                                <option value="DONE_INTEGRATION">05. DONE + INTEGRASI MODUL LAIN</option>
                                <option value="ALL_DONE">06. All Done (Termasuk Multibahasa)</option>
                                <option value="PENDING">A. Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Start Date *</label>
                            <input type="datetime-local" class="form-input" id="taskStartDate" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">End Date</label>
                            <input type="datetime-local" class="form-input" id="taskEndDate">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Revision Notes</label>
                        <textarea class="form-textarea" id="taskRevisionNotes"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div>
                    <button class="btn btn-danger" id="deleteBtn" onclick="deleteTask()" style="display:none;">Delete</button>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button class="btn btn-cancel" onclick="closeTaskModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="saveTask()">Save Task</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Create Modal -->
    <div class="modal" id="bulkCreateModal">
        <div class="modal-content" style="max-width: 95vw; width: 95vw; height: 90vh; display: flex; flex-direction: column;">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Bulk Create Tasks</h2>
                    <p class="modal-subtitle">Add multiple tasks efficiently. Master Task selection auto-fills HW values.</p>
                </div>
                <button class="modal-close" onclick="closeBulkCreateModal()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <div class="modal-body" style="flex: 1; overflow: hidden; padding: 0;">
                <div style="height: 100%; overflow: auto; padding: 16px;">
                    <table class="bulk-table" style="width: max-content; min-width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; position: sticky; top: 0; z-index: 10;">
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 40px;">#</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 250px;">Master Task *</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 250px;">Title *</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">PIC UI OpAI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">Start UI OpAI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">End UI OpAI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">PIC UI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">Start UI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">End UI</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">PIC UX</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">Start UX</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">End UX</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">PIC API</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">Start API</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">End API</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">PIC Integrasi</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">Start Integrasi</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 130px;">End Integrasi</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">QC *</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 150px;">Status *</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 160px;">Start Date *</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 160px;">End Date</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; width: 100px;">Total HW</th>
                                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #e2e8f0; width: 60px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="bulkTableBody">
                            <!-- Rows will be added here -->
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 20px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                        <button class="btn-secondary" onclick="addBulkRow()">
                            + Add 1 Row
                        </button>
                        <button class="btn-secondary" onclick="addBulkRows(10)">
                            + Add 10 Rows
                        </button>
                        <button class="btn-primary" onclick="openMasterTaskSelector()">
                            📂 Browse & Add Tasks
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 16px; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="color: #718096; font-size: 14px;">
                        <span id="bulkRowCount">0</span> rows total
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <button class="btn btn-cancel" onclick="closeBulkCreateModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveBulkTasks()" id="saveBulkBtn">Save Valid Tasks</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Master Task Selector Modal -->
    <div class="modal" id="masterTaskSelectorModal" style="z-index: 1001;">
        <div class="modal-content" style="max-width: 800px; width: 90%; height: 80vh; display: flex; flex-direction: column;">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Select Master Tasks</h2>
                    <p class="modal-subtitle">Search and select tasks to add to bulk list.</p>
                </div>
                <button class="modal-close" onclick="closeMasterTaskSelector()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="flex: 1; overflow: hidden; display: flex; flex-direction: column; padding: 16px;">
                <div style="margin-bottom: 16px; display: flex; gap: 10px;">
                    <select id="masterTaskPackageFilter" class="form-select" onchange="renderMasterTaskSelector()" style="width: 200px;">
                        <option value="">All Packages</option>
                    </select>
                    <input type="text" id="masterTaskSearch" class="form-input" placeholder="Search by Code or Title..." onkeyup="renderMasterTaskSelector()" style="flex: 1;">
                </div>
                <div style="flex: 1; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background: #f8f9fa; position: sticky; top: 0;">
                            <tr>
                                <th style="padding: 12px; text-align: center; width: 50px; border-bottom: 2px solid #e2e8f0;">
                                    <input type="checkbox" onchange="toggleSelectAllMasterTasks(this)">
                                </th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Code</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Title</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Total HW</th>
                            </tr>
                        </thead>
                        <tbody id="masterTaskSelectorBody">
                            <!-- Rows rendered by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="color: #718096; font-size: 14px;">
                        <span id="selectedMasterTaskCount">0</span> tasks selected
                    </div>
                    <button class="btn btn-primary" onclick="addSelectedMasterTasks()">Add Selected</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Master Tasks Modal -->
    <div class="modal" id="masterTasksModal">
        <div class="modal-content modal-xl">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Master Tasks Management</h2>
                    <p class="modal-subtitle">Manage your master task library and bulk imports</p>
                </div>
                <button class="modal-close" onclick="closeMasterTasksModal()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <div class="modal-body">
                <!-- Actions Bar -->
                <div class="actions-bar">
                    <div class="action-card upload-card">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                        </div>
                        <div class="action-content">
                            <h3>Bulk Import</h3>
                            <p>Import tasks from Excel file</p>
                            <div class="action-buttons-row">
                                <button class="btn-secondary" onclick="downloadTemplate()">
                                    <svg class="icon-xs" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                                    </svg>
                                    Template
                                </button>
                                <button class="btn-secondary" onclick="openUploadModal()">
                                    <svg class="icon-xs" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                                    </svg>
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="action-card add-card">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                            </svg>
                        </div>
                        <div class="action-content">
                            <h3>New Master Task</h3>
                            <p>Create a single master task manually</p>
                            <button class="btn-primary" onclick="openMasterTaskForm()">
                                + Add Task
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="table-section">
                    <div class="section-header-row">
                        <h3>All Master Tasks</h3>
                        <div class="search-sm">
                            <input type="text" placeholder="Search master tasks..." id="searchMasterTask" onkeyup="filterMasterTasks()">
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="master-tasks-table" id="masterTasksTable">
                            <thead>
                                <tr>
                                    <th width="30%">Title</th>
                                    <th width="35%">Hours & HW Breakdown</th>
                                    <th width="10%">Usage</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="masterTasksTableBody">
                                <!-- Dynamic content -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button class="btn btn-cancel" onclick="closeMasterTasksModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal" id="uploadModal">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Upload Master Tasks Excel</h2>
                    <p class="modal-subtitle">Import multiple master tasks at once</p>
                </div>
                <button class="modal-close" onclick="closeUploadModal()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <div class="upload-modal-body">
                <div class="upload-drop-zone" id="uploadDropZone" onclick="triggerFileInput()">
                    <div class="upload-icon-wrapper">
                        <svg class="upload-icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                    </div>
                    <div class="upload-text">Drop Excel file here or click to browse</div>
                    <div class="upload-subtext">Supported formats: .xlsx, .xls (Max 10MB)</div>
                    <button class="btn btn-primary" type="button">
                        Choose File
                    </button>
                </div>
                
                <input type="file" 
                       id="fileInput" 
                       class="file-input-hidden" 
                       accept=".xlsx,.xls" 
                       onchange="handleFileSelect(event)">
                
                <div id="selectedFileDisplay" style="display: none;"></div>
                
                <div class="upload-progress" id="uploadProgress">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-text">
                        <span id="progressText">Uploading...</span>
                        <span id="progressPercent">0%</span>
                    </div>
                </div>
                
                <div class="upload-result" id="uploadResult"></div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeUploadModal()">Cancel</button>
                <button type="button" class="btn btn-primary" id="uploadBtn" onclick="uploadFile()" disabled>
                    Upload File
                </button>
            </div>
        </div>
    </div>

    <!-- Admin Dashboard Modal -->
    <div class="modal" id="adminDashboardModal">
        <div class="modal-content modal-xl">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Admin Dashboard</h2>
                    <p class="modal-subtitle">Overview of team performance and project status</p>
                </div>
                <button class="modal-close" onclick="closeAdminDashboard()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <div class="modal-body" style="background: #f8f9fa;">
                <!-- Statistics Cards -->
                <div class="dashboard-stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value" id="dashTotalTasks">0</div>
                            <div class="stat-label">Total Tasks</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #fff3e0; color: #f57c00;">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value" id="dashInProgress">0</div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #ffebee; color: #d32f2f;">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value" id="dashDelayed">0</div>
                            <div class="stat-label">Delayed</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e8f5e9; color: #388e3c;">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value" id="dashCompleted">0</div>
                            <div class="stat-label">Completed (Month)</div>
                        </div>
                    </div>
                </div>

                <!-- Programmers Performance -->
                <div class="dashboard-section">
                    <h3 class="section-header">Programmer Performance</h3>
                    <div class="table-responsive">
                        <table class="task-table" id="dashProgrammersTable">
                            <thead>
                                <tr>
                                    <th>Programmer</th>
                                    <th>Total Tasks</th>
                                    <th>Completed</th>
                                    <th>Delayed</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="masterTaskFormModal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h2 class="modal-title" id="masterTaskFormTitle">Add Master Task</h2>
                <button class="modal-close" onclick="closeMasterTaskForm()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <form id="masterTaskForm" onsubmit="saveMasterTask(event)">
                <div class="modal-body">
                    <!-- Tab Navigation -->
                    <div class="tab-navigation" style="display: flex; gap: 8px; margin-bottom: 20px; border-bottom: 2px solid #e0e0e0; overflow-x: auto; padding-bottom: 8px;">
                        <button type="button" class="tab-btn active" onclick="switchMasterTaskTab('basic')" style="padding: 8px 16px; border: none; background: #667eea; color: white; border-radius: 4px; cursor: pointer; font-weight: 500; transition: all 0.3s;">Basic Info</button>
                        <button type="button" class="tab-btn" onclick="switchMasterTaskTab('pic')" style="padding: 8px 16px; border: none; background: #e0e0e0; color: #666; border-radius: 4px; cursor: pointer; font-weight: 500; transition: all 0.3s;">PIC</button>
                        <button type="button" class="tab-btn" onclick="switchMasterTaskTab('hw')" style="padding: 8px 16px; border: none; background: #e0e0e0; color: #666; border-radius: 4px; cursor: pointer; font-weight: 500; transition: all 0.3s;">HW</button>
                        <button type="button" class="tab-btn" onclick="switchMasterTaskTab('ui')" style="padding: 8px 16px; border: none; background: #e0e0e0; color: #666; border-radius: 4px; cursor: pointer; font-weight: 500; transition: all 0.3s;">UI</button>
                        <button type="button" class="tab-btn" onclick="switchMasterTaskTab('qc')" style="padding: 8px 16px; border: none; background: #e0e0e0; color: #666; border-radius: 4px; cursor: pointer; font-weight: 500; transition: all 0.3s;">QC</button>
                    </div>

                    <!-- Basic Info Tab -->
                    <div class="tab-content" id="tab-basic">
                        <div class="form-section">
                            <h3 class="section-header">Task Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Domestik / Inter</label>
                                    <input type="text" class="form-input" id="masterTaskDomestikInter">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Platform</label>
                                    <input type="text" class="form-input" id="masterTaskPlatform">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Parent Task</label>
                                <select class="form-select" id="masterTaskParent">
                                    <option value="">No Parent (Main Task)</option>
                                </select>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Kode LD</label>
                                    <input type="text" class="form-input" id="masterTaskCode" placeholder="Auto-generated">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Fitur (utama)</label>
                                    <input type="text" class="form-input" id="masterTaskFiturUtama">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Nama Halaman / Title *</label>
                                <input type="text" class="form-input" id="masterTaskTitle" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-textarea" id="masterTaskDescription" rows="3"></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-input" id="masterTaskSortOrder" min="0" value="0">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">
                                        <input type="checkbox" id="masterTaskActive" checked> Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PIC Tab -->
                    <div class="tab-content" id="tab-pic" style="display: none;">
                        <div class="form-section">
                            <h3 class="section-header">PIC Assignments</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">[01] UI - Op AI</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep1UIOpAI">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">[01] UI - Prog</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep1UIProg">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">[02] UX - Op AI</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep2UXOpAI">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">[02] UX - Prog</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep2UXProg">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">[03] API - Op AI</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep3APIOpAI">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">[03] API - Prog</label>
                                    <input type="text" class="form-input" id="masterTaskPicStep3APIProg">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- HW Tab -->
                    <div class="tab-content" id="tab-hw" style="display: none;">
                        <div class="form-section">
                            <h3 class="section-header">Hardware/Manhour Breakdown</h3>
                            
                            <div class="hw-grid">
                                <div class="hw-field">
                                    <label class="form-label">
                                        <span style="color: #1a73e8;">●</span> HW UI
                                    </label>
                                    <input type="number" class="form-input" id="masterTaskHwUI" 
                                        min="0" step="0.5" value="0" onchange="calculateTotalManhour()">
                                </div>
                                
                                <div class="hw-field">
                                    <label class="form-label">
                                        <span style="color: #34a853;">●</span> HW UX
                                    </label>
                                    <input type="number" class="form-input" id="masterTaskHwUX" 
                                        min="0" step="0.5" value="0" onchange="calculateTotalManhour()">
                                </div>
                                
                                <div class="hw-field">
                                    <label class="form-label">
                                        <span style="color: #ea4335;">●</span> HW API
                                    </label>
                                    <input type="number" class="form-input" id="masterTaskHwAPI" 
                                        min="0" step="0.5" value="0" onchange="calculateTotalManhour()">
                                </div>
                                
                                <div class="hw-field">
                                    <label class="form-label">
                                        <span style="color: #fbbc04;">●</span> HW Multibahasa
                                    </label>
                                    <input type="number" class="form-input" id="masterTaskHwMultibahasa" 
                                        min="0" step="0.5" value="0" onchange="calculateTotalManhour()">
                                </div>
                            </div>
                            
                            <div class="hw-summary">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 500;">Total Manhour:</span>
                                    <span id="totalManhourDisplay" style="font-weight: 600; color: #1a73e8; font-size: 16px;">0 minutes</span>
                                </div>
                                <div id="hwBreakdownDisplay" style="margin-top: 8px; font-size: 12px; color: #666;">
                                    UI: 0m (0%) | UX: 0m (0%) | API: 0m (0%) | Multibahasa: 0m (0%)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- UI Tracking Tab -->
                    <div class="tab-content" id="tab-ui" style="display: none;">
                        <div class="form-section">
                            <h3 class="section-header">UI Step Tracking</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">HW Plan (Op AI)</label>
                                    <input type="number" class="form-input" id="masterTaskUIHWPlanOpAI" min="0" step="0.5">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">HW Plan (Prog)</label>
                                    <input type="number" class="form-input" id="masterTaskUIHWPlanProg" min="0" step="0.5">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Tgl Plan (Op AI)</label>
                                    <input type="date" class="form-input" id="masterTaskUITglPlanOpAI">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tgl Plan (Prog)</label>
                                    <input type="date" class="form-input" id="masterTaskUITglPlanProg">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QC Tab -->
                    <div class="tab-content" id="tab-qc" style="display: none;">
                        <div class="form-section">
                            <h3 class="section-header">QC Assignments</h3>
                            
                            <div class="form-group">
                                <label class="form-label">PIC QC - Seharusnya</label>
                                <input type="text" class="form-input" id="masterTaskQCPicSeharusnya">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">PIC QC UI</label>
                                    <input type="text" class="form-input" id="masterTaskQCPicUI">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">PIC QC UX</label>
                                    <input type="text" class="form-input" id="masterTaskQCPicUX">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="modal-footer-left">
                        <button type="button" class="btn btn-danger" id="deleteMasterTaskBtn" onclick="deleteMasterTask()" style="display: none;">Delete</button>
                    </div>
                    <div class="modal-footer-right">
                        <button type="button" class="btn btn-cancel" onclick="closeMasterTaskForm()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Users List Modal -->
    <div class="modal" id="usersListModal">
        <div class="modal-content modal-xl">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title">Manage Users</h2>
                    <p class="modal-subtitle">Add, edit, or remove system users</p>
                </div>
                <button class="modal-close" onclick="closeUsersModal()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 20px;">
                    <button class="btn btn-primary" onclick="openUserForm()">+ Add New User</button>
                </div>
                <div class="table-responsive">
                    <table class="task-table" id="usersTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- User Form Modal -->
    <div class="modal" id="userFormModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="userFormTitle">Add New User</h2>
                <button class="modal-close" onclick="closeUserForm()">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            <form id="userForm" onsubmit="saveUser(event)">
                <div class="modal-body">
                    <input type="hidden" id="userId">
                    <div class="form-group">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-input" id="userNameInput" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-input" id="userEmailInput" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select class="form-select" id="userRoleInput" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="administrator">Administrator</option>
                            <option value="programmer">Programmer</option>
                            <option value="qc">QC</option>
                            <option value="programmer_backend">Programmer Backend</option>
                            <option value="programmer_app">Programmer App</option>
                            <option value="operator_ai">Operator AI</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password <span id="passwordHint" style="font-weight: normal; color: #666; font-size: 12px;">(Required for new users)</span></label>
                        <input type="password" class="form-input" id="userPasswordInput">
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="modal-footer-left">
                        <button type="button" class="btn btn-danger" id="deleteUserBtn" onclick="deleteUser()" style="display: none;">Delete</button>
                    </div>
                    <div class="modal-footer-right">
                        <button type="button" class="btn btn-cancel" onclick="closeUserForm()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let tasks = [];
        let masterTaskAssignments = [];
        let assignmentRowCount = 0;
        let selectedFile = null;
        // State Management
        let programmers = [];
        let qcPersonnel = [];
        let masterTasks = [];
        let currentUser = null;
        let currentSort = { column: null, direction: 'asc' };
        
        // Per-Programmer State
        const programmerStates = {}; // { [id]: { page: 1, totalPages: 1, totalItems: 0, tasks: [] } }
        const perPage = 10; // Reduced per-table limit for better UI

        document.addEventListener('DOMContentLoaded', async function() {
            await checkAuth();
            loadProgrammers();
            loadQCPersonnel();
            // loadTasks(1); // Removed global load
        });

        function sortTasks(column) {
            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.column = column;
                currentSort.direction = 'asc';
            }
            
            // Sort tasks for each programmer
            Object.keys(programmerStates).forEach(id => {
                const state = programmerStates[id];
                state.tasks.sort((a, b) => {
                    let valA = a[currentSort.column] || '';
                    let valB = b[currentSort.column] || '';
                    
                    if (currentSort.column === 'manhour') {
                        valA = parseFloat(valA) || 0;
                        valB = parseFloat(valB) || 0;
                    } else if (currentSort.column.includes('date')) {
                        valA = new Date(valA || 0).getTime();
                        valB = new Date(valB || 0).getTime();
                    } else {
                        valA = valA.toString().toLowerCase();
                        valB = valB.toString().toLowerCase();
                    }

                    if (valA < valB) return currentSort.direction === 'asc' ? -1 : 1;
                    if (valA > valB) return currentSort.direction === 'asc' ? 1 : -1;
                    return 0;
                });
                renderProgrammerTable(id);
            });
        }

        async function checkAuth() {
            try {
                const response = await fetch('/api/check-auth');
                const data = await response.json();
                
                if (data.status === 'success' && data.data) {
                    // Handle nested user object if present
                    currentUser = data.data.user || data.data;
                    
                    document.getElementById('userName').textContent = currentUser.username || currentUser.name;
                    const roleMap = {
                        'admin': 'Admin',
                        'administrator': 'Administrator',
                        'programmer': 'Programmer',
                        'qc': 'QC',
                        'programmer_backend': 'Programmer Backend',
                        'programmer_app': 'Programmer App',
                        'operator_ai': 'Operator AI'
                    };
                    document.getElementById('userRole').textContent = roleMap[currentUser.role] || currentUser.role;
                    
                    // Show/hide admin section based on role
                    const adminSection = document.querySelector('.admin-section');
                    const bulkCreateBtn = document.getElementById('bulkCreateBtn');
                    
                    if (adminSection) {
                        const role = (currentUser.role || '').trim().toLowerCase();
                        const isAdmin = (role === 'admin' || role === 'administrator');
                        
                        adminSection.style.display = isAdmin ? 'block' : 'none';
                        if (bulkCreateBtn) {
                            bulkCreateBtn.style.display = isAdmin ? 'flex' : 'none';
                        }
                    }
                } else {
                    window.location.href = '/login';
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = '/login';
            }
        }

        async function logout() {
            try {
                await fetch('/api/logout', { method: 'POST' });
                localStorage.removeItem('user');
                localStorage.removeItem('rememberMe');
                window.location.href = '/login';
            } catch (error) {
                console.error('Logout failed:', error);
            }
        }

        async function loadProgrammers() {
            try {
                const response = await fetch('/api/programmers');
                const data = await response.json();
                
                if (data && Array.isArray(data.data)) {
                    programmers = data.data;
                } else if (data && Array.isArray(data)) {
                    programmers = data;
                } else {
                    programmers = [];
                }
                
                const select = document.getElementById('taskProgrammer');
                if (select) {
                    select.innerHTML = '<option value="">Pilih Programmer</option>';
                    programmers.forEach(p => {
                        select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
                    });
                }
                
                // Initialize tables for each programmer
                initializeProgrammerTables();

            } catch (error) {
                console.error('Failed to load programmers:', error);
                programmers = [];
            }
        }

        async function loadQCPersonnel() {
            try {
                const response = await fetch('/api/qc-personnel');
                const data = await response.json();
                
                // Ensure qcPersonnel is always an array
                if (data && Array.isArray(data.data)) {
                    qcPersonnel = data.data;
                } else if (data && Array.isArray(data)) {
                    qcPersonnel = data;
                } else {
                    console.warn('QC Personnel API response is not an array:', data);
                    qcPersonnel = [];
                }
                
                const select = document.getElementById('taskQC');
                if (select) {
                    select.innerHTML = '<option value="">Pilih QC</option>';
                    qcPersonnel.forEach(q => {
                        select.innerHTML += `<option value="${q.id}">${q.name}</option>`;
                    });
                }
            } catch (error) {
                console.error('Failed to load QC personnel:', error);
                qcPersonnel = [];
            }
        }

        function initializeProgrammerTables() {
            const container = document.getElementById('taskTableContainer');
            container.innerHTML = ''; // Clear existing

            let displayProgrammers = programmers;
            
            // Filter for non-admin users
            if (currentUser) {
                const role = (currentUser.role || '').toLowerCase();
                if (role !== 'admin' && role !== 'administrator') {
                    if (currentUser.ref_id) {
                        displayProgrammers = programmers.filter(p => p.id == currentUser.ref_id);
                    } else {
                        displayProgrammers = [];
                    }
                }
            }

            displayProgrammers.forEach(p => {
                // Initialize state
                programmerStates[p.id] = {
                    page: 1,
                    totalPages: 1,
                    totalItems: 0,
                    tasks: [],
                    isLoading: false
                };

                // Create Container
                const section = document.createElement('div');
                section.className = 'programmer-section';
                section.id = `programmer-section-${p.id}`;
                section.innerHTML = `
                    <div class="programmer-group">
                        <div class="programmer-header">
                            <span class="programmer-name">👤 ${p.name}</span>
                            <span class="task-count" id="count-${p.id}">Loading...</span>
                        </div>
                        <div class="table-responsive">
                            <table class="task-table" id="table-${p.id}">
                                <thead id="thead-${p.id}">
                                    <tr>
                                        <th style="width: 8%">Paket</th>
                                        <th style="width: 8%">Link Figma</th>
                                        <th style="width: 20%">Task</th>
                                        <th style="width: 20%">Description</th>
                                        <th style="width: 10%">Start Date</th>
                                        <th style="width: 10%">End Date</th>
                                        <th style="width: 10%">Status</th>
                                        <th style="width: 5%">UI OpAI</th>
                                        <th style="width: 5%">UI</th>
                                        <th style="width: 5%">UX</th>
                                        <th style="width: 5%">API</th>
                                        <th style="width: 5%">Integ</th>
                                        <th style="width: 5%">Total</th>
                                        <th style="width: 8%">QC</th>
                                        <th style="width: 10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-${p.id}">
                                    <tr><td colspan="10" style="text-align:center;">Loading tasks...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-container" id="pagination-${p.id}" style="display:none; margin-top: 10px; justify-content: flex-end; gap: 10px; align-items: center;">
                            <span class="pagination-info" id="page-info-${p.id}"></span>
                            <div class="pagination-controls">
                                <button class="pagination-btn" onclick="changeProgrammerPage(${p.id}, -1)" id="prev-${p.id}">Previous</button>
                                <button class="pagination-btn" onclick="changeProgrammerPage(${p.id}, 1)" id="next-${p.id}">Next</button>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(section);

                // Load initial tasks
                loadTasksForProgrammer(p.id, 1);
            });
        }

        async function loadTasksForProgrammer(programmerId, page) {
            const state = programmerStates[programmerId];
            if (!state) return;

            state.isLoading = true;
            // Update UI to show loading if needed? 
            // For now, just fetch.

            try {
                const startDate = document.getElementById('startDateFilter').value;
                const endDate = document.getElementById('endDateFilter').value;
                
                let url = `/api/tasks?pic_id=${programmerId}&page=${page}&per_page=${perPage}`;
                if (startDate) url += `&start_date=${startDate}`;
                if (endDate) url += `&end_date=${endDate}`;

                const response = await fetch(url);
                const data = await response.json();
                
                let tasks = [];
                if (data && data.status === 'success' && data.data) {
                    if (data.data.tasks) {
                        tasks = data.data.tasks;
                        const pager = data.data.pager;
                        if (pager) {
                            state.page = parseInt(pager.currentPage);
                            state.totalPages = parseInt(pager.totalPages);
                            state.totalItems = parseInt(pager.totalItems);
                        }
                    } else if (Array.isArray(data.data)) {
                        tasks = data.data;
                    }
                }

                state.tasks = tasks;
                state.isLoading = false;
                renderProgrammerTable(programmerId);

            } catch (error) {
                console.error(`Failed to load tasks for programmer ${programmerId}:`, error);
                state.isLoading = false;
                state.tasks = [];
                renderProgrammerTable(programmerId);
            }
        }

        function changeProgrammerPage(programmerId, delta) {
            const state = programmerStates[programmerId];
            if (!state) return;

            const newPage = state.page + delta;
            if (newPage >= 1 && newPage <= state.totalPages) {
                loadTasksForProgrammer(programmerId, newPage);
            }
        }

        function renderProgrammerTable(programmerId) {
            const state = programmerStates[programmerId];
            const tbody = document.getElementById(`tbody-${programmerId}`);
            const countSpan = document.getElementById(`count-${programmerId}`);
            const paginationDiv = document.getElementById(`pagination-${programmerId}`);
            const pageInfo = document.getElementById(`page-info-${programmerId}`);
            const prevBtn = document.getElementById(`prev-${programmerId}`);
            const nextBtn = document.getElementById(`next-${programmerId}`);

            if (!tbody) return;

            // Update Count
            countSpan.textContent = `${state.totalItems} task${state.totalItems !== 1 ? 's' : ''}`;

            // Render Rows
            if (state.tasks.length === 0) {
                tbody.innerHTML = `<tr><td colspan="11" style="text-align:center; padding: 20px; color: #666;">No tasks found</td></tr>`;
                paginationDiv.style.display = 'none';
                return;
            }

            let html = '';
            state.tasks.forEach(task => {
                const startDate = task.start_date && task.start_date !== '0000-00-00 00:00:00' 
                    ? new Date(task.start_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) 
                    : '-';
                
                const endDate = task.end_date && task.end_date !== '0000-00-00 00:00:00' 
                    ? new Date(task.end_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) 
                    : '-';

                html += `
                    <tr>
                        <td>${task.master_task_code || '-'} - ${task.master_task_title || '-'}</td>
                        <td>${task.link_figma ? `<a href="${task.link_figma}" target="_blank">Link</a>` : '-'}</td>
                        <td class="task-title-cell">${task.title}</td>
                        <td class="task-description-cell" title="${task.description || '-'}">${task.description || '-'}</td>
                        <td style="font-size: 13px; color: #555;">${startDate}</td>
                        <td style="font-size: 13px; color: #555;">${endDate}</td>
                        <td>
                            <span class="status-badge status-${task.status}">
                                ${formatStatus(task.status)}
                            </span>
                        </td>
                        <td class="manhour-cell">${task.manhour}h</td>
                        <td>${task.qc_name || '-'}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="editTask(${task.id})">Edit</button>
                                <button class="btn-delete" onclick="confirmDelete(${task.id})">Delete</button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;

            // Update Pagination
            if (state.totalPages > 1) {
                paginationDiv.style.display = 'flex';
                pageInfo.textContent = `Page ${state.page} of ${state.totalPages}`;
                prevBtn.disabled = state.page <= 1;
                nextBtn.disabled = state.page >= state.totalPages;
            } else {
                paginationDiv.style.display = 'none';
            }
        }

        function filterTasks() {
            const startDate = document.getElementById('startDateFilter').value;
            const endDate = document.getElementById('endDateFilter').value;
            
            // If date filters are set, we should reload from server because that affects the query
            // But to avoid infinite loops or complex state, let's just reload the tables if dates change.
            // For search/status, we filter client-side on the current page.
            
            // Note: Ideally we should track if dates actually changed.
            // For now, let's just re-render.
            
            // If we want to support server-side date filtering, we need to re-fetch.
            // But filterTasks is called on 'input' event for search box too.
            
            // Let's distinguish:
            // 1. Date/Server filters -> Trigger loadTasksForProgrammer
            // 2. Local filters -> Trigger renderProgrammerTable
            
            // Since this function is called by all inputs, we can just re-render all tables.
            // renderProgrammerTable will read the inputs and filter the *current page* data.
            // BUT, if date changed, we need to fetch new data.
            // The current implementation of loadTasksForProgrammer reads the date inputs.
            
            // Let's make it simple:
            // If the event came from date inputs, reload.
            // If from search/status, just re-render.
            
            // Actually, the previous implementation called loadTasks(1) on date change.
            // So let's stick to that pattern.
            // The event listeners in HTML need to be checked.
            
            // For now, let's just re-render all.
            Object.keys(programmerStates).forEach(id => {
                renderProgrammerTable(id);
            });
        }

        // Event listeners for Date inputs should call initializeProgrammerTables or loadTasksForProgrammer
        // We will update them in the HTML or add listeners here.
        
        document.getElementById('startDateFilter').addEventListener('change', () => initializeProgrammerTables());
        document.getElementById('endDateFilter').addEventListener('change', () => initializeProgrammerTables());

        function renderProgrammerTable(programmerId) {
            const state = programmerStates[programmerId];
            const tbody = document.getElementById(`tbody-${programmerId}`);
            const countSpan = document.getElementById(`count-${programmerId}`);
            const paginationDiv = document.getElementById(`pagination-${programmerId}`);
            const pageInfo = document.getElementById(`page-info-${programmerId}`);
            const prevBtn = document.getElementById(`prev-${programmerId}`);
            const nextBtn = document.getElementById(`next-${programmerId}`);

            if (!tbody) return;

            // Apply Client-Side Filters
            const searchTerm = document.getElementById('searchBox').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;

            let filteredTasks = state.tasks.filter(task => {
                const matchesSearch = task.title.toLowerCase().includes(searchTerm) || 
                                    (task.description && task.description.toLowerCase().includes(searchTerm));
                const matchesStatus = !statusFilter || task.status === statusFilter;
                return matchesSearch && matchesStatus;
            });

            // Update Count (Total items from server, not filtered view)
            // Or should count reflect filtered view? Usually total items.
            countSpan.textContent = `${state.totalItems} task${state.totalItems !== 1 ? 's' : ''}`;

            // Render Rows
            if (filteredTasks.length === 0) {
                tbody.innerHTML = `<tr><td colspan="10" style="text-align:center; padding: 20px; color: #666;">No tasks found</td></tr>`;
                // Keep pagination visible if there are tasks but filtered out? No, usually hide.
                // But if we hide pagination, user can't go to next page to search there.
                // Client-side filtering on paginated data is tricky. 
                // If I search "Bug", and it's on page 2, but I'm on page 1, I won't see it.
                // This is a known limitation of mixing server pagination with client filtering.
                // For now, we accept this limitation as per previous implementation.
                paginationDiv.style.display = state.totalPages > 1 ? 'flex' : 'none';
                return;
            }

            let html = '';
            filteredTasks.forEach(task => {
                const startDate = task.start_date && task.start_date !== '0000-00-00 00:00:00' 
                    ? new Date(task.start_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) 
                    : '-';
                
                const endDate = task.end_date && task.end_date !== '0000-00-00 00:00:00' 
                    ? new Date(task.end_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) 
                    : '-';

                const figmaLink = task.link_figma ? `<a href="${task.link_figma}" target="_blank" style="color: #3b82f6; text-decoration: none;">Link</a>` : '-';

                html += `
                    <tr>
                        <td>${task.master_task_code || '-'} - ${task.master_task_title || '-'}</td>
                        <td>${task.link_figma ? `<a href="${task.link_figma}" target="_blank">Link</a>` : '-'}</td>
                        <td class="task-title-cell">${task.title}</td>
                        <td class="task-description-cell" title="${task.description || '-'}">${task.description || '-'}</td>
                        <td style="font-size: 13px; color: #555;">${startDate}</td>
                        <td style="font-size: 13px; color: #555;">${endDate}</td>
                        <td>
                            <span class="status-badge status-${task.status}">
                                ${formatStatus(task.status)}
                            </span>
                        </td>
                        <td class="manhour-cell">${parseFloat(task.hw_ui_opai || 0)}m</td>
                        <td class="manhour-cell">${parseFloat(task.hw_ui || 0)}m</td>
                        <td class="manhour-cell">${parseFloat(task.hw_ux || 0)}m</td>
                        <td class="manhour-cell">${parseFloat(task.hw_api || 0)}m</td>
                        <td class="manhour-cell">${parseFloat(task.hw_integrasi_modul || 0)}m</td>
                        <td class="manhour-cell" style="font-weight: bold;">${parseFloat(task.manhour || 0)}m</td>
                        <td>${task.qc_name || '-'}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="editTask(${task.id})">Edit</button>
                                <button class="btn-delete" onclick="confirmDelete(${task.id})">Delete</button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;

            // Update Pagination
            if (state.totalPages > 1) {
                paginationDiv.style.display = 'flex';
                pageInfo.textContent = `Page ${state.page} of ${state.totalPages}`;
                prevBtn.disabled = state.page <= 1;
                nextBtn.disabled = state.page >= state.totalPages;
            } else {
                paginationDiv.style.display = 'none';
            }
        }

        function filterTasks() {
            Object.keys(programmerStates).forEach(id => {
                renderProgrammerTable(id);
            });
        }

        function formatStatus(status) {
            const statusMap = {
                'BELUM_DIKERJAKAN': 'Belum Dikerjakan',
                'TIDAK_DIKERJAKAN': 'B. Tidak Dikerjakan',
                'PENDING': 'A. Pending',
                'ON_PROG_UI': '01. ON PROG UI',
                'DONE_GENERATE_UI_AI': '01. A - Done Generate UI dari OP AI',
                'DONE_UI': '02. DONE UI',
                'DONE_UX_AI': '03. A. DONE UX - Op AI',
                'DONE_UX': '03. DONE UX',
                'DONE_API_AI_FAIL': '04. A. DONE API - Op AI - Gagal Implement',
                'DONE_API': '04. DONE API',
                'DONE_INTEGRATION': '05. DONE + INTEGRASI MODUL LAIN',
                'ALL_DONE': '06. All Done (Termasuk Multibahasa)',
                'DONE_PROGRAMMER': 'Done Programmer',
                'MUST_REVISED': 'Revisi',
                'DONE_QC': 'Done QC'
            };
            return statusMap[status] || status;
        }

        async function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Create New Task';
            document.getElementById('taskForm').reset();
            document.getElementById('taskId').value = '';
            document.getElementById('deleteBtn').style.display = 'none';
            
            // Reset HW breakdown fields explicitly
            document.getElementById('taskHwUIOpAI').value = 0;
            document.getElementById('taskHwUI').value = 0;
            document.getElementById('taskHwUX').value = 0;
            document.getElementById('taskHwAPI').value = 0;
            document.getElementById('taskHwIntegrasiModul').value = 0;
            document.getElementById('taskManhour').value = 0;
            
            // Ensure master tasks are loaded
            if (masterTasks.length === 0) {
                await loadMasterTasksData();
            }
            populateMasterTaskSelect();
            
            document.getElementById('taskModal').classList.add('active');
        }

        async function editTask(taskId) {
            let task = null;
            // Search in programmerStates
            for (const pid in programmerStates) {
                const found = programmerStates[pid].tasks.find(t => t.id == taskId);
                if (found) {
                    task = found;
                    break;
                }
            }
            
            // Fallback to global tasks if not found
            if (!task && typeof tasks !== 'undefined' && Array.isArray(tasks)) {
                 task = tasks.find(t => t.id == taskId);
            }

            if (!task) {
                console.error('Task not found:', taskId);
                return;
            }

            // Ensure master tasks are loaded
            if (masterTasks.length === 0) {
                await loadMasterTasksData();
            }
            populateMasterTaskSelect();

            document.getElementById('modalTitle').textContent = 'Edit Task';
            document.getElementById('taskId').value = task.id;
            document.getElementById('taskMasterTask').value = task.master_task_id || '';
            document.getElementById('taskTitle').value = task.title;
            document.getElementById('taskDescription').value = task.description || '';
            document.getElementById('taskProgrammer').value = task.programmer_id;
            document.getElementById('taskQC').value = task.qc_id;
            
            // Populate HW Breakdown
            // Try to find master task to get the breakdown
            if (task.master_task_id) {
                const masterTask = masterTasks.find(mt => mt.id == task.master_task_id);
                if (masterTask) {
                    populateTaskHWBreakdown(masterTask);
                } else {
                    // Fallback if master task not found in list, maybe fetch it?
                    // For now, just set total manhour
                    document.getElementById('taskManhour').value = task.manhour;
                }
            } else {
                 document.getElementById('taskManhour').value = task.manhour;
            }

            document.getElementById('taskStatus').value = task.status;
            document.getElementById('taskStartDate').value = task.start_date ? task.start_date.replace(' ', 'T').substring(0, 16) : '';
            document.getElementById('taskEndDate').value = task.end_date ? task.end_date.replace(' ', 'T').substring(0, 16) : '';
            document.getElementById('taskRevisionNotes').value = task.revision_notes || '';
            document.getElementById('deleteBtn').style.display = 'block';
            
            document.getElementById('taskModal').classList.add('active');
        }

        function closeTaskModal() {
            document.getElementById('taskModal').classList.remove('active');
        }

        function reloadAllTables() {
            Object.keys(programmerStates).forEach(id => {
                loadTasksForProgrammer(id, programmerStates[id].page || 1);
            });
        }

        async function saveTask() {
            const taskId = document.getElementById('taskId').value;
            const taskData = {
                master_task_id: document.getElementById('taskMasterTask').value,
                title: document.getElementById('taskTitle').value,
                description: document.getElementById('taskDescription').value,
                programmer_id: document.getElementById('taskProgrammer').value,
                qc_id: document.getElementById('taskQC').value,
                manhour: document.getElementById('taskManhour').value,
                status: document.getElementById('taskStatus').value,
                start_date: document.getElementById('taskStartDate').value.replace('T', ' '),
                end_date: document.getElementById('taskEndDate').value.replace('T', ' '),
                revision_notes: document.getElementById('taskRevisionNotes').value
            };

            try {
                let response;
                if (taskId) {
                    response = await fetch(`/api/tasks/${taskId}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(taskData)
                    });
                } else {
                    response = await fetch('/api/tasks', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(taskData)
                    });
                }

                const result = await response.json();
                if (result.status === 'success') {
                    alert(taskId ? 'Task updated successfully!' : 'Task created successfully!');
                    closeTaskModal();
                    reloadAllTables();
                } else {
                    alert('Error: ' + (result.message || 'Failed to save task'));
                }
            } catch (error) {
                console.error('Save task failed:', error);
                alert('Failed to save task');
            }
        }

        function confirmDelete(taskId) {
            if (confirm('Are you sure you want to delete this task?')) {
                deleteTaskById(taskId);
            }
        }

        async function deleteTask() {
            const taskId = document.getElementById('taskId').value;
            if (confirm('Are you sure you want to delete this task?')) {
                deleteTaskById(taskId);
            }
        }

        async function deleteTaskById(taskId) {
            try {
                const response = await fetch(`/api/tasks/${taskId}`, {
                    method: 'DELETE'
                });

                const result = await response.json();
                if (result.status === 'success') {
                    alert('Task deleted successfully!');
                    closeTaskModal();
                    reloadAllTables();
                } else {
                    alert('Error: ' + (result.message || 'Failed to delete task'));
                }
            } catch (error) {
                console.error('Delete task failed:', error);
                alert('Failed to delete task');
            }
        }

        // Master Tasks Functions
        async function openMasterTasksModal() {
            document.getElementById('masterTasksModal').style.display = 'flex';
            await loadMasterTasks();
        }

        function closeMasterTasksModal() {
            document.getElementById('masterTasksModal').style.display = 'none';
        }

        async function loadMasterTasks() {
            await loadMasterTasksData();
            renderMasterTasks();
        }

        async function loadMasterTasksData() {
            try {
                const response = await fetch('/api/master-tasks?active_only=false&hierarchical=false');
                const data = await response.json();
                
                if (data && Array.isArray(data.data)) {
                    masterTasks = data.data;
                } else if (data && Array.isArray(data)) {
                    masterTasks = data;
                } else {
                    console.warn('Master tasks API response is not an array:', data);
                    masterTasks = [];
                }
            } catch (error) {
                console.error('Failed to load master tasks:', error);
                masterTasks = [];
            }
        }

        function populateMasterTaskSelect() {
            const select = document.getElementById('taskMasterTask');
            const currentValue = select.value;
            select.innerHTML = '<option value="">Select Master Task (Optional for Admin)</option>';
            
            masterTasks.forEach(t => {
                // Show active tasks, or the currently selected one even if inactive
                if (t.is_active || t.id == currentValue) {
                    const option = document.createElement('option');
                    option.value = t.id;
                    option.textContent = (t.task_code ? t.task_code + ' - ' : '') + t.title;
                    select.appendChild(option);
                }
            });
            
            if (currentValue) {
                select.value = currentValue;
            }
        }

        function onMasterTaskChange() {
            const masterTaskId = document.getElementById('taskMasterTask').value;
            if (!masterTaskId) return;
            
            const task = masterTasks.find(t => t.id == masterTaskId);
            if (task) {
                document.getElementById('taskTitle').value = task.title;
                document.getElementById('taskDescription').value = task.description || '';
                document.getElementById('taskManhour').value = task.default_manhour || task.estimated_manhour || 0;
            }
        }

        function renderMasterTasks() {
            const container = document.getElementById('masterTasksTableBody');
            const searchTerm = document.getElementById('searchMasterTask') ? document.getElementById('searchMasterTask').value.toLowerCase() : '';
            
            let filteredTasks = masterTasks;

            if (searchTerm) {
                filteredTasks = masterTasks.filter(task => 
                    (task.title && task.title.toLowerCase().includes(searchTerm)) ||
                    (task.task_code && task.task_code.toLowerCase().includes(searchTerm)) ||
                    (task.name && task.name.toLowerCase().includes(searchTerm))
                );
            }
            
            if (!Array.isArray(filteredTasks) || filteredTasks.length === 0) {
                container.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px; color: #666;">No master tasks found matching your search.</td></tr>';
                return;
            }

            let html = '';
            
            filteredTasks.forEach(task => {
                const totalManhour = parseFloat(task.default_manhour || task.estimated_manhour || 0);
                const hw_ui = parseFloat(task.hw_ui || 0);
                const hw_ux = parseFloat(task.hw_ux || 0);
                const hw_api = parseFloat(task.hw_api || 0);
                const hw_multi = parseFloat(task.hw_multibahasa || 0);
                
                const statusBadge = task.is_active ? 
                    '<span class="status-badge active">Active</span>' : 
                    '<span class="status-badge inactive">Inactive</span>';
                
                html += `
                    <tr>
                        <td>
                            <div style="font-weight: 500; color: #333;">${task.title || task.name}</div>
                            <div style="font-size: 11px; color: #888; margin-top: 2px;">${task.task_code || '-'}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #667eea;">${totalManhour} minutes</div>
                            <div style="font-size: 11px; color: #666; margin-top: 2px;">
                                <span title="UI">UI: ${hw_ui}</span> <span style="color:#ccc">|</span> 
                                <span title="UX">UX: ${hw_ux}</span> <span style="color:#ccc">|</span> 
                                <span title="API">API: ${hw_api}</span> <span style="color:#ccc">|</span> 
                                <span title="Multi">Multi: ${hw_multi}</span>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 12px; font-weight: 500;">
                                ${task.usage_count || 0} <span style="color: #888; font-weight: 400;">times</span>
                            </div>
                        </td>
                        <td>${statusBadge}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn" onclick="editMasterTask(${task.id})" title="Edit">
                                    <svg class="icon-sm" viewBox="0 0 24 24" fill="currentColor" style="color: #667eea;">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                    </svg>
                                </button>
                                <button class="action-btn" onclick="confirmDeleteMasterTask(${task.id})" title="Delete">
                                    <svg class="icon-sm" viewBox="0 0 24 24" fill="currentColor" style="color: #dc2626;">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }

        function filterMasterTasks() {
            renderMasterTasks();
        }

        // Initialize assignment section
        function initializeAssignmentSection() {
            masterTaskAssignments = [];
            assignmentRowCount = 0;
            document.getElementById('assignmentGrid').innerHTML = '';
        }

        // Add assignment row
        function addAssignmentRow(programmerId = null, qcId = null) {
            assignmentRowCount++;
            const rowId = `assignment_${assignmentRowCount}`;
            
            const assignmentGrid = document.getElementById('assignmentGrid');
            const row = document.createElement('div');
            row.className = 'assignment-row';
            row.id = rowId;
            
            // Build programmer options
            let programmerOptions = '<option value="">Select Programmer</option>';
            programmers.forEach(p => {
                programmerOptions += `<option value="${p.id}" ${p.id == programmerId ? 'selected' : ''}>${p.name}</option>`;
            });
            
            // Build QC options
            let qcOptions = '<option value="">Select QC</option>';
            qcPersonnel.forEach(q => {
                qcOptions += `<option value="${q.id}" ${q.id == qcId ? 'selected' : ''}>${q.name}</option>`;
            });
            
            row.innerHTML = `
                <select class="assignment-select" id="prog_${rowId}" onchange="updateAssignment('${rowId}')">
                    ${programmerOptions}
                </select>
                <select class="assignment-select" id="qc_${rowId}" onchange="updateAssignment('${rowId}')">
                    ${qcOptions}
                </select>
                <button type="button" class="remove-assignment-btn" onclick="removeAssignmentRow('${rowId}')">
                    Remove
                </button>
            `;
            
            assignmentGrid.appendChild(row);
            
            // Update assignments array
            if (programmerId && qcId) {
                masterTaskAssignments.push({
                    rowId: rowId,
                    programmer_id: programmerId,
                    qc_id: qcId
                });
            }
        }

        // Remove assignment row
        function removeAssignmentRow(rowId) {
            const row = document.getElementById(rowId);
            if (row) {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(() => {
                    row.remove();
                    // Remove from assignments array
                    masterTaskAssignments = masterTaskAssignments.filter(a => a.rowId !== rowId);
                }, 300);
            }
        }

        // Update assignment when select changes
        function updateAssignment(rowId) {
            const progSelect = document.getElementById(`prog_${rowId}`);
            const qcSelect = document.getElementById(`qc_${rowId}`);
            
            const programmerId = parseInt(progSelect.value);
            const qcId = parseInt(qcSelect.value);
            
            // Update or add to assignments array
            const existingIndex = masterTaskAssignments.findIndex(a => a.rowId === rowId);
            
            if (programmerId && qcId) {
                const assignment = {
                    rowId: rowId,
                    programmer_id: programmerId,
                    qc_id: qcId
                };
                
                if (existingIndex > -1) {
                    masterTaskAssignments[existingIndex] = assignment;
                } else {
                    masterTaskAssignments.push(assignment);
                }
            } else if (existingIndex > -1) {
                // Remove if either is empty
                masterTaskAssignments.splice(existingIndex, 1);
            }
        }

        function openMasterTaskForm(masterTaskId = null) {
            document.getElementById('masterTaskForm').reset();
            initializeAssignmentSection();
            
            // Populate parent dropdown
            populateParentDropdown(masterTaskId);
            
            if (masterTaskId) {
                // Edit mode
                const task = masterTasks.find(t => t.id == masterTaskId);
                if (task) {
                    document.getElementById('masterTaskFormTitle').textContent = 'Edit Master Task';
                    document.getElementById('masterTaskCode').value = task.task_code || '';
                    document.getElementById('masterTaskTitle').value = task.title || task.name || '';
                    document.getElementById('masterTaskDescription').value = task.description || '';
                    document.getElementById('masterTaskSortOrder').value = task.sort_order || 0;
                    document.getElementById('masterTaskActive').checked = task.is_active == 1;
                    
                    // Set parent if exists
                    if (task.parent_id) {
                        document.getElementById('masterTaskParent').value = task.parent_id;
                    }
                    
                    // HW values
                    document.getElementById('masterTaskHwUI').value = task.hw_ui || 0;
                    document.getElementById('masterTaskHwUX').value = task.hw_ux || 0;
                    document.getElementById('masterTaskHwAPI').value = task.hw_api || 0;
                    document.getElementById('masterTaskHwMultibahasa').value = task.hw_multibahasa || 0;
                    
                    calculateTotalManhour();
                    
                    // Load assignments
                    loadMasterTaskAssignments(masterTaskId);
                    
                    // Store ID for save
                    document.getElementById('masterTaskForm').dataset.id = masterTaskId;
                    document.getElementById('deleteMasterTaskBtn').style.display = 'block';
                }
            } else {
                // Create mode
                document.getElementById('masterTaskFormTitle').textContent = 'Add Master Task';
                document.getElementById('masterTaskForm').dataset.id = '';
                document.getElementById('deleteMasterTaskBtn').style.display = 'none';
                calculateTotalManhour();
            }
            
            document.getElementById('masterTaskFormModal').style.display = 'flex';
        }

        function populateParentDropdown(excludeId = null) {
            const parentSelect = document.getElementById('masterTaskParent');
            parentSelect.innerHTML = '<option value="">No Parent (Main Task)</option>';
            
            // Filter for potential parents (level 1 tasks or those without parent)
            const parents = masterTasks.filter(t => 
                (!t.parent_id || t.task_level == 1) && 
                t.id != excludeId
            );
            
            parents.forEach(p => {
                const option = document.createElement('option');
                option.value = p.id;
                option.textContent = `${p.task_code || ''} - ${p.title || p.name}`;
                parentSelect.appendChild(option);
            });
        }

        function closeMasterTaskForm() {
            document.getElementById('masterTaskFormModal').style.display = 'none';
        }

        // Load existing assignments for master task
        async function loadMasterTaskAssignments(masterTaskId) {
            try {
                const response = await fetch(`/api/master-task-assignments?master_task_id=${masterTaskId}`);
                
                if (response.ok) {
                    const assignments = await response.json();
                    document.getElementById('assignmentGrid').innerHTML = '';
                    
                    // Handle both array formats (direct array or wrapped in data)
                    const assignmentsList = Array.isArray(assignments) ? assignments : (assignments.data || []);
                    
                    assignmentsList.forEach(assignment => {
                        addAssignmentRow(assignment.programmer_id, assignment.qc_id);
                    });
                }
            } catch (error) {
                console.error('Error loading master task assignments:', error);
            }
        }

        function calculateTotalManhour() {
            const ui = parseFloat(document.getElementById('masterTaskHwUI').value) || 0;
            const ux = parseFloat(document.getElementById('masterTaskHwUX').value) || 0;
            const api = parseFloat(document.getElementById('masterTaskHwAPI').value) || 0;
            const multi = parseFloat(document.getElementById('masterTaskHwMultibahasa').value) || 0;
            
            const total = ui + ux + api + multi;
            
            document.getElementById('totalManhourDisplay').textContent = total.toFixed(0) + ' minutes';
            
            // Update breakdown display
            const totalSafe = total || 1; // Avoid division by zero
            const uiPct = Math.round((ui / totalSafe) * 100);
            const uxPct = Math.round((ux / totalSafe) * 100);
            const apiPct = Math.round((api / totalSafe) * 100);
            const multiPct = Math.round((multi / totalSafe) * 100);
            
            document.getElementById('hwBreakdownDisplay').textContent = 
                `UI: ${ui}m (${uiPct}%) | UX: ${ux}m (${uxPct}%) | API: ${api}m (${apiPct}%) | Multi: ${multi}m (${multiPct}%)`;
        }

        async function saveMasterTask(event) {
            event.preventDefault();
            
            const id = document.getElementById('masterTaskForm').dataset.id;
            
            const formData = {
                task_code: document.getElementById('masterTaskCode').value || null,
                title: document.getElementById('masterTaskTitle').value,
                hw_ui: parseFloat(document.getElementById('masterTaskHwUI').value) || 0,
                hw_ux: parseFloat(document.getElementById('masterTaskHwUX').value) || 0,
                hw_api: parseFloat(document.getElementById('masterTaskHwAPI').value) || 0,
                hw_multibahasa: parseFloat(document.getElementById('masterTaskHwMultibahasa').value) || 0,
                parent_id: document.getElementById('masterTaskParent').value || null,
                sort_order: parseInt(document.getElementById('masterTaskSortOrder').value) || 0,
                is_active: document.getElementById('masterTaskActive').checked,
                description: document.getElementById('masterTaskDescription').value,
                // Add assignments to form data
                assignments: masterTaskAssignments.map(a => ({
                    programmer_id: a.programmer_id,
                    qc_id: a.qc_id
                }))
            };
            
            // Validate total manhour
            const totalManhour = formData.hw_ui + formData.hw_ux + formData.hw_api + formData.hw_multibahasa;
            if (totalManhour === 0) {
                alert('Total manhour cannot be 0. Please set at least one HW value.');
                return;
            }
            
            try {
                const url = id ? `/api/master-tasks/${id}` : '/api/master-tasks';
                const method = id ? 'PUT' : 'POST';
                
                // If editing, add ID to body
                if (id) {
                    formData.id = id;
                }
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (response.ok || result.status === 'success') {
                    alert(id ? 'Master task updated successfully!' : 'Master task created successfully!');
                    closeMasterTaskForm();
                    await loadMasterTasks();
                } else {
                    throw new Error(result.message || 'Failed to save master task');
                }
            } catch (error) {
                console.error('Error saving master task:', error);
                alert('Failed to save master task: ' + error.message);
            }
        }

        function confirmDeleteMasterTask(id) {
            if (confirm('Are you sure you want to delete this master task?')) {
                deleteMasterTaskById(id);
            }
        }

        async function deleteMasterTask() {
            const id = document.getElementById('masterTaskForm').dataset.id;
            if (id && confirm('Are you sure you want to delete this master task?')) {
                await deleteMasterTaskById(id);
                closeMasterTaskForm();
            }
        }

        async function deleteMasterTaskById(id) {
            try {
                const response = await fetch(`/api/master-tasks/${id}`, {
                    method: 'DELETE'
                });

                const result = await response.json();
                if (response.ok || result.status === 'success') {
                    alert('Master task deleted successfully!');
                    await loadMasterTasks();
                } else {
                    alert('Error: ' + (result.message || 'Failed to delete master task'));
                }
            } catch (error) {
                console.error('Delete master task failed:', error);
                alert('Failed to delete master task');
            }
        }

        // Upload Functions
        function openUploadModal() {
            document.getElementById('uploadModal').style.display = 'flex';
            document.getElementById('uploadResult').style.display = 'none';
            document.getElementById('uploadProgress').style.display = 'none';
            document.getElementById('selectedFileDisplay').style.display = 'none';
            document.getElementById('uploadBtn').disabled = true;
            document.getElementById('fileInput').value = '';
            selectedFile = null;
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
        }

        function triggerFileInput() {
            document.getElementById('fileInput').click();
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                selectedFile = file;
                const display = document.getElementById('selectedFileDisplay');
                display.innerHTML = `
                    <div class="selected-file">
                        <svg class="file-icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                        <div class="file-info">
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${(file.size / 1024).toFixed(2)} KB</div>
                        </div>
                        <button class="file-remove" onclick="removeSelectedFile(event)">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                            </svg>
                        </button>
                    </div>
                `;
                display.style.display = 'block';
                document.getElementById('uploadBtn').disabled = false;
                document.getElementById('uploadDropZone').style.display = 'none';
            }
        }

        function removeSelectedFile(event) {
            event.stopPropagation();
            selectedFile = null;
            document.getElementById('fileInput').value = '';
            document.getElementById('selectedFileDisplay').style.display = 'none';
            document.getElementById('uploadDropZone').style.display = 'block';
            document.getElementById('uploadBtn').disabled = true;
        }

        async function uploadFile() {
            if (!selectedFile) return;

            const formData = new FormData();
            formData.append('excelFile', selectedFile);

            document.getElementById('uploadProgress').style.display = 'block';
            document.getElementById('uploadBtn').disabled = true;
            document.getElementById('progressFill').style.width = '0%';
            
            // Simulate progress
            let progress = 0;
            const interval = setInterval(() => {
                progress += 5;
                if (progress > 90) clearInterval(interval);
                document.getElementById('progressFill').style.width = progress + '%';
            }, 100);

            try {
                const response = await fetch('/api/upload-master-tasks', {
                    method: 'POST',
                    body: formData
                });

                clearInterval(interval);
                document.getElementById('progressFill').style.width = '100%';

                const result = await response.json();
                const resultDiv = document.getElementById('uploadResult');
                
                if (response.ok || result.status === 'success') {
                    resultDiv.className = 'upload-result success';
                    resultDiv.innerHTML = `
                        <strong>Success!</strong><br>
                        ${result.message || 'File uploaded successfully.'}
                    `;
                    setTimeout(() => {
                        closeUploadModal();
                        loadMasterTasks();
                    }, 2000);
                } else {
                    resultDiv.className = 'upload-result error';
                    resultDiv.innerHTML = `
                        <strong>Error!</strong><br>
                        ${result.message || 'Failed to upload file.'}
                    `;
                }
                resultDiv.style.display = 'block';
            } catch (error) {
                clearInterval(interval);
                console.error('Upload failed:', error);
                const resultDiv = document.getElementById('uploadResult');
                resultDiv.className = 'upload-result error';
                resultDiv.innerHTML = `<strong>Error!</strong><br>Failed to upload file: ${error.message}`;
                resultDiv.style.display = 'block';
            } finally {
                document.getElementById('uploadBtn').disabled = false;
            }
        }

        function downloadTemplate() {
            window.location.href = '/api/master-tasks/template';
        }

        function editMasterTask(id) {
            openMasterTaskForm(id);
        }

        function openPlanAlokasiModal() {
            alert('Plan Alokasi feature - akan dibuka di halaman terpisah atau modal baru');
        }

        function openAssignmentsModal() {
            alert('Assignments feature - akan dibuka di halaman terpisah atau modal baru');
        }

        // Admin Dashboard Functions
        async function openAdminDashboard() {
            document.getElementById('adminDashboardModal').style.display = 'flex';
            await loadAdminDashboardData();
        }

        function closeAdminDashboard() {
            document.getElementById('adminDashboardModal').style.display = 'none';
        }

        async function loadAdminDashboardData() {
            try {
                const response = await fetch('/api/admin-dashboard?period=month');
                const result = await response.json();
                
                if (result.status === 'success' && result.data) {
                    const data = result.data;
                    
                    // Update Statistics
                    document.getElementById('dashTotalTasks').textContent = data.statistics.totalTasks || 0;
                    document.getElementById('dashInProgress').textContent = data.statistics.inProgress || 0;
                    document.getElementById('dashDelayed').textContent = data.statistics.delayed || 0;
                    document.getElementById('dashCompleted').textContent = data.statistics.completedThisMonth || 0;
                    
                    // Update Programmers Table
                    const table = document.getElementById('dashProgrammersTable');
                    const thead = table.querySelector('thead');
                    const tbody = table.querySelector('tbody');
                    
                    // Update Header
                    thead.innerHTML = `
                        <tr>
                            <th rowspan="2" style="vertical-align: middle;">Programmer</th>
                            <th colspan="2" style="text-align: center; background: #e3f2fd; color: #1565c0;">On Process</th>
                            <th colspan="2" style="text-align: center; background: #ffebee; color: #c62828;">Delayed</th>
                            <th colspan="2" style="text-align: center; background: #e8f5e9; color: #2e7d32;">Completed</th>
                            <th colspan="2" style="text-align: center; background: #f5f5f5; color: #616161;">Total</th>
                            <th rowspan="2" style="vertical-align: middle;">Status</th>
                        </tr>
                        <tr>
                            <th style="font-size: 11px; text-align: center; background: #e3f2fd;">Task</th>
                            <th style="font-size: 11px; text-align: center; background: #e3f2fd;">Hour</th>
                            
                            <th style="font-size: 11px; text-align: center; background: #ffebee;">Task</th>
                            <th style="font-size: 11px; text-align: center; background: #ffebee;">Hour</th>
                            
                            <th style="font-size: 11px; text-align: center; background: #e8f5e9;">Task</th>
                            <th style="font-size: 11px; text-align: center; background: #e8f5e9;">Hour</th>
                            
                            <th style="font-size: 11px; text-align: center; background: #f5f5f5;">Task</th>
                            <th style="font-size: 11px; text-align: center; background: #f5f5f5;">Hour</th>
                        </tr>
                    `;

                    // Populate Programmers Table
                    tbody.innerHTML = '';
                    
                    if (data.programmers && data.programmers.length > 0) {
                        data.programmers.forEach(prog => {
                            // Calculate status badge
                            let statusBadge = '';
                            if (prog.metrics.delayed_count > 0) {
                                statusBadge = '<span class="status-badge status-MUST_REVISED">Delayed Items</span>';
                            } else if (prog.metrics.on_process_count > 0) {
                                statusBadge = '<span class="status-badge status-ON_PROG_UI">On Process</span>';
                            } else {
                                statusBadge = '<span class="status-badge status-DONE_QC">On Track</span>';
                            }

                            const row = `
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;">${prog.name}</div>
                                        <div style="font-size: 12px; color: #666;">${prog.email || '-'}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">${prog.metrics.on_process_count} Tasks</div>
                                        <div style="font-size: 12px; color: #666;">${prog.metrics.on_process_hours}h</div>
                                    </td>
                                    <td>
                                        <div style="color: #d50000; font-weight: 600;">${prog.metrics.delayed_count} Delayed</div>
                                        <div style="font-size: 12px; color: #666;">${prog.metrics.delayed_hours}h</div>
                                    </td>
                                    <td>
                                        <div style="color: #33b679; font-weight: 600;">${prog.metrics.completed_count} Done</div>
                                        <div style="font-size: 12px; color: #666;">${prog.metrics.completed_hours}h</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">${prog.metrics.total_count} Tasks</div>
                                        <div style="font-size: 12px; color: #666;">${prog.metrics.total_hours}h Total</div>
                                    </td>
                                    <td>${statusBadge}</td>
                                </tr>
                            `;
                            tbody.insertAdjacentHTML('beforeend', row);
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px;">No programmer data available</td></tr>';
                    }
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }

        // User Management Functions
        let users = [];

        function openUsersModal() {
            document.getElementById('usersListModal').classList.add('active');
            loadUsers();
        }

        function closeUsersModal() {
            document.getElementById('usersListModal').classList.remove('active');
        }

        async function loadUsers() {
            try {
                const response = await fetch('/api/users');
                const result = await response.json();
                
                if (result.status === 'success') {
                    users = result.data;
                    renderUsers(users);
                }
            } catch (error) {
                console.error('Error loading users:', error);
                alert('Failed to load users');
            }
        }

        function renderUsers(usersData) {
            const tbody = document.querySelector('#usersTable tbody');
            tbody.innerHTML = '';
            
            usersData.forEach(user => {
                const lastLogin = user.last_login ? new Date(user.last_login).toLocaleString() : '-';
                const row = `
                    <tr>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td><span class="status-badge" style="background: #e0e0e0; color: #333;">${user.role}</span></td>
                        <td>${lastLogin}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="openUserForm(${user.id})">Edit</button>
                                <button class="btn-delete" onclick="confirmDeleteUser(${user.id})">Delete</button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        }

        function openUserForm(userId = null) {
            const form = document.getElementById('userForm');
            form.reset();
            document.getElementById('userId').value = '';
            document.getElementById('deleteUserBtn').style.display = 'none';
            document.getElementById('passwordHint').style.display = 'inline';
            
            if (userId) {
                // Ensure type match for comparison
                const user = users.find(u => u.id == userId);
                if (user) {
                    document.getElementById('userFormTitle').textContent = 'Edit User';
                    document.getElementById('userId').value = user.id;
                    document.getElementById('userNameInput').value = user.name;
                    document.getElementById('userEmailInput').value = user.email;
                    document.getElementById('userRoleInput').value = user.role;
                    document.getElementById('passwordHint').textContent = '(Leave empty to keep current)';
                    document.getElementById('deleteUserBtn').style.display = 'block';
                }
            } else {
                document.getElementById('userFormTitle').textContent = 'Add New User';
                document.getElementById('passwordHint').textContent = '(Required for new users)';
            }
            
            document.getElementById('userFormModal').classList.add('active');
        }

        function closeUserForm() {
            document.getElementById('userFormModal').classList.remove('active');
        }

        async function saveUser(event) {
            event.preventDefault();
            
            const userId = document.getElementById('userId').value;
            const name = document.getElementById('userNameInput').value;
            const email = document.getElementById('userEmailInput').value;
            const role = document.getElementById('userRoleInput').value;
            const password = document.getElementById('userPasswordInput').value;
            
            const payload = { name, email, role };
            if (password) payload.password = password;
            
            const url = userId ? `/api/users/${userId}` : '/api/users';
            const method = userId ? 'PUT' : 'POST';
            
            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    closeUserForm();
                    loadUsers();
                    alert(result.data.message);
                } else {
                    alert(result.message || 'Operation failed');
                }
            } catch (error) {
                console.error('Error saving user:', error);
                alert('An error occurred while saving user');
            }
        }

        async function confirmDeleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                try {
                    const response = await fetch(`/api/users/${userId}`, {
                        method: 'DELETE'
                    });
                    
                    const result = await response.json();
                    
                    if (result.status === 'success') {
                        loadUsers();
                        alert(result.data.message);
                    } else {
                        alert(result.message || 'Failed to delete user');
                    }
                } catch (error) {
                    console.error('Error deleting user:', error);
                    alert('An error occurred while deleting user');
                }
            }
        }

        function deleteUser() {
            const userId = document.getElementById('userId').value;
            if (userId) {
                confirmDeleteUser(userId);
                closeUserForm();
            }
        }

        // Master Task Tab Switching
        function switchMasterTaskTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.style.display = 'none';
            });

            // Remove active class from all buttons
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => {
                btn.style.background = '#e0e0e0';
                btn.style.color = '#666';
                btn.classList.remove('active');
            });

            // Show selected tab
            const selectedTab = document.getElementById(`tab-${tabName}`);
            if (selectedTab) {
                selectedTab.style.display = 'block';
            }

            // Highlight active button
            event.target.style.background = '#667eea';
            event.target.style.color = 'white';
            event.target.classList.add('active');
        }


        // Calculate Total Manhour
        function calculateTotalManhour() {
            const hwUI = parseFloat(document.getElementById('masterTaskHwUI').value) || 0;
            const hwUX = parseFloat(document.getElementById('masterTaskHwUX').value) || 0;
            const hwAPI = parseFloat(document.getElementById('masterTaskHwAPI').value) || 0;
            const hwMultibahasa = parseFloat(document.getElementById('masterTaskHwMultibahasa').value) || 0;

            const total = hwUI + hwUX + hwAPI + hwMultibahasa;

            document.getElementById('totalManhourDisplay').textContent = total.toFixed(0) + ' minutes';

            // Calculate percentages
            if (total > 0) {
                const uiPct = ((hwUI / total) * 100).toFixed(0);
                const uxPct = ((hwUX / total) * 100).toFixed(0);
                const apiPct = ((hwAPI / total) * 100).toFixed(0);
                const multiPct = ((hwMultibahasa / total) * 100).toFixed(0);

                document.getElementById('hwBreakdownDisplay').textContent = 
                    `UI: ${hwUI}m (${uiPct}%) | UX: ${hwUX}m (${uxPct}%) | API: ${hwAPI}m (${apiPct}%) | Multibahasa: ${hwMultibahasa}m (${multiPct}%)`;
            } else {
                document.getElementById('hwBreakdownDisplay').textContent = 
                    'UI: 0m (0%) | UX: 0m (0%) | API: 0m (0%) | Multibahasa: 0m (0%)';
            }
        }

        // Handle Master Task Change
        async function onMasterTaskChange() {
            const masterTaskId = document.getElementById('taskMasterTask').value;
            if (!masterTaskId) return;

            try {
                // Fetch master task details
                // Note: We might need to fetch from the list if we already have it, or make an API call
                // For now, let's try to find it in the global masterTasks array if it exists
                let masterTask = null;
                if (typeof masterTasks !== 'undefined') {
                    masterTask = masterTasks.find(t => t.id == masterTaskId);
                }

                // If not found in local array, fetch from API
                if (!masterTask) {
                    const response = await fetch(`/api/master-tasks/${masterTaskId}`);
                    const result = await response.json();
                    if (result.status === 'success') {
                        masterTask = result.data;
                    }
                }

                if (masterTask) {
                    // Populate fields
                    document.getElementById('taskTitle').value = masterTask.title || '';
                    document.getElementById('taskDescription').value = masterTask.description || '';
                    
                    // Populate HW Breakdown
                    populateTaskHWBreakdown(masterTask);
                }
            } catch (error) {
                console.error('Error fetching master task details:', error);
            }
        }

        // Calculate Total Manhour for Task Form
        function calculateTaskTotalManhour() {
            const hwUIOpAI = parseFloat(document.getElementById('taskHwUIOpAI').value) || 0;
            const hwUI = parseFloat(document.getElementById('taskHwUI').value) || 0;
            const hwUX = parseFloat(document.getElementById('taskHwUX').value) || 0;
            const hwAPI = parseFloat(document.getElementById('taskHwAPI').value) || 0;
            const hwIntegrasiModul = parseFloat(document.getElementById('taskHwIntegrasiModul').value) || 0;
            
            const total = hwUIOpAI + hwUI + hwUX + hwAPI + hwIntegrasiModul;
            
            document.getElementById('taskManhour').value = total;
        }

        // Populate HW Breakdown fields from data
        function populateTaskHWBreakdown(data) {
            // Set individual HW fields
            document.getElementById('taskHwUIOpAI').value = data.hw_ui_opai || 0;
            document.getElementById('taskHwUI').value = data.hw_ui || 0;
            document.getElementById('taskHwUX').value = data.hw_ux || 0;
            document.getElementById('taskHwAPI').value = data.hw_api || 0;
            document.getElementById('taskHwIntegrasiModul').value = data.hw_integrasi_modul || 0;
            
            // Calculate total
            calculateTaskTotalManhour();
        }

        // ==========================================
        // BULK CREATE FUNCTIONALITY
        // ==========================================
        
        let bulkRowCount = 0;

        // Cache for dropdown options to improve performance
        let cachedMasterTaskOptions = '';
        let cachedProgrammerOptions = '';
        let cachedQcOptions = '';

        async function openBulkCreateModal() {
            // Ensure master tasks are loaded
            if (masterTasks.length === 0) {
                await loadMasterTasksData();
            }
            
            // Build options cache ONCE
            buildDropdownCache();

            // Clear table if empty
            const tbody = document.getElementById('bulkTableBody');
            if (tbody.children.length === 0) {
                addBulkRow();
            }
            
            document.getElementById('bulkCreateModal').style.display = 'flex';
        }

        function buildDropdownCache() {
            // Master Tasks
            cachedMasterTaskOptions = '<option value="">Select Master Task</option>';
            if (Array.isArray(masterTasks)) {
                masterTasks.forEach(t => {
                    if (t.is_active) {
                        // Escape title
                        const titleSafe = (t.title || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        const codeSafe = t.task_code ? (t.task_code + ' - ') : '';
                        cachedMasterTaskOptions += `<option value="${t.id}">${codeSafe}${titleSafe}</option>`;
                    }
                });
            }

            // Programmers
            cachedProgrammerOptions = '<option value="">Select Programmer</option>';
            if (typeof programmers !== 'undefined' && Array.isArray(programmers)) {
                programmers.forEach(p => {
                    cachedProgrammerOptions += `<option value="${p.id}">${p.name}</option>`;
                });
            }

            // QC
            cachedQcOptions = '<option value="">Select QC</option>';
            if (typeof qcPersonnel !== 'undefined' && Array.isArray(qcPersonnel)) {
                qcPersonnel.forEach(q => {
                    cachedQcOptions += `<option value="${q.id}">${q.name}</option>`;
                });
            }
        }

        function closeBulkCreateModal() {
            document.getElementById('bulkCreateModal').style.display = 'none';
        }

        function addBulkRows(count) {
            // Use DocumentFragment for batch insertion to minimize reflows
            const fragment = document.createDocumentFragment();
            const tbody = document.getElementById('bulkTableBody');
            
            for (let i = 0; i < count; i++) {
                const row = createBulkRowElement(); // New helper function
                fragment.appendChild(row);
            }
            
            tbody.appendChild(fragment);
            updateBulkRowCount();
        }

        function addBulkRow(prefillData = null) {
            try {
                const tbody = document.getElementById('bulkTableBody');
                if (!tbody) return;

                const row = createBulkRowElement(prefillData);
                tbody.appendChild(row);
                updateBulkRowCount();
            } catch (e) {
                console.error('Error in addBulkRow:', e);
            }
        }

        function createBulkRowElement(prefillData = null) {
            bulkRowCount++;
            const row = document.createElement('tr');
            row.id = `bulkRow_${bulkRowCount}`;

            // Prepare values
            const titleVal = prefillData ? (prefillData.title || '') : '';
            const masterIdVal = prefillData ? (prefillData.id || '') : '';
            const hwUiOpaiVal = prefillData ? (prefillData.hw_ui_opai || 0) : 0;
            const hwUiVal = prefillData ? (prefillData.hw_ui || 0) : 0;
            const hwUxVal = prefillData ? (prefillData.hw_ux || 0) : 0;
            const hwApiVal = prefillData ? (prefillData.hw_api || 0) : 0;
            const hwIntegrasiVal = prefillData ? (prefillData.hw_integrasi_modul || 0) : 0;
            const totalVal = prefillData ? (parseFloat(prefillData.default_manhour || prefillData.estimated_manhour || 0)) : 0;

            // OPTIMIZATION: Lazy Render Master Task Select
            // If prefillData exists, render simple text instead of heavy select with thousands of options.
            let masterTaskHtml;
            if (prefillData) {
                const codeDisplay = prefillData.task_code ? `${prefillData.task_code} - ` : '';
                masterTaskHtml = `
                    <div class="bulk-master-display" onclick="switchToSelect(this, '${masterIdVal}')" style="cursor: pointer; padding: 6px; border: 1px solid #e2e8f0; border-radius: 4px; background: #fff; font-size: 13px;">
                        <div style="font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${codeDisplay}${titleVal}</div>
                        <div style="font-size: 10px; color: #718096; margin-top: 2px;">Click to change</div>
                    </div>
                    <input type="hidden" class="bulk-master-id" value="${masterIdVal}">
                    <!-- Placeholder for select logic compatibility -->
                    <input type="hidden" class="bulk-master-select" value="${masterIdVal}"> 
                `;
            } else {
                masterTaskHtml = `
                    <select class="form-select bulk-master-select" onchange="onBulkMasterTaskChange(this)" style="width: 100%; font-size: 13px;">
                        ${cachedMasterTaskOptions}
                    </select>
                    <input type="hidden" class="bulk-master-id">
                `;
            }

            // Use cached options strings for others (usually smaller lists)
            row.innerHTML = `
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">${bulkRowCount}</td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; max-width: 250px;">
                    ${masterTaskHtml}
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="text" class="form-input bulk-title" placeholder="Task Title" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-pic-ui-opai" style="width: 100%; font-size: 13px;">
                        ${cachedProgrammerOptions.replace('Select Programmer', 'Select UI OpAI')}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-start-ui-opai" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-end-ui-opai" style="width: 100%; font-size: 13px;">
                </td>

                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-pic-ui" style="width: 100%; font-size: 13px;">
                        ${cachedProgrammerOptions.replace('Select Programmer', 'Select UI')}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-start-ui" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-end-ui" style="width: 100%; font-size: 13px;">
                </td>

                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-pic-ux" style="width: 100%; font-size: 13px;">
                        ${cachedProgrammerOptions.replace('Select Programmer', 'Select UX')}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-start-ux" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-end-ux" style="width: 100%; font-size: 13px;">
                </td>

                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-pic-api" style="width: 100%; font-size: 13px;">
                        ${cachedProgrammerOptions.replace('Select Programmer', 'Select API')}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-start-api" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-end-api" style="width: 100%; font-size: 13px;">
                </td>

                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-pic-integrasi" style="width: 100%; font-size: 13px;">
                        ${cachedProgrammerOptions.replace('Select Programmer', 'Select Integrasi')}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-start-integrasi" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="date" class="form-input bulk-end-integrasi" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-qc" style="width: 100%; font-size: 13px;">
                        ${cachedQcOptions}
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <select class="form-select bulk-status" style="width: 100%; font-size: 13px;">
                        <option value="BELUM_DIKERJAKAN">Belum Dikerjakan</option>
                        <option value="ON_PROG_UI">01. ON PROG UI</option>
                        <option value="PENDING">A. Pending</option>
                    </select>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="datetime-local" class="form-input bulk-start-date" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="datetime-local" class="form-input bulk-end-date" style="width: 100%; font-size: 13px;">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                    <input type="text" class="form-input bulk-total-hw" readonly style="width: 100%; background: #f7fafc; font-size: 13px; text-align: center;">
                    <!-- Hidden HW Fields -->
                    <input type="hidden" class="bulk-hw-ui-opai">
                    <input type="hidden" class="bulk-hw-ui">
                    <input type="hidden" class="bulk-hw-ux">
                    <input type="hidden" class="bulk-hw-api">
                    <input type="hidden" class="bulk-hw-integrasi">
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; text-align: center;">
                    <button class="btn-delete" onclick="removeBulkRow(this)" style="padding: 4px; width: 28px; height: 28px; border-radius: 6px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </td>
            `;

            // Set values efficiently via JS property assignment
            if (!prefillData && masterIdVal) row.querySelector('.bulk-master-select').value = masterIdVal; // Only set if select exists
            
            row.querySelector('.bulk-title').value = titleVal;
            row.querySelector('.bulk-total-hw').value = totalVal;
            row.querySelector('.bulk-hw-ui-opai').value = hwUiOpaiVal;
            row.querySelector('.bulk-hw-ui').value = hwUiVal;
            row.querySelector('.bulk-hw-ux').value = hwUxVal;
            row.querySelector('.bulk-hw-api').value = hwApiVal;
            row.querySelector('.bulk-hw-integrasi').value = hwIntegrasiVal;

            return row;
        }

        // Function to switch from text display to full select dropdown
        function switchToSelect(element, currentId) {
            const parent = element.parentNode;
            
            // Create the select element
            const select = document.createElement('select');
            select.className = 'form-select bulk-master-select';
            select.style.width = '100%';
            select.style.fontSize = '13px';
            select.innerHTML = cachedMasterTaskOptions;
            select.value = currentId;
            select.onchange = function() { onBulkMasterTaskChange(this); };
            
            // Replace the display element with the select
            parent.replaceChild(select, element);
            
            // Focus the select
            select.focus();
        }

        function removeBulkRow(btn) {
            const row = btn.closest('tr');
            row.remove();
            updateBulkRowCount();
            
            // Update row numbers
            const tbody = document.getElementById('bulkTableBody');
            Array.from(tbody.children).forEach((tr, index) => {
                tr.children[0].textContent = index + 1;
            });
        }

        function updateBulkRowCount() {
            const count = document.getElementById('bulkTableBody').children.length;
            document.getElementById('bulkRowCount').textContent = count;
        }

        function onBulkMasterTaskChange(select) {
            const row = select.closest('tr');
            const masterTaskId = select.value;
            
            if (!masterTaskId) return;
            
            const task = masterTasks.find(t => t.id == masterTaskId);
            if (task) {
                // Auto-fill Title
                row.querySelector('.bulk-title').value = task.title;
                row.querySelector('.bulk-master-id').value = task.id;
                
                // Auto-fill HW Values
                row.querySelector('.bulk-hw-ui-opai').value = task.hw_ui_opai || 0;
                row.querySelector('.bulk-hw-ui').value = task.hw_ui || 0;
                row.querySelector('.bulk-hw-ux').value = task.hw_ux || 0;
                row.querySelector('.bulk-hw-api').value = task.hw_api || 0;
                row.querySelector('.bulk-hw-integrasi').value = task.hw_integrasi_modul || 0;
                
                // Calculate Total
                const total = parseFloat(task.default_manhour || task.estimated_manhour || 0);
                row.querySelector('.bulk-total-hw').value = total;
            }
        }

        // ==========================================
        // MASTER TASK SELECTOR LOGIC
        // ==========================================

        function openMasterTaskSelector() {
            document.getElementById('masterTaskSelectorModal').style.display = 'flex';
            document.getElementById('masterTaskSearch').value = '';
            
            // Populate Package Filter
            const packageFilter = document.getElementById('masterTaskPackageFilter');
            const packages = [...new Set(masterTasks.map(t => t.trigger_paket).filter(p => p))].sort();
            
            packageFilter.innerHTML = '<option value="">All Packages</option>';
            packages.forEach(pkg => {
                packageFilter.innerHTML += `<option value="${pkg}">${pkg}</option>`;
            });
            
            renderMasterTaskSelector();
        }

        function closeMasterTaskSelector() {
            document.getElementById('masterTaskSelectorModal').style.display = 'none';
        }

        function renderMasterTaskSelector() {
            const search = document.getElementById('masterTaskSearch').value.toLowerCase();
            const packageVal = document.getElementById('masterTaskPackageFilter').value;
            const tbody = document.getElementById('masterTaskSelectorBody');
            tbody.innerHTML = '';
            
            masterTasks.forEach(t => {
                if (!t.is_active) return;
                
                const code = (t.task_code || '').toLowerCase();
                const title = (t.title || '').toLowerCase();
                const pkg = (t.trigger_paket || '');
                
                // Filter logic
                const matchesSearch = code.includes(search) || title.includes(search);
                const matchesPackage = packageVal === '' || pkg === packageVal;
                
                if (matchesSearch && matchesPackage) {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e2e8f0;">
                            <input type="checkbox" class="master-task-checkbox" value="${t.id}" onchange="updateSelectedCount()">
                        </td>
                        <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">${t.task_code || '-'}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                            <div>${t.title}</div>
                            <div style="font-size: 11px; color: #718096;">${pkg ? '📦 ' + pkg : ''}</div>
                        </td>
                        <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">${parseFloat(t.default_manhour || 0).toFixed(0)}m</td>
                    `;
                    tbody.appendChild(tr);
                }
            });
            updateSelectedCount();
        }

        function toggleSelectAllMasterTasks(source) {
            const checkboxes = document.querySelectorAll('.master-task-checkbox');
            checkboxes.forEach(cb => cb.checked = source.checked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const count = document.querySelectorAll('.master-task-checkbox:checked').length;
            document.getElementById('selectedMasterTaskCount').textContent = count;
        }

        function addSelectedMasterTasks() {
            const checkboxes = document.querySelectorAll('.master-task-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Please select at least one task.');
                return;
            }
            
            checkboxes.forEach(cb => {
                const task = masterTasks.find(t => t.id == cb.value);
                if (task) {
                    addBulkRow(task);
                }
            });
            
            closeMasterTaskSelector();
            
            // Scroll to bottom of bulk table
            const bulkBody = document.getElementById('bulkTableBody');
            bulkBody.lastElementChild.scrollIntoView({ behavior: 'smooth' });
        }

        async function saveBulkTasks() {
            const tbody = document.getElementById('bulkTableBody');
            const rows = Array.from(tbody.children);
            
            if (rows.length === 0) {
                alert('Please add at least one task.');
                return;
            }
            
            const tasks = [];
            let hasError = false;
            let emptyRows = 0;
            
            rows.forEach((row, index) => {
                const masterTaskId = row.querySelector('.bulk-master-id').value || row.querySelector('.bulk-master-select').value;
                const title = row.querySelector('.bulk-title').value;
                
                // Collect PICs
                // Collect PICs and Dates
                const picUiOpai = row.querySelector('.bulk-pic-ui-opai').value;
                const startUiOpai = row.querySelector('.bulk-start-ui-opai').value;
                const endUiOpai = row.querySelector('.bulk-end-ui-opai').value;

                const picUi = row.querySelector('.bulk-pic-ui').value;
                const startUi = row.querySelector('.bulk-start-ui').value;
                const endUi = row.querySelector('.bulk-end-ui').value;

                const picUx = row.querySelector('.bulk-pic-ux').value;
                const startUx = row.querySelector('.bulk-start-ux').value;
                const endUx = row.querySelector('.bulk-end-ux').value;

                const picApi = row.querySelector('.bulk-pic-api').value;
                const startApi = row.querySelector('.bulk-start-api').value;
                const endApi = row.querySelector('.bulk-end-api').value;

                const picIntegrasi = row.querySelector('.bulk-pic-integrasi').value;
                const startIntegrasi = row.querySelector('.bulk-start-integrasi').value;
                const endIntegrasi = row.querySelector('.bulk-end-integrasi').value;

                // Determine Main Programmer (use first available PIC)
                const programmerId = picUi || picApi || picUx || picUiOpai || picIntegrasi;

                const qcId = row.querySelector('.bulk-qc').value;
                const status = row.querySelector('.bulk-status').value;
                const startDate = row.querySelector('.bulk-start-date').value;
                const endDate = row.querySelector('.bulk-end-date').value;
                const totalManhour = row.querySelector('.bulk-total-hw').value;
                
                // Check if row is completely empty (ignore default status)
                if (!masterTaskId && !title && !programmerId && !qcId && !startDate) {
                    emptyRows++;
                    return; // Skip empty row
                }

                // Validation for partially filled rows
                if (!title || !programmerId || !qcId || !startDate) {
                    alert(`Row ${index + 1}: Please fill all required fields (Title, At least one PIC, QC, Start Date) or leave the row completely empty.`);
                    hasError = true;
                    return;
                }
                
                tasks.push({
                    master_task_id: masterTaskId,
                    title: title,
                    programmer_id: programmerId, // Required by backend
                    qc_id: qcId,
                    status: status,
                    start_date: startDate.replace('T', ' '),
                    end_date: endDate ? endDate.replace('T', ' ') : null,
                    manhour: totalManhour,
                    // Include PICs
                    pic_ui_opai: picUiOpai,
                    start_date_ui_opai: startUiOpai || null,
                    end_date_ui_opai: endUiOpai || null,
                    
                    pic_ui: picUi,
                    start_date_ui: startUi || null,
                    end_date_ui: endUi || null,
                    
                    pic_ux: picUx,
                    start_date_ux: startUx || null,
                    end_date_ux: endUx || null,
                    
                    pic_api: picApi,
                    start_date_api: startApi || null,
                    end_date_api: endApi || null,
                    
                    pic_integrasi_modul: picIntegrasi,
                    start_date_integrasi_modul: startIntegrasi || null,
                    end_date_integrasi_modul: endIntegrasi || null,
                    // Include HW breakdown
                    hw_ui_opai: row.querySelector('.bulk-hw-ui-opai').value,
                    hw_ui: row.querySelector('.bulk-hw-ui').value,
                    hw_ux: row.querySelector('.bulk-hw-ux').value,
                    hw_api: row.querySelector('.bulk-hw-api').value,
                    hw_integrasi_modul: row.querySelector('.bulk-hw-integrasi').value
                });
            });
            
            if (hasError) return;
            
            if (tasks.length === 0) {
                alert('No valid tasks to save. Please fill in at least one row.');
                return;
            }
            
            if (!confirm(`Ready to save ${tasks.length} tasks? (${emptyRows} empty rows will be ignored)`)) {
                return;
            }
            
            try {
                const btn = document.getElementById('saveBulkBtn');
                btn.disabled = true;
                btn.textContent = 'Saving...';
                
                const response = await fetch('/api/tasks/bulk-create', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(tasks)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    alert(`Successfully created ${result.data.count} tasks!`);
                    closeBulkCreateModal();
                    // Clear table
                    tbody.innerHTML = '';
                    loadTasks();
                } else {
                    alert('Error: ' + (result.message || 'Failed to create tasks'));
                    if (result.data && result.data.errors) {
                        console.error(result.data.errors);
                        alert('Details: \n' + result.data.errors.join('\n'));
                    }
                }
            } catch (error) {
                console.error('Bulk create failed:', error);
                alert('Failed to create tasks. See console for details.');
            } finally {
                const btn = document.getElementById('saveBulkBtn');
                btn.disabled = false;
                btn.textContent = 'Save Valid Tasks';
            }
        }
    </script>
</body>
</html>