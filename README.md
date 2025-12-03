# Task Manager - Hướng dẫn cài đặt và sử dụng

## Yêu cầu hệ thống

- **PHP 7.4 trở lên** (với extension SQLite - thường có sẵn)
- **Windows, Linux hoặc macOS**

## Cài đặt PHP (nếu chưa có)

### Cách 1: Tự động cài đặt (Khuyến nghị - Dễ nhất)

Chạy script tự động:
```bash
auto_install_php.bat
```

Script sẽ tự động:
- Tải PHP portable từ trang chính thức
- Giải nén vào thư mục `php`
- Xác nhận cài đặt thành công

**Lưu ý:** Cần kết nối internet và PowerShell.

### Cách 2: PHP Portable (Cài đặt thủ công)

1. Tải PHP từ: https://windows.php.net/download/
   - Chọn phiên bản **Thread Safe** (TS) - **ZIP**
   - Ví dụ: `php-8.2.x-Win32-vs16-x64.zip`

2. Giải nén vào thư mục `php` trong project:
   ```
   project/
   ├── php/
   │   ├── php.exe
   │   └── ...
   ├── start.bat
   └── ...
   ```

3. Chạy `start.bat`

### Cách 2: Cài đặt XAMPP

1. Tải XAMPP từ: https://www.apachefriends.org/
2. Cài đặt XAMPP (mặc định: `C:\xampp`)
3. Chạy `start.bat` - script sẽ tự động tìm PHP từ XAMPP

### Cách 3: Thêm PHP vào PATH

1. Tải và giải nén PHP
2. Thêm thư mục chứa `php.exe` vào biến môi trường PATH
3. Chạy `start.bat`

## Cách sử dụng

### Windows:
```bash
start.bat
```

### Linux/Mac:
```bash
chmod +x start.sh
./start.sh
```

Sau đó mở trình duyệt và truy cập:
```
http://localhost:8000/frontend/index.php
```

## Tính năng

- ✅ Tạo task mới
- ✅ Xem danh sách tasks
- ✅ Sửa task
- ✅ Xóa task
- ✅ Đánh dấu hoàn thành
- ✅ Database SQLite tự động tạo

## Lưu ý

- Database được lưu tại: `backend/database.db`
- Không cần cài đặt MySQL/MariaDB
- Server chạy trên port 8000 (có thể thay đổi trong `start.bat`)
.\auto_install_php.bat
.\start.bat
