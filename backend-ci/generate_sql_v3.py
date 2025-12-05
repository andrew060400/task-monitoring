import openpyxl
from datetime import datetime
import sys

def parse_date(date_str):
    if not date_str or not isinstance(date_str, str):
        return None
    try:
        parts = date_str.split('-')
        if len(parts) > 1:
            clean_date = parts[-1].strip()
            dt = datetime.strptime(clean_date, '%d %b %y')
            return dt.strftime('%Y-%m-%d')
    except:
        return None
    return None

def parse_float(val):
    if val is None:
        return 0.0
    if isinstance(val, (int, float)):
        return float(val)
    try:
        return float(str(val).replace(',', '.'))
    except:
        return 0.0

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    header_map = {h: i for i, h in enumerate(headers) if h}
    
    # Fuzzy match helper
    def find_col(substring):
        for h, i in header_map.items():
            if substring in h:
                return i
        return None

    indices = {
        'Judul Task': find_col('Judul Task'),
        'HW UI OpAI': find_col('UI Op AI - HW Plan (Op AI)'),
        'Date UI OpAI': find_col('UI Op AI - Tgl Plan (Op AI)'),
        'HW UI': find_col('UI - HW Plan (Prog)'),
        'Date UI': find_col('UI - Tgl Plan (Prog)'),
        'HW UX': find_col('UX - HW Plan (Prog)'),
        'Date UX': find_col('UX - Tgl Plan (Prog)'),
        'HW API': find_col('API - HW Plan (Prog)'),
        'Date API': find_col('API - Tgl Plan (Prog)'),
        'HW Integrasi': find_col('Integrasi Modul - HW Plan (Prog)'),
        'Date Integrasi': find_col('Integrasi Modul - Tgl Plan (Prog)')
    }
    
    # Debug missing
    for k, v in indices.items():
        if v is None:
            print(f"Missing column for: {k}")

    sql_statements = []
    
    for row in sheet.iter_rows(min_row=2, values_only=True):
        if indices['Judul Task'] is None:
            continue
            
        title = row[indices['Judul Task']]
        if not title:
            continue
            
        # HW
        hw_ui_opai = parse_float(row[indices['HW UI OpAI']]) if indices['HW UI OpAI'] is not None else 0
        hw_ui = parse_float(row[indices['HW UI']]) if indices['HW UI'] is not None else 0
        hw_ux = parse_float(row[indices['HW UX']]) if indices['HW UX'] is not None else 0
        hw_api = parse_float(row[indices['HW API']]) if indices['HW API'] is not None else 0
        hw_integrasi = parse_float(row[indices['HW Integrasi']]) if indices['HW Integrasi'] is not None else 0
        
        total_manhour = hw_ui_opai + hw_ui + hw_ux + hw_api + hw_integrasi
        if total_manhour == 0:
            total_manhour = 1
            
        # Dates
        date_ui_opai = parse_date(row[indices['Date UI OpAI']]) if indices['Date UI OpAI'] is not None else None
        date_ui = parse_date(row[indices['Date UI']]) if indices['Date UI'] is not None else None
        date_ux = parse_date(row[indices['Date UX']]) if indices['Date UX'] is not None else None
        date_api = parse_date(row[indices['Date API']]) if indices['Date API'] is not None else None
        date_integrasi = parse_date(row[indices['Date Integrasi']]) if indices['Date Integrasi'] is not None else None
        
        dates = [d for d in [date_ui_opai, date_ui, date_ux, date_api, date_integrasi] if d]
        main_start_date = min(dates) if dates else datetime.now().strftime('%Y-%m-%d')
        
        title_esc = str(title).replace("'", "''")
        
        prog_id = 4
        qc_id = 4
        
        sql = f"INSERT INTO tasks (title, programmer_id, qc_id, manhour, status, start_date, " \
              f"pic_ui_opai, pic_ui, pic_ux, pic_api, pic_integrasi_modul, " \
              f"hw_ui_opai, hw_ui, hw_ux, hw_api, hw_integrasi_modul, " \
              f"start_date_ui_opai, start_date_ui, start_date_ux, start_date_api, start_date_integrasi_modul) " \
              f"VALUES ('{title_esc}', {prog_id}, {qc_id}, {total_manhour}, 'BELUM_DIKERJAKAN', '{main_start_date}', " \
              f"{prog_id}, {prog_id}, {prog_id}, {prog_id}, {prog_id}, " \
              f"{hw_ui_opai}, {hw_ui}, {hw_ux}, {hw_api}, {hw_integrasi}, " \
              f"{repr(date_ui_opai) if date_ui_opai else 'NULL'}, " \
              f"{repr(date_ui) if date_ui else 'NULL'}, " \
              f"{repr(date_ux) if date_ux else 'NULL'}, " \
              f"{repr(date_api) if date_api else 'NULL'}, " \
              f"{repr(date_integrasi) if date_integrasi else 'NULL'});"
              
        sql = sql.replace("'NULL'", "NULL")
        sql_statements.append(sql)
        
    with open('c:/xampp/htdocs/task-monitoring/backend-ci/insert_tasks.sql', 'w') as f:
        for stmt in sql_statements:
            f.write(stmt + "\n")
            
    print(f"Generated {len(sql_statements)} INSERT statements.")

except Exception as e:
    print(f"Error: {e}")
