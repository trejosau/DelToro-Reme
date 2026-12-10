# FitPilot

![Logotipo de FitPilot](09_UX_UI/02_Identidad_Visual/Logo_principal.png)

Manual integral de planificación, análisis, diseño, uso y operación. FitPilot propone una experiencia móvil de fitness para registrar actividad, consultar un rango aproximado de energía de mantenimiento y gestionar un plan semanal con control sobre cada sugerencia.

## Información institucional

| Campo | Dato |
| --- | --- |
| Nombre del proyecto | FitPilot |
| Naturaleza de la entrega | Expediente conceptual, prototipo visual y manuales |
| Institución, programa, asignatura y docente | Datos pendientes de confirmación |
| Cierre del expediente fuente | 9 de diciembre de 2026 |
| Estado | Elaborado y pendiente de aceptación formal |

## Resumen ejecutivo

FitPilot reúne captura manual de actividad, progreso, mantenimiento energético aproximado y organización semanal. La adaptación se presenta primero como vista previa. La persona puede revisar los cambios antes de guardarlos. México, el español y el público adulto constituyen supuestos de trabajo. El expediente contiene 14 requisitos funcionales, 8 no funcionales, 31 casos de prueba diseñados, 51 pantallas y estados de alta fidelidad y 14 wireframes.

El material disponible incluye un prototipo navegable en PDF. La edición nativa de Figma, la validación con participantes, las revisiones especializadas y la aceptación formal están pendientes. Los manuales describen el comportamiento y la operación previstos.

## Equipo

| Integrante | Rol |
| --- | --- |
| Alberto Getsemani Trejo Saucedo | Project Manager |
| Saul Ernesto Sanchez Lopez | Full Stack Developer |
| Axel Espinoza Blanco | Diseñador UX/UI |
| Aozmar Azael Garcia Candela | Product Owner |
| Felix | Responsable de calidad, riesgos y seguridad |

## Índice general

1. [Proyecto y planificación](docs/01-proyecto-y-planificacion.md)
2. [Análisis y requerimientos](docs/02-analisis-y-requerimientos.md)
3. [Diseño y arquitectura](docs/03-diseno-y-arquitectura.md)
4. [Seguridad, calidad y pruebas](docs/04-seguridad-calidad-y-pruebas.md)
5. [Manual de usuario](docs/05-manual-de-usuario.md)
6. [Manual técnico](docs/06-manual-tecnico.md)

## Estado y control de versiones

| Corte | Descripción |
| --- | --- |
| 0.1 · 9 de diciembre de 2026 | Expediente original de planificación, análisis, diseño, manuales, auditorías y cierre pendiente de aceptación. |
| 0.2 · Especificación de producto | PDF de 50 páginas con negocio, requisitos, arquitectura, datos, IA, seguridad, riesgos, prototipo, casos y operación. |
| 10 de diciembre de 2026 · Organización Markdown | README y seis documentos temáticos, con tablas, diagramas y enlaces al expediente fuente. |

