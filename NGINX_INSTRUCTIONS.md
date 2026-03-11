# How to Fix 504 Gateway Time-out (Nginx)

The "504 Gateway Time-out" error is strictly controlled by your web server (Nginx). Since I cannot access your system files directly, **you must apply this change manually.**

## Step 1: Locate `nginx.conf`
This file is usually found in one of these locations depending on your setup:
-   **XAMPP**: `C:\xampp\nginx\conf\nginx.conf`
-   **Laragon**: `C:\laragon\bin\nginx\nginx-1.x.x\conf\nginx.conf`
-   **Standard**: `C:\nginx\conf\nginx.conf`

## Step 2: Edit the File
Open `nginx.conf` in Notepad or VS Code.

## Step 3: Add These Lines
Find the block that looks like `http { ... }` or `server { ... }`. Add the following lines inside it:

```nginx
client_max_body_size 500M;
fastcgi_read_timeout 600;
proxy_read_timeout 600;
```

### Example of where to put it:
```nginx
http {
    include       mime.types;
    default_type  application/octet-stream;

    # ADD THESE LINES HERE:
    client_max_body_size 500M;
    fastcgi_read_timeout 600;
    proxy_read_timeout 600;
    
    # ... rest of config
}
```

## Step 4: Restart Nginx
-   **XAMPP**: Open Control Panel, Stop "Apache/Nginx", then Start it again.
-   **Laragon**: Click "Reload" or Stop/Start All.
-   **Command Line**: Run `nginx -s reload` if you have it in your path.

**Once this is done, the 504 error will disappear.**
