import openpyxl
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter

# Create new workbook
wb = openpyxl.Workbook()
ws = wb.active
ws.title = "Master Tasks Template"

# Define headers based on the new template structure
headers = [
    'Domestik / Inter',
    'Trigger Paket',
    'DEV TEAM',
    'PLATF',
    'ID',
    'No',
    'Fitur (utama)',
    'Nama Halaman',
    'Kode LD',
    'Note [Parent - Tipe]',
    'Deskripsi',
    '[01 A] PIC STEP 1 (UI) - Op AI',
    '[01 B] PIC STEP 1 (UI) - Prog',
    '[02 A] PIC STEP 2 (UX) - Op AI',
    '[02 B] PIC STEP 2 (UX) - Prog',
    '[02 C] PIC STEP 2 (UX) Multibahasa - Op AI',
    '[02 D] PIC STEP 2 (UX) Multibahasa - Prog',
    '[03 A] PIC STEP 3 (API) - Op AI',
    '[03 B] PIC STEP 3 (API) - Prog',
    '[04] PIC STEP 4 (Integrasi Modul) - Op AI',
    '[04] PIC STEP 4 (Integrasi Modul) - Prog',
    'Status',
    'Link KO',
    'Tanggal Input HW',
    'PIC Copy HW',
    'Keterangan',
    'Link Figma',
    'Status List API',
    'API Calls',
    'Qty API',
    '[01] UI - Klasifikasi Plan (AI)',
    '[01] UI - Klasifikasi Hasil',
    '[01] UI - HW Plan (Op AI)',
    '[01] UI - HW Plan (Prog)',
    '[01] UI - HW Hasil (Op AI)',
    '[01] UI - HW Hasil (Prog)',
    '[01] UI - Tgl Plan (Op AI)',
    '[01] UI - Tgl Hasil (Op AI)',
    '[01] UI - Tgl Plan (Prog)',
    '[01] UI - Tgl Hasil (Prog)',
    '[01] UI - Screenshot Done',
    '[02] UX - Klasifikasi Plan (AI)',
    '[02] UX - Klasifikasi Hasil',
    '[02] UX - HW Plan (Op AI)',
    '[02] UX - HW Plan (Prog)',
    '[02] UX - HW Hasil (Op AI)',
    '[02] UX - HW Hasil (Prog)',
    '[02] UX - Tgl Plan (Op AI)',
    '[02] UX - Tgl Hasil (Op AI)',
    '[02] UX - Tgl Plan (Prog)',
    '[02] UX - Tgl Hasil (Prog)',
    '[02] UX - Screenshot Done',
    '[02] Multibahasa - Klasifikasi Plan (AI)',
    '[02] Multibahasa - Klasifikasi Hasil',
    '[02] Multibahasa - HW Plan (Op AI)',
    '[02] Multibahasa - HW Plan (Prog)',
    '[02] Multibahasa - HW Hasil (Op AI)',
    '[02] Multibahasa - HW Hasil (Prog Junior)',
    '[02] Multibahasa - Tgl Plan Start (Op AI)',
    '[02] Multibahasa - Tgl Hasil (Op AI)',
    '[02] Multibahasa - Tgl Plan Start (Prog)',
    '[02] Multibahasa - Tgl Hasil (Prog)',
    '[02] Multibahasa - Screenshot Done',
    '[03] API - Klasifikasi Plan (AI)',
    '[03] API - Klasifikasi Hasil',
    '[03] API - HW Plan (Op AI)',
    '[03] API - HW Plan (Prog)',
    '[03] API - HW Hasil (Op AI)',
    '[03] API - HW Hasil (Prog)',
    '[03] API - Tgl Plan (Op AI)',
    '[03] API - Tgl Hasil (Op AI)',
    '[03] API - Tgl Plan (Prog)',
    '[03] API - Tgl Hasil (Prog)',
    '[03] API - Screenshot Done',
    '[04] Integrasi Modul - Klasifikasi Plan (AI)',
    '[04] Integrasi Modul - Klasifikasi Hasil',
    '[04] Integrasi Modul - HW Plan (Op AI)',
    '[04] Integrasi Modul - HW Plan (Prog)',
    '[04] Integrasi Modul - HW Hasil (Op AI)',
    '[04] Integrasi Modul - HW Hasil (Prog)',
    '[04] Integrasi Modul - Tgl Plan (Op AI)',
    '[04] Integrasi Modul - Tgl Hasil (Op AI)',
    '[04] Integrasi Modul - Tgl Plan (Prog)',
    '[04] Integrasi Modul - Tgl Hasil (Prog)',
    '[04] Integrasi Modul - Screenshot Done',
    '[07] QC - PIC QC - Seharusnya (Richard / Kelly)',
    '[07] QC - PIC QC UI',
    '[07] PIC QC UX',
    '[07] PIC QC API',
    '[07] PIC QC Integrasi Modul'
]

