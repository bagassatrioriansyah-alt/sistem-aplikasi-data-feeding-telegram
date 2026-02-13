from telethon import TelegramClient
from datetime import datetime
import mysql.connector

# ===============================
# 1. KONFIG TELEGRAM (DATA IQBAL)
# ===============================
api_id = 36663558 
api_hash = "6f257e45016b6aa76ad4bfb8179216a2"
phone = "+6282341864855"

# ===============================
# 2. KONFIG DATABASE (XAMPP)
# ===============================
try:
    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password="", 
        database="telegram_monitor"
    )
    cursor = db.cursor()
    print("[+] Koneksi Database Berhasil")
except mysql.connector.Error as err:
    print(f"[-] Gagal koneksi database: {err}")
    exit()

# ===============================
# 3. KEYWORD YANG DICARI
# ===============================
keywords = ["hack", "leak", "database", "cyber", "ransomware", "breach"]

# ===============================
# 4. FUNCTION SIMPAN KE DATABASE
# ===============================
def save_to_db(message):
    sql = """
    INSERT IGNORE INTO messages 
    (telegram_message_id, message_date, sender_id, keyword_found, message_text) 
    VALUES (%s, %s, %s, %s, %s)
    """
    
    if not message.text:
        return

    for keyword in keywords:
        if keyword.lower() in message.text.lower():
            values = (
                message.id,
                message.date,
                message.sender_id,
                keyword,
                message.text
            )
            try:
                cursor.execute(sql, values)
                db.commit()
                print(f"[+] Data Ditemukan & Disimpan: {keyword} (ID: {message.id})")
            except Exception as e:
                print(f"[-] Gagal simpan ke DB: {e}")

# ===============================
# 5. JALANKAN CLIENT (VERSI PERBAIKAN ERROR HANDLING)
# ===============================
with TelegramClient("sesi_kemhan", api_id, api_hash) as client:
    print("[+] Login Telegram Berhasil")
    print("[*] Mengambil daftar chat dan melakukan scanning...")
    
    # Perulangan untuk setiap grup/chat
    for dialog in client.iter_dialogs():
        try:
            print(f"[*] Scanning di: {dialog.name}")
            # Scan 50 pesan terakhir
            for message in client.iter_messages(dialog.id, limit=50):
                save_to_db(message)
        
        # PERBAIKAN: Menangani error jika grup private atau akses ditolak
        except Exception as e:
            print(f"[-] Skip grup '{dialog.name}' karena masalah akses: {e}")
            continue

print("\n[✔] Selesai monitoring dan sinkronisasi ke Database!")