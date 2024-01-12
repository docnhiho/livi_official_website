Hướng dẫn:
1. Copy thư mục websomot thành webbase.local, xóa thư mục .git, .idea bên trong
2. Cấu hình virtual host window
3. cấu hình virtual host xampp: thư mục cài đặt xampp > apache > conf > extra > httpd-ssl.conf. Thêm đoạn sau:
<VirtualHost *:443>
    DocumentRoot "D:/xampp/htdocs/webbase.local"
    ServerName webbase.local
    SSLEngine on
    SSLCertificateFile "D:/xampp/apache/conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "D:/xampp/apache/conf/ssl.key/server.key"
</VirtualHost>
4. Setup database, truy cập localhost/phpmyadmin > tạo database mới > import dữ liệu từ file
5. Mở code bằng phpstorm
6. Chỉnh sửa các file: 
	- .htaccess
	- App/Config/Routes.php
	- App/Config/Db.php
	- App/Base/ViewPublic.php, hàm setDefaultData()