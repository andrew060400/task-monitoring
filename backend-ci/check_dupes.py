import openpyxl
import re
from collections import Counter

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
    print(f"Kode LD index: {idx}")
    
    if idx is not None:
        codes = []
        rows = list(sheet.iter_rows(min_row=2, values_only=True))
        for i, row in enumerate(rows):
            val = row[idx]
            if val:
                codes.append(str(val).strip())
        
        counts = Counter(codes)
        dupes = {k: v for k, v in counts.items() if v > 1}
        print(f"Found {len(dupes)} duplicate codes.")
        for k, v in list(dupes.items())[:10]:
            print(f"{k}: {v} times")
            
except Exception as e:
    print(e)
