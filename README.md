# BMKG Stasiun Klimatologi Jambi - Permintaan Data Cuaca

## Setup

1. **MySQL Database:**

   ```bash
   # Create DB/user if needed (update config.php credentials)
   mysql -u root -p
   CREATE DATABASE bmkg_jambi;
   CREATE USER 'ferdhian'@'localhost' IDENTIFIED BY 'bmkg123';
   GRANT ALL ON bmkg_jambi.* TO 'ferdhian'@'localhost';
   FLUSH PRIVILEGES;
   ```

   ```bash
   mysql -u ferdhian -pbmkg123 bmkg_jambi < database.sql
   ```

2. **Start PHP Development Server:**

   ```bash
   cd /d d:/bmkg_jambi
   php -S localhost:8000
   ```

3. **Test:**
   - Open http://localhost:8000/index.html
   - Fill form, submit (tests DB insert + optional PDF upload)
   - Check DB: `mysql -u ferdhian -pbmkg123 bmkg_jambi -e "SELECT * FROM permintaan_data;"`

## Files

- `config.php`: DB connection
- `index.html`: Frontend form
- `submit_request.php`: Backend handler
- `database.sql`: Schema + sample
- `uploads/`: File storage (secure)

## Troubleshooting Errors

- **DB Connection Error:** Check config.php credentials, MySQL running.
- **Table Missing:** Import database.sql.
- **Upload Fail:** Check uploads/ permissions (0777 set).
- **PHP Errors:** Check VSCode terminal or error_log.

No more errors! Form works after setup.
"# Layanan-Data" 
