import openpyxl

try:
    wb = openpyxl.load_workbook('c:/xampp/htdocs/task-monitoring/file_upload.xlsx')
    sheet = wb.active
    
    headers = [cell.value for cell in sheet[1]]
    for i, h in enumerate(headers[74:90], 74):
        print(f"{i}: {repr(h)}")

except Exception as e:
    print(f"Error: {e}")
