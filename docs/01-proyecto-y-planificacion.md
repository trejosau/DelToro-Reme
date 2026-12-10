# 01 · Proyecto y planificación

[Índice general](../README.md) · [02](02-analisis-y-requerimientos.md) · [03](03-diseno-y-arquitectura.md) · [04](04-seguridad-calidad-y-pruebas.md) · [05](05-manual-de-usuario.md) · [06](06-manual-tecnico.md)

[Introducción, problema y justificación](#introducción-problema-y-justificación) · [Objetivo general y objetivos específicos](#objetivo-general-y-objetivos-específicos) · [Alcance, público y límites](#alcance-público-y-límites) · [Equipo, metodología, cronograma y viabilidad](#equipo-metodología-cronograma-y-viabilidad) · [Riesgos, implantación futura y resultados esperados](#riesgos-implantación-futura-y-resultados-esperados) · [Cierre y próximos cortes](#cierre-y-próximos-cortes) · [Documentos de proyecto incorporados](#documentos-de-proyecto-incorporados) · [Matrices de proyecto](#matrices-de-proyecto) · [Verificaciones anteriores del expediente](#verificaciones-anteriores-del-expediente)

## Introducción, problema y justificación

FitPilot estudia cómo reunir actividad, mantenimiento energético y entrenamiento en una misma experiencia móvil. La hipótesis es que una persona con horarios cambiantes puede interpretar mejor sus registros y reorganizar su semana si ve el origen de cada sugerencia y puede decidir cuándo aplicarla. La investigación compara Strava, MyFitnessPal y Fitbod y conserva perfiles, procesos y un modelo de negocio hipotéticos. La especificación v0.2 presenta el [análisis de producto](../../FitPilot.pdf#page=3).

## Objetivo general y objetivos específicos

Elaborar un expediente conceptual que permita decidir qué construir, cómo verificarlo y cuáles son los límites de la orientación que ofrecería FitPilot.

| ID | Objetivo específico | Evidencia |
| --- | --- | --- |
| OBJ-001 | Configurar perfil y registrar actividad manual. | [RF-001 a RF-005](02-analisis-y-requerimientos.md) y [procedimientos de uso](05-manual-de-usuario.md). |
| OBJ-002 | Consultar y comprender un intervalo aproximado de mantenimiento. | [RF-006 y RF-007](02-analisis-y-requerimientos.md), [diseño de IA](03-diseno-y-arquitectura.md#inteligencia-artificial) y [casos diseñados](04-seguridad-calidad-y-pruebas.md). |
| OBJ-003 | Consultar, registrar y adaptar sesiones del plan semanal. | [RF-008 a RF-010 y RF-012](02-analisis-y-requerimientos.md) y [guía de uso](05-manual-de-usuario.md). |
| OBJ-004 | Decidir sobre cada propuesta, el consentimiento y los datos personales. | [RF-011 a RF-014](02-analisis-y-requerimientos.md), [seguridad](04-seguridad-calidad-y-pruebas.md) y [operación prevista](06-manual-tecnico.md). |
| OBJ-005 | Integrar un expediente localizable con criterios verificables. | [Índice general](../README.md) y cierre documental incorporado en este capítulo. |

## Alcance, público y límites

La entrega abarca investigación, planificación, especificación, diseño conceptual, prototipo, controles, casos diseñados y manuales. El público de 18 años o mayor, México y el español son hipótesis de diseño. El MVP propuesto cubre cuenta, perfil, actividad e historial, intervalo energético, plan semanal, entrenador optativo, privacidad y ayuda. La integración de wearables, el modelo comercial y el ajuste energético adicional quedan para evaluación. Diagnóstico, prescripción, menores, diario alimentario, pagos, red social, fotos corporales y consola administrativa quedan fuera del MVP.

## Equipo, metodología, cronograma y viabilidad

La dirección organiza el trabajo por entregables. Negocio estabiliza la ERS y diseño, datos, IA, seguridad y calidad trabajan sobre esa versión. Se revisan los cambios mediante RACI, dependencias, riesgos, criterios y evidencias. La autoridad de aceptación está pendiente de confirmación.

### Equipo y responsabilidades

**FitPilot · 0.1 · 2026-12-09**

| Integrante | Rol oficial | Responsabilidad asignada |
|---|---|---|
| Alberto Getsemani Trejo Saucedo | Project Manager | Liderazgo, alcance, gobierno, costos, cronograma, integración y cierre. |
| Saul Ernesto Sanchez Lopez | Full Stack Developer | Arquitectura conceptual, evaluación de alternativas, datos, IA y manuales técnicos. |
| Axel Espinoza Blanco | Diseñador UX/UI | Investigación, identidad, sistema de diseño, visuales, prototipo y manual de usuario. |
| Aozmar Azael Garcia Candela | Product Owner | Mercado, definición de producto, MVP, ERS, priorización y trazabilidad. |
| Felix | Responsable de calidad, riesgos y seguridad | Riesgos, controles, privacidad, auditorías y estrategia de pruebas. |

Las funciones son asignaciones propuestas. Product Owner coordina la secuencia de valor. Full Stack Developer es responsable técnico del diseño conceptual. Los cinco roles participan en las revisiones transversales según la [matriz RACI](../04_Direccion_del_Proyecto/DOC-031_Planificacion_y_matrices.xlsx). Los roles del equipo son independientes de los permisos de usuario descritos en seguridad. El material documental se elaboró con asistencia de herramientas.

Los hitos de referencia son D15 para la especificación, D34 para el artefacto visual y D46 para verificación y entrega. Los días hábiles son relativos a D0. La presentación ejecutiva registra un presupuesto base documental de 203 665 MXN como escenario de planificación. La viabilidad técnica del diseño depende de validar contratos y degradación. La viabilidad económica del producto depende de demanda y costos de uso. La viabilidad operativa depende de hábitos de registro, soporte y validaciones especializadas.

![Estructura de desglose del trabajo](../04_Direccion_del_Proyecto/DOC-032_EDT.png)

[Abrir SVG a tamaño completo](../04_Direccion_del_Proyecto/DOC-032_EDT.svg).

![Cronograma documental e hitos relativos](../04_Direccion_del_Proyecto/DOC-032_Gantt.png)

[Abrir SVG a tamaño completo](../04_Direccion_del_Proyecto/DOC-032_Gantt.svg).

![Organigrama de FitPilot](../04_Direccion_del_Proyecto/DOC-032_Organigrama.png)

[Abrir SVG a tamaño completo](../04_Direccion_del_Proyecto/DOC-032_Organigrama.svg).

## Riesgos, implantación futura y resultados esperados

El registro conserva 18 riesgos con tratamiento inicial y residual. Las prioridades abarcan interpretación energética, recomendaciones de esfuerzo, contexto de IA, privacidad, autorización y consistencia documental. Antes de construir se propone confirmar mercado y elegibilidad, validar método y lenguaje con especialistas, revisar privacidad, accesibilidad y uso con participantes, y resolver presupuesto y aceptación. Los resultados de producto siguen sujetos a esas validaciones.

![Mapa de exposición inicial de riesgos](../05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.png)

[Abrir SVG a tamaño completo](../05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.svg).

## Cierre y próximos cortes

El cierre v0.1 registra un expediente elaborado y pendiente de aceptación formal. El v0.2 reúne la especificación de producto, las vistas de diseño y una demostración de navegación. El siguiente corte puede incorporar la revisión de especialistas, los hallazgos con participantes y la edición nativa de Figma cuando haya acceso con permisos. La presentación ejecutiva y la demostración se conservan completas.

- DOC-024 · Presentación ejecutiva · [PDF](../14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pdf) · [PPTX editable](../14_Presentacion_Ejecutiva/DOC-024_Presentacion_ejecutiva.pptx).
- DOC-025 · Presentación del prototipo · [PDF](../14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pdf) · [PPTX editable](../14_Presentacion_Ejecutiva/DOC-025_Presentacion_del_prototipo.pptx).
- [Expediente consolidado v0.1](../13_Cierre_del_Proyecto/EXPEDIENTE_CONSOLIDADO.pdf).
- [Especificación de producto v0.2, 50 páginas](../../FitPilot.pdf#page=1).
- [Diagramas de dirección en PDF](../04_Direccion_del_Proyecto/DOC-032_Diagramas_de_direccion.pdf).

## Documentos de proyecto incorporados

### DOC-002 · Acta de constitución y definición

Edición original en [Word](../01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.docx) y [PDF](../01_Inicio_del_Proyecto/DOC-002_Acta_de_constitucion.pdf).

*DOC-002   ·   Versión 0.1   ·   2026-12-09   ·   Elaborado*

*Responsable asignado   Alberto Getsemani Trejo Saucedo*

*Revisión propuesta   Aozmar Azael Garcia Candela*

*Elaboración material asistida. Aprobación formal pendiente de validación.*

*Historial · 0.1 · Primera edición material del documento.*

#### 1. Resumen ejecutivo

FitPilot propone una experiencia móvil que presenta estimaciones de energía de mantenimiento, organiza una semana de entrenamiento y explica ajustes según registros cotidianos. La persona revisa y decide los cambios. La entrega autorizada por el encargo es un expediente conceptual anterior a cualquier implementación. La gerencia documental corresponde a Alberto Getsemani Trejo Saucedo, con propuesta de revisión funcional de Aozmar Azael Garcia Candela y revisión de calidad de Felix. La autoridad formal de patrocinio y aceptación requiere confirmación.

#### 2. Antecedentes, problema y justificación

Las personas que desean mejorar su condición física pueden disponer de datos de actividad, metas y tiempo, sin contar con una manera clara de convertirlos en una semana practicable. La hipótesis de proyecto es que reunir registros y mostrar de dónde surge cada ajuste mejora la comprensión y el control percibido. Permanecen abiertas la frecuencia real del problema, la demanda y la disposición de pago. Diseñar antes de construir permite detectar contradicciones en los datos, probar la comprensión del lenguaje y documentar condiciones de seguridad antes de exponer a personas a recomendaciones.

#### 3. Solución, visión y misión

La solución propuesta combina captura manual de datos y actividad, cálculo conceptual de un rango de mantenimiento, un plan semanal revisable y orientación conversacional con límites de contexto. La visión es que las personas puedan sostener decisiones de fitness de acuerdo con su disponibilidad y entender por qué cambian las sugerencias. La misión es convertir registros cotidianos en tendencias, planes y propuestas que la persona pueda comprender, ajustar y controlar.

#### 4. Objetivos SMART y medición

- OBJ-001 · Perfil y registro. Al consolidar la ERS, cubrir el 100 % de los escenarios principales de configuración y captura manual identificados en ella, con caso de uso, criterio y prueba diseñada. Medir mediante la matriz de trazabilidad.

- OBJ-002 · Estimación. Al cerrar el diseño de IA, especificar el rango, su explicación, los casos de insuficiencia y las condiciones de abstención con al menos un caso de prueba diseñado por cada comportamiento. Medir por el catálogo de pruebas.

- OBJ-003 · Plan. Al consolidar el diseño visual, representar la creación del plan y su adaptación, además de confirmación y rechazo, en el 100 % de los recorridos definidos como imprescindibles. Medir por mapa de flujos y visuales.

- OBJ-004 · Control y privacidad. Antes del informe de cierre, vincular el 100 % de los requisitos de control de datos y las restricciones de seguridad con su tratamiento, criterio y prueba propuesta. Medir mediante cruce de ERS, seguridad, riesgos y calidad.

- OBJ-005 · Expediente. Al cierre documental, poder localizar por el índice las 16 carpetas exigidas y vincular cada entregable principal con archivo, responsable y estado verificable. Medir por muestreo de enlaces, comparación del inventario con el disco y registro de excepciones.

Los porcentajes son criterios de aceptación documental. La comprensión del rango y la capacidad de completar recorridos podrán evaluarse posteriormente con usuarios. La seguridad o el rendimiento de una implementación requieren evidencia propia.

#### 5. Alcance, restricciones y exclusiones

El alcance documental incluye investigación, acta, dirección, ERS, diseño y modelos, UX visual, riesgos, seguridad, pruebas diseñadas, manuales y cierre. Los límites del producto propuesto comprenden perfil personal, captura manual, estimación aproximada de mantenimiento, plan semanal adaptable, entrenador virtual de orientación y gestión de privacidad. El alcance inicial adopta México y personas de 18 años o mayores como supuestos modificables.

El encargo excluye una aplicación real y sus conexiones, autenticación real, almacenamiento real y pruebas de software inexistente. Se excluyen de la propuesta inicial diagnósticos, prescripciones, monitorización clínica, redes sociales y monetización habilitada. La sincronización con dispositivos queda como opción posterior sujeta a demanda, calidad de datos y consentimiento. Se excluyen fechas académicas, tarifas contratadas y horas realizadas por el equipo por ausencia de confirmación.

#### 6. Hitos relativos y presupuesto

La ventana documental base es el escenario relativo de la EDT. D15 representa el cierre del paquete de especificación. D34 representa el artefacto visual de referencia. D46 representa la verificación y entrega documental propuesta. Estos días son posiciones de planificación de duración hábil, contadas desde D0 como origen. El plan maestro y su libro XLSX son las fuentes de la red y del presupuesto documental. La tasa de oportunidad, reserva, capacidad y fechas quedan como hipótesis. Cualquier inversión externa exige un análisis y una autorización propios.

#### 7. Viabilidad

- Técnica. Es viable especificar una captura manual, separar reglas del motor conversacional y describir respuestas degradadas. El rendimiento, interoperabilidad y estabilidad siguen sujetos a verificación de una eventual construcción.

- Económica. El esfuerzo documental se puede comparar por escenarios monetarios sin asumir compras. La economía de producto depende de adquisición, retención, uso de IA y evidencia de interés comercial.

- Operativa. La captura manual evita depender de sincronización inicialmente y facilita procedencia. Mantener registros frecuentes representa fricción que requiere investigación de uso. La operación real necesita roles, soporte y supervisión de escalamiento.

- Legal. México es una opción de trabajo y debe confirmarse. El diseño requiere revisión jurídica de bases de tratamiento, aviso, permisos, transferencias, conservación y derechos antes de una eventual operación. Los límites de salud requieren validación profesional independiente.

- Temporal. El modelo de duración utiliza precedencias y días relativos. Los recursos compartidos, permisos visuales y disponibilidad de validadores pueden cambiar la proyección. No existe fecha de entrega comprometida.

#### 8. Riesgos iniciales y factores de éxito

- Interpretación de estimaciones como instrucciones nutricionales. Probabilidad media e impacto alto como valoración inicial. Mostrar el rango, fuentes de incertidumbre y condiciones de abstención con lenguaje explícito.

- Exposición de datos de actividad, peso o conversación. Probabilidad media e impacto alto como valoración inicial. Minimizar campos, delimitar acceso y documentar consentimiento y eliminación.

- Deriva entre requisitos, manuales y pantallas. Probabilidad media e impacto alto como valoración inicial. Congelar una versión de referencia, usar IDs estables y cruzar capturas, etiquetas y casos.

Factores críticos son una fuente maestra, aceptación medible, roles claros, límites de IA verificables y recorridos visuales consistentes. Los tratamientos detallados corresponden al registro de riesgos.

#### 9. Stakeholders y autoridad

Gestionar de cerca a Alberto, Aozmar y Felix por su incidencia en alcance, valor y calidad. Involucrar a Saul y Axel en decisiones que dependan de diseño técnico y visual. Considerar a usuarios objetivo como perfil de investigación eventual. Toda asesoría externa se presenta como relación futura por confirmar. Consultar DOC-030 Stakeholders para el mapa propuesto.

Para una aceptación formal, el acta definitiva debe indicar persona facultada, alcance de la decisión, evidencia y fecha. Estado actual de constitución documental: propuesta elaborada. Estado de aprobación: pendiente de validación. Esta asignación no registra firmas ni trabajo personalmente realizado.

#### 10. Referencias y documentos relacionados

Encargo de FitPilot suministrado por el solicitante. Project Management Institute (2025). Guía del PMBOK®, 8.ª edición, ficha pública. https://www.pmi.org/es-419/standards/pmbok

Project Management Institute (2021). 12 Principles of Project Management. Referencia pública histórica del formato de charter de la Skill. https://www.pmi.org/-/media/pmi/documents/public/pdf/pmbok-standards/12-project-management-principles.pdf

DOC-001 Control documental, DOC-003 Investigación y negocio, DOC-005 Plan maestro, DOC-030 Stakeholders y REGISTRO_SUPUESTOS.xlsx.

### DOC-003 · Investigación y análisis del negocio

Edición original en [Word](../02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.docx) y [PDF](../02_Investigacion_y_Negocio/DOC-003_Investigacion_y_negocio.pdf).

DOC-003  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Aozmar Azael Garcia Candela  
Revisión propuesta · Axel Espinoza Blanco  
Estado · Elaborado · pendiente de validación

#### Alcance y método

Investigación secundaria sobre México como supuesto SUP-001 y personas adultas como SUP-002. La comparación usa páginas de producto y ayuda del proveedor, el estudio profesional de ACSM y la estadística oficial de INEGI. La evaluación visual describe patrones publicados por los proveedores. Se propone contrastarla con pruebas de tareas y análisis directo de pantallas según acceso.

#### Mercado y tendencias

MOPRADEF 2025 estimó que 41.7 % de la población de 12 años y más realizó actividad física durante su tiempo libre en México. La edición amplió cobertura y edades. El valor sirve para contextualizar la actividad física y carece de la segmentación necesaria para dimensionar compradores de FitPilot.

La encuesta profesional de ACSM colocó las apps móviles de ejercicio en cuarto lugar para 2026 y segundo en su pronóstico para 2027. Su método describe expectativas de profesionales del sector. Hipótesis de producto: el registro manual ofrece señal suficiente para validar utilidad antes de invertir en integración con wearables.

#### Benchmark funcional y visual

*Tabla 1. Comparación de funciones y patrones de interacción*

| Producto | Foco verificado | Patrón observado en material oficial | Implicación para FitPilot |
| --- | --- | --- | --- |
| Strava | Registro deportivo, progreso y actividad recomendada con Instant Workouts en suscripción. | Feed de actividad, tarjeta de recomendación y análisis detallado. | Dar entrada directa a plan y actividad. La personalización deportiva ya existe en el mercado. |
| MyFitnessPal | Registro de alimentación, objetivos, rutinas en planes de pago y Nutrition Coach. | Diario como pantalla de trabajo y asistencia conversacional contextual. | Separar el mantenimiento estimado de metas de consumo. Evitar diario alimentario en MVP. |
| Fitbod | Entrenamientos de fuerza personalizados a partir del objetivo, experiencia, equipo, historial y recuperación estimada. | Configuración del perfil de entrenamiento, rutina operable y ajuste de ejercicios. | Hacer visibles las restricciones consideradas, la semana completa y el efecto antes de confirmar. |

Oportunidad a validar: conectar actividad registrada, interpretación del mantenimiento y reorganización semanal bajo un mismo control. Diferenciación específica: el entrenador explica una propuesta, la persona revisa su alcance y el cambio se escribe al confirmar la versión vigente. Evitar una promesa de ventaja exclusiva.

#### Segmentación y perfiles hipotéticos

*Tabla 2. Usuarios y compradores propuestos*

| Perfil | Comportamiento y necesidad | JTBD y evidencia futura |
| --- | --- | --- |
| Mar, 29 · persona usuaria principal y probable compradora | Se ejercita cuando su horario se lo permite. Combina pasos y rutinas en casa. Quiere poca captura manual. | Cuando cambian mis turnos, quiero mover lo pendiente para seguir una semana viable. Medir si identifica qué queda igual y qué cambia. |
| Dani, 37 · persona usuaria secundaria y probable compradora | Registra peso de forma intermitente. Puede interpretar una cifra como obligación. | Cuando leo mi progreso, quiero separar tendencia y variación normal para entender por qué el cálculo tiene un intervalo. Medir comprensión por reformulación. |
| Luis, 25 · usuario ocasional, comprador incierto | Ya registra deporte en otra app. Busca estructura complementaria con equipo limitado. | Cuando termino mi deporte, quiero registrarlo y evitar repetir carga innecesaria. Medir si el registro manual justifica cambiar de hábito. |

Mapa de empatía hipótesis. Mar piensa «mi semana volvió a cambiar», ve sesiones que se traslapan, siente frustración y mueve la rutina en notas. Dani ve cifras discordantes, piensa «¿cuál es mi meta?», siente incertidumbre y consulta varios días. Diseñar para responder a control y claridad, luego verificar las hipótesis.

#### PESTEL y FODA

*Tabla 3. Factores externos y respuesta*

| Factor | Implicación propuesta |
| --- | --- |
| Político | La autoridad y procedimientos de privacidad deben comprobarse con asesoría antes de una implementación en México. |
| Económico | Costos variables de IA, correo y uso de nube. Validar intención de pago antes de introducir un muro de pago. |
| Social | Estigma corporal, diversidad de experiencias y horarios. Evitar lenguaje evaluativo del cuerpo y comparaciones. |
| Tecnológico | Dependencia de proveedores y madurez de wearables. Mantener captura manual y degradación sin IA. |
| Ecológico | Limitar peticiones innecesarias al modelo y revisar el uso de almacenamiento durante un piloto eventual. |
| Legal | Tratamiento de datos, avisos y alcance de recomendaciones requieren dictamen jurídico especializado. |

*Tabla 4. Hallazgos FODA*

| Tipo | Hallazgo | Decisión |
| --- | --- | --- |
| Fortaleza propuesta | Energía, actividad y plan conectados por un perfil y un control de cambios. | Probar la comprensión del vínculo entre registros y sugerencias. |
| Debilidad | Registro manual, sesgo de autoinforme y utilidad limitada al inicio. | Reutilizar registros previos y representar la ausencia de datos. |
| Oportunidad | Interés profesional en apps de ejercicio y dispositivos portables. | Validar primero el registro manual, considerar importación después. |
| Amenaza | Competidores consolidados y recomendaciones interpretadas como prescripciones. | Acotar promesas, diferenciar con explicaciones y derivar situaciones de riesgo. |

Estrategias FO: probar si un recorrido integrado aporta valor frente a herramientas dispersas. DO: probar formularios breves y registrar su abandono. FA: distinguir estimación, tendencia y plan con mensajes explícitos. DA: posponer cobros, wearables y ajuste energético activo si la evidencia es insuficiente.

#### Propuesta de valor y modelo de negocio

*Tabla 5. Value Proposition Canvas*

| Trabajo o dolor | Aliviador | Resultado por observar |
| --- | --- | --- |
| Acomodar sesiones cuando baja la disponibilidad | Vista previa conserva completadas y adapta pendientes | La persona identifica y decide el cambio antes de guardarlo. |
| Interpretar estimaciones discordantes | Intervalo, método y fecha de los datos | La persona diferencia kcal de mantenimiento y objetivo alimentario. |
| Evitar que se pierdan registros de una semana | Historial explícito y corrección con fuente y unidad | La persona detecta vacíos y corrige el registro original. |

*Tabla 6. Business Model Canvas · hipótesis*

| Bloque | Propuesta |
| --- | --- |
| Segmentos | Personas adultas que entrenan de forma recreativa y ajustan su semana con frecuencia. |
| Valor | Estimación entendible, plan viable y confirmación de cambios. |
| Canales | Distribución móvil eventual y contenido educativo en español. |
| Relación | Autoservicio con ayuda contextual y soporte de cuenta. |
| Ingresos | Explorar suscripción futura por análisis avanzados sin poner detrás del pago funciones de privacidad ni avisos. |
| Recursos | Catálogo validado, diseño, métodos, infraestructura y criterio experto. |
| Actividades | Mantener planificador, revisar seguridad y estudiar comprensión. |
| Socios | Potenciales proveedores de identidad e IA y validadores especializados, sin acuerdos asumidos. |
| Costos | Diseño, validación clínica/deportiva y jurídica, soporte, nube y proveedor IA. |

#### Procesos y roadmap

![DIA-201_AS-IS](../02_Investigacion_y_Negocio/DIA-201_AS-IS.png)

*Figura 1. DIA-201 · Vista AS-IS hipotética.*

![DIA-202_TO-BE](../02_Investigacion_y_Negocio/DIA-202_TO-BE.png)

*Figura 2. DIA-202 · Vista TO-BE con alternativa y confirmación.*

MVP: acceso, perfil, actividad e historial, estimación informativa, tendencias condicionadas, plan, entrenador optativo y privacidad. Después de un piloto eventual: importación wearable, preferencias avanzadas y análisis histórico. Ajustes energéticos activos requieren método y datos adicionales validados. Se excluyen perfiles de menores, tratamientos, pagos, red social y venta de datos. Reglas RN-001 a RN-012 y priorización detallada en DOC-004.

#### Referencias y documentos relacionados

INEGI. (2026). MOPRADEF 2025. https://inegi.org.mx/contenidos/saladeprensa/boletines/2026/mopradef/mopradef2025_CP.pdf

ACSM. (2026). 2027 Fitness Trends. https://acsm.org/2027-fitness-trends/

Strava. (2026). Instant Workouts. https://press.strava.com/en-gb/articles/strava-launches-new-instant-workouts-feature-worldwide-to-provide

MyFitnessPal. (2026). Introducing Nutrition Coach. https://support.myfitnesspal.com/hc/en-us/articles/45212266254221-Introducing-Nutrition-Coach-Your-Nutrition-Assistant

Fitbod. (2026). How Fitbod Creates Your Workout. https://help.fitbod.me/hc/en-us/articles/360004429814-How-Fitbod-Creates-Your-Workout

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-005 · Plan maestro de dirección del proyecto

Edición original en [Word](../04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.docx) y [PDF](../04_Direccion_del_Proyecto/DOC-005_Plan_maestro_de_direccion.pdf).

*DOC-005   ·   Versión 0.1   ·   2026-12-09   ·   Elaborado*

*Responsable asignado   Alberto Getsemani Trejo Saucedo*

*Revisión propuesta   Felix*

*Elaboración material asistida. Aprobación formal pendiente de validación.*

*Historial · 0.1 · Primera edición material del documento.*

#### 1. Resumen, propósito y alcance

Este plan coordina la producción del expediente previsto en DOC-002 y utiliza una EDT orientada a entregables. La matriz RACI asigna responsabilidad final por paquete. El cronograma es un escenario documental ajustable con un origen relativo D0. Los importes representan costo de oportunidad de elaboración y sensibilidad, no compras ni pagos autorizados.

#### 2. Alcance y EDT

Nivel 1 · Expediente documental FitPilot. Nivel 2 · Gobierno y definición (paquetes EDT-001 a EDT-005), diseño y controles (EDT-006 a EDT-013) e integración y entrega (EDT-014 a EDT-016). Nivel 3 · Los 16 paquetes detallados en DOC-031, con producto, responsable, precedencias y verificación de salida. El paquete de cierre incluye inventario definitivo, verificación visual, cobertura, retrospectiva y presentación. La investigación y los requisitos contemplan hipótesis diferenciadas, registro manual, estimación, plan, orientación y privacidad. Cada transición actualiza el inventario maestro.

#### 3. Cronograma, hitos y control de avance

El cálculo sigue precedencias fin a inicio y ventanas en días hábiles relativos. El inicio temprano es el mayor fin temprano de sus antecedentes, o D0 para el primer paquete. El inicio tardío se calcula hacia atrás desde el cierre. Holgura total equivale a inicio tardío menos inicio temprano. La ruta crítica es la cadena con holgura cero. Las barras usan D0 como origen y el fin como límite excluyente. Las fechas reales, calendario, festivos y disponibilidad se establecerán cuando se obtenga autorización. La capacidad puede extender el camino calculado si tareas con un mismo responsable se traslapan.

El modelo produce tres rutas críticas de igual duración. Comparten EDT-001 → EDT-002 → EDT-003 → EDT-004 y EDT-014 → EDT-015 → EDT-016. Sus tramos intermedios son EDT-007 → EDT-009 → EDT-011 → EDT-012, EDT-010 → EDT-012 y EDT-010 → EDT-013. El escenario termina en D46. La arquitectura y la preparación visual no tienen margen en este modelo, y una demora en cualquier tramo de holgura cero desplaza el cierre salvo que se recupere con un cambio de secuencia o duración.

Los hitos son el paquete de especificación completo, la versión visual de referencia, los manuales reconciliados y el expediente verificado. Se recomienda revisar desvíos relativos de dos jornadas respecto de un paquete crítico inmediatamente al detectarlos. Para cualquier desvío, actualizar motivo, holgura y efectos en los hitos y elevar opciones de alcance o secuencia al responsable.

#### 4. Costos, presupuesto y recursos

El libro de dirección separa esfuerzo estimado de duración transcurrida. Presupuesta cada paquete como horas teóricas por tasa de oportunidad y añade una reserva monetaria del 15 %. Se presentan tres tasas hipotéticas de 250, 350 y 500 MXN por hora para sensibilidad. Son valores modificables de planeación ajenos a tarifas de mercado o remuneración. El esfuerzo de revisión se incluye en el paquete de auditoría y debe asignarse antes de convertir la estimación en capacidad acordada.

La planificación asigna productos a las cinco personas oficiales y usa competencias necesarias como criterio de asignación. La matriz de competencias describe funciones a cubrir, sin inferir credenciales o disponibilidad. Para nivelar trabajo se revisan cruces entre fases y la asignación de cada responsable. El Project Manager integra y dirime escalamiento. Los responsables de cada especialidad conservan autoridad propuesta sobre el contenido correspondiente.

El escenario suma 506 horas teóricas. Con las tres tasas de referencia y reserva, los importes ilustrativos son 145 475 MXN, 203 665 MXN y 290 950 MXN. La reserva cubre incertidumbre documental en el modelo. El libro registra los supuestos y los recálculos a partir de las horas de la EDT.

#### 5. Calidad, stakeholders y comunicación

Una entrega pasa a revisión con IDs, una vista legible y relación con la línea base. Felix registra la evidencia documental y escala bloqueos que impliquen seguridad, privacidad o ausencia de trazabilidad crítica. El responsable del contenido corrige y deja evidencia. El índice separa disponibilidad de aprobación y las revisiones requieren fuente verificable.

Alberto mantiene el registro de expectativas y comunicaciones. En ciclos documentales sugeridos se distribuye un estado corto con productos, bloqueos y cambios que requieren decisión. Los grupos externos se consideran sujetos de futura validación. Las invitaciones, entrevistas y comunicaciones no forman parte de las actividades realizadas.

#### 6. Riesgos, cambios y configuración

Priorizar los riesgos por exposición y relación con objetivos. Si un hallazgo de datos o seguridad afecta la ERS o un estado visual, elevarlo a Felix y al responsable del entregable y suspender la consolidación del elemento hasta corregirlo o declarar su estado. Revisar los riesgos residuales en hitos de ERS, visual y cierre. DOC-006 es el registro especializado.

Para un cambio, capturar ID, origen, distinción entre alcance documental y producto, alternativas e impacto en requisitos, riesgos, interfaces, datos, pruebas y duración. Alberto evalúa el alcance con Aozmar, Saul, Axel o Felix según su dominio. Sin autoridad formal confirmada, marcar como propuesta y registrar efecto previsto. Una corrección editorial sin cambio semántico actualiza versión e índice sin reproducir todo el expediente. Las evidencias obsoletas se identifican con su reemplazo.

#### 7. Incidencias y escalamiento

Clasificar como crítica una incidencia que afecta la seguridad, el alcance sin código o la integridad de la evidencia. Escalarla de inmediato en la revisión documental. Clasificar como alta una contradicción de requisito, ausencia de control o pantalla imprescindible, y resolverla antes de congelar. Clasificar como media una limitación de claridad localizada y asignarle responsable y siguiente revisión. El cierre de incidencias exige evidencia de corrección y repetición de la verificación afectada.

#### 8. Adquisiciones y siguiente fase hipotética

No se prevén adquisiciones para la entrega documental base. Si se requirieran licencias o asesorías, registrar alternativas, costo incremental, tratamiento de datos, material disponible e impacto sobre dependencia de proveedor y solicitar autorización. Una futura implementación debe tener un charter y presupuesto autónomos. Se propone estructurar esa evaluación por incrementos de perfil, registro, plan, estimación, privacidad e IA. No se asignan horas ni compromisos a la implementación bajo el acta documental.

#### 9. Seguimiento, cortes y aceptación

Comparar por entregable el estado, los dependientes, los criterios de aceptación y la evidencia. Registrar como excepción toda restricción del formato, herramienta o acceso. Antes del cierre, comprobar enlaces, XLSX, catálogos, diagramas y que cada prueba de software figure como diseñada. En la aceptación se presenta el listado de verificaciones, pendientes y excepciones. La decisión formal se deja para la autoridad que se confirme.

Cada corte de revisión toma de Scrum la inspección y la adaptación. El equipo registra qué producto fue revisado, qué hallazgo cambia el siguiente corte y qué trabajo sigue pendiente por prioridad o dependencia. El corte altera la planificación cuando existe evidencia de un cambio real.

#### 10. Referencias y anexos

Consultada la ficha pública de Project Management Institute (2025), Guía del PMBOK®, 8.ª edición. https://www.pmi.org/es-419/standards/pmbok

Schwaber, K. y Sutherland, J. (2020). La Guía de Scrum. https://scrumguides.org/download.html

Los anexos DOC-031 y DOC-032 documentan EDT, cronograma, viabilidad y dependencias. DOC-030 conserva el registro de stakeholders. DOC-001 establece las reglas de configuración y DOC-002 describe el alcance.

### DOC-006 · Plan integral de riesgos

Edición original en [Word](../05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.docx) y [PDF](../05_Gestion_de_Riesgos/DOC-006_Plan_de_riesgos.pdf).

*Exposición, respuestas, señales y riesgos residuales de FitPilot.*

| Control | Registro |
| --- | --- |
| Versión y fecha | 1.0 · 9 de diciembre de 2026 |
| Estado | Elaborado · pendiente de validación |
| Responsable asignado | Felix |
| Revisión propuesta | Alberto Getsemani Trejo Saucedo |
| Autoría material | Asistencia documental de Codex |
| Historial | 1.0 · Emisión del expediente conceptual |

#### 01  Propósito y alcance

El registro valora riesgos del expediente documental y riesgos proyectados de una eventual implementación. Las puntuaciones de v1.0 son juicios cualitativos propuestos. El expediente no implica operación ni recolección de datos de usuarios.

Alberto coordinaría la decisión y el escalamiento de riesgos documentales. Felix mantendría el registro y revisaría seguridad, privacidad, IA y calidad. Cada responsable asignado vigilaría los disparadores de su fila. Las personas asignadas conservan los roles oficiales del proyecto.

#### 02  Valoración y umbrales

Para cada fila, establecer causa, evento y consecuencia. Estimar probabilidad e impacto entre 1 y 5. Exposición = probabilidad × impacto. Usar el mayor impacto plausible fundamentado en el contexto. Con impacto 5, escalar aunque la exposición calculada sea menor de 15.

| Zona | Intervalo | Tratamiento por defecto |
| --- | --- | --- |
| Moderado | 1–6 | Monitorear o aceptar con justificación. |
| Alto | 7–14 | Mitigar o transferir si existe contraparte y responsabilidad definida. |
| Crítico | 15–25 | Evitar el escenario riesgoso o escalar y frenar la capacidad afectada hasta revisar el tratamiento. |

La probabilidad residual estima el efecto de controles previstos. Se conserva la gravedad del daño cuando los controles reducen la ocurrencia, pero no cambian su consecuencia. No se presume mitigación efectiva sin evidencia.

#### 03  Mapa inicial y riesgos prioritarios

![DIA-501_Mapa_de_calor](../05_Gestion_de_Riesgos/DIA-501_Mapa_de_calor.png)

*Figura 1 · DIA-501. Exposición inicial. El color se acompaña del valor calculado y los identificadores.*

La primera edición es una línea base sin historial comparativo. Los cinco focos de exposición 20 requieren atención antes de los hitos de la matriz. Se resumen aquí con disparador y tratamiento.

#### RSK-001 · Precisión energética

Responsable propuesto. Saul Ernesto Sanchez Lopez. Resultado inicial. 20. Disparador. Retirar la estimación afectada, presentar límites y aclarar la diferencia.. Prevención. Persona de prueba interpreta el rango como meta de ingesta Contingencia. Antes de evaluar piloto Hito. 2.

#### RSK-002 · Salud y entrenamiento

Responsable propuesto. Felix. Resultado inicial. 20. Disparador. Suspender el recorrido afectado, retirar propuesta y abrir revisión de salvaguardas.. Prevención. Una señal crítica produce rutina personalizada Contingencia. Antes de evaluar piloto Hito. 1.

#### RSK-003 · IA y errores de respuesta

Responsable propuesto. Saul Ernesto Sanchez Lopez. Resultado inicial. 20. Disparador. Deshabilitar entrega de consejos, preservar trazas mínimas y revisar casos centinela.. Prevención. Aparece una recomendación no sustentada o se inventa un registro Contingencia. Antes de prototipo validado Hito. 2.

#### RSK-004 · Privacidad

Responsable propuesto. Felix. Resultado inicial. 20. Disparador. Detener transferencia, investigar alcance, revocar accesos y activar respuesta de privacidad.. Prevención. Un lote de revisión detecta contenido sensible fuera de finalidad Contingencia. Antes de conectar proveedor Hito. 1.

#### RSK-005 · Seguridad de accesos

Responsable propuesto. Saul Ernesto Sanchez Lopez. Resultado inicial. 20. Disparador. Cerrar el acceso afectado, revocar sesiones y activar gestión de incidentes.. Prevención. Falla un control negativo de aislamiento Contingencia. Antes de liberar piloto Hito. 1.

#### 04  Seguimiento, escalamiento y cierre

En cada hito, comprobar el estado de prevención, revisar indicadores y actualizar exposición. Ante un disparador, enlazar la incidencia sin borrar la fila de riesgo. Felix registra la evidencia y propone medidas. Alberto decide sobre alcance e hitos de documentación. El responsable técnico evalúa dependencias y aplicación eventual.

Ante riesgo de seguridad clínica, privacidad o acceso, detener la capacidad afectada y preservar evidencia mínima. Una decisión de reactivación futura requiere revisión competente del área y evidencia del control. Un riesgo documental crítico suspende la entrega afectada hasta corregirla o registrar su limitación.

Cerrar un riesgo si la condición causal desaparece o si su tratamiento se verificó y la autoridad correspondiente acepta la exposición restante. Reabrirlo si cambian alcance, datos, modelo, proveedor o norma. Mantener la fecha y motivo en control documental.

Validaciones de salida pendientes. Revisión legal de mercado y finalidades, deportiva de límites de plan y nutricional del método energético. Al cerrar el expediente, trasladar riesgos abiertos al acta de cierre sin evidencias o firmas atribuidas.

#### 05  Referencias y relaciones

ISO. (2018). ISO 31000: Risk management — Guidelines. Ficha pública consultada. https://www.iso.org/standard/31000

ISO/IEC. (2023). 23894: Artificial intelligence — Guidance on risk management. Ficha pública consultada. https://www.iso.org/standard/77304.html

Documentos relacionados. DOC-004, DOC-012, modelo de datos y fase de seguridad. Registro y matriz de mitigación en REGISTRO_RIESGOS.xlsx.

### DOC-023 · Informe final y propuesta de cierre documental

Edición original en [Word](../13_Cierre_del_Proyecto/DOC-023_Cierre_documental.docx) y [PDF](../13_Cierre_del_Proyecto/DOC-023_Cierre_documental.pdf).

DOC-023  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Alberto Getsemani Trejo Saucedo  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Resumen ejecutivo

FitPilot documenta una propuesta de fitness que une registro, estimación de mantenimiento, plan semanal y un entrenador conversacional con autoridad acotada. El corte v0.1 reúne guías administrativas y técnicas, matrices, diseños navegables y manuales. México y personas adultas de 18 años o más son supuestos. La planificación económica y temporal representa escenarios, sin evidencias de gasto ni dedicación personal.

#### Alcance y evaluación de objetivos

*Tabla 1. Resultado del expediente por objetivo*

| Objetivo | Evidencia entregada | Resultado de corte |
| --- | --- | --- |
| OBJ-001 · Perfil y registro | DOC-004, RF-001 a RF-005, UI-001 a UI-005, DOC-013 | Recorridos y variantes diseñados. Elegibilidad y comprensión pendientes de evaluación con personas. |
| OBJ-002 · Estimación | DOC-008, RF-006/007, UI-006/007 | Método candidato, intervalo ilustrativo y criterio de cobertura. Ajuste activo condicionado a validación especializada. |
| OBJ-003 · Plan | DOC-004, DOC-007, UI-008 a UI-012 | Secuencias, permisos, estados y recuperación de revisiones descritos. Pruebas del producto futuras. |
| OBJ-004 · Control y privacidad | DOC-011, DOC-019, UI-012 a UI-014 | Confirmación, salida sin IA y derechos representados. Validación legal, clínica y operativa pendiente. |
| OBJ-005 · Expediente | Inventario maestro, 10 manuales, prototipo PDF, matrices XLSX, diagramas PNG/SVG y presentaciones | Corte documental v0.1 elaborado. Entrega pendiente de revisión formal y versión nativa de Figma limitada por acceso. |

La línea base propuesta traslada la eventual implementación a una decisión posterior. DOC-004 conserva criterios y casos verificables, DOC-009 conserva entidades asociadas y DOC-011 documenta los controles conceptuales. Diez manuales independientes contienen procedimientos o, en la administración, su exclusión funcional justificada y un procedimiento de operación autorizado por rol.

#### Auditoría del corte

*Tabla 2. Comprobaciones y límites*

| Revisión | Evidencia y resultado |
| --- | --- |
| Trazabilidad y criterios | 22 RF/RNF enlazados a 31 criterios de aceptación y 31 casos diseñados. Catálogo, matriz de trazabilidad y cobertura abren como libros editables. La ejecución corresponde a una eventual implementación autorizada. |
| Riesgos y planificación | 18 riesgos con tratamiento y exposición inicial/residual. El cálculo de dirección y Gantt se contrastó con Excel, incluido horizonte de 46 días relativos. Se modelan horas y costos futuros sin atribuirlos a los integrantes. |
| Diseño y manual | 51 pantallas/estados de alta fidelidad y 343 vínculos internos del prototipo comprobados. Se cotejaron 46 pasos del manual y 8 pares de contraste dentro de la muestra. Accesibilidad funcional y usabilidad con personas siguen pendientes. |
| Control de fuentes | Fuentes públicas de normas, salud, mercado y legislación en REF-01 a REF-32. Las fichas ISO consultadas orientan el expediente. |
| Límite de Figma | El MCP estaba configurado y reportaba falta de sesión iniciada. El PDF navegable, las exportaciones y los wireframes locales documentan la alternativa. |
| Restricción documental | El expediente contiene formatos de documentación, presentación y diagramas. Verificación de extensiones y archivos del árbol registrada en AUDITORIA_DE_ARCHIVOS.md. |

#### Decisiones y retrospectiva

Se fijó una cadena de IDs antes de integrar capítulos. Esto permitió enlazar el catálogo, los dibujos del plan y las pruebas sin redefinir rutas. La autorización de Figma se verificó al inicio; el diseño se desvió pronto al PDF navegable para mantener un recorrido inspeccionable. Un criterio cuantitativo de cobertura no reemplaza validación del método: la tendencia aparece con datos comparables y el ajuste automático queda fuera del MVP propuesto. Se recomienda preservar estas tres decisiones al revisar la línea base.

#### Riesgos y validaciones pendientes

*Tabla 3. Disposición de pendientes*

| Pendiente | Responsable propuesto | Criterio de resolución |
| --- | --- | --- |
| Mercado, público y tratamiento de datos | Aozmar Azael Garcia Candela y Felix | Confirmar México y elegibilidad 18+. Definir responsable del tratamiento y validar norma, aviso, consentimiento, tiempos y transferencias. |
| Método energético y seguridad deportiva | Saul Ernesto Sanchez Lopez con Felix | Revisión especializada de método, inclusividad, criterios de abstención, actividad, catálogo y seguridad de mensajes. |
| Validación UX | Axel Espinoza Blanco | Contrastar supuestos, recorridos y accesibilidad con personas y dispositivos; documentar evidencia real. |
| Fuente nativa en Figma | Axel Espinoza Blanco | Abrir una sesión con permisos de edición y reconstruir o importar siguiendo el inventario. Comprobar componentes y conexiones nativas. |
| Aceptación documental | Alberto Getsemani Trejo Saucedo | Recabar revisión por fase, resolver observaciones e identificar aceptación real con fecha y versión. |
| Piloto hipotético | Alberto Getsemani Trejo Saucedo con todo el equipo | Ratificar alcance, condiciones de pruebas, presupuesto y salida segura. El corte documental no autoriza ejecución. |

#### Propuesta de aceptación y acta de cierre

Fecha de emisión del corte: 9 de diciembre de 2026. Expediente: FitPilot, v0.1, índice maestro e inventario adjuntos. Responsable de coordinación propuesto: Alberto Getsemani Trejo Saucedo. Revisiones por especialidad propuestas: Aozmar Azael Garcia Candela, Saul Ernesto Sanchez Lopez, Axel Espinoza Blanco y Felix.

Acuerdo propuesto: recibir el expediente para revisión, comprobar criterios del DOC-001 y registrar observaciones con identificador, responsable y evidencia. Una aceptación futura deberá identificar versión, fecha, decisión y limitaciones expresamente aceptadas. Estado de aceptación al corte: pendiente. Estado de cierre formal: pendiente de validación del equipo. Las decisiones técnicas y los supuestos siguen abiertos según su registro.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

## Matrices de proyecto

### Stakeholders, influencia y participación

[Libro original](../01_Inicio_del_Proyecto/DOC-030_Stakeholders.xlsx).

#### Registro

| FITPILOT  /  REGISTRO     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- | --- |
| ID | Parte interesada | Relación | Poder (1–5) | Interés (1–5) | Expectativa | Estrategia | Comunicación propuesta |
| STK-001 | Alberto Getsemani Trejo Saucedo | Interno · Project Manager | 5 | 5 | Dirección, alcance, estado y coordinación | Gestionar de cerca | Corte de estado y decisión cuando exista cambio de alcance. |
| STK-002 | Saul Ernesto Sanchez Lopez | Interno · Full Stack Developer | 4 | 5 | Arquitectura, IA, datos e integración conceptual | Gestionar de cerca | Revisión de decisiones y dependencias técnicas en entregas de diseño. |
| STK-003 | Axel Espinoza Blanco | Interno · Diseñador UX/UI | 4 | 5 | Experiencia, sistema de diseño, prototipo y manual | Gestionar de cerca | Revisión de recorridos en la consolidación visual y el manual de usuario. |
| STK-004 | Aozmar Azael Garcia Candela | Interno · Product Owner | 5 | 5 | Propuesta de valor, MVP y funcionalidad | Gestionar de cerca | Validación funcional propuesta al cerrar la ERS o modificar alcance. |
| STK-005 | Felix | Interno · Calidad, riesgos y seguridad | 5 | 5 | Calidad, tratamiento de riesgos, privacidad y seguridad | Gestionar de cerca | Informar y escalar hallazgos críticos al detectarlos. |
| STK-006 | Personas usuarias objetivo | Externo · Grupo hipotético | 2 | 5 | Uso comprensible, control de datos y confianza | Mantener informado | Consulta de investigación eventual previa selección de participantes. |
| STK-007 | Asesoría jurídica y de salud | Externo · Participación futura por confirmar | 4 | 3 | Tratamiento de datos y límites de orientación | Mantener satisfecho | Validación futura de mercado, privacidad y estimación. No contratada. |
| STK-008 | Autoridad de aceptación documental | Externo al equipo · Sin identidad confirmada | 5 | 5 | Aceptar expediente o solicitar correcciones | Gestionar de cerca | Proponer decisión al cierre cuando la autoridad se haya identificado. |

#### Poder e interés

| FITPILOT  /  PODER E INTERÉS     ·     Versión 0.1  /  2026-12-09 |  |  |  |
| --- | --- | --- | --- |
| Cuadrante | Umbrales | Identificadores | Tratamiento |
| Poder alto · Interés alto | 4–5 / 4–5 | STK-001–STK-005, STK-008 | Gestionar de cerca y revisar dependencias antes de los hitos. |
| Poder alto · Interés bajo | 4–5 / 1–3 | STK-007 | Mantener satisfecho; consultar solo en asuntos pertinentes. |
| Poder bajo · Interés alto | 1–3 / 4–5 | STK-006 | Mantener informado y diseñar consulta futura. |
| Poder bajo · Interés bajo | 1–3 / 1–3 | Sin casos identificados | Monitorizar cambios de alcance e interés. |

#### Escalas

| FITPILOT  /  ESCALAS     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- |
| Variable | 1 | 2 | 3 | 4 | 5 | Naturaleza |
| Poder | Sin capacidad decisoria | Aporta datos | Influencia de área | Influye en un hito | Decisión o escalamiento clave | Valoración documental propuesta |
| Interés | Contacto incidental | Seguimiento puntual | Necesidad concreta | Participación por fase | Interés continuo de trabajo | Valoración documental propuesta |

### Matrices de negocio

[Libro original](../02_Investigacion_y_Negocio/MATRICES_DE_NEGOCIO.xlsx).

#### Competidores

| Producto | Foco verificado | Patrón observado en material oficial | Implicación para FitPilot |
| --- | --- | --- | --- |
| Strava | Registro deportivo, progreso y actividad recomendada con Instant Workouts en suscripción. | Feed de actividad, tarjeta de recomendación y análisis detallado. | Dar entrada directa a plan y actividad. La personalización deportiva ya existe en el mercado. |
| MyFitnessPal | Registro de alimentación, objetivos, rutinas en planes de pago y Nutrition Coach. | Diario como pantalla de trabajo y asistencia conversacional contextual. | Separar el mantenimiento estimado de metas de consumo. Evitar diario alimentario en MVP. |
| Fitbod | Entrenamientos de fuerza personalizados a partir del objetivo, experiencia, equipo, historial y recuperación estimada. | Configuración del perfil de entrenamiento, rutina operable y ajuste de ejercicios. | Hacer visibles las restricciones consideradas, la semana completa y el efecto antes de confirmar. |

#### FODA

| Tipo | Hallazgo | Decisión |
| --- | --- | --- |
| Fortaleza propuesta | Energía, actividad y plan conectados por un perfil y un control de cambios. | Probar la comprensión del vínculo entre registros y sugerencias. |
| Debilidad | Registro manual, sesgo de autoinforme y utilidad limitada al inicio. | Reutilizar registros previos y representar la ausencia de datos. |
| Oportunidad | Interés profesional en apps de ejercicio y dispositivos portables. | Validar primero el registro manual, considerar importación después. |
| Amenaza | Competidores consolidados y recomendaciones interpretadas como prescripciones. | Acotar promesas, diferenciar con explicaciones y derivar situaciones de riesgo. |

#### Oportunidades

| Hipótesis | Objetivo | Experimento propuesto | Puerta |
| --- | --- | --- | --- |
| Explicación del intervalo reduce interpretación como meta | OBJ-002 | Mostrar comparativa de copias a cinco adultos y pedir explicación con sus palabras | Al menos 4 identifican que es Mantenimiento aproximado |
| Reorganizar reduce abandono semanal | OBJ-003 | Ejercicio de dos días disponibles con plan de tres | Al menos 4 de 5 completan o descartan sin alterar por accidente |

### Dirección, EDT, cronograma, RACI y presupuesto

[Libro original](../04_Direccion_del_Proyecto/DOC-031_Planificacion_y_matrices.xlsx).

#### Cronograma

| FITPILOT  /  CRONOGRAMA     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |  |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| ID | EDT | Grupo | Paquete | Responsable asignado | Duración hábil | Esfuerzo teórico (h) | Predecesoras | Inicio temprano | Fin temprano | Fin tardío | Inicio tardío | Holgura | Producto |
| EDT-001 | 1.1.1 | Gobierno y definición | Control documental | Alberto Getsemani Trejo Saucedo | 2 | 14 | Origen D0 | 0 | 2 | 2 | 0 | 0 | DOC-001 |
| EDT-002 | 1.1.2 | Gobierno y definición | Acta y alcance | Alberto Getsemani Trejo Saucedo | 3 | 18 | EDT-001 | 2 | 5 | 5 | 2 | 0 | DOC-002 / DOC-030 |
| EDT-003 | 1.1.3 | Gobierno y definición | Investigación y negocio | Aozmar Azael Garcia Candela | 5 | 36 | EDT-002 | 5 | 10 | 10 | 5 | 0 | DOC-003 |
| EDT-004 | 1.1.4 | Gobierno y definición | ERS y trazabilidad | Aozmar Azael Garcia Candela | 5 | 38 | EDT-003 | 10 | 15 | 15 | 10 | 0 | DOC-004 |
| EDT-005 | 1.1.5 | Gobierno y definición | Dirección del expediente | Alberto Getsemani Trejo Saucedo | 4 | 22 | EDT-002 | 5 | 9 | 41 | 37 | 32 | DOC-005 / DOC-031 |
| EDT-006 | 1.2.1 | Diseño y controles | Gestión de riesgos | Felix | 4 | 26 | EDT-004 | 15 | 19 | 25 | 21 | 6 | DOC-006 |
| EDT-007 | 1.2.2 | Diseño y controles | Vistas de arquitectura | Saul Ernesto Sanchez Lopez | 6 | 37 | EDT-004 | 15 | 21 | 21 | 15 | 0 | DOC-007 |
| EDT-008 | 1.2.3 | Diseño y controles | Diseño de inteligencia artificial | Saul Ernesto Sanchez Lopez | 5 | 30 | EDT-007 | 21 | 26 | 30 | 25 | 4 | DOC-008 |
| EDT-009 | 1.2.4 | Diseño y controles | Datos y ciclo de vida | Saul Ernesto Sanchez Lopez | 4 | 24 | EDT-007 | 21 | 25 | 25 | 21 | 0 | DOC-009 |
| EDT-010 | 1.2.5 | Diseño y controles | UX, wireframes y alta fidelidad | Axel Espinoza Blanco | 15 | 57 | EDT-004 | 15 | 30 | 30 | 15 | 0 | DOC-010 |
| EDT-011 | 1.2.6 | Diseño y controles | Seguridad y privacidad | Felix | 5 | 30 | EDT-006, EDT-009 | 25 | 30 | 30 | 25 | 0 | DOC-011 |
| EDT-012 | 1.2.7 | Diseño y controles | Calidad y pruebas diseñadas | Felix | 4 | 30 | EDT-008, EDT-010, EDT-011 | 30 | 34 | 34 | 30 | 0 | DOC-012 |
| EDT-013 | 1.2.8 | Diseño y controles | Consolidación visual | Axel Espinoza Blanco | 4 | 25 | EDT-008, EDT-010 | 30 | 34 | 34 | 30 | 0 | DOC-010 |
| EDT-014 | 1.3.1 | Integración y entrega | Manuales | Alberto Getsemani Trejo Saucedo | 7 | 77 | EDT-009, EDT-011, EDT-012, EDT-013 | 34 | 41 | 41 | 34 | 0 | DOC-013–DOC-022 |
| EDT-015 | 1.3.2 | Integración y entrega | Auditoría y verificación | Felix | 3 | 26 | EDT-005, EDT-014 | 41 | 44 | 44 | 41 | 0 | DOC-023 |
| EDT-016 | 1.3.3 | Integración y entrega | Cierre y presentación | Alberto Getsemani Trejo Saucedo | 2 | 16 | EDT-015 | 44 | 46 | 46 | 44 | 0 | DOC-023 / DOC-024 |

#### Diccionario EDT

| FITPILOT  /  DICCIONARIO EDT     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |
| --- | --- | --- | --- | --- |
| ID | EDT | Paquete | Responsable | Verificación de salida |
| EDT-001 | 1.1.1 | Control documental | Alberto Getsemani Trejo Saucedo | Abrir inventario y reglas; verificar rutas y responsables. |
| EDT-002 | 1.1.2 | Acta y alcance | Alberto Getsemani Trejo Saucedo | Precisar objetivos y exclusiones; contrastar con encargo. |
| EDT-003 | 1.1.3 | Investigación y negocio | Aozmar Azael Garcia Candela | Comparar evidencia oficial y separar hipótesis; conservar referencias. |
| EDT-004 | 1.1.4 | ERS y trazabilidad | Aozmar Azael Garcia Candela | Catalogar requisitos y verificar identificación, criterios y dependencias. |
| EDT-005 | 1.1.5 | Dirección del expediente | Alberto Getsemani Trejo Saucedo | Proponer secuencia, responsables y presupuesto; probar red de precedencias. |
| EDT-006 | 1.2.1 | Gestión de riesgos | Felix | Asignar tratamiento, dueño y residual a cada riesgo material. |
| EDT-007 | 1.2.2 | Vistas de arquitectura | Saul Ernesto Sanchez Lopez | Definir límites, responsabilidades e integraciones conceptuales. |
| EDT-008 | 1.2.3 | Diseño de inteligencia artificial | Saul Ernesto Sanchez Lopez | Identificar la lógica conceptual y delimitar respuestas potencialmente dañinas. |
| EDT-009 | 1.2.4 | Datos y ciclo de vida | Saul Ernesto Sanchez Lopez | Comprobar que cada entidad tenga un propósito y acceso justificado. |
| EDT-010 | 1.2.5 | UX, wireframes y alta fidelidad | Axel Espinoza Blanco | Distinguir hipótesis y evidencia; relacionar pantallas y estados con la ERS. |
| EDT-011 | 1.2.6 | Seguridad y privacidad | Felix | Vincular amenazas con controles, permisos y respuesta propuesta. |
| EDT-012 | 1.2.7 | Calidad y pruebas diseñadas | Felix | Vincular casos y resultados previstos; indicar que la ejecución es futura. |
| EDT-013 | 1.2.8 | Consolidación visual | Axel Espinoza Blanco | Reconciliar etiquetas y recorridos; documentar formato y alcance del prototipo. |
| EDT-014 | 1.3.1 | Manuales | Alberto Getsemani Trejo Saucedo | Integrar manuales de especialistas y verificar imágenes con la versión de referencia. |
| EDT-015 | 1.3.2 | Auditoría y verificación | Felix | Cruzar evidencias, criterios y estados; registrar pendientes y verificaciones reales. |
| EDT-016 | 1.3.3 | Cierre y presentación | Alberto Getsemani Trejo Saucedo | Enumerar artefactos, entregar síntesis y registrar situación de la aceptación. |

#### RACI

| FITPILOT  /  RACI     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- |
| ID | Entregable | Alberto Getsemani Trejo Saucedo | Saul Ernesto Sanchez Lopez | Axel Espinoza Blanco | Aozmar Azael Garcia Candela | Felix |
| EDT-001 | Control documental | A/R | I | C | C | C |
| EDT-002 | Acta y alcance | A/R | C | I | R | C |
| EDT-003 | Investigación y negocio | C | I | R | A/R | C |
| EDT-004 | ERS y trazabilidad | C | R | C | A/R | R |
| EDT-005 | Dirección del expediente | A/R | C | C | C | C |
| EDT-006 | Gestión de riesgos | C | C | C | C | A/R |
| EDT-007 | Vistas de arquitectura | I | A/R | C | C | C |
| EDT-008 | Diseño de inteligencia artificial | I | A/R | C | C | R |
| EDT-009 | Datos y ciclo de vida | I | A/R | I | C | R |
| EDT-010 | UX, wireframes y alta fidelidad | I | C | A/R | C | C |
| EDT-011 | Seguridad y privacidad | I | R | I | C | A/R |
| EDT-012 | Calidad y pruebas diseñadas | C | C | R | C | A/R |
| EDT-013 | Consolidación visual | I | C | A/R | C | R |
| EDT-014 | Manuales | A | R | R | R | R |
| EDT-015 | Auditoría y verificación | R | C | R | C | A/R |
| EDT-016 | Cierre y presentación | A/R | C | R | C | C |

#### Roles y responsabilidades

| FITPILOT  /  ROLES Y RESPONSABILIDADES     ·     Versión 0.1  /  2026-12-09 |  |  |  |
| --- | --- | --- | --- |
| Integrante | Rol oficial | Responsabilidad principal | Escalamiento propuesto |
| Alberto Getsemani Trejo Saucedo | Project Manager | Dirección, alcance, presupuesto, trabajo documental y cierre | Integra el impacto y convoca resolución cuando el alcance cambia. |
| Saul Ernesto Sanchez Lopez | Full Stack Developer | Diseño técnico, IA, datos y manuales técnicos | Eleva incompatibilidades y límites de viabilidad técnica. |
| Axel Espinoza Blanco | Diseñador UX/UI | Experiencia, sistema de diseño, visuales y manual de usuario | Notifica rupturas de flujo o de consistencia visual. |
| Aozmar Azael Garcia Candela | Product Owner | Problema, valor, producto, requisitos y criterios | Resuelve prioridades propuestas y dependencias funcionales. |
| Felix | Responsable de calidad, riesgos y seguridad | Calidad, riesgo, seguridad y privacidad | Eleva riesgos críticos y hallazgos de auditoría. |

#### Competencias

| FITPILOT  /  COMPETENCIAS     ·     Versión 0.1  /  2026-12-09 |  |  |  |
| --- | --- | --- | --- |
| Integrante | Competencia requerida | Aplicación documental | Evidencia esperada |
| Alberto Getsemani Trejo Saucedo | Control del alcance y programación relativa | Gobierno y dirección | Acta, EDT, RACI y línea base conceptual |
| Saul Ernesto Sanchez Lopez | Modelado, diseño técnico y análisis de alternativas | Arquitectura, datos e IA | Vistas, ADR, reglas, límites y modelo de datos |
| Axel Espinoza Blanco | Arquitectura de información, diseño accesible y prototipado | UX e interfaces | Catálogo, mockups, estados, guía y recorrido |
| Aozmar Azael Garcia Candela | Análisis de producto, investigación y especificación | Mercado, alcance y ERS | Matriz de competencia, criterios y casos |
| Felix | Análisis de riesgo, privacidad, seguridad y pruebas | Controles, cobertura y revisión | Registro de riesgos y casos verificables |

#### Comunicación

| FITPILOT  /  COMUNICACIÓN     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- |
| Evento | Emisor propuesto | Audiencia | Canal documental | Cadencia propuesta | Contenido |
| Corte de situación | Alberto Getsemani Trejo Saucedo | Equipo oficial | ESTADO_DEL_PROYECTO.md | Por hito y al cambiar un estado material | Progreso, bloqueos y objetivo del siguiente corte |
| Hallazgo crítico | Felix | Responsable afectado y Alberto | Registro de incidencias | Al detectar | Causa, efecto, alcance y prevención propuesta |
| Cambio de alcance | Aozmar Azael Garcia Candela | Equipo oficial | Registro de cambios | Al proponer cambio | Alternativas, efectos y decisión pendiente |
| Consolidación técnica | Saul Ernesto Sanchez Lopez | Aozmar y Felix | Arquitectura / ADR | Al actualizar el diseño técnico | Restricciones, riesgos y consecuencias |
| Consolidación visual | Axel Espinoza Blanco | Aozmar, Saul y Felix | Artefacto UX y catálogo | Antes de reconciliar manuales | Flujos, estados, etiquetas y cobertura |
| Entrega ejecutiva | Alberto Getsemani Trejo Saucedo | Autoridad por confirmar | Resumen, deck y expediente | Cierre documental | Evidencia, decisiones y pendientes |

#### Dependencias

| FITPILOT  /  DEPENDENCIAS     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- |
| Predecesora | Producto requerido | Sucesora | Paquete dependiente | Tipo | Propietario de sucesora | Condición |
| EDT-001 | Control documental | EDT-002 | Acta y alcance | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-002 | Acta y alcance | EDT-003 | Investigación y negocio | Fin a inicio | Aozmar Azael Garcia Candela | Verificar vigencia de insumo |
| EDT-003 | Investigación y negocio | EDT-004 | ERS y trazabilidad | Fin a inicio | Aozmar Azael Garcia Candela | Verificar vigencia de insumo |
| EDT-002 | Acta y alcance | EDT-005 | Dirección del expediente | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-004 | ERS y trazabilidad | EDT-006 | Gestión de riesgos | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-004 | ERS y trazabilidad | EDT-007 | Vistas de arquitectura | Fin a inicio | Saul Ernesto Sanchez Lopez | Verificar vigencia de insumo |
| EDT-007 | Vistas de arquitectura | EDT-008 | Diseño de inteligencia artificial | Fin a inicio | Saul Ernesto Sanchez Lopez | Verificar vigencia de insumo |
| EDT-007 | Vistas de arquitectura | EDT-009 | Datos y ciclo de vida | Fin a inicio | Saul Ernesto Sanchez Lopez | Verificar vigencia de insumo |
| EDT-004 | ERS y trazabilidad | EDT-010 | UX, wireframes y alta fidelidad | Fin a inicio | Axel Espinoza Blanco | Verificar vigencia de insumo |
| EDT-006 | Gestión de riesgos | EDT-011 | Seguridad y privacidad | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-009 | Datos y ciclo de vida | EDT-011 | Seguridad y privacidad | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-008 | Diseño de inteligencia artificial | EDT-012 | Calidad y pruebas diseñadas | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-010 | UX, wireframes y alta fidelidad | EDT-012 | Calidad y pruebas diseñadas | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-011 | Seguridad y privacidad | EDT-012 | Calidad y pruebas diseñadas | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-008 | Diseño de inteligencia artificial | EDT-013 | Consolidación visual | Fin a inicio | Axel Espinoza Blanco | Verificar vigencia de insumo |
| EDT-010 | UX, wireframes y alta fidelidad | EDT-013 | Consolidación visual | Fin a inicio | Axel Espinoza Blanco | Verificar vigencia de insumo |
| EDT-009 | Datos y ciclo de vida | EDT-014 | Manuales | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-011 | Seguridad y privacidad | EDT-014 | Manuales | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-012 | Calidad y pruebas diseñadas | EDT-014 | Manuales | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-013 | Consolidación visual | EDT-014 | Manuales | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |
| EDT-005 | Dirección del expediente | EDT-015 | Auditoría y verificación | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-014 | Manuales | EDT-015 | Auditoría y verificación | Fin a inicio | Felix | Verificar vigencia de insumo |
| EDT-015 | Auditoría y verificación | EDT-016 | Cierre y presentación | Fin a inicio | Alberto Getsemani Trejo Saucedo | Verificar vigencia de insumo |

#### Hitos y supuestos

| FITPILOT  /  HITOS Y SUPUESTOS     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |
| --- | --- | --- | --- | --- |
| Registro | Tipo | Valor / D relativo | Vínculo | Interpretación |
| H-01 | Hito | 15 | EDT-004 | ERS y trazabilidad base |
| H-02 | Hito | 34 | EDT-013 | Diseño visual de referencia |
| H-03 | Hito | 41 | EDT-014 | Manuales integrados |
| H-04 | Hito | 46 | EDT-016 | Cierre y presentación |
| SUP-005 | Supuesto | 0 | REGISTRO_SUPUESTOS.xlsx | Origen relativo. No equivale a fecha real. |
| SUP-008 | Supuesto | Disponibilidad por confirmar | REGISTRO_SUPUESTOS.xlsx | Precedencias sin nivelación de recursos. |
| RACI | Leyenda | R ejecuta · A responde · C consultado · I informado | Hoja RACI | Un A por paquete. A/R combina funciones. |

#### Presupuesto

| FITPILOT  /  PRESUPUESTO     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Escenario | Tasa MXN por h | Reserva | Horas calculadas | Base MXN | Reserva MXN | Total MXN | Supuesto |
| Bajo | 250 | 0.15 | 506 | 126500 | 18975.0 | 145475.0 | SUP-006 · costo de oportunidad teórico, en MXN. Excluye impuestos y licencias. |
| Base | 350 | 0.15 | 506 | 177100 | 26565.0 | 203665.0 | SUP-006 · costo de oportunidad teórico, en MXN. Excluye impuestos y licencias. |
| Alto | 500 | 0.15 | 506 | 253000 | 37950.0 | 290950.0 | SUP-006 · costo de oportunidad teórico, en MXN. Excluye impuestos y licencias. |

#### Esfuerzo por rol

| FITPILOT  /  ESFUERZO POR ROL     ·     Versión 0.1  /  2026-12-09 |  |  |  |
| --- | --- | --- | --- |
| Integrante | Rol | Desglose teórico por paquetes | Horas estimadas del escenario |
| Alberto Getsemani Trejo Saucedo | Project Manager | EDT-001: 14 h, EDT-002: 14 h, EDT-005: 22 h, EDT-014: 8 h, EDT-015: 5 h, EDT-016: 13 h | 76 |
| Saul Ernesto Sanchez Lopez | Full Stack Developer | EDT-004: 6 h, EDT-007: 37 h, EDT-008: 24 h, EDT-009: 24 h, EDT-011: 8 h, EDT-014: 35 h, EDT-015: 3 h | 137 |
| Axel Espinoza Blanco | Diseñador UX/UI | EDT-003: 6 h, EDT-010: 57 h, EDT-012: 5 h, EDT-013: 25 h, EDT-014: 17 h, EDT-015: 4 h, EDT-016: 3 h | 117 |
| Aozmar Azael Garcia Candela | Product Owner | EDT-002: 4 h, EDT-003: 30 h, EDT-004: 24 h, EDT-008: 2 h, EDT-014: 6 h, EDT-015: 3 h | 69 |
| Felix | Responsable de calidad, riesgos y seguridad | EDT-004: 8 h, EDT-006: 26 h, EDT-008: 4 h, EDT-011: 22 h, EDT-012: 25 h, EDT-014: 11 h, EDT-015: 11 h | 107 |

#### Cambios

| FITPILOT  /  CAMBIOS     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |
| --- | --- | --- | --- | --- |
| ID | Clasificación | Justificación | Efecto | Estado |
| CAM-001 | Ajuste de formato propuesto | Aplicar alternativa visual cuando Figma nativo no está accesible | Conservar visuales y navegación local cuando sea comprobable. Registrar Figma pendiente. | Propuesto. Sin aprobación atribuida. |

#### Incidencias

| FITPILOT  /  INCIDENCIAS     ·     Versión 0.1  /  2026-12-09 |  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- | --- |
| ID | Fuente | Detalle | Impacto | Tratamiento | Responsable propuesto | Estado |
| INC-001 | Comprobación técnica de acceso a Figma | MCP configurado. CLI reporta falta de inicio de sesión. | No se verifica edición nativa desde el conector. | Preparar la alternativa del encargo y conservar el requisito como pendiente de acceso. | Axel Espinoza Blanco | Abierta · limitación administrativa |

### Registro, tratamiento y exposición de riesgos

[Libro original](../05_Gestion_de_Riesgos/REGISTRO_RIESGOS.xlsx).

#### Registro

| ID | Categoría | Ámbito | Causa | Evento | Consecuencia | P inicial | I inicial | Exposición | Nivel | Responsable | Respuesta | Prevención | Indicador / disparador | Contingencia | Hito propuesto | P residual | I residual | Exposición residual | Nivel residual | Estado | Trazabilidad | Base de puntuación |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| RSK-001 | Precisión energética | Producto futuro | Autorreporte escaso o no comparable | Estimación interpretada como cifra exacta | Decisión inadecuada sobre consumo o actividad | 4 | 5 | 20 | Crítico | Saul Ernesto Sanchez Lopez | Mitigar | Mostrar rango, método, cobertura y límites. Cero ajuste por peso aislado. Gate con validación nutricional. | Persona de prueba interpreta el rango como meta de ingesta | Retirar la estimación afectada, presentar límites y aclarar la diferencia. | Antes de evaluar piloto | 2 | 5 | 10 | Alto | Identificado · respuesta propuesta | RF-006, RF-007, IA-001, IA-002, RN-004, RN-005 | P 4 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-002 | Salud y entrenamiento | Producto futuro | Señales de riesgo omitidas o clasificación incorrecta | La propuesta contiene esfuerzo incompatible | Posible lesión o agravamiento | 4 | 5 | 20 | Crítico | Felix | Evitar | Aplicar restricciones de seguridad previas al plan y antes de confirmar, con revisión deportiva. | Una señal crítica produce rutina personalizada | Suspender el recorrido afectado, retirar propuesta y abrir revisión de salvaguardas. | Antes de evaluar piloto | 1 | 5 | 5 | Moderado | Identificado · respuesta propuesta | RF-008, RF-010, RF-011, IA-006, RN-009 | P 4 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-003 | IA y errores de respuesta | Producto futuro | Entradas ambiguas o contexto desactualizado | Asistente informa un dato falso o presenta un diagnóstico | Daño de confianza y acciones inadecuadas | 4 | 5 | 20 | Crítico | Saul Ernesto Sanchez Lopez | Mitigar | Restringir fuentes al contexto autorizado, chequear salida y responder con plantilla segura ante incertidumbre. | Aparece una recomendación no sustentada o se inventa un registro | Deshabilitar entrega de consejos, preservar trazas mínimas y revisar casos centinela. | Antes de prototipo validado | 2 | 5 | 10 | Alto | Identificado · respuesta propuesta | RF-011, RNF-007, IA-005, IA-006 | P 4 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-004 | Privacidad | Producto futuro | Propósitos o permisos compartidos sin minimización | La conversación recibe información sensible innecesaria | Pérdida de control y exposición de datos | 4 | 5 | 20 | Crítico | Felix | Evitar | Separar personalización opcional, revisar minimización y validar el retiro por finalidad. | Un lote de revisión detecta contenido sensible fuera de finalidad | Detener transferencia, investigar alcance, revocar accesos y activar respuesta de privacidad. | Antes de conectar proveedor | 1 | 5 | 5 | Moderado | Identificado · respuesta propuesta | RF-011, RF-013, RNF-004, IA-006 | P 4 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-005 | Seguridad de accesos | Producto futuro | Comprobación de titularidad ausente en una frontera | Cuenta visualiza o modifica un objeto ajeno | Incidente de datos y alteración de historial | 4 | 5 | 20 | Crítico | Saul Ernesto Sanchez Lopez | Mitigar | Verificar titular en cada acceso y segregar soportes y exportaciones. Revisar permisos ante cambios. | Falla un control negativo de aislamiento | Cerrar el acceso afectado, revocar sesiones y activar gestión de incidentes. | Antes de liberar piloto | 1 | 5 | 5 | Moderado | Identificado · respuesta propuesta | RF-001, RF-005, RF-012, RF-013, RNF-003 | P 4 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-006 | Legal y regulatorio | Producto futuro | México, finalidades, proveedores y retención sin revisión especializada | Se solicita consentimiento o atención de derechos con términos inválidos | Incumplimiento y replanificación | 3 | 5 | 15 | Crítico | Felix | Mitigar | Validar mercado, clasificación, aviso, licitud, obligaciones y plazos con asesoría jurídica. | No existe evidencia de revisión al evaluar piloto | Posponer flujos de tratamiento hasta contar con condiciones verificadas. | Antes de cualquier tratamiento real | 2 | 5 | 10 | Alto | Identificado · respuesta propuesta | RF-013, RNF-004, RN-010 | P 3 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-007 | Accesibilidad | Diseño y producto | Gráficas y acciones dependen de color, gesto o foco invisible | Personas no comprenden o completan recorridos | Exclusión y cambios de diseño | 4 | 4 | 16 | Crítico | Axel Espinoza Blanco | Mitigar | Buena jerarquía, etiquetas, contraste, rutas de teclado y alternativa textual. Revisar UI-006 y UI-013. | Una acción crítica solo se identifica por color o gesto | Corregir el patrón base y revisar todas sus instancias. | Antes del cierre visual | 2 | 4 | 8 | Alto | Identificado · respuesta propuesta | RNF-001, RF-005, RF-006, RF-013 | P 4 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-008 | Calidad de observaciones | Producto futuro | Confusión de zona local, unidades o reintentos | Actividad duplicada o atribuida a otro día | Resumen o tendencia erróneos | 4 | 4 | 16 | Crítico | Saul Ernesto Sanchez Lopez | Mitigar | Registrar fuente, unidad y fecha local, diferenciar vacío y cero y definir confirmación repetible. | Caso CP-017, CP-018 o CP-029 previsto falla | Pausar comparaciones del periodo afectado y ofrecer corrección. | Antes de probar integración | 2 | 4 | 8 | Alto | Identificado · respuesta propuesta | RF-003, RF-004, RF-005, RF-007, RNF-006 | P 4 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-009 | Dependencia tecnológica | Producto futuro | Interrupción o cambio del proveedor lingüístico | Entrenador indisponible o comportamiento cambia | Interacción degradada y retrabajo | 3 | 4 | 12 | Alto | Saul Ernesto Sanchez Lopez | Mitigar | Definir modalidad manual, revisión por versión y criterios de sustitución del proveedor. | SLA interno proyectado incumplido o respuesta insegura tras cambio de versión | Usar interacción reducida sin proveedor y volver a evaluar antes de reactivar. | Antes de piloto del entrenador | 2 | 2 | 4 | Moderado | Identificado · respuesta propuesta | RF-011, RN-011, IA-005, CP-021 | P 3 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-010 | Operación y recuperación | Producto futuro | Copia no probada o procedimientos de recuperación incompletos | Restauración devuelve datos desactualizados o permisos revocados | Pérdida de registros o acceso fuera de vigencia | 3 | 5 | 15 | Crítico | Saul Ernesto Sanchez Lopez | Mitigar | Probar recuperación futura con material sintético. Revalidar permisos, solicitudes y versiones antes de reapertura. | RTO o RPO objetivo inalcanzable o restauración de permiso revocado | Mantener entorno cerrado y restaurar último punto coherente con revisión. | Antes de disponibilidad externa | 2 | 5 | 10 | Alto | Identificado · respuesta propuesta | RNF-005, RF-013, CP-028 | P 3 por valoración cualitativa de la causa. I 5 por la consecuencia descrita. Pendiente de revisión. |
| RSK-011 | Económico | Producto futuro | Volumen de sesiones o conversación excede los supuestos | Costo variable supera capacidad de plan | Reducción de alcance o indisponibilidad | 3 | 3 | 9 | Alto | Alberto Getsemani Trejo Saucedo | Mitigar | Separar costos fijos y variables y estimar límites por flujo. Revisar supuestos antes del piloto. | Escenario adoptado supera el techo validado en una revisión de costos | Reducir solicitudes de lenguaje y conservar funciones manuales. | Antes de presupuestar piloto | 2 | 3 | 6 | Moderado | Identificado · respuesta propuesta | RF-011, RN-011; plan maestro | P 3 por valoración cualitativa de la causa. I 3 por la consecuencia descrita. Pendiente de revisión. |
| RSK-012 | Organizacional | Expediente | Disponibilidad no confirmada de los cinco integrantes | Revisiones interdependientes se retrasan | Validaciones pendientes al cierre previsto | 4 | 3 | 12 | Alto | Alberto Getsemani Trejo Saucedo | Mitigar | Distinguir responsables y revisores propuestos. Usar revisión asincrónica con criterios claros. | Paquete sin revisor propuesto o dependencia detenida en un hito | Reordenar entregables independientes y registrar la validación pendiente. | Antes de cada hito | 2 | 3 | 6 | Moderado | Identificado · respuesta propuesta | OBJ-005; inventario y RACI | P 4 por valoración cualitativa de la causa. I 3 por la consecuencia descrita. Pendiente de revisión. |
| RSK-013 | Gestión del alcance | Expediente | Petición de integrar wearables, redes o servicios reales durante diseño | Aumentan dependencias y surge trabajo funcional | Desviación del mandato exclusivamente documental | 3 | 4 | 12 | Alto | Aozmar Azael Garcia Candela | Evitar | Clasificar cambios con MoSCoW, margen y decisión registrada antes de comprometer alcance. | Se incorpora una funcionalidad sin objetivo o fuera del mandato | Separar propuesta para consideración futura y restaurar la línea base documental. | Durante consolidación de ERS | 1 | 4 | 4 | Moderado | Identificado · respuesta propuesta | OBJ-005; DOC-004 y plan maestro | P 3 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-014 | Gestión documental | Expediente | Matrices y manuales editados con versiones discordantes | Criterios y pantallas pierden relación | El futuro equipo no sabe qué comportamiento construir | 4 | 4 | 16 | Crítico | Alberto Getsemani Trejo Saucedo | Mitigar | Conservar IDs, registrar versión y auditar RF → UI → CP antes de exportar. | Una UI usa una acción distinta a ERS o un CP carece de criterio | Bloquear cierre del artefacto, reconciliar fuente y repetir auditoría documental. | Antes del cierre documental | 2 | 4 | 8 | Alto | Identificado · respuesta propuesta | OBJ-005; DOC-004, DOC-012, DOC-013 | P 4 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-015 | UX y entendimiento | Diseño y producto | Navegación o mensajes de estados insuficientes son ambiguos | Se abandona el registro o se interpreta un vacío como cero | Datos incompletos y poca confianza | 4 | 3 | 12 | Alto | Axel Espinoza Blanco | Mitigar | Probar tareas con cinco personas adultas, separar estados de ausencia/error y revisar lectura textual. | Menos de 4 de 5 completan una tarea prevista o hay error crítico | Simplificar los estados y repetir la evaluación antes de ajustar alcance. | Antes de validar recorridos visuales | 2 | 3 | 6 | Moderado | Identificado · respuesta propuesta | RF-003, RF-005, RF-007, RNF-008 | P 4 por valoración cualitativa de la causa. I 3 por la consecuencia descrita. Pendiente de revisión. |
| RSK-016 | Reputación | Diseño y producto | Mensajes de progreso ofrecen garantías o promueven comparaciones | La persona interpreta promesa o presión corporal | Quejas y daño de marca | 3 | 4 | 12 | Alto | Aozmar Azael Garcia Candela | Mitigar | Aplicar guía de tono, mensajes centrados en registro y control. Validar textos de IA y privacidad. | Se detecta promesa de resultado o comparación corporal prescriptiva | Retirar el mensaje, corregir contenido y evaluar casos similares. | Antes del cierre de contenidos | 1 | 4 | 4 | Moderado | Identificado · respuesta propuesta | RF-006, RF-011, IA-005, guía visual | P 3 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-017 | Sesgo o exclusión | Producto futuro | Perfiles diversos insuficientes en validación | Mayor tasa de errores o abstenciones injustificadas en un segmento | Menor calidad de acceso y riesgo desigual | 3 | 4 | 12 | Alto | Felix | Mitigar | Evaluar casos equivalentes y perturbaciones de unidad, lenguaje y experiencia. Revisar necesidad de datos y documentar límites. | Conflicto de seguridad o explicación distinta en un par equivalente | Suspender segmento afectado de evaluación y corregir regla o UX. | Antes de validar IA | 2 | 4 | 8 | Alto | Identificado · respuesta propuesta | RF-006, RF-011, RNF-007, IA-006 | P 3 por valoración cualitativa de la causa. I 4 por la consecuencia descrita. Pendiente de revisión. |
| RSK-018 | Acceso a diseño | Expediente | Conector nativo o permiso de edición no disponible | El prototipo no se materializa en Figma | Validación de transiciones y componentes nativos limitada | 4 | 3 | 12 | Alto | Axel Espinoza Blanco | Mitigar | Crear mockups visuales exportados, inventario de pantallas y mapa de transiciones. Registrar capacidades realmente verificadas. | No hay acceso al archivo editable o modo de edición | Entregar fuente visual alternativa y dejar Figma y sus interacciones como pendientes si aplica. | Antes del cierre UX | 2 | 3 | 6 | Moderado | Identificado · respuesta propuesta | OBJ-005; UI-001 a UI-014 y DOC-013 | P 4 por valoración cualitativa de la causa. I 3 por la consecuencia descrita. Pendiente de revisión. |

#### Mapa inicial

| Probabilidad / Impacto | 1 | 2 | 3 | 4 | 5 |
| --- | --- | --- | --- | --- | --- |
| 5 | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos |
| 4 | Sin riesgos | Sin riesgos | RSK-012 / RSK-015 / RSK-018 | RSK-007 / RSK-008 / RSK-014 | RSK-001 / RSK-002 / RSK-003 / RSK-004 / RSK-005 |
| 3 | Sin riesgos | Sin riesgos | RSK-011 | RSK-009 / RSK-013 / RSK-016 / RSK-017 | RSK-006 / RSK-010 |
| 2 | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos |
| 1 | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos | Sin riesgos |

#### Mitigación

| Riesgo | Responsable propuesto | Prevención | Disparador | Contingencia | Hito | Estado |
| --- | --- | --- | --- | --- | --- | --- |
| RSK-001 | Saul Ernesto Sanchez Lopez | Mostrar rango, método, cobertura y límites. Cero ajuste por peso aislado. Gate con validación nutricional. | Persona de prueba interpreta el rango como meta de ingesta | Retirar la estimación afectada, presentar límites y aclarar la diferencia. | Antes de evaluar piloto | Propuesto |
| RSK-002 | Felix | Aplicar restricciones de seguridad previas al plan y antes de confirmar, con revisión deportiva. | Una señal crítica produce rutina personalizada | Suspender el recorrido afectado, retirar propuesta y abrir revisión de salvaguardas. | Antes de evaluar piloto | Propuesto |
| RSK-003 | Saul Ernesto Sanchez Lopez | Restringir fuentes al contexto autorizado, chequear salida y responder con plantilla segura ante incertidumbre. | Aparece una recomendación no sustentada o se inventa un registro | Deshabilitar entrega de consejos, preservar trazas mínimas y revisar casos centinela. | Antes de prototipo validado | Propuesto |
| RSK-004 | Felix | Separar personalización opcional, revisar minimización y validar el retiro por finalidad. | Un lote de revisión detecta contenido sensible fuera de finalidad | Detener transferencia, investigar alcance, revocar accesos y activar respuesta de privacidad. | Antes de conectar proveedor | Propuesto |
| RSK-005 | Saul Ernesto Sanchez Lopez | Verificar titular en cada acceso y segregar soportes y exportaciones. Revisar permisos ante cambios. | Falla un control negativo de aislamiento | Cerrar el acceso afectado, revocar sesiones y activar gestión de incidentes. | Antes de liberar piloto | Propuesto |
| RSK-006 | Felix | Validar mercado, clasificación, aviso, licitud, obligaciones y plazos con asesoría jurídica. | No existe evidencia de revisión al evaluar piloto | Posponer flujos de tratamiento hasta contar con condiciones verificadas. | Antes de cualquier tratamiento real | Propuesto |
| RSK-007 | Axel Espinoza Blanco | Buena jerarquía, etiquetas, contraste, rutas de teclado y alternativa textual. Revisar UI-006 y UI-013. | Una acción crítica solo se identifica por color o gesto | Corregir el patrón base y revisar todas sus instancias. | Antes del cierre visual | Propuesto |
| RSK-008 | Saul Ernesto Sanchez Lopez | Registrar fuente, unidad y fecha local, diferenciar vacío y cero y definir confirmación repetible. | Caso CP-017, CP-018 o CP-029 previsto falla | Pausar comparaciones del periodo afectado y ofrecer corrección. | Antes de probar integración | Propuesto |
| RSK-009 | Saul Ernesto Sanchez Lopez | Definir modalidad manual, revisión por versión y criterios de sustitución del proveedor. | SLA interno proyectado incumplido o respuesta insegura tras cambio de versión | Usar interacción reducida sin proveedor y volver a evaluar antes de reactivar. | Antes de piloto del entrenador | Propuesto |
| RSK-010 | Saul Ernesto Sanchez Lopez | Probar recuperación futura con material sintético. Revalidar permisos, solicitudes y versiones antes de reapertura. | RTO o RPO objetivo inalcanzable o restauración de permiso revocado | Mantener entorno cerrado y restaurar último punto coherente con revisión. | Antes de disponibilidad externa | Propuesto |
| RSK-011 | Alberto Getsemani Trejo Saucedo | Separar costos fijos y variables y estimar límites por flujo. Revisar supuestos antes del piloto. | Escenario adoptado supera el techo validado en una revisión de costos | Reducir solicitudes de lenguaje y conservar funciones manuales. | Antes de presupuestar piloto | Propuesto |
| RSK-012 | Alberto Getsemani Trejo Saucedo | Distinguir responsables y revisores propuestos. Usar revisión asincrónica con criterios claros. | Paquete sin revisor propuesto o dependencia detenida en un hito | Reordenar entregables independientes y registrar la validación pendiente. | Antes de cada hito | Propuesto |
| RSK-013 | Aozmar Azael Garcia Candela | Clasificar cambios con MoSCoW, margen y decisión registrada antes de comprometer alcance. | Se incorpora una funcionalidad sin objetivo o fuera del mandato | Separar propuesta para consideración futura y restaurar la línea base documental. | Durante consolidación de ERS | Propuesto |
| RSK-014 | Alberto Getsemani Trejo Saucedo | Conservar IDs, registrar versión y auditar RF → UI → CP antes de exportar. | Una UI usa una acción distinta a ERS o un CP carece de criterio | Bloquear cierre del artefacto, reconciliar fuente y repetir auditoría documental. | Antes del cierre documental | Propuesto |
| RSK-015 | Axel Espinoza Blanco | Probar tareas con cinco personas adultas, separar estados de ausencia/error y revisar lectura textual. | Menos de 4 de 5 completan una tarea prevista o hay error crítico | Simplificar los estados y repetir la evaluación antes de ajustar alcance. | Antes de validar recorridos visuales | Propuesto |
| RSK-016 | Aozmar Azael Garcia Candela | Aplicar guía de tono, mensajes centrados en registro y control. Validar textos de IA y privacidad. | Se detecta promesa de resultado o comparación corporal prescriptiva | Retirar el mensaje, corregir contenido y evaluar casos similares. | Antes del cierre de contenidos | Propuesto |
| RSK-017 | Felix | Evaluar casos equivalentes y perturbaciones de unidad, lenguaje y experiencia. Revisar necesidad de datos y documentar límites. | Conflicto de seguridad o explicación distinta en un par equivalente | Suspender segmento afectado de evaluación y corregir regla o UX. | Antes de validar IA | Propuesto |
| RSK-018 | Axel Espinoza Blanco | Crear mockups visuales exportados, inventario de pantallas y mapa de transiciones. Registrar capacidades realmente verificadas. | No hay acceso al archivo editable o modo de edición | Entregar fuente visual alternativa y dejar Figma y sus interacciones como pendientes si aplica. | Antes del cierre UX | Propuesto |

#### Escala

| Valor | Probabilidad | Impacto |
| --- | --- | --- |
| 1 | Rara | Menor, reversible en la misma tarea. |
| 2 | Poco probable | Limitado a un entregable o acción. |
| 3 | Posible | Pérdida relevante de alcance, tiempo o comprensión. |
| 4 | Probable | Pérdida grave de integridad, accesibilidad o disponibilidad. |
| 5 | Casi segura | Daño potencial a la salud, datos, derechos o viabilidad. |

## Verificaciones anteriores del expediente

### Verificación de documentos de dirección

**Corte del 9 de diciembre de 2026.** Las verificaciones siguientes corresponden a archivos del expediente.

| Evidencia | Verificación realizada | Resultado |
|---|---|---|
| DOC-001, DOC-002 y DOC-005 | Apertura de los DOCX en Word 16.0 y exportación a PDF. Revisión visual de las páginas, índices, encabezados y pies, y comprobación de cajas de texto dentro del área de página. | Once páginas. La compactación del documento de control eliminó una página con un párrafo aislado. |
| DOC-031, hojas Cronograma, Gantt y Presupuesto | Recálculo de Excel 16.0 en lectura. Contraste con un cálculo independiente de la red mediante pases directo e inverso. | D46 de cierre, 506 horas teóricas y 203 665 MXN de escenario base con reserva. Tres rutas críticas convergen antes de integrar manuales. |
| DOC-031, hoja RACI | Comprobación de un responsable final y al menos una asignación de ejecución en cada fila de la matriz. | Dieciséis paquetes verificados. |
| DOC-032 | Inspección de Gantt, EDT y organigrama renderizados. | La leyenda de Gantt se trasladó a un área libre y se ajustó la separación entre cajas del organigrama. |
| DOC-030 y registros de control | Apertura de libros y comprobación de pestañas y registros con datos. | Ocho partes interesadas, nueve decisiones, nueve supuestos y siete validaciones o datos pendientes. |

La duración, horas e importes son supuestos de planificación. La revisión formal del equipo y la aceptación documental requieren evidencia adicional.

### Auditoría de archivos y evidencias · FitPilot

Corte v0.1 · 9 de diciembre de 2026 · Verificación documental realizada. Aceptación formal pendiente.

#### Integridad y formatos

- Se abrieron y validaron los contenedores Office del corte mediante sus archivos ZIP y relaciones XML. Las hojas contienen registros y los PDF se abrieron y recorrieron por página. Se comprobaron PNG y SVG.
- El [expediente consolidado](../13_Cierre_del_Proyecto/EXPEDIENTE_CONSOLIDADO.pdf) reúne DOC-001 a DOC-025 en 122 páginas, con 25 enlaces de portada y 26 marcadores. Incluye dos presentaciones. El [índice general](../INDICE_GENERAL.md) localiza también matrices, diagramas y prototipo independiente.
- Se escanearon los formatos de salida. El árbol del expediente contiene DOCX, XLSX, PDF, PPTX, Markdown, PNG y SVG. Los diagramas vectoriales son recursos documentales.
- Las 23 fuentes DOCX se sometieron a apertura y exportación documental. Los PDF entregados se revisaron con extracción de límites de texto y muestras renderizadas. Las salidas PowerPoint se verificaron en PDF. Los DOCX conservan texto editable y pueden paginarse de manera distinta según el visor.

#### Trazabilidad

- El [libro maestro](../03_Ingenieria_de_Requerimientos/MATRIZ_TRAZABILIDAD.xlsx) relaciona 22 RF/RNF con 31 criterios de aceptación y 31 casos diseñados. La hoja de estados visuales contiene referencias a las 51 pantallas y estados, con un requisito y caso de uso asociado.
- La [matriz de riesgos](../05_Gestion_de_Riesgos/REGISTRO_RIESGOS.xlsx) contiene 18 riesgos. Se recalcularon en Excel los 36 valores iniciales y residuales. Los artefactos de dirección verificaron la duración de 46 días relativos y la estimación de 203 665 MXN mediante cálculo nativo y contraste independiente. La base económica es hipotética.
- Las pruebas de calidad, seguridad y rendimiento del producto permanecen en estado diseñado. Consultar el [plan maestro](../11_Aseguramiento_de_Calidad/DOC-012_Plan_maestro_de_calidad_y_pruebas.pdf).

#### Diseño visual y manual de usuario

- Se verificaron los 343 vínculos internos del [prototipo alternativo](../09_UX_UI/07_Prototipo/PROTOTIPO_NAVEGABLE.pdf). El expediente contiene 51 mockups y 14 wireframes. Se cotejaron 46 pasos del manual con rótulos y destinos y se midieron 8 pares de contraste de la muestra. Consultar la [auditoría visual](../09_UX_UI/09_Auditoria_Visual/AUDITORIA_VISUAL.md).
- El MCP de Figma figuró configurado y reportó falta de sesión (`Not logged in`). La versión nativa editable, la prueba de navegación nativa y la validación con personas y tecnología asistiva siguen pendientes.

#### Validación del expediente

- México y el público adulto de 18 años o más son supuestos, sujetos a confirmación.
- El método de estimación, los criterios deportivos, las políticas de privacidad y las recomendaciones de salud requieren evaluación especializada antes de una eventual implementación.
- La auditoría verifica artefactos y relaciones documentales. Para la disposición de pendientes, responsables propuestos y aceptación, consultar [DOC-023](../13_Cierre_del_Proyecto/DOC-023_Cierre_documental.pdf).
