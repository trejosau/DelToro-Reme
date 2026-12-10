# 05 · Manual de usuario

[Índice general](../README.md) · [01](01-proyecto-y-planificacion.md) · [02](02-analisis-y-requerimientos.md) · [03](03-diseno-y-arquitectura.md) · [04](04-seguridad-calidad-y-pruebas.md) · [06](06-manual-tecnico.md)

[Antes de empezar](#antes-de-empezar) · [Navegación y tareas](#navegación-y-tareas) · [Procedimientos ilustrados](#procedimientos-ilustrados) · [Cierre de sesión previsto](#cierre-de-sesión-previsto) · [Glosario de usuario](#glosario-de-usuario)

## Antes de empezar

FitPilot propone una experiencia móvil para personas de 18 años o más. El recorrido disponible es un prototipo con datos ilustrativos. Para explorarlo, abre el PDF en un lector con enlaces internos, amplía la página si hace falta y selecciona una tarea en el índice. Para una eventual versión operativa, se prevén un dispositivo compatible y un correo accesible para el alta, acceso o recuperación. Los requisitos finales de compatibilidad siguen pendientes.

- [Abrir el prototipo navegable](../09_UX_UI/07_Prototipo/PROTOTIPO_NAVEGABLE.pdf).
- [Abrir la guía de uso y la identidad en la especificación v0.2](../../FitPilot.pdf#page=28).
- [Consultar variantes y estados de pantalla](03-diseno-y-arquitectura.md#galería-completa-de-diseño).

## Navegación y tareas

| Quiero… | Dónde empezar | Trazabilidad |
| --- | --- | --- |
| Crear cuenta, acceder o recuperar el acceso | Bienvenida | RF-001 · UI-001 y variantes |
| Configurar mis objetivos o actualizar preferencias | Configuración inicial o Preferencias | RF-002, RF-014 · UI-002, UI-014 |
| Registrar actividad o interpretar progreso | Inicio o Actividad | RF-003 a RF-005 · UI-003 a UI-005 |
| Consultar el intervalo energético y su explicación | Calorías de mantenimiento | RF-006, RF-007 · UI-006 y UI-007 |
| Revisar mi semana, registrar una sesión o adaptar el plan | Plan | RF-008 a RF-010 · UI-008 a UI-010 |
| Consultar orientación y decidir si aplico una propuesta | Entrenador y vista previa | RF-011, RF-012 · UI-011 y UI-012 |
| Revisar permisos y gestionar mis datos | Privacidad | RF-013, RF-014 · UI-013 y UI-014 |

Los procedimientos y sus imágenes aparecen a continuación. El [análisis](02-analisis-y-requerimientos.md) identifica las condiciones y excepciones de cada recorrido.

## Procedimientos ilustrados

### DOC-013 · Manual de usuario

Edición original en [Word](../12_Manuales/Usuario/DOC-013_Manual_de_usuario.docx) y [PDF](../12_Manuales/Usuario/DOC-013_Manual_de_usuario.pdf).

DOC-013  ·  v0.1  ·  9 de diciembre de 2026  
Responsabilidad propuesta · Axel Espinoza Blanco  
Revisión propuesta · Aozmar Azael Garcia Candela y Felix  
Estado · Elaborado · pendiente de validación

*v0.1 · 9 de diciembre de 2026 · Emisión inicial para revisión. Elaboración documental asistida.*

#### Acerca de esta guía

Esta guía acompaña al prototipo visual de FitPilot. Abre PROTOTIPO_NAVEGABLE.pdf en un lector que admita vínculos internos y selecciona un recorrido. Los formularios y estados muestran datos ilustrativos ya completados.

La versión propuesta está pensada para personas mayores de edad con un dispositivo móvil. FitPilot ofrece orientación general sobre actividad y entrenamiento. Consulta a profesionales acreditados para decisiones personales de salud, nutrición o rehabilitación.

#### Tu primer recorrido

En el índice del PDF elige «Cuenta y configuración». Pulsa «Crear cuenta», «Continuar» en el formulario, «Continuar» tras los datos básicos y «Continuar» tras el objetivo. Pulsa «Guardar perfil». El resumen de Alex muestra 5,200 pasos del día ilustrativo.

![06_primer_recorrido](../09_UX_UI/08_Exportaciones/06_primer_recorrido.png)

*Figura 1. Primer uso. Creación, cierre de la configuración y resumen.*

#### Abrir una cuenta y configurar el perfil

1. Pulsa «Crear cuenta».

2. Completa «Correo electrónico» y «Contraseña». Si quieres revisar el tratamiento, pulsa «Consultar aviso» y regresa. Pulsa «Continuar».

3. Confirma «Soy mayor de 18 años» y completa las entradas básicas. Pulsa «Continuar».

4. Elige «Objetivo», «Experiencia» y «Actividad habitual». Pulsa «Continuar».

5. Indica días, tiempo y equipo. Pulsa «Guardar perfil».

Aparece el resumen diario. El permiso del entrenador se gestiona desde Privacidad.

![procedimiento_01](../09_UX_UI/08_Exportaciones/procedimiento_01.png)

*Figura 2. Pantallas de referencia UI-001, UI-002, UI-002B.*

#### Iniciar sesión o recuperar el acceso

1. Pulsa «Iniciar sesión».

2. Completa los campos y pulsa «Entrar». Para recuperar la contraseña, elige «Olvidé mi contraseña».

3. Escribe tu correo y selecciona «Enviar enlace».

4. Revisa tu correo. Selecciona «Ir a inicio de sesión» para regresar.

La confirmación de recuperación protege la existencia de la cuenta.

![procedimiento_02](../09_UX_UI/08_Exportaciones/procedimiento_02.png)

*Figura 3. Pantallas de referencia UI-001B, UI-001C, UI-001D.*

#### Registrar pasos, deporte o peso

1. En Inicio pulsa «Registrar actividad».

2. Selecciona «Pasos», «Deporte» o «Peso».

3. Para pasos revisa «Cantidad», «Fecha» y «Fuente». Pulsa «Guardar pasos».

4. Para deporte revisa «Deporte», «Duración», «Fecha» y «Fuente». Pulsa «Guardar deporte».

5. Para peso revisa «Peso», «Unidad», «Fecha» y «Fuente». Pulsa «Guardar peso».

En el historial aparecen el tipo, valor, fecha y fuente. Si ves «Cantidad inválida», pulsa «Corregir pasos» y corrige el número.

![procedimiento_03](../09_UX_UI/08_Exportaciones/procedimiento_03.png)

*Figura 4. Pantallas de referencia UI-004A, UI-004B, UI-004C.*

#### Consultar actividad y progreso

1. Pulsa «Actividad» en la barra inferior.

2. Consulta la gráfica y sus unidades. Para añadir un dato, pulsa «Registrar actividad».

La gráfica resume los pasos registrados. Un día sin registro indica ausencia de información.

![procedimiento_04](../09_UX_UI/08_Exportaciones/procedimiento_04.png)

*Figura 5. Pantallas de referencia UI-003, UI-005, UI-004D.*

#### Entender las calorías de mantenimiento

1. En Inicio abre «Calorías de mantenimiento».

2. Revisa fecha e intervalo. Abre «Cómo se calculó» para conocer sus factores y límites.

3. Pulsa «Ver tendencias».

4. Lee el estado y la fecha. Pulsa «Volver a la estimación» para regresar.

La estimación aproxima el gasto habitual. Trátala como orientación general. Si faltan registros, se conserva el intervalo vigente.

![procedimiento_05](../09_UX_UI/08_Exportaciones/procedimiento_05.png)

*Figura 6. Pantallas de referencia UI-006, UI-006A, UI-007.*

#### Consultar un plan y registrar entrenamiento

1. En Inicio abre «Tu plan semanal».

2. Abre una sesión. En el ejemplo pulsa «Lun 7 · Fuerza general».

3. Consulta «Sentadilla a silla» o «Remo con banda». Regresa con «Volver a la rutina».

4. Al terminar, pulsa «Registrar entrenamiento».

5. Revisa duración, dificultad percibida y estado. Pulsa «Guardar entrenamiento».

6. Pulsa «Ver historial de entrenamientos» para consultar el registro.

Se muestran la duración y la dificultad. Si sientes dolor o malestar, pausa la actividad.

![procedimiento_06](../09_UX_UI/08_Exportaciones/procedimiento_06.png)

*Figura 7. Pantallas de referencia UI-008, UI-009B, UI-009F.*

#### Adaptar la semana y decidir qué aplicar

1. Abre «Adaptar semana» desde el plan.

2. Comprueba tus días y qué sesión cambiaría. Pulsa «Revisar propuesta».

3. Pulsa «Aceptar cambios» si la vista previa coincide con lo que quieres.

4. Pulsa «Editar propuesta» para revisar la disponibilidad.

5. Pulsa «Rechazar propuesta» para conservar el plan.

Al aceptar se muestra «Propuesta aceptada». Al rechazar se conservan las tres sesiones ilustrativas.

![procedimiento_07](../09_UX_UI/08_Exportaciones/procedimiento_07.png)

*Figura 8. Pantallas de referencia UI-010, UI-012, UI-012B.*

#### Consultar al entrenador virtual

1. Abre «Entrenador» en la barra inferior. Si falta permiso, pulsa «Abrir privacidad».

2. En Privacidad pulsa «Permiso del entrenador».

3. Si quieres usar esta función, pulsa «Permitir personalización».

4. Lee la pregunta y su motivo. Pulsa «Revisar propuesta» para examinar los cambios.

5. En el ejemplo alternativo, «Consultar ante dolor» muestra la respuesta de seguridad.

La sugerencia espera tu decisión. El entrenador ofrece orientación general y pide contexto cuando hace falta.

![procedimiento_08](../09_UX_UI/08_Exportaciones/procedimiento_08.png)

*Figura 9. Pantallas de referencia UI-011B, UI-011, UI-011A.*

#### Editar perfil y preferencias

1. Pulsa el icono de «Perfil y ayuda».

2. Elige «Editar perfil», revisa objetivo y disponibilidad y pulsa «Guardar cambios».

3. Abre «Preferencias» para consultar «Unidad de peso» y «Avisos dentro de FitPilot».

4. Pulsa «Guardar preferencias» para regresar.

El perfil y las preferencias muestran tus elecciones en el comportamiento propuesto.

![procedimiento_09](../09_UX_UI/08_Exportaciones/procedimiento_09.png)

*Figura 10. Pantallas de referencia UI-014, UI-014A, UI-014C.*

#### Gestionar permisos y datos personales

1. En Perfil y ayuda abre «Privacidad».

2. Pulsa «Permiso del entrenador». Elige «Permitir personalización» o «Retirar permiso».

3. Para obtener una copia, elige «Solicitar copia de datos» y revisa qué incluye.

4. Pulsa «Confirmar solicitud» para registrar la solicitud descrita.

5. Para iniciar la eliminación, pulsa «Eliminar cuenta».

6. Lee los efectos antes de pulsar «Confirmar solicitud de eliminación». Para volver, pulsa «Cancelar».

Cada resultado muestra el estado de solicitud o la verificación pendiente. El permiso del entrenador es independiente de las otras funciones.

![procedimiento_10](../09_UX_UI/08_Exportaciones/procedimiento_10.png)

*Figura 11. Pantallas de referencia UI-013, UI-013D, UI-013B.*

#### Preguntas frecuentes y ayuda

*Tabla 1. Respuestas y soluciones*

| Consulta | Qué hacer |
| --- | --- |
| ¿Por qué veo un intervalo? | Ve a Ayuda y abre «¿Por qué veo un intervalo?». Revisa los factores y la fecha de la estimación. |
| Aún faltan tendencias | Revisa el estado en Tendencias energéticas y registra la actividad relevante. |
| La cantidad no se guarda | Revisa el error de campo. Para pasos, introduce un entero de cero o más. |
| No recibo el enlace de acceso | Revisa correo no deseado y verifica la dirección introducida. |
| Duele un ejercicio | Pausa la actividad y consulta a un profesional si tienes dudas o síntomas. |
| El botón del PDF no abre | Usa un lector compatible con enlaces internos; la barra izquierda ofrece «Volver a recorridos». |

#### Pantallas y referencias

Documentos relacionados: DOC-010 diseño de experiencia e interfaces y DOC-004 especificación de requerimientos. Las pantallas tienen un identificador UI y están incluidas en el inventario de interfaces.

Diátaxis. (s. f.). How-to guides. https://diataxis.fr/how-to-guides/

## Cierre de sesión previsto

En una versión operativa, cerrar sesión finalizaría el acceso de la sesión actual. Para continuar en ese dispositivo, sería necesario volver a iniciar sesión. El prototipo incluye las vistas de inicio y recuperación. El control visual de cierre de sesión sigue pendiente de especificación.

## Glosario de usuario

| Término | Cómo se usa en FitPilot |
| --- | --- |
| Actividad | Registro de pasos, deporte o peso con fecha, unidad y fuente según el tipo de registro. |
| Mantenimiento | Intervalo aproximado de energía diaria. Se presenta como orientación. |
| Tendencia | Resumen descriptivo de observaciones comparables a lo largo del tiempo. |
| Plan vigente | Semana guardada que conserva las sesiones ya registradas. |
| Propuesta | Vista previa con cambios que puedes revisar, editar, descartar o confirmar. |
| Consentimiento | Permiso para finalidades concretas. El permiso del entrenador se gestiona desde Privacidad. |
| Abstención | Estado en que FitPilot omite una recomendación y explica el siguiente paso disponible. |
