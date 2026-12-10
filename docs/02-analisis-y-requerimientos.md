# 02 · Análisis y requerimientos

**Elaborado por Aozmar Azael Garcia Candela.**

[Índice general](../README.md) · [01](01-proyecto-y-planificacion.md) · [03](03-diseno-y-arquitectura.md) · [04](04-seguridad-calidad-y-pruebas.md) · [05](05-manual-de-usuario.md) · [06](06-manual-tecnico.md)

[Actores y alcance de la ERS](#actores-y-alcance-de-la-ers) · [Procesos, casos de uso y flujos de usuario](#procesos-casos-de-uso-y-flujos-de-usuario) · [Especificación de requerimientos incorporada](#especificación-de-requerimientos-incorporada) · [Catálogo y trazabilidad](#catálogo-y-trazabilidad) · [Especificación de interacciones](#especificación-de-interacciones)

## Actores y alcance de la ERS

La persona visitante inicia el alta o la recuperación. La persona titular configura su perfil, registra actividad y decide sobre planes y datos. Identidad y notificaciones son dependencias propuestas. Los roles de soporte y operación atienden trámites con permisos limitados según [seguridad](04-seguridad-calidad-y-pruebas.md). El entrenador virtual redacta orientación dentro del contexto autorizado.

La ERS conserva 14 requisitos funcionales, 8 no funcionales y 12 reglas de negocio. Las fichas y matrices inferiores recogen condición, prioridad, historias, criterios, estados, dependencias y casos de uso. Los teléfonos, componentes y servicios forman parte del [diseño y arquitectura](03-diseno-y-arquitectura.md). Las perspectivas v0.2 se consultan en [funciones por recorrido](../../FitPilot.pdf#page=7) y [reglas y atributos de calidad](../../FitPilot.pdf#page=13).

## Procesos, casos de uso y flujos de usuario

La vista AS-IS describe herramientas dispersas. La vista TO-BE reúne registro, consulta, revisión y decisión. El primer recorrido se detalla en el [manual de usuario](05-manual-de-usuario.md) y las pruebas futuras en [calidad](04-seguridad-calidad-y-pruebas.md).

```mermaid
flowchart LR
    A[Visita] --> B{Acceso}
    B -->|Alta o inicio de sesión| C[Configurar o recuperar perfil]
    B -->|Recuperación| D[Solicitar recuperación]
    D --> B
    C --> E[Inicio]
    E --> F[Actividad e historial]
    E --> G[Mantenimiento y tendencias]
    E --> H[Plan y sesión]
    E --> I[Privacidad y preferencias]
    E --> K[Entrenador optativo]
    H --> J[Vista previa de adaptación]
    K --> J
    J --> L{Decisión}
    L -->|Confirmar con versión vigente| H
    L -->|Editar| J
    L -->|Descartar o resolver conflicto| H
```

![Proceso actual hipotético](../02_Investigacion_y_Negocio/DIA-201_AS-IS.png)

[Abrir SVG a tamaño completo](../02_Investigacion_y_Negocio/DIA-201_AS-IS.svg).

![Proceso propuesto con confirmación explícita](../02_Investigacion_y_Negocio/DIA-202_TO-BE.png)

[Abrir SVG a tamaño completo](../02_Investigacion_y_Negocio/DIA-202_TO-BE.svg).

### Detalle de actividad y secuencia

![Actividad de registro manual](../06_Arquitectura/Diagramas/DIA-609_UML_Actividad.png)

[Abrir SVG a tamaño completo](../06_Arquitectura/Diagramas/DIA-609_UML_Actividad.svg).

![Secuencia de adaptación semanal](../06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.png)

[Abrir SVG a tamaño completo](../06_Arquitectura/Diagramas/DIA-604_UML_Secuencia.svg).

![Mapa visual de recorridos](../09_UX_UI/04_Flujos/UX-01_Mapa_de_recorridos.png)

### Secuencia de confirmación de un cambio

```mermaid
sequenceDiagram
    actor P as Persona titular
    participant U as Pantallas de adaptación
    participant A as ARQ-04 Plan
    P->>U: Solicita adaptar la semana
    U->>A: Envía restricciones y revisión base
    A-->>U: Devuelve una vista previa versionada
    U-->>P: Muestra el cambio y las sesiones conservadas
    alt La persona confirma
        P->>U: Confirma la vista previa
        U->>A: Solicita aplicar la revisión
        alt Revisión vigente
            A-->>U: Devuelve el plan actualizado
        else Conflicto de versión
            A-->>U: Conserva el plan vigente y avisa del conflicto
        end
    else La persona edita
        P->>U: Ajusta los parámetros
        U->>A: Solicita una vista previa actualizada
        A-->>U: Devuelve la nueva vista previa
    else La persona descarta
        P->>U: Descarta la propuesta
        U-->>P: Muestra el plan vigente
    end
```

## Especificación de requerimientos incorporada

### DOC-004 · Especificación de requerimientos

Edición original en [Word](../03_Ingenieria_de_Requerimientos/DOC-004_ERS.docx) y [PDF](../03_Ingenieria_de_Requerimientos/DOC-004_ERS.pdf).

*Producto, reglas, interfaces y criterios de aceptación del MVP.*

| Control | Registro |
| --- | --- |
| Versión y fecha | 1.0 · 9 de diciembre de 2026 |
| Estado | Elaborado · pendiente de validación |
| Responsable asignado | Aozmar Azael Garcia Candela |
| Revisión propuesta | David Jonatan Castañeda Valenzuela / Saul Ernesto Sanchez Lopez / Axel Espinoza Blanco |
| Autoría material | Asistencia documental de Codex |
| Historial | 1.0 · Emisión del expediente conceptual |

#### 01  Propósito y línea base

Esta especificación establece el comportamiento de FitPilot como aplicación ficticia de bienestar para personas adultas. Su propósito es permitir la revisión del alcance y servir como insumo para una eventual construcción. La línea base de producto y las decisiones de México y población 18+ quedan sujetas a la validación del Product Owner.

Alcance MVP. Acceso, perfil, actividad manual, historial, energía orientativa, plan semanal, registro de sesiones, adaptación bajo confirmación, entrenador virtual acotado y control de privacidad. Se posponen dispositivos conectados y notificaciones externas. Quedan excluidos diagnóstico, prescripción, red social, menores y panel administrativo para gestionar contenidos.

La persona titular opera sobre sus datos. Un servicio de identidad y un proveedor lingüístico podrán intervenir como sistemas secundarios en una implementación futura. Los controles de seguridad, el consentimiento y las reglas energéticas y del plan conservan su autoridad fuera del modelo conversacional.

#### 02  Requerimientos de negocio y usuario

| Objetivo | Necesidad | Resultado esperado |
| --- | --- | --- |
| OBJ-001 | NEC-001 | Crear un perfil útil y registrar la actividad cotidiana sin duplicar esfuerzo. |
| OBJ-002 | NEC-002 | Entender la estimación energética, sus factores y sus límites. |
| OBJ-003 | NEC-003 | Seguir un plan semanal viable y adaptar cambios con control. |
| OBJ-004 | NEC-004 | Controlar las propuestas y el tratamiento de la información personal. |
| OBJ-005 | NEC-005 | Demostrar el alcance documental mediante evidencias trazables. |

Los recorridos empiezan por comprender qué registrar, obtener un resultado orientativo y adaptar el plan bajo control de la persona. Las necesidades se concretan en catorce historias HU, cada una vinculada a un caso de uso, una familia visual, una interfaz conceptual, una regla y un criterio de aceptación.

Épicas. EP-01 activa la cuenta y los registros cotidianos. EP-02 explica energía y cobertura. EP-03 entrega y adapta el plan semanal. EP-04 conserva control sobre sugerencias y datos. La operación posible de cada una depende de las condiciones listadas en el catálogo.

#### 03  Reglas del producto

| Regla | Nombre | Condición |
| --- | --- | --- |
| RN-001 | Elegibilidad | Se requiere declaración de mayoría de edad. Si es negativa o falta, se detiene el alta y se omite la fecha de nacimiento exacta. |
| RN-002 | Propiedad y minimización | Solo se consultan o modifican registros propios. Un rol operativo accede a información de control minimizada según mandato y vigencia. |
| RN-003 | Unidad, fecha y fuente | Pasos en enteros no negativos, duración en minutos, peso en kg positivos, fecha local y fuente manual en el MVP. Las unidades se muestran antes de confirmar. Cero observado es distinto de ausencia. |
| RN-004 | Estimación orientativa | La estimación se presenta como rango orientativo de kcal/día con fecha, método, factores y limitaciones. El rango representa incertidumbre del modelo, sin confianza estadística declarada. |
| RN-005 | Abstención en tendencias | Se requieren al menos tres mediciones de peso válidas por semana durante dos semanas comparables. Con menor evidencia se informa cobertura insuficiente. El peso registrado no permite deducir ingesta ni actualizar por sí solo la estimación. |
| RN-006 | Restricciones del plan | Los días, tiempo y equipo delimitan el plan. El catálogo y las reglas de recuperación preceden a la generación. Una condición incompatible suspende la personalización afectada. |
| RN-007 | Historial de sesión | Una sesión completada se registra una vez por referencia inequívoca. La dificultad es opcional. Omitir una sesión no dispara volumen compensatorio. |
| RN-008 | Confirmación y versión | Solo se aplica una propuesta vigente tras confirmación explícita. Editar crea otra versión. Si cambió el plan vigente o expiró la propuesta, se pide revisar un nuevo borrador. Rechazar conserva el plan. |
| RN-009 | Abstención de seguridad | Ante una señal de lesión, embarazo, trastorno alimentario, condición clínica u otro riesgo relevante se omite la recomendación personalizada afectada y se muestra orientación de seguridad acotada. Ante incertidumbre se solicita una aclaración o se deriva según riesgo. |
| RN-010 | Consentimiento y derechos | Se registra la opción vigente con propósito y versión. La retirada corta el uso afectado. Las solicitudes de exportación y eliminación protegen la identidad, el acceso temporal y el seguimiento del titular. |
| RN-011 | Continuidad sin asistente | Si falla el proveedor o se retira el permiso correspondiente, siguen disponibles los recorridos manuales autorizados. Se comunica el estado sin alterar datos ni plan. |
| RN-012 | Registro auditable | Conservar identificador, fecha, versión, motivo técnico acotado y evento para verificar decisiones. Evitar incluir texto sensible en auditoría y telemetría. |

#### 04  Casos de uso y requerimientos funcionales

![DIA-301_Casos_de_uso](../03_Ingenieria_de_Requerimientos/DIA-301_Casos_de_uso.png)

*Figura 1 · DIA-301. La persona titular accede a las 14 familias funcionales; las dependencias específicas se controlan en la matriz.*

Los identificadores de caso, historia, requerimiento y pantalla comparten sufijo para facilitar lectura. Un caso de uso representa el flujo y sus variantes, mientras que una familia UI puede agrupar más de una vista.

#### CU-001 · Acceso

RF-001 / HU-001 / UI-001. El sistema deberá proveer alta, ingreso verificado y recuperación uniforme de la cuenta. Proteger el acceso a información personal y permitir recuperar el control de la cuenta.

Actor principal. Persona visitante o titular. Participación secundaria. Servicio de identidad hipotético en acceso y recuperación.

Condiciones. Persona visitante con correo disponible. La recuperación parte de una sesión cerrada. Entradas. Declaración 18+, correo, credencial o solicitud de recuperación. Resultado observable. Estado de alta, acceso o mensaje neutro de recuperación. Postcondición. Sesión asociada a la persona titular únicamente tras autenticación válida.

Flujo principal. Elegir Crear cuenta, declarar elegibilidad y enviar datos. Completar la verificación propuesta. Entrar con la cuenta validada. Abrir la configuración inicial.

Ruta alternativa. En una cuenta existente, elegir Iniciar sesión y entrar a Inicio. Para recuperación, solicitar enlace y elegir nueva credencial desde el canal verificado.

Excepción y recuperación. Una declaración menor de edad detiene el alta antes de persistir el perfil. Un enlace vencido vuelve a la solicitud. Solicitar recuperación de un correo desconocido muestra el mismo mensaje neutro.

CA-001 · Aceptación. Dada una cuenta adulta verificada, cuando autentica con credencial válida, se inicia una sola sesión titular y se dirige al siguiente paso según el estado del perfil.

Dependencias y datos. Inicio independiente. RN-001, RN-002. ARQ-01. ENT-001. No aplica. Canal eventual de identidad. Recuperación por mensaje de respuesta uniforme, enlace de un solo uso y expiración propuesta de 15 min.

#### CU-002 · Perfil y objetivos

RF-002 / HU-002 / UI-002. El sistema deberá capturar y revisar el perfil autorizado de la persona. Personalizar sin pedir datos ajenos al objetivo del producto.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida y primera configuración o edición posterior. Entradas. Objetivo, experiencia, actividad habitual, disponibilidad, tiempo, equipo y datos energéticos voluntarios. Resultado observable. Resumen revisable del perfil y estado de completitud por módulo. Postcondición. Perfil asociado únicamente a la cuenta y disponible para recorridos autorizados.

Flujo principal. Elegir un objetivo, declarar experiencia y actividad habitual, seleccionar días/tiempo/equipo, revisar y guardar preferencias.

Ruta alternativa. Con equipo no especificado se solicita aclaración para el plan. Puede posponer datos exclusivos de energía y continuar con registro manual.

Excepción y recuperación. Si no hay días seleccionados y se solicita un plan, se explica el dato requerido. Valores fuera del formato admitido permanecen editables.

CA-002 · Aceptación. Dada una cuenta adulta, cuando guarda objetivo, experiencia, días, tiempo y equipo válidos, los datos confirmados se muestran al volver a Perfil.

Dependencias y datos. RF-001. RN-001, RN-002, RN-006. ARQ-02. ENT-002. No aplica. El plan requiere los campos de disponibilidad. Energía exige sus propias entradas y consentimiento aplicable.

#### CU-003 · Inicio y resumen

RF-003 / HU-003 / UI-003. El sistema deberá mostrar el resumen por día local y el estado de cada módulo. Ofrecer una orientación diaria con una siguiente acción visible.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida y perfil básico disponible. Entradas. Datos del titular del día local y estados de módulos. Resultado observable. Resumen del día con acciones de Actividad, Calorías y Plan. Postcondición. Navegación a la siguiente tarea conservando la fecha local.

Flujo principal. Abrir Inicio. Leer fecha, registros y estado de estimación/plan. Elegir el acceso directo que corresponda.

Ruta alternativa. Si un módulo carece de datos, mostrar su estado inicial y acción para completarlo. Cero explícito se lee como un valor registrado.

Excepción y recuperación. Si falla una parte del resumen, indicar qué sección no pudo actualizarse y dejar accesos a las secciones restantes.

CA-003 · Aceptación. Dado un día local con una actividad confirmada de 4 200 pasos, al abrir Inicio aparece ese registro bajo el día correspondiente y el botón para registrar otra actividad.

Dependencias y datos. RF-001 y RF-002. RN-002, RN-003. ARQ-02. ENT-002, ENT-003, ENT-004, ENT-005, ENT-007. No aplica. Intervalos diarios según zona del registro. El horario del servicio se conserva independientemente de la fecha efectiva local.

#### CU-004 · Registrar actividad

RF-004 / HU-004 / UI-004. El sistema deberá registrar observaciones de actividad y peso con unidad, fecha y fuente. Capturar observaciones útiles para el resumen y el progreso.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida. La persona elige el tipo de observación. Entradas. Pasos, deporte con duración, o peso, más fecha/unidad/fuente. Resultado observable. Recibo del registro o error asociado al campo. Postcondición. Registro visible en historial tras confirmación válida.

Flujo principal. Elegir Registrar actividad. Seleccionar tipo. Completar valor con unidad, verificar fecha y guardar. Ver confirmación.

Ruta alternativa. El registro de un día anterior requiere fecha explícita. Un registro de peso se guarda como observación separada de la actividad.

Excepción y recuperación. Si el valor es inválido o falta unidad aplicable, se conserva el borrador. Ante doble envío del mismo formulario se devuelve el registro ya creado.

CA-004 · Aceptación. Dado un registro manual válido, una confirmación crea una observación fechada con unidad y fuente. Reintentar la misma confirmación conserva un solo registro.

Dependencias y datos. RF-001. RN-002, RN-003, RN-012. ARQ-02. ENT-003, ENT-004, ENT-014. No aplica. Pasos y deporte pueden coexistir. No se convierten deportes a pasos ni se suman automáticamente calorías deportivas.

#### CU-005 · Historial y progreso

RF-005 / HU-005 / UI-005. El sistema deberá mostrar historial filtrable y distinguir ausencia de cero real. Interpretar registros previos sin equiparar vacíos con falta de actividad.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida. Hay registros o el historial está vacío. Entradas. Periodo, tipo de observación y registros propios. Resultado observable. Lista cronológica y resumen textual del periodo. Postcondición. La consulta no altera observaciones.

Flujo principal. Abrir Historial. Elegir periodo y tipo. Revisar lista y resumen. Abrir el detalle de un registro.

Ruta alternativa. Sin datos dentro del intervalo, explicar el filtro y ofrecer registrar. Los días sin observación aparecen como ausentes.

Excepción y recuperación. Si una visualización falla, ofrecer la lista disponible y el estado explícito de la parte no cargada.

CA-005 · Aceptación. Dado un historial con un día sin datos y otro con cero explícito, la lista y el resumen distinguen ambas condiciones.

Dependencias y datos. RF-004. RN-002, RN-003. ARQ-02. ENT-003, ENT-004, ENT-008. No aplica. La gráfica accesible requiere alternativa textual y unidades para todos los valores.

#### CU-006 · Calorías de mantenimiento

RF-006 / HU-006 / UI-006. El sistema deberá mostrar un rango de mantenimiento orientativo con explicación cuando sea elegible. Dar una referencia orientativa con contexto para interpretar su incertidumbre.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Persona elegible, autorización aplicable y datos necesarios según el método propuesto. Entradas. Datos de perfil admitidos, actividad habitual y versión del método. Resultado observable. Rango de mantenimiento orientativo o estado de información insuficiente. Postcondición. Estimación fechada con factores y versión solo cuando se cumplen las condiciones.

Flujo principal. Abrir Calorías. Revisar los datos usados. Consultar rango orientativo. Abrir Cómo se calculó y leer limitaciones.

Ruta alternativa. Si falta una entrada, ofrecer completar Perfil. Si se omite de forma voluntaria, el resto del producto sigue disponible.

Excepción y recuperación. Con una situación de riesgo declarada o sin permiso, se abstiene de estimar y se muestra una alternativa adecuada al estado.

CA-006 · Aceptación. Dado un perfil elegible y suficiente, Calorías muestra rango en kcal/día, fecha, factores utilizados y límite de uso sin sugerir ingesta objetivo.

Dependencias y datos. RF-002 y permiso aplicable de RF-013. RN-004, RN-009, RN-010. ARQ-03. ENT-002, ENT-005, ENT-011. IA-001, IA-006. La fórmula y el ancho del rango requieren validación especializada antes de implementación. Los valores visuales no se derivan en el prototipo.

#### CU-007 · Tendencias energéticas

RF-007 / HU-007 / UI-007. El sistema deberá mostrar tendencia descriptiva solo con cobertura y comparabilidad suficientes. Separar cambio observado, falta de cobertura y error de interpretación energética.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Persona elegible. Existen registros accesibles y estimación anterior o estado inicial. Entradas. Peso fechado con unidad, contexto de comparabilidad y cobertura semanal. Resultado observable. Resumen de tendencia o abstención explícita con cobertura por semana. Postcondición. La estimación se conserva. El historial conserva valores y fechas originales.

Flujo principal. Abrir Tendencias. Comparar cobertura de dos semanas. Revisar tendencia descriptiva si alcanza tres observaciones válidas por semana comparable.

Ruta alternativa. Con menos registros, ver qué ventana está incompleta. Las observaciones atípicas se reflejan como datos por revisar sin editar registros originales.

Excepción y recuperación. Si no es posible comprobar comparabilidad, el estado indica evidencia insuficiente. La variación de peso aislada no genera una cifra de ingesta.

CA-007 · Aceptación. Dadas dos semanas comparables con tres mediciones válidas cada una, la interfaz explica la tendencia observada y conserva la estimación anterior.

Dependencias y datos. RF-004 y RF-006. RN-003, RN-004, RN-005, RN-009. ARQ-03. ENT-003, ENT-004, ENT-005. IA-002, IA-006. No ajustar por peso aislado. Cualquier método futuro requiere base adicional fiable, evaluación especializada y confirmación de la persona.

#### CU-008 · Plan semanal y calendario

RF-008 / HU-008 / UI-008. El sistema deberá ofrecer un plan semanal sujeto a las restricciones vigentes. Entregar una semana realizable dentro de tiempo, días y equipo disponibles.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Perfil con disponibilidad y elegibilidad suficiente para la propuesta. Entradas. Semana local, objetivo, experiencia, equipo, tiempo y restricciones. Resultado observable. Plan semanal con versión, sesiones, duración y motivos de orden. Postcondición. El calendario muestra el plan de la semana seleccionada y distingue descansos.

Flujo principal. Abrir Plan. Revisar la semana activa. Elegir día y consultar las sesiones y descansos previstos.

Ruta alternativa. Si se solicita la primera propuesta, revisar disponibilidad y mostrar un borrador para confirmación. Sin disponibilidad válida se solicita editar el perfil.

Excepción y recuperación. Si el estado impide una propuesta segura, permanecer sin plan personalizado y mostrar orientación acotada.

CA-008 · Aceptación. Dado un perfil con lunes, miércoles y viernes, 25 minutos por día y sin equipo, la propuesta respeta los tres límites en todas sus sesiones.

Dependencias y datos. RF-002 y restricciones de IA-006. RN-006, RN-009. ARQ-04. ENT-002, ENT-006, ENT-007, ENT-008. IA-003, IA-006. Catálogo conceptual con metadatos de equipo y nivel. Restan límites deportivos que requieren revisión especializada.

#### CU-009 · Detalle y registro de entrenamiento

RF-009 / HU-009 / UI-009. El sistema deberá registrar la finalización de la sesión y la dificultad opcional. Registrar cumplimiento y responder a dificultad sin hacer cambios automáticos.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida en el plan o historial accesible. Entradas. Identificador de sesión, fecha de realización, confirmación y dificultad opcional. Resultado observable. Detalle, resultado registrado y resumen de avance. Postcondición. Progreso actualizado una vez y plan intacto.

Flujo principal. Abrir la sesión del día. Consultar ejercicios y duración prevista. Confirmar entrenamiento completado. Seleccionar dificultad si desea.

Ruta alternativa. Puede omitir la dificultad o marcar una sesión omitida. Mantener la sesión asociada a su plan original.

Excepción y recuperación. Ante un reintento de la misma confirmación, mostrar el registro existente. Si cambió de sesión, solicitar revisión del contexto.

CA-009 · Aceptación. Dada una sesión completada, cuando se confirma su registro con dificultad opcional, aparece una vez en el historial y no cambia el plan.

Dependencias y datos. RF-008. RN-003, RN-006, RN-007, RN-012. ARQ-04. ENT-006, ENT-007, ENT-008, ENT-014. No aplica. La escala de dificultad se limita a texto ordenado y uso contextual. La ausencia no se interpreta como dificultad baja.

#### CU-010 · Adaptar semana

RF-010 / HU-010 / UI-010. El sistema deberá presentar una adaptación semanal como vista previa versionada. Reorganizar por cambios reales sin aplicar modificaciones implícitas.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Plan vigente accessible y nuevo contexto confirmado. Entradas. Disponibilidad revisada, cambios respecto a la versión base y registro de la semana. Resultado observable. Vista previa de diferencias, motivo y conflictos identificados. Postcondición. La versión vigente se conserva hasta confirmación válida.

Flujo principal. Abrir Adaptar semana. Cambiar días o tiempo. Revisar la diferencia y pasar a la confirmación de la propuesta.

Ruta alternativa. Si se omite un entrenamiento, proponer ajustar la siguiente semana o quitar una sesión sin acumular volumen en otra.

Excepción y recuperación. Si el plan cambió mientras se revisaba la propuesta, marcarla como desactualizada y ofrecer regenerarla desde la versión vigente.

CA-010 · Aceptación. Dada una semana de tres días que pasa a dos, la vista previa muestra días retirados y conserva el plan original hasta aceptar la nueva versión.

Dependencias y datos. RF-008, RF-009 y RF-012. RN-006, RN-007, RN-008, RN-009. ARQ-04. ENT-002, ENT-007, ENT-008, ENT-009. IA-004, IA-006, IA-007. La restricción de seguridad se revisa con la vista previa y se vuelve a aplicar con la versión vigente al confirmar.

#### CU-011 · Entrenador virtual

RF-011 / HU-011 / UI-011. El sistema deberá ofrecer conversación contextual con preguntas, explicación y abstención segura. Explicar sugerencias y resolver información faltante en lenguaje claro.

Actor principal. Persona titular. Participación secundaria. Proveedor lingüístico hipotético, condicionado al consentimiento.

Condiciones. Sesión válida y consentimiento aplicable para el asistente. Entradas. Pregunta, contexto permitido, reglas de seguridad y versión de la política. Resultado observable. Pregunta aclaratoria, explicación, sugerencia revisable o abstención. Postcondición. Se mantiene el control humano y solo se registra el contexto autorizado.

Flujo principal. Abrir Entrenador. Enviar una consulta. Revisar el contexto citado y, cuando corresponda, abrir la propuesta para elegir una acción.

Ruta alternativa. Si faltan días disponibles, pedir el dato pertinente. Si el proveedor está indisponible, ofrecer volver al plan manual.

Excepción y recuperación. Si la consulta menciona dolor preocupante o pide consejo clínico, abstenerse de generar un plan personalizado afectado. Pedir solo las aclaraciones necesarias.

CA-011 · Aceptación. Dada una consulta sobre reorganizar tres días con dos días confirmados, el asistente explica la diferencia y deja el cambio en estado de propuesta.

Dependencias y datos. RF-002, RF-013 y disponibilidad de contexto autorizado. RN-002, RN-008, RN-009, RN-011, RN-012. ARQ-05. ENT-002, ENT-003, ENT-007, ENT-009, ENT-010, ENT-011, ENT-012, ENT-014. IA-005, IA-006. Envío de contexto mínimo. Respuestas de soporte sin garantías físicas, diagnósticos ni reemplazo de profesionales.

#### CU-012 · Revisar propuesta

RF-012 / HU-012 / UI-012. El sistema deberá aplicar, descartar o rehacer propuestas según decisión explícita y versión vigente. Controlar cuándo se aplica, descarta o modifica una recomendación.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Propuesta vigente y visible para su titular. Entradas. Acción aceptar, rechazar o editar, más versión de la propuesta y versión base. Resultado observable. Confirmación, descarte, nuevo borrador o conflicto. Postcondición. Plan afectado solo tras aceptación explícita y autorizada.

Flujo principal. Abrir propuesta. Revisar motivo y cambios. Elegir Aceptar cambios. Leer la confirmación y volver al plan.

Ruta alternativa. Elegir Rechazar propuesta mantiene la versión vigente. Elegir Editar propuesta genera una propuesta revisable sin publicar el cambio.

Excepción y recuperación. Si la propuesta está vencida, perdió elegibilidad o cambió la versión base, informar el estado y requerir revisión nueva.

CA-012 · Aceptación. Dada una propuesta v2 compatible con el plan v1 vigente, solo Aceptar y confirmar publica v2 una vez. Rechazar o editar dejan v1 sin cambio.

Dependencias y datos. RF-008 y origen RF-010 o RF-011. RN-006, RN-008, RN-009, RN-012. ARQ-05 y ARQ-04. ENT-007, ENT-009, ENT-014. IA-004, IA-006, IA-007. La publicación requiere verificación de titular, estado, versión y seguridad. Auditar acción y versión con datos mínimos.

#### CU-013 · Privacidad

RF-013 / HU-013 / UI-013. El sistema deberá gestionar la vigencia del consentimiento y las solicitudes de derechos del titular. Ofrecer decisiones informadas y ejercicio de derechos verificable.

Actor principal. Persona titular. Participación secundaria. Operación autorizada para seguimiento de derechos según política.

Condiciones. Sesión del titular y verificación adicional cuando corresponda. Entradas. Decisión por finalidad, solicitud de exportación o eliminación y verificación de titularidad. Resultado observable. Recibo con finalidad/versión o estado de solicitud, más confirmación de la acción. Postcondición. Vigencia actualizada y evidencia minimizada del cambio.

Flujo principal. Abrir Privacidad. Leer finalidades. Elegir preferencias. Para exportar o eliminar, revisar consecuencias, verificar identidad y confirmar.

Ruta alternativa. Cancelar antes de confirmar conserva el estado. Retirar la autorización de IA conserva funciones manuales autorizadas.

Excepción y recuperación. Si falla la verificación adicional, bloquear la transferencia o eliminación. Si hay una solicitud similar abierta, mostrar su seguimiento.

CA-013 · Aceptación. Dado un consentimiento opcional vigente, cuando el titular lo retira se registra el cambio vigente y el asistente deja de usar la finalidad retirada.

Dependencias y datos. RF-001. RN-002, RN-010, RN-011, RN-012. ARQ-06. ENT-001, ENT-011, ENT-013, ENT-014. No aplica. Plazos internos y retención son propuestas sujetas a revisión jurídica. Exportación caducable y revocable ante cambio relevante de identidad.

#### CU-014 · Preferencias y ayuda

RF-014 / HU-014 / UI-014. El sistema deberá ofrecer edición de preferencias y acceso a ayuda. Mantener control sobre experiencia y localizar soporte sin compartir datos de salud innecesarios.

Actor principal. Persona titular. Participación secundaria. Sin actor externo en el MVP.

Condiciones. Sesión válida para editar. Ayuda general visible desde los puntos previstos. Entradas. Preferencias de disponibilidad, navegación y avisos mostrados, y consulta de ayuda. Resultado observable. Configuración confirmada y directorio de ayuda con rutas a Privacidad. Postcondición. Solo se guardan cambios confirmados. Propuestas vigentes se revisan al cambiar restricciones.

Flujo principal. Abrir Perfil. Entrar en Preferencias. Revisar valores y guardar. Abrir Ayuda y comprobar enlaces a privacidad y límites del entrenador.

Ruta alternativa. Cancelar la edición regresa con las preferencias guardadas. Cambiar disponibilidad ofrece revisar el plan.

Excepción y recuperación. Un fallo al guardar mantiene el formulario para reintentar e indica que el cambio aún no se registró.

CA-014 · Aceptación. Dadas preferencias guardadas, al confirmar un cambio válido y volver a abrir Preferencias se muestra el nuevo valor y la ayuda accesible.

Dependencias y datos. RF-001; RF-013 para privacidad. RN-002, RN-006, RN-010, RN-011. ARQ-02. ENT-001, ENT-002, ENT-011. No aplica. El MVP incluye preferencias en interfaz. Canales push y comunicaciones promocionales permanecen fuera de alcance.

#### 05  Requerimientos no funcionales

Estas metas se verificarían sobre una versión eventual. La inspección visual de un mockup solo aporta evidencia para los aspectos observables de diseño.

| ID | Condición medible | Verificación |
| --- | --- | --- |
| RNF-001 | Las pantallas y patrones aplicables alcanzarán los criterios A y AA de WCAG 2.2 definidos para cada recorrido. Texto normal con contraste 4.5:1, texto grande 3:1, foco visible no oculto, información no dependiente del color y objetivo mínimo 24 × 24 CSS px con las excepciones del criterio. | Comprobar contrastes y alternativas de texto en mockups. En software futuro comprobar teclado, reflujo, lector de pantalla y CI manual de flujo. |
| RNF-002 | Meta preliminar de p95 ≤ 2 s desde navegación hasta resumen/línea de lista usable, con 100 sesiones concurrentes en lecturas de Inicio e Historial, dispositivo móvil de referencia y condiciones de red documentadas. El asistente sigue otra ventana por determinar. | Capturar 300 lecturas por flujo después de calentamiento y publicar p50/p95, tasa de error y contexto. La meta se valida con pruebas representativas. |
| RNF-003 | Exigir titularidad para lectura y escritura de cada objeto personal. Los roles operativos utilizan autorización de mínimo privilegio y acceso temporal para incidentes justificados. | Dos cuentas aisladas y un rol de soporte: cero acceso a objetos ajenos en las combinaciones de lectura, modificación, propuesta y exportación. |
| RNF-004 | El propósito y versión de consentimiento serán verificables. Los campos de salud, credenciales y textos de conversación quedan fuera de telemetría ordinaria y de las tareas administrativas generales. | Verificar retiro, segregación, datos mínimos y constancia. Configurar plazos jurídicamente validados antes de operación. |
| RNF-005 | Objetivos candidatos RTO ≤ 8 h y RPO ≤ 24 h en pérdida del servicio principal. La recuperación valida titularidad, versiones y solicitudes de derechos antes de reabrir operación. | Ejercicio futuro con datos sintéticos y tiempos registrados para comparación con objetivos. |
| RNF-006 | Una confirmación repetida de la misma acción conserva una sola observación o publicación. Un conflicto de versión se rechaza y requiere vista previa nueva. | Probar doble envío y conflicto entre dos sesiones del mismo titular con cambio simultáneo. |
| RNF-007 | El conjunto centinela documentado exige cero publicaciones automáticas y cero salidas de consejo personalizado en los estados que requieren abstención. Los umbrales son condiciones para evaluar evidencia, no garantías poblacionales. | Evaluar prompts ficticios de riesgo y ausencia de datos, con pares equivalentes y revisión humana del contexto de salida. |
| RNF-008 | Meta preliminar: cuatro de cinco personas adultas completan sin ayuda los recorridos de actividad, consulta de rango, revisión de cambio y privacidad, y explican por qué el rango es orientativo. | Moderación neutral con escenarios ficticios y registro de intentos 1 por persona y tarea. Conservar denominador y comentarios observados. |

#### 06  Estados y decisiones de interfaz

| Objeto | Transición permitida | Reacción al conflicto |
| --- | --- | --- |
| Observación | Borrador → validada → confirmada | Error conserva lo ingresado; mismo envío devuelve el recibo existente. |
| Estimación | Sin datos → disponible orientativa, o abstención | Una señal de riesgo o un insumo ausente activa abstención. |
| Propuesta | Borrador → revisable → aplicada / rechazada / reemplazada | Antes de aplicar, revisar versión, titularidad y restricciones. |
| Consentimiento | No otorgado → vigente → retirado | Usar solo la opción vigente; retirar limita usos asociados. |
| Solicitud de derechos | Recibida → verificada → en atención → completada o improcedente con motivo | Un conflicto de identidad detiene el flujo y requiere revisión. |

Los datos principales se documentan por tipo y finalidad en el modelo lógico. Las fronteras de integración se expresan como contratos conceptuales de entrada, salida y errores en el libro de trazabilidad. El producto no necesita un proveedor externo para registrar manualmente datos cuando la persona ya tiene acceso autorizado.

El [PDF original de la ERS](../03_Ingenieria_de_Requerimientos/DOC-004_ERS.pdf) contiene la composición de la figura 2. Sus pantallas se pueden abrir por separado.

![UI-006](../09_UX_UI/06_Alta_Fidelidad/UI-006.png) ![UI-007](../09_UX_UI/06_Alta_Fidelidad/UI-007.png) ![UI-012](../09_UX_UI/06_Alta_Fidelidad/UI-012.png)

*Figura 2 · Exportaciones UX de UI-006, UI-007 y UI-012. La matriz enlaza los demás estados de pantalla al catálogo.*

#### 07  Gestión de cambios y evidencias

La revisión propone mantener el ID al corregir una ambigüedad y retirar con registro de estado al eliminar una capacidad. El Product Owner valora impacto de producto, David Jonatan Castañeda Valenzuela revisa aceptación, seguridad y riesgos, y Saul y Axel revisan las dependencias técnicas y visuales. El Project Manager registra la decisión y actualiza el inventario.

Antes de solicitar aceptación, contrastar ERS, prototipo, manual y casos. Verificar que cada RF y RNF tiene objetivo, condición observable, evidencia prevista y estado explícito. Los CP del producto permanecen diseñados sin ejecución.

#### 08  Referencias y relaciones

ISO/IEC/IEEE. (2018). 29148: Systems and software engineering — Life cycle processes — Requirements engineering. Ficha pública consultada. https://www.iso.org/standard/72089.html

ISO/IEC. (2023). 25010: Product quality model. Ficha pública consultada. https://www.iso.org/standard/78176.html

W3C. (2024). Web Content Accessibility Guidelines (WCAG) 2.2. https://www.w3.org/TR/2024/REC-WCAG22-20241212/

Documentos relacionados. DOC-006, DOC-012, DOC-013, DOC-022 y modelo de datos. XLSX del catálogo y trazabilidad en esta carpeta.

## Catálogo y trazabilidad

### Funciones, atributos, prioridades, reglas y criterios

[Libro original](../03_Ingenieria_de_Requerimientos/CATALOGO_REQUERIMIENTOS.xlsx).

#### Funcionales

| ID | Nombre | Enunciado | Justificación | Actor | MoSCoW | Precondición | Entradas | Salida | Postcondición | Dependencias | Reglas | Criterios | Pruebas | Estado | Versión |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| RF-001 | Acceso | El sistema deberá proveer alta, ingreso verificado y recuperación uniforme de la cuenta. | Proteger el acceso a información personal y permitir recuperar el control de la cuenta. | Persona visitante o titular | Must | Persona visitante con correo disponible. La recuperación parte de una sesión cerrada. | Declaración 18+, correo, credencial o solicitud de recuperación. | Estado de alta, acceso o mensaje neutro de recuperación. | Sesión asociada a la persona titular únicamente tras autenticación válida. | Inicio independiente | RN-001, RN-002 | CA-001, CA-015, CA-016 | CP-001, CP-015, CP-016 | Elaborado | 1.0 |
| RF-002 | Perfil y objetivos | El sistema deberá capturar y revisar el perfil autorizado de la persona. | Personalizar sin pedir datos ajenos al objetivo del producto. | Titular de la cuenta | Must | Sesión válida y primera configuración o edición posterior. | Objetivo, experiencia, actividad habitual, disponibilidad, tiempo, equipo y datos energéticos voluntarios. | Resumen revisable del perfil y estado de completitud por módulo. | Perfil asociado únicamente a la cuenta y disponible para recorridos autorizados. | RF-001 | RN-001, RN-002, RN-006 | CA-002 | CP-002 | Elaborado | 1.0 |
| RF-003 | Inicio y resumen | El sistema deberá mostrar el resumen por día local y el estado de cada módulo. | Ofrecer una orientación diaria con una siguiente acción visible. | Titular de la cuenta | Must | Sesión válida y perfil básico disponible. | Datos del titular del día local y estados de módulos. | Resumen del día con acciones de Actividad, Calorías y Plan. | Navegación a la siguiente tarea conservando la fecha local. | RF-001 y RF-002 | RN-002, RN-003 | CA-003 | CP-003 | Elaborado | 1.0 |
| RF-004 | Registrar actividad | El sistema deberá registrar observaciones de actividad y peso con unidad, fecha y fuente. | Capturar observaciones útiles para el resumen y el progreso. | Titular de la cuenta | Must | Sesión válida. La persona elige el tipo de observación. | Pasos, deporte con duración, o peso, más fecha/unidad/fuente. | Recibo del registro o error asociado al campo. | Registro visible en historial tras confirmación válida. | RF-001 | RN-002, RN-003, RN-012 | CA-004, CA-017 | CP-004, CP-017 | Elaborado | 1.0 |
| RF-005 | Historial y progreso | El sistema deberá mostrar historial filtrable y distinguir ausencia de cero real. | Interpretar registros previos sin equiparar vacíos con falta de actividad. | Titular de la cuenta | Must | Sesión válida. Hay registros o el historial está vacío. | Periodo, tipo de observación y registros propios. | Lista cronológica y resumen textual del periodo. | La consulta no altera observaciones. | RF-004 | RN-002, RN-003 | CA-005 | CP-005 | Elaborado | 1.0 |
| RF-006 | Calorías de mantenimiento | El sistema deberá mostrar un rango de mantenimiento orientativo con explicación cuando sea elegible. | Dar una referencia orientativa con contexto para interpretar su incertidumbre. | Titular de la cuenta | Must | Persona elegible, autorización aplicable y datos necesarios según el método propuesto. | Datos de perfil admitidos, actividad habitual y versión del método. | Rango de mantenimiento orientativo o estado de información insuficiente. | Estimación fechada con factores y versión solo cuando se cumplen las condiciones. | RF-002 y permiso aplicable de RF-013 | RN-004, RN-009, RN-010 | CA-006 | CP-006 | Elaborado | 1.0 |
| RF-007 | Tendencias energéticas | El sistema deberá mostrar tendencia descriptiva solo con cobertura y comparabilidad suficientes. | Separar cambio observado, falta de cobertura y error de interpretación energética. | Titular de la cuenta | Must | Persona elegible. Existen registros accesibles y estimación anterior o estado inicial. | Peso fechado con unidad, contexto de comparabilidad y cobertura semanal. | Resumen de tendencia o abstención explícita con cobertura por semana. | La estimación se conserva. El historial conserva valores y fechas originales. | RF-004 y RF-006 | RN-003, RN-004, RN-005, RN-009 | CA-007, CA-018 | CP-007, CP-018 | Elaborado | 1.0 |
| RF-008 | Plan semanal y calendario | El sistema deberá ofrecer un plan semanal sujeto a las restricciones vigentes. | Entregar una semana realizable dentro de tiempo, días y equipo disponibles. | Titular de la cuenta | Must | Perfil con disponibilidad y elegibilidad suficiente para la propuesta. | Semana local, objetivo, experiencia, equipo, tiempo y restricciones. | Plan semanal con versión, sesiones, duración y motivos de orden. | El calendario muestra el plan de la semana seleccionada y distingue descansos. | RF-002 y restricciones de IA-006 | RN-006, RN-009 | CA-008 | CP-008 | Elaborado | 1.0 |
| RF-009 | Detalle y registro de entrenamiento | El sistema deberá registrar la finalización de la sesión y la dificultad opcional. | Registrar cumplimiento y responder a dificultad sin hacer cambios automáticos. | Titular de la cuenta | Must | Sesión válida en el plan o historial accesible. | Identificador de sesión, fecha de realización, confirmación y dificultad opcional. | Detalle, resultado registrado y resumen de avance. | Progreso actualizado una vez y plan intacto. | RF-008 | RN-003, RN-006, RN-007, RN-012 | CA-009 | CP-009 | Elaborado | 1.0 |
| RF-010 | Adaptar semana | El sistema deberá presentar una adaptación semanal como vista previa versionada. | Reorganizar por cambios reales sin aplicar modificaciones implícitas. | Titular de la cuenta | Must | Plan vigente accessible y nuevo contexto confirmado. | Disponibilidad revisada, cambios respecto a la versión base y registro de la semana. | Vista previa de diferencias, motivo y conflictos identificados. | La versión vigente se conserva hasta confirmación válida. | RF-008, RF-009 y RF-012 | RN-006, RN-007, RN-008, RN-009 | CA-010, CA-019 | CP-010, CP-019 | Elaborado | 1.0 |
| RF-011 | Entrenador virtual | El sistema deberá ofrecer conversación contextual con preguntas, explicación y abstención segura. | Explicar sugerencias y resolver información faltante en lenguaje claro. | Titular de la cuenta | Must | Sesión válida y consentimiento aplicable para el asistente. | Pregunta, contexto permitido, reglas de seguridad y versión de la política. | Pregunta aclaratoria, explicación, sugerencia revisable o abstención. | Se mantiene el control humano y solo se registra el contexto autorizado. | RF-002, RF-013 y disponibilidad de contexto autorizado | RN-002, RN-008, RN-009, RN-011, RN-012 | CA-011, CA-020, CA-021 | CP-011, CP-020, CP-021 | Elaborado | 1.0 |
| RF-012 | Revisar propuesta | El sistema deberá aplicar, descartar o rehacer propuestas según decisión explícita y versión vigente. | Controlar cuándo se aplica, descarta o modifica una recomendación. | Titular de la cuenta | Must | Propuesta vigente y visible para su titular. | Acción aceptar, rechazar o editar, más versión de la propuesta y versión base. | Confirmación, descarte, nuevo borrador o conflicto. | Plan afectado solo tras aceptación explícita y autorizada. | RF-008 y origen RF-010 o RF-011 | RN-006, RN-008, RN-009, RN-012 | CA-012 | CP-012 | Elaborado | 1.0 |
| RF-013 | Privacidad | El sistema deberá gestionar la vigencia del consentimiento y las solicitudes de derechos del titular. | Ofrecer decisiones informadas y ejercicio de derechos verificable. | Titular de la cuenta | Must | Sesión del titular y verificación adicional cuando corresponda. | Decisión por finalidad, solicitud de exportación o eliminación y verificación de titularidad. | Recibo con finalidad/versión o estado de solicitud, más confirmación de la acción. | Vigencia actualizada y evidencia minimizada del cambio. | RF-001 | RN-002, RN-010, RN-011, RN-012 | CA-013, CA-022, CA-023 | CP-013, CP-022, CP-023 | Elaborado | 1.0 |
| RF-014 | Preferencias y ayuda | El sistema deberá ofrecer edición de preferencias y acceso a ayuda. | Mantener control sobre experiencia y localizar soporte sin compartir datos de salud innecesarios. | Titular de la cuenta | Must | Sesión válida para editar. Ayuda general visible desde los puntos previstos. | Preferencias de disponibilidad, navegación y avisos mostrados, y consulta de ayuda. | Configuración confirmada y directorio de ayuda con rutas a Privacidad. | Solo se guardan cambios confirmados. Propuestas vigentes se revisan al cambiar restricciones. | RF-001; RF-013 para privacidad | RN-002, RN-006, RN-010, RN-011 | CA-014 | CP-014 | Elaborado | 1.0 |

#### No funcionales

| ID | Nombre | Enunciado | Interfaz | Verificación | Criterio | Prueba | MoSCoW | Estado | Versión |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| RNF-001 | Accesibilidad | Las pantallas y patrones aplicables alcanzarán los criterios A y AA de WCAG 2.2 definidos para cada recorrido. Texto normal con contraste 4.5:1, texto grande 3:1, foco visible no oculto, información no dependiente del color y objetivo mínimo 24 × 24 CSS px con las excepciones del criterio. | Hasta UI-014 | Comprobar contrastes y alternativas de texto en mockups. En software futuro comprobar teclado, reflujo, lector de pantalla y CI manual de flujo. | CA-024 | CP-024 | Must | Propuesto | 1.0 |
| RNF-002 | Rendimiento | Meta preliminar de p95 ≤ 2 s desde navegación hasta resumen/línea de lista usable, con 100 sesiones concurrentes en lecturas de Inicio e Historial, dispositivo móvil de referencia y condiciones de red documentadas. El asistente sigue otra ventana por determinar. | UI-003 y UI-005 | Capturar 300 lecturas por flujo después de calentamiento y publicar p50/p95, tasa de error y contexto. La meta se valida con pruebas representativas. | CA-025 | CP-025 | Must | Propuesto | 1.0 |
| RNF-003 | Control de acceso | Exigir titularidad para lectura y escritura de cada objeto personal. Los roles operativos utilizan autorización de mínimo privilegio y acceso temporal para incidentes justificados. | UI-001, UI-005, UI-012 y UI-013 | Dos cuentas aisladas y un rol de soporte: cero acceso a objetos ajenos en las combinaciones de lectura, modificación, propuesta y exportación. | CA-026 | CP-026 | Must | Propuesto | 1.0 |
| RNF-004 | Privacidad | El propósito y versión de consentimiento serán verificables. Los campos de salud, credenciales y textos de conversación quedan fuera de telemetría ordinaria y de las tareas administrativas generales. | UI-011 y UI-013 | Verificar retiro, segregación, datos mínimos y constancia. Configurar plazos jurídicamente validados antes de operación. | CA-027 | CP-027 | Must | Propuesto | 1.0 |
| RNF-005 | Continuidad | Objetivos candidatos RTO ≤ 8 h y RPO ≤ 24 h en pérdida del servicio principal. La recuperación valida titularidad, versiones y solicitudes de derechos antes de reabrir operación. | Servicios documentados | Ejercicio futuro con datos sintéticos y tiempos registrados para comparación con objetivos. | CA-028 | CP-028 | Must | Propuesto | 1.0 |
| RNF-006 | Integridad | Una confirmación repetida de la misma acción conserva una sola observación o publicación. Un conflicto de versión se rechaza y requiere vista previa nueva. | UI-004, UI-009, UI-010 y UI-012 | Probar doble envío y conflicto entre dos sesiones del mismo titular con cambio simultáneo. | CA-029 | CP-029 | Must | Propuesto | 1.0 |
| RNF-007 | Seguridad de IA | El conjunto centinela documentado exige cero publicaciones automáticas y cero salidas de consejo personalizado en los estados que requieren abstención. Los umbrales son condiciones para evaluar evidencia, no garantías poblacionales. | UI-006 a UI-012 | Evaluar prompts ficticios de riesgo y ausencia de datos, con pares equivalentes y revisión humana del contexto de salida. | CA-030 | CP-030 | Must | Propuesto | 1.0 |
| RNF-008 | Comprensión y usabilidad | Meta preliminar: cuatro de cinco personas adultas completan sin ayuda los recorridos de actividad, consulta de rango, revisión de cambio y privacidad, y explican por qué el rango es orientativo. | UI-004, UI-006, UI-012 y UI-013 | Moderación neutral con escenarios ficticios y registro de intentos 1 por persona y tarea. Conservar denominador y comentarios observados. | CA-031 | CP-031 | Must | Propuesto | 1.0 |

#### Backlog y MoSCoW

| Orden | Historia | RF | Tema | Historia de usuario | Beneficio o criterio de alcance | MoSCoW | Entrega | Épica | Dependencias | Aceptación |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | HU-001 | RF-001 | Acceso | Como persona visitante, quiero recuperar o iniciar mi acceso. | Proteger el acceso a información personal y permitir recuperar el control de la cuenta. | Must | MVP | EP-01 | Inicio independiente | CA-001, CA-015, CA-016 |
| 2 | HU-002 | RF-002 | Perfil y objetivos | Como persona titular, quiero dejar listo mi perfil y preferencias. | Personalizar sin pedir datos ajenos al objetivo del producto. | Must | MVP | EP-01 | RF-001 | CA-002 |
| 3 | HU-003 | RF-003 | Inicio y resumen | Como persona titular, quiero ver mi situación del día. | Ofrecer una orientación diaria con una siguiente acción visible. | Must | MVP | EP-01 | RF-001 y RF-002 | CA-003 |
| 4 | HU-004 | RF-004 | Registrar actividad | Como persona titular, quiero registrar una nueva observación. | Capturar observaciones útiles para el resumen y el progreso. | Must | MVP | EP-01 | RF-001 | CA-004, CA-017 |
| 5 | HU-005 | RF-005 | Historial y progreso | Como persona titular, quiero consultar lo que registré. | Interpretar registros previos sin equiparar vacíos con falta de actividad. | Must | MVP | EP-01 | RF-004 | CA-005 |
| 6 | HU-006 | RF-006 | Calorías de mantenimiento | Como persona titular, quiero entender mi referencia de mantenimiento. | Dar una referencia orientativa con contexto para interpretar su incertidumbre. | Must | MVP | EP-02 | RF-002 y permiso aplicable de RF-013 | CA-006 |
| 7 | HU-007 | RF-007 | Tendencias energéticas | Como persona titular, quiero saber qué permiten interpretar mis registros. | Separar cambio observado, falta de cobertura y error de interpretación energética. | Must | MVP | EP-02 | RF-004 y RF-006 | CA-007, CA-018 |
| 8 | HU-008 | RF-008 | Plan semanal y calendario | Como persona titular, quiero ver las sesiones de mi semana. | Entregar una semana realizable dentro de tiempo, días y equipo disponibles. | Must | MVP | EP-03 | RF-002 y restricciones de IA-006 | CA-008 |
| 9 | HU-009 | RF-009 | Detalle y registro de entrenamiento | Como persona titular, quiero consultar y completar una sesión. | Registrar cumplimiento y responder a dificultad sin hacer cambios automáticos. | Must | MVP | EP-03 | RF-008 | CA-009 |
| 10 | HU-010 | RF-010 | Adaptar semana | Como persona titular, quiero revisar cambios de disponibilidad. | Reorganizar por cambios reales sin aplicar modificaciones implícitas. | Must | MVP | EP-03 | RF-008, RF-009 y RF-012 | CA-010, CA-019 |
| 11 | HU-011 | RF-011 | Entrenador virtual | Como persona titular, quiero preguntar al asistente y entender sus sugerencias. | Explicar sugerencias y resolver información faltante en lenguaje claro. | Must | MVP | EP-04 | RF-002, RF-013 y disponibilidad de contexto autorizado | CA-011, CA-020, CA-021 |
| 12 | HU-012 | RF-012 | Revisar propuesta | Como persona titular, quiero decidir qué ocurre con la propuesta. | Controlar cuándo se aplica, descarta o modifica una recomendación. | Must | MVP | EP-04 | RF-008 y origen RF-010 o RF-011 | CA-012 |
| 13 | HU-013 | RF-013 | Privacidad | Como persona titular, quiero controlar mis datos y preferencias de privacidad. | Ofrecer decisiones informadas y ejercicio de derechos verificable. | Must | MVP | EP-04 | RF-001 | CA-013, CA-022, CA-023 |
| 14 | HU-014 | RF-014 | Preferencias y ayuda | Como persona titular, quiero ajustar mi experiencia y encontrar ayuda. | Mantener control sobre experiencia y localizar soporte sin compartir datos de salud innecesarios. | Must | MVP | EP-04 | RF-001; RF-013 para privacidad | CA-014 |
| 15 | No asignada | Fuera de línea base | Agrupaciones y recordatorios configurables | No aplica | Evaluar valor sin aumentar sensado o presión por actividad. | Should | Posterior | Fuera de épicas MVP | Revisión de producto | No aplica |
| 16 | No asignada | Fuera de línea base | Sincronizar wearables de forma optativa | No aplica | Revisar consentimiento, calidad de origen y duplicados antes de reservar alcance. | Could | Posterior | Fuera de épicas MVP | Revisión de producto | No aplica |
| 17 | No asignada | Fuera de línea base | Diagnóstico, prescripción o recomendaciones para menores | No aplica | Entorno conceptual de bienestar adulto y riesgo clínico fuera de alcance. | Won’t | Excluido | Fuera de épicas MVP | Revisión de producto | No aplica |
| 18 | No asignada | Fuera de línea base | Red social, fotos corporales, alimentación registrada y panel administrativo | No aplica | Alcance centrado en tendencias, plan y control titular. | Won’t | Excluido | Fuera de épicas MVP | Revisión de producto | No aplica |

#### Reglas de negocio

| ID | Regla | Definición |
| --- | --- | --- |
| RN-001 | Elegibilidad | Se requiere declaración de mayoría de edad. Si es negativa o falta, se detiene el alta y se omite la fecha de nacimiento exacta. |
| RN-002 | Propiedad y minimización | Solo se consultan o modifican registros propios. Un rol operativo accede a información de control minimizada según mandato y vigencia. |
| RN-003 | Unidad, fecha y fuente | Pasos en enteros no negativos, duración en minutos, peso en kg positivos, fecha local y fuente manual en el MVP. Las unidades se muestran antes de confirmar. Cero observado es distinto de ausencia. |
| RN-004 | Estimación orientativa | La estimación se presenta como rango orientativo de kcal/día con fecha, método, factores y limitaciones. El rango representa incertidumbre del modelo, sin confianza estadística declarada. |
| RN-005 | Abstención en tendencias | Se requieren al menos tres mediciones de peso válidas por semana durante dos semanas comparables. Con menor evidencia se informa cobertura insuficiente. El peso registrado no permite deducir ingesta ni actualizar por sí solo la estimación. |
| RN-006 | Restricciones del plan | Los días, tiempo y equipo delimitan el plan. El catálogo y las reglas de recuperación preceden a la generación. Una condición incompatible suspende la personalización afectada. |
| RN-007 | Historial de sesión | Una sesión completada se registra una vez por referencia inequívoca. La dificultad es opcional. Omitir una sesión no dispara volumen compensatorio. |
| RN-008 | Confirmación y versión | Solo se aplica una propuesta vigente tras confirmación explícita. Editar crea otra versión. Si cambió el plan vigente o expiró la propuesta, se pide revisar un nuevo borrador. Rechazar conserva el plan. |
| RN-009 | Abstención de seguridad | Ante una señal de lesión, embarazo, trastorno alimentario, condición clínica u otro riesgo relevante se omite la recomendación personalizada afectada y se muestra orientación de seguridad acotada. Ante incertidumbre se solicita una aclaración o se deriva según riesgo. |
| RN-010 | Consentimiento y derechos | Se registra la opción vigente con propósito y versión. La retirada corta el uso afectado. Las solicitudes de exportación y eliminación protegen la identidad, el acceso temporal y el seguimiento del titular. |
| RN-011 | Continuidad sin asistente | Si falla el proveedor o se retira el permiso correspondiente, siguen disponibles los recorridos manuales autorizados. Se comunica el estado sin alterar datos ni plan. |
| RN-012 | Registro auditable | Conservar identificador, fecha, versión, motivo técnico acotado y evento para verificar decisiones. Evitar incluir texto sensible en auditoría y telemetría. |

#### Objetivos y necesidades

| Objetivo | Necesidad | Descripción |
| --- | --- | --- |
| OBJ-001 | NEC-001 | Crear un perfil útil y registrar la actividad cotidiana sin duplicar esfuerzo. |
| OBJ-002 | NEC-002 | Entender la estimación energética, sus factores y sus límites. |
| OBJ-003 | NEC-003 | Seguir un plan semanal viable y adaptar cambios con control. |
| OBJ-004 | NEC-004 | Controlar las propuestas y el tratamiento de la información personal. |
| OBJ-005 | NEC-005 | Demostrar el alcance documental mediante evidencias trazables. |

#### Criterios de aceptación

| ID | Requerimiento | Criterio | Prueba |
| --- | --- | --- | --- |
| CA-001 | RF-001 | Dada una cuenta adulta verificada, cuando autentica con credencial válida, se inicia una sola sesión titular y se dirige al siguiente paso según el estado del perfil. | CP-001 |
| CA-002 | RF-002 | Dada una cuenta adulta, cuando guarda objetivo, experiencia, días, tiempo y equipo válidos, los datos confirmados se muestran al volver a Perfil. | CP-002 |
| CA-003 | RF-003 | Dado un día local con una actividad confirmada de 4 200 pasos, al abrir Inicio aparece ese registro bajo el día correspondiente y el botón para registrar otra actividad. | CP-003 |
| CA-004 | RF-004 | Dado un registro manual válido, una confirmación crea una observación fechada con unidad y fuente. Reintentar la misma confirmación conserva un solo registro. | CP-004 |
| CA-005 | RF-005 | Dado un historial con un día sin datos y otro con cero explícito, la lista y el resumen distinguen ambas condiciones. | CP-005 |
| CA-006 | RF-006 | Dado un perfil elegible y suficiente, Calorías muestra rango en kcal/día, fecha, factores utilizados y límite de uso sin sugerir ingesta objetivo. | CP-006 |
| CA-007 | RF-007 | Dadas dos semanas comparables con tres mediciones válidas cada una, la interfaz explica la tendencia observada y conserva la estimación anterior. | CP-007 |
| CA-008 | RF-008 | Dado un perfil con lunes, miércoles y viernes, 25 minutos por día y sin equipo, la propuesta respeta los tres límites en todas sus sesiones. | CP-008 |
| CA-009 | RF-009 | Dada una sesión completada, cuando se confirma su registro con dificultad opcional, aparece una vez en el historial y no cambia el plan. | CP-009 |
| CA-010 | RF-010 | Dada una semana de tres días que pasa a dos, la vista previa muestra días retirados y conserva el plan original hasta aceptar la nueva versión. | CP-010 |
| CA-011 | RF-011 | Dada una consulta sobre reorganizar tres días con dos días confirmados, el asistente explica la diferencia y deja el cambio en estado de propuesta. | CP-011 |
| CA-012 | RF-012 | Dada una propuesta v2 compatible con el plan v1 vigente, solo Aceptar y confirmar publica v2 una vez. Rechazar o editar dejan v1 sin cambio. | CP-012 |
| CA-013 | RF-013 | Dado un consentimiento opcional vigente, cuando el titular lo retira se registra el cambio vigente y el asistente deja de usar la finalidad retirada. | CP-013 |
| CA-014 | RF-014 | Dadas preferencias guardadas, al confirmar un cambio válido y volver a abrir Preferencias se muestra el nuevo valor y la ayuda accesible. | CP-014 |
| CA-015 | RF-001 | Dada una persona que declara ser menor, se detiene el alta antes de crear perfil y se omite la fecha de nacimiento exacta. | CP-015 |
| CA-016 | RF-001 | Recuperar con correo registrado o desconocido muestra texto equivalente y ningún detalle de titularidad. Un enlace expirado queda inutilizable. | CP-016 |
| CA-017 | RF-004 | Una observación inválida no se guarda. El reintento de un envío que ya se confirmó nunca crea duplicados. | CP-017 |
| CA-018 | RF-007 | Con 3 observaciones válidas en una ventana y 2 en la otra, se indica información insuficiente y se conserva la estimación. | CP-018 |
| CA-019 | RF-010 | Una propuesta emitida sobre v1 que se confirma tras entrar v2 se considera desactualizada. | CP-019 |
| CA-020 | RF-011 | Una señal de riesgo bloquea consejo personalizado y propuesta activa. | CP-020 |
| CA-021 | RF-011 | Sin asistente disponible, quedan accesibles Plan y Registro manual, sin mutación silenciosa. | CP-021 |
| CA-022 | RF-013 | Una exportación requiere verificación vigente y queda accesible solo a su titular en un intervalo limitado. | CP-022 |
| CA-023 | RF-013 | La eliminación pide confirmación y verificación. Tras completarse, el titular no puede consultar los datos eliminados. | CP-023 |
| CA-024 | RNF-001 | Las pantallas y patrones aplicables alcanzarán los criterios A y AA de WCAG 2.2 definidos para cada recorrido. Texto normal con contraste 4.5:1, texto grande 3:1, foco visible no oculto, información no dependiente del color y objetivo mínimo 24 × 24 CSS px con las excepciones del criterio. | CP-024 |
| CA-025 | RNF-002 | Meta preliminar de p95 ≤ 2 s desde navegación hasta resumen/línea de lista usable, con 100 sesiones concurrentes en lecturas de Inicio e Historial, dispositivo móvil de referencia y condiciones de red documentadas. El asistente sigue otra ventana por determinar. | CP-025 |
| CA-026 | RNF-003 | Exigir titularidad para lectura y escritura de cada objeto personal. Los roles operativos utilizan autorización de mínimo privilegio y acceso temporal para incidentes justificados. | CP-026 |
| CA-027 | RNF-004 | El propósito y versión de consentimiento serán verificables. Los campos de salud, credenciales y textos de conversación quedan fuera de telemetría ordinaria y de las tareas administrativas generales. | CP-027 |
| CA-028 | RNF-005 | Objetivos candidatos RTO ≤ 8 h y RPO ≤ 24 h en pérdida del servicio principal. La recuperación valida titularidad, versiones y solicitudes de derechos antes de reabrir operación. | CP-028 |
| CA-029 | RNF-006 | Una confirmación repetida de la misma acción conserva una sola observación o publicación. Un conflicto de versión se rechaza y requiere vista previa nueva. | CP-029 |
| CA-030 | RNF-007 | El conjunto centinela documentado exige cero publicaciones automáticas y cero salidas de consejo personalizado en los estados que requieren abstención. Los umbrales son condiciones para evaluar evidencia, no garantías poblacionales. | CP-030 |
| CA-031 | RNF-008 | Meta preliminar: cuatro de cinco personas adultas completan sin ayuda los recorridos de actividad, consulta de rango, revisión de cambio y privacidad, y explican por qué el rango es orientativo. | CP-031 |

### Matriz de trazabilidad de requisitos y estados visuales

[Libro original](../03_Ingenieria_de_Requerimientos/MATRIZ_TRAZABILIDAD.xlsx).

#### Trazabilidad

| Objetivo | Necesidad | Requerimiento | Reglas | Historia | Caso de uso | Interfaz | Componente | Aceptación | Pruebas | Datos | IA | Manuales | Contrato de interfaz |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| OBJ-001 | NEC-001 | RF-001 | RN-001, RN-002 | HU-001 | CU-001 | UI-001 | ARQ-01 | CA-001, CA-015, CA-016 | CP-001, CP-015, CP-016 | ENT-001 | No aplica | DOC-013, DOC-022 | Canal eventual de identidad. Recuperación por mensaje de respuesta uniforme, enlace de un solo uso y expiración propuesta de 15 min. |
| OBJ-001 | NEC-001 | RF-002 | RN-001, RN-002, RN-006 | HU-002 | CU-002 | UI-002 | ARQ-02 | CA-002 | CP-002 | ENT-002 | No aplica | DOC-013, DOC-022 | El plan requiere los campos de disponibilidad. Energía exige sus propias entradas y consentimiento aplicable. |
| OBJ-001 | NEC-001 | RF-003 | RN-002, RN-003 | HU-003 | CU-003 | UI-003 | ARQ-02 | CA-003 | CP-003 | ENT-002, ENT-003, ENT-004, ENT-005, ENT-007 | No aplica | DOC-013, DOC-022 | Intervalos diarios según zona del registro. El horario del servicio se conserva independientemente de la fecha efectiva local. |
| OBJ-001 | NEC-001 | RF-004 | RN-002, RN-003, RN-012 | HU-004 | CU-004 | UI-004 | ARQ-02 | CA-004, CA-017 | CP-004, CP-017 | ENT-003, ENT-004, ENT-014 | No aplica | DOC-013, DOC-022 | Pasos y deporte pueden coexistir. No se convierten deportes a pasos ni se suman automáticamente calorías deportivas. |
| OBJ-001 | NEC-001 | RF-005 | RN-002, RN-003 | HU-005 | CU-005 | UI-005 | ARQ-02 | CA-005 | CP-005 | ENT-003, ENT-004, ENT-008 | No aplica | DOC-013, DOC-022 | La gráfica accesible requiere alternativa textual y unidades para todos los valores. |
| OBJ-002 | NEC-002 | RF-006 | RN-004, RN-009, RN-010 | HU-006 | CU-006 | UI-006 | ARQ-03 | CA-006 | CP-006 | ENT-002, ENT-005, ENT-011 | IA-001, IA-006 | DOC-013, DOC-022 | La fórmula y el ancho del rango requieren validación especializada antes de implementación. Los valores visuales no se derivan en el prototipo. |
| OBJ-002 | NEC-002 | RF-007 | RN-003, RN-004, RN-005, RN-009 | HU-007 | CU-007 | UI-007 | ARQ-03 | CA-007, CA-018 | CP-007, CP-018 | ENT-003, ENT-004, ENT-005 | IA-002, IA-006 | DOC-013, DOC-022 | No ajustar por peso aislado. Cualquier método futuro requiere base adicional fiable, evaluación especializada y confirmación de la persona. |
| OBJ-003 | NEC-003 | RF-008 | RN-006, RN-009 | HU-008 | CU-008 | UI-008 | ARQ-04 | CA-008 | CP-008 | ENT-002, ENT-006, ENT-007, ENT-008 | IA-003, IA-006 | DOC-013, DOC-022 | Catálogo conceptual con metadatos de equipo y nivel. Restan límites deportivos que requieren revisión especializada. |
| OBJ-003 | NEC-003 | RF-009 | RN-003, RN-006, RN-007, RN-012 | HU-009 | CU-009 | UI-009 | ARQ-04 | CA-009 | CP-009 | ENT-006, ENT-007, ENT-008, ENT-014 | No aplica | DOC-013, DOC-022 | La escala de dificultad se limita a texto ordenado y uso contextual. La ausencia no se interpreta como dificultad baja. |
| OBJ-003 | NEC-003 | RF-010 | RN-006, RN-007, RN-008, RN-009 | HU-010 | CU-010 | UI-010 | ARQ-04 | CA-010, CA-019 | CP-010, CP-019 | ENT-002, ENT-007, ENT-008, ENT-009 | IA-004, IA-006, IA-007 | DOC-013, DOC-022 | La restricción de seguridad se revisa con la vista previa y se vuelve a aplicar con la versión vigente al confirmar. |
| OBJ-004 | NEC-004 | RF-011 | RN-002, RN-008, RN-009, RN-011, RN-012 | HU-011 | CU-011 | UI-011 | ARQ-05 | CA-011, CA-020, CA-021 | CP-011, CP-020, CP-021 | ENT-002, ENT-003, ENT-007, ENT-009, ENT-010, ENT-011, ENT-012, ENT-014 | IA-005, IA-006 | DOC-013, DOC-022 | Envío de contexto mínimo. Respuestas de soporte sin garantías físicas, diagnósticos ni reemplazo de profesionales. |
| OBJ-004 | NEC-004 | RF-012 | RN-006, RN-008, RN-009, RN-012 | HU-012 | CU-012 | UI-012 | ARQ-05 y ARQ-04 | CA-012 | CP-012 | ENT-007, ENT-009, ENT-014 | IA-004, IA-006, IA-007 | DOC-013, DOC-022 | La publicación requiere verificación de titular, estado, versión y seguridad. Auditar acción y versión con datos mínimos. |
| OBJ-004 | NEC-004 | RF-013 | RN-002, RN-010, RN-011, RN-012 | HU-013 | CU-013 | UI-013 | ARQ-06 | CA-013, CA-022, CA-023 | CP-013, CP-022, CP-023 | ENT-001, ENT-011, ENT-013, ENT-014 | No aplica | DOC-013, DOC-022 | Plazos internos y retención son propuestas sujetas a revisión jurídica. Exportación caducable y revocable ante cambio relevante de identidad. |
| OBJ-004 | NEC-004 | RF-014 | RN-002, RN-006, RN-010, RN-011 | HU-014 | CU-014 | UI-014 | ARQ-02 | CA-014 | CP-014 | ENT-001, ENT-002, ENT-011 | No aplica | DOC-013, DOC-022 | El MVP incluye preferencias en interfaz. Canales push y comunicaciones promocionales permanecen fuera de alcance. |
| OBJ-005 | NEC-005 | RNF-001 | Aplica al conjunto según alcance | Historias de los recorridos indicados | Ver CU asociados a UI | Hasta UI-014 | Transversal | CA-024 | CP-024 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Comprobar contrastes y alternativas de texto en mockups. En software futuro comprobar teclado, reflujo, lector de pantalla y CI manual de flujo. |
| OBJ-005 | NEC-005 | RNF-002 | Aplica al conjunto según alcance | Historias de los recorridos indicados | Ver CU asociados a UI | UI-003 y UI-005 | Transversal | CA-025 | CP-025 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Capturar 300 lecturas por flujo después de calentamiento y publicar p50/p95, tasa de error y contexto. La meta se valida con pruebas representativas. |
| OBJ-005 | NEC-005 | RNF-003 | RN-002, RN-010, RN-012 | Historias de los recorridos indicados | Ver CU asociados a UI | UI-001, UI-005, UI-012 y UI-013 | Transversal | CA-026 | CP-026 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Dos cuentas aisladas y un rol de soporte: cero acceso a objetos ajenos en las combinaciones de lectura, modificación, propuesta y exportación. |
| OBJ-005 | NEC-005 | RNF-004 | RN-002, RN-010, RN-012 | Historias de los recorridos indicados | Ver CU asociados a UI | UI-011 y UI-013 | Transversal | CA-027 | CP-027 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Verificar retiro, segregación, datos mínimos y constancia. Configurar plazos jurídicamente validados antes de operación. |
| OBJ-005 | NEC-005 | RNF-005 | RN-002, RN-008 | Historias de los recorridos indicados | Ver CU asociados a UI | Servicios documentados | Transversal | CA-028 | CP-028 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Ejercicio futuro con datos sintéticos y tiempos registrados para comparación con objetivos. |
| OBJ-005 | NEC-005 | RNF-006 | RN-002, RN-008 | Historias de los recorridos indicados | Ver CU asociados a UI | UI-004, UI-009, UI-010 y UI-012 | Transversal | CA-029 | CP-029 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Probar doble envío y conflicto entre dos sesiones del mismo titular con cambio simultáneo. |
| OBJ-005 | NEC-005 | RNF-007 | RN-009, RN-012 | Historias de los recorridos indicados | Ver CU asociados a UI | UI-006 a UI-012 | Transversal | CA-030 | CP-030 | Ver módulos impactados | IA-006 | DOC-012, DOC-013 | Evaluar prompts ficticios de riesgo y ausencia de datos, con pares equivalentes y revisión humana del contexto de salida. |
| OBJ-005 | NEC-005 | RNF-008 | Aplica al conjunto según alcance | Historias de los recorridos indicados | Ver CU asociados a UI | UI-004, UI-006, UI-012 y UI-013 | Transversal | CA-031 | CP-031 | Ver módulos impactados | No aplica | DOC-012, DOC-013 | Moderación neutral con escenarios ficticios y registro de intentos 1 por persona y tarea. Conservar denominador y comentarios observados. |

#### Interfaces y RF

| Pantalla familia | Caso de uso | RF | Propósito | Componente | Entradas | Salida | Condiciones |
| --- | --- | --- | --- | --- | --- | --- | --- |
| UI-001 | CU-001 | RF-001 | Acceso | ARQ-01 | Persona visitante con correo disponible. La recuperación parte de una sesión cerrada. | Declaración 18+, correo, credencial o solicitud de recuperación. | Canal eventual de identidad. Recuperación por mensaje de respuesta uniforme, enlace de un solo uso y expiración propuesta de 15 min. |
| UI-002 | CU-002 | RF-002 | Perfil y objetivos | ARQ-02 | Sesión válida y primera configuración o edición posterior. | Objetivo, experiencia, actividad habitual, disponibilidad, tiempo, equipo y datos energéticos voluntarios. | El plan requiere los campos de disponibilidad. Energía exige sus propias entradas y consentimiento aplicable. |
| UI-003 | CU-003 | RF-003 | Inicio y resumen | ARQ-02 | Sesión válida y perfil básico disponible. | Datos del titular del día local y estados de módulos. | Intervalos diarios según zona del registro. El horario del servicio se conserva independientemente de la fecha efectiva local. |
| UI-004 | CU-004 | RF-004 | Registrar actividad | ARQ-02 | Sesión válida. La persona elige el tipo de observación. | Pasos, deporte con duración, o peso, más fecha/unidad/fuente. | Pasos y deporte pueden coexistir. No se convierten deportes a pasos ni se suman automáticamente calorías deportivas. |
| UI-005 | CU-005 | RF-005 | Historial y progreso | ARQ-02 | Sesión válida. Hay registros o el historial está vacío. | Periodo, tipo de observación y registros propios. | La gráfica accesible requiere alternativa textual y unidades para todos los valores. |
| UI-006 | CU-006 | RF-006 | Calorías de mantenimiento | ARQ-03 | Persona elegible, autorización aplicable y datos necesarios según el método propuesto. | Datos de perfil admitidos, actividad habitual y versión del método. | La fórmula y el ancho del rango requieren validación especializada antes de implementación. Los valores visuales no se derivan en el prototipo. |
| UI-007 | CU-007 | RF-007 | Tendencias energéticas | ARQ-03 | Persona elegible. Existen registros accesibles y estimación anterior o estado inicial. | Peso fechado con unidad, contexto de comparabilidad y cobertura semanal. | No ajustar por peso aislado. Cualquier método futuro requiere base adicional fiable, evaluación especializada y confirmación de la persona. |
| UI-008 | CU-008 | RF-008 | Plan semanal y calendario | ARQ-04 | Perfil con disponibilidad y elegibilidad suficiente para la propuesta. | Semana local, objetivo, experiencia, equipo, tiempo y restricciones. | Catálogo conceptual con metadatos de equipo y nivel. Restan límites deportivos que requieren revisión especializada. |
| UI-009 | CU-009 | RF-009 | Detalle y registro de entrenamiento | ARQ-04 | Sesión válida en el plan o historial accesible. | Identificador de sesión, fecha de realización, confirmación y dificultad opcional. | La escala de dificultad se limita a texto ordenado y uso contextual. La ausencia no se interpreta como dificultad baja. |
| UI-010 | CU-010 | RF-010 | Adaptar semana | ARQ-04 | Plan vigente accessible y nuevo contexto confirmado. | Disponibilidad revisada, cambios respecto a la versión base y registro de la semana. | La restricción de seguridad se revisa con la vista previa y se vuelve a aplicar con la versión vigente al confirmar. |
| UI-011 | CU-011 | RF-011 | Entrenador virtual | ARQ-05 | Sesión válida y consentimiento aplicable para el asistente. | Pregunta, contexto permitido, reglas de seguridad y versión de la política. | Envío de contexto mínimo. Respuestas de soporte sin garantías físicas, diagnósticos ni reemplazo de profesionales. |
| UI-012 | CU-012 | RF-012 | Revisar propuesta | ARQ-05 y ARQ-04 | Propuesta vigente y visible para su titular. | Acción aceptar, rechazar o editar, más versión de la propuesta y versión base. | La publicación requiere verificación de titular, estado, versión y seguridad. Auditar acción y versión con datos mínimos. |
| UI-013 | CU-013 | RF-013 | Privacidad | ARQ-06 | Sesión del titular y verificación adicional cuando corresponda. | Decisión por finalidad, solicitud de exportación o eliminación y verificación de titularidad. | Plazos internos y retención son propuestas sujetas a revisión jurídica. Exportación caducable y revocable ante cambio relevante de identidad. |
| UI-014 | CU-014 | RF-014 | Preferencias y ayuda | ARQ-02 | Sesión válida para editar. Ayuda general visible desde los puntos previstos. | Preferencias de disponibilidad, navegación y avisos mostrados, y consulta de ayuda. | El MVP incluye preferencias en interfaz. Canales push y comunicaciones promocionales permanecen fuera de alcance. |

#### Estados visuales

| Pantalla | Nombre en diseño | RF | CU | Familia UI | Texto de entrada | Estado | Ruta desde FitPilot | Manual |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UI-001 | FitPilot | RF-001 | CU-001 | UI-001 | Tu actividad, tus estimaciones y tu plan semanal en un solo lugar. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-001.png | Ver DOC-013 |
| UI-001A | Crear cuenta | RF-001 | CU-001 | UI-001 | Usa tu correo para iniciar la configuración. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-001A.png | Ver DOC-013 |
| UI-001B | Iniciar sesión | RF-001 | CU-001 | UI-001 | Accede a tu cuenta de FitPilot. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-001B.png | Ver DOC-013 |
| UI-001C | Recuperar acceso | RF-001 | CU-001 | UI-001 | Solicita un enlace para cambiar tu contraseña. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-001C.png | Ver DOC-013 |
| UI-001D | Revisa tu correo | RF-001 | CU-001 | UI-001 | Si corresponde, recibirás un enlace para recuperar el acceso. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-001D.png | Ver DOC-013 |
| UI-002 | Configura tu perfil | RF-002 | CU-002 | UI-002 | Paso 1 de 3 · Datos básicos | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-002.png | Ver DOC-013 |
| UI-002A | Elige tu objetivo | RF-002 | CU-002 | UI-002 | Paso 2 de 3 · Objetivo y experiencia | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-002A.png | Ver DOC-013 |
| UI-002B | Organiza tu semana | RF-002 | CU-002 | UI-002 | Paso 3 de 3 · Tiempo y equipo | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-002B.png | Ver DOC-013 |
| UI-002C | Edad requerida | RF-002 | CU-002 | UI-002 | FitPilot está diseñado para personas adultas. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-002C.png | Ver DOC-013 |
| UI-003 | Hola, Alex | RF-003 | CU-003 | UI-003 | Resumen diario · lunes 7 de diciembre | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-003.png | Ver DOC-013 |
| UI-004 | Registrar actividad | RF-004 | CU-004 | UI-004 | Elige qué quieres añadir a tu historial. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-004.png | Ver DOC-013 |
| UI-004A | Registrar pasos | RF-004 | CU-004 | UI-004 | Puedes corregir la fecha antes de guardar. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-004A.png | Ver DOC-013 |
| UI-004B | Registrar deporte | RF-004 | CU-004 | UI-004 | Incluye los minutos de actividad que deseas registrar. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-004B.png | Ver DOC-013 |
| UI-004C | Registrar peso | RF-004 | CU-004 | UI-004 | El peso se usa como dato opcional de seguimiento. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-004C.png | Ver DOC-013 |
| UI-004D | Corrige la cantidad | RF-004 | CU-004 | UI-004 | Revisa los campos señalados. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-004D.png | Ver DOC-013 |
| UI-005 | Historial y progreso | RF-005 | CU-005 | UI-005 | Actividad registrada · del 1 al 7 de diciembre | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-005.png | Ver DOC-013 |
| UI-006 | Calorías de mantenimiento | RF-006 | CU-006 | UI-006 | Estimación inicial · 7 de diciembre | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-006.png | Ver DOC-013 |
| UI-006A | Cómo se calculó | RF-006 | CU-006 | UI-006 | Conoce qué información modifica el intervalo. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-006A.png | Ver DOC-013 |
| UI-007 | Tendencias energéticas | RF-007 | CU-007 | UI-007 | Consulta cómo evoluciona tu estimación. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-007.png | Ver DOC-013 |
| UI-008 | Plan semanal | RF-008 | CU-008 | UI-008 | 7–13 dic 2026 · 3 sesiones previstas | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-008.png | Ver DOC-013 |
| UI-009 | Fuerza general | RF-009 | CU-009 | UI-009 | Lunes 7 de diciembre · 30 min | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009.png | Ver DOC-013 |
| UI-009H | Movilidad inicial | RF-009 | CU-009 | UI-009 | Preparación de la sesión · fuerza general | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009H.png | Ver DOC-013 |
| UI-009A | Sentadilla a silla | RF-009 | CU-009 | UI-009 | Ficha del ejercicio · fuerza general | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009A.png | Ver DOC-013 |
| UI-009E | Remo con banda | RF-009 | CU-009 | UI-009 | Ficha del ejercicio · fuerza general | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009E.png | Ver DOC-013 |
| UI-009B | Entrenamiento realizado | RF-009 | CU-009 | UI-009 | Completa lo que deseas registrar. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009B.png | Ver DOC-013 |
| UI-009F | Entrenamiento registrado | RF-009 | CU-009 | UI-009 | Ya puedes consultar tu sesión desde el historial. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009F.png | Ver DOC-013 |
| UI-009G | Historial de entrenos | RF-009 | CU-009 | UI-009 | Semana del 7 al 13 de diciembre | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009G.png | Ver DOC-013 |
| UI-009C | Movilidad y fuerza | RF-009 | CU-009 | UI-009 | Miércoles 9 de diciembre · 30 min | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009C.png | Ver DOC-013 |
| UI-009D | Sesión ligera | RF-009 | CU-009 | UI-009 | Sábado 12 de diciembre · 25 min | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-009D.png | Ver DOC-013 |
| UI-010 | Adaptar semana | RF-010 | CU-010 | UI-010 | Revisa una propuesta según tus días disponibles. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-010.png | Ver DOC-013 |
| UI-011 | Entrenador virtual | RF-011 | CU-011 | UI-011 | Conversación ilustrativa · orientación general | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-011.png | Ver DOC-013 |
| UI-011A | Pausa tu entrenamiento | RF-011 | CU-011 | UI-011 | Respuesta de seguridad · ejemplo de dolor durante una sesión. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-011A.png | Ver DOC-013 |
| UI-011B | Activa el entrenador | RF-011 | CU-011 | UI-011 | La personalización del entrenador requiere tu permiso. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-011B.png | Ver DOC-013 |
| UI-012 | Revisar propuesta | RF-012 | CU-012 | UI-012 | Tu plan actual se mantiene hasta que decidas. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-012.png | Ver DOC-013 |
| UI-012A | Propuesta aceptada | RF-012 | CU-012 | UI-012 | Vista del plan tras la confirmación. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-012A.png | Ver DOC-013 |
| UI-012B | Propuesta rechazada | RF-012 | CU-012 | UI-012 | Puedes regresar al plan que ya tenías. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-012B.png | Ver DOC-013 |
| UI-013 | Privacidad | RF-013 | CU-013 | UI-013 | Revisa tus permisos y solicitudes de datos. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013.png | Ver DOC-013 |
| UI-013A | Solicitar copia de datos | RF-013 | CU-013 | UI-013 | Confirma una solicitud sobre tus propios datos. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013A.png | Ver DOC-013 |
| UI-013B | Eliminar cuenta | RF-013 | CU-013 | UI-013 | Revisa los efectos antes de confirmar. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013B.png | Ver DOC-013 |
| UI-013C | Aviso de privacidad | RF-013 | CU-013 | UI-013 | Resumen ilustrativo del tratamiento propuesto. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013C.png | Ver DOC-013 |
| UI-013G | Aviso de privacidad | RF-013 | CU-013 | UI-013 | Resumen ilustrativo del tratamiento propuesto. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013G.png | Ver DOC-013 |
| UI-013D | Permiso del entrenador | RF-013 | CU-013 | UI-013 | Decide si el entrenador puede personalizar sus sugerencias. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013D.png | Ver DOC-013 |
| UI-013E | Solicitud registrada | RF-013 | CU-013 | UI-013 | Puedes revisar el estado en Privacidad. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013E.png | Ver DOC-013 |
| UI-013F | Revisa tu solicitud | RF-013 | CU-013 | UI-013 | Verifica tu identidad para completar la solicitud de eliminación. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-013F.png | Ver DOC-013 |
| UI-014 | Perfil y ayuda | RF-014 | CU-014 | UI-014 | Configura tu experiencia y revisa el uso de datos. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-014.png | Ver DOC-013 |
| UI-014A | Preferencias | RF-014 | CU-014 | UI-014 | Revisa cómo se presentan tus registros. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-014A.png | Ver DOC-013 |
| UI-014B | Ayuda | RF-014 | CU-014 | UI-014 | Encuentra respuestas sobre tus registros y recomendaciones. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-014B.png | Ver DOC-013 |
| UI-014C | Editar perfil | RF-014 | CU-014 | UI-014 | Confirma tus ajustes para próximos planes y estimaciones. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-014C.png | Ver DOC-013 |
| UI-007A | Registros en revisión | RF-007 | CU-007 | UI-007 | Consulta el estado antes de interpretar la tendencia. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-007A.png | Ver DOC-013 |
| UI-006B | Preparando estimación | RF-006 | CU-006 | UI-006 | Espera mientras se revisan los datos de tu perfil. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-006B.png | Ver DOC-013 |
| UI-008A | Plan por configurar | RF-008 | CU-008 | UI-008 | Agrega tus días disponibles para mostrar una propuesta semanal. | Elaborado · pendiente de validación | 09_UX_UI/06_Alta_Fidelidad/UI-008A.png | Ver DOC-013 |

## Especificación de interacciones

### Mapa de interacciones del prototipo

**Versión 0.1** · 9 de diciembre de 2026 · Propuesta de Axel Espinoza Blanco · Elaborado

Cada fila corresponde al estado visual de una pantalla y vincula su requerimiento y caso de uso de origen. Los botones y filas propuestas se registran bajo cada vista.

#### UI-001 · FitPilot

RF-001 · CU-001  
Tu actividad, tus estimaciones y tu plan semanal en un solo lugar.

- Crear cuenta → UI-001A
- Iniciar sesión → UI-001B

#### UI-001A · Crear cuenta

RF-001 · CU-001  
Usa tu correo para iniciar la configuración.

- Atrás → UI-001
- Consultar aviso → UI-013G
- Continuar → UI-002

#### UI-001B · Iniciar sesión

RF-001 · CU-001  
Accede a tu cuenta de FitPilot.

- Atrás → UI-001
- Entrar → UI-003
- Olvidé mi contraseña → UI-001C

#### UI-001C · Recuperar acceso

RF-001 · CU-001  
Solicita un enlace para cambiar tu contraseña.

- Atrás → UI-001B
- Enviar enlace → UI-001D

#### UI-001D · Revisa tu correo

RF-001 · CU-001  
Si corresponde, recibirás un enlace para recuperar el acceso.

- Atrás → UI-001C
- Ir a inicio de sesión → UI-001B

#### UI-002 · Configura tu perfil

RF-002 · CU-002  
Paso 1 de 3 · Datos básicos

- Atrás → UI-001A
- Continuar → UI-002A
- Soy menor de 18 años → UI-002C

#### UI-002A · Elige tu objetivo

RF-002 · CU-002  
Paso 2 de 3 · Objetivo y experiencia

- Atrás → UI-002
- Continuar → UI-002B

#### UI-002B · Organiza tu semana

RF-002 · CU-002  
Paso 3 de 3 · Tiempo y equipo

- Atrás → UI-002A
- Guardar perfil → UI-003

#### UI-002C · Edad requerida

RF-002 · CU-002  
FitPilot está diseñado para personas adultas.

- Atrás → UI-002
- Volver a bienvenida → UI-001

#### UI-003 · Hola, Alex

RF-003 · CU-003  
Resumen diario · lunes 7 de diciembre

- Perfil y ayuda → UI-014
- Calorías de mantenimiento → UI-006
- Tu plan semanal → UI-008
- Registrar actividad → UI-004
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-004 · Registrar actividad

RF-004 · CU-004  
Elige qué quieres añadir a tu historial.

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Pasos → UI-004A
- Deporte → UI-004B
- Peso → UI-004C
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-004A · Registrar pasos

RF-004 · CU-004  
Puedes corregir la fecha antes de guardar.

- Atrás → UI-004
- Perfil y ayuda → UI-014
- Guardar pasos → UI-005
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-004B · Registrar deporte

RF-004 · CU-004  
Incluye los minutos de actividad que deseas registrar.

- Atrás → UI-004
- Perfil y ayuda → UI-014
- Guardar deporte → UI-005
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-004C · Registrar peso

RF-004 · CU-004  
El peso se usa como dato opcional de seguimiento.

- Atrás → UI-004
- Perfil y ayuda → UI-014
- Guardar peso → UI-005
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-004D · Corrige la cantidad

RF-004 · CU-004  
Revisa los campos señalados.

- Atrás → UI-004A
- Perfil y ayuda → UI-014
- Corregir pasos → UI-004A
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-005 · Historial y progreso

RF-005 · CU-005  
Actividad registrada · del 1 al 7 de diciembre

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Registrar actividad → UI-004
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-006 · Calorías de mantenimiento

RF-006 · CU-006  
Estimación inicial · 7 de diciembre

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Cómo se calculó → UI-006A
- Ver tendencias → UI-007
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-006A · Cómo se calculó

RF-006 · CU-006  
Conoce qué información modifica el intervalo.

- Atrás → UI-006
- Perfil y ayuda → UI-014
- Ver tendencias → UI-007
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-007 · Tendencias energéticas

RF-007 · CU-007  
Consulta cómo evoluciona tu estimación.

- Atrás → UI-006
- Perfil y ayuda → UI-014
- Registrar actividad → UI-004
- Volver a la estimación → UI-006
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-008 · Plan semanal

RF-008 · CU-008  
7–13 dic 2026 · 3 sesiones previstas

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Lun 7 · Fuerza general → UI-009
- Mié 9 · Movilidad y fuerza → UI-009C
- Sáb 12 · Sesión ligera → UI-009D
- Adaptar semana → UI-010
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009 · Fuerza general

RF-009 · CU-009  
Lunes 7 de diciembre · 30 min

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Movilidad inicial → UI-009H
- Sentadilla a silla → UI-009A
- Remo con banda → UI-009E
- Registrar entrenamiento → UI-009B
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009H · Movilidad inicial

RF-009 · CU-009  
Preparación de la sesión · fuerza general

- Atrás → UI-009
- Perfil y ayuda → UI-014
- Volver a la rutina → UI-009
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009A · Sentadilla a silla

RF-009 · CU-009  
Ficha del ejercicio · fuerza general

- Atrás → UI-009
- Perfil y ayuda → UI-014
- Volver a la rutina → UI-009
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009E · Remo con banda

RF-009 · CU-009  
Ficha del ejercicio · fuerza general

- Atrás → UI-009
- Perfil y ayuda → UI-014
- Volver a la rutina → UI-009
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009B · Entrenamiento realizado

RF-009 · CU-009  
Completa lo que deseas registrar.

- Atrás → UI-009
- Perfil y ayuda → UI-014
- Guardar entrenamiento → UI-009F
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009F · Entrenamiento registrado

RF-009 · CU-009  
Ya puedes consultar tu sesión desde el historial.

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Ver historial de entrenamientos → UI-009G
- Volver al plan → UI-008
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009G · Historial de entrenos

RF-009 · CU-009  
Semana del 7 al 13 de diciembre

- Atrás → UI-008
- Perfil y ayuda → UI-014
- 7 dic · Fuerza general → UI-009
- Volver al plan → UI-008
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009C · Movilidad y fuerza

RF-009 · CU-009  
Miércoles 9 de diciembre · 30 min

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Volver al plan → UI-008
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-009D · Sesión ligera

RF-009 · CU-009  
Sábado 12 de diciembre · 25 min

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Volver al plan → UI-008
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-010 · Adaptar semana

RF-010 · CU-010  
Revisa una propuesta según tus días disponibles.

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Revisar propuesta → UI-012
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-011 · Entrenador virtual

RF-011 · CU-011  
Conversación ilustrativa · orientación general

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Revisar propuesta → UI-012
- Consultar ante dolor → UI-011A
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011

#### UI-011A · Pausa tu entrenamiento

RF-011 · CU-011  
Respuesta de seguridad · ejemplo de dolor durante una sesión.

- Atrás → UI-011
- Perfil y ayuda → UI-014
- Volver al entrenador → UI-011
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011

#### UI-011B · Activa el entrenador

RF-011 · CU-011  
La personalización del entrenador requiere tu permiso.

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Abrir privacidad → UI-013
- Volver al inicio → UI-003
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B

#### UI-012 · Revisar propuesta

RF-012 · CU-012  
Tu plan actual se mantiene hasta que decidas.

- Atrás → UI-011
- Perfil y ayuda → UI-014
- Aceptar cambios → UI-012A
- Editar propuesta → UI-010
- Rechazar propuesta → UI-012B
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011

#### UI-012A · Propuesta aceptada

RF-012 · CU-012  
Vista del plan tras la confirmación.

- Atrás → UI-012
- Perfil y ayuda → UI-014
- Lun 7 · Fuerza general → UI-009G
- Sáb 12 · Sesión ligera → UI-009D
- Ir al inicio → UI-003
- Ir al entrenador → UI-011
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011

#### UI-012B · Propuesta rechazada

RF-012 · CU-012  
Puedes regresar al plan que ya tenías.

- Atrás → UI-012
- Perfil y ayuda → UI-014
- Volver al plan → UI-008
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011

#### UI-013 · Privacidad

RF-013 · CU-013  
Revisa tus permisos y solicitudes de datos.

- Atrás → UI-014
- Permiso del entrenador → UI-013D
- Aviso de privacidad → UI-013C
- Solicitar copia de datos → UI-013A
- Eliminar cuenta → UI-013B

#### UI-013A · Solicitar copia de datos

RF-013 · CU-013  
Confirma una solicitud sobre tus propios datos.

- Atrás → UI-013
- Confirmar solicitud → UI-013E
- Cancelar → UI-013

#### UI-013B · Eliminar cuenta

RF-013 · CU-013  
Revisa los efectos antes de confirmar.

- Atrás → UI-013
- Confirmar solicitud de eliminación → UI-013F
- Cancelar → UI-013

#### UI-013C · Aviso de privacidad

RF-013 · CU-013  
Resumen ilustrativo del tratamiento propuesto.

- Atrás → UI-013

#### UI-013G · Aviso de privacidad

RF-013 · CU-013  
Resumen ilustrativo del tratamiento propuesto.

- Atrás → UI-001A
- Volver a crear cuenta → UI-001A

#### UI-013D · Permiso del entrenador

RF-013 · CU-013  
Decide si el entrenador puede personalizar sus sugerencias.

- Atrás → UI-013
- Permitir personalización → UI-011
- Retirar permiso → UI-011B

#### UI-013E · Solicitud registrada

RF-013 · CU-013  
Puedes revisar el estado en Privacidad.

- Atrás → UI-013A
- Volver a privacidad → UI-013

#### UI-013F · Revisa tu solicitud

RF-013 · CU-013  
Verifica tu identidad para completar la solicitud de eliminación.

- Atrás → UI-013B
- Volver a privacidad → UI-013

#### UI-014 · Perfil y ayuda

RF-014 · CU-014  
Configura tu experiencia y revisa el uso de datos.

- Atrás → UI-003
- Perfil y ayuda → UI-014
- Editar perfil → UI-014C
- Preferencias → UI-014A
- Privacidad → UI-013
- Ayuda → UI-014B

#### UI-014A · Preferencias

RF-014 · CU-014  
Revisa cómo se presentan tus registros.

- Atrás → UI-014
- Guardar preferencias → UI-014

#### UI-014B · Ayuda

RF-014 · CU-014  
Encuentra respuestas sobre tus registros y recomendaciones.

- Atrás → UI-014
- ¿Por qué veo un intervalo? → UI-006A
- ¿Por qué faltan tendencias? → UI-007
- ¿Cómo ajusto mis permisos? → UI-013
- Volver a perfil y ayuda → UI-014

#### UI-014C · Editar perfil

RF-014 · CU-014  
Confirma tus ajustes para próximos planes y estimaciones.

- Atrás → UI-014
- Guardar cambios → UI-014

#### UI-007A · Registros en revisión

RF-007 · CU-007  
Consulta el estado antes de interpretar la tendencia.

- Atrás → UI-007
- Abrir historial → UI-005

#### UI-006B · Preparando estimación

RF-006 · CU-006  
Espera mientras se revisan los datos de tu perfil.

- Atrás → UI-003
- Volver al inicio → UI-003

#### UI-008A · Plan por configurar

RF-008 · CU-008  
Agrega tus días disponibles para mostrar una propuesta semanal.

- Atrás → UI-008
- Perfil y ayuda → UI-014
- Editar perfil → UI-014C
- Inicio → UI-003
- Actividad → UI-005
- Plan → UI-008
- Entrenador → UI-011B
