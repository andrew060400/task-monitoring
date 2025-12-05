# WebSocket Setup untuk CodeIgniter 4

## Instalasi

WebSocket server sudah dimigrasikan ke CI4 Library dan Command.

## Menjalankan WebSocket Server

### Cara 1: Menggunakan CI4 Command (Recommended)

```bash
cd backend-ci
php spark websocket:serve
```

Atau dengan custom port:

```bash
php spark websocket:serve 8080 0.0.0.0
```

### Cara 2: Menggunakan PHP langsung (Alternatif)

Jika command tidak bekerja, bisa menggunakan file standalone:

```bash
cd backend-ci
php -r "require 'vendor/autoload.php'; \$server = \Ratchet\Server\IoServer::factory(new \Ratchet\Http\HttpServer(new \Ratchet\WebSocket\WsServer(new \App\Libraries\WebSocketServer())), 8080, '0.0.0.0'); \$server->run();"
```

## Konfigurasi

WebSocket server akan berjalan di:
- **Port**: 8080 (default)
- **Host**: 0.0.0.0 (all interfaces)
- **URL**: ws://localhost:8082

## Koneksi dari Frontend

Frontend sudah dikonfigurasi untuk connect ke WebSocket di:
```javascript
const WS_URL = 'ws://localhost:8082';
```

## Message Types

WebSocket server mendukung message types berikut:

1. **join_room** - Join ke room tertentu
2. **leave_room** - Leave dari room
3. **task_created** - Broadcast ketika task dibuat
4. **task_updated** - Broadcast ketika task diupdate
5. **task_deleted** - Broadcast ketika task dihapus
6. **status_update** - Broadcast ketika status task berubah
7. **ping** - Ping untuk keep-alive (mendapat pong response)

## Broadcasting dari Controllers

Gunakan helper function untuk broadcast:

```php
// Broadcast task update
broadcastTaskUpdate($taskData, 'task_updated');

// Broadcast custom message
broadcastWebSocket('custom_type', ['data' => 'value'], 'room_name');
```

## Testing

1. Start WebSocket server:
   ```bash
   php spark websocket:serve
   ```

2. Buka aplikasi di browser
3. WebSocket akan otomatis connect
4. Cek WebSocket status di bottom-right corner aplikasi

## Troubleshooting

### Port sudah digunakan
Jika port 8080 sudah digunakan, gunakan port lain:
```bash
php spark websocket:serve 8081
```

Dan update WS_URL di frontend:
```javascript
const WS_URL = 'ws://localhost:8081';
```

### WebSocket tidak connect
1. Pastikan WebSocket server sedang running
2. Cek firewall settings
3. Cek browser console untuk error messages
4. Pastikan URL WebSocket benar

### Broadcast tidak bekerja
1. Pastikan WebSocket server running
2. Pastikan helper function `broadcastWebSocket` dipanggil
3. Cek logs di WebSocket server console

## Production Deployment

Untuk production, gunakan process manager seperti:
- **PM2** (Node.js)
- **Supervisor** (Linux)
- **systemd** (Linux)

Contoh dengan PM2:
```bash
pm2 start "php spark websocket:serve" --name websocket-server
```

Contoh dengan Supervisor:
```ini
[program:websocket-server]
command=php /path/to/backend-ci/spark websocket:serve
directory=/path/to/backend-ci
autostart=true
autorestart=true
user=www-data
```

