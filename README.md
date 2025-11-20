Online Registration Form - Project & Deployment Guide

Files:
- index.html  — front-end form (HTML + jQuery)
- styles.css  — styling (CSS)
- script.js   — client JS (jQuery AJAX)
- process.php — server-side PHP (form handling & formatted HTML response)

Quick local test (requires PHP installed):
1. Put files in a folder (e.g. 'online_registration_form').
2. From that folder run: php -S localhost:8000
3. Open http://localhost:8000 in your browser and test the form.

Deploying to free PHP hosting (examples):
1) 000webhost (free PHP hosting)
   - Create an account at 000webhost.com and verify your email.
   - In the control panel create a new website (choose a free subdomain).
   - Use the File Manager or FTP (FileZilla) to upload all files into the 'public_html' folder.
   - Ensure index.html is in public_html. Visit your site URL (example: https://your-site.000webhostapp.com).

2) InfinityFree (free with PHP & MySQL)
   - Create an account at infinityfree.net or infinityfree.com.
   - Add an account / site and note the FTP details.
   - Upload files to the 'htdocs' folder via FTP or File Manager.
   - Visit the provided subdomain to view the app.

Notes & links:
- Upload via FTP if the web file manager fails (many users report the FTP method works reliably).
- If you need a database or persistent storage, this example currently does not use one — the app simply returns the submitted data formatted. For storing into MySQL you'll need to create a database and update process.php.
- For modern static-only hosting (Netlify / Vercel / GitHub Pages) PHP won't run. Use PHP-capable hosts above or deploy using a container on Render/DigitalOcean if you prefer.

Helpful reads (examples):
- 000webhost upload & FileZilla tutorials (search results). 
- InfinityFree docs on uploading files and folders to 'htdocs' (search results).
- Roundup of free PHP hosts (2025).
