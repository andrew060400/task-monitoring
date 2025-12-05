import openpyxl
import sys

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    print("Headers found:")
    for h in headers:
        print(f"'{h}'")
        
except Exception as e:
    print(f"Error: {e}")
