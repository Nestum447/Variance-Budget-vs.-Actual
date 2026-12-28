# Monitor de Variaciones Presupuestarias (Budget vs. Actual)

Aplicación web ligera diseñada para el **control financiero, auditoría operativa y análisis de desviaciones presupuestarias**. Permite comparar de forma visual e inmediata el presupuesto planificado frente al gasto real ejecutado por departamento, categoría y periodo.

---

## 🎯 Propósito del Proyecto (Caso de Uso)

En áreas de **Finanzas, Logística y Operaciones**, consolidar reportes de ejecución presupuestaria suele depender de hojas de cálculo manuales propensas a errores. Esta herramienta automatiza la ingesta de datos y el cálculo de KPIs críticos para:

* **Detectar sobrecostos al instante:** Identifica desviaciones absolutas (`$`) y relativas (`%`) mediante alertas visuales.
* **Agilizar la carga de información:** Soporta importación masiva desde archivos `.csv` (detectando delimitadores `;` o `,` automáticamente) así como registros individuales.
* **Facilitar la toma de decisiones:** Agrupa y compara el desempeño por centro de costo o departamento en tiempo real.

---

## 🛠️ Stack Tecnológico y Arquitectura

El proyecto fue construido bajo una arquitectura minimalista, portable y sin dependencias pesadas, ideal para despliegues rápidos en la nube:

* **Backend:** PHP 8.2 (PDO con consultas preparadas para prevención de inyección SQL).
* **Base de Datos:** SQLite (cero configuración externa, inicialización automática con datos de prueba precargados).
* **Frontend:** HTML5, CSS3 (Grid/Flexbox responsivo) y visualización de barras comparativas nativas sin librerías externas.
* **Infraestructura:** Contenedor Docker (`php:8.2-apache`) listo para despliegue continuo (CI/CD) en plataformas PaaS como **Render**.

---

## 📊 Funcionalidades Principales

1. **Tablero de KPIs Ejecutivos:** Cálculo dinámico de Presupuesto Total, Gasto Real Total, Variación Neta (`$`) y Porcentaje de Desviación (`%`).
2. **Comparativa Visual por Departamento:** Gráfico de barras horizontales que contrasta lo planificado vs. lo ejecutado por área operativa (Producción, Logística, Operaciones, Administración).
3. **Ingesta Flexible de Datos:**
   * Subida de archivos CSV con validación y transacciones en base de datos (`beginTransaction`).
   * Formulario de registro manual por partida.
   * Botones de utilidad para restaurar el escenario de demostración o limpiar la tabla.
4. **Filtros Dinámicos:** Segmentación instantánea de resultados por departamento con etiquetas de estado (*Sobrecosto*, *Ahorro*, *En meta*).

---

## 📂 Estructura del Repositorio

```text
├── Dockerfile               # Configuración de imagen Apache + PHP 8.2 + extensión SQLite
├── index.php                # Vista principal, cálculo de KPIs, filtros y visualización
├── acciones.php             # Controlador POST (procesamiento CSV, altas manuales, reset)
├── db.php                   # Conexión PDO SQLite y carga inicial de datos de ejemplo
└── ejemplo_presupuesto.csv  # Plantilla de prueba lista para importar
```

---

## 🚀 Instalación y Ejecución Local

### Opción 1: Usando Docker (Recomendado)
```bash
# Construir la imagen
docker build -t budget-monitor .

# Ejecutar el contenedor en el puerto 8080
docker run -p 8080:80 budget-monitor
```
Accede desde tu navegador a `http://localhost:8080`.

### Opción 2: Servidor PHP integrado
```bash
php -S localhost:8000
```

---

## 📈 Posibles Mejoras Futuras (Roadmap)

* Exportación de vistas filtradas a formato CSV/Excel para reportes gerenciales.
* Filtro combinado por rango de fechas o periodos fiscales.
* Módulo de análisis de causa raíz con campo de comentarios por cada partida con sobrecosto.
