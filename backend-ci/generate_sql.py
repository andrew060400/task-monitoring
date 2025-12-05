import openpyxl
from datetime import datetime
import sys

def parse_date(date_str):
    if not date_str or not isinstance(date_str, str):
        return None
    try:
        # Format: "(11) - 27 Nov 25"
        parts = date_str.split('-')
        if len(parts) > 1:
            clean_date = parts[-1].strip() # "27 Nov 25"
            dt = datetime.strptime(clean_date, '%d %b %y')
            return dt.strftime('%Y-%m-%d')
    except Exception as e:
        # print(f"Failed to parse date: {date_str} - {e}")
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
    
    # Map headers to indices
    header_map = {h: i for i, h in enumerate(headers)}
    
    # Column mappings
    col_title = header_map.get('Judul Task')
    
    col_hw_ui_opai = header_map.get('[00] UI Op AI - HW Plan (Op AI)')
    col_date_ui_opai = header_map.get('[00] UI Op AI - Tgl Plan (Op AI)')
    
    col_hw_ui = header_map.get('[01] UI - HW Plan (Prog)')
    col_date_ui = header_map.get('[01] UI - Tgl Plan (Prog)')
    
    col_hw_ux = header_map.get('[02] UX - HW Plan (Prog)')
    col_date_ux = header_map.get('[02] UX - Tgl Plan (Prog)')
    
    col_hw_api = header_map.get('[03] API - HW Plan (Prog)')
    col_date_api = header_map.get('[03] API - Tgl Plan (Prog)')
    
    col_hw_integrasi = header_map.get('[04] Integrasi Modul - HW Plan (Prog)')
    col_date_integrasi = header_map.get('[04] Integrasi Modul - Tgl Plan (Prog)')
    
    sql_statements = []
    
    for row in sheet.iter_rows(min_row=2, values_only=True):
        title = row[col_title]
        if not title:
            continue
            
        # HW
        hw_ui_opai = parse_float(row[col_hw_ui_opai])
        hw_ui = parse_float(row[col_hw_ui])
        hw_ux = parse_float(row[col_hw_ux])
        hw_api = parse_float(row[col_hw_api])
        hw_integrasi = parse_float(row[col_hw_integrasi])
        
        total_manhour = hw_ui_opai + hw_ui + hw_ux + hw_api + hw_integrasi
        if total_manhour == 0:
            total_manhour = 1 # Default to 1 if 0 to avoid validation error
            
        # Dates
        date_ui_opai = parse_date(row[col_date_ui_opai])
        date_ui = parse_date(row[col_date_ui])
        date_ux = parse_date(row[col_date_ux])
        date_api = parse_date(row[col_date_api])
        date_integrasi = parse_date(row[col_date_integrasi])
        
        # Main start date: pick the earliest non-null date, or today
        dates = [d for d in [date_ui_opai, date_ui, date_ux, date_api, date_integrasi] if d]
        main_start_date = min(dates) if dates else datetime.now().strftime('%Y-%m-%d')
        
        # Escape title
        title_esc = title.replace("'", "''")
        
        # IDs (Cakra=4, Richard=4)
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
