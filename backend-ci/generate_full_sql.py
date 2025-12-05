import openpyxl
from datetime import datetime
import sys
import re

def parse_date(date_str):
    if not date_str or not isinstance(date_str, str):
        return 'NULL'
    try:
        # Format: "(11) - 27 Nov 25"
        parts = date_str.split('-')
        if len(parts) > 1:
            clean_date = parts[-1].strip()
            dt = datetime.strptime(clean_date, '%d %b %y')
            return f"'{dt.strftime('%Y-%m-%d')}'"
        # Try direct format if any
        dt = datetime.strptime(date_str.strip(), '%d %b %y')
        return f"'{dt.strftime('%Y-%m-%d')}'"
    except:
        return 'NULL'
    return 'NULL'

def parse_float(val):
    if val is None:
        return 0.0
    if isinstance(val, (int, float)):
        return float(val)
    try:
        return float(str(val).replace(',', '.'))
    except:
        return 0.0

def escape_sql(val):
    if val is None:
        return ''
    return str(val).replace('\\', '\\\\').replace("'", "''").replace('\n', ' ').replace('\r', '')

def find_col_index(headers, keywords):
    """
    Find index of a column that matches ALL keywords (case-insensitive).
    keywords can be a list of strings.
    """
    for i, h in enumerate(headers):
        if not h: continue
        h_lower = str(h).lower()
        # Normalize spaces
        h_lower = re.sub(r'\s+', ' ', h_lower)
        
        match = True
        for k in keywords:
            if k.lower() not in h_lower:
                match = False
                break
        if match:
            return i
    return None

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    
    # Column mapping using fuzzy search
    indices = {}
    
    # Basic Info
    indices['domestik_inter'] = find_col_index(headers, ['domestik', 'inter'])
    indices['trigger_paket'] = find_col_index(headers, ['trigger paket'])
    indices['dev_team'] = find_col_index(headers, ['dev team'])
    indices['platform'] = find_col_index(headers, ['platf'])
    indices['fitur_utama'] = find_col_index(headers, ['fitur', 'utama'])
    indices['nama_halaman'] = find_col_index(headers, ['nama halaman'])
    indices['kode_ld'] = find_col_index(headers, ['kode ld'])
    indices['note_parent_tipe'] = find_col_index(headers, ['note', 'parent'])
    indices['link_figma'] = find_col_index(headers, ['link', 'figma'])
    indices['description'] = find_col_index(headers, ['deskripsi']) or find_col_index(headers, ['description'])
    
    # HW & Dates
    indices['Title'] = find_col_index(headers, ['nama halaman']) # Use nama halaman as title
    
    indices['HW UI OpAI'] = find_col_index(headers, ['ui', 'hw plan', 'op ai'])
    indices['Date UI OpAI'] = find_col_index(headers, ['ui', 'tgl plan', 'op ai'])
    
    indices['HW UI'] = find_col_index(headers, ['ui', 'hw plan', 'prog'])
    indices['Date UI'] = find_col_index(headers, ['ui', 'tgl plan', 'prog'])
    
    indices['HW UX'] = find_col_index(headers, ['ux', 'hw plan', 'prog'])
    indices['Date UX'] = find_col_index(headers, ['ux', 'tgl plan', 'prog'])
    
    indices['HW API'] = find_col_index(headers, ['api', 'hw plan', 'prog'])
    indices['Date API'] = find_col_index(headers, ['api', 'tgl plan', 'prog'])
    
    indices['HW Integrasi'] = find_col_index(headers, ['integrasi modul', 'hw plan', 'prog'])
    indices['Date Integrasi'] = find_col_index(headers, ['integrasi modul', 'tgl plan', 'prog'])

    sql_statements = []
    sql_statements.append("SET FOREIGN_KEY_CHECKS=0;")
    
    # Ensure schema is correct (MariaDB 10.2.9+)
    # Ensure schema is correct (MariaDB 10.2.9+)
    schema_updates = [
        "SET FOREIGN_KEY_CHECKS=0;",
        "DROP TABLE IF EXISTS task_assignments;",
        "DROP TABLE IF EXISTS task_history;",
        "DROP TABLE IF EXISTS programmer_qc_assignments;",
        "DROP TABLE IF EXISTS master_task_roles;",
        "DROP TABLE IF EXISTS tasks;",
        "DROP TABLE IF EXISTS master_tasks;",
        "DROP TABLE IF EXISTS master_task_assignments;",
        "SET FOREIGN_KEY_CHECKS=1;",

        # Create master_tasks
        """CREATE TABLE master_tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            task_code VARCHAR(50),
            description TEXT,
            default_manhour DECIMAL(5,2) DEFAULT 0,
            hw_ui_opai DECIMAL(5,2) DEFAULT 0,
            hw_ui DECIMAL(5,2) DEFAULT 0,
            hw_ux DECIMAL(5,2) DEFAULT 0,
            hw_api DECIMAL(5,2) DEFAULT 0,
            hw_multibahasa DECIMAL(5,2) DEFAULT 0,
            hw_integrasi_modul DECIMAL(5,2) DEFAULT 0,
            is_active TINYINT(1) DEFAULT 1,
            domestik_inter VARCHAR(50) NULL,
            trigger_paket VARCHAR(100) NULL,
            dev_team VARCHAR(50) NULL,
            platform VARCHAR(50) NULL,
            fitur_utama VARCHAR(255) NULL,
            nama_halaman VARCHAR(255) NULL,
            kode_ld VARCHAR(50) NULL,
            note_parent_tipe VARCHAR(255) NULL,
            link_figma TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;""",

        # Create master_task_roles table
        """CREATE TABLE master_task_roles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            master_task_id INT NOT NULL,
            role VARCHAR(50) NOT NULL,
            default_manhour DECIMAL(5,2) DEFAULT 0,
            default_pic_id INT NULL,
            FOREIGN KEY (master_task_id) REFERENCES master_tasks(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;""",

        # Create tasks
        """CREATE TABLE tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            master_task_id INT NULL,
            title VARCHAR(255),
            programmer_id INT NULL,
            qc_id INT NULL,
            manhour DECIMAL(5,2) DEFAULT 0,
            status VARCHAR(50) DEFAULT 'BELUM_DIKERJAKAN',
            start_date DATE NULL,
            end_date DATE NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (master_task_id) REFERENCES master_tasks(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;""",

        # Create task_assignments
        """CREATE TABLE task_assignments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            task_id INT NOT NULL,
            role VARCHAR(50) NOT NULL,
            user_id INT NOT NULL,
            manhour DECIMAL(5,2) DEFAULT 0,
            start_date DATE NULL,
            end_date DATE NULL,
            FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"""
    ]
    
    sql_statements.extend(schema_updates)
    
    sql_statements.append("START TRANSACTION;")
    
    # Fixed IDs
    cakra_id = 1 # Cakra is ID 1 in programmers table
    richard_id = 4
    
    # Track seen codes to handle duplicates
    seen_codes = {}

    for row in sheet.iter_rows(min_row=2, values_only=True):
        if indices['Title'] is None:
            continue
            
        title = row[indices['Title']]
        if not title:
            continue
            
        # Get values for new columns
        domestik_inter = escape_sql(row[indices['domestik_inter']]) if indices['domestik_inter'] is not None else ''
        trigger_paket = escape_sql(row[indices['trigger_paket']]) if indices['trigger_paket'] is not None else ''
        dev_team = escape_sql(row[indices['dev_team']]) if indices['dev_team'] is not None else ''
        platform = escape_sql(row[indices['platform']]) if indices['platform'] is not None else ''
        fitur_utama = escape_sql(row[indices['fitur_utama']]) if indices['fitur_utama'] is not None else ''
        nama_halaman = escape_sql(row[indices['nama_halaman']]) if indices['nama_halaman'] is not None else ''
        kode_ld = escape_sql(row[indices['kode_ld']]) if indices['kode_ld'] is not None else ''
        note_parent_tipe = escape_sql(row[indices['note_parent_tipe']]) if indices['note_parent_tipe'] is not None else ''
        link_figma = escape_sql(row[indices['link_figma']]) if indices['link_figma'] is not None else ''
        description = escape_sql(row[indices['description']]) if indices['description'] is not None else title
            
        # HW
        hw_ui_opai = parse_float(row[indices['HW UI OpAI']]) if indices['HW UI OpAI'] is not None else 0
        hw_ui = parse_float(row[indices['HW UI']]) if indices['HW UI'] is not None else 0
        hw_ux = parse_float(row[indices['HW UX']]) if indices['HW UX'] is not None else 0
        hw_api = parse_float(row[indices['HW API']]) if indices['HW API'] is not None else 0
        hw_integrasi = parse_float(row[indices['HW Integrasi']]) if indices['HW Integrasi'] is not None else 0
        
        total_manhour = hw_ui_opai + hw_ui + hw_ux + hw_api + hw_integrasi
        # Removed default to 1 logic to respect Excel values
        # if total_manhour == 0:
        #     total_manhour = 1
        #     hw_ui = 1
            
        # Dates
        date_ui_opai = parse_date(row[indices['Date UI OpAI']]) if indices['Date UI OpAI'] is not None else 'NULL'
        date_ui = parse_date(row[indices['Date UI']]) if indices['Date UI'] is not None else 'NULL'
        date_ux = parse_date(row[indices['Date UX']]) if indices['Date UX'] is not None else 'NULL'
        date_api = parse_date(row[indices['Date API']]) if indices['Date API'] is not None else 'NULL'
        date_integrasi = parse_date(row[indices['Date Integrasi']]) if indices['Date Integrasi'] is not None else 'NULL'
        
        # Main start date
        dates = []
        for d in [date_ui_opai, date_ui, date_ux, date_api, date_integrasi]:
            if d != 'NULL':
                dates.append(d.strip("'"))
        
        main_start_date = min(dates) if dates else datetime.now().strftime('%Y-%m-%d')
        
        title_esc = escape_sql(title)
        
        # Handle duplicate codes
        final_code = kode_ld
        if final_code:
            if final_code in seen_codes:
                seen_codes[final_code] += 1
                final_code = f"{final_code}-{seen_codes[final_code]}"
            else:
                seen_codes[final_code] = 1
        
        # --- MASTER TASK INSERT ---
        # Using UUID() for task_code to ensure uniqueness if not provided, but we should use kode_ld if available
        task_code_val = f"'{final_code}'" if final_code else "UUID()"
        
        sql_mt = f"INSERT INTO master_tasks (title, task_code, description, default_manhour, hw_ui_opai, hw_ui, hw_ux, hw_api, hw_integrasi_modul, is_active, " \
                 f"domestik_inter, trigger_paket, dev_team, platform, fitur_utama, nama_halaman, kode_ld, note_parent_tipe, link_figma) " \
                 f"VALUES ('{title_esc}', {task_code_val}, '{description}', {total_manhour}, {hw_ui_opai}, {hw_ui}, {hw_ux}, {hw_api}, {hw_integrasi}, 1, " \
                 f"'{domestik_inter}', '{trigger_paket}', '{dev_team}', '{platform}', '{fitur_utama}', '{nama_halaman}', '{kode_ld}', '{note_parent_tipe}', '{link_figma}');"
        sql_statements.append(sql_mt)
        
        sql_statements.append("SET @last_master_task_id = LAST_INSERT_ID();")
        
        # --- MASTER TASK ROLES INSERT ---
        roles_data = [
            ('ui_opai', hw_ui_opai),
            ('ui', hw_ui),
            ('ux', hw_ux),
            ('api', hw_api),
            ('integrasi_modul', hw_integrasi)
        ]
        
        for role, hw in roles_data:
             sql_mtr = f"INSERT INTO master_task_roles (master_task_id, role, default_manhour, default_pic_id) " \
                       f"VALUES (@last_master_task_id, '{role}', {hw}, {cakra_id});"
             sql_statements.append(sql_mtr)
        
        # --- TASK INSERT ---
        sql_t = f"INSERT INTO tasks (title, programmer_id, qc_id, manhour, status, start_date) " \
                f"VALUES ('{title_esc}', {cakra_id}, {richard_id}, {total_manhour}, 'BELUM_DIKERJAKAN', '{main_start_date}');"
        sql_statements.append(sql_t)
        
        # --- TASK ASSIGNMENTS INSERT ---
        # Use LAST_INSERT_ID() to get the id of the task just inserted
        sql_statements.append("SET @last_task_id = LAST_INSERT_ID();")
        
        assignments = [
            ('ui_opai', cakra_id, hw_ui_opai, date_ui_opai),
            ('ui', cakra_id, hw_ui, date_ui),
            ('ux', cakra_id, hw_ux, date_ux),
            ('api', cakra_id, hw_api, date_api),
            ('integrasi_modul', cakra_id, hw_integrasi, date_integrasi)
        ]
        
        for role, pic_id, hw, start_date in assignments:
            # Only insert if there is hw or it's a valid date (not NULL)
            # We insert all roles to be consistent with the tasks table columns.
            
            sql_assign = f"INSERT INTO task_assignments (task_id, role, user_id, manhour, start_date, end_date) " \
                         f"VALUES (@last_task_id, '{role}', {pic_id}, {hw}, {start_date}, {start_date});"
            sql_statements.append(sql_assign)

    # --- UPDATE LINKING ---
    # Link tasks to master_tasks based on title
    sql_statements.append("UPDATE tasks t JOIN master_tasks mt ON t.title COLLATE utf8mb4_unicode_ci = mt.title COLLATE utf8mb4_unicode_ci SET t.master_task_id = mt.id WHERE t.master_task_id IS NULL;")
    
    sql_statements.append("COMMIT;")
    sql_statements.append("SET FOREIGN_KEY_CHECKS=1;")
        
    with open('c:/xampp/htdocs/task-monitoring/backend-ci/full_insert.sql', 'w', encoding='utf-8') as f:
        for stmt in sql_statements:
            f.write(stmt + "\n")
            
    print(f"Generated {len(sql_statements)} statements.")

except Exception as e:
    print(f"Error: {e}")
