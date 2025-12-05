import openpyxl
import re

def find_col_index(headers, keywords):
    for i, h in enumerate(headers):
        if not h: continue
        h_lower = str(h).lower()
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
    
    idx = find_col_index(headers, ['kode ld'])
    
    target = 'LD-PPR-1'
    found_rows = []
    
    for i, row in enumerate(sheet.iter_rows(min_row=2, values_only=True)):
        if row[idx] and str(row[idx]).strip() == target:
            found_rows.append(row)
            
    print(f"Rows for {target}:")
    for r in found_rows:
        print(r)
        
    if len(found_rows) > 1:
        print(f"Identical? {found_rows[0] == found_rows[1]}")

except Exception as e:
    print(e)
