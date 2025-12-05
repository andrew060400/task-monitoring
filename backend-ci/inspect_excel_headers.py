import pandas as pd
import sys

try:
    file_path = sys.argv[1]
    df = pd.read_excel(file_path, nrows=5)
    print("Headers:")
    print(list(df.columns))
    print("\nFirst 2 rows:")
    print(df.head(2).to_string())
except Exception as e:
    print(f"Error: {e}")