- [Índice del expediente original](INDICE_GENERAL.md).
- [Historial de corte, validaciones y pendientes](00_Control_Documental/CONTROL_VERSIONES.xlsx).
- [Inventario maestro de entregables](00_Control_Documental/INVENTARIO_ENTREGABLES.xlsx).
- [Prototipo navegable](09_UX_UI/07_Prototipo/PROTOTIPO_NAVEGABLE.pdf).
- [Especificación de producto v0.2](../FitPilot.pdf#page=1).

## Convenciones

Los documentos usan GitHub Flavored Markdown, diagramas Mermaid y rutas relativas. Las imágenes y fuentes se muestran o se abren desde su ruta original. Mantén la estructura del proyecto cuando muevas la documentación. Usa Git y GitHub para registrar los próximos cambios.

| Elemento | Identificador |
| --- | --- |
| Requisito funcional o no funcional | RF-001 · RNF-001 |
| Regla, historia y caso de uso | RN-001 · HU-001 · CU-001 |
| Criterio y caso de prueba | CA-001 · CP-001 |
| Riesgo | El formato R-001 de la estructura propuesta remite a RSK-001 del expediente. Se conserva la numeración original. |
| Decisión de arquitectura | ADR-001 |
| Interfaz, contrato y entidad | UI-001 · INT-01 · ENT-001 |
| Fuente bibliográfica | REF-01. Bibliografía en el manual técnico. |

## Gobierno y contexto documental

### DOC-001 · Gobierno y control del expediente

Edición original en [Word](00_Control_Documental/DOC-001_Control_documental.docx) y [PDF](00_Control_Documental/DOC-001_Control_documental.pdf).

*DOC-001   ·   Versión 0.1   ·   2026-12-09   ·   Elaborado*

*Responsable asignado   Alberto Getsemani Trejo Saucedo*

*Revisión propuesta   Felix*

*Elaboración material asistida. Aprobación formal pendiente de validación.*

*Historial · 0.1 · Primera edición material del documento.*

#### 1. Propósito, alcance y fuente autorizada

FitPilot es un diseño conceptual de una experiencia móvil de fitness. Este procedimiento controla documentos, datos ficticios y prototipos desde la constitución hasta el cierre. La instrucción original define el alcance obligatorio. CONTEXTO_MAESTRO.md conserva la línea base, EQUIPO_Y_RESPONSABILIDADES.md conserva los nombres oficiales y el registro de decisiones explica la evolución. El inventario registra productos localizables, dependencias y evidencia esperada. El historial de versiones distingue evidencia generada de revisión propuesta.

#### 2. Flujo de trabajo

- Preparar fuentes, permisos y criterios. Revisar las Skills locales pertinentes y comprobar las herramientas con acciones reversibles. Usar un mismo catálogo de objetivos, roles e identificadores entre especialidades.

- Formular el problema y los límites. Fundar las propuestas de negocio y registrar lo que dependa de hipótesis. Congelar para cada iteración la versión de ERS sobre la que se elaboran diseños y pruebas.

- Diseñar módulos, estados visuales, flujos de información, salvaguardas y datos a partir de esa versión. Mantener identificadores en matrices y anexos. Cada diseño de seguridad debe llegar a un criterio verificable.

- Integrar manuales contra la versión visual identificada. Comparar pasos, etiquetas, capturas y estados de excepción. Archivar evidencia de inspección del artefacto y reservar aprobaciones a la persona autorizada.

- Auditar enlaces e IDs y presentar resultados, temas abiertos y restricciones. Escalar todo hallazgo que impida cumplir un criterio crítico. Publicar un corte consistente una vez resueltas discrepancias o declaradas sus limitaciones.

#### 3. Nomenclatura y estructura

Nombrar documentos formales DOC-NNN_Titulo y usar sufijos descriptivos para anexos. Usar mayúsculas para archivos de control centrales. Conservar separadores con guion bajo y nombres sin tildes en archivos. Mantener el número de versión en metadatos y registro de control, con una copia PDF asociada cuando corresponda. Enlazar por ruta relativa en el índice. Usar carpetas ordenadas 00–15. El índice de raíz contiene las rutas de consulta. Las exportaciones visuales identifican la pantalla UI-NNN y variante descriptiva cuando comparte el caso de uso.

#### 4. Cambios, versiones y estados

- Usar versión 0.1 para una primera elaboración. Incrementar el segundo segmento ante cambios de contenido durante elaboración. Registrar correcciones visibles de forma con un tercer segmento cuando sean necesarias. La versión 1.0 de un artefacto registra una primera emisión material. Conservar la autorización y el estado por separado.

- Estados permitidos: Pendiente, En elaboración, Elaborado, En revisión, Revisado, Pendiente de validación, Aprobado, Obsoleto y No aplicable. Elaborado indica existencia de un artefacto. Revisado requiere evidencia de la revisión específica. Solo una decisión de aprobación explícita permite usar Aprobado.

- Al proponer un cambio, asignar CAM-NNN y registrar origen, justificación, opciones, objetivos, interfaces, pruebas y riesgos afectados. Examinar las relaciones en ambos sentidos. Acordar autoridad y registrar resolución antes de modificar una línea base aprobada.

- Preservar la versión previa al cambiar el sentido de un requisito o decisión. No reasignar IDs. Marcar obsoleto y enlazar reemplazo cuando sea necesario. No duplicar tablas que deban actualizarse centralmente.

#### 5. Criterios de calidad y aceptación

- Control documental. Verificar metadatos, responsable, revisor propuesto, integridad, referencias, consistencia y apertura del archivo. Para hojas revisar filtros, celdas calculadas, enlaces y supuestos. Para diagramas comprobar legibilidad y leyenda.

- Consistencia funcional. Para cada requisito identificado revisar objetivo, actor, justificación, criterio verificable y prueba diseñada. Revisar UI, entidades, componentes y riesgos contra la matriz de trazabilidad.

- Consistencia visual. Revisar contraste, jerarquía, texto real, etiquetas, estados alternos y datos ilustrativos. Toda diferencia entre una pantalla del manual y el diseño base es una incidencia o requiere actualización.

- Control de evidencia. Fechas y cifras de planificación deben ser atribuibles a un supuesto. Registrar consultas oficiales por página y alcance de la consulta. Identificar explícitamente ejemplos hipotéticos y ensayos pendientes.

- Cierre. Conservar el expediente editable, copia final PDF cuando aplique y enlaces a visuales. Verificar que todo faltante tenga causa y acción de resolución, y que la revisión no confunda cobertura documental con pruebas de un producto.

#### 6. Dependencias y gobernanza

Inicio y negocio preceden a la ERS. Arquitectura, IA, datos, UX, seguridad y calidad consumen la línea base de la ERS. Los manuales consumen las pantallas y diagramas referenciados. El cierre consume sus verificaciones y fuentes. DOC-005 y la EDT detallan precedencias y holguras. Alberto coordina el control de alcance y Felix propone revisión de calidad. La aprobación formal sigue pendiente por falta de autoridad confirmada.

#### 7. Adaptación de Skills

Se conservaron la estructura y verificaciones de charter, wbs y schedule-gantt. La jerarquía y nombres solicitados sustituyen las rutas predefinidas de las Skills. El acta usa hitos relativos y autoridad por confirmar. El presupuesto separa supuestos, insumos y escenarios teóricos, con revisión de equipo pendiente. El inventario de Skills distingue la presencia local de la selección y del uso confirmado.

#### 8. Referencias y documentos relacionados

Encargo de FitPilot suministrado por el solicitante, secciones 1–20. Project Management Institute (2025). Guía del PMBOK®, 8.ª edición, ficha pública. https://www.pmi.org/es-419/standards/pmbok

Agentic PM Kit. charter, wbs y schedule-gantt. Instrucciones y listas de verificación locales. Consultar MATRIZ_SKILLS.xlsx y DOC-005 Plan maestro de dirección.

### Control complementario

- [Contexto maestro](00_Control_Documental/CONTEXTO_MAESTRO.md).
- [Estado del expediente](00_Control_Documental/ESTADO_DEL_PROYECTO.md).
- [Responsabilidades y RACI](00_Control_Documental/EQUIPO_Y_RESPONSABILIDADES.md).
- [Registro de decisiones](00_Control_Documental/REGISTRO_DECISIONES.xlsx).
- [Registro de supuestos](00_Control_Documental/REGISTRO_SUPUESTOS.xlsx).
- [Registro de habilidades locales, usos y adaptaciones](00_Control_Documental/MATRIZ_SKILLS.xlsx).

## Inventario completo de fuentes

### 00 Control Documental

- [00_Control_Documental/CONTEXTO_MAESTRO.md](00_Control_Documental/CONTEXTO_MAESTRO.md)
- [00_Control_Documental/CONTROL_VERSIONES.xlsx](00_Control_Documental/CONTROL_VERSIONES.xlsx)
- [00_Control_Documental/DOC-001_Control_documental.docx](00_Control_Documental/DOC-001_Control_documental.docx)
- [00_Control_Documental/DOC-001_Control_documental.pdf](00_Control_Documental/DOC-001_Control_documental.pdf)
- [00_Control_Documental/EQUIPO_Y_RESPONSABILIDADES.md](00_Control_Documental/EQUIPO_Y_RESPONSABILIDADES.md)
- [00_Control_Documental/ESTADO_DEL_PROYECTO.md](00_Control_Documental/ESTADO_DEL_PROYECTO.md)
- [00_Control_Documental/GLOSARIO_MAESTRO.md](00_Control_Documental/GLOSARIO_MAESTRO.md)
- [00_Control_Documental/INVENTARIO_ENTREGABLES.xlsx](00_Control_Documental/INVENTARIO_ENTREGABLES.xlsx)
- [00_Control_Documental/MATRIZ_SKILLS.xlsx](00_Control_Documental/MATRIZ_SKILLS.xlsx)
- [00_Control_Documental/REGISTRO_DECISIONES.xlsx](00_Control_Documental/REGISTRO_DECISIONES.xlsx)
- [00_Control_Documental/REGISTRO_SUPUESTOS.xlsx](00_Control_Documental/REGISTRO_SUPUESTOS.xlsx)

### 01 Inicio del Proyecto

- [01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.docx](01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.docx)
- [01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.pdf](01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.pdf)
- [01_Inicio_del_Proyecto/DOC-030_Stakeholders.xlsx](01_Inicio_del_Proyecto/DOC-030_Stakeholders.xlsx)

### 02 Investigacion y Negocio

- [02_Investigacion_y_Negocio/DIA-201_AS-IS.png](02_Investigacion_y_Negocio/DIA-201_AS-IS.png)
- [02_Investigacion_y_Negocio/DIA-201_AS-IS.svg](02_Investigacion_y_Negocio/DIA-201_AS-IS.svg)
- [02_Investigacion_y_Negocio/DIA-202_TO-BE.png](02_Investigacion_y_Negocio/DIA-202_TO-BE.png)
- [02_Investigacion_y_Negocio/DIA-202_TO-BE.svg](02_Investigacion_y_Negocio/DIA-202_TO-BE.svg)
- [02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.docx](02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.docx)
- [02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.pdf](02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.pdf)
- [02_Investigacion_y_Negocio/MATRICES_DE_NEGOCIO.xlsx](02_Investigacion_y_Negocio/MATRICES_DE_NEGOCIO.xlsx)

### 03 Ingenieria de Requerimientos

- [03_Ingenieria_de_Requerimientos/CATALOGO_REQUERIMIENTOS.xlsx](03_Ingenieria_de_Requerimientos/CATALOGO_REQUERIMIENTOS.xlsx)
- [03_Ingenieria_de_Requerimientos/DIA-301_Casos_de_uso.png](03_Ingenieria_de_Requerimientos/DIA-301_Casos_de_uso.png)
- [03_Ingenieria_de_Requerimientos/DIA-301_Casos_de_uso.svg](03_Ingenieria_de_Requerimientos/DIA-301_Casos_de_uso.svg)
- [03_Ingenieria_de_Requerimientos/DOC-004_ERS.docx](03_Ingenieria_de_Requerimientos/DOC-004_ERS.docx)
- [03_Ingenieria_de_Requerimientos/DOC-004_ERS.pdf](03_Ingenieria_de_Requerimientos/DOC-004_ERS.pdf)
- [03_Ingenieria_de_Requerimientos/MATRIZ_TRAZABILIDAD.xlsx](03_Ingenieria_de_Requerimientos/MATRIZ_TRAZABILIDAD.xlsx)

### 04 Direccion del Proyecto

- [04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.docx](04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.docx)
- [04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.pdf](04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.pdf)
- [04_Direccion_del_Proyecto/DOC-031_Planificacion_y_matrices.xlsx](04_Direccion_del_Proyecto/DOC-031_Planificacion_y_matrices.xlsx)
- [04_Direccion_del_Proyecto/DOC-032_Diagramas_de_direccion.pdf](04_Direccion_del_Proyecto/DOC-032_Diagramas_de_direccion.pdf)
- [04_Direccion_del_Proyecto/DOC-032_EDT.png](04_Direccion_del_Proyecto/DOC-032_EDT.png)
- [04_Direccion_del_Proyecto/DOC-032_EDT.svg](04_Direccion_del_Proyecto/DOC-032_EDT.svg)
- [04_Direccion_del_Proyecto/DOC-032_Gantt.png](04_Direccion_del_Proyecto/DOC-032_Gantt.png)
- [04_Direccion_del_Proyecto/DOC-032_Gantt.svg](04_Direccion_del_Proyecto/DOC-032_Gantt.svg)
- [04_Direccion_del_Proyecto/DOC-032_Organigrama.png](04_Direccion_del_Proyecto/DOC-032_Organigrama.png)
- [04_Direccion_del_Proyecto/DOC-032_Organigrama.svg](04_Direccion_del_Proyecto/DOC-032_Organigrama.svg)
- [04_Direccion_del_Proyecto/VERIFICACION_DE_DIRECCION.md](04_Direccion_del_Proyecto/VERIFICACION_DE_DIRECCION.md)

### 05 Gestion de Riesgos

- [05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.png](05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.png)
- [05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.svg](05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.svg)
- [05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.docx](05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.docx)
- [05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.pdf](05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.pdf)
- [05_Gestion_de_Riesgos/REGISTRO_RIESGOS.xlsx](05_Gestion_de_Riesgos/REGISTRO_RIESGOS.xlsx)

### 06 Arquitectura

- [06_Arquitectura/Decisiones_ADR/ADR-001.md](06_Arquitectura/Decisiones_ADR/ADR-001.md)
- [06_Arquitectura/Decisiones_ADR/ADR-002.md](06_Arquitectura/Decisiones_ADR/ADR-002.md)
- [06_Arquitectura/Decisiones_ADR/ADR-003.md](06_Arquitectura/Decisiones_ADR/ADR-003.md)
- [06_Arquitectura/Decisiones_ADR/ADR-004.md](06_Arquitectura/Decisiones_ADR/ADR-004.md)
- [06_Arquitectura/Decisiones_ADR/ADR-005.md](06_Arquitectura/Decisiones_ADR/ADR-005.md)
- [06_Arquitectura/Diagramas/DIA-601_C4_Contexto.png](06_Arquitectura/Diagramas/DIA-601_C4_Contexto.png)
- [06_Arquitectura/Diagramas/DIA-601_C4_Contexto.svg](06_Arquitectura/Diagramas/DIA-601_C4_Contexto.svg)
- [06_Arquitectura/Diagramas/DIA-602_C4_Contenedores.png](06_Arquitectura/Diagramas/DIA-602_C4_Contenedores.png)
- [06_Arquitectura/Diagramas/DIA-602_C4_Contenedores.svg](06_Arquitectura/Diagramas/DIA-602_C4_Contenedores.svg)
- [06_Arquitectura/Diagramas/DIA-603_C4_Componentes.png](06_Arquitectura/Diagramas/DIA-603_C4_Componentes.png)
- [06_Arquitectura/Diagramas/DIA-603_C4_Componentes.svg](06_Arquitectura/Diagramas/DIA-603_C4_Componentes.svg)
- [06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.png](06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.png)
- [06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.svg](06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.svg)
- [06_Arquitectura/Diagramas/DIA-605_UML_Estados.png](06_Arquitectura/Diagramas/DIA-605_UML_Estados.png)
- [06_Arquitectura/Diagramas/DIA-605_UML_Estados.svg](06_Arquitectura/Diagramas/DIA-605_UML_Estados.svg)
- [06_Arquitectura/Diagramas/DIA-606_UML_Despliegue.png](06_Arquitectura/Diagramas/DIA-606_UML_Despliegue.png)
- [06_Arquitectura/Diagramas/DIA-606_UML_Despliegue.svg](06_Arquitectura/Diagramas/DIA-606_UML_Despliegue.svg)
- [06_Arquitectura/Diagramas/DIA-607_Flujo_de_datos.png](06_Arquitectura/Diagramas/DIA-607_Flujo_de_datos.png)
- [06_Arquitectura/Diagramas/DIA-607_Flujo_de_datos.svg](06_Arquitectura/Diagramas/DIA-607_Flujo_de_datos.svg)
- [06_Arquitectura/Diagramas/DIA-608_Integraciones.png](06_Arquitectura/Diagramas/DIA-608_Integraciones.png)
- [06_Arquitectura/Diagramas/DIA-608_Integraciones.svg](06_Arquitectura/Diagramas/DIA-608_Integraciones.svg)
- [06_Arquitectura/Diagramas/DIA-609_UML_Actividad.png](06_Arquitectura/Diagramas/DIA-609_UML_Actividad.png)
- [06_Arquitectura/Diagramas/DIA-609_UML_Actividad.svg](06_Arquitectura/Diagramas/DIA-609_UML_Actividad.svg)
- [06_Arquitectura/Documentacion/DOC-007_Arquitectura.docx](06_Arquitectura/Documentacion/DOC-007_Arquitectura.docx)
- [06_Arquitectura/Documentacion/DOC-007_Arquitectura.pdf](06_Arquitectura/Documentacion/DOC-007_Arquitectura.pdf)
- [06_Arquitectura/MATRIZ_INTERFACES_REQUERIMIENTOS.xlsx](06_Arquitectura/MATRIZ_INTERFACES_REQUERIMIENTOS.xlsx)

### 07 Inteligencia Artificial

- [07_Inteligencia_Artificial/DIA-701_Flujo_IA.png](07_Inteligencia_Artificial/DIA-701_Flujo_IA.png)
- [07_Inteligencia_Artificial/DIA-701_Flujo_IA.svg](07_Inteligencia_Artificial/DIA-701_Flujo_IA.svg)
- [07_Inteligencia_Artificial/DOC-008_Diseno_de_IA.docx](07_Inteligencia_Artificial/DOC-008_Diseno_de_IA.docx)
- [07_Inteligencia_Artificial/DOC-008_Diseno_de_IA.pdf](07_Inteligencia_Artificial/DOC-008_Diseno_de_IA.pdf)
- [07_Inteligencia_Artificial/MATRIZ_EVALUACION_IA.xlsx](07_Inteligencia_Artificial/MATRIZ_EVALUACION_IA.xlsx)

### 08 Modelado de Datos

- [08_Modelado_de_Datos/DIA-801_Entidad_Relacion.png](08_Modelado_de_Datos/DIA-801_Entidad_Relacion.png)
- [08_Modelado_de_Datos/DIA-801_Entidad_Relacion.svg](08_Modelado_de_Datos/DIA-801_Entidad_Relacion.svg)
- [08_Modelado_de_Datos/DIA-802_Clases_Conceptuales.png](08_Modelado_de_Datos/DIA-802_Clases_Conceptuales.png)
- [08_Modelado_de_Datos/DIA-802_Clases_Conceptuales.svg](08_Modelado_de_Datos/DIA-802_Clases_Conceptuales.svg)
- [08_Modelado_de_Datos/DICCIONARIO_DE_DATOS.xlsx](08_Modelado_de_Datos/DICCIONARIO_DE_DATOS.xlsx)
- [08_Modelado_de_Datos/DOC-009_Modelo_de_datos.docx](08_Modelado_de_Datos/DOC-009_Modelo_de_datos.docx)
- [08_Modelado_de_Datos/DOC-009_Modelo_de_datos.pdf](08_Modelado_de_Datos/DOC-009_Modelo_de_datos.pdf)

### 09 UX UI

- [09_UX_UI/01_Investigacion/LINEA_BASE_UX.md](09_UX_UI/01_Investigacion/LINEA_BASE_UX.md)
- [09_UX_UI/02_Identidad_Visual/Aplicaciones_de_marca.png](09_UX_UI/02_Identidad_Visual/Aplicaciones_de_marca.png)
- [09_UX_UI/02_Identidad_Visual/Icono_app.png](09_UX_UI/02_Identidad_Visual/Icono_app.png)
- [09_UX_UI/02_Identidad_Visual/Icono_app.svg](09_UX_UI/02_Identidad_Visual/Icono_app.svg)
- [09_UX_UI/02_Identidad_Visual/Iconografia.png](09_UX_UI/02_Identidad_Visual/Iconografia.png)
- [09_UX_UI/02_Identidad_Visual/Isotipo.png](09_UX_UI/02_Identidad_Visual/Isotipo.png)
- [09_UX_UI/02_Identidad_Visual/Isotipo.svg](09_UX_UI/02_Identidad_Visual/Isotipo.svg)
- [09_UX_UI/02_Identidad_Visual/Logo_invertido.png](09_UX_UI/02_Identidad_Visual/Logo_invertido.png)
- [09_UX_UI/02_Identidad_Visual/Logo_invertido.svg](09_UX_UI/02_Identidad_Visual/Logo_invertido.svg)
- [09_UX_UI/02_Identidad_Visual/Logo_monocromo.png](09_UX_UI/02_Identidad_Visual/Logo_monocromo.png)
- [09_UX_UI/02_Identidad_Visual/Logo_monocromo.svg](09_UX_UI/02_Identidad_Visual/Logo_monocromo.svg)
- [09_UX_UI/02_Identidad_Visual/Logo_principal.png](09_UX_UI/02_Identidad_Visual/Logo_principal.png)
- [09_UX_UI/02_Identidad_Visual/Logo_principal.svg](09_UX_UI/02_Identidad_Visual/Logo_principal.svg)
- [09_UX_UI/02_Identidad_Visual/Uso_correcto_e_incorrecto.png](09_UX_UI/02_Identidad_Visual/Uso_correcto_e_incorrecto.png)
- [09_UX_UI/03_Design_System/Biblioteca_visual.png](09_UX_UI/03_Design_System/Biblioteca_visual.png)
- [09_UX_UI/03_Design_System/SISTEMA_DE_DISENO.md](09_UX_UI/03_Design_System/SISTEMA_DE_DISENO.md)
- [09_UX_UI/04_Flujos/INVENTARIO_DE_INTERFACES.xlsx](09_UX_UI/04_Flujos/INVENTARIO_DE_INTERFACES.xlsx)
- [09_UX_UI/04_Flujos/Mapa_de_interacciones.md](09_UX_UI/04_Flujos/Mapa_de_interacciones.md)
- [09_UX_UI/04_Flujos/UX-01_Mapa_de_recorridos.png](09_UX_UI/04_Flujos/UX-01_Mapa_de_recorridos.png)
- [09_UX_UI/05_Wireframes/UI-001_wireframe.png](09_UX_UI/05_Wireframes/UI-001_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-002_wireframe.png](09_UX_UI/05_Wireframes/UI-002_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-003_wireframe.png](09_UX_UI/05_Wireframes/UI-003_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-004_wireframe.png](09_UX_UI/05_Wireframes/UI-004_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-005_wireframe.png](09_UX_UI/05_Wireframes/UI-005_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-006_wireframe.png](09_UX_UI/05_Wireframes/UI-006_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-007_wireframe.png](09_UX_UI/05_Wireframes/UI-007_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-008_wireframe.png](09_UX_UI/05_Wireframes/UI-008_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-009_wireframe.png](09_UX_UI/05_Wireframes/UI-009_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-010_wireframe.png](09_UX_UI/05_Wireframes/UI-010_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-011_wireframe.png](09_UX_UI/05_Wireframes/UI-011_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-012_wireframe.png](09_UX_UI/05_Wireframes/UI-012_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-013_wireframe.png](09_UX_UI/05_Wireframes/UI-013_wireframe.png)
- [09_UX_UI/05_Wireframes/UI-014_wireframe.png](09_UX_UI/05_Wireframes/UI-014_wireframe.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-001.png](09_UX_UI/06_Alta_Fidelidad/UI-001.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-001A.png](09_UX_UI/06_Alta_Fidelidad/UI-001A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-001B.png](09_UX_UI/06_Alta_Fidelidad/UI-001B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-001C.png](09_UX_UI/06_Alta_Fidelidad/UI-001C.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-001D.png](09_UX_UI/06_Alta_Fidelidad/UI-001D.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-002.png](09_UX_UI/06_Alta_Fidelidad/UI-002.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-002A.png](09_UX_UI/06_Alta_Fidelidad/UI-002A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-002B.png](09_UX_UI/06_Alta_Fidelidad/UI-002B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-002C.png](09_UX_UI/06_Alta_Fidelidad/UI-002C.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-003.png](09_UX_UI/06_Alta_Fidelidad/UI-003.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-004.png](09_UX_UI/06_Alta_Fidelidad/UI-004.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-004A.png](09_UX_UI/06_Alta_Fidelidad/UI-004A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-004B.png](09_UX_UI/06_Alta_Fidelidad/UI-004B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-004C.png](09_UX_UI/06_Alta_Fidelidad/UI-004C.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-004D.png](09_UX_UI/06_Alta_Fidelidad/UI-004D.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-005.png](09_UX_UI/06_Alta_Fidelidad/UI-005.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-006.png](09_UX_UI/06_Alta_Fidelidad/UI-006.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-006A.png](09_UX_UI/06_Alta_Fidelidad/UI-006A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-006B.png](09_UX_UI/06_Alta_Fidelidad/UI-006B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-007.png](09_UX_UI/06_Alta_Fidelidad/UI-007.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-007A.png](09_UX_UI/06_Alta_Fidelidad/UI-007A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-008.png](09_UX_UI/06_Alta_Fidelidad/UI-008.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-008A.png](09_UX_UI/06_Alta_Fidelidad/UI-008A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009.png](09_UX_UI/06_Alta_Fidelidad/UI-009.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009A.png](09_UX_UI/06_Alta_Fidelidad/UI-009A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009B.png](09_UX_UI/06_Alta_Fidelidad/UI-009B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009C.png](09_UX_UI/06_Alta_Fidelidad/UI-009C.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009D.png](09_UX_UI/06_Alta_Fidelidad/UI-009D.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009E.png](09_UX_UI/06_Alta_Fidelidad/UI-009E.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009F.png](09_UX_UI/06_Alta_Fidelidad/UI-009F.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009G.png](09_UX_UI/06_Alta_Fidelidad/UI-009G.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-009H.png](09_UX_UI/06_Alta_Fidelidad/UI-009H.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-010.png](09_UX_UI/06_Alta_Fidelidad/UI-010.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-011.png](09_UX_UI/06_Alta_Fidelidad/UI-011.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-011A.png](09_UX_UI/06_Alta_Fidelidad/UI-011A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-011B.png](09_UX_UI/06_Alta_Fidelidad/UI-011B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-012.png](09_UX_UI/06_Alta_Fidelidad/UI-012.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-012A.png](09_UX_UI/06_Alta_Fidelidad/UI-012A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-012B.png](09_UX_UI/06_Alta_Fidelidad/UI-012B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013.png](09_UX_UI/06_Alta_Fidelidad/UI-013.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013A.png](09_UX_UI/06_Alta_Fidelidad/UI-013A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013B.png](09_UX_UI/06_Alta_Fidelidad/UI-013B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013C.png](09_UX_UI/06_Alta_Fidelidad/UI-013C.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013D.png](09_UX_UI/06_Alta_Fidelidad/UI-013D.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013E.png](09_UX_UI/06_Alta_Fidelidad/UI-013E.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013F.png](09_UX_UI/06_Alta_Fidelidad/UI-013F.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-013G.png](09_UX_UI/06_Alta_Fidelidad/UI-013G.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-014.png](09_UX_UI/06_Alta_Fidelidad/UI-014.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-014A.png](09_UX_UI/06_Alta_Fidelidad/UI-014A.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-014B.png](09_UX_UI/06_Alta_Fidelidad/UI-014B.png)
- [09_UX_UI/06_Alta_Fidelidad/UI-014C.png](09_UX_UI/06_Alta_Fidelidad/UI-014C.png)
- [09_UX_UI/07_Prototipo/LEEME.md](09_UX_UI/07_Prototipo/LEEME.md)
- [09_UX_UI/07_Prototipo/PROTOTIPO_NAVEGABLE.pdf](09_UX_UI/07_Prototipo/PROTOTIPO_NAVEGABLE.pdf)
- [09_UX_UI/08_Exportaciones/01_acceso_y_registro.png](09_UX_UI/08_Exportaciones/01_acceso_y_registro.png)
- [09_UX_UI/08_Exportaciones/02_mantenimiento_y_plan.png](09_UX_UI/08_Exportaciones/02_mantenimiento_y_plan.png)
- [09_UX_UI/08_Exportaciones/03_control_y_privacidad.png](09_UX_UI/08_Exportaciones/03_control_y_privacidad.png)
- [09_UX_UI/08_Exportaciones/04_estados.png](09_UX_UI/08_Exportaciones/04_estados.png)
- [09_UX_UI/08_Exportaciones/05_wireframes.png](09_UX_UI/08_Exportaciones/05_wireframes.png)
- [09_UX_UI/08_Exportaciones/06_primer_recorrido.png](09_UX_UI/08_Exportaciones/06_primer_recorrido.png)
- [09_UX_UI/08_Exportaciones/procedimiento_01.png](09_UX_UI/08_Exportaciones/procedimiento_01.png)
- [09_UX_UI/08_Exportaciones/procedimiento_02.png](09_UX_UI/08_Exportaciones/procedimiento_02.png)
- [09_UX_UI/08_Exportaciones/procedimiento_03.png](09_UX_UI/08_Exportaciones/procedimiento_03.png)
- [09_UX_UI/08_Exportaciones/procedimiento_04.png](09_UX_UI/08_Exportaciones/procedimiento_04.png)
- [09_UX_UI/08_Exportaciones/procedimiento_05.png](09_UX_UI/08_Exportaciones/procedimiento_05.png)
- [09_UX_UI/08_Exportaciones/procedimiento_06.png](09_UX_UI/08_Exportaciones/procedimiento_06.png)
- [09_UX_UI/08_Exportaciones/procedimiento_07.png](09_UX_UI/08_Exportaciones/procedimiento_07.png)
- [09_UX_UI/08_Exportaciones/procedimiento_08.png](09_UX_UI/08_Exportaciones/procedimiento_08.png)
- [09_UX_UI/08_Exportaciones/procedimiento_09.png](09_UX_UI/08_Exportaciones/procedimiento_09.png)
- [09_UX_UI/08_Exportaciones/procedimiento_10.png](09_UX_UI/08_Exportaciones/procedimiento_10.png)
- [09_UX_UI/09_Auditoria_Visual/AUDITORIA_VISUAL.md](09_UX_UI/09_Auditoria_Visual/AUDITORIA_VISUAL.md)
- [09_UX_UI/DOC-010_Diseno_UX_UI.docx](09_UX_UI/DOC-010_Diseno_UX_UI.docx)
- [09_UX_UI/DOC-010_Diseno_UX_UI.pdf](09_UX_UI/DOC-010_Diseno_UX_UI.pdf)

### 10 Seguridad y Privacidad

- [10_Seguridad_y_Privacidad/DIA-1001_Fronteras_de_confianza.png](10_Seguridad_y_Privacidad/DIA-1001_Fronteras_de_confianza.png)
- [10_Seguridad_y_Privacidad/DIA-1001_Fronteras_de_confianza.svg](10_Seguridad_y_Privacidad/DIA-1001_Fronteras_de_confianza.svg)
- [10_Seguridad_y_Privacidad/DOC-011_Seguridad_y_privacidad.docx](10_Seguridad_y_Privacidad/DOC-011_Seguridad_y_privacidad.docx)
- [10_Seguridad_y_Privacidad/DOC-011_Seguridad_y_privacidad.pdf](10_Seguridad_y_Privacidad/DOC-011_Seguridad_y_privacidad.pdf)
- [10_Seguridad_y_Privacidad/MATRICES_SEGURIDAD_Y_ACCESO.xlsx](10_Seguridad_y_Privacidad/MATRICES_SEGURIDAD_Y_ACCESO.xlsx)

### 11 Aseguramiento de Calidad

- [11_Aseguramiento_de_Calidad/CASOS_Y_COBERTURA.xlsx](11_Aseguramiento_de_Calidad/CASOS_Y_COBERTURA.xlsx)
- [11_Aseguramiento_de_Calidad/DOC-012_Plan_maestro_de_calidad_y_pruebas.docx](11_Aseguramiento_de_Calidad/DOC-012_Plan_maestro_de_calidad_y_pruebas.docx)
- [11_Aseguramiento_de_Calidad/DOC-012_Plan_maestro_de_calidad_y_pruebas.pdf](11_Aseguramiento_de_Calidad/DOC-012_Plan_maestro_de_calidad_y_pruebas.pdf)

### 12 Manuales

- [12_Manuales/Administrador/DOC-015_Manual_de_administrador.docx](12_Manuales/Administrador/DOC-015_Manual_de_administrador.docx)
- [12_Manuales/Administrador/DOC-015_Manual_de_administrador.pdf](12_Manuales/Administrador/DOC-015_Manual_de_administrador.pdf)
- [12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.docx](12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.docx)
- [12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.pdf](12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.pdf)
- [12_Manuales/Funcional/DOC-022_Manual_funcional.docx](12_Manuales/Funcional/DOC-022_Manual_funcional.docx)
- [12_Manuales/Funcional/DOC-022_Manual_funcional.pdf](12_Manuales/Funcional/DOC-022_Manual_funcional.pdf)
- [12_Manuales/Identidad_Visual/DOC-021_Guia_de_identidad_visual.docx](12_Manuales/Identidad_Visual/DOC-021_Guia_de_identidad_visual.docx)
- [12_Manuales/Identidad_Visual/DOC-021_Guia_de_identidad_visual.pdf](12_Manuales/Identidad_Visual/DOC-021_Guia_de_identidad_visual.pdf)
- [12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.docx](12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.docx)
- [12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.pdf](12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.pdf)
- [12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.docx](12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.docx)
- [12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.pdf](12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.pdf)
- [12_Manuales/Operacion/DOC-016_Manual_de_operacion.docx](12_Manuales/Operacion/DOC-016_Manual_de_operacion.docx)
- [12_Manuales/Operacion/DOC-016_Manual_de_operacion.pdf](12_Manuales/Operacion/DOC-016_Manual_de_operacion.pdf)
- [12_Manuales/Seguridad/DOC-019_Manual_de_seguridad.docx](12_Manuales/Seguridad/DOC-019_Manual_de_seguridad.docx)
- [12_Manuales/Seguridad/DOC-019_Manual_de_seguridad.pdf](12_Manuales/Seguridad/DOC-019_Manual_de_seguridad.pdf)
- [12_Manuales/Tecnico/DOC-014_Manual_tecnico.docx](12_Manuales/Tecnico/DOC-014_Manual_tecnico.docx)
- [12_Manuales/Tecnico/DOC-014_Manual_tecnico.pdf](12_Manuales/Tecnico/DOC-014_Manual_tecnico.pdf)
- [12_Manuales/Usuario/DOC-013_Manual_de_usuario.docx](12_Manuales/Usuario/DOC-013_Manual_de_usuario.docx)
- [12_Manuales/Usuario/DOC-013_Manual_de_usuario.pdf](12_Manuales/Usuario/DOC-013_Manual_de_usuario.pdf)

### 13 Cierre del Proyecto

- [13_Cierre_del_Proyecto/AUDITORIA_DE_ARCHIVOS.md](13_Cierre_del_Proyecto/AUDITORIA_DE_ARCHIVOS.md)
- [13_Cierre_del_Proyecto/DOC-023_Cierre_documental.docx](13_Cierre_del_Proyecto/DOC-023_Cierre_documental.docx)
- [13_Cierre_del_Proyecto/DOC-023_Cierre_documental.pdf](13_Cierre_del_Proyecto/DOC-023_Cierre_documental.pdf)
- [13_Cierre_del_Proyecto/EXPEDIENTE_CONSOLIDADO.pdf](13_Cierre_del_Proyecto/EXPEDIENTE_CONSOLIDADO.pdf)

### 14 Presentacion Ejecutiva

- [14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pdf](14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pdf)
- [14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pptx](14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pptx)
- [14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pdf](14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pdf)
- [14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pptx](14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pptx)

### 15 Referencias

- [15_Referencias/REFERENCIAS.md](15_Referencias/REFERENCIAS.md)

### Raíz

- [INDICE_GENERAL.md](INDICE_GENERAL.md)