# Write headers
for col_num, header in enumerate(headers, 1):
    cell = ws.cell(row=1, column=col_num)
    cell.value = header
    cell.font = Font(bold=True, color="FFFFFF")
    cell.fill = PatternFill(start_color="4472C4", end_color="4472C4", fill_type="solid")
    cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
    cell.border = Border(
        left=Side(style='thin'),
        right=Side(style='thin'),
        top=Side(style='thin'),
        bottom=Side(style='thin')
    )

# Set column widths
ws.column_dimensions['A'].width = 15  # Domestik/Inter
ws.column_dimensions['B'].width = 15  # Trigger Paket
ws.column_dimensions['C'].width = 12  # DEV TEAM
ws.column_dimensions['D'].width = 10  # PLATF
ws.column_dimensions['E'].width = 8   # ID
ws.column_dimensions['F'].width = 8   # No
ws.column_dimensions['G'].width = 20  # Fitur
ws.column_dimensions['H'].width = 25  # Nama Halaman
ws.column_dimensions['I'].width = 12  # Kode LD
ws.column_dimensions['J'].width = 20  # Note
ws.column_dimensions['K'].width = 30  # Deskripsi

# Set default width for remaining columns
for col in range(12, len(headers) + 1):
    ws.column_dimensions[get_column_letter(col)].width = 15

# Freeze first row
ws.freeze_panes = 'A2'

# Add sample data row (optional) - with proper test data
sample_row_1 = [
    'Domestik',      # Domestik/Inter
    'Paket A',       # Trigger Paket
    'Team 1',        # DEV TEAM
    'Web',           # PLATF
    '',              # ID (auto)
    '1',             # No
    'Login',         # Fitur (utama)
    'Login Page',    # Nama Halaman
    'LD-1',          # Kode LD
    '- Parent',      # Note [Parent - Tipe]
    'Halaman login untuk user', # Deskripsi
]

# Add more empty cells for remaining columns
while len(sample_row_1) < len(headers):
    sample_row_1.append(None)

# Write sample row
for col_num, value in enumerate(sample_row_1, 1):
    ws.cell(row=2, column=col_num, value=value)

# Add child task example
sample_row_2 = [
    'Domestik',      # Domestik/Inter
    'Paket A',       # Trigger Paket
    'Team 1',        # DEV TEAM
    'Web',           # PLATF
    '',              # ID (auto)
    '2',             # No
    'Login',         # Fitur (utama)
    'Login Form',    # Nama Halaman
    'LD-1-1',        # Kode LD
    'LD-1 - Halaman', # Note [Parent - Tipe]
    'Form input username dan password', # Deskripsi
]

# Add more empty cells for remaining columns
while len(sample_row_2) < len(headers):
    sample_row_2.append(None)

# Write sample row
for col_num, value in enumerate(sample_row_2, 1):
    ws.cell(row=3, column=col_num, value=value)

# Save the workbook
wb.save(r'c:\xampp\htdocs\task-monitoring\backend-ci\public\template_master_task.xlsx')
print("Template created successfully!")
