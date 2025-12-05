import openpyxl
import json

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    print("Headers:", headers)
    
    rows = []
    for row in sheet.iter_rows(min_row=2, max_row=5, values_only=True):
        rows.append(dict(zip(headers, row)))
        
    print(json.dumps(rows, indent=2, default=str))

except Exception as e:
    print(f"Error: {e}")
