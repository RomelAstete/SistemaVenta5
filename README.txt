SISTEMA MEJORADO - listo para XAMPP
Carpeta: colocar dentro de htdocs, por ejemplo: C:\xampp\htdocs\sistema_ventas_mejorado

Pasos rápidos:
1) Copiar esta carpeta dentro de htdocs.
2) En phpMyAdmin ejecutar 'tienda_mejorada.sql' para crear la base de datos y cargar datos iniciales.
3) Abrir http://localhost/sistema_ventas_mejorado/login.php
4) Usuario por defecto: admin
   Contraseña por defecto: admin123
   Al iniciar sesión, si la contraseña era MD5, se migrará automáticamente a password_hash().

Mejoras incluidas:
- CRUD completo para operaciones (editar / borrar).
- Login seguro: soporta password_hash() y migración desde md5.
- Dashboard con tarjetas resumen.
- Módulo de entidades (clientes/proveedores).
- Todas las consultas de la tarea integradas en reportes.php.
- Uso de prepared statements para evitar SQL injection en inserciones/actualizaciones.
- Copia del documento original incluida: SEMANA16_origen.docx

Sugerencias de seguridad adicional:
- Cambiar contraseña del admin tras la primera ejecución.
- Servir sobre HTTPS en producción.
