from telethon import TelegramClient
import asyncio

# Memasukkan data langsung dari akun developer Telegram kamu
api_id = 36663558
api_hash = '6f257e45016b6aa76ad4bfb8179216a2'

# Membuat client Telegram
# 'sesi_kemhan' akan menjadi nama file database sesi kamu
client = TelegramClient('sesi_kemhan', api_id, api_hash)

async def main():
    try:
        print("🚀 Menghubungkan ke Telegram...")
        # Start akan otomatis meminta nomor HP dan kode jika belum login
        await client.start()
        
        print("✅ Berhasil Login!")
        
        # Mengirim pesan ke 'Saved Messages' (akun kamu sendiri)
        await client.send_message('me', 'Halo Iqbal! Koneksi API Telegram untuk Project Kemhan berhasil dengan cara hardcode.')
        print("📩 Pesan berhasil terkirim ke 'Saved Messages' kamu!")
        
    except Exception as e:
        print(f"❌ Terjadi kesalahan: {e}")

# Menjalankan script
if __name__ == '__main__':
    with client:
        client.loop.run_until_complete(main())