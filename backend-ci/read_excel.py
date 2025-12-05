import openpyxl
import json
import sys
from datetime import datetime

def datetime_converter(o):
    if isinstance(o, datetime):
        return o.__str__()

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    rows = []
    headers = [cell.value for cell in sheet[1]]
    
    for row in sheet.iter_rows(min_row=2, values_only=True):
        row_data = dict(zip(headers, row))
        rows.append(row_data)
        
    print(json.dumps(rows, default=datetime_converter))

except Exception as e:
    print(f"Error: {e}")
