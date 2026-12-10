# 06 · Manual técnico

[Índice general](../README.md) · [01](01-proyecto-y-planificacion.md) · [02](02-analisis-y-requerimientos.md) · [03](03-diseno-y-arquitectura.md) · [04](04-seguridad-calidad-y-pruebas.md) · [05](05-manual-de-usuario.md)

[Propósito y especificaciones técnicas](#propósito-y-especificaciones-técnicas) · [Configuración y ambientes previstos](#configuración-y-ambientes-previstos) · [Contratos de API y datos](#contratos-de-api-y-datos) · [Instalación, despliegue, operación y actualización previstos](#instalación-despliegue-operación-y-actualización-previstos) · [Manuales y procedimientos técnicos incorporados](#manuales-y-procedimientos-técnicos-incorporados) · [Glosario técnico](#glosario-técnico) · [Referencias bibliográficas](#referencias-bibliográficas) · [Anexos técnicos](#anexos-técnicos)

## Propósito y especificaciones técnicas

Esta guía reúne las decisiones operativas para una implementación futura. El [diseño y arquitectura](03-diseno-y-arquitectura.md) conserva stack, módulos, datos, contratos, ADR y flujo de IA. La [especificación v0.2](../../FitPilot.pdf#page=48) fija responsabilidades y validaciones previas.

| Área | Previsto | Definición pendiente |
| --- | --- | --- |
| Dispositivo y cliente | Cliente móvil React Native con Expo y TypeScript. | Sistemas operativos, versiones compatibles y pruebas en dispositivos. |
| Servicio y trámites | FastAPI modular y trabajador para servicios en segundo plano. | Capacidad, versiones de dependencias, distribución de ambientes y empaquetado. |
| Persistencia | PostgreSQL, entidades ENT-001 a ENT-014, controles de titularidad y recuperación. | Versión, migraciones, retención aprobada y aprovisionamiento. |
| Integraciones | Identidad OIDC, correo transaccional y redacción optativa. | Proveedores, cuotas, secretos, acuerdos y controles de tratamiento. |
| IA | Método energético, reglas y catálogo versionados, con redacción opcional. | Validación del método, casos centinela, evaluación del proveedor y operación supervisada. |

## Configuración y ambientes previstos

La estructura conceptual separa cliente móvil, servicio modular, trabajador, almacenamiento e integraciones. Los ambientes propuestos son validación con datos sintéticos, preproducción y producción futura. Cada ambiente requiere aislamiento de identidad, datos, credenciales y servicios externos. Los manuales originales describen las puertas de preparación, cambio y reversión.

Las familias de configuración son identidad, conexión a datos, correo, versiones de método y catálogo, permiso de redacción, telemetría y respaldo. La nomenclatura de variables, comandos de instalación, manifiestos, versiones mínimas y credenciales se definirían durante una implementación autorizada.

## Contratos de API y datos

INT-01 a INT-05 documentan operaciones, módulos, pantallas, requerimientos y degradación. La definición de rutas HTTP, métodos, esquemas, códigos y autenticación por operación corresponde a la especificación de una implementación futura.

| Contrato | Propósito y respuesta | Módulo |
| --- | --- | --- |
| INT-01 | Identidad y autorización. Sesión o acceso denegado. | ARQ-01, ARQ-06 |
| INT-02 | Registro y consultas. Asiento, serie, rango o dato faltante. | ARQ-02, ARQ-03 |
| INT-03 | Calendario y propuesta versionada. Vista previa o conflicto. | ARQ-04 |
| INT-04 | Explicación limitada o estado degradado. | ARQ-05 |
| INT-05 | Trámites de privacidad. Estado o reintento. | ARQ-06 |

El [diccionario de datos y los contratos](03-diseno-y-arquitectura.md#matrices-de-arquitectura-inteligencia-artificial-datos-e-interfaces) detallan entidades, atributos, relaciones, requerimientos y pantallas.

## Instalación, despliegue, operación y actualización previstos

1. Resolver elegibilidad, privacidad, seguridad y validez del método. Aprobar la línea base y los proveedores.
2. Preparar ambientes aislados y configurar identidad, PostgreSQL, correo, políticas de IA y telemetría por ambiente.
3. Validar compatibilidad entre cliente, servicio, esquema de datos, método y catálogo en preproducción.
4. Verificar accesos, consentimientos, idempotencia, reversión y restauración aislada antes de decidir la publicación.
5. Observar latencia, errores, saturación, abstenciones y trámites vencidos. Usar registros categóricos minimizados.
6. Para incidencias, pausar el flujo afectado, preservar evidencia mínima, escalar, recuperar y comprobar controles. Conciliar bajas y permisos revocados tras restaurar.
7. Someter cambios de proveedor, esquema, catálogo o reglas a revisión de impacto, compatibilidad y regresión.

Los objetivos de recuperación de referencia son RTO de 8 h y RPO de 24 h. Su cumplimiento requiere una restauración comprobada en condiciones representativas. La [estrategia de pruebas](04-seguridad-calidad-y-pruebas.md) conserva procedimientos y resultados esperados.

## Manuales y procedimientos técnicos incorporados

### DOC-014 · Manual técnico

Edición original en [Word](../12_Manuales/Tecnico/DOC-014_Manual_tecnico.docx) y [PDF](../12_Manuales/Tecnico/DOC-014_Manual_tecnico.pdf).

DOC-014  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Propósito y lectura

Guía al responsable técnico que reciba FitPilot. Utilizar la ERS DOC-004 para propósito y aceptación, DOC-007 para responsabilidad de componentes, DOC-009 para propiedad y cardinalidad, DOC-008 para límites de IA y DOC-011 para autorización. Las fronteras y tecnologías son propuestas.

#### Arquitectura y stack

![DIA-602_C4_Contenedores](../06_Arquitectura/Diagramas/DIA-602_C4_Contenedores.png)

*Figura 1. DIA-602 · Cliente, procesamiento y custodia.*

Cliente móvil React Native/Expo y TypeScript, servicio modular FastAPI y un trabajador de trámites, PostgreSQL conceptualmente y OIDC como identidad propuesta. Correo transaccional y redacción optativa son dependencias hipotéticas. Registrar decisiones y alternativas en ADR-001 a ADR-005.

#### Recorridos y diagnóstico

*Tabla 1. Mapa para revisar cambios técnicos*

| Recorrido | Secuencia y revisión |
| --- | --- |
| Alta / consentimiento | Identidad establece titular. Perfil recoge elegibilidad y restricciones. Privacidad registra finalidad y versión antes de habilitar chat. Verifique acceso por titular y tratamiento ante retiro. |
| Registrar actividad | UI-004 recoge unidad, fecha y fuente. ARQ-02 valida y usa referencia de operación. El historial muestra la misma revisión, sin duplicados. |
| Estimar y explicar | ARQ-03 consulta datos permitidos y método versionado, distingue gasto en reposo y total. Al faltar datos, UI-006/007 informa motivo. |
| Planificar y confirmar | ARQ-04 valida catálogo, tiempo y descanso; presenta borrador. UI-012 exige confirmación de revisión vigente y registra el resultado una sola vez. |
| Gestionar baja | ARQ-06 invalida acceso, tramita baja, cancela egresos y reconcilia copias según política. |
| Recuperar de un fallo de IA | Verifique alcance y causa categórica. Active ruta manual; conserve plan vigente y revisiones. |

#### Integridad y revisiones

![DIA-801_Entidad_Relacion](../08_Modelado_de_Datos/DIA-801_Entidad_Relacion.png)

*Figura 2. DIA-801 · Entidades y titularidad.*

Al proponer un cambio, revisar requerimiento → contrato → entidad → CA → CP y actualizar ADR si cambia un driver. Priorizar RNF-003, RNF-006 y RNF-007 antes de optimizar rendimiento. Verificar que errores de proveedor no bloqueen funciones núcleo. La operación y el despliegue se detallan en DOC-016 y DOC-020.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-022 · Manual funcional del producto

Edición original en [Word](../12_Manuales/Funcional/DOC-022_Manual_funcional.docx) y [PDF](../12_Manuales/Funcional/DOC-022_Manual_funcional.pdf).

DOC-022  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Aozmar Azael Garcia Candela  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Propósito y límites

Describe las respuestas de FitPilot que se validarían en una implementación futura. La persona adulta titular configura objetivo, captura actividad, interpreta tendencias y gestiona decisiones y su privacidad. Los roles de operación se describen en DOC-011 y DOC-015.

#### Catálogo y dependencias

*Tabla 1. Comportamiento previsto por módulo*

| Flujo | Reglas | Comportamiento y trazabilidad |
| --- | --- | --- |
| Cuenta y perfil | RN-001, RN-002 | Inicio y alta; perfil apto para objetivos y actividad con fecha, equipo, experiencia y disponibilidad. Si no hay elegibilidad, limitar personalización. RF-001 y RF-002. |
| Actividad y progreso | RN-003, RN-012 | Registrar pasos, deportes y peso con fecha, unidad y fuente. Historial conserva jerarquía por fecha local y señala ausencia. RF-003 a RF-005. |
| Calorías y tendencias | RN-004 y RN-005 | Muestra intervalo explicable y fecha. Con pocos registros, indica insuficiencia y deja estimación sin ajustar. RF-006 y RF-007. |
| Plan y sesión | RN-006, RN-007 y RN-008 | Plan acorde al tiempo y equipo. Completar sesión y dificultad opcional. Reorganizar solo pendientes. Confirmar revisión vigente. RF-008 a RF-010. |
| Entrenador y propuestas | RN-008, RN-009 y RN-011 | Preguntar faltantes o explicar. Establecer abstención en riesgo. Mostrar diferencias y permitir editar, rechazar o confirmar. RF-011 y RF-012. |
| Privacidad, ayudas y preferencias | RN-010, RN-012 | Optar por chat, exportar, retirar y eliminar con confirmación. Mantener avisos y ayuda contextual según estado. RF-013 y RF-014. |

#### Escenarios de excepción

Cambio de agenda: editar disponibilidad, regenerar vista previa, conservar completadas, confirmar o descartar. Con conexión insuficiente, conservar la revisión en pantalla y reintentar según el diseño aprobado. Consentimiento retirado: dejar de ofrecer asistencia, continuar actividad y plan manuales. Estimación sin cobertura: explicar dato faltante y calendario de registros antes de mostrar tendencia.

#### Referencias y documentos relacionados

DOC-004 ERS y catálogo · DOC-010 UX · DOC-013 manual de usuario · DOC-008 diseño de IA.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-015 · Manual de administración propuesta

Edición original en [Word](../12_Manuales/Administrador/DOC-015_Manual_de_administrador.docx) y [PDF](../12_Manuales/Administrador/DOC-015_Manual_de_administrador.pdf).

DOC-015  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez y Felix  
Revisión propuesta · Alberto Getsemani Trejo Saucedo  
Estado · Elaborado · pendiente de validación

#### Alcance y justificación

RF-001 a RF-014 cubren el uso personal de FitPilot. Una consola de administración de registros de salud ampliaría el acceso y el riesgo sin una necesidad establecida en el MVP. La fase documental contempla operación técnica y gestión de derechos mediante procedimientos aparte sujetos a revisión.

#### Permisos operativos hipotéticos

*Tabla 1. Acciones, responsabilidad y evidencia*

| Acción | Permiso o condición | Evidencia prevista |
| --- | --- | --- |
| Atender recuperación | Soporte reduce tratamiento a referencia, canal verificado y estado. Ceder verificación al proveedor de identidad delegado. | Referencia, tipo de trámite y resolución. |
| Tramitar exportación o baja | Reautenticación del titular. Operación utiliza referencias y estado, sin consulta general a peso, plan o chat. | Estado, vencimiento y confirmación. |
| Pausar asistencia conversacional | Operación autorizada ante señal de seguridad y con revisión de Felix. | Motivo categórico, alcance, fecha estimada y registro de cambio. |
| Aplicar acceso excepcional | Caducidad y alcance explícitos tras revisión. Revocar cuando termine el trámite. | Identidad operativa, finalidad, aprobador real y cierre. |

#### Procedimiento de atención

1. Verifique el tipo de solicitud y la titularidad del canal. 2. Consulte únicamente los metadatos permitidos por DOC-011. 3. Registre el cambio o escale sin adjuntar datos sensibles. 4. Comunique el estado a la persona titular con la referencia. 5. Termine el acceso excepcional y anote el resultado. Si carece de verificación, informe que el trámite requiere recuperar la cuenta. Si descubre un acceso fuera de alcance, escale como incidente conforme a DOC-019.

#### Referencias y documentos relacionados

DOC-004 RF-001 y RF-013 · DOC-011 roles y permisos · DOC-016 operación · DOC-019 incidentes.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-016 · Manual de operación y continuidad

Edición original en [Word](../12_Manuales/Operacion/DOC-016_Manual_de_operacion.docx) y [PDF](../12_Manuales/Operacion/DOC-016_Manual_de_operacion.pdf).

DOC-016  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez y Alberto Getsemani Trejo Saucedo  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Operación propuesta

Supervisar disponibilidad de acceso, actividad, plan, privacidad y redacción por separado. Comparar p95 objetivo de 2 s para lectura básica con prueba futura a 100 sesiones concurrentes. Vigilar colas de trámites, cambios rechazados y señales centinela. Telemetría registra categoría, revisión y resultado.

#### Flujo de incidentes

*Tabla 1. Seguir por gravedad*

| Señal | Acción y escalamiento | Cierre |
| --- | --- | --- |
| Acceso fuera de titular o sugerencia de riesgo | Pausar la ruta afectada, conservar evidencia categórica y escalar a Felix y Saul. Informar a Alberto para coordinación. | Control revisado, casos centinela preparados y ventana de reactivación aprobada en operación hipotética. |
| Proveedor de texto no disponible | Mostrar ruta manual, mantener plan y registro. Anotar dependencia y duración. | Revisar disponibilidad y comprobar que la redacción vuelve sin campos indebidos. |
| Confirmaciones repetidas o fallos persistentes | Congelar aplicación de cambios que afecten integridad, identificar revisiones coherentes y usar procesamiento de recuperación. | Reconciliar un efecto por operación y revisar cuentas con evidencia autorizada. |
| Cola de derechos atrasada | Confirmar identidad, preservar referencia, escalar al responsable de tratamiento y priorizar según plazo verificado. | Informar resolución segura y validar cierre dentro de obligaciones aplicables. |

#### Continuidad, recuperación y turnos

Al detectar pérdida de datos, suspender escrituras afectadas y coordinar restauración en ambiente aislado. Reconciliar sesiones, revisiones y bajas. Verificar acceso y copia antes de recuperar servicio. RTO 8 h, RPO 24 h candidatos. Tras el restablecimiento, registrar impacto, causa, cambios y medidas. El turno entrega solicitudes pendientes, modo activo, revisiones, alertas y dueño de cada actividad. Usar DOC-019 para incidentes de privacidad.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-017 · Manual de mantenimiento

Edición original en [Word](../12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.docx) y [PDF](../12_Manuales/Mantenimiento/DOC-017_Manual_de_mantenimiento.pdf).

DOC-017  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez y Felix  
Revisión propuesta · Alberto Getsemani Trejo Saucedo  
Estado · Elaborado · pendiente de validación

#### Objeto y programa

Preventivo: revisar caducidad de accesos y licencias, dependencias, capacidad, respaldo y casos centinela. Correctivo: resolver causalidad y confirmar recuperación. Adaptativo: revisar proveedor, regulación o entorno. Evolutivo: evaluar funcionalidades con impacto en requerimientos, datos, UX y riesgos.

#### Solicitud y seguimiento

1. Vincular incidencia o propuesta con RF/RNF, RSK y componente. 2. Documentar reproducción conceptual o evidencia disponible de operación futura, alcance y prioridad sin datos sensibles. 3. Verificar efecto en historial, consentimiento, eliminación y accesibilidad. 4. Planear validaciones, reversión y avisos. 5. Gestionar aceptación antes de una edición de línea base. 6. Actualizar versiones, ADR y catálogo de riesgos. 7. Comprobar monitoreo y finalizar cuando el criterio esté demostrado.

#### Casos de mantenimiento

*Tabla 1. Tareas prescritas y resultado esperado*

| Motivo | Procedimiento | Salida |
| --- | --- | --- |
| Actualizar catálogo de ejercicios | Proponer versión, solicitar revisión deportiva, compatibilidad de equipo y variantes accesibles. Mantener referencias a ejercicios anteriores en planes completados. | Versión registrada y casos de ejercicio despublicado o reemplazado. |
| Actualizar método energético | Recalcular solo en el contexto aprobado y versionar. Comparar casos con referencia y explicar diferencias. | Resultados comparables por fecha y método; reversión disponible. |
| Cambiar proveedor externo | Revisar contrato, retención, accesibilidad y degradación. Repetir evaluación de salida y de egreso antes de habilitar. | Ficha ADR, autorización de cambios y defensa del modo manual. |
| Incidente de datos | Proteger copia de evidencia mínima, detener permisos indebidos, tramitar y comprobar borrado o recuperación. | Registro de incidente y acciones preventivas. |

#### Referencias y documentos relacionados

DOC-005 control de cambios · DOC-006 riesgos · DOC-007 ADR · DOC-012 catálogo de pruebas · DOC-019 seguridad.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-018 · Manual de inteligencia artificial

Edición original en [Word](../12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.docx) y [PDF](../12_Manuales/Inteligencia_Artificial/DOC-018_Manual_de_inteligencia_artificial.pdf).

DOC-018  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Propósito y límites

Opera con el modelo conceptual DOC-008. El cálculo de energía, armado de plan y validación usan métodos y reglas revisables. La asistencia conversa con contexto mínimo, explica y plantea borradores. La persona decide si aplica cambios. Se excluyen diagnósticos y prescripción.

#### Revisión del flujo

![DIA-701_Flujo_IA](../07_Inteligencia_Artificial/DIA-701_Flujo_IA.png)

*Figura 1. DIA-701 · Autoridad y control del usuario.*

1. Confirme que el contexto corresponde al titular y que la finalidad está vigente. 2. Clasifique si corresponde calcular, preguntar, abstenerse o explicar. 3. Use únicamente los atributos obligatorios. 4. Revise coherencia de razones y salida. 5. Si la salida es incierta, use respuesta segura sin proveedor. 6. Anote categoría, versión y resultado mínimo. 7. Presente vista previa y vuelva a comprobar revisión al confirmar.

#### Errores y supervisión

*Tabla 1. Procedimientos ante salidas no previstas*

| Situación | Acción de operación propuesta |
| --- | --- |
| Estimación incompleta o incoherente | Conservar intervalo previo con su fecha o indicar datos faltantes. Remitir a revisión de método. |
| Recomendación riesgosa | Bloquear visualización, conservar plan vigente, revisar caso centinela con Felix y reevaluar la versión. |
| Fallo de generación | Mostrar modo manual, seguir permitiendo registro y cambios deterministas que pasen reglas. |
| Cambio de distribución o sesgo | Comparar variantes de casos equivalentes, equipo, idioma y experiencia. Investigar diferencias de abstención con criterios y fuentes revisadas. |

#### Referencias y documentos relacionados

DOC-008 · MATRIZ_EVALUACION_IA.xlsx · DOC-011 · DOC-012. NIST AI RMF. https://doi.org/10.6028/NIST.AI.100-1

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

### DOC-020 · Manual de instalación y despliegue propuesto

Edición original en [Word](../12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.docx) y [PDF](../12_Manuales/Despliegue_Propuesto/DOC-020_Manual_de_despliegue_propuesto.pdf).

DOC-020  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Saul Ernesto Sanchez Lopez  
Revisión propuesta · Felix  
Estado · Elaborado · pendiente de validación

#### Ambientes conceptuales

Separar validación con datos sintéticos, preproducción con permisos mínimos y producción eventual con controles aprobados. Separar identidad, almacenamiento, monitoreo y secretos por ambiente. Cliente móvil, servicio modular, trabajador y almacén cifrado siguen ADR-001 a ADR-005. Confirmar proveedor, región, distribución y licencias antes de contratar.

#### Validaciones previas

![DIA-606_UML_Despliegue](../06_Arquitectura/Diagramas/DIA-606_UML_Despliegue.png)

*Figura 1. DIA-606 · Dispositivo, servicio y custodia.*

*Tabla 1. Puertas propuestas*

| Puerta | Evidencia requerida |
| --- | --- |
| Diseño | Validar privacidad y datos, seguridad y política de personalización. Identificar responsables, transferencias y modo manual. |
| Artefacto | Identificar revisiones de cliente, servicio, método y catálogo compatibles. Definir rollback siempre que preserve registros. |
| Integración | Verificar identidad, correo y autorización independiente. Para IA, revisar egreso permitido y estado degradado. |
| Continuidad | Copia recuperable, revisión de bajas y plan de monitoreo. Todos los casos de alto impacto con evidencia. |
| Accesibilidad | Verificar foco, texto, ayudas, errores y nombres accesibles en recorridos pertinentes antes de ampliar la exposición. |

#### Secuencia conceptual de actualización

1. Confirmar alcance, riesgos y comunicación. 2. Verificar ambientes, datos y revisiones compatibles. 3. Validar en ambiente autorizado. 4. Definir exposición inicial con monitoreo de lectura, escritura y salvaguardas. 5. Si los controles cumplen, ampliar el alcance planificado. 6. Registrar cambios y lecciones. Ante fallo de seguridad o escritura, detener exposición, conservar registros y restaurar solo tras reconciliar. Para degradación de IA, mantener servicio sin redacción.

#### Referencias y documentos relacionados

DOC-007 · DOC-011 · DOC-012 · DOC-016.

#### Historial documental

v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.

El manual de seguridad DOC-019 se incorpora en [seguridad, calidad y pruebas](04-seguridad-calidad-y-pruebas.md#doc-019--manual-de-seguridad-y-privacidad). La guía de identidad DOC-021 se incorpora en [diseño y arquitectura](03-diseno-y-arquitectura.md#doc-021--guía-de-identidad-visual-y-sistema-de-diseño).

## Glosario técnico

| Término | Uso en FitPilot |
|---|---|
| Abstención | Estado en que no se emite orientación personalizada por falta de datos o restricción de seguridad. |
| ADR | Registro de una decisión de arquitectura con alternativa, justificación y consecuencias. |
| Ajuste | Modificación propuesta a una estimación o un plan tras observar un cambio de contexto con condiciones suficientes. |
| BPMN | Notación de procesos para mostrar actores, tareas, eventos y decisiones. |
| C4 | Modelo de vistas de contexto, contenedores, componentes y código. El expediente utiliza las vistas conceptuales pertinentes. |
| Consentimiento | Control documentado de decisión sobre el tratamiento para las finalidades que lo requieran. |
| Dato sintético | Valor ilustrativo que no identifica a una persona real. |
| EDT | Estructura de desglose del trabajo orientada a productos verificables. |
| ERS | Especificación de requerimientos de software. |
| Estimación de mantenimiento | Rango orientativo de energía que aproxima el gasto según supuestos y evidencia disponible. |
| Fuente maestra | Artefacto donde se mantiene un dato o identificador para referencia del resto del expediente. |
| Holgura | Diferencia entre el inicio tardío y el inicio temprano de un paquete. |
| IAM | Gestión de identidades y accesos para verificar identidad, permisos y trazabilidad. |
| IA generativa | Tecnología propuesta para formular y explicar sugerencias dentro de límites controlados. |
| MVP | Producto mínimo viable propuesto a partir de la funcionalidad imprescindible. |
| MoSCoW | Priorización por Must, Should, Could y Won't para una ventana definida. |
| RACI | Distribución responsable, autoridad final, consultado e informado para cada paquete. |
| Residual | Exposición que se estima conservar después de aplicar los tratamientos previstos. |
| Ruta crítica | Cadena de paquetes de holgura nula que determina la duración mínima de la red. |
| Salvaguarda | Control de detección, prevención o respuesta ante un riesgo. |
| Trazabilidad | Relación entre elementos identificados y la evidencia documental que permite reconstruir su origen y verificación. |
| UAT | Pruebas de aceptación por usuarios, previstas para una implementación posterior. |
| WCAG | Pautas de accesibilidad de contenido web, utilizadas como referencia pertinente de diseño. |
| Wireframe | Representación visual de distribución y jerarquía con baja fidelidad. |

## Referencias bibliográficas

Las referencias siguen APA 7 y conservan los códigos REF del expediente. El registro maestro detalla los documentos que usan cada fuente y el propósito de cada consulta. [Registro original de referencias](../15_Referencias/REFERENCIAS.md).

- **REF-26** · American College of Sports Medicine. (2026). *Science spotlight: ACSM releases new position stand on resistance training*. [Consultar fuente](https://acsm.org/science-spotlight-acsm-releases-new-position-stand-on-resistance-training/).

- **REF-19** · American College of Sports Medicine. (2026). *Wearables hold top spot in ACSM’s 2027 fitness trends*. [Consultar fuente](https://acsm.org/2027-fitness-trends/).

- **REF-11** · Autio, C., Schwartz, R., Dunietz, J., Jain, S., Stanley, M., Tabassi, E., Hall, P., & Roberts, K. (2024). *Artificial intelligence risk management framework: Generative artificial intelligence profile* (NIST AI 600-1). National Institute of Standards and Technology. [Consultar fuente](https://doi.org/10.6028/NIST.AI.600-1).

- **REF-14** · Brown, S. (s. f.). *The C4 model for visualising software architecture*. [Consultar fuente](https://c4model.com/).

- **REF-29** · Expo. (s. f.). *Expo documentation*. [Consultar fuente](https://docs.expo.dev/).

- **REF-30** · FastAPI. (s. f.). *FastAPI documentation*. [Consultar fuente](https://fastapi.tiangolo.com/).

- **REF-22** · Fitbod. (2026). *How Fitbod creates your workout*. [Consultar fuente](https://help.fitbod.me/hc/en-us/articles/360004429814-How-Fitbod-Creates-Your-Workout).

- **REF-18** · Instituto Nacional de Estadística y Geografía. (2026). *Módulo de Práctica Deportiva y Ejercicio Físico (MOPRADEF) 2025*. [Consultar fuente](https://inegi.org.mx/contenidos/saladeprensa/boletines/2026/mopradef/mopradef2025_CP.pdf).

- **REF-06** · ISO & IEC. (2022). *Information security, cybersecurity and privacy protection — Information security management systems — Requirements* (ISO/IEC 27001:2022). [Consultar fuente](https://www.iso.org/standard/27001).

- **REF-08** · ISO & IEC. (2023). *Information technology — Artificial intelligence — Guidance on risk management* (ISO/IEC 23894:2023). [Consultar fuente](https://www.iso.org/standard/77304.html).

- **REF-09** · ISO & IEC. (2023). *Information technology — Artificial intelligence — Management system* (ISO/IEC 42001:2023). [Consultar fuente](https://www.iso.org/standard/42001).

- **REF-04** · ISO & IEC. (2023). *Systems and software engineering — Systems and software Quality Requirements and Evaluation (SQuaRE) — Product quality model* (ISO/IEC 25010:2023). [Consultar fuente](https://www.iso.org/standard/78176.html).

- **REF-02** · ISO, IEC, & IEEE. (2018). *Systems and software engineering — Life cycle processes — Requirements engineering* (ISO/IEC/IEEE 29148:2018). [Consultar fuente](https://www.iso.org/standard/72089.html).

- **REF-07** · ISO, IEC, & IEEE. (2021–2022). *Software and systems engineering — Software testing* (ISO/IEC/IEEE 29119, partes 1–3). [Consultar fuente](https://www.iso.org/committee/45086/x/catalogue/).

- **REF-03** · ISO, IEC, & IEEE. (2022). *Software, systems and enterprise — Architecture description* (ISO/IEC/IEEE 42010:2022). [Consultar fuente](https://www.iso.org/standard/74393.html).

- **REF-05** · ISO. (2018). *Risk management — Guidelines* (ISO 31000:2018). [Consultar fuente](https://www.iso.org/standard/31000).

- **REF-16** · ISO. (2019). *Ergonomics of human-system interaction — Part 210: Human-centred design for interactive systems* (ISO 9241-210:2019). [Consultar fuente](https://www.iso.org/standard/77520.html).

- **REF-27** · Ley Federal de Protección de Datos Personales en Posesión de los Particulares. (2025, 20 de marzo). *Diario Oficial de la Federación* (última reforma del 14 de noviembre de 2025). [Consultar fuente](https://www.diputados.gob.mx/LeyesBiblio/pdf/LFPDPPP.pdf).

- **REF-23** · Mifflin, M. D., St Jeor, S. T., Hill, L. A., Scott, B. J., Daugherty, S. A., & Koh, Y. O. (1990). A new predictive equation for resting energy expenditure in healthy individuals. *The American Journal of Clinical Nutrition, 51*(2), 241–247. [Consultar fuente](https://doi.org/10.1093/ajcn/51.2.241).

- **REF-21** · MyFitnessPal. (2026). *Introducing Nutrition Coach: Your nutrition assistant*. [Consultar fuente](https://support.myfitnesspal.com/hc/en-us/articles/45212266254221-Introducing-Nutrition-Coach-Your-Nutrition-Assistant).

- **REF-24** · National Institute of Diabetes and Digestive and Kidney Diseases. (2017). *About the Body Weight Planner*. [Consultar fuente](https://www.niddk.nih.gov/health-information/weight-management/body-weight-planner/).

- **REF-13** · Object Management Group. (2014). *Business Process Model and Notation* (versión 2.0.2). [Consultar fuente](https://www.omg.org/spec/BPMN/2.0.2/).

- **REF-12** · Object Management Group. (2017). *Unified Modeling Language* (versión 2.5.1). [Consultar fuente](https://www.omg.org/spec/UML/2.5.1/).

- **REF-28** · OWASP Foundation. (s. f.). *Application Security Verification Standard* (versión 5.0.0). [Consultar fuente](https://asvs.owasp.org/).

- **REF-31** · PostgreSQL Global Development Group. (s. f.). *About PostgreSQL*. [Consultar fuente](https://www.postgresql.org/about/).

- **REF-01** · Project Management Institute. (2025). *A guide to the project management body of knowledge (PMBOK® guide)* (8.ª ed.). [Consultar fuente](https://www.pmi.org/es-419/standards/pmbok).

- **REF-32** · Sakimura, N., Bradley, J., Jones, M., de Medeiros, B., & Mortimore, C. (2023). *OpenID Connect Core 1.0 incorporating errata set 2*. OpenID Foundation. [Consultar fuente](https://openid.net/specs/openid-connect-core-1_0.html).

- **REF-17** · Schwaber, K., & Sutherland, J. (2020). *The Scrum guide*. [Consultar fuente](https://scrumguides.org/download.html).

- **REF-20** · Strava. (2026, 8 de enero). *Strava launches new Instant Workouts feature worldwide*. [Consultar fuente](https://press.strava.com/en-gb/articles/strava-launches-new-instant-workouts-feature-worldwide-to-provide).

- **REF-10** · Tabassi, E. (2023). *Artificial intelligence risk management framework (AI RMF 1.0)* (NIST AI 100-1). National Institute of Standards and Technology. [Consultar fuente](https://doi.org/10.6028/NIST.AI.100-1).

- **REF-25** · World Health Organization. (2020). *WHO guidelines on physical activity and sedentary behaviour*. [Consultar fuente](https://www.who.int/publications/i/item/9789240015128).

- **REF-15** · World Wide Web Consortium. (2024, 12 de diciembre). *Web Content Accessibility Guidelines (WCAG) 2.2*. [Consultar fuente](https://www.w3.org/TR/2024/REC-WCAG22-20241212/).

## Anexos técnicos

- [Especificación de requerimientos y trazabilidad](02-analisis-y-requerimientos.md#catálogo-y-trazabilidad).
- [Diagramas, datos, interfaces y ADR](03-diseno-y-arquitectura.md).
- [Matriz de accesos, calidad y pruebas](04-seguridad-calidad-y-pruebas.md#matrices-de-seguridad-y-calidad).
- [Operación y evolución · v0.2](../../FitPilot.pdf#page=48).
