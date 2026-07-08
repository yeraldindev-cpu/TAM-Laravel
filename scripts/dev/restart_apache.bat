@echo off
echo Reiniciando Apache (XAMPP)...
cd /d C:\xampp\apache\bin
echo Ejecutando: httpd.exe -k restart
httpd.exe -k restart
if %errorlevel% neq 0 (
  echo Fallo reinicio con httpd.exe, intentando servicio Apache2.4...
  net stop Apache2.4
  net start Apache2.4
)
echo Listo. Revisa el navegador en http://tam.local
pause
