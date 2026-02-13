import re
import asyncio
from datetime import datetime, timedelta, timezone
from telethon import TelegramClient, events

# Data API
api_id = 36663558
api_hash = "6f257e45016b6aa76ad4bfb8179216a2"

group_username = "orangsiber"

keywords = [
    "leak", "database", "dump", "shell",
    "ransomware", "deface", "breach",
    "exploit", "credential", "access"
]

async def main():
    client = TelegramClient("sesi_kemhan", api_id, api_hash)
    await client.start()

    print("[+] Login berhasil!")
    print(f"[+] Mengambil data 7 hari terakhir dari: {group_username}")

    # Hitung tanggal 7 hari ke belakang
    seven_days_ago = datetime.now(timezone.utc) - timedelta(days=7)

    # ===============================
    # 🔎 Ambil pesan 7 hari terakhir
    # ===============================
    async for message in client.iter_messages(
        group_username,
        offset_date=seven_days_ago,
        reverse=True  # supaya urut dari lama ke baru
    ):
        if message.text:
            for keyword in keywords:
                if keyword.lower() in message.text.lower():
                    print("="*50)
                    print(f"📅 Date    : {message.date}")
                    print(f"👤 Sender  : {message.sender_id}")
                    print(f"🔑 Keyword : {keyword}")
                    print(f"💬 Message : {message.text}")
                    print("="*50)

    print("\n[+] Selesai ambil data 7 hari terakhir.")
    print("[+] Sekarang masuk mode monitoring real-time...")

    # ===================================
    # 📡 Monitoring pesan baru setelah ini
    # ===================================
    @client.on(events.NewMessage(chats=group_username))
    async def handler(event):
        message = event.message.text
        if message:
            for keyword in keywords:
                if keyword.lower() in message.lower():
                    print("="*50)
                    print(f"📅 Date    : {event.message.date}")
                    print(f"👤 Sender  : {event.sender_id}")
                    print(f"🔑 Keyword : {keyword}")
                    print(f"💬 Message : {message}")
                    print("="*50)

    await client.run_until_disconnected()


if __name__ == '__main__':
    try:
        asyncio.run(main())
    except KeyboardInterrupt:
        print("\n[!] Monitoring dihentikan.")
