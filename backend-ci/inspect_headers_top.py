import openpyxl

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    for h in headers[:20]:
        print(repr(h))

except Exception as e:
    print(f"Error: {e}")
