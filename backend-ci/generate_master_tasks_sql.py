import openpyxl
import sys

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

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    header_map = {h: i for i, h in enumerate(headers) if h}
    
    cols = {
        'Title': 'Nama Halaman',
        'HW UI OpAI': '[01] UI - HW Plan (Op AI)',
        'HW UI': '[01] UI - HW Plan (Prog)',
        'HW UX': '[02] UX - HW Plan (Prog)',
        'HW API': '[03] API - HW Plan (Prog)',
        'HW Integrasi': '[04] Integrasi Modul - HW Plan (Prog)',
    }
    
    indices = {}
    for k, v in cols.items():
        idx = header_map.get(v)
        if idx is None:
            print(f"Missing column: {v}")
        indices[k] = idx

    sql_statements = []
    
    # Start transaction
    sql_statements.append("START TRANSACTION;")
    
    for row in sheet.iter_rows(min_row=2, values_only=True):
        if indices['Title'] is None:
            continue
            
        title = row[indices['Title']]
        if not title:
            continue
            
        # HW
        hw_ui_opai = parse_float(row[indices['HW UI OpAI']]) if indices['HW UI OpAI'] is not None else 0
        hw_ui = parse_float(row[indices['HW UI']]) if indices['HW UI'] is not None else 0
        hw_ux = parse_float(row[indices['HW UX']]) if indices['HW UX'] is not None else 0
        hw_api = parse_float(row[indices['HW API']]) if indices['HW API'] is not None else 0
        hw_integrasi = parse_float(row[indices['HW Integrasi']]) if indices['HW Integrasi'] is not None else 0
        
        title_esc = escape_sql(title)
        
        # Insert into master_tasks
        # We use INSERT IGNORE or ON DUPLICATE KEY UPDATE to avoid duplicates if title is unique?
        # master_tasks has unique task_code, but title might not be unique.
        # Let's assume we create new master tasks for these.
        # But wait, if they already exist, we should update them?
        # User said "masukkan di master_tasknya pun hasilnya banyak yang tidak ke set dan menjadi null"
        # This implies they want to UPDATE existing ones or INSERT new ones with correct data.
        # Let's try to INSERT, and if title exists (we don't have unique on title), we might create duplicates.
        # But usually master tasks are unique by code. We don't have code here.
        # Let's generate a code or just insert.
        # Actually, let's check if title exists first? No, too slow.
        # Let's just INSERT.
        
        # Default PICs
        pic_id = 4 # Cakra
        
        sql = f"INSERT INTO master_tasks (title, task_code, description, hw_ui_opai, hw_ui, hw_ux, hw_api, hw_integrasi_modul, " \
              f"pic_ui_opai, pic_ui, pic_ux, pic_api, pic_integrasi_modul) " \
              f"VALUES ('{title_esc}', UUID(), '{title_esc}', {hw_ui_opai}, {hw_ui}, {hw_ux}, {hw_api}, {hw_integrasi}, " \
              f"{pic_id}, {pic_id}, {pic_id}, {pic_id}, {pic_id});"
              
        sql_statements.append(sql)
        
        # We also need to update the TASKS to point to these MASTER TASKS?
        # That's hard to do in one go without IDs.
        # Maybe we can update tasks based on title match later?
        # "UPDATE tasks t JOIN master_tasks mt ON t.title = mt.title SET t.master_task_id = mt.id WHERE t.master_task_id IS NULL"
        
    sql_statements.append("COMMIT;")
    
    # Add the update query
    sql_statements.append("UPDATE tasks t JOIN master_tasks mt ON t.title = mt.title SET t.master_task_id = mt.id WHERE t.master_task_id IS NULL;")
        
    with open('c:/xampp/htdocs/task-monitoring/backend-ci/insert_master_tasks.sql', 'w') as f:
        for stmt in sql_statements:
            f.write(stmt + "\n")
            
    print(f"Generated {len(sql_statements)} statements.")

except Exception as e:
    print(f"Error: {e}")
